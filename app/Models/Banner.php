<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Banner extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'pages'           => 'array',
        'groups'          => 'array',
        'places'          => 'array',
        'widget_page_ids' => 'array',
        'published'       => 'boolean',
    ];

    /* -----------------------------------------------------------------
     |  صفحه‌های هدف صفحه‌ساز (فاز ۲۵۵)                               |
     ----------------------------------------------------------------- */

    /**
     * فاز ۲۵۵ — صفحه‌های ابزارکِ «قالب فعال» برای انتخاب در فرم
     * («صفحه‌های هدف صفحه‌ساز»). خروجی خالی یعنی هنوز صفحه‌ای ساخته نشده.
     */
    public static function widgetPageOptions(): array
    {
        if (! class_exists(WidgetPage::class)) {
            return [];
        }

        try {
            if (! \Illuminate\Support\Facades\Schema::hasTable('widget_pages')) {
                return [];
            }
        } catch (\Throwable $e) {
            return [];
        }

        $theme = current_theme_name();

        return WidgetPage::query()
            ->where('theme', $theme)
            ->orderBy('page')
            ->orderBy('title')
            ->get()
            ->mapWithKeys(fn (WidgetPage $wp) => [
                $wp->id => WidgetPage::pageLabel((string) $wp->page).' — '.$wp->title,
            ])
            ->all();
    }

    /**
     * فاز ۲۵۵ — همان widgetPageOptions ولی گروه‌بندی‌شده بر اساس نوع صفحه
     * (home = صفحه اصلی، posts = مقالات) برای رندر فرم.
     */
    public static function widgetPageOptionsGrouped(): array
    {
        $grouped = ['home' => [], 'posts' => []];

        if (! class_exists(WidgetPage::class)) {
            return $grouped;
        }

        try {
            if (! \Illuminate\Support\Facades\Schema::hasTable('widget_pages')) {
                return $grouped;
            }
        } catch (\Throwable $e) {
            return $grouped;
        }

        WidgetPage::query()
            ->where('theme', current_theme_name())
            ->orderBy('page')
            ->orderBy('title')
            ->get()
            ->each(function (WidgetPage $wp) use (&$grouped) {
                $type = in_array($wp->page, ['home', 'posts'], true) ? $wp->page : 'home';
                $grouped[$type][$wp->id] = $wp->title;
            });

        return $grouped;
    }

    /**
     * فاز ۲۵۵ — اعمال محدودیت «صفحه‌های هدف صفحه‌ساز» روی کوئری.
     * null یعنی بدون صفحه‌ساز (هستهٔ قدیمی) ⇒ همه نمایش داده می‌شوند؛
     * وگرنه فقط بنرهایی که «همهٔ صفحه‌ها» (خالی) یا همین صفحه را هدف گرفته‌اند.
     */
    public function scopeForWidgetPage($query, $widgetPageId)
    {
        if ($widgetPageId === null || ! $widgetPageId || (int) $widgetPageId < 1) {
            return $query;
        }

        $id = (int) $widgetPageId;

        return $query->where(function ($q) use ($id) {
            $q->whereNull('widget_page_ids')
                ->orWhere('widget_page_ids', '[]')
                /* هم عدد و هم رشته — فرم‌های قدیمی ممکن است مقادیر را رشته‌ای ذخیره کرده باشند */
                ->orWhereJsonContains('widget_page_ids', $id)
                ->orWhereJsonContains('widget_page_ids', (string) $id);
        });
    }

    /* -----------------------------------------------------------------
     |  کاتالوگ صفحات، گروه‌ها و موقعیت‌ها                           |
     ----------------------------------------------------------------- */

    /**
     * صفحاتی که بنر می‌تواند در آن‌ها نمایش داده شود.
     */
    public static function availablePages(): array
    {
        return [
            'home'  => 'صفحه اصلی',
            'posts' => 'صفحه اصلی مقالات',
        ];
    }

    /**
     * گروه‌های بنر با ابعاد تصویر.
     *
     * فاز ۲۲۷ — گروه‌های نمایش «بر اساس قالب فعال» از کانفیگ قالب
     * (themes/{Theme}/config/general.php → bannerGroups) خوانده می‌شود؛
     * هر قالب گروه‌های بنر مخصوص خودش را دارد (مثلاً تم ویترین
     * w04_two_banners/w07_three_banners و …). اگر قالبِ فعال این کلید
     * را تعریف نکرده باشد، به کاتالوگ ثابت زیر fallback می‌شود.
     */
    public static function availableGroups(): array
    {
        /* گروه‌های قالب فعال (اگر تعریف شده باشند) */
        $themeGroups = function_exists('theme_banner_groups')
            ? theme_banner_groups()
            : [];

        if ($themeGroups !== []) {
            return $themeGroups;
        }

        /* fallback — قالب‌هایی که کاتالوگ گروه بنر ندارند */
        return [
            'index_middle_banners'   => [
                'label' => 'بنر تکی',
                'size'  => '300 × 820',
                'icon'  => 'fa-square',
            ],
            'index_middle_2_banners' => [
                'label' => 'بنر دوتایی',
                'size'  => '300 × 820',
                'icon'  => 'fa-grip-vertical',
            ],
            /* فاز ۲۰۲ — گروه «بنر سه‌تایی» به گروه‌های نمایش فرم افزودن/ویرایش بنر
               اضافه شد (همگام با فاز ۲۰۰ برنچ SaniarTheme): ویجت «بنر سه‌تایی» تم
               گروه index_middle_3_banners را می‌خواند؛ این گروه در کاتالوگ مدل
               نبود، ادمین نمی‌توانست بنری به آن متصل کند */
            'index_middle_3_banners' => [
                'label' => 'بنر سه‌تایی',
                'size'  => '300 × 540',
                'icon'  => 'fa-grip-lines-vertical',
            ],
            'index_middle_4_banners' => [
                'label' => 'بنر چهارتایی',
                'size'  => '300 × 820',
                'icon'  => 'fa-grip',
            ],
            'index_slider_banners'   => [
                'label' => 'بنر کنار اسلایدر اصلی',
                'size'  => '428 × 856',
                'icon'  => 'fa-images',
            ],
            'index_highest_banner'   => [
                'label' => 'بنر تکی بالای هدر',
                'size'  => '1352 × 60',
                'icon'  => 'fa-window-maximize',
            ],
        ];
    }

    /**
     * موقعیت‌های نمایش بنر.
     *
     * فاز ۲۲۷ — «بر اساس قالب فعال» از bannerGroupsPlace کانفیگ قالب؛
     * اگر قالب تعریف نکرده باشد، کاتالوگ ثابت زیر استفاده می‌شود.
     */
    public static function availablePlaces(): array
    {
        $themePlaces = function_exists('theme_banner_places')
            ? theme_banner_places()
            : [];

        if ($themePlaces !== []) {
            return $themePlaces;
        }

        return [
            'index_banners_place1' => 'گروه اول',
            'index_banners_place2' => 'گروه دوم',
            'index_banners_place3' => 'گروه سوم',
            'index_banners_place4' => 'گروه چهارم',
        ];
    }

    /* -----------------------------------------------------------------
     |  اسکوپها و متدهای جستجو                                       |
     ----------------------------------------------------------------- */

    public function scopeOnPage($query, string $page)
    {
        return $query->whereJsonContains('pages', $page);
    }

    public function scopeInGroup($query, string $group)
    {
        return $query->whereJsonContains('groups', $group);
    }

    public function scopeInPlace($query, string $place)
    {
        return $query->whereJsonContains('places', $place);
    }

    public static function forPage(string $page): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->orderBy('ordering')
            ->get();
    }

    public static function forPageAndGroup(string $page, string $group): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->whereJsonContains('groups', $group)
            ->orderBy('ordering')
            ->get();
    }

    public static function forPageAndPlace(string $page, string $place): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->whereJsonContains('places', $place)
            ->orderBy('ordering')
            ->get();
    }

    public static function forPageGroupPlace(string $page, string $group, string $place): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->whereJsonContains('groups', $group)
            ->whereJsonContains('places', $place)
            ->orderBy('ordering')
            ->get();
    }

    /* -----------------------------------------------------------------
     |  متدهای کمکی نمایش                                            |
     ----------------------------------------------------------------- */

    public function pageLabels(): array
    {
        $all = static::availablePages();
        return array_map(fn ($key) => $all[$key] ?? $key, $this->pages ?: []);
    }

    public function groupLabels(): array
    {
        $all = static::availableGroups();
        return array_map(
            fn ($key) => ($all[$key]['label'] ?? $key) . ' (' . ($all[$key]['size'] ?? '') . ')',
            $this->groups ?: []
        );
    }

    public function placeLabels(): array
    {
        $all = static::availablePlaces();
        return array_map(fn ($key) => $all[$key] ?? $key, $this->places ?: []);
    }

    /**
     * فاز ۲۵۵ — برچسب فارسی «صفحه‌های هدف صفحه‌ساز» برای نمایش در فهرست‌ها.
     * خالی = همهٔ صفحه‌ها.
     */
    public function widgetPageLabels(): array
    {
        $ids = array_map('intval', $this->widget_page_ids ?: []);

        if ($ids === []) {
            return ['همهٔ صفحه‌ها'];
        }

        $all = static::widgetPageOptions();

        return array_map(fn ($id) => $all[$id] ?? ('صفحهٔ صفحه‌ساز #'.$id), $ids);
    }
}
