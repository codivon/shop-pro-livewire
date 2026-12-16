<?php

namespace Themes\NexusTheme\src\Console;

use App\Models\Widget;
use App\Models\WidgetOption;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * فاز بازسازی ویجت‌ها — دستور مدیریتی تم NexusTheme
 *
 * کاربرد (روی سرور، در ریشهٔ پروژه):
 *   php artisan nexus:reset-widgets          → هر دو صفحه (home + posts)
 *   php artisan nexus:reset-widgets home     → فقط صفحهٔ اصلی
 *   php artisan nexus:reset-widgets posts    → فقط مجله
 *
 * کاری که می‌کند:
 *   ۱) همهٔ ردیف‌های widgets (و widget_options) متعلق به همین تم را برای صفحهٔ
 *      خواسته‌شده حذف می‌کند (ابزارک‌های اضافه‌شدهٔ آزمایشی/خراب پاک می‌شوند).
 *   ۲) بر اساس کاتالوگ تم (config/HomeWidgets.php و config/PostsWidgets.php)
 *      برای «تمام» ابزارک‌های ثبت‌شده، یک نمونه با ترتیبِ خودِ کاتالوگ می‌سازد؛
 *      یعنی چیزی شبیه چیدمان پیش‌فرض قالب HTML (سکشن‌های index.html /
 *      blog.html — NX-01..NX-27 / NB-01..NB-07).
 *      دو ویؤ قدیمی (w04-two-banners برای پروفایل کاربر و b15-tags-cloud
 *      برای سایدبار مقاله) عمداً نگه داشته شده‌اند چون خارج از سیستم ویجت
 *      مستقیماً include می‌شوند؛ در کاتالوگ نیستند و seed نمی‌شوند.
 *   ۳) مقادیر گزینه‌ها را ست نمی‌کند تا در اجرا «پیش‌فرض کانفیگ» اعمال شود؛
 *      فقط دو استثنا:
 *        - گزینه‌های دسته‌بندی (product_categories/post_categories) با value='off'
 *          ساخته می‌شوند تا فیلتر دسته خوانا باشد.
 *        - گزینهٔ fallback_image ویجت‌های بنری، با تصاویر واقعی قالب HTML
 *          پر می‌شود تا بنرها حتی بدون آپلود مدیر، مثل قالب دیده شوند.
 */
class NexusResetWidgetsCommand extends Command
{
    protected $signature = 'nexus:reset-widgets
                            {page? : صفحهٔ موردنظر (home یا posts) — خالی = هر دو صفحه}';

    protected $description = 'بازسازی مرتب ابزارک‌های تم NexusTheme — حذف نمونه‌های قبلی و افزودن تمام ویجت‌های کانفیگ با ترتیب پیش‌فرض';

    /** تصاویر واقعی قالب HTML برای فال‌بک بنرها (از assets/img/products قالب)
     *  مسیر نسبت به public (پس از انتشار دارایی‌های تم): themes/NexusTheme/img/products/... */
    protected array $templateBannerImages = [
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
        'themes/NexusTheme/img/hero-rig.jpg',
    ];

    public function handle(): int
    {
        $theme = function_exists('current_theme_name')
            ? (string) current_theme_name()
            : (string) config('front.theme_name', 'NexusTheme');

        $pages = ['home', 'posts'];

        $requested = (string) $this->argument('page');
        if ($requested !== '') {
            if (! in_array($requested, ['home', 'posts'], true)) {
                $this->error("صفحهٔ نامعتبر است: «{$requested}» — فقط home یا posts.");

                return self::FAILURE;
            }

            $pages = [$requested];
        }

        $this->info("تم فعال: {$theme}");

        if (! $this->confirm('همهٔ ابزارک‌های این تم در صفحهٔ خواسته‌شده حذف و از نو ساخته می‌شوند. ادامه می‌دهید؟', true)) {
            $this->comment('لغو شد.');

            return self::SUCCESS;
        }

        foreach ($pages as $page) {
            $templates = config("front.{$page}-widgets", []);

            if (! is_array($templates) || $templates === []) {
                $this->warn("صفحهٔ «{$page}»: هیچ ابزارکی در کانفیگ تم ثبت نشده است — رد شد.");

                continue;
            }

            $viewPrefix = $page === 'posts' ? 'front::blogs.widgets.' : 'front::widgets.';

            try {
                $summary = DB::transaction(function () use ($templates, $theme, $page, $viewPrefix) {
                    /* ۱) پاک‌سازی نمونه‌های قبلی همین تم در این صفحه
                       (حذف widget_options → pivot دسته‌ها با onDelete cascade پاک می‌شود) */
                    $oldIds = Widget::query()
                        ->where('theme', $theme)
                        ->where('page', $page)
                        ->pluck('id');

                    WidgetOption::query()->whereIn('widget_id', $oldIds)->delete();
                    Widget::query()->whereIn('id', $oldIds)->delete();

                    /* ۲) ساخت نمونهٔ جدید برای «تمام» ابزارک‌های کانفیگ، به ترتیب کانفیگ */
                    $ordering = 0;
                    $created  = 0;
                    $skipped  = 0;

                    foreach ($templates as $key => $tpl) {
                        if (! is_string($key) || $key === '' || ! is_array($tpl)) {
                            continue;
                        }

                        /* اگر ویوی ابزارک وجود ندارد (مثلاً کانفیگ و ویو هم‌خوان نبودند)
                           نمونه ساخته نمی‌شود تا صفحهٔ اصلی هرگز به خطا نخورد. */
                        if (! view()->exists($viewPrefix . $key)) {
                            $skipped++;
                            $this->warn("  - {$key}: ویو پیدا نشد، بدون ساخت رد شد.");

                            continue;
                        }

                        $ordering++;

                        $widget = Widget::create([
                            'title'     => (string) ($tpl['title'] ?? $key),
                            'key'       => $key,
                            'is_active' => true,
                            'theme'     => $theme,
                            'lang'      => app()->getLocale(),
                            'ordering'  => $ordering,
                            'page'      => $page,
                        ]);

                        /* ۳) گزینه‌ها:
                            - دسته‌بندی‌ها: value='off' (فیلتر دسته خالی)
                            - fallback_image: تصویر واقعی قالب HTML
                            - بقیهٔ گزینه‌ها: مقدار «default» کانفیگ به‌عنوان ردیف
                              ذخیره می‌شود (اگر non-empty باشد) تا ابزارک بدون
                              ویرایش مدیر، عیناً مثل قالب HTML رندر شود؛ چون
                              Widget::option() فقط ردیف‌های DB را می‌خواند و
                              پیش‌فرض کانفیگ را نمی‌بیند. */
                        $bannerIndex = 0;

                        foreach (($tpl['options'] ?? []) as $option) {
                            $type   = (string) ($option['input-type'] ?? '');
                            $optKey = (string) ($option['key'] ?? '');
                            if ($optKey === '') {
                                continue;
                            }

                            if ($type === 'product_categories' || $type === 'post_categories') {
                                $widget->options()->create(['key' => $optKey, 'value' => 'off']);

                                continue;
                            }

                            if ($type === 'file' && $optKey === 'fallback_image') {
                                $widget->options()->create([
                                    'key'   => 'fallback_image',
                                    'value' => $this->templateBannerImages[$bannerIndex % count($this->templateBannerImages)],
                                ]);
                                $bannerIndex++;

                                continue;
                            }

                            /* default کانفیگ — فقط اسکالرِ غیرخالی ذخیره می‌شود
                               (آرایه‌ها مثل گزینه‌های select هم ممکن است آرایه باشند → رد) */
                            $default = $option['default'] ?? null;
                            if (is_array($default) || $default === null || $default === '') {
                                continue;
                            }

                            $widget->options()->create([
                                'key'   => $optKey,
                                'value' => (string) $default,
                            ]);
                        }

                        $created++;
                    }

                    return ['created' => $created, 'skipped' => $skipped, 'deleted' => $oldIds->count()];
                });
            } catch (Throwable $e) {
                $this->error("صفحهٔ «{$page}» با خطا متوقف شد: " . $e->getMessage());

                return self::FAILURE;
            }

            $this->info("صفحهٔ «{$page}»: {$summary['deleted']} نمونهٔ قبلی حذف، {$summary['created']} ابزارک ساخته شد"
                . ($summary['skipped'] > 0 ? " ({$summary['skipped']} بدون ویو رد شد)" : '') . '.');
        }

        $this->comment('تمام شد — ابزارک‌ها با ترتیب کانفیگ تم در پنل قابل مشاهده و ویرایش‌اند.');

        return self::SUCCESS;
    }
}
