<?php

use App\Models\Banner;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Widget;
use App\Models\Brand;
use App\Models\Comment;
use App\Models\Review;
use App\Models\Seller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\WidgetRegistry;
use App\Models\Tag;

/*
 * گارد یکتایی لود helpers قالب تم ویترین (VITRIN)
 * اگر این فایل به هر دلیل دوباره include شود (مثلاً از مسیر دیگر یا
 * provider تکراری)، توابع دوباره تعریف نمی‌شوند و از «Cannot redeclare
 * function» جلوگیری می‌شود.
 */
if (defined('NX_THEME_HELPERS_LOADED')) {
    return;
}
define('NX_THEME_HELPERS_LOADED', 1);

/**
 * FIX مقیاس: middleware throttle فقط در production — در تست/محیط تست محدودیتی نیست.
 */
if (!function_exists('production_throttle')) {
function production_throttle(string $limiter): string
{
    return app()->environment('production') ? 'throttle:' . $limiter : '';
}
}

/**
 * شناسه‌های دسته‌های فیلتر ویجت — همهٔ دسته‌ها در «یک کوئری» + زیردرخت از مپ کش‌شده
 * (جایگزین Category::find + allChildCategories بازگشتی به‌ازای هر دسته = N+1)
 */
if (!function_exists('front_widget_category_ids')) {
function front_widget_category_ids($category_filter, bool $withSubCategories = true): array
{
    if (! $category_filter || ! $category_filter->hasCategory()) {
        return [];
    }

    $ids = $category_filter->categories()->pluck('categories.id');

    $categoriesById = Category::whereIn('id', $ids)->get()->keyBy('id');

    $categories = [];

    foreach ($ids as $id) {
        $category = $categoriesById->get($id);

        if (! $category) {
            continue;
        }

        if ($withSubCategories) {
            $categories = array_merge($categories, front_category_subtree_ids($category));
        } else {
            $categories[] = $category->id;
        }
    }

    return array_values(array_unique($categories));
}
}

/**
 * فرزندان منتشرشدهٔ یک دسته — اگر relation ازقبل لود شده باشد (منو/ویجت)
 * بدون کوئری پاسخ می‌دهد؛ وگرنه یک کوئری (رفتار قدیم getCategories).
 */
if (!function_exists('front_category_children')) {
function front_category_children($category)
{
    if (! $category) {
        return collect();
    }

    if ($category->relationLoaded('categories')) {
        return $category->categories->where('published', true)->values();
    }

    return $category->categories()->published()->get();
}
}

/**
 * درصد تخفیف محصول از رابطهٔ lowestPrice (Price::discount).
 * ستون discount در جدول products وجود ندارد؛ این تابع امن نوشته شده تا اگر
 * رابطه خالی بود یا ساختارش تغییر کرد، به‌جای خطا null برگرداند (نشان مخفی می‌شود).
 */
if (!function_exists('front_product_discount_percent')) {
function front_product_discount_percent($product)
{
    try {
        $lowestPrice = $product->lowestPrice;

        if (is_object($lowestPrice) && ! $lowestPrice instanceof \Illuminate\Support\Collection && method_exists($lowestPrice, 'discount')) {
            return $lowestPrice->discount();
        }
    } catch (\Throwable $e) {
        return null;
    }

    return null;
}
}

/**
 * مهر تازگیِ محصول/قیمت برای باطل‌کردن کش ویجت‌ها:
 * وقتی ادمین محصولی را شگفت‌انگیز می‌کند یا قیمت/تخفیف می‌گذارد، updated_at خودِ
 * ویجت عوض نمی‌شود و خروجی کش‌شده (تا ۵ دقیقه) کهنه می‌ماند؛ کاربر مجبور بود
 * ویجت را غیرفعال/فعال کند. این مهر (ماکسیمم updated_at محصولات + جدول قیمت‌ها)
 * در کلید کش همهٔ ویجت‌ها شرکت می‌کند تا هر تغییر محصول/قیمت، کلید را عوض کند و
 * خروجی ویجت حداکثر ۶۰ ثانیه بعد رفرش شود — بدون دست‌زدن به ویجت.
 * خودِ مهر ۶۰ ثانیه کش می‌شود تا به‌ازای هر ویجت کوئری سنگین اجرا نشود.
 */
if (!function_exists('front_products_freshness')) {
function front_products_freshness(): string
{
    try {
        return Cache::remember('front.products.freshness', 60, function () {
            $stamp = (string) Product::query()->max('updated_at');

            try {
                /* نام جدول قیمت‌ها از خود رابطهٔ lowestPrice خوانده می‌شود
                   (بدون هاردکد)؛ اگر جدول در دسترس نبود، مهر محصول کافی است */
                $priceTable = (new Product())->lowestPrice()->getRelated()->getTable();
                $priceStamp = DB::table($priceTable)->max('updated_at');
                if ($priceStamp) {
                    $stamp .= '|' . $priceStamp;
                }
            } catch (\Throwable $e) {
                /* بی‌اهمیت — مهر محصولات کافی است */
            }

            return $stamp;
        });
    } catch (\Throwable $e) {
        return '0';
    }
}
}

/* ==========================================================================
 * لایهٔ دادهٔ ابزارک‌های تم ویترین (VITRIN)
 * ------------------------------------------------------------
 * نسخهٔ W-01..W-90 (صفحهٔ اصلی) و B-01..B-42 (مجله)
 * هر ویجتِ قالب = یک ابزارک با تنظیمات شخصی‌سازی کامل.
 * جایگزینِ کاملِ سوییچ قدیمی get_widget_uncached — هر ویو با فراخوانِ
 * مستقیم همین توابع دادهٔ خودش را می‌سازد (کش ۵ دقیقه‌ای با کلید widget.id).
 * ========================================================================== */

if (!function_exists('nexus_data_version')) {
/**
 * نسخهٔ دادهٔ فرانت — با هر تغییر بنر/اسلایدر/محصول یک بار جلو می‌رود
 * (ThemeServiceProvider رویدادهای مدل را ثبت می‌کند) تا کشِ ۵ دقیقه‌ای
 * ابزارک‌ها بی‌درنگ باطل شود؛ قبلاً تا ۵ دقیقه دادهٔ کهنه (مثلاً «هنوز
 * بنر اصلی نمایش داده نمی‌شود») دیده می‌شد.
 */
function nexus_data_version(): int
{
    try {
        return (int) Cache::get('nx.data.version', 0);
    } catch (\Throwable $e) {
        return 0;
    }
}
}

if (!function_exists('nexus_widget_remember')) {
/**
 * کشِ کوتاهِ دادهٔ هر ابزارک (۵ دقیقه) — کلید شامل id و updated_at ویجت
 * و نسخهٔ دادهٔ فرانت (فاز ۲۵۸) تا تغییر بنر/اسلایدر/محصول بی‌درنگ دیده شود.
 * برای منبع «بازدیدهای اخیر کاربر» از بیرون این تابع bypass می‌شود.
 */
function nexus_widget_remember($widget, string $suffix, \Closure $cb)
{
    try {
        $key = 'nx.w.' . ($widget->id ?? '0') . '.' . $suffix . '.'
            . ($widget->updated_at ? $widget->updated_at->timestamp : 0)
            . '.v' . nexus_data_version();
        return Cache::remember($key, 300, $cb);
    } catch (\Throwable $e) {
        return $cb();
    }
}
}

if (!function_exists('nexus_section_attrs')) {
/**
 * کلاس/استایلِ wrapper بخش از گزینه‌های ابزارک (bg_style / container / mt / mb).
 * خروجی: ['class' => ..., 'style' => ..., 'wrap' => bool]
 */
function nexus_section_attrs($widget): array
{
    /* فاز ۲۶۴ نسخهٔ ۲ — خواندن با فالبک به پیش‌فرض کانفیگ (نصب‌های موجود) */
    $bg      = (string) nexus_copt($widget, 'bg_style', 'none');
    $bgCustom = (string) nexus_copt($widget, 'bg_custom', '');
    $wrap    = (string) nexus_copt($widget, 'container', 'wrap') !== 'full';
    /* فاز ۲۵۶ — فاصلهٔ اضافی از بالا (mt) و از پایین (mb) بر حسب پیکسل */
    $mt      = (int) nexus_copt($widget, 'mt', 0);
    $mb      = (int) nexus_copt($widget, 'mb', 0);

    $class  = ['nx-section', 'nx-wsec'];
    $style  = [];

    $gradients = ['grad-red', 'grad-gold', 'grad-dark', 'grad-green'];
    $softs = [
        'soft-red'    => 'var(--magenta-dim)',
        'soft-orange' => 'var(--orange-soft)',
        'soft-gold'   => 'var(--amber-dim)',
        'soft-violet' => 'var(--violet-soft)',
        'soft-teal'   => 'var(--teal-soft)',
        'soft-green'  => 'var(--green-soft)',
        'soft-pink'   => 'var(--magenta-dim)',
    ];

    if (in_array($bg, $gradients, true)) {
        $class[] = 'nx-grad-' . substr($bg, 5); // grad-red → nx-grad-red
        $class[] = 'nx-wsec-bg';
    } elseif (isset($softs[$bg])) {
        $style[] = 'background:' . $softs[$bg];
        $class[] = 'nx-wsec-soft';
    } elseif ($bg === 'panel') {
        $style[] = 'background:var(--surface)';
        $class[] = 'nx-wsec-panel';
    } elseif ($bg === 'pbox') {
        $style[] = 'background:var(--surface)';
        $class[] = 'nx-wsec-panel';
        $class[] = 'nx-wsec-pbox';
    } elseif ($bg === 'wrap' || $bg === 'none') {
        // بدون پس‌زمینه — همان رفتار قدیمی
    }

    if ($bgCustom !== '') {
        $style[] = 'background:' . $bgCustom;
    }
    if ($mt > 0) {
        $style[] = 'margin-top:' . $mt . 'px';
    }
    if ($mb > 0) {
        $style[] = 'margin-bottom:' . $mb . 'px';
    }

    return [
        'class' => implode(' ', array_unique($class)),
        'style' => $style ? implode(';', $style) : '',
        'wrap'  => $wrap,
    ];
}
}

if (!function_exists('nexus_head_data')) {
/**
 * دادهٔ سربرگ بخش (sec-head) از گزینه‌های ابزارک.
 * اگر show_title != yes باشد false برمی‌گرداند (ویو سربرگ نمی‌سازد).
 */
function nexus_head_data($widget, string $fallbackTitle = '', string $fallbackSubtitle = '', string $fallbackIcon = 'star', string $defaultLink = '', string $defaultLinkText = 'نمایش همه')
{
    if (nexus_copt($widget, 'show_title', 'yes') !== 'yes') {
        return false;
    }

    /* فاز ۲۶۷ — اگر عنوان خالی باشد، کل سربرگ حذف می‌شود (بدون فالبک) */
    $title    = trim((string) nexus_copt($widget, 'title', ''));
    if ($title === '') {
        return false;
    }

    $subtitle = trim((string) nexus_copt($widget, 'subtitle', ''));

    /* فاز ۲۶۷ — اگر title_link خالی باشد ولی defaultLink تنظیم شده باشد،
       از defaultLink استفاده کن (برای ویجت‌های لیست مقالات → /blog/articles) */
    $link      = (string) nexus_copt($widget, 'title_link', '');
    $link      = $link !== '' ? $link : $defaultLink;
    $link_text = (string) (nexus_copt($widget, 'title_link_text', '') ?: $defaultLinkText);

    return [
        'title'     => $title,
        'subtitle'  => $subtitle !== '' ? $subtitle : $fallbackSubtitle,
        'icon'      => (string) (nexus_copt($widget, 'icon', '') ?: $fallbackIcon),
        /* فاز ۲۶۴ نسخهٔ ۲ — رنگ مستقل سرصفحه (soft-*)؛ اگر خالی بود = نام آیکون */
        'color'     => trim((string) nexus_copt($widget, 'head_color', '')),
        'link'      => $link,
        'link_text' => $link_text,
    ];
}
}

if (!function_exists('nexus_nx_head')) {
/**
 * سربرگ استاندارد سکشن‌های قالب NEXSU (nx-sec-head) — بازپوسته‌سازی ویجت‌ها.
 * قرارداد گزینه‌ها: show_title / head_tag / title / subtitle / head_glitch /
 * title_link / title_link_text / head_nav
 * خروجی: آرایه یا false (سربرگ حذف شود).
 */
function nexus_nx_head($widget, string $fallbackTitle = '', string $fallbackTag = '', string $fallbackSubtitle = '', string $defaultLink = '', string $defaultLinkText = '')
{
    if ((string) nexus_copt($widget, 'show_title', 'yes') !== 'yes') {
        return false;
    }

    $title = trim((string) nexus_copt($widget, 'title', ''));
    if ($title === '') {
        $title = trim($fallbackTitle);
    }
    if ($title === '') {
        return false;
    }

    $link = (string) nexus_copt($widget, 'title_link', '');
    $link = $link !== '' ? $link : $defaultLink;

    return [
        'tag'     => trim((string) (nexus_copt($widget, 'head_tag', '') ?: $fallbackTag)),
        'title'   => $title,
        'subtitle'=> trim((string) (nexus_copt($widget, 'subtitle', '') ?: $fallbackSubtitle)),
        'glitch'  => (string) nexus_copt($widget, 'head_glitch', '') === 'yes',
        'link'    => $link,
        'link_text' => (string) (nexus_copt($widget, 'title_link_text', '') ?: $defaultLinkText),
        'nav'     => (string) nexus_copt($widget, 'head_nav', 'no') === 'yes',
    ];
}
}

if (!function_exists('nexus_parse_lines')) {
/**
 * تجزیهٔ فیلدهای چندخطی ویجت‌های جدید («هر خط: a|b|c»).
 * خروجی: آرایهٔ آرایه‌ها؛ خطوط خالی حذف می‌شوند. تگ‌های HTML سانسور می‌شوند.
 */
function nexus_parse_lines($raw): array
{
    $out = [];
    foreach (preg_split('/\r\n|\r|\n/', (string) $raw) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $out[] = array_map(function ($part) {
            return trim(strip_tags($part));
        }, explode('|', $line));
    }
    return $out;
}
}

if (!function_exists('nexus_widget_file')) {
/**
 * URL تصویر گزینهٔ file یک ابزارک — اگر خالی بود فالبک قالب برمی‌گردد.
 * مسیرهای قدیمی «themes/NexusTheme/src/resources/assets/...» نرمال می‌شوند.
 */
function nexus_widget_file($widget, string $optionKey, string $themeFallback = ''): string
{
    $v = trim((string) nexus_copt($widget, $optionKey, ''));
    if ($v !== '') {
        return nexus_media_url($v);
    }
    return $themeFallback !== '' ? theme_asset('img/' . $themeFallback) : asset('/no-image-product.svg');
}
}

if (!function_exists('nexus_widget_image_source')) {
/**
 * فاز ۲۱ — منبع یکسان تصویر برای همهٔ ابزارک‌های آپلودردار.
 * ---------------------------------------------------------------------------
 * اولویت نهایی (قرارداد ثابت همهٔ آپلودردارهای تم):
 *   ۱) آدرس URL (فیلد *_url — خارجی/داخلی)
 *   ۲) فایل آپلودی (فیلد input-type:file — از /uploads/widgets/…)
 *   ۳) تصویر کالا (فیلد شناسهٔ کالای انتخابی؛ یا فالبک «پیش‌فرض زیبا» مثل
 *      newest/mostviewed وقتی هیچ‌کدام از URL/فایل ست نشده باشد)
 *   ۴) تصویر پیش‌فرض قالب (theme)
 *
 * ریشهٔ باگ «تصویر آپلودی نمایش داده نمی‌شود» در NX-09 همین بود که کالای
 * فالبک همیشه یک کالا می‌گرفت و روی فایل اولویت پیدا می‌کرد.
 *
 * خروجی: ['url' => string, 'raw' => string, 'kind' => url|file|product|theme]
 */
function nexus_widget_image_source($widget, array $cfg): array
{
    $urlKey  = (string) ($cfg['url'] ?? '');
    $fileKey = (string) ($cfg['file'] ?? '');
    $prodKey = (string) ($cfg['product'] ?? '');
    $theme   = (string) ($cfg['theme'] ?? '');
    $w       = (int) ($cfg['w'] ?? 0);
    $h       = (int) ($cfg['h'] ?? 0);

    $url = $urlKey !== '' ? trim((string) nexus_copt($widget, $urlKey, '')) : '';
    if ($url !== '') {
        return ['url' => $url, 'raw' => $url, 'kind' => 'url'];
    }

    $file = $fileKey !== '' ? trim((string) nexus_copt($widget, $fileKey, '')) : '';
    if ($file !== '') {
        /* خط لولهٔ تصویر تم (نسبت ابعاد نمایش) برای فایل‌های آپلودی هم اجرا شود —
           nexus_img روی مسیر خام اجرا می‌شود؛ URL مطلق خارجی به خط لوله نمی‌رود */
        if ($w >= 8 && $h >= 8 && !preg_match('/^(https?:)?\/\//i', $file)) {
            $url = nexus_img($file, $w, $h);
        } else {
            $url = nexus_media_url($file);
        }
        return ['url' => $url, 'raw' => $file, 'kind' => 'file'];
    }

    /* کالا فقط وقتی URL و فایل خالی‌اند خوانده می‌شود */
    if ($prodKey !== '') {
        $prod = null;
        try {
            $prod = nexus_widget_product_by_id($widget, $prodKey, (string) ($cfg['product_fallback'] ?? 'newest'));
        } catch (\Throwable $e) {
            $prod = null;
        }

        if ($prod && (string) $prod->image !== '') {
            return [
                'url'  => $w >= 8 && $h >= 8 ? nexus_img((string) $prod->image, $w, $h) : asset((string) $prod->image),
                'raw'  => (string) $prod->image,
                'kind' => 'product',
            ];
        }
    }

    return [
        'url'  => $theme !== '' ? theme_asset('img/' . $theme) : asset('/no-image-product.svg'),
        'raw'  => '',
        'kind' => 'theme',
    ];
}
}

if (!function_exists('nexus_slot')) {
/**
 * خواندن گزینهٔ اسلات شماره‌دار (slot3_title و ...)
 */
function nexus_slot($widget, int $i, string $key, $default = null)
{
    $v = nexus_copt($widget, 'slot' . $i . '_' . $key, $default);
    if (is_string($v)) {
        $v = trim($v);
    }
    return ($v === '' || $v === null) ? $default : $v;
}
}

if (!function_exists('nexus_media_url')) {
/**
 * URL نهایی یک مسیر رسانهٔ ذخیره‌شده در DB (اسلایدر/بنر).
 * نسخه‌های قدیمیِ ردیف‌ها «themes/NexusTheme/src/resources/assets/...»
 * را نوشته بودند؛ مسیر منتشرشده روی public برابر «themes/NexusTheme/...»
 * است، پس پیشوند قدیمی اینجا سالم می‌شود (بدون نیاز به اجرای مجدد reset).
 */
function nexus_media_url($path): string
{
    $v = trim((string) $path);

    if ($v === '') {
        return asset('/no-image-product.svg');
    }

    return asset((string) preg_replace('#^themes/NexusTheme/src/resources/assets/#', 'themes/NexusTheme/', $v));
}
}

if (!function_exists('nexus_fallback_image')) {
/**
 * فال‌بک تصویر بنر — مقدار گزینهٔ fallback_image با نرمال‌سازی مسیر.
 * نسخه‌های قدیمیِ ردیف‌ها «themes/NexusTheme/src/resources/assets/...»
 * را نوشته بودند؛ مسیر منتشرشده روی public برابر
 * «themes/NexusTheme/...» است، پس پیشوند قدیمی اینجا سالم می‌شود
 * (بدون نیاز به اجرای مجدد reset، عکس‌ها درست نمایش داده می‌شوند).
 */
function nexus_fallback_image($widget): string
{
    $v = trim((string) ($widget->options->where('key', 'fallback_image')->first()->value ?? ''));

    return (string) preg_replace('#^themes/NexusTheme/src/resources/assets/#', 'themes/NexusTheme/', $v);
}
}

if (!function_exists('nexus_slot_visible')) {
/**
 * آیا اسلات i روشن است؟ (فیلد را «پُر» بودن تعیین می‌کند؛ چیزی که خالی
 * ثبت نشده در پنل هم نمایش داده نمی‌شود)
 */
function nexus_slot_visible($widget, int $i, array $requiredKeys): bool
{
    foreach ($requiredKeys as $k) {
        if ((string) nexus_slot($widget, $i, $k, '') !== '') {
            return true;
        }
    }
    return false;
}
}

if (!function_exists('nexus_widget_category_ids')) {
/**
 * شناسه‌های دستهٔ انتخاب‌شده در گزینهٔ category-option ابزارک (همراه زیرشاخه‌ها)
 */
function nexus_widget_category_ids($widget, string $optionKey = 'product_categories', bool $withSub = true): array
{
    $filter = $widget->options->where('key', $optionKey)->first();

    return front_widget_category_ids($filter, $withSub);
}
}

if (!function_exists('nexus_widget_products')) {
/**
 * محصولات یک ابزارک — بر پایهٔ گزینه‌های source/count/only_* / product_categories.
 * $overrides اجازه می‌دهد ویو مقدار گزینه‌ای را موقتاً override کند
 * (مثلاً تب دوم و05 با source متفاوت از همین تابع می‌خواند).
 */
function nexus_widget_products($widget, array $overrides = [])
{
    $opt = fn ($k, $d = null) => $overrides[$k] ?? $widget->option($k, $d);
    $source = (string) $opt('source', 'newest');

    /* منبع «بازدیدهای اخیر» وابسته به کوکیِ مرورگر است → نباید کش شود */
    if ($source === 'recent') {
        return nexus_widget_products_uncached($widget, $opt);
    }

    return nexus_widget_remember($widget, 'products.' . md5(json_encode($overrides)), function () use ($widget, $opt) {
        return nexus_widget_products_uncached($widget, $opt);
    });
}
}

if (!function_exists('nexus_widget_products_uncached')) {
function nexus_widget_products_uncached($widget, \Closure $opt)
{
    $source = (string) $opt('source', 'newest');

    $query = Product::query()
        ->with(['lowestPrice', 'category:id,title,slug', 'labels:id,title'])
        ->select('id', 'title', 'type', 'category_id', 'brand_id', 'slug', 'image', 'image_alt', 'special', 'special_end_date', 'pre_order', 'view', 'sell', 'publish_date', 'created_at')
        ->published();

    if ($opt('only_available', 'yes') === 'yes') {
        $query->available();
    }
    if ($opt('only_special', 'no') === 'yes') {
        $query->special();
    }
    if ($opt('only_discount', 'no') === 'yes') {
        $query->discount();
    }

    switch ($source) {
        case 'special':
            $query->special()->latest();
            break;

        case 'discount':
            $query->discount()->latest();
            break;

        case 'preorder':
            $query->where('pre_order', true)->latest();
            break;

        case 'mostviewed':
            $query->orderByDesc('view')->latest();
            break;

        case 'mostsale':
            $query->orderByDesc('sell')->latest();
            break;

        case 'cheapest':
        case 'expensive':
            if (Schema::hasColumn('products', 'min_price')) {
                $query->whereNotNull('min_price')
                    ->orderBy('min_price', $source === 'cheapest' ? 'asc' : 'desc');
            } else {
                $query->latest();
            }
            break;

        case 'rating':
            /* میانگین نظرات تأییدشده — زیرکوئری مرتب‌ساز */
            $query->addSelect([
                'vit_rating_avg' => \App\Models\Review::query()
                    ->selectRaw('COALESCE(AVG(rating),0)')
                    ->whereColumn('reviews.product_id', 'products.id')
                    ->where('status', 'accepted'),
            ])->orderByDesc('vit_rating_avg')->latest();
            break;

        case 'recent':
            /* بازدیدهای اخیر کاربر (کوکی vit_recent_products — theme.js) */
            $ids = nexus_recent_product_ids();
            if (empty($ids)) {
                $query->latest();
            } else {
                $query->whereIn('id', $ids);
                /* حفظ ترتیب کوکی */
                $query->orderByRaw('FIELD(id, ' . implode(',', array_map('intval', $ids)) . ')');
            }
            break;

        case 'newest':
        default:
            $query->latest();
            break;
    }

    /* فیلتر دسته‌ها (همراه زیرشاخه‌ها) */
    $ids = $opt('category_ids', null);
    if ($ids === null) {
        $ids = $widget ? nexus_widget_category_ids($widget, 'product_categories') : [];
    }
    if (!empty($ids)) {
        $query->where(function ($q) use ($ids) {
            $q->whereIn('category_id', $ids);
        });
    }

    $count = max(1, (int) $opt('count', 8) ?: 8);

    return $query->take($count)->get();
}
}

if (!function_exists('nexus_widget_product_filters')) {
/**
 * فاز ۲۵ — گزینه‌های استاندارد فیلتر محصولات یک ویجت → آرایهٔ override
 * برای nexus_widget_products: «مرتب‌سازی بر اساس» (sort) + فیلترهای
 * ویژه/تخفیف‌خورده/فقط‌موجود + هر override صریح ویو.
 * سازگاری روبه‌جلو:
 *  • ویجت‌های قدیمی فقط «special_only» دارند → فالبک می‌شود؛
 *  • کلید sort ذخیره‌نشده یا نامعتبر → فالبک به $defaultSort (و نه به
 *    کلید source، چون بعضی ویجت‌ها مثل nx20 معنای دیگری برای source دارند).
 */
function nexus_widget_product_filters($widget, array $base = [], string $defaultSort = 'newest', string $defaultSpecial = 'no'): array
{
    $opt = static fn (string $k, string $d = ''): string => (string) nexus_copt($widget, $k, $d);
    $yes = static fn (string $v, string $d): string => $v === 'yes' ? 'yes' : ($v === 'no' ? 'no' : $d);

    $known = ['newest', 'mostviewed', 'mostsale', 'cheapest', 'expensive', 'rating', 'special', 'discount', 'preorder', 'recent'];
    $sort = $opt('sort');
    if (! in_array($sort, $known, true)) {
        $legacy = $opt('source');
        $sort = in_array($legacy, $known, true) ? $legacy : $defaultSort;
    }

    return array_merge([
        'source'         => $sort,
        'only_special'   => $yes($opt('only_special'), $yes($opt('special_only'), $defaultSpecial)),
        'only_discount'  => $yes($opt('only_discount'), 'no'),
        'only_available' => $yes($opt('only_available'), 'yes'),
    ], $base);
}
}

if (!function_exists('nexus_recent_product_ids')) {
/**
 * شناسه‌های کالاهایی که کاربر اخیراً دیده (کوکی vit_recent_products —
 * در theme.js هنگام بازدید صفحهٔ محصول ست می‌شود)؛ حداکثر ۱۲ مورد.
 */
function nexus_recent_product_ids(): array
{
    try {
        $raw = (string) request()->cookie('vit_recent_products', '');
        if ($raw === '') {
            return [];
        }
        $ids = array_filter(array_map('intval', explode(',', $raw)), fn ($v) => $v > 0);

        return array_slice(array_values(array_unique($ids)), 0, 12);
    } catch (\Throwable $e) {
        return [];
    }
}
}

if (!function_exists('nexus_widget_posts')) {
/**
 * مقالات یک ابزارک مجله — بر پایهٔ source/post_type/post_categories/count
 */
function nexus_widget_posts($widget, array $overrides = [])
{
    return nexus_widget_remember($widget, 'posts.' . md5(json_encode($overrides)), function () use ($widget, $overrides) {
        $opt = fn ($k, $d = null) => $overrides[$k] ?? $widget->option($k, $d);

        $query = \App\Models\Post::query()
            ->with(['admin', 'categories'])
            ->published();

        switch ((string) $opt('source', 'latest')) {
            case 'mostviewed':
                $query->orderByDesc('view');
                break;

            case 'mostcommented':
                $query->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
                    ->orderByDesc('accepted_comments_count');
                break;

            case 'editor_pick':
                $query->editorPick()->latest();
                break;

            case 'category':
                $ids = nexus_widget_category_ids($widget, 'post_categories');
                if (!empty($ids)) {
                    $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids));
                } else {
                    $query->latest();
                }
                break;

            case 'latest':
            default:
                $query->latest();
                break;
        }

        $postType = (string) $opt('post_type', 'all');
        if (in_array($postType, ['text', 'video', 'podcast'], true)) {
            $query->where('post_type', $postType);
        }

        $count = max(1, (int) $opt('count', 6) ?: 6);

        return $query->take($count)->get();
    });
}
}

if (!function_exists('nexus_widget_posts_paginated')) {
/**
 * لیست اصلی صفحه‌بندی‌شدهٔ مجله (ویجت b04/b05) — با احترام به ?cat و ?sort
 */
function nexus_widget_posts_paginated($widget, ?int $perPage = null)
{
    $perPage = $perPage ?: max(1, (int) $widget->option('per_page', 9) ?: 9);

    $query = \App\Models\Post::query()->with(['admin', 'categories'])->published();

    if ($widget->option('respect_filters', 'yes') === 'yes') {
        $cat = request()->filled('cat')
            ? \App\Models\Category::where('slug', request('cat'))->first()
            : null;
        if ($cat) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $cat->id));
        }

        $ids = nexus_widget_category_ids($widget, 'post_categories');
        if (!empty($ids)) {
            $query->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids));
        }

        switch ((string) request('sort', 'latest')) {
            case 'most_viewed':
                $query->orderByDesc('view');
                break;
            case 'most_popular':
                $query->withCount('likes')->orderByDesc('likes_count');
                break;
            case 'most_commented':
                $query->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
                    ->orderByDesc('accepted_comments_count');
                break;
            case 'editor_pick':
                $query->where('is_editor_pick', true)->latest();
                break;
            default:
                $query->latest();
        }
    } else {
        $source = (string) $widget->option('source', 'latest');
        if ($source === 'mostviewed') {
            $query->orderByDesc('view');
        } elseif ($source === 'mostcommented') {
            $query->withCount(['acceptedComments' => fn ($q) => $q->where('status', 'accepted')])
                ->orderByDesc('accepted_comments_count');
        } else {
            $query->latest();
        }
    }

    return $query->paginate($perPage)->withQueryString();
}
}

/**
 * فاز ۲۵۵ — اعمال «صفحه‌های هدف صفحه‌ساز» روی کوئری اسلایدر/بنر.
 * هر ابزارکِ صفحه‌ساز با widget_page_id خودش فیلتر می‌شود: اسلایدر/بنری که
 * «همهٔ صفحه‌ها» (خالی) یا همین صفحه را هدف گرفته نمایش داده می‌شود.
 * گارد method_exists = سازگاری با هسته‌های قدیمی‌تر که اسکوپ را ندارند.
 */
if (!function_exists('nexus_widget_page_filter')) {
function nexus_widget_page_filter($query, $widget)
{
    $wpId = is_object($widget) ? ($widget->widget_page_id ?? null) : null;

    if (! $wpId || ! method_exists($query->getModel(), 'scopeForWidgetPage')) {
        return $query;
    }

    return $query->forWidgetPage($wpId);
}
}

/**
 * فاز ۲۵۵ — ابزارک‌های «صفحهٔ فعال» صفحه‌ساز (+ ثبت زمینهٔ تنظیمات قالب).
 * ---------------------------------------------------------------------------
 * همان الگوی فاز ۲۴۸ تم سانیار: چیدمان‌های چندگانهٔ /admin/widgets؛ فقط
 * ابزارک‌های «صفحهٔ فعال» رندر می‌شوند و پیش‌نمایش ویجت‌ساز با wp= کار می‌کند.
 * ضمناً front_widget_page_context ثبت می‌شود تا option() تنظیمات اختصاصیِ
 * همین صفحه را از تنظیمات قالب بخواند (تنظیمات بر اساس صفحه‌ها در پنل مستر).
 */
if (!function_exists('nexus_page_widgets')) {
function nexus_page_widgets(string $page): \Illuminate\Support\Collection
{
    $theme = current_theme_name();

    /* ---------- هستهٔ قدیمی (بدون صفحه‌ساز): رفتار قبلی دست‌نخورده ---------- */
    if (!class_exists(\App\Models\WidgetPage::class)
        || !\Illuminate\Support\Facades\Schema::hasTable('widget_pages')
        || !\Illuminate\Support\Facades\Schema::hasColumn('widgets', 'widget_page_id')) {
        return \App\Models\Widget::with('options')
            ->where('theme', $theme)
            ->where('is_active', true)
            ->where('page', $page)
            ->orderBy('ordering')
            ->get();
    }

    /* ---------- پیش‌نمایش ویجت‌ساز: صفحهٔ در حال ویرایش (wp=) ---------- */
    $targetPageId = null;

    if (request()->boolean('ap-preview') && request()->filled('wp')) {
        $wpId = (int) request()->query('wp');

        $admin = auth('adminPanel')->user();

        if ($wpId > 0 && $admin && $admin->can('themes.widgets')) {
            $targetPageId = \App\Models\WidgetPage::query()
                ->whereKey($wpId)
                ->where('page', $page)
                ->where('theme', $theme)
                ->value('id');
        }
    }

    /* ---------- بازدید عادی: صفحهٔ فعال بخش ---------- */
    if ($targetPageId === null) {
        $targetPageId = \App\Models\WidgetPage::activeIdFor($page, $theme);
    }

    /* فاز ۲۵۵ — تنظیمات اختصاصیِ همین صفحه روی option() سوار شود (قبل از رندر ویو) */
    if (function_exists('front_widget_page_context')) {
        front_widget_page_context($targetPageId);
    }

    return \App\Models\Widget::with('options')
        ->where('theme', $theme)
        ->where('is_active', true)
        ->where('page', $page)
        ->when(
            $targetPageId !== null,
            fn ($q) => $q->where('widget_page_id', $targetPageId),
            // هیچ صفحه‌ای وجود ندارد → ویجت‌های بدون صفحه (رفتار قدیمی)
            fn ($q) => $q->whereNull('widget_page_id')
        )
        ->orderBy('ordering')
        ->get();
}
}

if (!function_exists('nexus_widget_banners')) {
/**
 * بنرهای یک ابزارک بر پایهٔ «گروه بنر» تنظیم‌شده در خود ابزارک
 * (گروه‌ها در مدیریت بنرها — general.bannerGroups).
 * فال‌بک صفحه: اگر گروهِ این صفحه خالی بود، بنرهای همان گروه بدون محدودیت صفحه.
 */
function nexus_widget_banners($widget, ?string $group = null, ?int $count = null)
{
    $group  = $group ?: (string) $widget->option('banner_group', '');
    $count  = $count ?: max(1, (int) $widget->option('banner_count', 1) ?: 1);
    $ordering = $widget->option('banner_ordering', 'asc') === 'desc' ? 'desc' : 'asc';

    if ($group === '') {
        return collect();
    }

    return nexus_widget_remember($widget, 'banners.' . $group, function () use ($group, $count, $ordering, $widget) {
        $page = (string) ($widget->page ?: 'home');

        $query = nexus_widget_page_filter(Banner::whereJsonContains('groups', $group), $widget)
            ->where('published', true)
            ->orderBy('ordering', $ordering);

        $banners = (clone $query)
            ->where(function ($q) use ($page) {
                $q->whereJsonContains('pages', $page)
                  ->orWhereJsonContains('pages', 'all');
            })
            ->take($count)
            ->get();

        if ($banners->isEmpty()) {
            $banners = $query->take($count)->get();
        }

        /* فاز ۲۷۹ — ریشه‌کنی خطای کنسول 404 تصویر بنر:
           رکوردی که فایل تصویرش روی سرور نیست (مثلاً پس از پاک‌سازی uploads/ckeditor)
           از خروجی حذف می‌شود تا <img> شکسته رندر نشود (نمونهٔ واقعی:
           uploads/ckeditor/ig-charging-pad.webp در ویجت اینستاگرام) */
        $banners = $banners->filter(function ($vitBanner) {
            $vitImage = trim((string) $vitBanner->image);

            if ($vitImage === '' || str_starts_with($vitImage, 'http') || str_starts_with($vitImage, '//')) {
                return true;
            }

            return file_exists(public_path($vitImage));
        })->values();

        return $banners;
    });
}
}

if (!function_exists('nexus_widget_sliders')) {
/**
 * اسلایدهای یک ابزارک از گروه مشخص + فال‌بک اختیاری به fullscreen_slider
 */
function nexus_widget_sliders($widget, ?string $group = null, ?int $count = null)
{
    $group = $group ?: (string) $widget->option('slider_group', 'main_sliders');
    $count = $count ?: max(1, (int) $widget->option('slider_count', 5) ?: 5);
    $ordering = $widget->option('slider_ordering', 'asc') === 'desc' ? 'desc' : 'asc';
    $page = (string) ($widget->page ?: 'home');

    return nexus_widget_remember($widget, 'sliders.' . $group, function () use ($group, $count, $ordering, $page, $widget) {
        $query = nexus_widget_page_filter(Slider::detectLang(), $widget)
            ->whereJsonContains('groups', $group)
            ->where('published', true)
            ->orderBy('ordering', $ordering);

        $sliders = (clone $query)
            ->whereJsonContains('pages', $page)
            ->take($count)
            ->get();

        if ($sliders->isEmpty()) {
            $sliders = $query->take($count)->get();
        }

        /* فال‌بک به اسلایدر تمام‌صفحه تا ابزار هرگز خالی نماند */
        if ($sliders->isEmpty()
            && $group !== 'fullscreen_slider'
            && $widget->option('fallback_fullscreen', 'no') === 'yes') {
            $sliders = nexus_widget_page_filter(Slider::detectLang(), $widget)
                ->whereJsonContains('groups', 'fullscreen_slider')
                ->where('published', true)
                ->orderBy('ordering', $ordering)
                ->take($count)
                ->get();
        }

        return $sliders;
    });
}
}

if (!function_exists('nexus_widget_brands')) {
/**
 * برندها (پرباران‌ترین اول) — نوار برندها / همهٔ برندها
 */
function nexus_widget_brands($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 12) ?: 12);

    return nexus_widget_remember($widget, 'brands.' . $count, function () use ($count, $widget) {
        return Brand::query()
            ->withCount('products')
            ->orderByDesc('products_count')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_product_categories')) {
/**
 * دسته‌های محصول برای کاشی‌ها/چیپ‌ها — یا انتخاب ادمین یا دسته‌های show_in_index
 */
function nexus_widget_product_categories($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 10) ?: 10);

    return nexus_widget_remember($widget, 'pcats.' . $count, function () use ($count, $widget) {
        $ids = nexus_widget_category_ids($widget, 'product_categories', false);

        $query = \App\Models\Category::query()->where('type', 'productcat');

        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        } else {
            $query->where('show_in_index', 1);
        }

        return $query->orderBy('ordering')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_blog_categories')) {
/**
 * دسته‌های مجله با شمارش مقالات منتشرشده
 */
function nexus_widget_blog_categories($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 8) ?: 8);

    return nexus_widget_remember($widget, 'bcats.' . $count, function () use ($count) {
        return \App\Models\Category::query()
            ->where('type', 'postcat')
            ->whereHas('post', fn ($q) => $q->published())
            ->withCount(['post' => fn ($q) => $q->published()])
            ->orderByDesc('post_count')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_sellers')) {
/**
 * فروشندگان برتر — غرفه‌های منتشرشده با بیشترین کالای منتشرشده
 */
function nexus_widget_sellers($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 4) ?: 4);

    return nexus_widget_remember($widget, 'sellers.' . $count, function () use ($count) {
        return Seller::query()
            ->isFullActive()
            ->with(['seller_info'])
            ->withCount(['products' => fn ($q) => $q->published()])
            ->orderByDesc('products_count')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_faqs')) {
/**
 * پرسش‌های متداول منتشرشده
 */
function nexus_widget_faqs($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 6) ?: 6);

    return nexus_widget_remember($widget, 'faqs.' . $count, function () use ($count) {
        return \App\Models\Faq::query()
            ->where('published', true)
            ->orderBy('order', 'asc')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_comments')) {
/**
 * نظرات تأییدشده برای اسلایدر «نظرات مشتریان»
 *
 * فاز ۲۶۱ — رفع باگ «Column not found: 1054 Unknown column 'rating'»:
 * جدول comments ستون rating ندارد؛ امتیازها روی جدول reviews ذخیره می‌شوند.
 * ویجت w38-customer-reviews اساساً برای نمایش نظرات امتیازدار کاربران است
 * (با فیلتر min_rating و ستاره‌ها)، پس باید از Review::query() استفاده کند.
 * Review::product رابطهٔ مستقیم با Product دارد (نه polymorphic commentable).
 */
function nexus_widget_comments($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 6) ?: 6);
    $minRating = (int) $widget->option('min_rating', 0);

    return nexus_widget_remember($widget, 'comments.' . $count . '.' . $minRating, function () use ($count, $minRating) {
        /* نقدهای تأییدشدهٔ کالاهای منتشرشده — reviews دارای ستون rating است */
        $query = Review::query()
            ->with(['user:id,first_name,last_name', 'product:id,title,slug'])
            ->accepted()
            ->whereIn('product_id', Product::query()->published()->select('id'));

        if ($minRating > 0) {
            $query->where('rating', '>=', $minRating);
        }

        return $query->latest()
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_tags')) {
/**
 * تگ‌های داغ مجله
 */
function nexus_widget_tags($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 12) ?: 12);

    return nexus_widget_remember($widget, 'tags.' . $count, function () use ($count) {
        return Tag::query()
            ->withCount('posts')
            ->orderByDesc('posts_count')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_stats')) {
/**
 * آمار «به روایت عدد» — فقط شمارنده‌های فعال با یک کوئری جمعی
 */
function nexus_widget_stats($widget): array
{
    return nexus_widget_remember($widget, 'stats', function () use ($widget) {
        $stats = [];

        $stats['products'] = $widget->option('stat_products', 'yes') === 'yes'
            ? Product::query()->published()->count() : null;
        $stats['posts'] = $widget->option('stat_posts', 'yes') === 'yes'
            ? \App\Models\Post::query()->published()->count() : null;
        $stats['users'] = $widget->option('stat_users', 'yes') === 'yes'
            ? \App\Models\User::query()->count() : null;
        $stats['sellers'] = $widget->option('stat_sellers', 'yes') === 'yes'
            ? Seller::query()->isFullActive()->count() : null;
        $stats['brands'] = $widget->option('stat_brands', 'yes') === 'yes'
            ? Brand::query()->count() : null;

        /* فاز ۲۴۱ — اسلات‌های دلخواه: کلیدهای کانفیگ W-39 برابر custom{i}_title/value
           هستند (قبلاً slot{i}_title خوانده می‌شد و اسلات‌ها هرگز رندر نمی‌شدند). */
        foreach ([1, 2] as $i) {
            $t = trim((string) $widget->option('custom' . $i . '_title', ''));
            $v = trim((string) $widget->option('custom' . $i . '_value', ''));
            if ($t !== '' && $v !== '') {
                $stats['custom' . $i] = ['title' => $t, 'value' => $v];
            }
        }

        return $stats;
    });
}
}

if (!function_exists('nexus_widget_blog_stats')) {
/**
 * آمار مجله (ویجت b34)
 */
function nexus_widget_blog_stats($widget): array
{
    return nexus_widget_remember($widget, 'blogstats', function () use ($widget) {
        return [
            'posts'    => $widget->option('stat_posts', 'yes') === 'yes'
                ? \App\Models\Post::query()->published()->count() : null,
            'authors'  => $widget->option('stat_authors', 'yes') === 'yes'
                ? \App\Models\Admin::query()->whereHas('posts', fn ($q) => $q->published())->count() : null,
            'views'    => $widget->option('stat_views', 'yes') === 'yes'
                ? (int) \App\Models\Post::query()->published()->sum('view') : null,
            'comments' => $widget->option('stat_comments', 'yes') === 'yes'
                ? Comment::query()->where('commentable_type', \App\Models\Post::class)->count() : null,
        ];
    });
}
}

if (!function_exists('nexus_widget_authors')) {
/**
 * نویسندگان مجله (ویجت b14)
 */
function nexus_widget_authors($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 5) ?: 5);

    return nexus_widget_remember($widget, 'authors.' . $count, function () use ($count) {
        return \App\Models\Admin::query()
            ->whereHas('posts', fn ($q) => $q->published())
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderByDesc('posts_count')
            ->take($count)
            ->get();
    });
}
}

if (!function_exists('nexus_widget_top_commenters')) {
/**
 * برترین نظردهندگان مقالات (ویجت b37)
 */
function nexus_widget_top_commenters($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 4) ?: 4);

    return nexus_widget_remember($widget, 'topcommenters.' . $count, function () use ($count) {
        /* HAVING بدون aggregate در SQLite خطا می‌دهد → شمارش با withCount و فیلتر در PHP */
        return \App\Models\User::query()
            ->select('id', 'first_name', 'last_name')
            ->withCount(['comments' => fn ($q) => $q
                ->where('commentable_type', \App\Models\Post::class)
                ->where('status', 'accepted')])
            ->get()
            ->filter(fn ($u) => (int) $u->comments_count > 0)
            ->sortByDesc('comments_count')
            ->take($count)
            ->values();
    });
}
}

/* ==========================================================
   نمایشگرهای مشترک (formatting) — همهٔ ویوهای ابزارک
   ========================================================== */

if (!function_exists('nexus_reading_min')) {
function nexus_reading_min($post): int
{
    return max(1, (int) ceil(str_word_count(strip_tags((string) (($post->body ?: $post->content) ?? ''))) / 200));
}
}

if (!function_exists('nexus_views_fmt')) {
function nexus_views_fmt($n): string
{
    $n = (int) $n;
    $s = $n >= 1000000 ? number_format($n / 1000000, 1, '.', '') . 'M'
        : ($n >= 1000 ? number_format($n / 1000, 1, '.', '') . 'K' : (string) $n);
    return nexus_fa_num(str_replace('.', '٫', $s));
}
}

if (!function_exists('nexus_avatar_color')) {
function nexus_avatar_color($post): string
{
    $palette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
    return $palette[($post->id ?? 0) % count($palette)];
}
}

if (!function_exists('nexus_excerpt')) {
function nexus_excerpt($post, int $words = 24): string
{
    $text = trim(strip_tags((string) (($post->excerpt ?: $post->short_description ?: $post->body) ?? '')));
    if ($text === '') {
        return '';
    }
    $parts = preg_split('/\s+/u', $text) ?: [];
    if (count($parts) <= $words) {
        return $text;
    }
    return implode(' ', array_slice($parts, 0, $words)) . '…';
}
}

if (!function_exists('nexus_article_url')) {
function nexus_article_url($post): string
{
    try {
        return route('front.articles.show', ['slug' => $post->slug]);
    } catch (\Throwable $e) {
        return '#';
    }
}
}

if (!function_exists('nexus_section_head')) {
/**
 * خروجی HTML سربرگ استاندارد بخش (sec-head قالب ویترین) — استفاده در همهٔ ویوها
 */
function nexus_section_head($widget, string $fallbackTitle = '', string $fallbackSubtitle = '', string $fallbackIcon = 'star', string $defaultLink = '', string $defaultLinkText = 'نمایش همه'): string
{
    $head = nexus_head_data($widget, $fallbackTitle, $fallbackSubtitle, $fallbackIcon, $defaultLink, $defaultLinkText);

    if ($head === false || $head['title'] === '') {
        return '';
    }

    $out  = '<div class="sec-head">';
    $out .= '<div class="row g10">';
    $out .= '<span class="sec-ico soft-' . e($head['color'] !== '' ? $head['color'] : $head['icon']) . '"><svg class="ic ic18"><use href="#i-' . e($head['icon']) . '"/></svg></span>';
    $out .= '<div>';
    $out .= '<h2 class="sec-title">' . e($head['title']) . '</h2>';
    if ($head['subtitle'] !== '') {
        $out .= '<div class="sec-sub">' . e($head['subtitle']) . '</div>';
    }
    $out .= '</div></div>';

    if ($head['link'] !== '') {
        $out .= '<a class="sec-more" href="' . e($head['link']) . '">' . e($head['link_text']) . ' <svg class="ic ic14"><use href="#i-chevl"/></svg></a>';
    }

    $out .= '</div>';

    return $out;
}
}

if (!function_exists('nexus_wfull_head')) {
/**
 * خواندن گزینهٔ ابزارک با فالبک به «پیش‌فرض کانفیگ» — فاز ۲۶۴ نسخهٔ ۲
 * روی نصب‌های موجود، رکوردهای ابزارک قدیمی گزینه‌های جدید را ندارند؛
 * این helper به‌جای خالی، پیش‌فرض کاتالوگ (config.front.posts-widgets.{key})
 * را برمی‌گرداند تا ظاهر قالب بدون ذخیرهٔ مجدد در پنل درست باشد.
 */
function nexus_copt($widget, string $optionKey, $fallback = '')
{
    try {
        $stored = $widget->option($optionKey, null);
    } catch (\Throwable $e) {
        $stored = null;
    }
    if ($stored !== null && $stored !== '' && $stored !== []) {
        return $stored;
    }

    /* فاز بازپوسته‌سازی ویجت‌ها — فالبک به «هر دو» کاتالوگ صفحهٔ اصلی و مجله */
    $vitOptions = config('front.posts-widgets.' . ($widget->key ?? '') . '.options', []);
    if (empty($vitOptions)) {
        $vitOptions = config('front.home-widgets.' . ($widget->key ?? '') . '.options', []);
    }
    foreach ((array) $vitOptions as $vitOpt) {
        if (($vitOpt['key'] ?? null) === $optionKey) {
            return $vitOpt['default'] ?? $fallback;
        }
    }
    return $fallback;
}
}

if (!function_exists('nexus_wfull_head')) {
/**
 * سرصفحهٔ ویجت‌های فول‌عرض blog-2 (کلاس wfull > stitle) — فاز ۲۶۴ نسخهٔ ۲
 * مارک‌آپ قالب: <div class="stitle"><svg class="ic ic16 {color}"><use href="#i-{icon}"/></svg> {title}</div>
 * گزینه‌ها: show_title / title / stitle_icon / stitle_color
 */
function nexus_wfull_head($widget, string $fallbackTitle = '', string $fallbackIcon = 'star', string $fallbackColor = 'red'): string
{
    if (nexus_copt($widget, 'show_title', 'yes') !== 'yes') {
        return '';
    }

    /* فاز ۲۶۷ — اگر عنوان خالی باشد، کل سربرگ حذف می‌شود (بدون فالبک) */
    $title = trim((string) nexus_copt($widget, 'title', ''));
    if ($title === '') {
        return '';
    }

    $icon  = (string) (nexus_copt($widget, 'stitle_icon', '') ?: $fallbackIcon);
    $color = (string) (nexus_copt($widget, 'stitle_color', '') ?: $fallbackColor);

    return '<div class="stitle"><svg class="ic ic16 ' . e($color) . '"><use href="#i-' . e($icon) . '"/></svg> ' . e($title) . '</div>';
}
}

if (!function_exists('nexus_price_index')) {
/**
 * شاخص قیمت بازار (b13 / b44) — فاز ۲۶۴ اصلاحیه ۲ + فاز ۲۶۵ اصلاحیهٔ ۱
 * جدول products ستون price ندارد؛ میانگین «قیمت مؤثر» ردیف‌های قابل‌فروش
 * از جدول prices (فرمول syncStockAndMinPrice مدل Product) به‌ازای هر دسته.
 * تغییر٪ = مقایسه با میانگین جدول price_changes در بازهٔ چند روز گذشته.
 *
 * خروجی: فهرست مسطح از ردیف‌ها با کلیدهای label/price/change
 *  [
 *      ['label' => 'موبایل', 'price' => 12000000, 'change' => 5],
 *      ...
 *  ]
 *  change: درصد عدد صحیح (مثبت = افزایش، منفی = کاهش، صفر = ثابت)
 */
function nexus_price_index($widget, int $count = 8, int $periodDays = 7, bool $withPast = true)
{
    return nexus_widget_remember($widget, 'priceidx.' . $count . '.' . $periodDays, function () use ($widget, $count, $periodDays, $withPast) {
        $vitCats = \App\Models\Category::query()
            ->where('type', 'productcat')
            ->take(max(1, $count))
            ->get();

        $vitAvgNow = collect();
        $vitAvgPast = collect();

        if ($vitCats->count()) {
            $vitCatIdList = $vitCats->pluck('id');

            $vitProductIds = \App\Models\Product::query()
                ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $vitCatIdList))
                ->published()
                ->pluck('id');

            if ($vitProductIds->count()) {
                $vitAvgNow = \Illuminate\Support\Facades\DB::table('prices')
                    ->join('category_product', 'category_product.product_id', '=', 'prices.product_id')
                    ->whereIn('prices.product_id', $vitProductIds)
                    ->whereIn('category_product.category_id', $vitCatIdList)
                    ->where('prices.published', 1)
                    ->whereNull('prices.deleted_at')
                    ->where('prices.stock', '>', 0)
                    ->groupBy('category_product.category_id')
                    ->selectRaw("category_product.category_id as cid, AVG(IF(prices.discount_expire_at IS NULL OR DATE(prices.discount_expire_at) > NOW(), prices.discount_price, prices.regular_price)) as avg_price")
                    ->pluck('avg_price', 'cid');

                if ($withPast) {
                    $vitAvgPast = \Illuminate\Support\Facades\DB::table('price_changes')
                        ->join('category_product', 'category_product.product_id', '=', 'price_changes.product_id')
                        ->whereIn('price_changes.product_id', $vitProductIds)
                        ->whereIn('category_product.category_id', $vitCatIdList)
                        ->where('price_changes.created_at', '>=', now()->subDays(max(1, $periodDays)))
                        ->groupBy('category_product.category_id')
                        ->selectRaw("category_product.category_id as cid, AVG(price_changes.price) as avg_price")
                        ->pluck('avg_price', 'cid');
                }
            }
        }

        /* ساخت ردیف‌های مسطح با label/price/change — ترتیب دسته‌ها حفظ می‌شود */
        $vitRows = [];
        foreach ($vitCats as $vitCat) {
            $vitNow = (float) ($vitAvgNow[$vitCat->id] ?? 0);
            $vitPast = (float) ($vitAvgPast[$vitCat->id] ?? 0);
            if ($vitNow <= 0) {
                continue;
            }
            $vitChange = 0;
            if ($vitPast > 0) {
                $vitChange = (int) round(($vitNow - $vitPast) / $vitPast * 100);
            }
            $vitRows[] = [
                'label'  => $vitCat->title ?: $vitCat->name,
                'price'  => (int) round($vitNow),
                'change' => $vitChange,
            ];
        }

        return $vitRows;
    });
}
}

if (!function_exists('nexus_banner_box')) {
/**
 * خروجی HTML یک بنر (bbox قالب ویترین) با گزینه‌های ابزارک
 */
function nexus_widget_banner_box($widget, $banner, int $index = 1): string
{
    $height = (int) $widget->option('banner_height', 0);
    $radius = (int) $widget->option('banner_radius', 16);
    $fit    = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $target = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    $style  = 'border-radius:' . $radius . 'px;';
    if ($height > 0) {
        $style .= 'height:' . $height . 'px;';
    }

    /* فاز ۲۸۶ — بنر از خط لولهٔ /img/WebP عبور می‌کند؛ عکس‌های خامِ
       ckeditor (تا ۱٫۳MB) پیش از این دست‌نخورده به مرورگر می‌رسیدند و
       «Avoid enormous network payloads» PageSpeed را منفجر می‌کردند.
       1280×1280 scaleDown = پوشش کامل عرض دسکتاپ + رتینای سلول‌های ربع‌عرض. */
    $src = $banner->image ? nexus_img($banner->image, 1280, 1280) : '';
    if ($src === '') {
        return '';
    }

    return '<a class="bbox" href="' . e($banner->link ?: '#') . '"' . $target
        . ' style="' . e($style) . '" aria-label="' . e($banner->title ?: 'بنر') . '">'
        . '<img src="' . e($src) . '" alt="' . e($banner->image_alt ?: ($banner->title ?: 'بنر'))
        . '" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:' . $fit . ';border-radius:inherit">'
        . '</a>';
}
}

/* ==========================================================
   فاز ۳ — اتصال کامل ابزارک‌ها به دادهٔ واقعی فروشگاه
   (محصول انتخابی، نظرات، سفارش‌ها، آمار واقعی، تاریخچهٔ قیمت)
   ========================================================== */

if (!function_exists('nexus_text_limit')) {
/**
 * برش امن متن به طول مشخص (جایگزین str_limit حذف‌شده در لاراول ۹+) —
 * با احترام به مرز کلمات تا کلمه نصفه نماند.
 */
function nexus_text_limit(string $text, int $limit = 160): string
{
    $text = trim($text);
    if (mb_strlen($text) <= $limit) {
        return $text;
    }
    $cut = mb_substr($text, 0, $limit);
    $space = mb_strrpos($cut, ' ');

    return ($space !== false && $space > $limit * 0.6 ? mb_substr($cut, 0, $space) : $cut) . '…';
}
}

if (!function_exists('nexus_widget_product_by_id')) {
/**
 * محصول انتخابی یک ابزارک — گزینهٔ عددی {optionKey} (شناسهٔ کالا).
 * اگر شناسه نامعتبر/خالی بود، اولین محصول از منبع fallbackSource
 * (با فیلتر دسته‌های خود ابزارک) برمی‌گردد؛ اگر هیچ باشد null.
 */
function nexus_widget_product_by_id($widget, string $optionKey, string $fallbackSource = 'newest', array $extra = [])
{
    $raw = trim((string) nexus_copt($widget, $optionKey, ''));
    if ($raw !== '' && ctype_digit($raw)) {
        try {
            $product = Product::query()
                ->with(['lowestPrice', 'category:id,title,slug'])
                ->published()
                ->find((int) $raw);
            if ($product) {
                return $product;
            }
        } catch (\Throwable $e) {
        }
    }

    return nexus_widget_products($widget, array_merge([
        'source' => $fallbackSource,
        'count'  => 1,
    ], $extra))->first();
}
}

if (!function_exists('nexus_widget_reviews')) {
/**
 * نظرات تأییدشدهٔ کالاها (مودل Review) — ویجت «صدای مشتری‌ها».
 */
function nexus_widget_reviews($widget, ?int $count = null)
{
    $count = $count ?: max(1, (int) $widget->option('count', 3) ?: 3);

    return nexus_widget_remember($widget, 'reviews.' . $count, function () use ($count) {
        try {
            return \App\Models\Review::query()
                ->with(['user:id,first_name,last_name', 'product:id,title,slug,image'])
                ->where('status', 'accepted')
                ->latest()
                ->take($count)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    });
}
}

if (!function_exists('nexus_widget_orders_feed')) {
/**
 * آخرین سفارش‌های فروشگاه (ترمینال وضعیت nx17) — try/catch برای نصب‌های
 * بدون جدول سفارش.
 */
function nexus_widget_orders_feed($widget, ?int $count = null)
{
    $count = $count ?: 4;

    return nexus_widget_remember($widget, 'ordersfeed.' . $count, function () use ($count) {
        try {
            return \App\Models\Order::query()
                ->with('user:id,first_name,last_name')
                ->latest()
                ->take($count)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    });
}
}

if (!function_exists('nexus_shop_counts')) {
/**
 * شمارش‌های واقعی فروشگاه در یک کوئری‌بستهٔ کش‌شده — نوار اعتماد (nx02)،
 * ترمینال وضعیت (nx17)، اکسی‌پس (nx23) و هیرو (nx01).
 */
function nexus_shop_counts($widget): array
{
    return nexus_widget_remember($widget, 'shopcounts', function () {
        $out = [
            'products' => 0,
            'brands'   => 0,
            'sellers'  => 0,
            'posts'    => 0,
            'users'    => 0,
            'orders'   => 0,
            'reviews'  => 0,
        ];
        foreach ([
            'products' => fn () => Product::query()->published()->count(),
            'brands'   => fn () => Brand::query()->count(),
            'sellers'  => fn () => Seller::query()->isFullActive()->count(),
            'posts'    => fn () => \App\Models\Post::query()->published()->count(),
            'users'    => fn () => \App\Models\User::query()->count(),
            'orders'   => fn () => \App\Models\Order::query()->count(),
            'reviews'  => fn () => \App\Models\Review::query()->where('status', 'accepted')->count(),
        ] as $nxKey => $nxCall) {
            try {
                $out[$nxKey] = (int) $nxCall();
            } catch (\Throwable $e) {
                $out[$nxKey] = 0;
            }
        }

        return $out;
    });
}
}

if (!function_exists('nexus_widget_price_history')) {
/**
 * تاریخچهٔ قیمت واقعی یک کالا از جدول price_changes — ویجت نبض قیمت (nx21).
 * خروجی: product + سریِ مقادیر برای هر بازهٔ روز + قیمت فعلی + درصد تغییر.
 * اگر کالایی نبود یا تاریخچه خالی بود → null (ویو به دادهٔ دستی فالبک می‌شود).
 */
function nexus_widget_price_history($widget, string $optionKey = 'pulse_product_id', array $ranges = [7, 30, 90])
{
    return nexus_widget_remember($widget, 'pricehist.' . $optionKey, function () use ($widget, $optionKey, $ranges) {
        $product = nexus_widget_product_by_id($widget, $optionKey, 'mostviewed');
        if (!$product) {
            return null;
        }

        $current = $product->getLowestPrice(true);
        if ($current === null || (float) $current <= 0) {
            $current = $product->getLowestPrice();
        }
        if ($current === null || (float) $current <= 0) {
            return null;
        }

        try {
            $changes = \Illuminate\Support\Facades\DB::table('price_changes')
                ->where('product_id', $product->id)
                ->where('created_at', '>=', now()->subDays((int) max($ranges)))
                ->orderBy('created_at')
                ->get(['price', 'discount', 'created_at']);
        } catch (\Throwable $e) {
            $changes = collect();
        }

        /* سری کامل: تغییرات ثبت‌شده + قیمت فعلی به‌عنوان نقطهٔ آخر */
        $full = [];
        foreach ($changes as $nxChange) {
            $val = (float) (($nxChange->discount ?: 0) ?: ($nxChange->price ?: 0));
            if ($val > 0) {
                $full[] = ['t' => strtotime((string) $nxChange->created_at) * 1000, 'v' => $val];
            }
        }
        $full[] = ['t' => now()->getTimestamp() * 1000, 'v' => (float) $current];

        $data = [];
        foreach ($ranges as $nxRange) {
            $from = now()->subDays((int) $nxRange)->getTimestamp() * 1000;
            $window = array_values(array_filter($full, fn ($p) => $p['t'] >= $from));
            if (count($window) < 2) {
                continue;
            }
            /* فشرده‌سازی به حداکثر ۱۴ نقطه برای SVG سبک */
            $data[(string) $nxRange] = array_values(array_map(fn ($p) => $p['v'], nexus_downsample_series($window, 14)));
        }

        if (empty($data)) {
            return null;
        }

        $first = $full[0]['v'] ?? 0;
        $last  = $full[count($full) - 1]['v'] ?? 0;
        $change = ($first > 0 && $last > 0) ? (int) round(($last - $first) / $first * 100) : 0;

        return [
            'product' => $product,
            'data'    => $data,
            'current' => (float) $current,
            'change'  => $change,
        ];
    });
}
}

if (!function_exists('nexus_downsample_series')) {
/**
 * فشرده‌سازی سری نقاط به حداکثر $max نقطه (میانگین پنجره‌ای) برای نمودار SVG.
 */
function nexus_downsample_series(array $points, int $max = 14): array
{
    if (count($points) <= $max) {
        return $points;
    }
    $out = [];
    $step = count($points) / $max;
    for ($i = 0; $i < $max; $i++) {
        $start = (int) floor($i * $step);
        $end   = (int) floor(($i + 1) * $step);
        if ($end <= $start) {
            $end = $start + 1;
        }
        $slice = array_slice($points, $start, max(1, $end - $start));
        $out[] = [
            't' => (int) round(array_sum(array_column($slice, 't')) / count($slice)),
            'v' => array_sum(array_column($slice, 'v')) / count($slice),
        ];
    }

    return $out;
}
}

/**
 * مپ id => parent_id برای «همه» دسته‌ها — کش دائمی.
 * زیردرخت هر دسته در حافظه از روی این مپ محاسبه می‌شود (بدون کوئری بازگشتی).
 * با تغییر دسته‌ها (CategoryObserver) ابطال می‌شود.
 */
if (!function_exists('front_category_map')) {
function front_category_map(): array
{
    return Cache::rememberForever('front.category.map', function () {
        return Category::query()
            ->select('id', 'category_id')
            ->get()
            ->mapWithKeys(fn ($category) => [$category->id => $category->category_id === null ? null : (int) $category->category_id])
            ->all();
    });
}
}

/**
 * شناسه‌های زیردرخت یک دسته (شامل خودش) — O(n) در حافظه، بدون کوئری بازگشتی N+1.
 */
if (!function_exists('front_category_subtree_ids')) {
function front_category_subtree_ids(Category $category): array
{
    $children = [];

    foreach (front_category_map() as $id => $parentId) {
        if ($parentId !== null && $parentId !== 0) {
            $children[$parentId][] = (int) $id;
        }
    }

    $rootId = (int) $category->id;
    $ids = [$rootId];
    $stack = [$rootId];

    while ($stack !== []) {
        $current = array_pop($stack);

        foreach ($children[$current] ?? [] as $childId) {
            $ids[] = $childId;
            $stack[] = $childId;
        }
    }

    return array_values(array_unique($ids));
}
}

/**
 * شمارش محصولات منتشرشدهٔ هر دسته (به‌همراه زیردسته‌ها) در «یک کوئری» + کش.
 * جایگزین N+1 خط‌به‌خطِ $category->allPublishedProducts()->count() در ویجت دسته‌ها.
 */
if (!function_exists('front_category_published_counts')) {
function front_category_published_counts($categories): array
{
    $categories = $categories instanceof \Illuminate\Support\Collection ? $categories : collect($categories);
    $rootIds = $categories->pluck('id')->map(fn ($id) => (int) $id)->unique()->sort()->values()->all();

    if ($rootIds === []) {
        return [];
    }

    $version = Cache::get('front.categories.version', 0);
    $cacheKey = 'front.category.counts.' . md5(json_encode($rootIds)) . '.' . $version;

    return Cache::remember($cacheKey, 600, function () use ($rootIds) {
        $children = [];

        foreach (front_category_map() as $id => $parentId) {
            if ($parentId !== null && $parentId !== 0) {
                $children[$parentId][] = (int) $id;
            }
        }

        // همهٔ گره‌های زیر ریشه‌های خواسته‌شده
        $scopeIds = [];
        $stack = $rootIds;

        while ($stack !== []) {
            $current = array_pop($stack);
            $scopeIds[] = $current;

            foreach ($children[$current] ?? [] as $childId) {
                $stack[] = $childId;
            }
        }

        $counts = DB::table('category_product as cp')
            ->join('products as p', 'p.id', '=', 'cp.product_id')
            ->join('categories as c', 'c.id', '=', 'cp.category_id')
            ->where('p.published', 1)
            ->where('c.published', 1)
            ->whereIn('cp.category_id', $scopeIds)
            ->groupBy('cp.category_id')
            ->selectRaw('cp.category_id, COUNT(DISTINCT cp.product_id) as total')
            ->pluck('total', 'cp.category_id');

        $result = [];

        foreach ($rootIds as $rootId) {
            $sum = 0;
            $stack = [$rootId];
            $seen = [];

            while ($stack !== []) {
                $current = array_pop($stack);

                if (isset($seen[$current])) {
                    continue;
                }
                $seen[$current] = true;
                $sum += (int) ($counts[$current] ?? 0);

                foreach ($children[$current] ?? [] as $childId) {
                    $stack[] = $childId;
                }
            }

            $result[$rootId] = $sum;
        }

        return $result;
    });
}
}

/**
 * مقادیر فیلتر مشخصات (Specification) سایدبار دسته — با زیرکوئری ایندکس‌خور
 * به‌جای لیست غول‌پیکر id محصولات + کش ۵ دقیقه‌ای.
 */
if (!function_exists('front_filter_spec_values')) {
function front_filter_spec_values(Category $category, $filter): array
{
    $treeIds = front_category_subtree_ids($category);
    $cacheKey = 'front.filter.spec.' . $filter->id . '.' . md5(json_encode($treeIds));

    return Cache::remember($cacheKey, 300, function () use ($treeIds, $filter) {
        $values = DB::table('product_specification')
            ->whereIn('product_id', function ($query) use ($treeIds) {
                $query->select('category_product.product_id')
                    ->from('category_product')
                    ->whereIn('category_product.category_id', $treeIds);
            })
            ->where('specification_id', $filter->filterable_id)
            ->pluck('value')
            ->unique()
            ->values()
            ->toArray();

        return get_separated_values($values, $filter->separator);
    });
}
}

/**
 * مقادیر فیلتر ویژگی‌ها (AttributeGroup) سایدبار دسته — زیرکوئری + کش ۵ دقیقه‌ای.
 */
if (!function_exists('front_filter_attribute_values')) {
function front_filter_attribute_values(Category $category, $filter)
{
    $treeIds = front_category_subtree_ids($category);
    $cacheKey = 'front.filter.attributes.' . $filter->id . '.' . md5(json_encode($treeIds));

    return Cache::remember($cacheKey, 300, function () use ($treeIds, $filter) {
        $attributeIds = DB::table('attribute_price')
            ->whereIn('price_id', function ($query) use ($treeIds) {
                $query->select('prices.id')
                    ->from('prices')
                    ->whereIn('prices.product_id', function ($query2) use ($treeIds) {
                        $query2->select('category_product.product_id')
                            ->from('category_product')
                            ->whereIn('category_product.category_id', $treeIds);
                    });
            })
            ->pluck('attribute_id');

        return \App\Models\Attribute::query()
            ->with('group')
            ->where('attribute_group_id', $filter->filterable_id)
            ->whereIn('id', $attributeIds)
            ->get();
    });
}
}

/**
 * فاز ۲۰۷ — زمینهٔ فیلترهای استاتیک (StaticFilter) سایدبار دسته.
 *
 * ریشهٔ ارور «Undefined variable $products_id» در static-filters.blade.php:
 * کنترلر هسته متغیرهای $products_id و $min_price/$max_price را به ویو نمی‌دهد،
 * پس بلیدِ تم باید خودش این‌ها را بسازد. خروجی:
 *   products_id : شناسهٔ محصولات منتشرشدهٔ زیردرخت دسته (برای فیلتر برند)
 *   min_price/max_price : کف و سقف قیمتِ قیمت‌های منتشرشدهٔ همان محصولات (اسلایدر قیمت)
 * با کش ۵ دقیقه‌ای هم‌سو با بقیهٔ هِلپرهای فیلتر.
 */
if (!function_exists('front_filter_static_context')) {
function front_filter_static_context(Category $category): array
{
    $treeIds = front_category_subtree_ids($category);
    $cacheKey = 'front.filter.static.' . $category->id . '.' . md5(json_encode($treeIds));

    return Cache::remember($cacheKey, 300, function () use ($treeIds) {
        $productsId = DB::table('category_product')
            ->join('products', 'products.id', '=', 'category_product.product_id')
            ->whereIn('category_product.category_id', $treeIds)
            ->where('products.published', 1)
            ->where(function ($q) {
                $q->whereNull('products.publish_date')->orWhere('products.publish_date', '<=', now());
            })
            ->pluck('products.id')
            ->unique()
            ->values()
            ->toArray();

        $minPrice = 0;
        $maxPrice = 0;

        if ($productsId !== []) {
            $bounds = DB::table('prices')
                ->whereIn('product_id', $productsId)
                ->where('published', 1)
                ->selectRaw('MIN(price) as min_price, MAX(price) as max_price')
                ->first();

            $minPrice = (int) ($bounds->min_price ?? 0);
            $maxPrice = (int) ($bounds->max_price ?? 0);
        }

        return [
            'products_id' => $productsId,
            'min_price'   => $minPrice,
            'max_price'   => $maxPrice,
        ];
    });
}
}

/**
 * شرط WHERE جستجوی محصولات با استفاده از ایندکس FULLTEXT (در صورت وجود)
 * و فالبک LIKE فقط روی title برای توکن‌های خیلی کوتاه.
 * هرگز description را LIKE نمی‌زند (full-scan در میلیون رکورد).
 */
if (!function_exists('front_search_match')) {
function front_search_match($query, string $term): void
{
    $term = trim($term);
    $like = '%' . $term . '%';

    // نکتهٔ مهم: ایندکس FULLTEXT ایندباکس فقط هنگام COMMIT به‌روز می‌شود؛
    // در محیط تست (تراکنش باز) ردیف‌های تازه درج‌شده با MATCH دیده نمی‌شوند —
    // پس در تست از LIKE استفاده می‌کنیم؛ در production مسیر ایندکس FULLTEXT فعال است.
    $useFulltext = ! app()->environment('testing');

    if ($useFulltext) {
        static $fulltextAvailable = null;

        if ($fulltextAvailable === null) {
            // FIX: بررسی FULLTEXT فقط روی MySQL/معنای معتبر دارد؛ روی SQLite/Postgres
            // جدول information_schema.statistics وجود ندارد و همین چک باعث خطای ۵۰۰
            // در صفحهٔ جستجو می‌شد — پس روی درایورهای غیر MySQL مستقیم به LIKE می‌رویم.
            try {
                $fulltextAvailable = DB::getDriverName() === 'mysql'
                    && DB::table('information_schema.statistics')
                        ->where('table_schema', DB::raw('DATABASE()'))
                        ->where('table_name', 'products')
                        ->where('index_type', 'FULLTEXT')
                        ->count() > 0;
            } catch (\Throwable $e) {
                $fulltextAvailable = false;
            }
        }

        if ($fulltextAvailable) {
            // حذف اپراتورهای boolean-mode از ورودی کاربر
            $safe = trim(preg_replace('/[+\-<>()~*@"\'\\\\]/u', ' ', $term));
            $tokens = preg_split('/\s+/u', $safe) ?: [];
            $hasLongToken = false;

            foreach ($tokens as $token) {
                if (mb_strlen($token) >= 3) {
                    $hasLongToken = true;
                    break;
                }
            }

            if ($safe !== '' && $hasLongToken) {
                // عبارت دقیق + پیشوندِ آخرین توکن (معادل رفتاری LIKE ولی روی ایندکس)
                $query->whereRaw(
                    'MATCH (products.title, products.title_en, products.description) AGAINST (? IN BOOLEAN MODE)',
                    ['"' . str_replace('"', ' ', $safe) . '" ' . str_replace('"', ' ', $safe) . '*']
                );

                return;
            }
        }
    }

    $query->where(function ($query2) use ($like) {
        $query2->where('products.title', 'like', $like)
            ->orWhere('products.title_en', 'like', $like);
    });
}
}

if (!function_exists('highest_banner')) {
function highest_banner()
{
    return Banner::whereJsonContains('groups', 'index_highest_banner')
        ->where('published', true)
        ->orderBy('ordering')
        ->get();
}
}


if (!function_exists('widget_seeder')) {
/**
 * بذرپاشی ابزارک‌های پیش‌فرض تم ویترین — نسخهٔ W-01..W-90 / B-01..B-42
 * ------------------------------------------------------------
 * ترتیب پیش‌فرض = ترتیب ظاهری بخش‌ها در قالب nexus-html-template
 * (index.html و blog.html). همهٔ گزینه‌ها با مقدار default کانفیگ پر می‌شوند
 * تا صفحهٔ پیش‌فرض دقیقاً شبیه قالب باشد؛ ادمین بعداً هر ابزارک را با
 * بیشترین شخصی‌سازی تنظیم می‌کند.
 */
function widget_seeder()
{
    $theme = current_theme_name();

    if (Widget::where('theme', $theme)->exists()) {
        return;
    }

    /* ترتیب ظاهری بخش‌های index.html قالب ویترین */
    $homeOrder = [
        'w25-notif-bar', 'w01-hero-slider', 'w02-cats-circle-strip', 'w03-amazing',
        'w51-hourly-deals', 'w04-two-banners', 'w05-tabbed-products', 'w52-flash-sale-banner',
        'w06-brands-strip', 'w32-price-drops', 'w29-installment-banner', 'w08-week-popular',
        'w73-staggered-discount-banner', 'w10-new-arrivals', 'w13-category-tiles', 'w24-gift-ideas',
        'w33-presale', 'w07-three-banners', 'w09-sale-wide-banner', 'w11-best-sellers',
        'w54-smart-guide', 'w55-budget-buy', 'w23-fresh-today', 'w35-half-banners',
        'w12-discount-wall', 'w28-wallet-banner', 'w30-supermarket-fresh', 'w31-daily-fresh-banner',
        'w21-top-rated', 'w58-economy-packs', 'w22-recent-views', 'w53-quick-phone-compare',
        'w36-season-collections', 'w43-giftcard-banner', 'w14-services', 'w15-magazine-preview',
        'w46-magazine-picks', 'w69-buy-guides', 'w20-magazine-video-banner', 'w37-video-reviews',
        'w19-week-read-cards', 'w48-coupon-strip', 'w49-club-banner', 'w26-popular-searches',
        'w64-influencers', 'w65-buyers-photos-wall', 'w16-instagram', 'w38-customer-reviews',
        'w66-glance', 'w34-top-sellers', 'w86-phone-insurance', 'w84-service-center',
        'w82-reverse-auction', 'w81-fortune-wheel', 'w70-comparisons-reviews', 'w47-price-index',
        'w68-market-price-table', 'w71-size-guide', 'w72-season-colors', 'w85-operator-services',
        'w83-rent-instead-banner', 'w60-stock-retrieval-banner', 'w56-voice-search-banner', 'w57-ar-tryon-banner',
        'w59-monthly-subscription', 'w88-bulk-buy', 'w45-corporate-buy', 'w76-become-seller',
        'w87-corporate-gift', 'w61-gift-lists', 'w74-referral-banner', 'w75-sms-club',
        'w80-online-support', 'w89-user-qna', 'w41-faq', 'w63-brand-story',
        'w78-good-buy-good-work', 'w79-green-packaging', 'w77-careers', 'w50-physical-stores',
        'w67-shipping-coverage', 'w90-editors-choice', 'w40-app-download', 'w62-outlet',
        'w17-all-brands', 'w44-warranty-banner', 'w27-quick-cat-access', 'w42-recent-views-history',
        'w39-stats-numbers', 'w18-newsletter',
    ];

    /* فاز ۲۶۴ نسخهٔ ۲ — ترتیب منطقی بخش‌های blog-2.html (نسخهٔ فول‌عرض مجله):
       بالای صفحه (تیکر، هیرو، تراشه‌ها، مرتب‌سازی) → ستون اصلی → پایین (خبرنامه).
       صفحه‌بندی ویجت نیست (زیر گرید b04 خودکار می‌آید)؛ سایدبار فایل blog.html
       در بازبینی بعدی اضافه می‌شود. */
    $postsOrder = [
        'b02-news-ticker', 'b01-featured-hero', 'b03-category-chips',
        'b23-sortbar', 'b04-latest-grid',
        'b06-editors-pick', 'b08-video-articles', 'b27-event-countdown',
        'b11-scored-reviews', 'b05-list-rows', 'b24-infographics',
        'b33-topic-hub', 'b09-podcast-strip', 'b13-price-watch',
        'b14-authors-strip', 'b10-guides-cards', 'b12-comparison-teaser',
        'b29-qna-strip', 'b28-poll-widget', 'b36-articles-by-cat',
        'b31-gallery-post', 'b32-news-grid-compact', 'b26-interview-card',
        'b30-daily-digest', 'b41-content-calendar', 'b34-blog-stats',
        'b15-tags-cloud', 'b17-most-commented', 'b07-trending-week',
        'b21-sidebar-social', 'b35-follow-strip', 'b42-comments-preview',
        'b37-top-commenters', 'b40-glossary', 'b25-quote-card',
        'b43-newsletter-cta',
    ];

    nexus_seed_widget_page($theme, 'home', $homeOrder);
    nexus_seed_widget_page($theme, 'posts', $postsOrder);
}
}

if (!function_exists('nexus_seed_widget_page')) {
/**
 * ساخت رکوردهای ابزارک یک صفحه از روی کانفیگ تم — گزینه‌ها = defaultها
 * (گزینه‌های file و product_categories/post_categories بذر نمی‌شوند)
 */
function nexus_seed_widget_page(string $theme, string $page, array $order): void
{
    $templates = config('front.' . $page . '-widgets', []);

    $ordering = 1;
    foreach ($order as $key) {
        $template = $templates[$key] ?? null;

        /* اگر کلیدی در کانفیگ نبود، رد می‌شود (کانفیگ مرجع واحد است) */
        if (!is_array($template) || !isset($template['title'])) {
            continue;
        }

        $widget = Widget::create([
            'title'    => $template['title'],
            'key'      => $key,
            'theme'    => $theme,
            'page'     => $page,
            'ordering' => $ordering++,
            'is_active' => true,
        ]);

        foreach (($template['options'] ?? []) as $option) {
            if (!is_array($option) || !isset($option['key'])) {
                continue;
            }

            /* گزینهٔ دسته‌ها/فایل: بدون مقدار پیش‌فرض بذر نمی‌شود */
            if (in_array($option['input-type'] ?? '', ['file', 'product_categories', 'post_categories'], true)) {
                continue;
            }

            if (isset($option['default']) && $option['default'] !== '') {
                $widget->options()->create([
                    'key'   => $option['key'],
                    'value' => (string) $option['default'],
                ]);
            }
        }
    }
}
}

if (!function_exists('theme_first_config')) {
function theme_first_config()
{
    widget_seeder();
}
}

if (!function_exists('Get_All_Tags')) {
function Get_All_Tags($tag_name)
{
    $ids=[];
    if ($tag_name=="post"){
        $tagName='App\Models\Post';
    }elseif($tag_name=="product"){
        $tagName='App\Models\Product';
    }
    $taggables=DB::table('taggables')->where('taggable_type',$tagName)->get();
    foreach ($taggables as $taggable){
        array_push($ids,$taggable->tag_id);
    }
    return \App\Models\Tag::whereIn('id',$ids)->get();
}
}

/* ============================================================
   جزیرهٔ دادهٔ تنوع‌ها برای به‌روزرسانی لحظه‌ای خرید سریع
   (theme-product.js → #js-product-variants-data)
   ============================================================
   چرا کوئری خام و نه روابط Eloquent؟
   روی سایت واقعی، ساخت جزیره با مدل‌ها (prices()->get() +
   regularPrice()/salePrice()/get_attributes()) برای «همهٔ» محصولات
   استثنا می‌داد و جزیره همیشه [] رندر می‌شد؛ نتیجهٔ قابل بازتولید:
   باکس خرید سریع با تغییر تنوع به‌روز نمی‌شد. این نسخه با DB خام
   (بدون اکسسور/رویداد مدل) کاملاً مقاوم است و گردکردن قیمت را
   مطابق Price::toRoundPrice هسته بازتولید می‌کند.
   ============================================================ */
if (!function_exists('nexus_variants_payload')) {
function nexus_variants_payload($product): array
{
    try {
        $priceRows = \Illuminate\Support\Facades\DB::table('prices')
            ->where('product_id', $product->id)
            ->whereNull('deleted_at')
            ->get(['id', 'price', 'discount_price', 'discount', 'discount_expire_at', 'stock', 'seller_id']);

        if ($priceRows->isEmpty()) {
            return [];
        }

        /* فاز ۲۸۶.۱ — attribute_group_id هم می‌آید تا رنگِ هر ردیف (گروه type=color)
           برای فالبکِ «N فروشنده دیگر» شناسایی شود */
        $attributeRows = \Illuminate\Support\Facades\DB::table('attribute_price')
            ->join('attributes', 'attributes.id', '=', 'attribute_price.attribute_id')
            ->whereIn('attribute_price.price_id', $priceRows->pluck('id'))
            ->get(['attribute_price.price_id', 'attribute_price.seller_id', 'attributes.id', 'attributes.name', 'attributes.attribute_group_id']);

        $attributesByPrice = $attributeRows->groupBy('price_id');

        /*
         * فاز ۲۸۴ — هویت فروشندهٔ هر تنوع در جزیرهٔ داده
         *
         * ریشهٔ باگ «قیمتِ تنوع فروشنده می‌آمد ولی نام فروشنده نامِ خودِ سایت می‌ماند»:
         * applyRow() فقط از جزیره قیمت/موجودی را می‌گرفت و جزیره هیچ دادهٔ
         * فروشنده‌ای نداشت؛ نام فروشنده فقط از پاسخ AJAX prices همگام می‌شد که
         * برای «ارزان‌ترین ردیفِ ابرمجموعه» تصمیم می‌گرفت نه دقیقاً همان تنوع.
         * اکنون هر ردیف جزیره هویت فروشندهٔ خودش را حمل می‌کند (سایت/فروشنده +
         * نام + لینک فروشگاه + لوگو + رضایت) تا ردیفِ قیمت و نام فروشنده همیشه
         * از یک منبع واحد بیایند.
         *
         * هویت فروشنده = prices.seller_id (منبع رسمی؛ فرم ادمین و پنل فروشنده
         * هر دو آن را نگه می‌دارند) با fallback به seller_id ردیف‌های pivot
         * (attribute_price) برای داده‌های قدیمی که ستون pivot شان خالی مانده.
         */
        $sellerFallbackByPrice = [];
        foreach ($attributeRows as $attributeRow) {
            if (! empty($attributeRow->seller_id)) {
                $sellerFallbackByPrice[$attributeRow->price_id] = (int) $attributeRow->seller_id;
            }
        }

        $siteTitle = option('info_site_title', 'اوپاشاپ');

        $sellerIdentityByPrice = [];
        try {
            $sellersQuery = \App\Models\Seller::query()
                ->whereIn('id', $priceRows->pluck('seller_id')->filter()->unique())
                ->get(['id']);
            $sellerInfoMap = \App\Models\SellerInfo::whereIn('seller_id', $sellersQuery->pluck('id'))
                ->get(['seller_id', 'business_name', 'logo', 'satisfaction'])
                ->keyBy('seller_id');

            foreach ($priceRows as $priceRow) {
                $sellerId = (int) ($priceRow->seller_id ?? 0);
                if (! $sellerId) {
                    $sellerId = (int) ($sellerFallbackByPrice[$priceRow->id] ?? 0);
                }

                if (! $sellerId) {
                    $sellerIdentityByPrice[$priceRow->id] = [
                        'is_seller'   => false,
                        'seller_name' => $siteTitle,
                        'seller_url'  => route('front.index'),
                        'seller_logo' => null,
                        'satisfaction'=> null,
                    ];
                    continue;
                }

                $info = $sellerInfoMap->get($sellerId);
                $sellerIdentityByPrice[$priceRow->id] = [
                    'is_seller'   => true,
                    'seller_name' => $info?->business_name ?: $siteTitle,
                    'seller_url'  => route('front.showSellerStore', ['seller' => $sellerId]),
                    'seller_logo' => $info?->logo,
                    'satisfaction'=> $info?->satisfaction,
                ];
            }
        } catch (\Throwable $sellerIdentityException) {
            /* نداشتن هویت فروشنده هرگز جزیره را نباید خالی کند — رفتار قدیمی */
            $sellerIdentityByPrice = [];
        }

        /*
         * فاز ۲۸۶ — «N فروشنده دیگر» در باکس خرید
         *
         * برای هر ترکیب تنوع (امضای مرتب‌شدهٔ id ویژگی‌ها) تعداد فروشندگانِ
         * متمایزی که ردیفِ موجود (stock>0) دارند شمرده می‌شود؛ هویتِ فروشندهٔ
         * هر ردیف = prices.seller_id با فالبک pivot (هم‌قرارداد بلوک بالا).
         * ۰ = فروشگاه خودِ سایت. خروجی هر ردیف: others = متمایز − ۱
         * (فروشندهٔ فعلی). یکفروشندگی (۰ رقیب) یعنی نشان مخفی می‌ماند.
         *
         * فاز ۲۸۶.۱ — فالبک «رنگ‌محور» مطابق get_stores_helper:
         * باگ کاربر (A07 مشکی): فروشندهٔ رقیب همان رنگ را «بدون گارانتی» می‌فروشد
         * ⇒ امضای دقیقِ دو ردیف یکی نیست (۲۰٫۲۳ مقابل ۲۰) ⇒ شمارش دقیق ۰ می‌شد
         * در حالی که بخش «فروشندگان این کالا» با فالبک رنگی ۲ فروشنده نشان می‌داد.
         * اکنون وقتی شمارشِ دقیقِ یک ردیف < ۲ است، شمارشِ فروشندگانِ «همان رنگ»
         * (هر گارانتی/ویژگیِ دیگر) ملاک می‌شود — دقیقاً همان قاعدهٔ
         * exactStocked → colorStocked در get_stores_helper (رفتار دیجی‌کالایی).
         */
        $vitSellerKeyByPrice = [];
        foreach ($priceRows as $priceRow) {
            $vitSid = (int) ($priceRow->seller_id ?? 0);
            if (! $vitSid) {
                $vitSid = (int) ($sellerFallbackByPrice[$priceRow->id] ?? 0);
            }
            $vitSellerKeyByPrice[$priceRow->id] = $vitSid;
        }

        $vitVariantSellerSets = [];
        foreach ($priceRows as $priceRow) {
            if ((int) $priceRow->stock <= 0) {
                continue;
            }
            $vitSig = $attributesByPrice->get($priceRow->id, collect())
                ->pluck('id')->map(fn ($v) => (int) $v)->sort()->values()->implode(',');
            $vitVariantSellerSets[$vitSig][(string) $vitSellerKeyByPrice[$priceRow->id]] = true;
        }

        /* فاز ۲۸۶.۱ — مجموعهٔ فروشندگان «همان رنگ» (هر گارانتی/ویژگیِ دیگر)
           رنگِ هر ردیف = اولین ویژگی ردیف که گروهش type=color است؛
           محصولات بدون ویژگی رنگی اصلاً فالبک رنگی نمی‌گیرند. */
        $vitColorGroupIds = collect();
        try {
            $vitColorGroupIds = \Illuminate\Support\Facades\DB::table('attribute_groups')
                ->where('type', 'color')->pluck('id')->map(fn ($v) => (int) $v)->flip();
        } catch (\Throwable $vitColorGroupException) {
            $vitColorGroupIds = collect();
        }

        $vitColorAttrByPrice = [];
        foreach ($priceRows as $priceRow) {
            $vitColorAttr = $attributesByPrice->get($priceRow->id, collect())
                ->first(fn ($a) => $vitColorGroupIds->has((int) ($a->attribute_group_id ?? 0)));
            $vitColorAttrByPrice[$priceRow->id] = $vitColorAttr ? (int) $vitColorAttr->id : 0;
        }

        $vitColorSellerSets = [];
        foreach ($priceRows as $priceRow) {
            if ((int) $priceRow->stock <= 0) {
                continue;
            }
            $vitColorAttr = $vitColorAttrByPrice[$priceRow->id] ?? 0;
            if (! $vitColorAttr) {
                continue;
            }
            $vitColorSellerSets[$vitColorAttr][(string) $vitSellerKeyByPrice[$priceRow->id]] = true;
        }

        $vitOthersByPrice = [];
        foreach ($priceRows as $priceRow) {
            $vitSig = $attributesByPrice->get($priceRow->id, collect())
                ->pluck('id')->map(fn ($v) => (int) $v)->sort()->values()->implode(',');
            /* قاعدهٔ get_stores_helper: شمارشِ دقیق ≥ ۲ ⇒ ملاک؛ وگرنه رنگ‌محور ≥ ۲ */
            $vitExactSellers = count($vitVariantSellerSets[$vitSig] ?? []);
            $vitOthers = max(0, $vitExactSellers - 1);
            if ($vitOthers < 1) {
                $vitColorSellers = count($vitColorSellerSets[$vitColorAttrByPrice[$priceRow->id] ?? 0] ?? []);
                if ($vitColorSellers >= 2) {
                    $vitOthers = $vitColorSellers - 1;
                }
            }
            $vitOthersByPrice[$priceRow->id] = $vitOthers;
        }

        /* گردکردن قیمت — بازتولید Price::toRoundPrice */
        $roundingAmount = $product->rounding_amount ?? 'default';
        if ($roundingAmount == 'default') {
            $roundingAmount = option('default_rounding_amount', 'no');
        }
        $roundingType = $product->rounding_type ?? 'default';
        if ($roundingType == 'default') {
            $roundingType = option('default_rounding_type', 'close');
        }

        $round = function ($value) use ($roundingAmount, $roundingType) {
            $value = (float) $value;
            if (in_array((string) $roundingAmount, ['100', '1000', '10000', '100000'])) {
                if ($roundingType == 'up') {
                    $value = ceil($value / $roundingAmount) * $roundingAmount;
                } else if ($roundingType == 'down') {
                    $value = floor($value / $roundingAmount) * $roundingAmount;
                } else {
                    $value = round($value / $roundingAmount) * $roundingAmount;
                }
            }
            return $value;
        };

        $payload = [];

        /* فاز ۲۹۲ — ردیف‌های ناموجود از جزیرهٔ تنوع‌ها حذف می‌شوند (هم‌قرارداد
           چیپ‌های پنهان‌شدهٔ سمت سرور). در پیش‌فروش، تنوعِ ناموجود قابل
           انتخاب است و ردیف‌هایش حفظ می‌شوند. */
        $vitIslandKeepOutOfStock = false;
        try {
            $vitIslandKeepOutOfStock = $product->isPreOrder();
        } catch (\Throwable $vitPreorderException) {
            $vitIslandKeepOutOfStock = false;
        }

        foreach ($priceRows as $row) {
            /* خطای یک ردیف، کل جزیره را خالی نکند */
            try {
                if (! $vitIslandKeepOutOfStock && (int) $row->stock <= 0) {
                    continue;
                }

                $hasDiscount = false;
                if (!empty($row->discount)) {
                    try {
                        $hasDiscount = is_null($row->discount_expire_at)
                            || \Carbon\Carbon::parse($row->discount_expire_at)->gt(now());
                    } catch (\Throwable $dateError) {
                        $hasDiscount = false;
                    }
                }

                $regular = $round($row->price);
                $sale = $hasDiscount ? $round($row->discount_price ?? $row->price) : $regular;

                $attrs = $attributesByPrice->get($row->id, collect());

                $identity = $sellerIdentityByPrice[$row->id] ?? null;

                $payloadRow = [
                    'id'         => (int) $row->id,
                    'attrs'      => $attrs->pluck('id')->map(fn ($v) => (int) $v)->values()->all(),
                    'attr_names' => $attrs->pluck('name')->map(fn ($n) => trim((string) $n))->filter()->values()->all(),
                    'price'      => number_format($regular),
                    'sale'       => number_format($sale),
                    'discount'   => $hasDiscount ? (int) $row->discount : 0,
                    'stock'      => (int) $row->stock,
                    /* فاز ۲۸۶ — تعداد فروشندگان دیگرِ همین تنوع (نشان باکس خرید) */
                    'others'     => (int) ($vitOthersByPrice[$row->id] ?? 0),
                ];

                if (is_array($identity)) {
                    $payloadRow['is_seller']    = (bool) $identity['is_seller'];
                    $payloadRow['seller_name']  = (string) $identity['seller_name'];
                    $payloadRow['seller_url']   = (string) $identity['seller_url'];
                    $payloadRow['seller_logo']  = $identity['seller_logo'];
                    $payloadRow['satisfaction'] = $identity['satisfaction'];
                }

                $payload[] = $payloadRow;
            } catch (\Throwable $variant_row_exception) {
                continue;
            }
        }

        /*
         * فاز ۲۸۴ — ترتیب ردیف‌های جزیره = ارزان‌ترین اول (همان ترتیب
         * saleablePrices سرور). تطبیقِ «دقیق» وقتی چند فروشنده همان ترکیب را
         * دارند در فرانت و سرور باید به یک ردیف برسد؛ وگرنه قیمت/نام از دو
         * ردیف متفاوت اعمال می‌شد (ریشهٔ باگ ناهماهنگی نام فروشنده).
         */
        usort($payload, function ($a, $b) {
            $aPrice = (float) str_replace(',', '', $a['sale']);
            $bPrice = (float) str_replace(',', '', $b['sale']);
            return $aPrice <=> $bPrice;
        });

        return $payload;
    } catch (\Throwable $variants_exception) {
        return [];
    }
}
}

/* =====================================================================
 |  فاز ۲۰۲ پیوست — اسلایدرِ جستجو (گروه search_sliders)
 |  =====================================================================
 |  ادمین در بخش «اسلایدرها» گروه «اسلایدر جستجو» را انتخاب می‌کند؛ این
 |  تصویرها باید در پنل جستجوی لحظه‌ای هدر (حالت خالی: فوکوس بدون تایپ)
 |  به‌صورت یک ستون تبلیغاتی چرخان نمایش داده شوند.
 |  lenient روی lang: ردیف‌های قدیمی با lang=NULL هم نمایش داده می‌شوند.
 |  ===================================================================== */
if (!function_exists('get_search_sliders')) {
    function get_search_sliders(int $take = 5)
    {
        try {
            return \App\Models\Slider::query()
                ->whereJsonContains('groups', 'search_sliders')
                ->where('published', true)
                ->where(fn ($q) => $q->where('lang', app()->getLocale())->orWhereNull('lang'))
                ->orderBy('ordering')
                ->take($take)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }
}

if (!function_exists('nexus_popular_searches')) {
    /* فاز ۱۲ — جستجوهای پرطرفدار (مودال جستجوی هدر)
       منبع: جدول searches (همان دیتایی که /admin/searches نشان می‌دهد).
       پنج کلمهء بیشترین عدد جستجو؛ خالی بودن جدول = مجموعهء خالی. */
    function nexus_popular_searches(int $take = 5)
    {
        try {
            return \App\Models\Search::query()
                ->select('keyword', \DB::raw('COUNT(*) as total'))
                ->groupBy('keyword')
                ->orderByDesc('total')
                ->orderBy('keyword')
                ->limit(max(1, $take))
                ->pluck('keyword', 'keyword');
        } catch (\Throwable $e) {
            return collect();
        }
    }
}


/* =====================================================================
 |  فاز ۲۰۷ — مجوزها/نشان‌های اعتماد (اینماد، ساماندهی و ...)
 |  منبع: option «info_licenses» (JSON لیست مجوزهای تنظیمات کلی → تب مجوزها).
 |  فالبک: اگر option هنوز ثبت نشده بود، کدهای قدیمی info_enamad/info_samandehi
 |  به‌صورت مجوزِ نوع HTML بازگردانده می‌شوند (سازگاری با داده‌های قبل از فاز ۲۰۷).
 |  ===================================================================== */
if (!function_exists('front_trust_badges')) {
    function front_trust_badges(): array
    {
        $raw = trim((string) option('info_licenses'));

        if ($raw !== '') {
            $decoded = json_decode($raw, true);

            if (is_array($decoded)) {
                $badges = [];

                foreach ($decoded as $row) {
                    $type = (string) ($row['type'] ?? 'html');

                    if (! in_array($type, ['image', 'html', 'link'], true)) {
                        $type = 'html';
                    }

                    // فقط ردیف‌های فعال نمایش داده می‌شوند
                    if (empty($row['active'])) {
                        continue;
                    }

                    $badge = [
                        'type'  => $type,
                        'title' => trim((string) ($row['title'] ?? '')),
                        'image' => trim((string) ($row['image'] ?? '')),
                        'code'  => (string) ($row['code'] ?? ''),
                        'link'  => trim((string) ($row['link'] ?? '')),
                    ];

                    // ردیف کاملاً خالی نمایش داده نمی‌شود
                    if ($badge['code'] === '' && $badge['image'] === '' && $badge['link'] === '') {
                        continue;
                    }

                    $badges[] = $badge;
                }

                return $badges;
            }
        }

        // فالبک مهاجرت: کدهای HTML قدیمی اینماد/ساماندهی
        $badges = [];

        $enamad = trim((string) option('info_enamad'));

        if ($enamad !== '') {
            $badges[] = ['type' => 'html', 'title' => 'اینماد', 'image' => '', 'code' => $enamad, 'link' => ''];
        }

        $samandehi = trim((string) option('info_samandehi'));

        if ($samandehi !== '') {
            $badges[] = ['type' => 'html', 'title' => 'ساماندهی', 'image' => '', 'code' => $samandehi, 'link' => ''];
        }

        return $badges;
    }
}

/**
 * فاز ۲۲۴ — آیکون منوها برای «همهٔ کاربران» (مهمان هم) + زیرمجموعهٔ داینامیک MDI
 * ============================================================================
 * مشکل: کلاس‌های mdi-* منوها (انتخاب‌شده از آیکون‌پیکر پنل مدیریت) فقط برای
 * کاربر واردشده نمایش داده می‌شدند؛ چون CSS کامل متریال‌دیزاین‌آیکون‌ها (190KB)
 * فقط در حالت لاگین لود می‌شد و برای مهمان فقط یک زیرمجموعهٔ ۳۳ گلیفی inline
 * در head وجود داشت ⇒ آیکون‌های متریال منو برای بازدیدکنندهٔ عادی «خالی» بود.
 *
 * راه‌حل: این helper جای menu_icon() در پارشال‌های منو نشسته و:
 *   ۱) خروجی همان menu_icon() را برمی‌گرداند (رفتار دست‌نخورده)،
 *   ۲) نام گلیف‌های mdi استفاده‌شده در صفحه را در یک registry جمع می‌کند،
 *   ۳) snr_mdi_subset_style() در انتهای body یک <style> با فقط همان گلیف‌ها
 *      + @font-face با unicode-range رندر می‌کند؛ فایل فونت کامل MDI
 *      (woff2، cacheable) فقط وقتی دانلود می‌شود که صفحه واقعاً گلیف mdi دارد.
 * نتیجه: مهمان‌ها هم همهٔ آیکون‌های منو را می‌بینند، بدون هزینهٔ CSS کامل.
 */
if (!function_exists('snr_menu_icon')) {
    function snr_menu_icon(?string $value, string $spacing = '0.4rem'): string
    {
        global $snr_mdi_glyphs;

        $html = trim(\App\Support\IconRegistry::render($value));

        /* جمع‌آوری گلیف‌های mdi برای زیرمجموعهٔ داینامیک مهمان‌ها */
        $class = \App\Support\IconRegistry::iconClass($value);
        if (preg_match_all('/\bmdi-([a-z0-9-]+)\b/i', $class, $matches)) {
            $snr_mdi_glyphs = $snr_mdi_glyphs ?? [];
            foreach ($matches[1] as $name) {
                $name = strtolower($name);
                if (! in_array($name, $snr_mdi_glyphs, true)) {
                    $snr_mdi_glyphs[] = $name;
                }
            }
        }

        return $html;
    }
}

if (!function_exists('snr_mdi_glyph_codepoints')) {
    /**
     * نقشهٔ name => codepoint گلیف‌های MDI (کش ۲۴ ساعته).
     * منبع اصلی: نقشهٔ آیکون‌پیکر پنل مدیریت (MDI 7.4.47 — ۷۴۰۰ آیکون) که
     * هم‌نسخهٔ فونت v7 تم است؛ اگر در پروژهٔ میزبان موجود نبود، فالبک:
     * استخراج از CSS رسمی خودِ تم (MDI 4.2.95).
     */
    function snr_mdi_glyph_codepoints(): array
    {
        try {
            return Cache::remember('nexus_mdi_codepoints_v2', now()->addHours(24), function () {
                $map = [];

                /* ۱) نقشهٔ آیکون‌پیکر پنل مدیریت — هم‌نسخهٔ فونت v7 تم */
                try {
                    if (function_exists('resource_path')) {
                        $pickerMapPath = resource_path('views/admin-panel/mdi-icons-map.php');

                        if (is_file($pickerMapPath)) {
                            $pickerMap = require $pickerMapPath;

                            if (is_array($pickerMap)) {
                                foreach ($pickerMap as $name => $code) {
                                    $map[strtolower((string) $name)] = strtolower((string) $code);
                                }
                            }
                        }
                    }
                } catch (\Throwable $e) {
                    /* نقشهٔ پنل در دسترس نیست — از فالبک CSS استفاده می‌شود */
                }

                if (! empty($map)) {
                    return $map;
                }

                /* ۲) فالبک — استخراج از CSS رسمی خود تم */
                $css = @file_get_contents(__DIR__ . '/resources/assets/css/vendor/materialdesignicons.min.css');

                if (! $css) {
                    return [];
                }

                if (preg_match_all('/\.mdi-([a-z0-9-]+)::before\s*\{\s*content:\s*"\\\\?([0-9a-fA-F]+)"/i', $css, $matches, PREG_SET_ORDER)) {
                    foreach ($matches as $m) {
                        $map[strtolower($m[1])] = strtolower($m[2]);
                    }
                }

                return $map;
            });
        } catch (\Throwable $e) {
            return [];
        }
    }
}

if (!function_exists('snr_mdi_subset_style')) {
    /**
     * رندر <style> زیرمجموعهٔ MDI در انتهای body — برای همهٔ کاربران:
     * مهمان CSS کامل MDI ندارد و کاملاً به این زیرمجموعه وابسته است؛
     * کاربر واردشده هم به آن نیاز دارد چون CSS کامل تم فقط گلیف‌های
     * MDI نسخهٔ ۴ را دارد و آیکون‌های تازه‌تر پیکر پنل را پوشش نمی‌دهد.
     * خروجی: '' یا رشتهٔ HTML کامل.
     */
    function snr_mdi_subset_style(): string
    {
        global $snr_mdi_glyphs;

        $glyphs = $snr_mdi_glyphs ?? [];
        $glyphs = array_values(array_unique($glyphs));

        if (empty($glyphs)) {
            return '';
        }

        $map = snr_mdi_glyph_codepoints();

        if (empty($map)) {
            return '';
        }

        $rules = [];
        $ranges = [];

        foreach ($glyphs as $name) {
            $code = $map[$name] ?? null;

            if (! $code) {
                continue;
            }

            $rules[] = sprintf('.mdi-%s::before{content:"\\%s"}', $name, $code);
            $ranges[] = sprintf('U+%s', strtoupper($code));
        }

        if (empty($rules)) {
            return '';
        }

        $fontUrl = function_exists('theme_asset')
            ? theme_asset('fonts/materialdesignicons-webfont.woff2')
            : '';

        $css = sprintf(
            '@font-face{font-family:"Material Design Icons";font-display:block;'
            . 'src:url("%s") format("woff2");unicode-range:%s;}',
            $fontUrl,
            implode(',', $ranges)
        );

        $css .= implode('', $rules);

        return '<style data-snr-mdi-subset>' . $css . '</style>';
    }
}

/* ============================================================
   VITRIN Theme — هلپرهای اختصاصی تم ویترین
   ============================================================ */

if (!function_exists('nexus_cat_icon')) {
    /**
     * نگاشت آیکون دسته (mdi از پنل ادمین) به کلید آیکون اسپرایت قالب ویترین.
     * قالب ویترین آیکون‌های SVG خودش را دارد (use href="#i-NAME")؛
     * نام mdi دسته‌های منو را به نزدیک‌ترین کلید قالب تبدیل می‌کنیم.
     */
    function nexus_cat_icon(?string $mdiIcon): string
    {
        static $map = [
            'cellphone|mobile|phone|smartphone|sim' => 'smartphone',
            'laptop|computer|monitor|desktop|keyboard|mouse' => 'laptop',
            'shirt|hanger|tshirt' => 'shirt',
            'home|sofa|lamp|couch|bed|homecircle|homeoutline' => 'home',
            'basket|cart|shopping|grocery' => 'basket',
            'flower|sparkles|beauty|lipstick|spa|pill|medical|health' => 'sparkles',
            'dumbbell|run|bike|sport|football|fitness' => 'dumbbell',
            'book|bookshelf|library|notebook' => 'book',
            'baby|carriage|toy|kite|cube-outline|puzzle' => 'package',
            'car|carrot|truck-outline' => 'car',
            'gamepad|controller|console' => 'gamepad',
            'watch|clock-outline' => 'clock',
            'camera|image' => 'image',
            'headphones|headset' => 'headphones',
            'food|silverware|pot|coffee|tea|kitchen' => 'home',
            'tag-outline|label|sell|price' => 'tag',
            'diamond|gem' => 'gem',
            'gift|present' => 'gift',
            'store|shop|market' => 'store',
            'pet|paw|dog' => 'heart',
            'tools|wrench|screwdriver|hammer' => 'wrench',
            'battery|charger|flash' => 'zap',
            'music' => 'headphones',
            'guitar|piano' => 'headphones',
            'globe|earth|language' => 'globe',
            'leaf|nature|tree' => 'leaf',
            'wallet|cash|finance' => 'wallet',
            'star-outline|star' => 'star',
            'fire|flame' => 'flame',
            'lightbulb|bulb' => 'bulb',
            'tools|tool' => 'wrench',
        ];

        $icon = mb_strtolower(trim((string) $mdiIcon));
        if ($icon === '') {
            return 'grid';
        }

        foreach ($map as $pattern => $vitIcon) {
            foreach (explode('|', $pattern) as $needle) {
                if ($needle !== '' && str_contains($icon, $needle)) {
                    return $vitIcon;
                }
            }
        }

        return 'grid';
    }
}

if (!function_exists('nexus_fa_num')) {
    /**
     * تبدیل ارقام لاتین به فارسی — قالب ویترین همه‌جا ارقام فارسی دارد.
     */
    function nexus_fa_num($value): string
    {
        return str_replace(
            ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9', ','],
            ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹', '٬'],
            (string) $value
        );
    }
}

/* ============================================================
   فاز ۲۳۳ — منوی داینامیک هدر + پشتیبانی آیکون‌های چندکتابخانه‌ای
   (Lucide / Material Icons / Font Awesome / MDI / اسپرایت تم)
   ============================================================ */

if (!function_exists('nexus_menu_published')) {
    /**
     * فیلتر دفاعی «منتشرشده بودن» آیتم منو — اگر ستون published در مدل
     * هسته وجود نداشته باشد (null)، آیتم همیشه پذیرفته می‌شود.
     */
    function nexus_menu_published($menu): bool
    {
        try {
            $vitPub = $menu->published;
        } catch (\Throwable $vitError) {
            return true;
        }

        return $vitPub === null || $vitPub === '' || $vitPub === true || $vitPub === 1 || $vitPub === '1';
    }
}

if (!function_exists('nexus_menu_top')) {
    /**
     * منوهای ریشه (سطح اول) آمادهٔ رندر در هدر — فقط منتشرشده‌ها، مرتب با ordering.
     */
    function nexus_menu_top($menus): \Illuminate\Support\Collection
    {
        return collect($menus ?? [])
            ->filter(fn ($vitMenu) => nexus_menu_published($vitMenu))
            ->sortBy('ordering')
            ->values();
    }
}

if (!function_exists('nexus_menu_children')) {
    /**
     * فرزندان یک آیتم منو (درخت App\Models\Menu) به‌صورت دفاعی.
     * بسته به نسخهٔ هسته، رابطهٔ فرزندان «childrenmenus» یا «menus» نام دارد؛
     * هر دو بررسی می‌شوند و اولین درختِ غیرخالی برمی‌گردد.
     */
    function nexus_menu_children($menu): \Illuminate\Support\Collection
    {
        foreach (['childrenmenus', 'menus', 'children'] as $vitRel) {
            try {
                $vitKids = $menu->{$vitRel} ?? null;
            } catch (\Throwable $vitError) {
                $vitKids = null;
            }

            if (! $vitKids instanceof \Illuminate\Support\Collection || $vitKids->isEmpty()) {
                continue;
            }

            $vitKids = $vitKids
                ->filter(fn ($vitKid) => nexus_menu_published($vitKid))
                ->sortBy('ordering')
                ->values();

            if ($vitKids->isNotEmpty()) {
                return $vitKids;
            }
        }

        return collect();
    }
}

if (!function_exists('nexus_menu_url')) {
    /**
     * نشانی نهایی آیتم منو — اولویت با لینک دستهٔ متصل (category_id) و سپس
     * لینک دلخواه مدیر؛ در نبود هر دو، «#».
     */
    function nexus_menu_url($menu): string
    {
        try {
            $vitCat = $menu->category ?? null;
            if (is_object($vitCat) && trim((string) ($vitCat->link ?? '')) !== '') {
                return $vitCat->link;
            }
        } catch (\Throwable $vitError) {
            /* رابطهٔ category در این نسخه هسته موجود نیست */
        }

        $vitLink = trim((string) ($menu->link ?? ''));

        return $vitLink !== '' ? $vitLink : '#';
    }
}

if (!function_exists('nexus_menu_target')) {
    /**
     * ویژگی target آیتم منو (اگر ستون target در هسته باشد) — خروجی آمادهٔ HTML.
     */
    function nexus_menu_target($menu): string
    {
        try {
            $vitTarget = trim((string) ($menu->target ?? ''));
        } catch (\Throwable $vitError) {
            return '';
        }

        return $vitTarget !== '' ? ' target="' . e($vitTarget) . '" rel="noopener"' : '';
    }
}

if (!function_exists('nexus_menu_icon_html')) {
    /**
     * رندر همه‌کارهٔ آیکون آیتم‌های منو — «سایت باید Lucide و Material و
     * Font Awesome را ساپورت کند» (فاز ۲۳۳). ترتیب تشخیص:
     *
     *   ۱) اسپرایت خود تم            →  #i-name
     *   ۲) Lucide                    →  lucide:home | lu:home   →  <i data-lucide>
     *      (theme.js فایل خودمیزبانی lucide.min.js را لِزی لود و createIcons می‌کند)
     *   ۳) Material Icons (لینگچر)   →  material:home | material-icons:home |
     *      material-icons-outlined:home | mi:home | ms:dashboard و نیز
     *      رشتهٔ خام «material-icons home»
     *   ۴) Font Awesome با پیشوند    →  fa:house | fas:home | far:heart |
     *      fab:telegram | fa-solid:house
     *   ۵) رشتهٔ خام کلاس FA          →  «fas fa-home» / «fa-solid fa-house» / «fa-home»
     *   ۶) MDI                        →  mdi-home | mdi:home (گلیف در زیرمجموعهٔ
     *      داینامیک snr_mdi_subset_style ثبت می‌شود)
     *   ۷) مقدار آیکون‌پیکر هسته      →  IconRegistry::render (اگر کلاس هسته بود)
     *   ۸) نام سادهٔ لاتین            →  نزدیک‌ترین آیکون اسپرایت تم (nexus_cat_icon)
     *
     * خروجی: HTML آماده یا رشتهٔ خالی (بدون آیکون).
     */
    function nexus_menu_icon_html(?string $value, string $cls = 'ic16'): string
    {
        global $snr_mdi_glyphs;

        $vitIcon = trim((string) $value);
        if ($vitIcon === '') {
            return '';
        }

        /* فاز ۲۶۳ — جدا کردن بخش استایل (|color:...;font-size:...) از بخش کلاس.
           آیکون‌پیکر پنل مدیریت مقدار را به‌صورت «class|style» ذخیره می‌کند.
           قبلاً regex‌ها روی کل رشته (با |style) اعمال می‌شدند و هیچ‌کدام تطبیق نمی‌خورد. */
        $vitStyle = '';
        if (str_contains($vitIcon, '|')) {
            $vitParts = explode('|', $vitIcon, 2);
            $vitIcon = trim($vitParts[0]);
            $vitStyle = trim($vitParts[1]);
            if ($vitIcon === '') {
                return '';
            }
        }
        $vitStyleAttr = $vitStyle !== '' ? ' style="' . e($vitStyle) . '"' : '';

        /* ۱) اسپرایت خود تم */
        if (str_starts_with($vitIcon, '#i-')) {
            return '<svg class="ic ' . e($cls) . '"' . $vitStyleAttr . '><use href="' . e($vitIcon) . '"/></svg>';
        }

        /* ۲) Lucide — با پیشوند صریح */
        if (preg_match('/^(lucide|lu)\s*[:|]\s*([a-z0-9-]+)$/i', $vitIcon, $vitM)) {
            return '<i data-lucide="' . e($vitM[2]) . '" class="ic ' . e($cls) . ' vit-ic-lucide"' . $vitStyleAttr . ' aria-hidden="true"></i>';
        }

        /* ۳) Material Icons با پیشوند صریح (لینگچر فونت خودمیزبانی) */
        if (preg_match('/^(material|mi|ms|material-icons|material-icons-outlined|material-icons-round|material-icons-sharp|material-symbols-outlined|material-symbols-rounded|material-symbols-sharp)\s*[:|]\s*([a-z0-9_]+)$/i', $vitIcon, $vitM)) {
            $vitFamilyMap = [
                'material'                   => 'material-icons',
                'mi'                         => 'material-icons',
                'ms'                         => 'material-symbols-outlined',
                'material-icons'             => 'material-icons',
                'material-icons-outlined'    => 'material-icons-outlined',
                'material-icons-round'       => 'material-icons-round',
                'material-icons-sharp'       => 'material-icons-sharp',
                'material-symbols-outlined'  => 'material-symbols-outlined',
                'material-symbols-rounded'   => 'material-symbols-rounded',
                'material-symbols-sharp'     => 'material-symbols-sharp',
            ];
            $vitFamily = $vitFamilyMap[strtolower($vitM[1])] ?? 'material-icons';

            return '<span class="' . e($vitFamily) . ' vit-ic-material ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true">' . e($vitM[2]) . '</span>';
        }

        /* ۳-ب) رشتهٔ خام «material-icons home» (کلاس + لینگچر) */
        if (preg_match('/^(material-icons|material-icons-outlined|material-icons-round|material-icons-sharp|material-symbols-outlined|material-symbols-rounded|material-symbols-sharp)\s+([a-z0-9_]+)$/i', $vitIcon, $vitM)) {
            return '<span class="' . e($vitM[1]) . ' vit-ic-material ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true">' . e($vitM[2]) . '</span>';
        }

        /* ۴) Font Awesome با پیشوند صریح */
        if (preg_match('/^(fa|fas|far|fab|fad|fal|fat|fa-solid|fa-regular|fa-brands|fa-light|fa-thin|fa-duotone)\s*[:|]\s*([a-z0-9-]+)$/i', $vitIcon, $vitM)) {
            $vitStyleMap = [
                'fa'         => 'fa-solid',
                'fas'        => 'fas',
                'far'        => 'far',
                'fab'        => 'fab',
                'fad'        => 'fad',
                'fal'        => 'fal',
                'fat'        => 'fat',
                'fa-solid'   => 'fa-solid',
                'fa-regular' => 'fa-regular',
                'fa-brands'  => 'fa-brands',
                'fa-light'   => 'fal',
                'fa-thin'    => 'fat',
                'fa-duotone' => 'fad',
            ];
            $vitStyle = $vitStyleMap[strtolower($vitM[1])] ?? 'fa-solid';

            return '<i class="' . e($vitStyle) . ' fa-' . e($vitM[2]) . ' vit-ic-fa ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true"></i>';
        }

        /* ۵) رشتهٔ خام کلاس Font Awesome */
        if (preg_match('/^fa-[a-z0-9-]+$/', $vitIcon)) {
            /* نام قدیمی FA4 مثل «fa-home» — نسخهٔ ۶ شِم دارد */
            return '<i class="fa-solid ' . e($vitIcon) . ' vit-ic-fa ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true"></i>';
        }
        if (preg_match('/^(fa[brsdlwt]|fa-(?:solid|regular|brands|light|thin|duotone))\s+fa-[a-z0-9-]+$/i', $vitIcon)) {
            return '<i class="' . e($vitIcon) . ' vit-ic-fa ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true"></i>';
        }

        /* ۶) MDI — کلاس خام یا با پیشوند */
        if (preg_match('/^mdi-[a-z0-9-]+$/i', $vitIcon) || preg_match('/^mdi\s*[:|]\s*([a-z0-9-]+)$/i', $vitIcon, $vitMdiM)) {
            if (! isset($vitMdiM)) {
                preg_match('/^mdi-([a-z0-9-]+)$/i', $vitIcon, $vitMdiM);
            }
            $snr_mdi_glyphs = is_array($snr_mdi_glyphs) ? $snr_mdi_glyphs : [];
            if (isset($vitMdiM[1]) && ! in_array(strtolower($vitMdiM[1]), $snr_mdi_glyphs, true)) {
                $snr_mdi_glyphs[] = strtolower($vitMdiM[1]);
            }

            return '<span class="mdi mdi-' . e($vitMdiM[1] ?? '') . ' vit-ic-mdi ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true"></span>';
        }

        /* ۶-ب) رشتهٔ خام «mdi mdi-flag» (کلاس + اسپیس — فرمت ذخیرهٔ آیکون‌پیکر پنل) — فاز ۲۶۳ */
        if (preg_match('/^mdi\s+mdi-([a-z0-9-]+)$/i', $vitIcon, $vitMdiM)) {
            $snr_mdi_glyphs = is_array($snr_mdi_glyphs) ? $snr_mdi_glyphs : [];
            if (isset($vitMdiM[1]) && ! in_array(strtolower($vitMdiM[1]), $snr_mdi_glyphs, true)) {
                $snr_mdi_glyphs[] = strtolower($vitMdiM[1]);
            }

            return '<span class="mdi mdi-' . e($vitMdiM[1]) . ' vit-ic-mdi ' . e($cls) . '"' . $vitStyleAttr . ' aria-hidden="true"></span>';
        }

        /* ۷) مقدار آیکون‌پیکر هسته — رفتار همان منوهای قدیمی هسته.
           IconRegistry::render خودش فرمت class|style را مدیریت می‌کند، پس
           مقدار کامل (با style) را می‌فرستیم تا رنگ/اندازه هم اعمال شود. */
        $vitFullValue = $vitStyle !== '' ? ($vitIcon . '|' . $vitStyle) : $vitIcon;
        if (function_exists('snr_menu_icon')) {
            try {
                $vitHtml = trim((string) snr_menu_icon($vitFullValue));
                if ($vitHtml !== '') {
                    return $vitHtml;
                }
            } catch (\Throwable $vitError) {
                /* helper هسته در دسترس نیست */
            }
        } elseif (class_exists(\App\Support\IconRegistry::class)) {
            try {
                $vitHtml = trim((string) \App\Support\IconRegistry::render($vitFullValue));
                if ($vitHtml !== '') {
                    return $vitHtml;
                }
            } catch (\Throwable $vitError) {
                /* کلاس هسته در دسترس نیست */
            }
        }

        /* ۸) نام سادهٔ لاتین → نزدیک‌ترین آیکون اسپرایت تم؛ هر چیز دیگر → بدون آیکون */
        if (preg_match('/^[a-z0-9-]+$/i', $vitIcon)) {
            return '<svg class="ic ' . e($cls) . '"' . $vitStyleAttr . '><use href="#i-' . e(nexus_cat_icon($vitIcon)) . '"/></svg>';
        }

        return '';
    }
}

if (!function_exists('get_widget')) {
    /**
     * فاز ۲۴۴ — شیم سازگاری «get_widget» برای شورت‌کد صفحات ([widget-KEY])
     * ----------------------------------------------------------------
     * صفحه‌ساز پنل مدیریت (pages/create) از گالری ویجت، شورت‌کد [widget-KEY]
     * را در محتوای صفحه می‌گذارد و هسته (ShortcodeHelper::renderWidget) برای
     * رندر آن تابع سراسری get_widget را صدا می‌زند — تابعی که فقط در تم
     * قدیمی WeblakShop وجود داشت و در تم ویترین تعریف نشده بود؛ نتیجه:
     * پیغام خطای «تابع get_widget پیدا نشد» در فرانت صفحات.
     *
     * ویوهای تم ویترین دادهٔ خودشان را با helperهای nexus_widget_* و
     * $widget->option() می‌سازند (متغیر $variables را مصرف نمی‌کنند)، پس:
     *  • اگر ویجتِ هم‌کلید توسط ماژولی در WidgetRegistry ثبت شده باشد،
     *    خروجی همان هندلر برگردانده می‌شود (رفتار هم‌سان با تم قدیمی)؛
     *  • در غیر این صورت آرایهٔ خالی کافی است — ویو با WidgetWrapper
     *    (شامل option() با فال‌بک کانفیگ + خواندن گزینه‌های ویجت واقعی
     *    دیتابیس هم‌کلید) ظاهر زیبا و مدرن همان ویجت را رندر می‌کند.
     */
    function get_widget($widget)
    {
        try {
            $vitKey = (string) ($widget->key ?? '');
            if ($vitKey !== '' && WidgetRegistry::has($vitKey)) {
                return WidgetRegistry::handle($vitKey, $widget);
            }
        } catch (\Throwable $vitError) {
            /* رجیستری در دسترس نیست — ادامه با آرایهٔ خالی */
        }

        return [];
    }
}

if (!function_exists('get_widget_uncached')) {
    /**
     * فاز ۲۴۴ — هم‌زوجِ بدون‌کشِ get_widget (قرارداد تم قدیمی؛ برای سازگاری
     * کامل هر فراخوانِ احتمالی هسته/تم‌های دیگر نگه داشته می‌شود)
     */
    function get_widget_uncached($widget)
    {
        return get_widget($widget);
    }
}

if (!function_exists('nexus_widget_stub')) {
    /**
     * فاز ۲۴۴ — شیء ویجتِ سبک برای رندر ویوهای ابزارک مجله (B-*) بیرون از
     * سامانهٔ مدیریت ویجت‌ها — مثلاً سایدبار چپِ تک‌صفحهٔ مقاله.
     * ------------------------------------------------------------
     * قرارداد با ویوها همان Widget/Eloquent قدیمی است:
     *   • option($key, $default): اول گزینهٔ ویجتِ واقعی هم‌کلید دیتابیس
     *     (اگر مدیر در پنل تنظیم کرده باشد)، بعد فالبک کانفیگ تم، بعد default
     *   • options: کالکشنِ شبیه OptionWrapper (hasCategory=false) تا
     *     nexus_widget_category_ids و مسیرِ فیلتر دسته بی‌خطا فالبک شود
     *   • id/title/updated_at: از ردیف دیتابیس هم‌کلید (برای کلید کش)
     */
    function nexus_widget_stub(string $key): object
    {
        return new class($key) {
            public $key;
            protected $row;
            protected $cfg;
            protected $optionsCol;

            public function __construct(string $key)
            {
                $this->key = $key;
                try {
                    $this->row = \App\Models\Widget::where('key', $key)
                        ->orderBy('id')->first();
                } catch (\Throwable $vitError) {
                    $this->row = null;
                }
                $this->cfg = (array) (
                    config('front.posts-widgets.' . $key)
                    ?: config('front.home-widgets.' . $key)
                    ?: []
                );

                $this->optionsCol = collect(($this->cfg['options'] ?? []))->map(function ($vitOpt) {
                    return new class(is_array($vitOpt) ? $vitOpt : []) {
                        public $key;
                        public $default;
                        public function __construct(array $data)
                        {
                            $this->key = $data['key'] ?? null;
                            $this->default = $data['default'] ?? null;
                            foreach ($data as $vitK => $vitV) {
                                if (!in_array($vitK, ['key', 'default'], true)) {
                                    $this->{$vitK} = $vitV;
                                }
                            }
                        }
                        public function hasCategory(): bool
                        {
                            return false;
                        }
                        public function categories()
                        {
                            return collect();
                        }
                        public function categoryFilter()
                        {
                            return null;
                        }
                        public function getCategoryIds(): array
                        {
                            return [];
                        }
                    };
                });
            }

            public function __get($name)
            {
                if ($name === 'options') {
                    return $this->optionsCol;
                }
                if ($name === 'id') {
                    return $this->row->id ?? null;
                }
                if ($name === 'updated_at') {
                    return $this->row->updated_at ?? null;
                }
                if ($name === 'title') {
                    return $this->row->title ?? ($this->cfg['title'] ?? $this->key);
                }
                if ($name === 'page') {
                    return $this->row->page ?? 'posts';
                }
                return $this->cfg[$name] ?? null;
            }

            public function __isset($name)
            {
                return $this->__get($name) !== null;
            }

            /* فاز ۲۴۴ — اگر ویجتِ هم‌کلید در پنل غیرفعال شده باشد، سایدبار
               تک‌مقاله همان سیاست صفحات ویجت‌محور را رعایت می‌کند */
            public function disabled(): bool
            {
                return $this->row && !((int) $this->row->is_active);
            }

            public function option($key, $default = null)
            {
                if ($this->row) {
                    try {
                        $vitFound = $this->row->options()->where('key', $key)->first();
                        if ($vitFound && $vitFound->value !== null && $vitFound->value !== '') {
                            return $vitFound->value;
                        }
                    } catch (\Throwable $vitError) {
                        /* رابطهٔ گزینه‌ها در دسترس نبود — فالبک کانفیگ */
                    }
                }

                foreach (($this->cfg['options'] ?? []) as $vitOpt) {
                    if (isset($vitOpt['key']) && $vitOpt['key'] === $key) {
                        return $vitOpt['default'] ?? $default;
                    }
                }

                return $default;
            }
        };
    }
}

/* =====================================================================
 |  فاز ۲۸۵ — توضیح متای صفحات (SEO / PageSpeed)
 |  ---------------------------------------------------------------------
 |  ریشهٔ «Document does not have a meta description — Description text is
 |  empty» در گزارش PageSpeed: کلید info_short_description در این سایت
 |  خالی است و همهٔ لایهوت‌ها بدون فالبک خروجیِ content="" می‌دهند.
 |  این هلپر زنجیرهٔ فالبک مشترک می‌سازد:
 |    ۱) $description صفحه (اگر کد صفحه داده باشد)
 |    ۲) info_short_description (تنظیمات کلی ادمین)
 |    ۳) متن پیش‌فرض از نام سایت — تا هیچ صفحه‌ای خالی خروجی ندهد
 |  (متن به‌گونه‌ای ساخته می‌شود که در گوگل و شبکه‌های اجتماعی معنا داشته باشد)
 |  ===================================================================== */
if (!function_exists('nexus_meta_description')) {
    function nexus_meta_description(?string $pageDescription = null, int $maxChars = 165): string
    {
        $candidate = trim((string) $pageDescription);
        if ($candidate === '') {
            $candidate = trim((string) option('info_short_description', ''));
        }
        if ($candidate === '') {
            $siteTitle = trim((string) option('info_site_title', ''));
            $candidate = 'فروشگاه اینترنتی ' . ($siteTitle !== '' ? $siteTitle : 'آنلاین شاپ')
                . '؛ خرید آنلاین با ضمانت اصالت کالا، ارسال سریع، پرداخت امن و پشتیبانی ۷ روز هفته.';
        }
        /* متن از منابع ادمین می‌تواند HTML/خط جدید داشته باشد — پاکسازی */
        $candidate = trim(preg_replace('/\s+/u', ' ', strip_tags($candidate)) ?? $candidate);

        if (mb_strlen($candidate) > $maxChars) {
            $cut = mb_substr($candidate, 0, $maxChars);
            $space = mb_strrpos($cut, ' ');
            $candidate = rtrim($space !== false ? mb_substr($cut, 0, $space) : $cut);
        }

        return $candidate;
    }
}

/* =====================================================================
 |  فاز ۲۸۵ — URL تصویر پاسخگو (بهینه‌سازی PageSpeed)
 |  ---------------------------------------------------------------------
 |  تصاویر آپلودی با ابعاد اصلی سرو می‌شدند (لپ‌تاپ ۳۰۰۰×۴۵۰۰، لوگو ۲۰۰۷px،
 |  کارت محصول ۸۰۰×۸۰۰ در جعبهٔ ۱۱۰px …) — بزرگ‌ترین فرصت گزارش PageSpeed
 |  (Improve image delivery ≈۳۳۲۷KB). این هلپر URL نسخهٔ اندازه‌شدهٔ WebP
 *  را از خط لولهٔ /img/{preset}/{path} می‌سازد (ImageController).
 |    • فقط مسیرهای محلی بازنویسی می‌شوند؛ URL خارجی/data-uri عیناً برمی‌گردد
 |    • فایل مبنا موجود نباشد یا GD نباشد → URL اصلی (بدون هیچ ریسکی)
 |  فراخوانی:  nexus_img($src, 300, 300)          → scaleDown
 |             nexus_img($src, 1200, 800, true)   → cover (برش مرکزی)
 |  ===================================================================== */
if (!function_exists('nexus_img')) {
    function nexus_img(?string $src, int $w, int $h, bool $crop = false): string
    {
        $original = (string) $src;

        if ($original === '' || $w < 8 || $h < 8 || $w > 2560 || $h > 2560) {
            return $original;
        }
        /* فقط مسیرهای محلی: /uploads/… یا uploads/… یا asset-های مطلق خود سایت */
        if (preg_match('/^(https?:)?\/\//i', $original)) {
            /* URL مطلق — فقط اگر مالِ همین سایت است بازنویسی شود */
            $base = rtrim((string) (parse_url(url('/'), PHP_URL_HOST) ?? ''), '/');
            $parsed = parse_url($original);
            if (empty($parsed['host']) || strcasecmp($parsed['host'], $base) !== 0) {
                return $original; /* CDN/دامین دیگر — دست نمی‌زنیم */
            }
            $path = ltrim((string) ($parsed['path'] ?? ''), '/');
        } else {
            $path = ltrim($original, '/');
        }

        if ($path === '' || str_contains($path, '..')) {
            return $original;
        }

        /* فاز ۴ — مسیرهای «سورس تم» (themes/X/src/resources/assets/…) که در
           دیتای دمو/پیش‌فرض کاتالوگ‌های تم ذخیره می‌شوند، به مسیر عمومی
           منتشرشدهٔ همان دارایی (themes/X/…) نگاشت می‌شوند تا بعد از انتشار
           دارایی‌های تم قابل سرو/تغییر اندازه باشند؛ در غیر این صورت
           is_file جواب منفی می‌داد و مسیر خام ۴۰۴ می‌شد. */
        if (preg_match('#^themes/([^/]+)/src/resources/assets/(.+)$#i', $path, $nxM)) {
            $path = 'themes/' . $nxM[1] . '/' . $nxM[2];
        }

        /* فقط مسیرهای آپلودی/دارایی‌های خودمان؛ SVG قابل تغییراندازه با GD نیست */
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'], true)) {
            return $original;
        }
        if (!is_file(public_path($path))) {
            return $original;
        }

        return url('/img/' . ($crop ? 'c' : '') . $w . 'x' . $h . '/' . $path);
    }
}

/* =====================================================================
 |  فاز ۲۸۵ — ابعاد واقعی تصویر محلی (برای width/height صریح بدون CLS)
 |  ---------------------------------------------------------------------
 |  جعبهٔ نمایش برخی تصاویر (مثل لوگو با max-height) نسبت طبیعی را حفظ
 |  می‌کند؛ اتریبیوت‌های width/height باید همان نسبت واقعی فایل را بدهند
 |  تا قبل از لود هم نسبت درست باشد (CLS صفر) و بعد از لود کشیده نشود.
 |  یک‌بار getimagesize + کش همیشگی per-path.
 |  ===================================================================== */
if (!function_exists('nexus_img_dim')) {
    function nexus_img_dim(?string $path): ?array
    {
        $path = ltrim((string) $path, '/');
        if ($path === '' || str_contains($path, '..') || str_contains($path, '://')) {
            return null;
        }
        try {
            return Cache::rememberForever('nx.imgdim.' . md5($path), function () use ($path) {
                $abs = public_path($path);
                if (!is_file($abs)) {
                    return null;
                }
                $info = @getimagesize($abs);
                if (!$info || empty($info[0]) || empty($info[1])) {
                    return null;
                }
                return [(int) $info[0], (int) $info[1]];
            });
        } catch (\Throwable $dimException) {
            return null;
        }
    }
}

/* ═══════════════════════════════════════════════════════════════════════════
   فاز ۸ — هلپرهای ویجت‌های NX-18/NX-19/NX-20/NX-21/NX-22/NX-24
   -------------------------------------------------------------------------
   • nexus_video_embed            — تبدیل لینک ویدیو (یوتیوب/آپارات/ویمیو/فایل)
                                    به embed یا فایل مستقیم برای پخش مودال
   • nexus_product_by_id_strict   — کالای منتشرشده با شناسه (برای آیتم‌های
                                    «امکانات قالب» که شناسهٔ کالا دارند)
   • nexus_price_history_for      — تاریخچهٔ واقعی قیمت یک کالا در بازه‌های
                                    ۷/۳۰/۹۱ روز از price_changes (بدون کشِ ویجت)
   • nexus_loot_*                 — جعبهٔ شانس: شناسهٔ بازدیدکننده، ثبت/خواندن
                                    بردِ روزانه (option تم) و رندر جوایز صفحهٔ
                                    امکانات قالب با وزن شانس
   ===================================================================== */

if (!function_exists('nexus_video_embed')) {
    /**
     * تبدیل لینک ویدیو به embed/فایل — خروجی:
     *   ['type' => 'embed'|'file', 'src' => url] یا null (لینک نامعتبر)
     * پشتیبانی: youtu.be / youtube.com (watch|shorts|embed)، آپارات،
     * ویمیو و فایل مستقیم mp4|webm|ogg|m3u8.
     */
    function nexus_video_embed(?string $url): ?array
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        /* یوتیوب: youtu.be/ID — watch?v=ID — shorts/ID — embed/ID — live/ID */
        if (preg_match('#(?:youtu\.be/|(?:youtube(?:-nocookie)?\.com)/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/))([A-Za-z0-9_\-]{6,})#i', $url, $m)) {
            return ['type' => 'embed', 'src' => 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0&autoplay=1&modestbranding=1'];
        }

        /* آپارات: aparat.com/v/HASH */
        if (preg_match('#aparat\.com/v/([A-Za-z0-9_\-]+)#i', $url, $m)) {
            return ['type' => 'embed', 'src' => 'https://www.aparat.com/video/video/embed/videohash/' . $m[1] . '/vt/frame'];
        }

        /* ویمیو: vimeo.com/ID (یا player.vimeo.com/video/ID) */
        if (preg_match('#vimeo\.com/(?:video/)?(\d{4,})#i', $url, $m)) {
            return ['type' => 'embed', 'src' => 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1'];
        }

        /* فایل مستقیم */
        if (preg_match('#\.(mp4|webm|ogg|m3u8)(\?|$)#i', $url)) {
            return ['type' => 'file', 'src' => $url];
        }

        return null;
    }
}

if (!function_exists('nexus_product_by_id_strict')) {
    /**
     * کالای منتشرشده با شناسه (ورودی رشته/عدد) — برای آیتم‌های
     * «امکانات قالب»؛ ناموجود/نامنتشر = null (بدون فالبک خودکار).
     */
    function nexus_product_by_id_strict($id)
    {
        $id = (int) preg_replace('/[^0-9]/', '', (string) $id);
        if ($id <= 0) {
            return null;
        }

        try {
            return Product::query()
                ->with(['lowestPrice', 'category:id,title,slug'])
                ->published()
                ->find($id);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('nexus_price_history_for')) {
    /**
     * تاریخچهٔ واقعی قیمت «یک کالا» در بازه‌های روز داده‌شده — منبع:
     * جدول price_changes + قیمت فعلی به‌عنوان نقطهٔ آخر. خروجی:
     * ['data' => ['7' => [...], '30' => [...], '91' => [...]],
     *  'current' => float, 'change' => int (درصد نسبت به اولین نقطهٔ بازهٔ بزرگ)]
     * کالای بی‌قیمت یا بی‌تاریخچه = null.
     */
    function nexus_price_history_for($product, array $ranges = [7, 30, 91]): ?array
    {
        if (!$product) {
            return null;
        }

        $current = $product->getLowestPrice(true);
        if ($current === null || (float) $current <= 0) {
            $current = $product->getLowestPrice();
        }
        if ($current === null || (float) $current <= 0) {
            return null;
        }

        try {
            $changes = \Illuminate\Support\Facades\DB::table('price_changes')
                ->where('product_id', $product->id)
                ->where('created_at', '>=', now()->subDays((int) max($ranges)))
                ->orderBy('created_at')
                ->get(['price', 'discount', 'created_at']);
        } catch (\Throwable $e) {
            $changes = collect();
        }

        /* سری کامل: تغییرات ثبت‌شده + قیمت فعلی به‌عنوان نقطهٔ آخر */
        $full = [];
        foreach ($changes as $nxChange) {
            $val = (float) (($nxChange->discount ?: 0) ?: ($nxChange->price ?: 0));
            if ($val > 0) {
                $full[] = ['t' => strtotime((string) $nxChange->created_at) * 1000, 'v' => $val];
            }
        }
        $full[] = ['t' => now()->getTimestamp() * 1000, 'v' => (float) $current];

        $data = [];
        foreach ($ranges as $nxRange) {
            $from = now()->subDays((int) $nxRange)->getTimestamp() * 1000;
            $window = array_values(array_filter($full, fn ($p) => $p['t'] >= $from));
            if (count($window) < 2) {
                continue;
            }
            /* فشرده‌سازی به حداکثر ۱۴ نقطه برای SVG سبک */
            $data[(string) $nxRange] = array_values(array_map(fn ($p) => $p['v'], nexus_downsample_series($window, 14)));
        }

        if (empty($data)) {
            return null;
        }

        $first = $full[0]['v'] ?? 0;
        $last  = $full[count($full) - 1]['v'] ?? 0;
        $change = ($first > 0 && $last > 0) ? (int) round(($last - $first) / $first * 100) : 0;

        return [
            'data'    => $data,
            'current' => (float) $current,
            'change'  => $change,
        ];
    }
}

if (!function_exists('nexus_loot_uid')) {
    /**
     * شناسهٔ یکتای بازدیدکننده برای محدودیت روزانهٔ جعبهٔ شانس:
     * کاربر واردشده = «u{id}»؛ مهمان = کوکی «nx_loot_uid» (اگر باشد).
     * خروجی خالی یعنی هنوز شناسه‌ای نیست (اولین بازدید مهمان).
     */
    function nexus_loot_uid(): string
    {
        try {
            $user = auth()->user();
            if ($user) {
                return 'u' . $user->id;
            }

            $cookie = trim((string) request()->cookie('nx_loot_uid', ''));
            if ($cookie !== '' && preg_match('/^[A-Za-z0-9_\-]{8,64}$/', $cookie)) {
                return 'g' . $cookie;
            }
        } catch (\Throwable $e) {
            /* خارج از چرخهٔ درخواست — بدون شناسه */
        }

        return '';
    }
}

if (!function_exists('nexus_loot_claim_record')) {
    /**
     * رکورد بردِ جعبهٔ شانس بازدیدکننده (option تم با کلید nx_loot_claim_{uid}).
     * خروجی: ['date' => 'Y-m-d', 'prize' => [...], 'ts' => int] یا null.
     */
    function nexus_loot_claim_record(string $uid): ?array
    {
        if ($uid === '') {
            return null;
        }

        $raw = trim((string) option('nx_loot_claim_' . $uid, ''));
        if ($raw === '') {
            return null;
        }

        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }
}

if (!function_exists('nexus_loot_is_claimed_today')) {
    /**
     * آیا این بازدیدکننده امروز جایزه گرفته است؟ (محدودیت روزانه)
     */
    function nexus_loot_is_claimed_today(?array $record): bool
    {
        return is_array($record)
            && ($record['date'] ?? '') === now()->format('Y-m-d');
    }
}

if (!function_exists('nexus_loot_prize_payload')) {
    /**
     * خروجی JSON یک جایزهٔ صفحهٔ امکانات قالب برای ویجت/کنترلر:
     * n (نام)، s (توضیح)، type (product|code|text)، link، p (قیمت)،
     * img (تصویر کالا)، code (کد تخفیف).
     */
    function nexus_loot_prize_payload(array $entry): ?array
    {
        $title = trim((string) ($entry['title'] ?? ''));
        if ($title === '') {
            return null;
        }

        $type = in_array($entry['type'] ?? 'text', ['product', 'code', 'text'], true) ? ($entry['type'] ?? 'text') : 'text';
        $payload = [
            'n'    => $title,
            's'    => trim((string) ($entry['desc'] ?? '')),
            'type' => $type,
            'link' => trim((string) ($entry['link'] ?? '')),
            'p'    => 0,
            'img'  => '',
            'code' => '',
        ];

        if ($type === 'product') {
            $product = nexus_product_by_id_strict($entry['product_id'] ?? '');
            if ($product) {
                $payload['n']    = $title;
                $payload['s']    = $payload['s'] !== '' ? $payload['s'] : (string) ($product->category->title ?? 'کالای فروشگاه');
                $payload['p']    = (int) ($product->getLowestPrice(true) ?? 0);
                $payload['img']  = $product->image ? nexus_img($product->image, 160, 160) : '';
                $payload['link'] = $payload['link'] !== '' ? $payload['link'] : route('front.products.show', ['product' => $product]);
            } else {
                /* کالای نامعتبر = جایزهٔ متنی هم‌نام */
                $payload['type'] = 'text';
            }
        } elseif ($type === 'code') {
            $payload['code'] = trim((string) ($entry['code'] ?? ''));
        }

        return $payload;
    }
}

if (!function_exists('nexus_loot_pick_prize')) {
    /**
     * انتخاب تصادفی وزن‌دار یک جایزه از آیتم‌های صفحهٔ امکانات قالب.
     * وزن ۰ یا کالای نامعتبر = حذف از استخراج؛ خروجی payload یا null.
     */
    function nexus_loot_pick_prize(array $entries): ?array
    {
        $pool = [];
        foreach ($entries as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $weight = max(0, (int) preg_replace('/[^0-9]/', '', (string) ($entry['weight'] ?? '1')));
            if ($weight <= 0) {
                continue;
            }
            $payload = nexus_loot_prize_payload($entry);
            if ($payload) {
                $pool[] = ['w' => $weight, 'prize' => $payload];
            }
        }

        if ($pool === []) {
            return null;
        }

        $total = array_sum(array_column($pool, 'w'));
        $roll  = mt_rand(1, (int) $total);
        foreach ($pool as $item) {
            $roll -= $item['w'];
            if ($roll <= 0) {
                return $item['prize'];
            }
        }

        return $pool[count($pool) - 1]['prize'];
    }
}

if (!function_exists('nexus_loot_store_claim')) {
    /**
     * ثبت برد جایزه برای شناسهٔ بازدیدکننده (محدودیت روزانهٔ سمت سرور).
     * خروجی رکورد ثبت‌شده؛ در نبود شناسه null (اولین برد مهمان — کوکی در پاسخ ست می‌شود).
     */
    function nexus_loot_store_claim(string $uid, array $prize): ?array
    {
        $record = [
            'date'  => now()->format('Y-m-d'),
            'ts'    => now()->getTimestamp(),
            'prize' => $prize,
        ];

        if ($uid !== '') {
            try {
                option_update('nx_loot_claim_' . $uid, json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $record;
    }
}

/**
 * فاز ۱۴ — گروه‌های لینک فوترِ اختصاصی قالب فعال.
 * ---------------------------------------------------------------------------
 * داده از پنل «امکانات قالب ← لینک‌های فوتر» (ThemeFooterLinks اپ) می‌آید:
 * option با کلید theme_footer_links_{قالب} شامل
 *   ['groups' => [['title','enabled','pages'=>[شناسهٔ صفحهٔ ابزارک],'links'=>[['title','url','enabled','new_tab']]]]]
 *
 * فیلتر فرانت:
 *   • گروه/لینک غیرفعال حذف می‌شود؛ لینک بی‌عنوان/بی‌آدرس حذف می‌شود
 *   • pages خالی = همهٔ صفحه‌ها؛ در غیر این صورت فقط وقتی زمینهٔ «صفحهٔ فعال»
 *     (front_widget_page_context — home/posts) در همان صفحات باشد نمایش داده می‌شود
 * کش ۵ دقیقه‌ای با کلید تم‌محور «footer.theme.links.{اسلاگ‌قالب}» (فاز ۱۵ —
 * پنل بعد از ذخیره با ThemeFooterLinks::cacheKey() همین کلید را می‌شکند;
 * هم‌قرارداد در همهٔ تم‌های SaniarTheme/VitrinTheme/WeblakShop).
 */
if (!function_exists('nexus_footer_link_groups')) {
function nexus_footer_link_groups(): array
{
    try {
        $theme = function_exists('current_theme_name') ? current_theme_name() : 'theme';
        $slug = strtolower(preg_replace('/[^A-Za-z0-9]+/', '_', (string) $theme) ?: 'theme');

        return \Illuminate\Support\Facades\Cache::remember('footer.theme.links.' . $slug, 300, function () use ($slug) {
            $key = 'theme_footer_links_' . $slug;

            $data = json_decode((string) option($key, ''), true);
            if (!is_array($data) || !isset($data['groups']) || !is_array($data['groups'])) {
                return [];
            }

            /* زمینهٔ صفحهٔ فعال (صفحه‌ساز home/posts) — بیرونِ آن صفحات صفر است */
            $ctx = 0;
            try {
                if (app()->bound('front.option.context')) {
                    $ctx = (int) app('front.option.context');
                }
            } catch (\Throwable $e) {
                $ctx = 0;
            }

            $out = [];

            foreach ($data['groups'] as $group) {
                if (!is_array($group) || empty($group['enabled'])) {
                    continue;
                }

                $title = trim((string) ($group['title'] ?? ''));
                if ($title === '') {
                    continue;
                }

                /* نمایش در صفحه‌ها — خالی = همهٔ صفحه‌ها */
                $pages = array_values(array_filter(array_map('intval', (array) ($group['pages'] ?? []))));
                if ($pages !== [] && !in_array($ctx, $pages, true)) {
                    continue;
                }

                $links = [];
                foreach ((array) ($group['links'] ?? []) as $link) {
                    if (!is_array($link) || empty($link['enabled'])) {
                        continue;
                    }
                    $lTitle = trim((string) ($link['title'] ?? ''));
                    $lUrl = trim((string) ($link['url'] ?? ''));
                    if ($lTitle === '' || $lUrl === '') {
                        continue;
                    }
                    $links[] = [
                        'title'   => $lTitle,
                        'url'     => $lUrl,
                        'new_tab' => !empty($link['new_tab']),
                    ];
                }

                if ($links === []) {
                    continue;
                }

                $out[] = ['title' => $title, 'links' => $links];
            }

            return $out;
        });
    } catch (\Throwable $e) {
        return [];
    }
}
}
