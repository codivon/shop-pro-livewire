<?php

namespace Themes\NexusTheme\src;

use Illuminate\Support\ServiceProvider;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Link;
use App\Models\Menu;
use App\Models\Option;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Slider;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class ThemeServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        require_once(__DIR__ . '/helpers.php');

        // set config file
        if ($this->app['config']->get('front') === null) {
            $this->app['config']->set('front', require __DIR__ . '/../config/general.php');
        }

        // فاز ۶ — صفحات اختصاصی پنل مدیریت قالب (AdminPages): اپ از همین
        // کلید می‌خواند و برای هر صفحهٔ اعلام‌شده منو + مسیر + فرم می‌سازد.
        // قالبی که config/AdminPages.php ندارد، هیچ صفحه‌ای اضافه نمی‌کند.
        if ($this->app['config']->get('front.adminPages') === null) {
            $adminPagesPath = __DIR__ . '/../config/AdminPages.php';
            if (file_exists($adminPagesPath)) {
                $this->app['config']->set('front.adminPages', require $adminPagesPath);
            }
        }

        // فاز ۱۰ — آیکون‌های اسپرایت فرانت برای «انتخابگر آیکون» فیلدهای
        // نوع icon در صفحات امکانات قالب (مودال مختص قالب، مثل تجربهٔ صفحهٔ منوها).
        if ($this->app['config']->get('front.adminIcons') === null) {
            $adminIconsPath = __DIR__ . '/../config/AdminIcons.php';
            if (file_exists($adminIconsPath)) {
                $this->app['config']->set('front.adminIcons', require $adminIconsPath);
            }
        }
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // اگر دارایی‌های تم روی هاست «کپی واقعی» است (بدون symlink) و
        // منبع بعد از git pull جدیدتر شده، خودکار نوسازی می‌شود (اسکن کش‌شده؛
        // پس از optimize:clear اولین بازدید تازه‌سازی می‌کند) — بدون shop:link دستی
        //
        // فاز ۲۱۴ اصلاحیه ۲ — نسخهٔ تم هم پاس داده می‌شود؛ تغییر config('front.version')
        // یعنی بازسازی اجباری دارایی‌های public (ترمیم کپی کهنه، حتی اگر mtime ها
        // درست رشد نکرده باشند). این آرگومان روی masterهای قدیمی‌تر که پارامتر
        // پنجم را ندارند، به‌صورت آرگومان اضافه بی‌صدا نادیده گرفته می‌شود.
        try {
            \App\Services\ThemeAssetSync::syncIfStale(
                basename(realpath(__DIR__.'/..')),
                null,
                null,
                null,
                $this->app['config']->get('front.version')
            );
        } catch (\Throwable $e) {
            report($e);
        }

        // load routes

        Route::group([
            'middleware' => ['web'],
        ], function () {
            $this->loadRoutesFrom(__DIR__ . '/routes/web.php');
        });

        /* rate-limiter جستجوی لحظه‌ای هدر.
           روت search/suggest متعلق به تم است و نام limiter آن (front-suggest)
           باید همین‌جا ثبت شود؛ در غیر این صورت در production با
           MissingRateLimiterException («Rate limiter [App\Models\User::front-suggest]
           is not defined») خطای ۵۰۰ می‌داد و جستجوی لحظه‌ای از کار می‌افتاد. */
        $this->registerRateLimiters();

        /*  + ۱۶۷ — کست تاریخ پایان ویژه به Carbon (سطح تم، بدون تغییر هسته).
           جدول products ستون timestamp با نام special_end_date دارد ولی مدل Product
           هیچ casts/$dates تعریف نمی‌کند و در Laravel 13 ستون‌های timestamp خودکار
           کست نمی‌شوند؛ در نتیجه product-card / amazing-slider / product-block-2
           با «Call to a member function format()/gt() on string» کرش می‌کردند
           (فقط وقتی محصول تاریخ پایان ویژه داشته باشد — دقیقاً حالت شگفت‌انگیز).

           رفع «Non-static method Model::mergeCasts cannot be called
           statically» : mergeCasts متد «نمونه» (instance) است و نمی‌توان آن را
           استاتیک صدا زد؛ بنابراین با رویداد retrieved روی «هر نمونه» که از
           دیتابیس واکشی می‌شود اعمال می‌شود (کم‌هزینه و بدون دوباره‌کاری). */
        Product::retrieved(function (Product $product) {
            $product->mergeCasts(['special_end_date' => 'datetime']);
        });

        /* فاز ۲۵۸ — نسخهٔ دادهٔ فرانت: با هر تغییر بنر/اسلایدر/محصول،
           Cache::put روی «vit.data.version» کلیدهای کش ۵ دقیقه‌ای ابزارک‌ها
           (nexus_widget_remember) را بی‌درنگ باطل می‌کند تا تغییری که ادمین
           در بنرها می‌دهد همان لحظه در فرانت دیده شود (نه تا ۵ دقیقه بعد). */
        try {
            $vitBumpVersion = function () {
                Cache::put('nx.data.version', time());
            };

            foreach ([Banner::class, Slider::class, Product::class, Review::class] as $vitModel) {
                $vitModel::saved($vitBumpVersion);
                $vitModel::deleted($vitBumpVersion);
            }
        } catch (\Throwable $e) {
            report($e);
        }

        $this->loadTranslationsFrom(__DIR__ . '/resources/lang', 'front');

        // load views
        $this->loadViewsFrom(__DIR__ . '/resources/views', 'front');

        /* فاز ۱۸۵ — کامپوننت‌های لایووایر ۴ تم ویترین (مستقلِ خودِ تم).
           همه با پیشوند «nexus-» ثبت می‌شوند تا با کامپوننت‌های هسته/پنل
           تداخلی پیش نیاید؛ ویوها از front::livewire.* خوانده می‌شوند. */
        if (class_exists(\Livewire\Livewire::class)) {
            \Livewire\Livewire::component('nexus-favorites-button', \Themes\NexusTheme\src\Livewire\FavoritesButton::class);
            \Livewire\Livewire::component('nexus-newsletter-box', \Themes\NexusTheme\src\Livewire\NewsletterBox::class);

            /* فاز ۲۰۸ — کارت اختصاصی «تنظیمات ظاهری قالب» در پنل مدیریت
               (صفحهٔ تنظیمات قالب ← بخش custom قالب فعال) — ذخیرهٔ مستقل
               پوستهٔ رنگی در option «nexus_appearance» + تزریق CSS در فرانت. */
            \Livewire\Livewire::component('nexus-appearance-settings', \Themes\NexusTheme\src\Livewire\Admin\AppearanceSettings::class);

            /* فاز ۲۳۷ — سازندهٔ داینامیک «نوار بالای هدر (Hstrip)»: ردیف‌های
               دلخواه با عنوان/آیکون/لینک + پیکر آیکون؛ ذخیره در option
               «nexus_hstrip_items» (JSON) — خالی بودن یعنی پیش‌فرض قالب. */
            \Livewire\Livewire::component('nexus-hstrip-settings', \Themes\NexusTheme\src\Livewire\Admin\HstripSettings::class);
        }

        /* دستور مدیریتی بازسازی مرتب ابزارک‌های تم (فقط کنسول):
           php artisan nexus:reset-widgets [home|posts] */
        if ($this->app->runningInConsole()) {
            $this->commands([\Themes\NexusTheme\src\Console\NexusResetWidgetsCommand::class]);
        }

        // share with views
        // کامپوزرها lazy هستند (فقط هنگام رندر ویو اجرا می‌شوند)؛ بدون ثبت در
        // حالت کنسول، ویوهای تم در تست‌ها با متغیرهای تعریف‌نشده 500 می‌دهند
        $this->viewComposer();
    }

    /**
     * rate-limiterهای تعریف‌شده در تم.
     * سبک همان هسته (AppServiceProvider::registerRateLimiters): در تست/محیط تست
     * محدودیتی نیست و فقط در production سقف دارد تا ربات‌ها جستجو را هدر ندهند.
     */
    private function registerRateLimiters(): void
    {
        $isProduction = $this->app->environment('production');

        \Illuminate\Support\Facades\RateLimiter::for('front-suggest', function ($request) use ($isProduction) {
            if (! $isProduction) {
                return \Illuminate\Cache\RateLimiting\Limit::none();
            }

            return \Illuminate\Cache\RateLimiting\Limit::perMinute(600)->by(optional($request->user())->id ?: 'suggest|'.$request->ip());
        });
    }

    private function viewComposer()
    {
        // SHARE WITH SPECIFIC VIEW


        view()->composer(['front::partials.footer'], function ($view) {

            /* فاز ۲۰۴ — ریشه‌یابی «لینک‌های واردشده در فوتر نمایش داده نمی‌شوند»:
               پنل مدیریت (LinkGroups::allGroups) فهرست گروه‌ها را از دو منو می‌سازد:
               ۱) گروه‌های ثابت کانفیگ قالب (front.linkGroups — کلیدهای ۱/۲/۳)
               ۲) گروه‌های افزوده‌شدهٔ مدیر که فقط یک ردیف options با کلید
                  link_groups_{n} هستند (بدون دست‌زدن به کانفیگ قالب).
               کامپوزر قبلی فقط کانفیگ را می‌دید؛ پس هر لینکی که مدیر در گروه‌های
               تازه‌ساختهٔ خودش (کلید ۴ به بعد) ذخیره می‌کرد هرگز رندر نمی‌شد.
               اکنون همان قرارداد پنل تکرار شده (کانفیگ + options) و چون پنل با
               Cache::forget('front.footer.groups.{locale}') کش را می‌شکند، تغییرات
               گروه‌ها بلافاصله در فوتر دیده می‌شوند. */
            $footer_links = Cache::remember('front.footer.groups.' . app()->getLocale(), 300, function () {
                $configGroups = collect(config('front.linkGroups', []))
                    ->filter(fn ($group) => isset($group['key']))
                    ->values();

                $configKeys = $configGroups->pluck('key')->all();

                $extraGroups = Option::query()
                    ->where('option_name', 'like', 'link_groups_%')
                    ->where('lang', app()->getLocale())
                    ->get()
                    ->map(function (Option $option) {
                        return [
                            'key'  => (int) str_replace('link_groups_', '', $option->option_name),
                            'name' => (string) $option->option_value,
                        ];
                    })
                    ->filter(fn ($group) => ! in_array($group['key'], $configKeys, true))
                    ->values();

                return $configGroups->merge($extraGroups)
                    ->unique('key')
                    ->values()
                    ->all();
            });

            // FIX مقیاس: لینک‌های فوتر در هر بازدید کوئری نمی‌زنند
            // (پنل مدیریت در store/update/delete/move با Cache::forget می‌شکند)
            $links = Cache::remember('front.footer.links', 300, function () {
                return Link::orderBy('ordering')->get();
            });

            $view->with(compact('footer_links', 'links'));
        });

        view()->composer(['front::partials.header'], function ($view) {

            // FIX مقیاس: درخت منو قبلاً به‌خاطر cache-forget داخل کانستراکتور
            // CategoryObserver در «هر ریکوئست» بازسازی می‌شد — الان کش واقعاً کار می‌کند.
            // postcats/menus هم با کش کوتاه‌مدت از کوئری حذف شدند.
            // eager-loading درخت منو: قبلاً به‌ازای هر آیتم منو ۲-۳ کوئری
            // ($menu->category / $menu->menus / getCategories) اجرا می‌شد = N+1
            [$productcats, $postcats, $menus] = Cache::remember('front.menu.data', 300, function () {
                $productcats = Cache::rememberForever('front.productcats', function () {
                    return Category::published()->whereNull('category_id')
                        ->orderBy('ordering')
                        ->where('type', 'productcat')
                        ->getWithChilds();
                });

                $postcats = Category::published()->where('type', 'postcat')->whereNull('category_id')->orderBy('ordering')->get();
                // detectLang مثل پنل ادمین (منوهای سایر زبان‌ها در فرانت نیایند)
                $menus    = Menu::detectLang()
                    ->whereNull('menu_id')
                    // درخت منو + دستهٔ هر آیتم — childrenmenus خودش category را eager می‌کند
                    // فاز ۱۷۷ — دو سطح عمیق‌تر برای زیرمنوی تو در تو مگامنو
                    // (فرزندانِ دسته‌ها و آیتم‌های منو) تا رندر تو در تو N+1 نگیرد
                    ->with([
                        'category.categories.categories',
                        'menus',
                        'childrenmenus.childrenmenus',
                    ])
                    ->orderBy('ordering')
                    ->get();

                return [$productcats, $postcats, $menus];
            });

            $view->with(compact('productcats', 'postcats', 'menus'));
        });

        view()->composer(['front::articles.partials.sidebar'], function ($view) {

            $latest_posts = Cache::remember('front.blog.latest_posts', 300, function () {
                return Post::where('published', true)->latest()->take(6)->get();
            });

            $view->with(compact('latest_posts'));
        });

        view()->composer(['front::user.layouts.master'], function ($view) {

            $user = auth()->user();

            // FIX مقیاس: inRandomOrder روی میلیون محصول = full-scan؛ کش ۱۰ دقیقه‌ای
            $random_products = Cache::remember('front.user_layout.random_products', 600, function () {
                return Product::where('published', true)
                    ->available()
                    ->inRandomOrder()
                    ->limit(10)
                    ->get();
            });

            $view->with(compact('user', 'random_products'));
        });

        view()->composer(['front::partials.cart', 'front::carts.partials.checkout-sidebar', 'front::carts.checkout', 'front::carts.index'], function ($view) {
            $cart = get_cart();
            $view->with('cart', $cart);
        });
    }
}
