<?php

namespace App\Providers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Filter;
use App\Models\Menu;
use App\Models\Price;
use App\Observers\ProductObserver;
use App\Observers\PriceObserver;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slider;
use App\Observers\BannerObserver;
use App\Observers\CategoryObserver;
use App\Observers\PostObserver;
use App\Observers\SliderObserver;
use App\Services\PulseService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use RachidLaasri\LaravelInstaller\Helpers\EnvironmentManager;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use App\Observers\GlobalActivityObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(PulseService::class, fn() => new PulseService());

        // نصب‌کننده: مایگریشن‌ها مرحله‌به‌مرحله (قابل توقف/ادامه) اجرا شوند
        // به‌جای اجرای همه در یک درخواست که روی هاست Timeout می‌خورد
        $this->app->bind(
            \RachidLaasri\LaravelInstaller\Controllers\DatabaseController::class,
            \App\Http\Controllers\Install\DatabaseController::class
        );

        /*
         * نصب‌کننده: کنترلر «نصب کامل شد» بدون key:generate.
         * نسخه‌ی پکیج در هر بازدید از /install/final دستور key:generate --force
         * اجرا می‌کرد؛ APP_KEY عوض می‌شد → کوکی‌های سشن نامعتبر و هش endpoint
         * لایووایر (وابسته به APP_KEY) با route:cache ناسازگار → پنل ۴۰۴ می‌شد.
         */
        $this->app->bind(
            \RachidLaasri\LaravelInstaller\Controllers\FinalController::class,
            \App\Http\Controllers\Install\FinalController::class
        );

        /*
         * فاز ۲۵۳ — نصب‌کننده: گارد هوشمند به‌جای ۴۰۴ خامِ canInstall پکیج.
         *
         * باگ گزارش‌شدهٔ کاربر: قطع اینترنت وسط نصب + رفرش → ۴۰۴ (چون canInstall
         * پکیج با وجود نشان storage/installed بی‌قید و شرط abort(404) می‌کند).
         * نسخهٔ ما وضعیت واقعی نصب را از دیتابیس می‌پرسد:
         *   نصب ناتمام → ادامه از همان مرحله (رفرش = ادامه، نه ۴۰۴)
         *   نصب کامل + بدون مدیر → ریدایرکت به صفحهٔ ثبت‌نام مدیر (/setup)
         *   نصب کامل + مدیر → همان ۴۰۴ امنیتی قبلی
         * (bind کلاس کافی است چون گروه middleware «install» پکیج فقط اسم کلاس
         * را ثبت می‌کند و router آن را از container می‌سازد.)
         */
        $this->app->bind(
            \RachidLaasri\LaravelInstaller\Middleware\canInstall::class,
            \App\Http\Middleware\InstallGate::class
        );

        // نما (views) پنل مدیریت جدید — admin-panel::*
        $this->loadViewsFrom(resource_path('views/admin-panel'), 'admin-panel');

        // فایل‌منیجر: endpointهای thumbnails/preview پکیج با API انحصاری
        // Intervention v3 نوشته شده‌اند و روی vendor قدیمی 500 می‌دهند (تصاویر و
        // پیش‌نمایش نمایش داده نمی‌شد) → نسخهٔ سازگار + fail-safe جایگزین می‌شود
        $this->app->bind(
            \Alexusmai\LaravelFileManager\FileManager::class,
            \App\Services\CompatFileManager::class
        );

        // کامپوننت‌های کلاسی و anonymous پنل جدید
        $this->callAfterResolving('blade.compiler', function ($blade) {
            $blade->componentNamespace('App\\View\\Components\\AdminPanel', 'admin-panel');
            $blade->anonymousComponentPath(resource_path('views/admin-panel/components'), 'admin-panel');
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {

        /*
         * فاساد Schema به db.schema وصل است و resolution آن اتصال پیش‌فرض را
         * می‌سازد — اگر DB config خراب/ناتمام باشد (نصب اولیه با .env ناتمام)،
         * بدون این گارد کل بوت fatal می‌شود قبل از اینکه منطقِ نصب فرصت
         * ریدایرکت پیدا کند (خطای «Unsupported driver» در لاگ).
         */
        try {
            Schema::defaultStringLength(191);
        } catch (\Throwable $e) {
            report($e);
        }

        /*
         * سازگاری sqlite برای اجرای محلی/تستِ سریع هسته:
         * کوئری میان‌افزارِ بنِ دستگاه‌ها از تابع MySQL «FIELD()» استفاده می‌کند که
         * در sqlite وجود ندارد (روی CI/production همیشه MariaDB است). وقتی اتصال
         * پیش‌فرض sqlite بود، معادلِ همین رفتار را به‌صورت تابع سفارشی ثبت می‌کنیم
         * تا مجموعهٔ تست روی sqlite هم بدون شکستِ محیطی اجرا شود.
         * (در MariaDB/MySQL هیچ تاثیری ندارد — فقط مسیر sqlite)
         */
        try {
            $defaultConnection = $this->app['db']->connection();

            if ($defaultConnection instanceof \Illuminate\Database\SQLiteConnection) {
                /*
                 * dropForeignِ نام‌محور در sqlite پشتیبانی نمی‌شود (ساختار FK فقط
                 * داخل CREATE TABLE است). چند مایگریشن قدیمی پروژه چنین فراخوانی
                 *‌ای دارند؛ برای اینکه نصب محلی/تست روی sqlite هم کامل بالا بیاید،
                 * گرامر را طوری جایگزین می‌کنیم که drop بدون ستون به no-op تبدیل
                 * شود — رفتار روی MariaDB/MySQL دست‌نخورده می‌ماند.
                 *
                 * نکته: این بخش قبل از getPdo اجرا می‌شود، چون در نخستین نصب
                 * فایل دیتابیس هنوز وجود ندارد و getPdo استثنای
                 * SQLiteDatabaseDoesNotExistException می‌دهد (مایگریشن‌ها خودشان
                 * فایل را می‌سازند) — نباید مانع ست‌شدن گرامر شود.
                 */
                $grammar = new class ($defaultConnection) extends \Illuminate\Database\Schema\Grammars\SQLiteGrammar {
                    public function compileDropForeign(\Illuminate\Database\Schema\Blueprint $blueprint, \Illuminate\Support\Fluent $command)
                    {
                        if (empty($command->columns)) {
                            return [];
                        }

                        return parent::compileDropForeign($blueprint, $command);
                    }
                };
                $defaultConnection->setSchemaGrammar($grammar);

                // اگر SchemaBuilder پیش از این Provider ساخته شده بود، گرامر قدیمی
                // در خودش کش کرده است — نمونهٔ تکی را می‌ریزیم تا از نو ساخته شود.
                $this->app->forgetInstance('db.schema');

                /*
                 * توابع MySQL که در کوئری‌های پروژه استفاده می‌شوند و در sqlite
                 * وجود ندارند — به معادل sqlite ثبت می‌شوند. بعد از getPdo است،
                 * پس در نخستین نصب ممکن است شکست بخورد؛ درخواست‌های بعدی دوباره
                 * همین‌جا می‌رسند و ثبت می‌شوند.
                 */
                try {
                    $defaultConnection->getPdo()->sqliteCreateFunction('field', function () {
                        $args = func_get_args();
                        $needle = array_shift($args);

                        foreach ($args as $index => $haystack) {
                            if ((string) $needle === (string) $haystack) {
                                return $index + 1;
                            }
                        }

                        return 0;
                    });

                    // MySQL IF(cond, a, b) — در کوئری‌های صفحهٔ محصول/سبد استفاده می‌شود
                    $defaultConnection->getPdo()->sqliteCreateFunction('if', function ($cond = null, $a = null, $b = null) {
                        return $cond ? $a : $b;
                    }, 3);

                    /*
                     * فاز ۲۱۷ اصلاحیه ۳ — MySQL NOW() — در کوئری قیمت محصول
                     * (Product::minPrice و مشابه‌ها) استفاده می‌شود؛ معادل
                     * «Y-m-d H:i:s» با تایم‌زون سرور برمی‌گرداند.
                     */
                    $defaultConnection->getPdo()->sqliteCreateFunction('now', function () {
                        return date('Y-m-d H:i:s');
                    }, 0);

                    /*
                     * فاز ۲۱۷ اصلاحیه ۳ — MySQL DATE_FORMAT(value, fmt) — در آمار
                     * فروشنده (ViewCounts/ViewerCounts) و کرونجابِ تولد
                     * (HappyBirthday) استفاده می‌شود؛ توکن‌های متداول MySQL به
                     * معادل PHP ترجمه و سمت PHP فرمت می‌شود (فرمت‌های استفاده‌شدهٔ
                     * پروژه: %Y-%m و %m-%d).
                     */
                    $defaultConnection->getPdo()->sqliteCreateFunction('date_format', function ($value = null, $format = null) {
                        $format = (string) $format;
                        $timestamp = $value === null ? false : strtotime((string) $value);

                        if ($format === '' || $timestamp === false) {
                            return null;
                        }

                        $map = [
                            '%Y' => 'Y', '%y' => 'y', '%m' => 'm', '%c' => 'n',
                            '%d' => 'd', '%e' => 'j', '%D' => 'jS',
                            '%H' => 'H', '%k' => 'G', '%h' => 'h', '%I' => 'h', '%l' => 'g',
                            '%i' => 'i', '%s' => 's', '%S' => 's', '%f' => 'v',
                            '%p' => 'A', '%M' => 'F', '%b' => 'M',
                            '%W' => 'l', '%a' => 'D', '%j' => 'z',
                            '%T' => 'H:i:s', '%r' => 'h:i:s A',
                            '%U' => 'W', '%u' => 'W', '%V' => 'W', '%v' => 'W',
                            '%X' => 'o', '%x' => 'o', '%w' => 'w',
                        ];

                        return date(strtr($format, $map), $timestamp);
                    }, 2);
                } catch (\Throwable $e) {
                    report($e);
                }
            }
        } catch (\Throwable $e) {
            report($e);
        }

        /*
         * بیمهٔ سرعت production:
         * barryvdh/laravel-debugbar به‌اشتباه در require (نه require-dev) است؛
         * اگر روی سرور APP_DEBUG=true باشد، دیباگ‌بار برای «هر ریکوئست» تمام
         * کوئری‌ها/ویوها را جمع می‌کند و نوار ابزار را به پاسخ تزریق می‌کند —
         * پنل عملاً ۲ تا ۵ برابر کند می‌شود. در محیط production همیشه
         * سخت‌افزارانه خاموشش می‌کنیم (مستقل از APP_DEBUG)؛ در local/staging
         * رفتار قبلی (وابسته به APP_DEBUG/DEBUGBAR_ENABLED) حفظ می‌شود.
         */
        if ($this->app->isProduction() && class_exists(\Barryvdh\Debugbar\LaravelDebugbar::class)) {
            \Barryvdh\Debugbar\Facades\Debugbar::disable();
        }

        $this->registerRateLimiters();

        // مسیر build پنل جدید (خروجی Vite جدا از Mix)
        \Illuminate\Support\Facades\Vite::useBuildDirectory('admin-panel');

        // تعیین گارد پیش‌فرض بر اساس نشست فعال — به‌ویژه برای endpoint آپدیت Livewire
        // تا ‎@can و auth() در رندر مجدد کامپوننت‌ها (adminPanel/seller/web) درست کار کنند
        \Illuminate\Support\Facades\Route::pushMiddlewareToGroup('web', \App\Http\Middleware\ResolveDefaultGuard::class);

        /*
         * ترتیب درستِ نصب: «اول وضعیت نصب، بعد هرچیز دیگر»
         * قبلاً loadTheme() قبل از بررسی نصب اجرا می‌شد و سشن/کش ممکن بود قبل از
         * ریدایرکت به /install به دیتابیس دست بزنند → با .env قدیمی (اعتبارنامه‌ی
         * نامعتبر) به‌جای صفحه‌ی نصب، خطای «اتصال به دیتابیس» دیده می‌شد.
         *
         * قاعدهٔ جدید: اگر فایل storage/installed نیست، فارغ از وجود/عدم وجود .env:
         *   ۱) درایورهای session/cache روی file قفل می‌شوند تا هیچ مسیری (حتی
         *      خودِ صفحات /install با StartSession) به دیتابیس دست نزند؛
         *   ۲) درخواست‌های خارج از /install با HttpResponseException دقیقاً در
         *      همین‌جا قطع و به /install ریدایرکت می‌شوند (send() فقط پاسخ را
         *      می‌فرستاد و اجرای بوت/میدلورها ادامه پیدا می‌کرد).
         */
        if (! application_installed()) {
            if (! $this->app->runningInConsole()) {
                config([
                    'session.driver' => 'file',
                    'cache.default'  => 'file',
                    'queue.default'  => 'sync',
                ]);

                if (! file_exists(base_path('.env'))) {
                    copy(base_path('.env.example'), base_path('.env'));
                }

                $this->app->bind(EnvironmentManager::class, MyEnvironmentManager::class);

                if (request()->segment(1) !== 'install') {
                    throw new \Illuminate\Http\Exceptions\HttpResponseException(redirect('install'));
                }
            }

            return; // نصب انجام نشده — هیچ سرویس وابسته به دیتابیس/قالب بوت نشود
        }

        $this->loadTheme();

        // کامپوزرهای ویو lazy هستند (فقط هنگام رندر ویو اجرا می‌شوند) و
        // بدون آن‌ها ویوهای تم در تست‌ها/کنسول با متغیرهای تعریف‌نشده
        // (مثل $menus) 500 می‌دهند — پس در حالت کنسول هم ثبت می‌شوند
        $this->viewComposer();

        if (! $this->app->runningInConsole()) {
            $this->configs();
        }

        Validator::extend(
            'captcha',
            /*
             * فاز کپچاهای چندگانه — با پارامتر نقطه، درایورمحور می‌شود:
             *   captcha           → همان کپچای تصویری (فرم‌های تماس/فراموشی رمز و ...)
             *   captcha:register  → درایورِ نقطهٔ register (تصویری/ریاضی/hCaptcha/Turnstile)
             */
            fn ($attribute, $value, $parameters) => filled($parameters)
                ? \App\Services\Captcha\CaptchaManager::verify($parameters[0], $value)
                : app(\App\Services\CaptchaService::class)->verify($value),
            'کد امنیتی وارد شده صحیح نیست یا منقضی شده است.'
        );

        // قوانین کد ملی/شناسهٔ ملی: تبدیل خودکار ارقام فارسی فعال شود
        // (کاربر ممکن است کد ملی را با کیبورد فارسی تایپ کند؛ بدون تبدیل، ارقام
        // چندبایتی در digits/الگوریتم کنترل رقم شکست می‌خورند)
        config(['persian-validation.convert_persian_numbers' => true]);

        /*
         * کد ملی ایرانی با الگوریتم رسمی کنترل رقم + رد ارقام یکسان.
         * (پکیج persian-validation چک‌سام کنترل رقم را دارد ولی ارقام تکراری مثل
         * «۰۰۰۰۰۰۰۰۰۰» را — که از الگوریتم می‌گذرند — رد نمی‌کند؛ قانون اختصاصی هر دو را می‌بندد)
         */
        Validator::extend('iran_national_code', function ($attribute, $value) {
            $code = en_digits(trim((string) $value));

            if (! preg_match('/^\d{10}$/', $code) || preg_match('/^(\d)\1{9}$/', $code)) {
                return false;
            }

            $sum = 0;

            for ($i = 0; $i < 9; $i++) {
                $sum += ((int) $code[$i]) * (10 - $i);
            }

            $remainder = $sum % 11;
            $checkDigit = $remainder < 2 ? $remainder : 11 - $remainder;

            return ((int) $code[9]) === $checkDigit;
        }, 'کد ملی وارد شده معتبر نیست.');


        $this->observers();

        $this->app->booted(function () {
            // باطل‌سازی کش یکپارچه options هنگام ایجاد/ویرایش/حذف مستقیم گزینه‌ها
            \App\Models\Option::saved(function () {
                $this->forgetOptionsLoadedFlags();
            });
            \App\Models\Option::deleted(function () {
                $this->forgetOptionsLoadedFlags();
            });

            $this->registerTaggableObservers();

            // : پس از پایان مایگریشن (نصب/آپدیت) کش وجود جدول redirects باطل شود
            $this->app['events']->listen(\Illuminate\Database\Events\MigrationsEnded::class, function () {
                \Illuminate\Support\Facades\Cache::forget('redirects.table_exists');
            });
        });

        $this->registerObservers();
    }

    /**
     * باطل‌سازی فلگ بارگذاری کش options برای همه زبان‌ها.
     */
    private function forgetOptionsLoadedFlags(): void
    {
        $languages = array_unique(array_merge(['fa', 'en'], (array) config('general.languages', [])));

        foreach ($languages as $lang) {
            \Illuminate\Support\Facades\Cache::forget('options.'.$lang.'.__loaded__');
        }
    }

    /**
     * FIX مقیاس: rate-limiter های ویترین — فقط در production فعالند تا
     * ربات‌ها نتوانند جستجو/جستجوی زنده را هدر بدهند؛ در تست/محیط تست محدود نیستند.
     */
    private function registerRateLimiters(): void
    {
        $isProduction = $this->app->environment('production');

        \Illuminate\Support\Facades\RateLimiter::for('front-search', function ($request) use ($isProduction) {
            if (! $isProduction) {
                return \Illuminate\Cache\RateLimiting\Limit::none();
            }

            return \Illuminate\Cache\RateLimiting\Limit::perMinute(300)->by(optional($request->user())->id ?: 'search|'.$request->ip());
        });

        \Illuminate\Support\Facades\RateLimiter::for('front-ajax-search', function ($request) use ($isProduction) {
            if (! $isProduction) {
                return \Illuminate\Cache\RateLimiting\Limit::none();
            }

            return \Illuminate\Cache\RateLimiting\Limit::perMinute(600)->by(optional($request->user())->id ?: 'ajax|'.$request->ip());
        });
    }

    private function viewComposer()
    {
        // SHARE WITH SPECIFIC VIEW

        view()->composer('*', function ($view) {
            $current_local = local_info();

            $view->with('current_local', $current_local);
        });

        view()->composer(['back.partials.notifications', 'back.partials.sidebar'], function ($view) {

            $notifications = auth('adminPanel')->user()->unreadNotifications;

            $view->with('notifications', $notifications);
        });

        view()->composer(['back.products.partials.filters', 'back.products.partials.index-filters'], function ($view) {

            $categories = Category::detectLang()->where('type', 'productcat')->orderBy('ordering')->get();

            $view->with('categories', $categories);
        });

        view()->composer(['back.products.categories.edit'], function ($view) {

            $filters = Filter::latest()->get();

            $view->with('filters', $filters);
        });

        view()->composer(['back.menus.index', 'back.sliders.create', 'back.sliders.edit', 'back.banners.create', 'back.banners.edit', 'back.links.create', 'back.links.edit'], function ($view) {

            $pages = Page::detectLang()->pluck('slug');

            $view->with('pages', $pages);
        });
    }

    private function configs()
    {
        
    }

    private function observers()
    {
        Product::observe(ProductObserver::class);
        Price::observe(PriceObserver::class);
        Slider::observe(SliderObserver::class);
        Banner::observe(BannerObserver::class);
        Post::observe(PostObserver::class);
        Category::observe(CategoryObserver::class);
        // باطل‌سازی کش درخت منوی فرانت هنگام هر تغییر منو
        Menu::observe(\App\Observers\MenuObserver::class);
        // امتیاز واقعی فروشنده (operation/satisfaction) از نظرهای خریدارها
        \App\Models\Review::observe(\App\Observers\ReviewObserver::class);
    }

    public static function loadTheme()
    {
        // register theme service provider

        /*
         * هر provider قالب در register فایل helpers.php خود را require می‌کند؛
         * ثبت provider قالب «دوم» در همان پروسه (مثلاً صدا زدن loadTheme وسط درخواست
         * نصب/فعال‌سازی وقتی قالب قبلی در بوت ثبت شده) به
         * «Fatal: Cannot redeclare function …» (مثل production_throttle) می‌رسد.
         * قالب فقط یک بار در هر پروسه ثبت می‌شود؛ سوییچ قالب از درخواست بعدی
         * با خواندن دوبارهٔ CURRENT_THEME از .env اعمال می‌شود.
         */
        static $loadedTheme = null;

        $theme = get_current_theme();

        if ($theme === null) {
            return;
        }

        if ($loadedTheme !== null && $loadedTheme !== $theme['name']) {
            \Illuminate\Support\Facades\Log::warning(
                'سوییچ قالب در همان پروسه نادیده گرفته شد؛ قالب «'.$loadedTheme.'» از قبل ثبت شده و «'.$theme['name'].'» از درخواست بعدی فعال می‌شود.'
            );

            return;
        }

        if (class_exists($theme['service_provider'])) {
            app()->register($theme['service_provider']);
            $loadedTheme = $theme['name'];
        } else {
            // قالب فعال قابل بارگذاری نیست (مثلاً پوشه تغییرنام یافته ولی
            // namespace قدیمی مانده). قبلاً بی‌صدا رد می‌شد و صفحهٔ اصلی ۴۰۴ می‌داد؛
            // حالا دست‌کم در لاگ ردیابی می‌شود.
            \Illuminate\Support\Facades\Log::warning(
                'قالب فعال قابل بارگذاری نیست — کلاس '.$theme['service_provider'].' پیدا نشد؛ نام پوشهٔ themes/ باید با فضای‌نام PHP قالب یکی باشد.'
            );
        }
    }

    protected function registerTaggableObservers()
    {
        // مسیر مدل‌ها — نتیجهٔ اسکن کش می‌شود تا هر ریکوئست کل پوشه اسکن نشود
        $taggableModels = Cache::remember('app.models.using_taggable', 3600, function () {
            $modelsPath = app_path('Models');
            $models = [];

            if (! is_dir($modelsPath)) {
                return $models;
            }

            foreach (File::files($modelsPath) as $file) {
                $modelClass = 'App\\Models\\' . $file->getFilenameWithoutExtension();

                if (class_exists($modelClass) && $this->usesTaggableTrait($modelClass)) {
                    $models[] = $modelClass;
                }
            }

            return $models;
        });

        foreach ($taggableModels as $modelClass) {
            $modelClass::observe(\App\Observers\TaggableObserver::class);
        }
    }

    protected function usesTaggableTrait($modelClass)
    {
        return in_array(\App\Traits\Taggable::class, class_uses_recursive($modelClass));
    }

    protected function registerObservers(): void
    {
        // لیست مدل‌ها کش می‌شود تا هر ریکوئست دایرکتوری Models اسکن نشود
        $modelClasses = Cache::remember('app.models.all_classes', 3600, function () {
            $modelsPath = app_path('Models');

            if (!File::exists($modelsPath)) {
                return [];
            }

            $classes = [];

            foreach (File::files($modelsPath) as $file) {
                $modelClass = 'App\\Models\\' . $file->getFilenameWithoutExtension();

                if (class_exists($modelClass)) {
                    $classes[] = $modelClass;
                }
            }

            return $classes;
        });

        // مدل‌هایی که نباید Observer داشته باشند
        $excludedModels = [
            'App\\Models\\Activity',
            'App\\Models\\ActivityLog',
        ];

        foreach ($modelClasses as $modelClass) {
            if (!in_array($modelClass, $excludedModels)) {
                try {
                    $modelClass::observe(\App\Observers\GlobalActivityObserver::class);
                } catch (\Exception $e) {
                    // خطا را نادیده بگیر
                }
            }
        }
    }
}
