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
use App\Services\WidgetRegistry;
use App\Models\Tag;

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
 * فاز ۲۵۵ — اعمال «صفحه‌های هدف صفحه‌ساز» روی کوئری اسلایدر/بنر.
 * هر ابزارکِ صفحه‌ساز با widget_page_id خودش فیلتر می‌شود: اسلایدر/بنری که
 * «همهٔ صفحه‌ها» (خالی) یا همین صفحه را هدف گرفته نمایش داده می‌شود.
 * گارد method_exists = سازگاری با هسته‌های قدیمی‌تر که اسکوپ را ندارند.
 */
if (!function_exists('weblak_widget_page_filter')) {
function weblak_widget_page_filter($query, $widget)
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
 * همین صفحه را از تنظیمات قالب بخواند (تنظیمات بر اساس صفحه‌ها).
 */
if (!function_exists('weblak_page_widgets')) {
function weblak_page_widgets(string $page): \Illuminate\Support\Collection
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

if (!function_exists('get_widget')) {
function get_widget($widget)
{
    if (WidgetRegistry::has($widget->key)) {
        return WidgetRegistry::handle($widget->key, $widget);
    }

    // FIX کارایی مقیاس: خروجی ویجت‌های صفحه اصلی تا ۵ دقیقه کش می‌شود.
    // کلید شامل updated_at ویجت است تا ویرایش ویجت در پنل، بلافاصله کش را باطل کند.
    $cacheKey = 'front.widget.' . $widget->id . '.' . ($widget->updated_at ? $widget->updated_at->timestamp : 0);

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
            $variables['fullscreen_slider'] = weblak_widget_page_filter(Slider::detectLang(), $widget)
                ->whereJsonContains('groups', 'fullscreen_slider')
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            $variables['mobile_sliders'] = weblak_widget_page_filter(Slider::detectLang(), $widget)
                ->whereJsonContains('groups', 'mobile_sliders')
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            break;
        }

        case 'main-slider': {
            $variables['main_sliders'] = weblak_widget_page_filter(Slider::whereJsonContains('groups', 'main_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            $variables['mobile_sliders'] = weblak_widget_page_filter(Slider::whereJsonContains('groups', 'mobile_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take($widget->option('number', 5))
                ->get();

            $variables['index_slider_banners'] = weblak_widget_page_filter(Banner::whereJsonContains('groups', 'index_slider_banners'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->take(2)
                ->get();

            break;
        }

        case 'middle-banners': {
            $variables['index_middle_banners'] = weblak_widget_page_filter(Banner::whereJsonContains('groups', 'index_middle_banners'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->get();

            break;
        }

        case 'middle-banners-2': {
            $variables['index_middle_2_banners'] = weblak_widget_page_filter(Banner::whereJsonContains('groups', 'index_middle_2_banners'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->get();

            break;
        }

        case 'middle-banners-4': {
            $variables['index_middle_4_banners'] = weblak_widget_page_filter(Banner::whereJsonContains('groups', 'index_middle_4_banners'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering', $widget->option('ordering', 'asc'))
                ->get();

            break;
        }

        case 'coworker-sliders': {
            $variables['coworker_sliders'] = weblak_widget_page_filter(Slider::whereJsonContains('groups', 'coworker_sliders'), $widget)
                ->whereJsonContains('pages', $widget->page)
                ->where('published', true)
                ->orderBy('ordering')
                ->take($widget->option('number', 2))
                ->get();

            break;
        }

        case 'sevices-sliders': {
            $variables['sevices_sliders'] = weblak_widget_page_filter(Slider::whereJsonContains('groups', 'sevices_sliders'), $widget)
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

            $variables['categories'] = Category::published()
                ->orderBy('ordering')
                ->whereIn('id', $ids)
                ->get();

            break;
        }

        case 'post-categories': {
            $ids             = [];
            $category_filter = $widget->options->where('key', 'post_categories')->first();

            if ($category_filter && $category_filter->hasCategory()) {
                $ids = $category_filter->categories()->pluck('categories.id');
            }
            $variables['categories'] = Category::published()
                ->orderBy('ordering')
                ->whereIn('id', $ids)
                ->get();

            break;
        }

        case 'posts': {
            $posts = Post::query();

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

            $posts->published()->take(3);

            $variables['posts'] = $posts->get();

            break;
        }

        case 'posts-big-box-block': {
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
    // فقط روی MySQL/MariaDB مسیر FULLTEXT باز است؛ سایر درایورها (مثل sqlite در
    // نصب محلی) کوئری information_schema ندارند و مستقیم به فالبک LIKE می‌روند.
    $useFulltext = ! app()->environment('testing')
        && in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true);

    if ($useFulltext) {
        static $fulltextAvailable = null;

        if ($fulltextAvailable === null) {
            $fulltextAvailable = DB::table('information_schema.statistics')
                ->where('table_schema', DB::raw('DATABASE()'))
                ->where('table_name', 'products')
                ->where('index_type', 'FULLTEXT')
                ->count() > 0;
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
            'options' => [['key' => 'number', 'value' => '1'], ['key' => 'place', 'value' => 'index_banners_place1']]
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
            'options' => [['key' => 'place', 'value' => 'index_banners_place1'], ['key' => 'number', 'value' => '4']]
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
            'options' => [['key' => 'place', 'value' => 'index_banners_place2'], ['key' => 'number', 'value' => '4']]
        ],
        [
            'widget' => ['title' => 'جدید ترین محصولات', 'key' => 'products-default-block', 'theme' => $theme, 'ordering' => 11],
            'options' => array_merge([['key' => 'title', 'value' => 'جدید ترین محصولات']], baseProductOptions('no'))
        ],
        [
            'widget' => ['title' => 'بنر دوتایی', 'key' => 'middle-banners-2', 'theme' => $theme, 'ordering' => 12],
            'options' => [['key' => 'place', 'value' => 'index_banners_place1'], ['key' => 'number', 'value' => '2']]
        ],
        [
            'widget' => ['title' => 'اسلایدر لوگو همکاران', 'key' => 'coworker-sliders', 'theme' => $theme, 'ordering' => 13],
            'options' => [['key' => 'number', 'value' => '10']]
        ],
        [
            'widget' => ['title' => 'بنر تکی', 'key' => 'middle-banners', 'theme' => $theme, 'ordering' => 14],
            'options' => [['key' => 'place', 'value' => 'index_banners_place2'], ['key' => 'number', 'value' => '10']]
        ],
    ];

    // ویجت‌های صفحه مقالات
    $postWidgets = [
        [
            'widget' => ['title' => 'دسته بندی ها', 'key' => 'post-categories', 'theme' => $theme, 'ordering' => 1, 'page' => 'posts'],
            'options' => [
                ['key' => 'post_categories', 'value' => 'on', 'type' => 'post_categories', 'categories' => Category::where(['show_in_index' => 1, 'type' => 'postcat'])->pluck('id')]
            ]
        ],
        [
            'widget' => ['title' => 'برگزیده ها', 'key' => 'posts-three-box-block', 'theme' => $theme, 'ordering' => 2, 'page' => 'posts'],
            'options' => [['key' => 'title', 'value' => 'برگزیده ها'], ['key' => 'sort_type', 'value' => 'latest'], ['key' => 'sub_category_post', 'value' => 'yes']]
        ],
        [
            'widget' => ['title' => 'مقالات تصادفی', 'key' => 'posts-big-box-block', 'theme' => $theme, 'ordering' => 3, 'page' => 'posts'],
            'options' => [['key' => 'title', 'value' => 'مقالات تصادفی'], ['key' => 'sort_type', 'value' => 'random'], ['key' => 'sub_category_post', 'value' => 'yes']]
        ],
        [
            'widget' => ['title' => 'مقالات', 'key' => 'posts-default-block', 'theme' => $theme, 'ordering' => 4, 'page' => 'posts'],
            'options' => [
                ['key' => 'title', 'value' => 'پربازدید ترین ها'],
                ['key' => 'sort_type', 'value' => 'latest'],
                ['key' => 'link_title', 'value' => 'بیشتر'],
                ['key' => 'number', 'value' => '10'],
                ['key' => 'sub_category_post', 'value' => 'yes'],
            ]
        ],
        [
            'widget' => ['title' => 'بنر چهارتایی', 'key' => 'middle-banners-4', 'theme' => $theme, 'ordering' => 5, 'page' => 'posts'],
            'options' => [['key' => 'place', 'value' => 'index_banners_place1'], ['key' => 'number', 'value' => '4']]
        ],
        [
            'widget' => ['title' => 'هشتگ های داغ', 'key' => 'posts-tags', 'theme' => $theme, 'ordering' => 6, 'page' => 'posts'],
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

/* =====================================================================
 |  فاز ۱۵ — گروه‌های لینک فوترِ اختصاصی قالب WeblakShop.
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
if (!function_exists('weblak_footer_link_groups')) {
    function weblak_footer_link_groups(): array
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
