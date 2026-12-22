<?php

namespace Themes\NexusTheme\src\Controllers;

use App\Models\Admin;
use App\Models\Attribute;
use App\Models\AttributeGroup;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Comment;
use App\Models\Favorite;
use App\Models\Post;
use App\Models\Product;
use App\Models\Category;
use App\Models\Price;
use App\Models\ProductAbilityScore;
use App\Models\Seller;
use App\Models\SellerInfo;
use App\Models\SellerVariant;
use App\Models\SpecificationGroup;
use App\Notifications\Product\QuestionProductCreated;
use App\Traits\LogsSearch;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Morilog\Jalali\Jalalian;

class ProductController extends Controller
{
    use LogsSearch;

    public function index(Request $request)
    {

        if ($request->q) {
            return $this->search($request);
        }
        $categories = Category::published()
            ->whereNull('Category_id')
            ->where('type', 'productcat')
            ->orderBy('ordering')
            ->get();


        return view('front::products.index', compact('categories'));
    }

    public function category(Request $request, Category $category)
    {
        $this->isShowable($category);

        /* برگِ بدون فرزند: مثل قبل به صفحهٔ محصولات می‌رود */
        if (! $category->childrenCategories()->published()->count()) {
            return redirect()->route('front.products.category-products', ['category' => $category]);
        }

        /* فاز ۲۲۳ — صفحهٔ دستهٔ والد (/search/category/…) هم با همان ظاهر مدرن
           صفحهٔ دسته‌بندی (category-products) رندر می‌شود: نوار مرتب‌سازی +
           سایدبار فیلتر + شبکهٔ محصولاتِ کل زیردرخت؛ فقط نوار کاشیِ زیردسته‌ها
           (تا کاربر بتواند بین زیرشاخه‌ها حرکت کند) بالای شبکه اضافه می‌شود و
           canonical روی خودِ دسته می‌ماند. ویو قدیمی products.category دیگر
           استفاده نمی‌شود (برای رول‌بک نگه داشته شده است). */
        $data = $this->buildCategoryPageData($request, $category, false);

        return view('front::products.category-products', $data + [
            'taxonomy'      => true,
            'subcategories' => front_category_children($category),
        ]);
    }

    public function categoryProducts(Request $request, Category $category)
    {
        $this->isShowable($category);

        return view('front::products.category-products', $this->buildCategoryPageData($request, $category));
    }

    /* فاز ۲۲۳ — داده‌های مشترک صفحهٔ دسته‌بندی (برگ + والد) یک‌جا ساخته می‌شود؛
       همان کوئری بهینه‌شدهٔ مقیاس (زیردرخت دسته‌ها + whereHas ایندکس‌خور) */
    private function buildCategoryPageData(Request $request, Category $category, bool $logSearch = true): array
    {
        $treeIds = front_category_subtree_ids($category);

        /* فاز ۱۳ — ریشهٔ «صفحهٔ فروشگاه/دسته خالی است»:
           برخی کالاها فقط ستون مستقیم category_id دارند و ردیفی در
           pivot دسته‌ها (category_product) برایشان ثبت نشده — کوئری قبلی
           فقط pivot را می‌دید و صفحهٔ دسته کاملاً خالی می‌شد. اکنون کالا با
           «pivot منتشرشده» یا «category_id مستقیم داخل زیردرخت» هر دو وارد
           صفحهٔ دسته می‌شوند. */
        $products = Product::orderByStock()
            ->frontFilter($category)
            ->published()
            ->where(function ($query) use ($treeIds) {
                $query->whereHas('categories', function ($q) use ($treeIds) {
                        $q->whereIn('categories.id', $treeIds)->published();
                    })
                    ->orWhere(function ($q) use ($treeIds) {
                        $q->whereIn('category_id', $treeIds);
                    });
            })
            ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
            ->latest()
            /* فاز ۲۵ — تعداد نمایش هر صفحهٔ فروشگاه: ۲۰ ← ۴۰ */
            ->paginate(40);

        /* همان گسترش برای بازهٔ قیمت فیلتر — pivot یا category_id مستقیم */
        $priceScope = function ($query) use ($treeIds) {
            $query->select('id')
                ->from('products')
                ->where(function ($q) use ($treeIds) {
                    $q->whereIn('category_id', $treeIds)
                        ->orWhereIn('id', function ($sub) use ($treeIds) {
                            $sub->select('category_product.product_id')
                                ->from('category_product')
                                ->whereIn('category_product.category_id', $treeIds);
                        });
                });
        };

        $min_price = Price::where('stock', '>', 0)->whereIn('product_id', $priceScope)->min('price');
        $max_price = Price::where('stock', '>', 0)->whereIn('product_id', $priceScope)->max('price');

        // ثبت جستجو در دیتابیس
        if ($logSearch) {
            $this->logProductSearch($request, $products, collect([$category]), '', '');
        }

        return compact('products', 'category', 'min_price', 'max_price');
    }

    public function categorySpecials(Category $category)
    {
        $this->isShowable($category);

        $products = Product::detectLang()
            ->published()
            ->special()
            ->whereIn('category_id', $category->allChildCategories())
            ->latest()
            /* فاز ۲۵ — تعداد نمایش هر صفحه: ۲۰ ← ۴۰ */
            ->paginate(40);

        return view('front::products.category-products', compact(
            'products',
            'category'
        ));
    }

    public function search(Request $request)
    {
        $q = trim($request->q);

        if (strlen($q) < 2) {
            return redirect()->back()->with('error', 'حداقل 2 کاراکتر وارد کنید');
        }

        // ========== محصولات ==========
        // FIX مقیاس: جستجو با ایندکس FULLTEXT (به‌جای LIKE ٪…٪ روی description که full-scan است)
        // FIX: select های قبلی ستون‌های price/discount را می‌خواند که سال‌هاست حذف شده‌اند
        // (قبلاً اتفاقی کار می‌کرد چون orderByStock قدیمی با select('*') لیست را بازنویسی می‌کرد)
        $products = Product::published()
            ->select('id', 'title', 'title_en', 'slug', 'image', 'type', 'sell', 'view', 'special', 'special_end_date', 'published', 'created_at')
            ->where(function ($query) use ($q) {
                front_search_match($query, $q);
            })
            ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
            ->orderByStock()
            ->latest()
            /* فاز ۲۵ — تعداد نمایش هر صفحهٔ جستجو: ۲۰ ← ۴۰ */
            ->paginate(40);

        // ========== دسته‌بندی‌ها ==========
        $categories = Category::published()
            ->select('id', 'title', 'slug', 'image')
            ->where('title', 'like', '%' . $q . '%')
            ->limit(10)
            ->get();

        // ========== برندها ==========
        $brands = Brand::select('id', 'name', 'slug', 'image')
            ->where('name', 'like', '%' . $q . '%')
            ->orWhere('name_en', 'like', '%' . $q . '%')
            ->limit(10)
            ->get();

        // ========== مقالات ==========
        $posts = Post::published()
            ->select('id', 'title', 'slug', 'image', 'view', 'publish_date', 'admin_id')
            ->where('title', 'like', '%' . $q . '%')
            ->orWhere('summary', 'like', '%' . $q . '%')
            ->limit(10)
            ->get();

        // جمع‌آوری آمار
        $stats = [
            'products_count' => $products->total(),
            'categories_count' => $categories->count(),
            'brands_count' => $brands->count(),
            'posts_count' => $posts->count(),
        ];

        return view('front::products.search', compact('q', 'products', 'categories', 'brands', 'posts', 'stats'));
    }

    public function specials()
    {
        $products = Product::detectLang()
            ->published()
            ->special()
            ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
            ->latest()
            /* فاز ۲۵ — تعداد نمایش هر صفحهٔ شگفت‌انگیزها: ۲۰ ← ۴۰ */
            ->paginate(40);

        return view('front::products.specials', compact('products'));
    }

    public function moment()
    {
        $products = Product::published()
            ->where('moment', true)
            ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
            ->latest()
            ->paginate(40);
        return view('front::products.specials', compact('products'));
    }

    public function discount()
    {
        $products = Product::published()
            ->available()
            ->discount()
            ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
            ->latest()
            /* فاز ۲۵ — تعداد نمایش هر صفحهٔ تخفیف‌ها: ۲۰ ← ۴۰ */
            ->paginate(40);

        return view('front::products.discounts', compact('products'));
    }

    public function ajax_search(Request $request)
    {
        $searchTerm = trim($request->q);

        if (strlen($searchTerm) < 2) {
            return response()->json(['html' => '']);
        }

        // جستجوی محصولات با اولویت
        // FIX مقیاس: WHERE با ایندکس FULLTEXT — فقط ردیف‌های منطبق CASE و مرتب‌سازی می‌شوند
        $products = DB::table('products')
            ->select('id', 'title', 'slug', 'image', 'sell')
            ->where('published', 1)
            ->where(function ($q) use ($searchTerm) {
                front_search_match($q, $searchTerm);
            })
            ->orderByRaw("CASE
            WHEN title LIKE ? THEN 1
            WHEN title LIKE ? THEN 2
            ELSE 3
        END", [$searchTerm . '%', '%' . $searchTerm . '%'])
            ->orderBy('sell', 'desc')
            ->limit(12)
            ->get();

        // دسته‌بندی‌ها
        $categories = DB::table('categories')
            ->select('id', 'title', 'slug')
            ->where('published', 1)
            ->where('title', 'like', '%' . $searchTerm . '%')
            ->limit(7)
            ->get();

        // برندها
        $brand = DB::table('brands')
            ->select('id', 'name', 'slug', 'image')
            ->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                    ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
            })
            ->first();

        // دسته‌بندی‌های برند
        $brand_categories = [];
        if ($brand) {
            $brand_categories = DB::table('categories')
                ->select('categories.id', 'categories.title', 'categories.slug')
                ->join('category_product', 'categories.id', '=', 'category_product.category_id')
                ->join('products', 'category_product.product_id', '=', 'products.id')
                ->where('products.brand_id', $brand->id)
                ->distinct()
                ->limit(7)
                ->get();
        }
        // ثبت جستجو در دیتابیس
        $this->logProductSearch($request, $products, $categories, $brand, $brand_categories);

        return response()->json([
            'html' => view('front::partials.search-result', compact('searchTerm', 'products', 'categories', 'brand', 'brand_categories', 'searchTerm'))->render()
        ]);
    }

    /**
     * جستجوی لحظه‌ای پیشرفتهٔ هدر (Instant Search)
     *
     * GET /search/suggest?q=...   → محصولات + دسته‌بندی‌ها + برندها (JSON)
     * GET /search/suggest         → جستجوهای پرطرفدار (برای پنل بازِ خالی)
     *
     * سرعت:
     *  - کل پاسخ هر عبارت تا ۱۰ دقیقه در کش (خنثی‌سازی با تغییر ترم)
     *  - محصولات با front_search_match (FULLTEXT روی MySQL / LIKE روی بقیه)
     *  - دسته/برند با LIKE روی جدول‌های کوچک + کش
     *  - ایندکس‌های کمکی یک‌بار در اولین فراخوانی ساخته می‌شوند (گارد کامل)
     */
    public function suggest(Request $request)
    {
        $searchTerm = trim((string) $request->query('q', ''));

        /* ---------- پنل خالی: جستجوهای پرطرفدار ---------- */
        if (mb_strlen($searchTerm) < 2) {
            /* فاز ۲۰۳ — حداکثر ۵ مورد (کلید کش هم نسخه‌گذاری شد تا
               تغییر محدودیت بدون انتظار برای انقضای کش ۳۰ دقیقه‌ای اعمال شود) */
            $popular = Cache::remember('front.search.popular.v5', 1800, function () {
                try {
                    return DB::table('searches')
                        ->select('keyword', DB::raw('COUNT(*) AS total'))
                        ->whereNotNull('keyword')
                        ->where('keyword', '!=', '')
                        ->groupBy('keyword')
                        ->orderByDesc('total')
                        ->limit(5)
                        ->get()
                        ->pluck('keyword')
                        ->values();
                } catch (\Throwable $e) {
                    return collect();
                }
            });

            /* فاز ۱۷۷ — بنر فقط وقتی نمایش داده می‌شود که مدیر از تنظیمات پنل
               (تنظیمات دیگر → بنر جستجوی هدر) فعالش کرده باشد؛ بدون مقدار،
               هیچ بنری رندر نمی‌شود (قبلاً متن نمایشیِ پیش‌فرض همیشه می‌آمد) */
            $banner = null;
            $bannerTitle = trim((string) option('dt_search_banner_title', ''));
            if ($bannerTitle !== '') {
                $banner = [
                    'title'    => $bannerTitle,
                    'subtitle' => trim((string) option('dt_search_banner_subtitle', '')),
                    'link'     => trim((string) option('dt_search_banner_link', '')) ?: route('front.products.discount'),
                    'image'    => trim((string) option('dt_search_banner_image', '')),
                ];
            }

            return response()->json([
                'popular' => $popular,
                'banner'  => $banner,
            ]);
        }

        /* ---------- جستجوی زنده: کش + ایندکس ---------- */
        $cacheKey = 'front.search.suggest.' . md5($searchTerm);

        $payload = Cache::remember($cacheKey, 600, function () use ($searchTerm) {
            $this->ensureSearchIndexes();

            /* محصولات — ستون‌های سبک + عنوان دسته برای «در فروشی …» */
            $products = DB::table('products')
                ->leftJoin('categories', 'categories.id', '=', 'products.category_id')
                ->select(
                    'products.id',
                    'products.title',
                    'products.slug',
                    'products.image',
                    'categories.title AS category_title'
                )
                ->where('products.published', 1)
                ->where(function ($q) use ($searchTerm) {
                    front_search_match($q, $searchTerm);
                })
                ->orderByRaw("CASE
                    WHEN products.title LIKE ? THEN 1
                    WHEN products.title LIKE ? THEN 2
                    ELSE 3
                END", [$searchTerm . '%', '%' . $searchTerm . '%'])
                ->orderByDesc('products.sell')
                ->limit(6)
                ->get();

            /* دسته‌بندی‌ها */
            $categories = DB::table('categories')
                ->select('id', 'title', 'slug', 'type')
                ->where('published', 1)
                ->where('type', 'productcat')
                ->where('title', 'like', '%' . $searchTerm . '%')
                ->limit(4)
                ->get();

            /* برندها */
            $brands = DB::table('brands')
                ->select('id', 'name', 'slug', 'image')
                ->where(function ($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('name_en', 'like', '%' . $searchTerm . '%');
                })
                ->limit(3)
                ->get();

            return [
                'products'   => $products->map(function ($item) {
                    return [
                        'title' => $item->title,
                        /* لینک با slug (کلید روتِ مدل‌ها slug است؛ id به 404 می‌رسد) */
                        'url'   => route('front.products.show', ['product' => $item->slug ?: $item->id]),
                        'image' => $item->image ? asset($item->image) : '',
                        'context' => $item->category_title ?: '',
                    ];
                }),
                'categories' => $categories->map(function ($item) {
                    return [
                        'title' => $item->title,
                        'url'   => route('front.products.category-products', ['category' => $item->slug ?: $item->id]),
                    ];
                }),
                'brands'     => $brands->map(function ($item) {
                    return [
                        'title' => $item->name,
                        'url'   => route('front.brands.show', ['brand' => $item->slug ?: $item->id]),
                        'image' => $item->image ? asset($item->image) : '',
                    ];
                }),
                'all'        => route('front.products.index', ['q' => $searchTerm]),
            ];
        });

        return response()->json($payload);
    }

    /**
     * ایندکس‌های کمکی جستجو (یک‌بار؛ با گارد try/catch و کش نتیجه).
     * روی MySQL ساخته می‌شوند؛ روی درایورهای دیگر (SQLite/…) بی‌اثر است.
     */
    private function ensureSearchIndexes(): void
    {
        if (Cache::get('front.search.indexes.ok')) {
            return;
        }

        try {
            if (DB::getDriverName() === 'mysql') {
                $indexes = [
                    'categories' => 'nexus_categories_title_index',
                    'brands'     => 'nexus_brands_name_index',
                    'searches'   => 'nexus_searches_keyword_index',
                ];

                foreach ($indexes as $table => $index) {
                    $exists = DB::table('information_schema.statistics')
                        ->where('table_schema', DB::raw('DATABASE()'))
                        ->where('table_name', $table)
                        ->where('index_name', $index)
                        ->count();

                    if (!$exists) {
                        $column = $table === 'categories' ? 'title(191)' : ($table === 'brands' ? 'name(191)' : 'keyword(191)');
                        DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$index}` ({$column})");
                    }
                }
            }

            Cache::put('front.search.indexes.ok', 1, now()->addDay());
        } catch (\Throwable $e) {
            /* ساخت ایندکس هرگز نباید جستجو را بشکند */
            Cache::put('front.search.indexes.ok', 1, now()->addHour());
        }
    }

    public function show(Product $product)
    {
        if (!$product->isShowable()) {
            abort(404);
        }
        if ($product->seller_id) {
            if (Seller::find($product->seller_id)->status_documents != "Accept") {
                abort(404);
            }
        }

        if ($product->category) {
            $related_products = Product::published()
                ->where('id', '!=', $product->id)
                ->where('category_id', $product->category->id)
                ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
                ->latest()
                ->take(6)
                ->get();
        } else {
            $related_products = Product::published()
                ->where('id', '!=', $product->id)
                ->whereNull('category_id')
                ->with(['lowestPrice', 'category:id,title,slug', 'labels'])
                ->latest()
                ->take(6)
                ->get();
        }

        $questions = Comment::whereNull('comment_id')->latest()->where(['status' => 'accepted', 'commentable_id' => $product->id, 'commentable_type' => 'App\Models\Product'])->paginate(20);

        // پیش‌فروش: اگر هیچ قیمت موجودی‌داری نیست، اولین قیمت منتشرشده (بدون فیلتر موجودی)
        $selected_price = $product->getPrices()->first()
            ?? ($product->isPreOrder() ? $product->saleablePrices(true)->first() : null);

        // FIX مقیاس: گروه‌های ویژگی تقریباً ثابت‌اند — ۱۰ دقیقه کش می‌شوند
        $attributeGroups = Cache::remember('front.attributeGroups', 600, function () {
            return AttributeGroup::orderBy('ordering')->get();
        });

        $similar_products_count = Product::whereNotIn('id', [$product->id])
            ->whereNotNull('spec_type_id')
            ->where('spec_type_id', $product->spec_type_id)
            ->published()
            ->count();

        $reviews = $product->reviews()->accepted()->with(['points', 'user', 'seller.seller_info'])->latest()->paginate(20);

        $show_prices_chart = option('dt_show_price_change_chart', 'yes') == 'yes';

        $product->increaseViewCount();
        $favorite = [];
        if (auth()->check()) {
            $favorite = Favorite::where('user_id', auth()->user()->id)->where('product_id', $product->id)->first();
        }
        $ProductAbilityScores = ProductAbilityScore::where('product_id', $product->id)->orderBy('ordering')->get();
        $Buyerscomments = "no";

        $seller_variants = SellerVariant::where('product_id', $product->id)->get();

        // محاسبه تعداد اولیه فروشندگان برای رنگ پیش‌فرض
        $initialCountStores = 0;
        $firstColorId = null;

        // پیدا کردن اولین رنگ انتخاب شده
        $firstCheckedColor = $selected_price?->get_attributes()->where('attribute_group_id', $attributeGroups->where('type', 'color')->first()?->id)->first();
        if ($firstCheckedColor) {
            $firstColorId = $firstCheckedColor->id;
            $priceIds = $product->prices()->pluck('id');
            $initialCountStores = DB::table('attribute_price')
                ->where('attribute_id', $firstColorId)
                ->whereIn('price_id', $priceIds)
                ->count();
        }

        $request = new Request();

        $get_stores=[];

        if ($selected_price){
            /* فاز ۲۵۹ — کل ترکیب تنوع انتخابی به هلپر داده می‌شود تا ردیف‌های
               «فروشندگان این کالا» دقیقاً همان تنوع را پوشش دهد و شمارش
               فروشندگان رقیب درست از آب دربیاید */
            $selectedAttributeIds = [];
            try {
                $selectedAttributeIds = $selected_price->attributes()->pluck('id')->map(fn ($v) => (int) $v)->all();
            } catch (\Throwable $selectedAttrsException) {
                $selectedAttributeIds = [];
            }

            /* فاز ۲۸۴ — color_id باید «رنگِ» تنوع باشد نه اولین ویژگی pivot؛
               اگر گارانتی/اندازه قبل از رنگ در pivot باشد، فیلتر فروشندگان
               به‌جای رنگ روی گارانتی می‌افتد و رقابت ۲+ فروشنده پیدا نمی‌شد */
            $vitrColorGroupId = $attributeGroups->where('type', 'color')->first()?->id;
            $vitrColorAttrId = null;
            try {
                $vitrColorAttrId = $selected_price->attributes()
                    ->where('attribute_group_id', $vitrColorGroupId)
                    ->first()?->id
                    ?? $selected_price->attributes()->first()->id
                    ?? null;
            } catch (\Throwable $vitrColorException) {
                $vitrColorAttrId = null;
            }

            $request->merge([
                'product_id' => $product->id,
                'color_id' => $vitrColorAttrId
            ]);
            if ($request->color_id){
                $get_stores=$this->get_stores_helper($request, $selectedAttributeIds);
            }


        }

        return view('front::products.show', compact(
            'product',
            'related_products',
            'attributeGroups',
            'similar_products_count',
            'selected_price',
            'show_prices_chart',
            'ProductAbilityScores',
            'reviews',
            'Buyerscomments',
            'questions',
            'favorite',
            'seller_variants',
            'initialCountStores',
            'firstColorId',
            'get_stores'
        ));
    }

    public function download(Price $price, Request $request)
    {
        if (!$price->product->isDownload()) {
            abort(404);
        }

        if (!$price->isDownloadable()) {
            abort(403);
        }

        $mac = $request->mac;
        $time = $request->time;
        $expired = Carbon::now()->addHours(5)->getTimestamp() < $time;
        $hash = config('app.key') . $time . $price->id;

        $check = Hash::check($hash, $mac);
        $file = $price->file;

        if (!$file || !Storage::disk($file->disk)->exists('product-files/' . $file->file)) {
            return view('front::errors.errors')->with('message', 'فایل یافت نشد');
        }

        if ($check && !$expired) {
            return Storage::disk($file->disk)->download('product-files/' . $file->file);
        }

        return view('front::errors.errors')->with('message', 'متاسفانه لینک دانلود شما از کار افتاده است');
    }

    public function comments(Product $product, Request $request)
    {
        // حفاظت ربات‌گیر/کپچا/قفل تلاش برای دیدگاه‌ها (قابل مدیریت از تنظیمات امنیتی)
        \App\Services\CommentProtection::validateSubmission($request, 'product:'.$product->id);

        $this->validate($request, [
            'body' => 'required|string|max:1000',
            'comment_id' => [
                'nullable',
                Rule::exists('comments', 'id')->where(function ($query) {
                    $query->where('comment_id', null);
                }),
            ],
        ]);

        $isReply = !is_null($request->comment_id);
        $parentComment = null;
        $parentCommentText = '';

        if ($isReply) {
            $parentComment = Comment::find($request->comment_id);
            $parentCommentText = mb_substr($parentComment->body ?? '', 0, 50);
        }

        $comment = $product->comments()->create([
            'body' => $request->body,
            'comment_id' => $request->comment_id,
            'user_id' => auth()->user()->id
        ]);

        $isAdmin = false;

        if (auth('adminPanel')->user()) {
            $comment->update([
                'status' => 'accepted'
            ]);
            $isAdmin = true;
        }

        $admins = Admin::all();
        Notification::send($admins, new QuestionProductCreated($comment));

        // ثبت لاگ
        $userName = auth()->user()->full_name ?? auth()->user()->name ?? 'کاربر';
        $productTitle = $product->title ?? "#{$product->id}";
        $commentExcerpt = mb_substr($comment->body, 0, 50);

        $action = $isReply ? 'reply_question' : 'ask_question';

        $properties = [
            'action' => $action,
            'product_title' => $productTitle,
            'product_id' => $product->id,
            'comment_id' => $comment->id,
            'comment_excerpt' => $commentExcerpt,
            'status' => $isAdmin ? 'accepted' : 'pending',
            'ip' => request()->ip()
        ];

        if ($isReply && $parentComment) {
            $properties['parent_comment_id'] = $parentComment->id;
            $properties['parent_comment_excerpt'] = $parentCommentText;
        }

        $logMessage = $isReply
            ? "{$userName} به سوال «{$parentCommentText}» برای محصول «{$productTitle}» پاسخ داد"
            : "{$userName} سوال جدیدی برای محصول «{$productTitle}» مطرح کرد";

        activity()
            ->performedOn($product)
            ->causedBy(auth()->user())
            ->event($isReply ? 'replied' : 'asked')
            ->withProperties($properties)
            ->log($logMessage);

        return response([
            'status' => 'success'
        ]);
    }

    public function like(Comment $comment)
    {
        $review = $comment;
        $review->likes()->updateOrCreate(
            [
                'user_id' => auth()->user()->id
            ],
            [
                'type' => 'like'
            ],
        );

        $review->refreshLikesCount();

        // ثبت لاگ لایک
        $userName = auth()->user()->full_name ?? auth()->user()->name ?? 'کاربر';
        $productTitle = $comment->commentable->title ?? "#{$comment->commentable_id}";
        $commentExcerpt = mb_substr($comment->body, 0, 50);
        $isReply = !is_null($comment->comment_id);

        $logMessage = $isReply
            ? "{$userName} به پاسخ «{$commentExcerpt}» برای محصول «{$productTitle}» لایک داد"
            : "{$userName} به سوال «{$commentExcerpt}» برای محصول «{$productTitle}» لایک داد";

        activity()
            ->performedOn($comment)
            ->causedBy(auth()->user())
            ->event('liked')
            ->withProperties([
                'action' => 'like_comment',
                'product_title' => $productTitle,
                'product_id' => $comment->commentable_id,
                'comment_id' => $comment->id,
                'comment_excerpt' => $commentExcerpt,
                'is_reply' => $isReply,
                'ip' => request()->ip()
            ])
            ->log($logMessage);

        return response()->json(['review' => $review]);
    }

    public function dislike(Comment $comment)
    {
        $review = $comment;
        $review->likes()->updateOrCreate(
            [
                'user_id' => auth()->user()->id
            ],
            [
                'type' => 'dislike'
            ],
        );

        $review->refreshLikesCount();

        // ثبت لاگ دیسلایک
        $userName = auth()->user()->full_name ?? auth()->user()->name ?? 'کاربر';
        $productTitle = $comment->commentable->title ?? "#{$comment->commentable_id}";
        $commentExcerpt = mb_substr($comment->body, 0, 50);
        $isReply = !is_null($comment->comment_id);

        $logMessage = $isReply
            ? "{$userName} به پاسخ «{$commentExcerpt}» برای محصول «{$productTitle}» دیسلایک داد"
            : "{$userName} به سوال «{$commentExcerpt}» برای محصول «{$productTitle}» دیسلایک داد";

        activity()
            ->performedOn($comment)
            ->causedBy(auth()->user())
            ->event('disliked')
            ->withProperties([
                'action' => 'dislike_comment',
                'product_title' => $productTitle,
                'product_id' => $comment->commentable_id,
                'comment_id' => $comment->id,
                'comment_excerpt' => $commentExcerpt,
                'is_reply' => $isReply,
                'ip' => request()->ip()
            ])
            ->log($logMessage);

        return response()->json(['review' => $review]);
    }


    public function prices(Product $product, Request $request)
    {
        $request->validate([
            'groups' => 'required|array',
            'groups.*' => 'required|exists:attributes,id'
        ]);

        // پیش‌فروش: انتخاب تنوع‌های ناموجود هم ممکن است
        $query = $product->saleablePrices($product->isPreOrder());
        $count = 0;
        $attributeGroups = AttributeGroup::orderBy('ordering')->get();

        do {
            $query = $query->whereHas('get_attributes', function ($q) use ($request, $count) {
                $q->where('attribute_id', $request->groups[$count]);
            });

            $query2 = clone $query;

            if (isset($request->groups[$count + 1])) {
                $query2 = $query2->whereHas('get_attributes', function ($q) use ($request, $count) {
                    $q->where('attribute_id', $request->groups[$count + 1]);
                })->first();
            }

            if (!$query2 || !isset($request->groups[$count + 1])) {
                break;
            }

            $count++;
        } while (true);

        /*
         * فاز ۲۸۵ — انتخاب «ارزان‌ترین ردیفِ حاوی ترکیب انتخابی» — هم‌قرارداد با
         * صفحهٔ بار اول (show() = getPrices()->first() با همان orderByRaw) و با
         * findRow فرانت (جزیرهٔ ارزان‌ترین‌اول). ریشهٔ ناهماهنگیِ گزارش کاربر:
         * «رفرش صفحه ارزان‌ترینِ سایت را نشان می‌داد ولی بعد از تعویض رنگ و
         * برگشت به همان رنگ، ردیف گران‌ترِ فروشنده». علت: فاز ۲۸۴ «تطبیق دقیق»
         * را بر اولویت گذاشته بود — برای [مشکی] ردیف فروشندهٔ [مشکی] (۴۶م)
         * انتخاب می‌شد در حالی که بار اول ردیف سایتِ [مشکی+گارانتی] (۴۴٫۷م)
         * نمایش داده می‌شد. حالا در همهٔ مسیرها معیار یک چیز است: ارزان‌ترین
         * ردیفِ فروش‌پذیری که همهٔ ویژگی‌های انتخاب‌شده را دارد (whereHas ها)
         * و orderByRaw همان ترتیب قیمت مؤثر است. هم‌زمان هویت فروشندهٔ همان
         * ردیف به فرانت می‌رود (جزیرهٔ ۲۸۴) ⇒ قیمت و نام همیشه از یک ردیف واحد.
         */
        $selected_price = $query->first();

        /* رفع خطای ۵۰۰ تعویض تنوع (مشکل گزارش‌شده):
           ۱) خطای اصلی: «include_quick_buy» را به compact اضافه کرد ولی
              متغیرش را تعریف نکرده بود → PHP 8 «compact(): Undefined variable»
              را ErrorException می‌کند → همهٔ درخواست‌های prices با ۵۰۰ می‌مردند.
           ۲) گارد null مثل show(): اگر ترکیب تنوع انتخابی هیچ قیمت فروش‌پذیری
              نداشت (مثلاً ویژگیِ فقط روی قیمت ناموجود)، $selected_price می‌شود
              null و «$selected_price->attributes()» فاج می‌داد — الگوی همان
              گارد show() با سایلنسر و شرطِ get_stores پیاده شد. */
        $include_quick_buy = true;

        $request = new Request();
        $get_stores = [];

        // دقیقاً الگوی show: کل بلوک فقط وقتی قیمت انتخابی وجود دارد
        if ($selected_price) {
            /* فاز ۲۵۹ — کل ترکیب تنوع برای فیلتر دقیق فروشندگان همان تنوع */
            $selectedAttributeIds = [];
            try {
                $selectedAttributeIds = $selected_price->attributes()->pluck('id')->map(fn ($v) => (int) $v)->all();
            } catch (\Throwable $selectedAttrsException) {
                $selectedAttributeIds = [];
            }

            /* فاز ۲۸۴ — color_id = ویژگیِ گروهِ رنگِ تنوع (نه اولین pivot) —
               هم‌قرارداد با show() */
            $vitrColorGroupId = $attributeGroups->where('type', 'color')->first()?->id;
            $vitrColorAttrId = null;
            try {
                $vitrColorAttrId = $selected_price->attributes()
                    ->where('attribute_group_id', $vitrColorGroupId)
                    ->first()?->id
                    ?? $selected_price->attributes()->first()->id
                    ?? null;
            } catch (\Throwable $vitrColorException) {
                $vitrColorAttrId = null;
            }

            $request->merge([
                'product_id' => $product->id,
                'color_id' => $vitrColorAttrId
            ]);

            if ($request->color_id) {
                $get_stores = $this->get_stores_helper($request, $selectedAttributeIds);
            }
        }

        return view('front::products.partials.product-info', compact(
            'product',
            'selected_price',
            'attributeGroups',
            'get_stores',
            /* رندر سرورِ کارت خرید سریع همراه پاسخ AJAX تعویض تنوع */
            'include_quick_buy',
        ));
    }

    public function compare($product1, $product2 = null, $product3 = null)
    {
        $product1 = Product::whereHas('specType')->findOrFail($product1);
        $products[] = $product1;
        $products_id[] = $product1->id;

        $groups_id = $product1->specificationGroups()->pluck('specification_groups.id')->unique()->toArray();

        if ($product2) {
            $product2 = Product::whereNotIn('id', $products_id)->where('spec_type_id', $product1->spec_type_id)->findOrFail($product2);
            $products[] = $product2;
            $products_id[] = $product2->id;

            $groups_id = array_merge($groups_id, $product2->specificationGroups()->pluck('specification_groups.id')->unique()->toArray());
        }

        if ($product3) {
            $product3 = Product::whereNotIn('id', $products_id)->where('spec_type_id', $product1->spec_type_id)->findOrFail($product3);
            $products[] = $product3;

            $groups_id = array_merge($groups_id, $product3->specificationGroups()->pluck('specification_groups.id')->unique()->toArray());
        }

        $groups_id = array_unique($groups_id);
        $products = collect($products);

        $groups = SpecificationGroup::whereIn('id', $groups_id)->orderByRaw('FIELD(id,' . implode(',', $groups_id) . ')')->get();

        return view('front::products.compare', compact('groups', 'products'));
    }

    public function similarCompare(Request $request)
    {
        $request->validate([
            'search' => 'required|string',
            'products' => 'required|array',
            'products.*' => 'required|exists:products,id',
            'current_url' => 'required|string',
        ]);

        $current_url = $request->current_url;
        $products_id = $request->products;
        $spec_type = Product::find(reset($products_id))->spec_type_id;

        $similar_products = Product::whereNotIn('id', $products_id)
            ->where(function ($query) use ($request) {
                $query->where('title', 'like', '%' . $request->search . '%')->orWhere('title', 'like', '%' . $request->search . '%');
            })
            ->where('spec_type_id', $spec_type)
            ->orderByStock()
            ->take(20)
            ->get();

        $products = Product::whereIn('id', $products_id)->get();

        return view('front::products.partials.compare-modal', compact('similar_products', 'products', 'current_url'));
    }

    public function priceChart(Price $price)
    {
        $data = $this->getPriceData($price);

        return response()->json(['data' => $data]);
    }

    private function getPriceData($price)
    {
        $data = [];

        for ($i = 1; $i <= 30; $i++) {
            $date = Jalalian::now()->subDays($i)->format('%d %B');
            $data[$i]['date'] = $date;

            $last_date = $price->changes()
                ->whereDate('price_changes.created_at', '<=', now()->subDays($i))
                ->latest('price_changes.created_at')
                ->first();

            if (!$last_date) {
                $data[$i]['price'] = null;
                $data[$i]['discount_price'] = null;
                $data[$i]['discount'] = null;

                continue;
            }

            $last_min_price = $price->changes()->whereDate('price_changes.created_at', $last_date->created_at)->orderBy(DB::raw("`price` - (`price` * `discount` / 100)"))->first();
            $data[$i]['price'] = $last_min_price->price;
            $data[$i]['discount_price'] = $last_min_price->price - ($last_min_price->price * $last_min_price->discount / 100);
            $data[$i]['discount'] = $last_min_price->discount;
        }

        return $data;
    }

    private function isShowable(Category $category)
    {
        if ($category->type != 'productcat' || !$category->isPublished()) {
            abort(404);
        }
    }

    public function shortLink($id)
    {
        $product = Product::findOrfail($id);

        return redirect()->route('front.products.show', ['product' => $product]);
    }

    public function getCommentsAjax(Request $request)
    {
        $product = Product::find($request->product_id);
        $Buyerscomments = 'no';
        if ($request->sortComment == "new") {
            $reviews = $product->reviews()->accepted()->with(['points', 'user', 'seller.seller_info'])->latest()->paginate(20);
        }
        if ($request->sortComment == "moreLike") {
            $reviews = $product->reviews()->accepted()->with(['points', 'user', 'seller.seller_info'])->orderby('likes_count', 'desc')->paginate(20);
        }
        if ($request->sortComment == "Buyerscomments") {
            $Buyerscomments = "yes";
            $reviews = $product->reviews()->accepted()->with(['points', 'user', 'seller.seller_info'])->latest()->paginate(20);
        }
        return view('front::products.partials.reviews-comments', ['reviews' => $reviews, 'Buyerscomments' => $Buyerscomments]);
    }

    public function getQuestionAjax(Request $request)
    {
        if ($request->sortComment == "new") {
            $questions = Comment::whereNull('comment_id')->latest()->where(['status' => 'accepted', 'commentable_id' => $request->product_id, 'commentable_type' => 'App\Models\Product'])->paginate(20);
        }
        if ($request->sortComment == "moreLike") {
            $questions = Comment::whereNull('comment_id')->orderby('likes_count', 'desc')->where(['status' => 'accepted', 'commentable_id' => $request->product_id, 'commentable_type' => 'App\Models\Product'])->paginate(20);

        }

        return view('front::components.question-answer-data', ['questions' => $questions]);
    }



    private function get_stores_helper(Request $request, array $selectedAttributeIds = [])
    {
        $request->validate([
            'product_id' => 'required|integer',
            'color_id' => 'required|integer'
        ]);

        $productId = (int) $request->product_id;
        $colorId = (int) $request->color_id;

        /* فاز ۲۵۹ — همهٔ ردیف‌های attribute_price محصول یک‌جا خوانده می‌شود؛
           هر ردیف = یک (قیمت × ویژگی) با seller_id خودش (null = خودِ سایت) */
        $pricesMap = Price::where('product_id', $productId)->get()->keyBy('id');

        /* فاز ۲۸۵ — ریشهٔ واقعیِ خالی‌بودن «فروشندگان این کالا»:
           ستون attribute_price.product_id «nullable» است و ردیف‌های قدیمی‌تر از
           این نسخهٔ کد آن را نمی‌نوشتند (فیلتر product_id آن‌ها را پیدا نمی‌کرد)؛
           در نتیجه تنوعِ فروشنده در helper غایب می‌شد و distinctSellers=1 ⇒
           has_stores=false ⇒ کل بخش مخفی. جزیرهٔ فرانت (nexus_variants_payload)
           همین ردیف‌ها را با whereIn(price_id) می‌بیند — برای همین قیمت و نام
           فروشنده درست بود ولی بخش فروشندگان خالی. پس معیارِ خواندن pivot،
           «مجموعهٔ price_id های واقعی محصول» است نه ستون product_id.
           + ترمیم دادهٔ خودترمیم‌شونده: ردیف‌های بدون product_id یک‌بار پر می‌شوند. */
        $productPriceIds = $pricesMap->keys()->map(fn ($v) => (int) $v)->all();
        $allRows = $productPriceIds
            ? DB::table('attribute_price')->whereIn('price_id', $productPriceIds)->get()
            : collect();

        /* فاز ۲۸۵ — ترمیم داده: ردیف‌های pivot که product_id شان خالی/غلط است
           (قدیمی‌تر از این نسخهٔ کد) یک‌بار بر اساس price_id صاحبِ واقعی‌شان
           پر می‌شوند؛ gate با exists() ⇒ طبیعتاً idempotent و بدون write تکراری.
           price_id همیشه به «یک» محصول تعلق دارد ⇒ امن است. */
        try {
            if ($productPriceIds && DB::table('attribute_price')
                ->whereIn('price_id', $productPriceIds)
                ->where(function ($q) use ($productId) {
                    $q->whereNull('product_id')->orWhere('product_id', '!=', $productId);
                })->exists()) {
                DB::table('attribute_price')
                    ->whereIn('price_id', $productPriceIds)
                    ->update(['product_id' => $productId, 'updated_at' => now()]);
            }
        } catch (\Throwable $pivotRepairException) {
            /* ترمیم داده هرگز رندر صفحه را نباید بشکند */
        }

        /* فاز ۲۸۴ — هویت فروشندهٔ هر ردیف با فالبک:
           منبع رسمی prices.seller_id است (فرم ادمین و پنل فروشنده هر دو آن را
           نگه می‌دارند)؛ اما ردیف‌های قدیمی ممکن است در attribute_price.seller_id
           خالی/کهنه باشند ⇒ «فروشندگان این کالا» با ۱ فروشنده می‌شمرد و کل
           بخش مخفی می‌شد (باگ گزارش‌شده: تنوع فروشنده ولی بخش فروشندگان خالی).
           seller مؤثر = pivot.seller_id ?: prices.seller_id */
        $effectiveSellerOfRow = function ($row) use ($pricesMap) {
            if (! empty($row->seller_id)) {
                return (string) $row->seller_id;
            }

            $price = $pricesMap->get($row->price_id);
            if ($price && filled($price->seller_id)) {
                return (string) $price->seller_id;
            }

            return 'site';
        };

        /* فقط ردیف‌هایی که قیمتِ موجودی‌دار دارند (فروشندهٔ ناموجود لیست نمی‌شود) */
        $stocked = function ($rows) use ($pricesMap) {
            return $rows->filter(function ($row) use ($pricesMap) {
                $price = $pricesMap->get($row->price_id);
                return $price && (int) $price->stock > 0;
            })->values();
        };

        /* تعداد فروشندگان متمایز (seller_id خالی = خودِ سایت = یک فروشنده) */
        $distinctSellers = function ($rows) use ($effectiveSellerOfRow) {
            return $rows->map(fn ($row) => $effectiveSellerOfRow($row))->unique()->count();
        };

        /* ۱) ردیف‌های هم‌گروه — قرارداد قدیمی: فیلتر بر اولین ویژگی انتخابی
              (معمولاً رنگ)؛ به‌ازای هر قیمت یک ردیف */
        $colorRows = $allRows->where('attribute_id', $colorId)->values();

        /* ۲) ردیف‌های «دقیقاً همان ترکیب انتخابی» (رنگ + گارانتی + …) —
              قیمت‌هایی که همهٔ ویژگی‌های انتخابی را با هم دارند */
        $selIds = array_values(array_unique(array_merge([$colorId], array_map('intval', $selectedAttributeIds))));
        $exactPriceIds = $productPriceIds
            ? DB::table('attribute_price')
                ->whereIn('price_id', $productPriceIds)
                ->whereIn('attribute_id', $selIds)
                ->groupBy('price_id')
                ->havingRaw('COUNT(DISTINCT attribute_id) = ' . count($selIds))
                ->pluck('price_id')
            : collect();
        /* به‌ازای هر قیمت فقط یک ردیف (اولویت با ردیفِ ویژگی اول/رنگ) — وگرنه
           هر تنوع به‌تعداد ویژگی‌هایش تکرار می‌شد */
        $exactRows = $allRows
            ->whereIn('price_id', $exactPriceIds)
            ->sortBy(function ($row) use ($colorId) {
                return (int) $row->attribute_id === $colorId ? 0 : 1;
            })
            ->unique('price_id')
            ->values();

        $exactStocked = $stocked($exactRows);
        $colorStocked = $stocked($colorRows);

        /* بخش «فروشندگان این کالا» فقط وقتی معنا دارد که برای تنوعِ انتخابی
           حداقل دو فروشنده (سایت یا فروشندهٔ خارجی) رقابت کنند؛ محصولِ
           تک‌فروشنده (فقط سایت یا فقط یک فروشنده) باید کل بخش را مخفی کند —
           قبلاً حتی با یک فروشنده هم رندر می‌شد. */
        if ($distinctSellers($exactStocked) >= 2) {
            $rows = $exactStocked;
            $hasStores = true;
        } elseif ($distinctSellers($colorStocked) >= 2) {
            /* فروشنده روی همین ویژگی اول هست ولی با گارانتی/ویژگیِ دیگرِ خودش؛
               همهٔ گزینه‌های همین گروه نمایش داده می‌شود (رفتار دیجی‌کالایی) */
            $rows = $colorStocked;
            $hasStores = true;
        } else {
            $rows = collect();
            $hasStores = false;
        }

        if (!$hasStores || $rows->isEmpty()) {
            // قرارداد این هلپر «آرایه» است (خروجی برای رندر سمت‌سرور صفحهٔ محصول، نه AJAX).
            // بازگرداندن JsonResponse در مسیر خالی (کپی‌شده از متد get_stores ای‌جکسی) باعث کرش
            // «Cannot use object of type Illuminate\Http\JsonResponse as array» در
            // product-info-sidebar.blade.php می‌شد؛ اکنون همیشه ساختار آرایه‌ای یکسان برمی‌گردد.
            return [
                'attribute_prices'      => collect(),
                'attribute_prices_site' => null,
                'products'              => collect(),
                'sellers'               => collect(),
                'prices'                => collect(),
                'attributes'            => collect(),
                'has_stores'            => false,
                'sellers_count'         => 0,
            ];
        }

        // Eager load all related data (فقط برای ردیف‌های نمایش)
        /* فاز ۲۸۵ — product_id ردیف‌های pivot می‌تواند خالی باشد؛ نقشهٔ محصول
           همیشه شامل «خودِ محصول» می‌شود تا فالبک bladeها (products[...] ?? product)
           و route سبد خرید هرگز null نگیرند */
        $productIds = $rows->pluck('product_id')->filter()->map(fn ($v) => (int) $v)
            ->push($productId)->unique()->values();
        /* فاز ۲۸۴ — نقشهٔ فروشنده‌ها با seller_id «مؤثر» (pivot ?: prices)
           تا ردیف‌های قدیمی با pivot خالی هم نام فروشندهٔ درست را بگیرند */
        $sellerIds = $rows->map(fn ($row) => $effectiveSellerOfRow($row))
            ->filter(fn ($v) => $v !== 'site' && filled($v))
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values();
        $priceIdsFromRows = $rows->pluck('price_id')->unique();

        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        $sellers = SellerInfo::whereIn('seller_id', $sellerIds)->get()->keyBy('seller_id');
        $prices = Price::whereIn('id', $priceIdsFromRows)->get()->keyBy('id');

        // Get all attributes at once — فاز ۲۸۵: فقط با price_id (نه product_idِ nullable)
        $allAttributeIds = DB::table('attribute_price')
            ->whereIn('price_id', $priceIdsFromRows)
            ->pluck('attribute_id')
            ->unique();

        $attributes = Attribute::whereIn('id', $allAttributeIds)
            ->where('attribute_group_id', 2)
            ->get()
            ->keyBy('id');

        return [
            'attribute_prices' => $rows,
            'attribute_prices_site' => null,
            'products' => $products,
            'sellers' => $sellers,
            'prices' => $prices,
            'attributes' => $attributes,
            'has_stores' => true,
            'sellers_count' => $distinctSellers($rows),

        ];
    }

    public function get_stores(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'color_id' => 'required|integer',
            /* فاز ۲۵۹ — کل ترکیب انتخابی (رنگ + گارانتی + …) از فرانت می‌آید تا
               فروشندگانِ «همان تنوع» فیلتر شود؛ color_id برای سازگاری با
               قرارداد قدیمی همچنان الزامی است */
            'groups' => 'nullable|array',
            'groups.*' => 'nullable|integer',
        ]);

        $selectedAttributeIds = array_map('intval', (array) $request->input('groups', []));

        $stores = $this->get_stores_helper($request, $selectedAttributeIds);

        if (empty($stores['has_stores']) || $stores['attribute_prices']->isEmpty()) {
            return response()->json([
                'html' => '',
                'has_stores' => false,
                'sellers_count' => 0,
            ]);
        }

        return response()->json([
            'html' => view('front::products.partials.stores-template', [
                'attribute_prices' => $stores['attribute_prices'],
                'attribute_prices_site' => $stores['attribute_prices_site'],
                'products' => $stores['products'],
                'sellers' => $stores['sellers'],
                'prices' => $stores['prices'],
                'attributes' => $stores['attributes'],
            ])->render(),
            'has_stores' => true,
            'sellers_count' => $stores['sellers_count'],

        ]);
    }
}
