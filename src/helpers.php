<?php

use App\Models\Banner;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slider;
use App\Models\Widget;
use App\Models\Brand;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\WidgetRegistry;
use App\Models\Tag;

/*
 * گارد یکتایی لود helpers قالب تم سانیار
 * اگر این فایل به هر دلیل دوباره include شود (مثلاً از مسیر دیگر یا
 * provider تکراری)، توابع دوباره تعریف نمی‌شوند و از «Cannot redeclare
 * function» جلوگیری می‌شود.
 */
if (defined('SANIAR_THEME_HELPERS_LOADED')) {
    return;
}
define('SANIAR_THEME_HELPERS_LOADED', 1);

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

/**
 * فاز ۲۰۶ — واکشی مشترک بنرهای «تکی/دوتایی/سه‌تایی/چهارتایی» برای ویجت‌ها:
 *
 * ریشهٔ گزارشِ «بنر اضافه کردم اما نمایش نمی‌دهد»:
 *   ۱) فیلتر SQL روی places با مقدارِ خالی/نالِ گزینهٔ «گروه» ابزارک
 *      (whereJsonContains('places', null) همیشه خالی برمی‌گرداند)
 *   ۲) فیلتر دوباره در ویو با in_array روی placesِ خالیِ بنر
 *
 * منطق جدید:
 *   - گروه بنر ثابت است (پارامتر)؛ فقط «گروه نمایش/موقعیت» (place1 تا place4)
 *     از تنظیمات خود ابزارک خوانده می‌شود.
 *   - بنرِ بدون هیچ موقعیت ثبت‌شده، در همهٔ گروه‌های نمایش دیده می‌شود
 *     (تا بنرهایی که فقط گروه و صفحه‌شان ثبت شده پنهان نشوند).
 *   - صفحه: اول بنرهای همین صفحه؛ اگر نبود، فالبک به بنرهای بی‌محدودیت/همان
 *     گروه تا ابزار هیچ‌وقت جلوه‌گاه خالی ندهد.
 *
 * @param mixed  $widget
 * @param string $group    گروه بنر (index_middle_banners و ...)
 * @param int    $count    تعداد ثابت ابزارک (۱/۲/۳/۴)
 * @param string $placeKey کلید گزینهٔ «گروه نمایش» در تنظیمات ابزارک
 * @return \Illuminate\Support\Collection
 */
if (!function_exists('front_widget_banners')) {
function front_widget_banners($widget, string $group, int $count, string $placeKey = 'place')
{
    $place    = $widget->option($placeKey, 'index_banners_place1');
    $ordering = $widget->option('ordering', 'asc');

    $groupBanners = saniar_widget_page_filter(Banner::whereJsonContains('groups', $group), $widget)
        ->where('published', true)
        ->orderBy('ordering', in_array($ordering, ['asc', 'desc']) ? $ordering : 'asc')
        ->get();

    /* فیلتر موقعیت: بنر بدون موقعیت = همهٔ گروه‌ها */
    $byPlace = function ($banners) use ($place) {
        return $banners->filter(function (Banner $banner) use ($place) {
            return empty($banner->places) || in_array($place, (array) $banner->places, true);
        })->values();
    };

    /* فیلتر صفحه: بنرِ بدون صفحه ثبت‌شده = همهٔ صفحات */
    $byPage = function ($banners, string $page) {
        return $banners->filter(function (Banner $banner) use ($page) {
            return empty($banner->pages) || in_array($page, (array) $banner->pages, true);
        })->values();
    };

    $banners = $byPlace($byPage($groupBanners, (string) $widget->page));

    /* فالبک: اگر ادمین بنر را فقط برای صفحهٔ دیگری آپلود کرده باشد (اشتباه رایج)،
       بنرهای همان گروه/موقعیت بدون محدودیت صفحه نمایش داده شوند */
    if (count($banners) === 0) {
        $banners = $byPlace($groupBanners);
    }

    return $banners->take($count)->values();
}
}

if (!function_exists('get_widget')) {
function get_widget($widget)
{
    /*
     * گارد null: اگر رکورد ویجت در دیتابیس نباشد (نصب تازه یا ویجت
     * غیرفعال‌شده)، برخی کنترلرها first() خالی پاس می‌دهند و دسترسی به
     * $widget->key باعث «Attempt to read property key on null» می‌شد.
     * آرایهٔ خالی برمی‌گردد تا ویوها با @if/count() بدون Fatal مدیریتش کنند.
     */
    if (empty($widget) || !isset($widget->key)) {
        return [];
    }

    if (WidgetRegistry::has($widget->key)) {
        return WidgetRegistry::handle($widget->key, $widget);
    }

    // FIX کارایی مقیاس: خروجی ویجت‌های صفحه اصلی تا ۵ دقیقه کش می‌شود.
    // کلید شامل updated_at ویجت است تا ویرایش ویجت در پنل، بلافاصله کش را باطل کند.
    // + مهر تازگی محصول/قیمت: تغییر شگفت‌انگیز/تخفیف بدون غیرفعال‌کردن
    // ویجت هم بلافاصله (حداکثر ۶۰ ثانیه) در صفحهٔ اصلی اعمال شود.
    $cacheKey = 'front.widget.' . $widget->id . '.'
        . ($widget->updated_at ? $widget->updated_at->timestamp : 0)
        . '.' . md5(front_products_freshness());

    return Cache::remember($cacheKey, 300, function () use ($widget) {
        return get_widget_uncached($widget);
    });
}
}

if (!function_exists('get_widget_uncached')) {
function get_widget_uncached($widget)
{
    $variables = [];

    switch ($widget->key) {

        case 'fullscreen-slider': {
            $variables['fullscreen_slider'] = saniar_widget_page_filter(Slider::detectLang(), $widget)
                ->whereJsonContains('groups', 'fullscreen_slider')
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            /* تعداد اسلایدر موبایل از تنظیمات خود ابزارک */
            $variables['mobile_sliders'] = saniar_widget_page_filter(Slider::detectLang(), $widget)
                ->whereJsonContains('groups', 'mobile_sliders')
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('mobile_number', $widget->option('number', 5)))
                ->get();

            break;
        }

        case 'main-slider': {
            $variables['main_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'main_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            /* فالبک: اگر ادمین اسلایدری در گروه main_sliders نگذاشته،
               اسلایدرهای گروه fullscreen_slider (که روی سایت موجود است) نمایش داده
               می‌شوند تا ابزار همیشه کار کند و صفحهٔ خالی دیده نشود. */
            if (count($variables['main_sliders']) === 0) {
                $variables['main_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'fullscreen_slider'), $widget)
                    ->whereJsonContains('pages', $widget->page)
                    ->where('published', true)
                    ->orderBy('ordering', $widget->option('ordering', 'asc'))
                    ->take($widget->option('number', 5))
                    ->get();
            }

            $variables['mobile_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'mobile_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            /* تنظیمات مخصوص همین نمونه ابزارک:
               ستون محصولات شگفت‌انگیز با تایمر + دو بنر کناری هرکدام با کلید
               «بله/خیر» خودشان — تا هر نمونه main-slider چیدمان متفاوتی بگیرد */
            $variables['moment_products'] = collect();
            if ($widget->option('show_moment', 'yes') === 'yes') {
                $variables['moment_products'] = Product::query()
                    ->with('lowestPrice', 'category:id,title,slug')
                    ->select('id', 'title', 'type', 'category_id', 'slug', 'image', 'special', 'image_alt')
                    ->published()
                    ->available()
                    ->special()
                    ->orderByStock()
                    ->latest()
                    ->take(((int) $widget->option('moment_number', 6)) ?: 6)
                    ->get();
            }

            $variables['index_slider_banners'] = collect();
            if ($widget->option('show_banners', 'no') === 'yes') {
                $variables['index_slider_banners'] = saniar_widget_page_filter(Banner::whereJsonContains('groups', 'index_slider_banners'), $widget)
                    ->whereJsonContains('pages', $widget->page)
                    ->where('published', true)
                    ->orderBy('ordering', $widget->option('ordering', 'asc'))
                    ->take(((int) $widget->option('banner_number', 2)) ?: 2)
                    ->get();
            }

            break;
        }

        /* فاز ۲۰۶ — منطق مشترک بنرهای «تکی/دوتایی/سه‌تایی/چهارتایی»:
           ریشهٔ «بنر نمایش داده نمی‌شود» دو باگ بود:
           ۱) فیلتر SQL با مقدار null/خالیِ گزینهٔ «گروه» (whereJsonContains روی null)
           ۲) فیلتر دوباره در ویو (in_array روی places خالی بنر)
           حالا: واکشی کل بنرهای گروه + فیلتر صفحه/موقعیت در PHP؛ بنر بدون
           هیچ موقعیت ثبت‌شده در همهٔ گروه‌ها دیده می‌شود و اگر ادمین بنر را
           فقط برای صفحهٔ دیگری آپلود کرده باشد، فالبک بنر همان گروه جلوه‌گاه
           خالی را می‌بندد. */
        case 'middle-banners': {
            $variables['index_middle_banners'] = front_widget_banners($widget, 'index_middle_banners', 1);
            break;
        }

        /* اسلایدر شگفت‌انگیز سانیار: محصولات ویژه با تایمر + قیمت/تخفیف */
        case 'amazing-slider': {
            $amazingQuery = Product::query()
                ->with(['lowestPrice', 'category:id,title,slug', 'labels:id,title'])
                ->select(
                    'id',
                    'title',
                    'title_en',
                    'short_description',
                    'type',
                    'category_id',
                    'slug',
                    'image',
                    'special',
                    'special_end_date',
                    'image_alt'
                )
                ->published()
                ->available()
                ->special()
                ->orderByStock();

            $amazingCategoryFilter = $widget->options->where('key', 'categories')->first();
            if ($ids = front_widget_category_ids($amazingCategoryFilter, $widget->option('sub_category_products', 'yes') == 'yes')) {
                $amazingQuery->whereIn('category_id', $ids);
            }

            /* رفع ارور SQLSTATE[42S22] (Unknown column 'ordering' in 'order clause'):
               جدول products ستون ordering ندارد؛ مرتب‌سازی بر اساس گزینهٔ sort_type
               خود ابزارک (جدیدترین/پرفروش‌ترین/پربازدیدترین/ارزان‌ترین/گران‌ترین) */
            switch ($widget->option('sort_type', 'latest')) {
                case 'sell': {
                    $amazingQuery->orderBy('sell', 'desc');
                    break;
                }
                case 'view': {
                    $amazingQuery->orderBy('view', 'desc');
                    break;
                }
                case 'cheapest': {
                    $amazingQuery->orderByPrice('asc');
                    break;
                }
                case 'expensivest': {
                    $amazingQuery->orderByPrice('desc');
                    break;
                }
                default: {
                    $amazingQuery->latest();
                    break;
                }
            }

            $variables['amazing_products'] = $amazingQuery
                ->take((int) $widget->option('number', 6))
                ->get();

            break;
        }

        /* اسلایدر + دو بنر زیر هم کنارش (همان گروه‌های main-slider
           تا اسلایدر/بنرهای آپلودشدهٔ ادمین بدون تنظیم مجدد نمایش داده شوند) */

        case 'middle-brands': {
            /* فاز ۱۹۱ — بازطراحی ویجت برند:
               - فیلتر «نمایش در صفحهٔ اصلی» (show_on_home) — فقط وقتی ستون اضافه شده باشد
               - ترتیب نمایش از تنظیمات خود ابزارک (asc/desc)
               - تعداد از تنظیمات ابزارک */
            $brandsQuery = Brand::whereNotNull('image')
                ->where('image', '!=', '');

            /* ستون show_on_home اختیاری است (ادمین خودش مایگریشن را اجرا می‌کند)؛
               تا وقتی ستون نبود، همهٔ برندهای دارای تصویر نمایش داده می‌شوند */
            static $brandsShowOnHomeColumn = null;
            if ($brandsShowOnHomeColumn === null) {
                $brandsShowOnHomeColumn = Schema::hasColumn((new Brand)->getTable(), 'show_on_home');
            }

            if ($brandsShowOnHomeColumn) {
                $brandsQuery->where('show_on_home', true);
            }

            /* فاز ۱۹۲ — ترتیب نمایش از ستون ordering (مایگریشن ویرایش‌شدهٔ برندها):
               - اگر ستون ordering روی جدول موجود باشد → مرتب‌سازی دستی ادمین
               - در غیر این صورت (هاست‌هایی که هنوز ستون را اضافه نکرده‌اند) →
                 فالبک به created_at تا صفحهٔ اصلی هرگز ۴۲S22 نگیرد
               (هات‌فیکس قبلی orderBy('created_at') با این تغییر دیگر لازم نیست) */
            static $brandsOrderingColumn = null;
            if ($brandsOrderingColumn === null) {
                try {
                    $brandsOrderingColumn = Schema::hasColumn((new Brand)->getTable(), 'ordering');
                } catch (\Throwable) {
                    $brandsOrderingColumn = false;
                }
            }

            $variables['index_middle_brands'] = $brandsQuery
                ->orderBy($brandsOrderingColumn ? 'ordering' : 'created_at', $widget->option('ordering', 'asc'))
                ->take((int) ($widget->option('number', 5) ?: 5))
                ->get();

            break;
        }

        case 'slider-side-banners': {
            $variables['main_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'main_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            /* فالبک گروه fullscreen_slider — ابزار بدون آپلود جدید کار کند */
            if (count($variables['main_sliders']) === 0) {
                $variables['main_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'fullscreen_slider'), $widget)
                    ->whereJsonContains('pages', $widget->page)
                    ->where('published', true)
                    ->orderBy('ordering', $widget->option('ordering', 'asc'))
                    ->take($widget->option('number', 5))
                    ->get();
            }

            /* تعداد بنر کناری از تنظیمات خود ابزارک (پیش‌فرض ۲ بنر زیر هم) */
            $variables['index_slider_banners'] = saniar_widget_page_filter(Banner::whereJsonContains('groups', 'index_slider_banners'), $widget)
                ->whereJsonContains('places', $widget->option('place'))
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take((int) $widget->option('banner_number', 1) ?: 1)
                ->get();

            break;
        }

        case 'middle-banners-2': {
            /* فاز ۲۰۰: تعداد ثابت = ۲ — فاز ۲۰۶: واکشی مشترک با فیلتر درست موقعیت */
            $variables['index_middle_2_banners'] = front_widget_banners($widget, 'index_middle_2_banners', 2);
            break;
        }

        case 'middle-banners-3': {
            /* فاز ۲۰۰: تعداد ثابت = ۳ — فاز ۲۰۶: واکشی مشترک با فیلتر درست موقعیت */
            $variables['index_middle_3_banners'] = front_widget_banners($widget, 'index_middle_3_banners', 3);
            break;
        }

        case 'middle-banners-4': {
            /* فاز ۲۰۰: تعداد ثابت = ۴ — فاز ۲۰۶: واکشی مشترک با فیلتر درست موقعیت */
            $variables['index_middle_4_banners'] = front_widget_banners($widget, 'index_middle_4_banners', 4);
            break;
        }

        case 'coworker-sliders': {
            $variables['coworker_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'coworker_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering')
                ->take($widget->option('number', 2))
                ->get();

            break;
        }

        case 'sevices-sliders': {
            $variables['sevices_sliders'] = saniar_widget_page_filter(Slider::whereJsonContains('groups', 'sevices_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering')
                ->take($widget->option('number', 2))
                ->get();

            break;
        }

        case 'categories': {
            $ids             = [];
            $category_filter = $widget->options->where('key', 'categories')->first();

            if ($category_filter && $category_filter->hasCategory()) {
                $ids = $category_filter->categories()->pluck('categories.id');
            }

            /* اگر ادمین هیچ دسته‌ای انتخاب نکرده باشد ویجت کاملاً خالی
               رندر می‌شد؛ حالا همهٔ دسته‌های ریشهٔ محصول نمایش داده می‌شوند. */
            $categoryQuery = Category::published()->orderBy('ordering');

            if ($ids->isNotEmpty()) {
                $categoryQuery->whereIn('id', $ids);
            } else {
                $categoryQuery->where('type', 'productcat')->whereNull('category_id');
            }

            $variables['categories'] = $categoryQuery->get();

            break;
        }

        case 'post-categories': {
            $ids             = [];
            $category_filter = $widget->options->where('key', 'post_categories')->first();

            if ($category_filter && $category_filter->hasCategory()) {
                $ids = $category_filter->categories()->pluck('categories.id');
            }

            /* فالبک: بدون انتخاب دسته، همهٔ دسته‌های ریشهٔ مقالات (postcat)
               نمایش داده می‌شوند تا ویجت در صفحهٔ مقالات خالی نباشد. */
            $postCategoryQuery = Category::published()->orderBy('ordering');

            if ($ids->isNotEmpty()) {
                $postCategoryQuery->whereIn('id', $ids);
            } else {
                $postCategoryQuery->where('type', 'postcat')->whereNull('category_id');
            }

            $variables['categories'] = $postCategoryQuery->get();

            break;
        }

        case 'posts': {
            /* with(category) برای جلوگیری از N+1 در کارت مقاله (blog-card) */
            $posts = Post::query()->with('category:id,title,slug');

            $category_filter = $widget->options->where('key', 'categories')->first();
            if ($ids = front_widget_category_ids($category_filter)) {
                $posts->whereIn('category_id', $ids);
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'latest': {
                    $posts->latest();
                    break;
                }
                case 'view': {
                    $posts->orderBy('view', 'desc');
                    break;
                }
            }

            $posts->published()->latest()->take($widget->option('number', 10));

            $variables['posts'] = $posts->get();

            break;
        }

        case 'products-default-block':
        case 'products-moment-block':
        case 'products-multi-block':
        case 'products-colorful-block': {
            $products = Product::query()
                ->with('lowestPrice', 'category:id,title,slug,type')
                ->select(
                    'id',
                    'title',
                    'type',
                    'category_id',
                    'slug',
                    'image',
                    'special',
                    'image_alt'
                );

            $category_filter = $widget->options->where('key', 'categories')->first();
            if ($ids = front_widget_category_ids($category_filter, $widget->option('sub_category_products', 'yes') == 'yes')) {
                $products->whereIn('category_id', $ids);
            }

            switch ($widget->option('order_by_stock', 'yes')) {
                case 'yes': {
                    $products->orderByStock();
                    break;
                }
            }

            switch ($widget->option('products_type', 'all')) {
                case 'discount': {
                    $products->discount();
                    break;
                }
                case 'special': {
                    $products->special();
                    break;
                }
                case 'moment': {
                    $products->special();
                    break;
                }
            }

            switch ($widget->option('inventory_status', 'all')) {
                case 'available': {
                    $products->available();
                    break;
                }
                case 'unavailable': {
                    $products->unavailable();
                    break;
                }
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'latest': {
                    $products->latest();
                    break;
                }
                case 'sell': {
                    $products->orderBy('sell', 'desc');
                    break;
                }
                case 'view': {
                    $products->orderBy('view', 'desc');
                    break;
                }
                case 'cheapest': {
                    $products->orderByPrice('asc');
                    break;
                }
                case 'expensivest': {
                    $products->orderByPrice('desc');
                    break;
                }
            }

            $products->published()->latest()->take($widget->option('number', 10));

            $variables['products'] = $products->get();

            break;
        }

        case 'posts-default-block': {
            $posts = Post::query()
                ->with('category:id,title,slug');

            $category_filter = $widget->options->where('key', 'post_categories')->first();
            if ($category_filter && $category_filter->hasCategory()) {
                if ($ids = front_widget_category_ids($category_filter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $posts->whereIn('category_id', $ids);
                }
            }

            switch ($widget->option('posts_type', 'all')) {
                case 'is_editor_pick': {
                    $posts->where('is_editor_pick', true);
                    break;
                }
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'latest': {
                    $posts->latest();
                    break;
                }
                case 'oldest': {
                    $posts->oldest();
                    break;
                }
                case 'view': {
                    $posts->orderBy('view', 'desc');
                    break;
                }
                case 'random': {
                    $posts->inRandomOrder();
                    break;
                }
            }

            $posts->published()->take($widget->option('number', 10));

            $variables['posts'] = $posts->get();

            break;
        }

        case 'posts-three-box-block': {
            /* with(admin): جلوگیری از N+1 متای نویسنده در کارت بزرگ */
            $posts = Post::query()
                ->with(['category:id,title,slug', 'admin']);

            $category_filter = $widget->options->where('key', 'post_categories')->first();
            if ($category_filter && $category_filter->hasCategory()) {
                if ($ids = front_widget_category_ids($category_filter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $posts->whereIn('category_id', $ids);
                }
            }

            switch ($widget->option('posts_type', 'all')) {
                case 'is_editor_pick': {
                    $posts->where('is_editor_pick', true);
                    break;
                }
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'latest': {
                    $posts->latest();
                    break;
                }
                case 'oldest': {
                    $posts->oldest();
                    break;
                }
                case 'view': {
                    $posts->orderBy('view', 'desc');
                    break;
                }
                case 'random': {
                    $posts->inRandomOrder();
                    break;
                }
            }

            $posts->published()->take(3);

            $variables['posts'] = $posts->get();

            break;
        }

        case 'posts-big-box-block': {
            /* with(admin): جلوگیری از N+1 متای نویسنده در کارت بزرگ */
            $posts = Post::query()
                ->with(['category:id,title,slug', 'admin']);

            $category_filter = $widget->options->where('key', 'post_categories')->first();
            if ($category_filter && $category_filter->hasCategory()) {
                if ($ids = front_widget_category_ids($category_filter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $posts->whereIn('category_id', $ids);
                }
            }

            switch ($widget->option('posts_type', 'all')) {
                case 'is_editor_pick': {
                    $posts->where('is_editor_pick', true);
                    break;
                }
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'latest': {
                    $posts->latest();
                    break;
                }
                case 'oldest': {
                    $posts->oldest();
                    break;
                }
                case 'view': {
                    $posts->orderBy('view', 'desc');
                    break;
                }
                case 'random': {
                    $posts->inRandomOrder();
                    break;
                }
            }

            $posts->published()->take(6);

            $variables['posts'] = $posts->get();

            break;
        }

        case 'posts-tags': {
            $tags = Tag::query()
                ->select('tags.*')
                ->whereHas('posts', function ($query) {
                    $query->published();
                })
                ->withCount(['posts' => function ($query) {
                    $query->published();
                }]);

            switch ($widget->option('sort_type', 'most_used')) {
                case 'most_used': {
                    $tags->orderBy('posts_count', 'desc');
                    break;
                }
                case 'latest': {
                    $tags->latest();
                    break;
                }
                case 'oldest': {
                    $tags->oldest();
                    break;
                }
                case 'view': {
                    $tags->orderBy('view_count', 'desc');
                    break;
                }
                case 'random': {
                    $tags->inRandomOrder();
                    break;
                }
            }

            $ordering = $widget->option('ordering', 'asc');
            if ($widget->option('sort_type', 'most_used') != 'random') {
                $tags->orderBy('name', $ordering);
            }

            $tags->take($widget->option('number', 10));

            $variables['tags'] = $tags->get();

            break;
        }

        /* ==================================================================
           ویجت‌های صفحهٔ مقالات (مطابق blog.html تمپلیت سانیار)
           ================================================================== */

        /* ۱) هدر وبلاگ: دسته‌بندی‌ها + بنر + خبرهای داغ */
        case 'blog-header': {
            /* دسته‌بندی‌های مقالات (سایدبار راست) */
            $variables['blog_header_categories'] = Category::published()
                ->where('type', 'postcat')
                ->whereNull('category_id')
                ->orderBy('ordering')
                ->get(['id', 'title', 'slug', 'image']);

            /* فاز ۲۰۶ — بنر از ویجت‌های بنر (تکی/دوتایی/سه‌تایی/چهارتایی):
               نوع بنر + گروه نمایش (گروه اول تا چهارم) از تنظیمات خود ابزارک؛
               بنرِ بدون هیچ موقعیت ثبت‌شده در همهٔ گروه‌ها دیده می‌شود و اگر
               ادمین بنر را فقط برای صفحهٔ اصلی آپلود کرده باشد، فالبک همان
               گروه نشان داده می‌شود تا جلوه‌گاه خالی نماند. */
            $variables['blog_header_banners'] = collect();
            $blogHeaderBannerGroup = $widget->option('banner_type', 'index_middle_banners');
            if ($blogHeaderBannerGroup !== 'none') {
                $blogHeaderBannerCount = match (true) {
                    $blogHeaderBannerGroup === 'index_middle_2_banners' => 2,
                    $blogHeaderBannerGroup === 'index_middle_3_banners' => 3,
                    $blogHeaderBannerGroup === 'index_middle_4_banners' => 4,
                    default => 1,
                };

                $variables['blog_header_banners'] = front_widget_banners($widget, $blogHeaderBannerGroup, $blogHeaderBannerCount, 'banner_place');
            }

            /* سازگاری: کلید قدیمی (اولین بنر) برای ویوهای سفارشی احتمالی */
            $variables['blog_header_banner'] = $variables['blog_header_banners']->first();

            /* خبرهای داغ (۳ کارت blog-news-item) */
            $headerNewsQuery = Post::query()
                ->with('category:id,title,slug')
                ->select('id', 'title', 'slug', 'image', 'post_type', 'category_id', 'view', 'created_at');

            $headerNewsFilter = $widget->options->where('key', 'post_categories')->first();
            if ($headerNewsFilter && $headerNewsFilter->hasCategory()) {
                if ($ids = front_widget_category_ids($headerNewsFilter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $headerNewsQuery->whereIn('category_id', $ids);
                }
            }

            if ($widget->option('news_editor_pick', 'no') === 'yes') {
                $headerNewsQuery->where('is_editor_pick', true);
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'view': {
                    $headerNewsQuery->orderBy('view', 'desc');
                    break;
                }
                case 'random': {
                    $headerNewsQuery->inRandomOrder();
                    break;
                }
                default: {
                    $headerNewsQuery->latest();
                    break;
                }
            }

            $variables['blog_header_news'] = $headerNewsQuery
                ->published()
                ->take((int) $widget->option('news_number', 3) ?: 3)
                ->get();

            break;
        }

        /* ۲) اسلایدر مطالب وبلاگ (پربازدیدترین/جدیدترین/...) */
        case 'blog-mostviewed-slider': {
            $blogSliderQuery = Post::query()
                ->with('category:id,title,slug')
                ->select('id', 'title', 'slug', 'image', 'post_type', 'category_id', 'view', 'created_at');

            $blogSliderFilter = $widget->options->where('key', 'post_categories')->first();
            if ($blogSliderFilter && $blogSliderFilter->hasCategory()) {
                if ($ids = front_widget_category_ids($blogSliderFilter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $blogSliderQuery->whereIn('category_id', $ids);
                }
            }

            switch ($widget->option('sort_type', 'view')) {
                case 'latest': {
                    $blogSliderQuery->latest();
                    break;
                }
                case 'oldest': {
                    $blogSliderQuery->oldest();
                    break;
                }
                case 'random': {
                    $blogSliderQuery->inRandomOrder();
                    break;
                }
                default: {
                    $blogSliderQuery->orderBy('view', 'desc');
                    break;
                }
            }

            $variables['blog_slider_posts'] = $blogSliderQuery
                ->published()
                ->take((int) $widget->option('number', 10) ?: 10)
                ->get();

            break;
        }

        /* ۳) ویدیوهای وبلاگ: گرید tv-blog-item + پلی‌لیست سایدبار */
        case 'blog-videos': {
            $gridNumber    = (int) $widget->option('grid_number', 6) ?: 6;
            $sidebarNumber = (int) $widget->option('sidebar_number', 7) ?: 7;

            $videosQuery = Post::query()
                ->with('category:id,title,slug')
                ->select('id', 'title', 'slug', 'image', 'post_type', 'category_id', 'view', 'created_at')
                ->where('post_type', 'video');

            $videosFilter = $widget->options->where('key', 'post_categories')->first();
            if ($videosFilter && $videosFilter->hasCategory()) {
                if ($ids = front_widget_category_ids($videosFilter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $videosQuery->whereIn('category_id', $ids);
                }
            }

            if ($widget->option('sort_type', 'latest') === 'view') {
                $videosQuery->orderBy('view', 'desc');
            } else {
                $videosQuery->latest();
            }

            $blogVideos = $videosQuery->published()
                ->take(max($gridNumber, $sidebarNumber))
                ->get();

            /* فالبک: اگر هیچ ویدیویی نبود، آخرین مقالات (بدون آیکون پخش) */
            if ($blogVideos->isEmpty() && $widget->option('fallback_to_latest', 'yes') === 'yes') {
                $fallbackQuery = Post::query()
                    ->with('category:id,title,slug')
                    ->select('id', 'title', 'slug', 'image', 'post_type', 'category_id', 'view', 'created_at');

                if ($videosFilter && $videosFilter->hasCategory()) {
                    if ($ids = front_widget_category_ids($videosFilter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                        $fallbackQuery->whereIn('category_id', $ids);
                    }
                }

                $blogVideos = $fallbackQuery->published()
                    ->latest()
                    ->take(max($gridNumber, $sidebarNumber))
                    ->get();
            }

            $variables['video_grid_posts']    = $blogVideos->take($gridNumber)->values();
            $variables['video_sidebar_posts'] = $blogVideos->take($sidebarNumber)->values();

            break;
        }

        /* ۴) گرید آخرین مطالب وبلاگ */
        case 'blog-latest-grid': {
            $blogGridQuery = Post::query()
                ->with('category:id,title,slug')
                ->select('id', 'title', 'slug', 'image', 'post_type', 'category_id', 'view', 'created_at');

            $blogGridFilter = $widget->options->where('key', 'post_categories')->first();
            if ($blogGridFilter && $blogGridFilter->hasCategory()) {
                if ($ids = front_widget_category_ids($blogGridFilter, $widget->option('sub_category_post', 'yes') == 'yes')) {
                    $blogGridQuery->whereIn('category_id', $ids);
                }
            }

            switch ($widget->option('sort_type', 'latest')) {
                case 'view': {
                    $blogGridQuery->orderBy('view', 'desc');
                    break;
                }
                case 'oldest': {
                    $blogGridQuery->oldest();
                    break;
                }
                case 'random': {
                    $blogGridQuery->inRandomOrder();
                    break;
                }
                default: {
                    $blogGridQuery->latest();
                    break;
                }
            }

            $variables['blog_grid_posts'] = $blogGridQuery
                ->published()
                ->take((int) $widget->option('number', 8) ?: 8)
                ->get();

            break;
        }

        case 'faqs':
            $variables['faqs'] = \App\Models\Faq::where('published', true)
                ->take($widget->option('number', 10))
                ->orderBy('order', 'asc')
                ->get();
            break;
    }

    return $variables;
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
function widget_seeder()
{
    $theme = current_theme_name();

    if (Widget::where('theme', $theme)->exists()) {
        return;
    }

    // ویجت‌های صفحه اصلی
    $homeWidgets = [
        [
            'widget' => ['title' => 'بنر تکی', 'key' => 'middle-banners', 'theme' => $theme, 'ordering' => 1],
            /* فاز ۲۰۰ — گزینهٔ number حذف شد (تعداد برای بنرها ثابت است) */
            'options' => [['key' => 'place', 'value' => 'index_banners_place1']]
        ],
        [
            'widget' => ['title' => 'اسلایدر اصلی و بنر کناری', 'key' => 'main-slider', 'theme' => $theme, 'ordering' => 2],
            'options' => [['key' => 'number', 'value' => '5'], ['key' => 'banner_position', 'value' => 'left']]
        ],
        [
            'widget' => ['title' => 'استوری و هایلایت ها', 'key' => 'main-story', 'theme' => $theme, 'ordering' => 3],
            'options' => [['key' => 'number', 'value' => '10']]
        ],
        [
            'widget' => ['title' => 'محصولات ویژه', 'key' => 'products-colorful-block', 'theme' => $theme, 'ordering' => 4],
            'options' => array_merge(
                [['key' => 'title', 'value' => 'محصولات ویژه'], ['key' => 'block_color', 'value' => '#2ba5da']],
                baseProductOptions()
            )
        ],
        [
            'widget' => ['title' => 'بنر چهارتایی', 'key' => 'middle-banners-4', 'theme' => $theme, 'ordering' => 5],
            'options' => [['key' => 'place', 'value' => 'index_banners_place1']]
        ],
        [
            'widget' => ['title' => 'محصولات ویژه دو', 'key' => 'products-colorful-block', 'theme' => $theme, 'ordering' => 6],
            'options' => array_merge(
                [['key' => 'title', 'value' => 'محصولات ویژه'], ['key' => 'block_color', 'value' => '#53c83c']],
                baseProductOptions()
            )
        ],
        [
            'widget' => ['title' => 'کادر محصولات با پیشنهاد لحظه ای', 'key' => 'products-moment-block', 'theme' => $theme, 'ordering' => 7],
            'options' => [
                ['key' => 'products_type', 'value' => 'all'],
                ['key' => 'inventory_status', 'value' => 'all'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'order_by_stock', 'value' => 'yes'],
                ['key' => 'number', 'value' => '10'],
                ['key' => 'categories', 'value' => 'off'],
                ['key' => 'sub_category_products', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'دسته بندی ها', 'key' => 'categories', 'theme' => $theme, 'ordering' => 8],
            'options' => [
                ['key' => 'categories', 'value' => 'on', 'type' => 'product_categories', 'categories' => Category::where(['show_in_index' => 1, 'type' => 'productcat'])->pluck('id')]
            ]
        ],
        [
            'widget' => ['title' => 'محصولات تخفیف دار', 'key' => 'products-default-block', 'theme' => $theme, 'ordering' => 9],
            'options' => array_merge([['key' => 'title', 'value' => 'محصولات تخفیف دار'], ['key' => 'products_type', 'value' => 'discount']], baseProductOptions('no'))
        ],
        [
            'widget' => ['title' => 'بنر 4 تایی', 'key' => 'middle-banners-4', 'theme' => $theme, 'ordering' => 10],
            'options' => [['key' => 'place', 'value' => 'index_banners_place2']]
        ],
        [
            'widget' => ['title' => 'جدید ترین محصولات', 'key' => 'products-default-block', 'theme' => $theme, 'ordering' => 11],
            'options' => array_merge([['key' => 'title', 'value' => 'جدید ترین محصولات']], baseProductOptions('no'))
        ],
        [
            'widget' => ['title' => 'بنر دوتایی', 'key' => 'middle-banners-2', 'theme' => $theme, 'ordering' => 12],
            'options' => [['key' => 'place', 'value' => 'index_banners_place1']]
        ],
        [
            'widget' => ['title' => 'اسلایدر لوگو همکاران', 'key' => 'coworker-sliders', 'theme' => $theme, 'ordering' => 13],
            'options' => [['key' => 'number', 'value' => '10']]
        ],
        [
            'widget' => ['title' => 'بنر تکی', 'key' => 'middle-banners', 'theme' => $theme, 'ordering' => 14],
            'options' => [['key' => 'place', 'value' => 'index_banners_place2']]
        ],
    ];

    // ویجت‌های صفحه مقالات
    $postWidgets = [
        /* ویجت‌های جدید صفحهٔ مقالات (مطابق blog.html تمپلیت) — بالای لیست */
        [
            'widget' => ['title' => 'هدر وبلاگ', 'key' => 'blog-header', 'theme' => $theme, 'ordering' => 1, 'page' => 'posts'],
            'options' => [
                ['key' => 'show_search', 'value' => 'yes'],
                ['key' => 'show_categories', 'value' => 'yes'],
                /* فاز ۲۰۶ — بنر از ویجت‌های بنر: نوع بنر + گروه نمایش */
                ['key' => 'banner_type', 'value' => 'index_middle_banners'],
                ['key' => 'banner_place', 'value' => 'index_banners_place1'],
                ['key' => 'news_number', 'value' => '3'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'news_editor_pick', 'value' => 'no'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'پربازدید ترین مطالب', 'key' => 'blog-mostviewed-slider', 'theme' => $theme, 'ordering' => 2, 'page' => 'posts'],
            'options' => [
                ['key' => 'title', 'value' => 'پربازدید ترین مطالب'],
                ['key' => 'sort_type', 'value' => 'view'],
                ['key' => 'number', 'value' => '10'],
                ['key' => 'link', 'value' => '/blog/articles?sort=most_viewed'],
                ['key' => 'link_title', 'value' => 'مشاهده همه'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'آخرین ویدیوهای', 'key' => 'blog-videos', 'theme' => $theme, 'ordering' => 3, 'page' => 'posts'],
            'options' => [
                ['key' => 'title', 'value' => 'آخرین ویدیوهای'],
                ['key' => 'grid_number', 'value' => '6'],
                ['key' => 'sidebar_number', 'value' => '7'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'fallback_to_latest', 'value' => 'yes'],
                ['key' => 'link_title', 'value' => 'مشاهده همه'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'آخرین مطالب', 'key' => 'blog-latest-grid', 'theme' => $theme, 'ordering' => 4, 'page' => 'posts'],
            'options' => [
                ['key' => 'title', 'value' => 'آخرین مطالب'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'number', 'value' => '8'],
                ['key' => 'link', 'value' => '/blog/articles'],
                ['key' => 'link_title', 'value' => 'مشاهده همه'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'دسته بندی ها', 'key' => 'post-categories', 'theme' => $theme, 'ordering' => 5, 'page' => 'posts'],
            'options' => [
                ['key' => 'post_categories', 'value' => 'on', 'type' => 'post_categories', 'categories' => Category::where(['show_in_index' => 1, 'type' => 'postcat'])->pluck('id')]
            ]
        ],
        [
            'widget' => ['title' => 'برگزیده ها', 'key' => 'posts-three-box-block', 'theme' => $theme, 'ordering' => 6, 'page' => 'posts'],
            'options' => [['key' => 'title', 'value' => 'برگزیده ها'], ['key' => 'sort_type', 'value' => 'latest'], ['key' => 'sub_category_post', 'value' => 'yes']]
        ],
        [
            'widget' => ['title' => 'مقالات تصادفی', 'key' => 'posts-big-box-block', 'theme' => $theme, 'ordering' => 7, 'page' => 'posts'],
            'options' => [['key' => 'title', 'value' => 'مقالات تصادفی'], ['key' => 'sort_type', 'value' => 'random'], ['key' => 'sub_category_post', 'value' => 'yes']]
        ],
        [
            'widget' => ['title' => 'مقالات', 'key' => 'posts-default-block', 'theme' => $theme, 'ordering' => 8, 'page' => 'posts'],
            'options' => [
                ['key' => 'title', 'value' => 'پربازدید ترین ها'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'link_title', 'value' => 'بیشتر'],
                ['key' => 'number', 'value' => '10'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'بنر چهارتایی', 'key' => 'middle-banners-4', 'theme' => $theme, 'ordering' => 9, 'page' => 'posts'],
            'options' => [['key' => 'place', 'value' => 'index_banners_place1'], ['key' => 'number', 'value' => '4']]
        ],
        [
            'widget' => ['title' => 'هشتگ های داغ', 'key' => 'posts-tags', 'theme' => $theme, 'ordering' => 10, 'page' => 'posts'],
            'options' => [['key' => 'title', 'value' => 'هشتگ های داغ'], ['key' => 'sort_type', 'value' => 'most_used'], ['key' => 'ordering', 'value' => 'asc']]
        ],
    ];

    // ایجاد ویجت‌ها
    createWidgets($homeWidgets);
    createWidgets($postWidgets);
}
}

// گزینه‌های پایه محصولات
if (!function_exists('baseProductOptions')) {
function baseProductOptions($orderByStock = 'yes')
{
    return [
        ['key' => 'inventory_status', 'value' => 'all'],
        ['key' => 'sort_type', 'value' => 'latest'],
        ['key' => 'order_by_stock', 'value' => $orderByStock],
        ['key' => 'link', 'value' => '/product/specials'],
        ['key' => 'link_title', 'value' => 'مشاهده همه'],
        ['key' => 'image', 'value' => theme_asset("images/amazing/amazing.png")],
        ['key' => 'sub_category_products', 'value' => 'yes'],
        ['key' => 'number', 'value' => '10'],
    ];
}
}

// ایجاد ویجت‌ها و آپشن‌ها
if (!function_exists('createWidgets')) {
function createWidgets($widgets)
{
    foreach ($widgets as $data) {
        $widget = Widget::create($data['widget']);

        foreach ($data['options'] as $option) {
            if (isset($option['type']) && in_array($option['type'], ['product_categories', 'post_categories'])) {
                $opt = $widget->options()->create(['key' => $option['key'], 'value' => $option['value']]);
                if (!empty($option['categories'])) {
                    $opt->categories()->sync($option['categories']);
                }
            } else {
                $widget->options()->create($option);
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
if (!function_exists('saniar_variants_payload')) {
function saniar_variants_payload($product): array
{
    try {
        $priceRows = \Illuminate\Support\Facades\DB::table('prices')
            ->where('product_id', $product->id)
            ->whereNull('deleted_at')
            ->get(['id', 'price', 'discount_price', 'discount', 'discount_expire_at', 'stock']);

        if ($priceRows->isEmpty()) {
            return [];
        }

        $attributeRows = \Illuminate\Support\Facades\DB::table('attribute_price')
            ->join('attributes', 'attributes.id', '=', 'attribute_price.attribute_id')
            ->whereIn('attribute_price.price_id', $priceRows->pluck('id'))
            ->get(['attribute_price.price_id', 'attributes.id', 'attributes.name']);

        $attributesByPrice = $attributeRows->groupBy('price_id');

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

        foreach ($priceRows as $row) {
            /* خطای یک ردیف، کل جزیره را خالی نکند */
            try {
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

                $payload[] = [
                    'id'         => (int) $row->id,
                    'attrs'      => $attrs->pluck('id')->map(fn ($v) => (int) $v)->values()->all(),
                    'attr_names' => $attrs->pluck('name')->map(fn ($n) => trim((string) $n))->filter()->values()->all(),
                    'price'      => number_format($regular),
                    'sale'       => number_format($sale),
                    'discount'   => $hasDiscount ? (int) $row->discount : 0,
                    'stock'      => (int) $row->stock,
                ];
            } catch (\Throwable $variant_row_exception) {
                continue;
            }
        }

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
            return Cache::remember('saniar_mdi_codepoints_v2', now()->addHours(24), function () {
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
 * فاز ۲۴۷ — صفحه‌ساز ابزارک‌ها: رندر ابزارک‌های «صفحهٔ فعال»
 * ------------------------------------------------------------
 * پنل مدیریت حالا چند «صفحهٔ ابزارک» (چیدمان) برای صفحهٔ اصلی و
 * مقالات دارد و فقط یک صفحه فعال است؛ فرانت ابزارک‌های همان صفحه
 * را رندر می‌کند (WidgetPage::activeIdFor سمت هسته).
 *
 * پارامتر wp= در حالت پیش‌نمایش ویجت‌ساز (?ap-preview=1) ابزارک‌های
 * همان صفحهٔ در حال ویرایش را نشان می‌دهد — فقط برای ادمین دارای
 * مجوز themes.widgets و بدون هیچ تاثیری در بازدید عادی.
 *
 * سازگاری کامل با هستهٔ قدیمی: اگر مدل WidgetPage یا ستون
 * widget_page_id وجود نداشت، رفتار قدیمی (همهٔ ویجت‌های theme/page)
 * حفظ می‌شود — بدون کرش.
 * ============================================================ */
/**
 * فاز ۲۵۵ — اعمال «صفحه‌های هدف صفحه‌ساز» روی کوئری اسلایدر/بنر.
 * هر ابزارکِ صفحه‌ساز با widget_page_id خودش فیلتر می‌شود: اسلایدر/بنری که
 * «همهٔ صفحه‌ها» (خالی) یا همین صفحه را هدف گرفته نمایش داده می‌شود.
 * گارد method_exists = سازگاری با هسته‌های قدیمی‌تر که اسکوپ را ندارند.
 */
if (!function_exists('saniar_widget_page_filter')) {
function saniar_widget_page_filter($query, $widget)
{
    $wpId = is_object($widget) ? ($widget->widget_page_id ?? null) : null;

    if (! $wpId || ! method_exists($query->getModel(), 'scopeForWidgetPage')) {
        return $query;
    }

    return $query->forWidgetPage($wpId);
}
}

if (!function_exists('saniar_page_widgets')) {
function saniar_page_widgets(string $page): \Illuminate\Support\Collection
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

/* =====================================================================
 |  فاز ۱۵ — گروه‌های لینک فوترِ اختصاصی قالب SaniarTheme.
 |  ---------------------------------------------------------------------
 |  داده از پنل «امکانات قالب ← لینک‌های فوتر» (ThemeFooterLinks اپ) می‌آید:
 |  option با کلید theme_footer_links_{قالب} شامل
 |    ['groups' => [['title','enabled','pages'=>[شناسهٔ صفحهٔ ابزارک],'links'=>[['title','url','enabled','new_tab']]]]]
 |
 |  فیلتر فرانت:
 |    • گروه/لینک غیرفعال حذف می‌شود؛ لینک بی‌عنوان/بی‌آدرس حذف می‌شود
 |    • pages خالی = همهٔ صفحه‌ها؛ در غیر این صورت فقط وقتی زمینهٔ «صفحهٔ فعال»
 |      (front_widget_page_context — home/posts) در همان صفحات باشد نمایش داده می‌شود
 |  کش ۵ دقیقه‌ای با کلید تم‌محور «footer.theme.links.{اسلاگ‌قالب}» (هم‌قرارداد
 |  ThemeFooterLinks::cacheKey() و همهٔ تم‌های دیگر — پنل بعد از ذخیره می‌شکند).
 |  ===================================================================== */
if (!function_exists('saniar_footer_link_groups')) {
    function saniar_footer_link_groups(): array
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
