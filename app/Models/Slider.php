<?php

namespace App\Models;

use App\Traits\Languageable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Slider extends Model
{
    use Languageable;

    protected $guarded = ['id'];

    protected $casts = [
        'pages'           => 'array',
        'groups'          => 'array',
        'widget_page_ids' => 'array',
        /* فاز ۴ — شخصی‌سازی اختصاصی هر گروه نمایش
           ساختار: ['hero_slider' => ['btn1_url' => '/products', ...]] */
        'group_settings'  => 'array',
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
     * وگرنه فقط اسلایدرهایی که «همهٔ صفحه‌ها» (خالی) یا همین صفحه را هدف گرفته‌اند.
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
     |  کاتالوگ صفحات و گروه‌ها                                      |
     ----------------------------------------------------------------- */

    /**
     * صفحاتی که اسلایدر می‌تواند در آن‌ها نمایش داده شود.
     */
    public static function availablePages(): array
    {
        return [
            'home'    => 'صفحه اصلی',
            'posts'   => 'صفحه اصلی مقالات',
            'sellers' => 'صفحه اصلی فروشندگان',
        ];
    }

    /**
     * گروه‌های اسلایدر با ابعاد مورد نیاز تصویر.
     * کلید = مقدار ذخیره‌شده در DB
     * مقدار = ['label' => نام فارسی, 'size' => ابعاد تصویر, 'icon' => آیکون]
     *
     * فاز ۲۲۷ — گروه‌های نمایش «بر اساس قالب فعال» از کانفیگ قالب
     * (themes/{Theme}/config/general.php → sliderGroups) خوانده می‌شود؛
     * هر قالب گروه‌های اسلایدر مخصوص خودش را دارد. اگر قالبِ فعال
     * این کلید را تعریف نکرده باشد، به کاتالوگ ثابت زیر fallback می‌شود.
     */
    public static function availableGroups(): array
    {
        /* گروه‌های قالب فعال (اگر تعریف شده باشند) */
        $themeGroups = function_exists('theme_slider_groups')
            ? theme_slider_groups()
            : [];

        if ($themeGroups !== []) {
            return $themeGroups;
        }

        /* fallback — قالب‌هایی که کاتالوگ گروه اسلایدر ندارند */
        return [
            'main_sliders'      => [
                'label' => 'اسلایدر اصلی',
                'size'  => '890 × 1780',
                'icon'  => 'fa-image',
            ],
            'fullscreen_slider' => [
                'label' => 'اسلایدر تمام صفحه',
                'size'  => '600 × 1800',
                'icon'  => 'fa-expand',
            ],
            'search_sliders'    => [
                'label' => 'اسلایدر جستجو',
                'size'  => '518 × 189',
                'icon'  => 'fa-magnifying-glass',
            ],
            'coworker_sliders'  => [
                'label' => 'اسلایدر لوگو همکاران',
                'size'  => '100 × 100',
                'icon'  => 'fa-handshake',
            ],
            'sevices_sliders'   => [
                'label' => 'اسلایدر خدمات',
                'size'  => '60 × 60',
                'icon'  => 'fa-screwdriver-wrench',
            ],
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

    public function scopeDisplayedIn($query, string $page, string $group)
    {
        return $query->onPage($page)->inGroup($group);
    }

    public static function forPageAndGroup(string $page, string $group): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->whereJsonContains('groups', $group)
            ->orderBy('ordering')
            ->get();
    }

    public static function forPage(string $page): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('pages', $page)
            ->orderBy('ordering')
            ->get();
    }

    public static function forGroup(string $group): Collection
    {
        return static::where('published', true)
            ->whereJsonContains('groups', $group)
            ->orderBy('ordering')
            ->get();
    }

    /* -----------------------------------------------------------------
     |  متدهای کمکی نمایش                                            |
     ----------------------------------------------------------------- */

    /**
     * فاز ۴ — همهٔ مقادیر شخصی‌سازی ثبت‌شدهٔ یک گروه نمایش.
     * خروجی خالی یعنی ادمین چیزی تنظیم نکرده؛ ویو به تنظیمات خودش فالبک می‌کند.
     */
    public function groupSettingsFor(string $group): array
    {
        $all = is_array($this->group_settings) ? $this->group_settings : [];

        return is_array($all[$group] ?? null) ? $all[$group] : [];
    }

    /**
     * فاز ۴ — مقدار یک فیلد شخصی‌سازیِ گروه با فالبک.
     * مثال: $slider->groupSetting('hero_slider', 'btn1_url', '/products')
     */
    public function groupSetting(string $group, string $key, ?string $default = null): ?string
    {
        $value = $this->groupSettingsFor($group)[$key] ?? null;

        return ($value === null || trim((string) $value) === '')
            ? $default
            : (string) trim($value);
    }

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
