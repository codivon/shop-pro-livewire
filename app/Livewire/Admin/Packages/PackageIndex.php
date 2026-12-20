<?php

namespace App\Livewire\Admin\Packages;

use App\Jobs\UpdatePackageJob;
use App\Livewire\Admin\Packages\Concerns\InteractsWithPackages;
use App\Livewire\Admin\Packages\Concerns\InteractsWithTemplates;
use App\Models\InstalledModule;
use App\Models\InstalledTheme;
use App\Models\ModuleInstallLog;
use App\Models\PackageCache;
use App\Models\PackagePurchase;
use App\Services\PackageInstallerService;
use App\Support\MarketplaceSettings;
use App\Support\SubscriptionDisplay;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use RuntimeException;

#[Title('بازار')]
class PackageIndex extends Component
{
    use InteractsWithPackages;
    use InteractsWithTemplates;

    /* ---------------- فیلترها (State در URL — پورت query های index قدیمی) ---------------- */

    #[Url(as: 'q', except: '')]
    public string $search = '';

    #[Url(as: 'category', except: '')]
    public string $category = '';

    /** گزینه‌های دسته‌بندی مثل قدیمی (index.blade.php قدیمی) */
    public static array $categoryOptions = [
        'shop' => 'فروشگاه',
        'payment' => 'پرداخت',
        'notification' => 'اعلان',
        'seo' => 'سئو',
    ];

    #[Url(as: 'sort', except: '')]
    public string $sort = '';

    /**
     * فیلتر وضعیت قیمت — رایگان بودن (نیاز محصول):
     *  '' = همه | 'free' = رایگان | 'paid' = پولی
     * API مرکزی این پارامتر را نمی‌شناسد، پس فیلترینگ سمت پنل انجام می‌شود
     * (همه‌ی صفحات API جمع‌ شده و بر اساس وضعیت قیمت هر پکیج فیلتر می‌شود).
     */
    #[Url(as: 'free', except: '')]
    public string $free = '';

    /** گزینه‌های فیلتر رایگان/پولی */
    public static array $freeOptions = [
        'free' => 'رایگان',
        'paid' => 'پولی',
    ];

    /* ---------------- قالب‌ها (Templates) ---------------- */

    /**
     * تب فعال بازار : سه‌حالته
     *  ''        = «همه» (پیش‌فرض لندینگ) — اول قالب‌ها بعد پکیج‌ها
     *  'template' = فقط قالب‌ها
     *  'package'  = فقط پکیج‌ها
     * (URL فارندلی: /packages?type=template یا ?type=package)
     */
    #[Url(as: 'type', except: '')]
    public string $type = '';

    /** تب «همه» فعال است؟ (پیش‌فرض لندینگ بازار) */
    public function showsAll(): bool
    {
        return $this->type === '';
    }

    /**
     * آیا بخش قالب‌ها باید نمایش داده شود؟ (تب همه + تب قالب‌ها)
     * گیت تنظیمات: packages_market_show_templates = خاموش ⇒ تب/بخش قالب‌ها مخفی.
     */
    public function showsTemplates(): bool
    {
        return MarketplaceSettings::showTemplates() && in_array($this->type, ['', 'template'], true);
    }

    /** آیا بخش پکیج‌ها باید نمایش داده شود؟ (تب همه + تب پکیج‌ها) */
    public function showsPackages(): bool
    {
        return in_array($this->type, ['', 'package'], true);
    }

    public array $templates = [];

    public array $templateMeta = [];

    public ?string $templateError = null;

    /** slug => queued|running برای قالب‌های در حال نصب */
    public array $templatePendingSlugs = [];

    /** نقشه‌ی قالب‌های نصب‌شده: slug => [name, version, status, is_active] */
    public array $installedThemesMap = [];

    /* ---------------- مودال جزئیات قالب ---------------- */

    public bool $tDetailOpen = false;

    public bool $tDetailLoading = false;

    public ?string $tDetailError = null;

    /** اسلاگ قالبِ مودال باز (برای دکمهٔ «تلاش دوباره» در حالت خطا) */
    public ?string $tDetailSlug = null;

    public ?array $tDetail = null;

    /** normal | exclusive */
    public string $tDetailPurchaseType = 'normal';

    /** تأیید دومرحله‌ای خرید اختصاصی (هشدار حذف قالب از بازار) */
    public bool $tExclusiveConfirmed = false;

    /** صفحه‌بندی سرور دست‌ساز بر اساس meta پاسخ API (قدیمی pagination سمت API بود) */
    public int $page = 1;

    /** حداکثر صفحاتی که در حالت فیلتر رایگان/پولی از API جمع می‌شود (ضد حلقه‌ی بی‌پایان) */
    protected const MAX_AGGREGATE_PAGES = 25;

    /**
     * فاز ۲۹۵ — سقف «بدون پیشرفت» نصب/بروزرسانی (دقیقه):
     * بعد از این مدت بدون لاگ تازه، نصبِ updating به‌صورت خودکار failed می‌شود
     * تا مودال بلوکه‌شدهٔ پیشرفت هیچ‌وقت صفحه را برای همیشه قفل نکند.
     */
    protected const STALE_INSTALL_MINUTES = 10;

    /* ---------------- دیتای صفحه ---------------- */

    public array $packages = [];

    public array $paginationMeta = [];

    /**
     * آمار رایگان/پولی برای کارت‌های آماری — همیشه «بازار» را توصیف می‌کند نه برشِ فعلی:
     * در حالت عادی = همان صفحه‌ی جاری (با per_page=12 کل بازار را پوشش می‌دهد)
     * در حالت فیلتر رایگان/پولی = کل نتایج تجمیع‌شده‌ی همه صفحات API
     * (قبل از اعمال فیلتر قیمت) تا با کلیک روی فیلترها، عددها نپَرند.
     */
    public array $priceCounts = ['free' => 0, 'paid' => 0, 'total' => 0];

    public array $installedMap = [];

    public array $purchasedSlugs = [];

    public array $pendingSlugs = [];

    public ?array $subscriptionSummary = null;

    /**
     * آیا پاسخ سالمِ وضعیت اشتراک از سرور بازار خوانده شده؟
     * تفکیک «API جواب نداده» (بازار عادی + پیام خطا) از «API جواب داد و
     * اشتراکی وجود ندارد» (گیت اشتراک) — خلاصهٔ null در هر دو حالت است.
     */
    public bool $subscriptionLoaded = false;

    public ?string $apiError = null;

    /** نتیجه‌ی callback پرداخت (session payment_result قدیمی → مودال) */
    public ?array $paymentResult = null;

    /** نتیجه بررسی آپدیت‌ها (پورت checkUpdates قدیمی) */
    public array $updateResults = [];

    /* ---------------- مودال جزئیات پکیج (جایگزین تک‌صفحه packages/{slug}) ---------------- */

    public bool $detailOpen = false;

    public bool $detailLoading = false;

    public ?string $detailError = null;

    /** داده‌ی پکیج + enrichهای نصب (پورت renderDetail در modal.js قدیمی) */
    public ?array $detail = null;

    public array $detailLogs = [];

    /** paid | license | subscription — نتیجه‌ی checkPurchaseState */
    public string $detailMode = 'paid';

    /**
     * اطلاعات لایسنس فعال برای نمایش در مودال جزئیات (اعتبار تا / روز باقی‌مانده / کد لایسنس)؛
     * از نتیجه‌ی checkPurchaseState پر می‌شود — حتی وقتی خرید فقط روی سرور بازار ثبت شده باشد.
     */
    public array $detailLicense = [];

    public ?string $detailWarning = null;

    /**
     * رفع «پکیج مستقل نصب نمی‌شود و هیچ پیغامی هم نمایش داده نمی‌شود»:
     * خطای جریان نصب از داخل مودال جزئیات — بالای دکمهٔ نصب رندر می‌شود
     * (بدون مخفی‌کردن پلن‌ها، تا کاربر بتواند پلن دیگری انتخاب کند) و
     * در openDetail/setDetailPlan/closeDetail صفر می‌شود.
     */
    public ?string $installError = null;

    /** پلن انتخاب‌شده داخل مودال (پیش‌فرض: ارزان‌ترین مثل قدیمی) */
    public ?int $detailPlanId = null;

    /** تأیید حذف داخل مودال */
    public bool $detailConfirmingUninstall = false;

    /* ---------------- مودال نوار پیشرفت نصب (پورت progress.js قدیمی) ---------------- */

    public ?string $progressSlug = null;

    public ?string $progressName = null;

    /**
     * نوع نصبِ مودال پیشرفت: package | template
     * نصب قالب هم مثل پکیج مودال پیشرفتِ بلوکه‌شده دارد (قفل نصب همزمان).
     */
    public string $progressKind = 'package';

    /** وضعیت لحظه‌ای نصب: percent/step/status/message/error */
    public array $progressState = [];

    /** مراحل نمایش داده‌شده در نوار پیشرفت (پورت steps آرایه‌ی progress.js قدیمی) */
    public static array $progressSteps = [
        ['key' => 'download',  'label' => 'دانلود',       'icon' => 'download'],
        ['key' => 'verify',    'label' => 'تأیید',        'icon' => 'shield'],
        ['key' => 'extract',   'label' => 'استخراج',      'icon' => 'archive'],
        ['key' => 'migrate',   'label' => 'دیتابیس',      'icon' => 'database'],
        ['key' => 'publish',   'label' => 'انتشار',       'icon' => 'cloud-upload'],
        ['key' => 'finalize',  'label' => 'نهایی‌سازی',  'icon' => 'check-circle'],
    ];

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('packages.index') ?: abort(403);

        // گیت کلید اصلی بازارچه: خاموش ⇒ هیچ خواندنی از بازار انجام نمی‌شود؛
        // render() به‌جای لیست، ویوی پیام تمیز «بازارچه از تنظیمات غیرفعال شده است» را برمی‌گرداند.
        if (! MarketplaceSettings::marketEnabled()) {
            return;
        }

        // اگر تب قالب‌ها از تنظیمات بسته شده باشد، درخواستِ ?type=template
        // (بوکمارک/URL دستی) به تب «همه» برمی‌گردد تا صفحه خالی نماند.
        if (! MarketplaceSettings::showTemplates() && $this->type === 'template') {
            $this->type = '';
        }

        // نتیجه پرداخت از callback (پورت session('payment_result') در ویوی قدیمی)
        $this->paymentResult = session('payment_result');

        $this->loadMarket();

        // چک خودکار به‌روزرسانی هنگام ورود به بازار (تنظیمات اختیاری؛
        // پیش‌فرض خاموش = رفتار قبل از این فاز. دکمهٔ دستی «بررسی آپدیت‌ها» می‌ماند)
        if (MarketplaceSettings::autoCheckUpdates() && $this->showsPackages()) {
            $this->checkUpdates();
        }

        // اگر نصبی در جریان باشد، مودال بلوکه‌شده دوباره باز می‌شود
        $this->resumeActiveInstall();
    }

    public function updatingSearch(): void
    {
        $this->page = 1;
    }

    public function updatingCategory(): void
    {
        $this->page = 1;
    }

    public function updatingSort(): void
    {
        $this->page = 1;
    }

    public function updatingFree(): void
    {
        $this->page = 1;
    }

    /*
     * فیلترهای زنده — تا الان search/category/sort با wire:model.live فقط
     * URL را عوض می‌کردند و لیست با Enter (submit فرم) تازه می‌شد؛ اکنون
     * با هر تغییر، لیست بلافاصله دوباره خوانده می‌شود.
     */
    public function updatedType(): void
    {
        $this->page = 1;
        $this->loadMarket();
    }

    public function updatedSearch(): void
    {
        $this->page = 1;
        $this->loadMarket();
    }

    public function updatedCategory(): void
    {
        $this->page = 1;
        $this->loadPackages();
    }

    public function updatedSort(): void
    {
        $this->page = 1;
        $this->loadPackages();
    }

    public function updatedFree(): void
    {
        $this->page = 1;
        $this->loadPackages();
    }

    /* ---------------- لیست پکیج‌ها از API (پورت ۱:۱ index قدیمی) ---------------- */

    /**
     * فیوز ارتباط با API بازار — بعد از یک خطای ارتباط، برای این مدت (ثانیه)
     * اصلاً به سرور پکیج‌ها تلاش نمی‌کنیم تا هر بار لود صفحه تا ۳۰ ثانیه هنگ نکند
     * (سرور پکیج‌ها ممکن است موقتاً کند/غیرفعال باشد؛ کاربر نباید جریمه شود).
     */
    private const API_FUSE_TTL_SECONDS = 90;

    private function apiFuseKey(): string
    {
        return 'packages.api.fuse';
    }

    /** اگر فیوز فعال است پیام خطای ذخیره‌شده را برمی‌گرداند، وگرنه null */
    private function apiFuseError(): ?string
    {
        return Cache::get($this->apiFuseKey());
    }

    /** روشن کردن فیوز بعد از یک خطای ارتباط با API */
    private function tripApiFuse(string $message): void
    {
        Cache::put($this->apiFuseKey(), $message, now()->addSeconds(self::API_FUSE_TTL_SECONDS));
    }

    /**
     * دیسپچر بازار:
     *  - تب قالب‌ها → فقط قالب‌ها
     *  - تب پکیج‌ها → فقط پکیج‌ها
     *  - تب «همه» (پیش‌فرض) → هر دو؛ قالب‌ها اول نمایش داده می‌شوند
     */
    public function loadMarket(): void
    {
        // گیت کلید اصلی: با خاموشی بازار هیچ تماسی با سرور بازار زده نمی‌شود
        if (! MarketplaceSettings::marketEnabled()) {
            return;
        }

        if ($this->type === 'template') {
            $this->loadTemplates();
            // گیت اشتراک در تب قالب‌ها هم باید بداند وضعیت اشتراک چیست
            $this->ensureSubscriptionSummary();

            return;
        }

        if ($this->type === 'package') {
            $this->loadPackages();

            return;
        }

        // تب «همه» — هر دو بخش (کش/فیوز مشترک است)
        $this->loadTemplates();
        $this->loadPackages();
    }

    /* ---------------- گیت اشتراک بازار ---------------- */

    /**
     * خلاصهٔ اشتراک باید در همهٔ تب‌ها (همه/قالب‌ها/پکیج‌ها) در دسترس باشد؛
     * در تب «قالب‌ها» متد loadPackages صدا زده نمی‌شود، پس خلاصه را با
     * سبک‌ترین مسیر ممکن (همان listPackages با کش مشترک) می‌خوانیم.
     * خطای ارتباط ⇒ apiError ثبت می‌شود تا گیت اشتباهی «اشتراک ندارید» نبندد.
     */
    public function ensureSubscriptionSummary(): void
    {
        if (! MarketplaceSettings::marketEnabled()) {
            return;
        }

        // قبلاً خوانده شده (فعال/منقضی) — دوباره زنگ نمی‌زنیم
        if ($this->subscriptionLoaded) {
            return;
        }

        if ($fuseMessage = $this->apiFuseError()) {
            $this->apiError = $fuseMessage;

            return;
        }

        try {
            $query = array_filter([
                'page' => 1,
                'per_page' => MarketplaceSettings::itemsPerPage(),
            ], fn ($v) => $v !== '' && $v !== null);

            // فاز ۲۸۲ — خواندن پاکت با تشخیص خرابی + دور زدن کش خراب
            $data = $this->readMarketEnvelope($query, 'packages.list.'.md5(json_encode($query)));

            $this->subscriptionSummary = $this->normalizeSubscriptionSummary($data['subscription_summary'] ?? null);
            $this->subscriptionLoaded = true;
        } catch (RuntimeException $e) {
            $this->tripApiFuse($e->getMessage());
            $this->apiError = $e->getMessage();
        }
    }

    /**
     * گیت اشتراک بازار (نیاز محصول):
     *  null      = اشتراک فعال است (یا وضعیت نامشخص/خطای ارتباط) ⇒ بازار عادی
     *  'none'    = تاحالا اشتراک خریداری نشده ⇒ فقط کارت «اشتراک ندارید»
     *  'expired' = اشتراک قبلی به پایان رسیده ⇒ فقط کارت «اشتراک شما به پایان رسیده»
     * در هر سه تب (همه/قالب‌ها/پکیج‌ها) همین گیت اعمال می‌شود.
     */
    public function getSubscriptionGateProperty(): ?string
    {
        if (! MarketplaceSettings::marketEnabled()) {
            return null;
        }

        // خطای ارتباط با سرور بازار — گیت نمی‌بندد (نمایش «اشتراک ندارید» گمراه‌کننده است)
        if ($this->apiError !== null || ! $this->subscriptionLoaded) {
            return null;
        }

        // خلاصهٔ اشتراک خوانده شد ولی سرور هیچ اطلاعاتی نداد ⇒ تاحولا اشتراک نخریده
        if (empty($this->subscriptionSummary)) {
            return 'none';
        }

        if ($this->subscriptionSummary['has_active_subscription'] ?? false) {
            return null;
        }

        return ($this->subscriptionSummary['is_expired'] ?? false) ? 'expired' : 'none';
    }

    /**
     * لیست قالب‌ها از API (قرارداد §5.2) با همان فیوز/کش پکیج‌ها.
     */
    public function loadTemplates(): void
    {
        // گیت تب قالب‌ها: خاموش ⇒ هیچ داده قالبی خوانده نمی‌شود (بخش ویو هم مخفی است)
        if (! MarketplaceSettings::showTemplates()) {
            $this->templateError = null;
            $this->templates = [];
            $this->templateMeta = [];
            $this->installedThemesMap = [];

            return;
        }

        $this->templateError = null;

        if ($fuseMessage = $this->apiFuseError()) {
            $this->templates = [];
            $this->templateMeta = [];
            $this->installedThemesMap = [];
            $this->templateError = $fuseMessage;

            return;
        }

        // تعداد در صفحه از تنظیمات بازارچه (قبلاً hard-code 12 بود)
        $query = array_filter([
            'page' => $this->page,
            'search' => $this->search,
            'per_page' => MarketplaceSettings::itemsPerPage(),
        ], fn ($v) => $v !== '' && $v !== null);

        $cacheKey = 'templates.list.'.md5(json_encode($query));

        try {
            // فاز ۲۸۲/۲۸۳ — خواندن پاکت قالب‌ها با تشخیص خرابی + دور زدن کش خراب
            // ($kind='templates' ⇒ اندپوینت /api/v1/templates، نه پاکت پکیج‌ها)
            $data = $this->readMarketEnvelope($query, $cacheKey, 'templates');

            // فاز ۲۸۰ — guard: اگر API یا کش string برگرداند (نه array) کرش نکند
            // (هم‌قرارداد با گاردهای loadPackages — ریشهٔ خطای
            // «templateFinalPrice(): Argument #1 ($tpl) must be of type array, string given»
            // بعد از حذف پکیج که cache:clear کش بازار را خالی می‌کند)
            if (! is_array($data)) {
                Log::warning('PKG-API: listTemplates returned non-array', ['type' => gettype($data)]);
                $data = [];
            }

            $templates = $data['data'] ?? $data['templates'] ?? [];

            // guard: templates باید array of arrays باشد — آیتم‌های غیر آرایه‌ای حذف می‌شوند
            if (! is_array($templates)) {
                Log::warning('PKG-API: listTemplates data is non-array', ['type' => gettype($templates)]);
                $templates = [];
            }

            $templates = array_values(array_filter($templates, fn ($t) => is_array($t)));

            // فاز ۲۹۵ — نسخهٔ لاغر برای props (کارت‌ها فقط فیلدهای سبک می‌خواهند)
            $this->templates = array_map([self::class, 'slimTemplateForSnapshot'], $templates);
            $this->templateMeta = is_array($data['meta'] ?? $data['pagination'] ?? null)
                ? ($data['meta'] ?? $data['pagination'])
                : [];

            $this->syncTemplateState();
        } catch (RuntimeException $e) {
            $this->tripApiFuse($e->getMessage());
            $this->templates = [];
            $this->templateMeta = [];
            $this->installedThemesMap = [];
            $this->templateError = $e->getMessage();
        }
    }

    /** وضعیت نصب/فعال/درحال‌نصب قالب‌ها */
    protected function syncTemplateState(): void
    {
        $this->installedThemesMap = InstalledTheme::query()
            ->get()
            ->mapWithKeys(fn (InstalledTheme $t) => [$t->slug => [
                'name' => $t->name,
                'version' => $t->version,
                'status' => $t->status,
                'is_active' => $t->isActive(),
            ]])
            ->all();

        $pending = [];
        $updating = InstalledTheme::where('status', InstalledTheme::STATUS_UPDATING)
            ->where('updated_at', '>', now()->subMinutes(10))
            ->get();

        foreach ($updating as $t) {
            $pending[$t->slug] = 'running';
        }

        $this->templatePendingSlugs = $pending;
    }

    /**
     * polling وضعیت نصب قالب‌ها (wire:pool.4s وقتی نوار پیشرفت باز است).
     */
    public function refreshPendingTemplates(): void
    {
        if (empty($this->templatePendingSlugs)) {
            return;
        }

        $watched = array_keys($this->templatePendingSlugs);
        $this->loadTemplates();

        foreach ($watched as $slug) {
            if (isset($this->templatePendingSlugs[$slug])) {
                continue; // هنوز در جریان است
            }

            $theme = InstalledTheme::where('slug', $slug)->first();

            if ($theme && $theme->status === InstalledTheme::STATUS_INSTALLED) {
                $this->dispatch('toast', message: 'نصب قالب «'.($theme->name ?: $slug).'» با موفقیت کامل شد.', type: 'success');
                $this->js('setTimeout(() => window.location.reload(), 1500)');
            } else {
                $this->dispatch('toast', message: 'نصب قالب «'.$slug.'» ناموفق بود.'.($theme?->last_error ? ' ('.Str::limit($theme->last_error, 120).')' : ''), type: 'error');
            }
        }
    }

    /**
     * برچسب قیمت قالب برای کارت‌ها — با احتساب تخفیف درصدی (فاز ۲۴۶)
     * فاز ۲۸۰ — ورودی mixed: اگر آیتم قالب از API/کش به‌صورت غیر آرایه‌ای
     * (مثلاً string) برگردد، TypeError کل صفحه بازار را نمی‌ترکاند.
     */
    public static function templatePriceLabel(mixed $tpl): string
    {
        $price = self::templateFinalPrice($tpl);

        if ($price === 0) {
            return 'رایگان';
        }

        return number_format($price).' تومان';
    }

    /* ===================================================================
     * تخفیف قالب‌ها — فاز ۲۴۶
     * قرارداد فعلی API بازار: فیلد «discount» درصدی است (نه مبلغ مطلق).
     * قیمت نهایی = price × (۱۰۰ − discount) ÷ ۱۰۰ — دقیقاً هم‌قرارداد با
     * اکسسور final_price مدل Template سرور بازار، تا مبلغِ نمایشیِ پنل با
     * مبلغِ واقعیِ درگاه (خرید با مبلغ نهایی) همیشه برابر باشد.
     * =================================================================== */

    /**
     * قیمت نهایی قالب (خرید عادی) با اعمال تخفیف درصدی
     * فاز ۲۸۰ — گارد ورودی: «Argument #1 ($tpl) must be of type array, string
     * given» بعد از حذف پکیج/بارگذاری مجدد بازار رخ می‌داد چون آیتم قالب
     * می‌توانست غیر آرایه‌ای باشد (پاسخ/کش خراب API بعد از cache:clear حذف).
     */
    public static function templateFinalPrice(mixed $tpl): int
    {
        if (! is_array($tpl)) {
            return 0;
        }

        $price = (int) ($tpl['price'] ?? 0);

        // سازگاری با ساختار قدیمی discount_price مطلق (اگر روزی API برگرداند):
        // فقط وقتی معتبر است که > ۰ و < قیمت اصلی باشد (صفر = بدون تخفیف)
        $discountPrice = $tpl['discount_price'] ?? null;
        if (is_numeric($discountPrice) && (int) $discountPrice > 0 && (int) $discountPrice < $price) {
            return (int) $discountPrice;
        }

        // تخفیف درصدی — قرارداد فعلی API بازار
        $discount = (int) ($tpl['discount'] ?? 0);

        if ($discount <= 0) {
            return $price;
        }

        // تخفیف کامل (۱۰۰٪) = رایگان — مطابق final_price <= 0 سرور بازار
        if ($discount >= 100) {
            return 0;
        }

        return (int) max(0, round($price * (100 - $discount) / 100));
    }

    /** درصد تخفیف فعال قالب (۰ = بدون تخفیف نمایشی) — فاز ۲۸۰: ورودی mixed امن */
    public static function templateDiscountPercent(mixed $tpl): int
    {
        if (! is_array($tpl)) {
            return 0;
        }

        $price = (int) ($tpl['price'] ?? 0);

        if ($price <= 0) {
            return 0;
        }

        $discountPrice = $tpl['discount_price'] ?? null;
        if (is_numeric($discountPrice) && (int) $discountPrice > 0 && (int) $discountPrice < $price) {
            return (int) round((1 - ((int) $discountPrice / $price)) * 100);
        }

        $discount = (int) ($tpl['discount'] ?? 0);

        return ($discount > 0 && $discount < 100) ? $discount : 0;
    }

    /**
     * قیمت نهایی خرید اختصاصی قالب با اعمال درصد exclusive_discount
     * فاز ۲۸۰ — گارد ورودی mixed (نام آرایه‌ای از API/کش صفحه را نمی‌ترکاند)
     */
    public static function templateExclusiveFinalPrice(mixed $tpl): int
    {
        if (! is_array($tpl)) {
            return 0;
        }

        $price = (int) ($tpl['exclusive_price'] ?? 0);

        if ($price <= 0) {
            return 0;
        }

        $discount = (int) ($tpl['exclusive_discount'] ?? 0);

        if ($discount <= 0) {
            return $price;
        }

        if ($discount >= 100) {
            return 0;
        }

        return (int) max(0, round($price * (100 - $discount) / 100));
    }

    /**
     * آدرس معتبر پیش‌نمایش قالب (demo_url) — فقط http/https، خالی → null
     * فاز ۲۸۰ — گارد ورودی mixed
     */
    public static function templateDemoUrl(mixed $tpl): ?string
    {
        if (! is_array($tpl)) {
            return null;
        }

        $raw = $tpl['demo_url'] ?? null;

        if (! is_string($raw)) {
            return null;
        }

        $raw = trim($raw);

        if ($raw === '' || ! preg_match('#^https?://#i', $raw)) {
            return null;
        }

        return $raw;
    }

    public function loadPackages(): void
    {
        $this->apiError = null;
        $this->subscriptionLoaded = false;

        // فیوز فعال؟ → بدون تماس با API، سریع خطای قبلی را نشان بده
        if ($fuseMessage = $this->apiFuseError()) {
            $this->packages = [];
            $this->paginationMeta = [];
            $this->installedMap = [];
            $this->subscriptionSummary = null;
            $this->subscriptionLoaded = false;
            $this->apiError = $fuseMessage;

            return;
        }

        // فیلتر رایگان/پولی: API این فیلتر را نمی‌شناسد → همه صفحات جمع و سمت پنل فیلتر می‌شود
        if ($this->free !== '') {
            $this->loadPackagesWithPriceFilter();

            return;
        }

        // تعداد در صفحه از تنظیمات بازارچه (سرور بازار هم per_page می‌شناسد)
        $query = array_filter([
            'page' => $this->page,
            'search' => $this->search,
            'category' => $this->category,
            'sort' => $this->sort,
            'per_page' => MarketplaceSettings::itemsPerPage(),
        ], fn ($v) => $v !== '' && $v !== null);

        $cacheKey = 'packages.list.'.md5(json_encode($query));

        try {
            // فاز ۲۸۲ — خواندن پاکت با تشخیص خرابی + دور زدن کش خراب
            $data = $this->readMarketEnvelope($query, $cacheKey);

            // فاز ۲۷۰ — guard: اگر API یا کش string برگرداند (نه array) کرش نکند
            if (!is_array($data)) {
                Log::warning('PKG-API: listPackages returned non-array', ['type' => gettype($data)]);
                $data = [];
            }

            $packages = $data['data'] ?? $data['packages'] ?? [];
            $pagination = $data['meta'] ?? $data['pagination'] ?? [];

            // guard: packages باید array of arrays باشد
            if (!is_array($packages)) {
                $packages = [];
            }

            $packages = $this->enrichPackages($packages);

            // خلاصه اشتراک فعال پروژه (برای بنر صفحه ایندکس)
            $subscriptionSummary = $this->normalizeSubscriptionSummary($data['subscription_summary'] ?? null);

            // sync با جدول packages_cache (پورت syncCache قدیمی)
            $this->syncCache($packages);

            $this->syncInstalledState();

            // فاز ۲۹۵ — نسخهٔ لاغر برای props تا snapshot هر درخواست چند کیلوبایتی بماند
            $this->packages = array_map([self::class, 'slimPackageForSnapshot'], $packages);
            $this->paginationMeta = $pagination;
            $this->subscriptionSummary = $subscriptionSummary;
            $this->subscriptionLoaded = true;

            // آمار کارت‌ها از همین صفحه (حالت بدون فیلتر قیمت)
            $freeCount = collect($packages)->filter(fn ($p) => self::isEffectivelyFree($p))->count();
            $this->priceCounts = [
                'free' => $freeCount,
                'paid' => count($packages) - $freeCount,
                'total' => count($packages),
            ];
        } catch (RuntimeException $e) {
            $this->tripApiFuse($e->getMessage());
            $this->packages = [];
            $this->paginationMeta = [];
            $this->installedMap = [];
            $this->subscriptionSummary = null;
            $this->subscriptionLoaded = false;
            $this->apiError = $e->getMessage();
        }
    }

    /**
     * حالت فیلتر رایگان/پولی — همه‌ی صفحات API (با احترام به search/category/sort)
     * جمع شده، پکیج‌ها بر اساس وضعیت قیمت فیلتر و سپس سمت پنل صفحه‌بندی می‌شوند.
     * کشِ هر صفحه‌ی API جداگانه است، پس ناوبری‌های بعدی هزینه‌ی شبکه‌ای ندارند.
     */
    protected function loadPackagesWithPriceFilter(): void
    {
        // فیوز فعال؟ → بدون تماس با API، سریع خطای قبلی را نشان بده
        if ($fuseMessage = $this->apiFuseError()) {
            $this->packages = [];
            $this->paginationMeta = [];
            $this->installedMap = [];
            $this->subscriptionSummary = null;
            $this->priceCounts = ['free' => 0, 'paid' => 0, 'total' => 0];
            $this->apiError = $fuseMessage;

            return;
        }

        try {
            // تعداد در صفحه از تنظیمات بازارچه (صفحه‌بندی تجمیعی سمت پنل)
            $perPage = MarketplaceSettings::itemsPerPage();
            $allPackages = [];
            $subscriptionSummary = null;
            $page = 1;
            $lastPage = 1;

            do {
                $query = array_filter([
                    'page' => $page,
                    'search' => $this->search,
                    'category' => $this->category,
                    'sort' => $this->sort,
                ], fn ($v) => $v !== '' && $v !== null);

                $cacheKey = 'packages.list.'.md5(json_encode($query));

                // فاز ۲۸۲ — خواندن پاکت با تشخیص خرابی + دور زدن کش خراب
                $data = $this->readMarketEnvelope($query, $cacheKey);

                // فاز ۲۷۰ — guard
                if (!is_array($data)) { $data = []; }
                $packages = $data['data'] ?? $data['packages'] ?? [];
                if (!is_array($packages)) { $packages = []; }
                $pagination = $data['meta'] ?? $data['pagination'] ?? [];

                if ($subscriptionSummary === null) {
                    $subscriptionSummary = $data['subscription_summary'] ?? null;
                }

                $lastPage = (int) ($pagination['last_page'] ?? $pagination['lastPage'] ?? 1);
                $perPage = (int) ($pagination['per_page'] ?? $pagination['perPage'] ?? $perPage);
                if ($perPage < 1) {
                    $perPage = MarketplaceSettings::itemsPerPage();
                }

                $allPackages = array_merge($allPackages, $packages);
                $page++;
            } while ($page <= min($lastPage, self::MAX_AGGREGATE_PAGES) && ! empty($packages));

            // Enrique → غنی‌سازی (min_price / has_free_plan / اشتراک) مثل حالت عادی
            $allPackages = $this->enrichPackages($allPackages);

            // sync با جدول packages_cache مثل حالت عادی
            $this->syncCache($allPackages);

            // آمار کارت‌ها از کل نتایج تجمیع‌شده (قبل از فیلتر قیمت) — تا عددهای
            // کارت‌های آماری با تغییر فیلتر نپَرند و همیشه کل بازار را نشان بدهند
            $aggregateFreeCount = collect($allPackages)->filter(fn ($p) => self::isEffectivelyFree($p))->count();
            $this->priceCounts = [
                'free' => $aggregateFreeCount,
                'paid' => count($allPackages) - $aggregateFreeCount,
                'total' => count($allPackages),
            ];

            // فیلتر قیمت — تعریف «رایگان» (نیاز محصول): فقط پکیج‌هایی که
            // is_free = true دارند «کلاً رایگان»‌اند. پکیج‌هایی که فقط پلن رایگان
            // (مثل طرح رایگان یک‌ماهه) یا نصب با اشتراک دارند، جزو «پولی‌ها» می‌مانند.
            $freeWanted = $this->free === 'free';
            $allPackages = array_values(array_filter(
                $allPackages,
                fn (array $pkg) => self::isEffectivelyFree($pkg) === $freeWanted
            ));

            // صفحه‌بندی سمت پنل روی نتایج فیلترشده
            $total = count($allPackages);
            $syntheticLastPage = max(1, (int) ceil($total / $perPage));
            $this->page = min(max(1, $this->page), $syntheticLastPage);
            $offset = ($this->page - 1) * $perPage;

            $this->packages = array_map(
                [self::class, 'slimPackageForSnapshot'],
                array_slice($allPackages, $offset, $perPage)
            );
            $this->paginationMeta = [
                'current_page' => $this->page,
                'last_page' => $syntheticLastPage,
                'per_page' => $perPage,
                'total' => $total,
            ];

            $this->subscriptionSummary = $this->normalizeSubscriptionSummary($subscriptionSummary);
            $this->subscriptionLoaded = true;
            $this->syncInstalledState();
        } catch (RuntimeException $e) {
            $this->tripApiFuse($e->getMessage());
            $this->packages = [];
            $this->paginationMeta = [];
            $this->installedMap = [];
            $this->subscriptionSummary = null;
            $this->subscriptionLoaded = false;
            $this->priceCounts = ['free' => 0, 'paid' => 0, 'total' => 0];
            $this->apiError = $e->getMessage();
        }
    }

    /**
     * تشخیص «رایگان بودن» یک پکیج — فقط بر اساس is_free خود API (نیاز محصول):
     * is_free = true یعنی پکیج «کلاً رایگان» است → جزو «رایگان‌ها».
     * پکیج‌هایی که فقط یک پلن رایگان دارند (مثل طرح رایگان یک‌ماهه) یا با اشتراکِ فعال
     * پروژه قابل نصب‌اند، «کلاً رایگان» نیستند → جزو «پولی‌ها» نمایش داده می‌شوند.
     * (قانون قدیمی min_price=0 = رایگان حذف شد — باعث می‌شد پکیج‌های پولیِ دارای
     * پلن رایگانِ یک‌ماهه در فیلتر «رایگان» بیایند و فیلتر «پولی» خالی بماند.)
     * این متد مشترکِ فیلتر رایگان/پولی و شمارنده‌ی کارت آماری است تا هر دو با
     * نشانِ (badge) کارت‌ها که از is_free ساخته می‌شود هم‌خوان بماند.
     * فاز ۲۸۰ — گارد ورودی mixed (آیتم پکیجِ خراب از API/کش ⇒ غیر رایگان، نه کرش)
     */
    public static function isEffectivelyFree(mixed $pkg): bool
    {
        if (! is_array($pkg)) {
            return false;
        }

        return self::normalizeIsFree($pkg['is_free'] ?? null);
    }

    /**
     * نرمال‌سازی مقادیر is_free با هر شکلی که API بفرستد:
     * true / 1 / "1" / "true" / "yes" / "on" → رایگان
     * false / 0 / "0" / "false" / null / نبودن فیلد → رایگان نیست
     * (empty() خام، رشته‌ی "false" را هم رایگان می‌گرفت)
     */
    public static function normalizeIsFree(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_int($value) || is_float($value)) {
            return (int) $value === 1;
        }

        if (is_string($value)) {
            return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
        }

        return false;
    }

    /**
     * غنی‌سازی هر پکیج: min_price + has_free_plan + اصلاح اعتبار اشتراک (پورت دقیق قدیمی)
     *
     * فاز ۲۸۲ — ریشه‌کنی کارت خیالی «Illuminate\Support\Collection»:
     * قبلاً آیتمِ غیر آرایه‌ای (رشتهٔ «Illuminate\Support\Collection» ناشی از
     * __PHP_Incomplete_Class سرور بازار) به یک کارتِ ساختگی تبدیل می‌شد
     * (name=(string)$pkg / is_free=true) و کل صفحهٔ بازار خراب دیده می‌شد.
     * اکنون آیتم‌های غیر آرایه‌ای «حذف» می‌شوند (log برای ردیابی) — هیچ کارت
     * خیالی هرگز رندر نمی‌شود.
     */
    protected function enrichPackages(array $packages): array
    {
        $out = [];

        foreach ($packages as $pkg) {
            // آیتم خراب از API/کش ⇒ دور ریخته می‌شود (نه کارت ساختگی)
            if (! is_array($pkg)) {
                Log::warning('PKG-API: non-array package item dropped', [
                    'type' => get_debug_type($pkg),
                    'value' => is_scalar($pkg) ? Str::limit((string) $pkg, 120) : null,
                ]);

                continue;
            }

            $plans = $pkg['active_pricing_plans'] ?? $pkg['pricing_plans'] ?? $pkg['plans'] ?? [];

            // محاسبه قیمت نهایی هر پلن (با احتساب تخفیف)
            $planPrices = [];
            foreach ($plans as $plan) {
                $planPrices[] = self::planFinalPrice($plan);
            }

            // اگر هیچ پلنی نبود، از default_price استفاده کن
            if (empty($planPrices)) {
                $minPrice = (int) ($pkg['default_price'] ?? $pkg['price'] ?? 0);
            } else {
                $minPrice = min($planPrices);
            }

            // is_free فقط اگر خود API گفته باشه (با هر شکلی نرمال می‌شود تا نشان رایگان/فیلتر همیشه درست باشد)
            $pkg['is_free'] = self::normalizeIsFree($pkg['is_free'] ?? null);
            // has_free_plan: حداقل یک پلن رایگان
            $pkg['min_price'] = $minPrice;
            $pkg['plans'] = $plans;
            $pkg['has_free_plan'] = $minPrice === 0;

            // نمایش «کمتر از ۱ روز» به‌جای ۰ روز (با SubscriptionDisplay)
            if (! empty($pkg['subscription']['subscription_expires_at'])) {
                $pkg['subscription'] = SubscriptionDisplay::annotate($pkg['subscription'], 'subscription_expires_at');
                if (Carbon::parse($pkg['subscription']['subscription_expires_at'])->isPast()) {
                    $pkg['subscription']['is_free_with_subscription'] = false;
                }
            }

            $out[] = $pkg;
        }

        return $out;
    }

    /* ===================================================================
     * فاز ۲۸۲ — خواندن پاکت پاسخ بازار با «تشخیص پاکت خراب + دور زدن کش»
     *
     * باگ واقعی ریشه‌ای: سرور بازار (Task 105) پیلودِ حاوی Collection را در کشی
     * می‌نویسد که unserialize آن با allowed_classes=false انجام می‌شود ⇒ هنگام
     * خواندنِ کش، Collection به __PHP_Incomplete_Class تبدیل و json_encode آن
     * «{"__PHP_Incomplete_Class_Name":"..."}» تولید می‌کرد؛ نتیجه: «data»ی با
     * یک آیتمِ غیر آرایه‌ای (کارت خیالی Illuminate\Support\Collection).
     *
     * این هلپر آیتم‌های لیست را اعتبارسنجی می‌کند؛ اگر پاکت خراب بود، کشِ محلی
     * forget و «یک» واکشی مستقیم از سرور بازار انجام می‌شود (بازسازی تازهٔ سرور
     * همیشه سالم است). اگر تازه هم خراب بود، همان برمی‌گردد — گاردهای بالادستی
     * صفحه را تمیز نگه می‌دارند (لیست خالی/کم‌آیتم، نه کارت خیالی).
     * =================================================================== */

    /**
     * فاز ۲۸۳ — پارامتر $kind: پیش‌تر این هلپر همیشه listPackages را صدا می‌زد؛
     * loadTemplates هم از همان استفاده می‌کرد ⇒ تب قالب‌ها پاکتِ «پکیج‌ها» را
     * می‌گرفت و قالب واقعی هرگز رندر نمی‌شد (شکست CI در
     * MarketplaceSettingsTest::defaults_preserve_pre_phase99_behavior —
     * «قالب تست بازارچه» در پاسخ نبود و به‌جایش کارت پکیج در بخش قالب‌ها
     * نمایش داده می‌شد). اکنون هر تب اندپوینت خودش را می‌خواند.
     */
    protected function readMarketEnvelope(array $query, string $cacheKey, string $kind = 'packages'): array
    {
        $ttl = now()->addMinutes(config('packages.cache.list_ttl'));

        $fetch = $kind === 'templates'
            ? fn () => $this->api()->listTemplates($query)
            : fn () => $this->api()->listPackages($query);

        $data = Cache::remember($cacheKey, $ttl, $fetch);

        if (! is_array($data)) {
            return [];
        }

        $items = $data['data']
            ?? ($kind === 'templates' ? ($data['templates'] ?? []) : ($data['packages'] ?? []));

        if (self::envelopeItemsLookValid($items)) {
            return $data;
        }

        // پاکت خراب ⇒ کش محلی دور زده می‌شود و یک واکشی مستقیم انجام می‌گیرد
        Cache::forget($cacheKey);

        $data = $fetch();

        if (is_array($data)) {
            Cache::put($cacheKey, $data, $ttl);
        }

        return is_array($data) ? $data : [];
    }

    /** آیتم‌های پاکت باید آرایه‌هایی با slug متنی باشند (شکل واقعی پکیج/قالب سرور بازار) */
    protected static function envelopeItemsLookValid(mixed $items): bool
    {
        if (! is_array($items)) {
            return true; // نبودِ data ⇒ لیست خالی معتبر (گارد جداگانه دارد)
        }

        foreach ($items as $item) {
            if (! is_array($item) || ! isset($item['slug']) || ! is_string($item['slug']) || $item['slug'] === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * نرمال‌سازی خلاصه اشتراک (از loadPackages جدا شد تا در حالت فیلتر هم استفاده شود)
     * مقاوم‌سازی: اگر API پرچم has_active_subscription را نفرستاده بود ولی
     * expires_at آینده (یا روز باقی‌مانده‌ی مثبت) داشت، اشتراک «فعال» استنتاج می‌شود؛
     * اگر API پرچم را صریحاً فرستاده باشد، همان مقدار (فقط با اعتبارسنجی انقضا) معیار است.
     */
    protected function normalizeSubscriptionSummary(mixed $subscriptionSummary): ?array
    {
        if (! is_array($subscriptionSummary) || $subscriptionSummary === []) {
            return null;
        }

        $flag = $subscriptionSummary['has_active_subscription'] ?? null;

        if (! empty($subscriptionSummary['expires_at'])) {
            $exp = Carbon::parse($subscriptionSummary['expires_at']);
            // کلیدهای نمایشی «کمتر از ۱ روز» + «منقضی‌شده» برای بنر و حالت خالی
            $subscriptionSummary = SubscriptionDisplay::annotate($subscriptionSummary, 'expires_at');
            $subscriptionSummary['has_active_subscription'] =
                $flag === null ? $exp->isFuture() : (bool) $flag && $exp->isFuture();
        } elseif ($flag === null) {
            // نه expires_at داریم نه پرچم — فقط روز باقی‌مانده‌ی مثبت را می‌پذیریم
            $subscriptionSummary['has_active_subscription'] =
                (int) ($subscriptionSummary['days_remaining'] ?? 0) > 0;
        }

        return $subscriptionSummary;
    }

    /** نقشه‌ی نصب‌شده‌ها + خریدها + درحال‌نصب‌ها (از loadPackages جدا شد) */
    protected function syncInstalledState(): void
    {
        // دریافت ماژول‌های نصب‌شده برای مقایسه نسخه
        $this->installedMap = InstalledModule::pluck('version', 'slug')->toArray();
        $this->purchasedSlugs = PackagePurchase::query()
            ->where('status', PackagePurchase::STATUS_PAID)
            ->pluck('package_slug')
            ->all();

        // ماژول‌های در حال نصب/آپدیت (پورت pendingSlugs قدیمی)
        $pendingSlugs = [];
        $pendingModules = InstalledModule::where('status', InstalledModule::STATUS_UPDATING)
            ->where('updated_at', '>', now()->subMinutes(10))
            ->get();

        if ($pendingModules->isNotEmpty()) {
            $runningSlugs = ModuleInstallLog::whereIn('module_slug', $pendingModules->pluck('slug'))
                ->where('status', ModuleInstallLog::STATUS_RUNNING)
                ->where('created_at', '>', now()->subMinutes(10))
                ->pluck('module_slug')
                ->unique()
                ->flip()
                ->all();

            foreach ($pendingModules as $m) {
                $pendingSlugs[$m->slug] = isset($runningSlugs[$m->slug]) ? 'running' : 'queued';
            }
        }
        $this->pendingSlugs = $pendingSlugs;
    }

    /* ---------------- صفحه‌بندی سرور دست‌ساز (meta پاسخ API) ---------------- */

    public function gotoPage(int $page): void
    {
        $this->page = max(1, $page);
        $this->loadMarket();
    }

    public function nextPage(): void
    {
        $this->page++;
        $this->loadMarket();
    }

    public function previousPage(): void
    {
        $this->page = max(1, $this->page - 1);
        $this->loadMarket();
    }

    public function applyFilters(): void
    {
        $this->page = 1;
        $this->loadMarket();
    }

    /** تغییر سریع فیلتر قیمت از کارت‌های آماری/بخش فیلتر */
    public function setFreeFilter(string $value): void
    {
        $this->free = in_array($value, array_keys(self::$freeOptions), true) ? $value : '';
        $this->page = 1;
        $this->loadPackages();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->sort = '';
        $this->free = '';
        $this->page = 1;
        $this->loadPackages();
    }

    /* ---------------- نصب و پیشرفت ---------------- */

    /**
     * پس از صف‌شدن نصب: لیست رفرش + مودال نوار پیشرفت باز می‌شود.
     * کارت پکیج از همین لحظه «در حال نصب» است تا وضعیت صف مشخص شود (نصب/خطا).
     */
    public function refreshAfterInstall(?string $slug = null): void
    {
        $this->loadPackages();

        if ($slug !== null) {
            $this->progressKind = 'package';
            $this->progressSlug = $slug;
            $this->progressName = InstalledModule::where('slug', $slug)->value('name') ?: $slug;
            $this->pollProgress();
        }
    }

    /**
     * پس از صف‌شدن نصب قالب: لیست قالب‌ها رفرش + مودال پیشرفت بلوکه‌شده باز می‌شود.
     * (از تریت InteractsWithTemplates::dispatchTemplateInstall با method_exists صدا زده می‌شود —
     * الگوی afterInstallQueued؛ نصب قالب هم مثل پکیج کل صفحه را قفل می‌کند.)
     */
    public function refreshAfterTemplateInstall(?string $slug = null): void
    {
        if (method_exists($this, 'loadTemplates')) {
            $this->loadTemplates();
        }

        if ($slug !== null) {
            $this->progressKind = 'template';
            $this->progressSlug = $slug;
            $this->progressName = InstalledTheme::where('slug', $slug)->value('name') ?: $slug;
            $this->pollProgress();
        }
    }

    /* ---------------- قفل نصب همزمان (فقط یک نصب در هر لحظه) ---------------- */

    /** پیام استاندارد قفل نصب همزمان */
    public function installationLockMessage(): string
    {
        return 'یک نصب دیگر در جریان است؛ تا پایان آن امکان شروع نصب پکیج یا قالب دیگری وجود ندارد.';
    }

    /**
     * آیا نصب دیگری (پکیج/قالب/آپدیت — به‌جز همین slug) در جریان است؟
     * پنجرهٔ تازگی ۱۰ دقیقه‌ای (مثل syncInstalledState) — تا رکورد updating گیرکرده
     * (مثلاً کرش worker صف) قفل دائمی نسازد.
     */
    public function hasOtherInstallationInProgress(?string $exceptSlug = null): bool
    {
        $freshAfter = now()->subMinutes(10);

        $moduleBusy = InstalledModule::query()
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->where('updated_at', '>', $freshAfter)
            ->when($exceptSlug !== null, fn ($q) => $q->where('slug', '!=', $exceptSlug))
            ->exists();

        if ($moduleBusy) {
            return true;
        }

        return InstalledTheme::query()
            ->where('status', InstalledTheme::STATUS_UPDATING)
            ->where('updated_at', '>', $freshAfter)
            ->when($exceptSlug !== null, fn ($q) => $q->where('slug', '!=', $exceptSlug))
            ->exists();
    }

    /** آیا همین slug (پکیج یا قالب) الان در حال نصب است؟ */
    public function isSlugInstalling(string $slug): bool
    {
        $freshAfter = now()->subMinutes(10);

        return InstalledModule::query()
            ->where('slug', $slug)
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->where('updated_at', '>', $freshAfter)
            ->exists()
            || InstalledTheme::query()
                ->where('slug', $slug)
                ->where('status', InstalledTheme::STATUS_UPDATING)
                ->where('updated_at', '>', $freshAfter)
                ->exists();
    }

    /**
     * اگر نصبی در جریان باشد (حتی پس از رفرش صفحه یا بازگشت از درگاه)،
     * مودال پیشرفت دوباره باز می‌شود تا با رفرش نتوان از قفل نصب همزمان فرار کرد.
     */
    protected function resumeActiveInstall(): void
    {
        $freshAfter = now()->subMinutes(10);

        $module = InstalledModule::query()
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->where('updated_at', '>', $freshAfter)
            ->orderByDesc('updated_at')
            ->first();

        $theme = InstalledTheme::query()
            ->where('status', InstalledTheme::STATUS_UPDATING)
            ->where('updated_at', '>', $freshAfter)
            ->orderByDesc('updated_at')
            ->first();

        $picked = null;
        $kind = 'package';

        if ($module && $theme) {
            if ($theme->updated_at->gt($module->updated_at)) {
                $picked = $theme;
                $kind = 'template';
            } else {
                $picked = $module;
            }
        } elseif ($module) {
            $picked = $module;
        } elseif ($theme) {
            $picked = $theme;
            $kind = 'template';
        }

        if (! $picked) {
            return;
        }

        $this->progressKind = $kind;
        $this->progressSlug = $picked->slug;
        $this->progressName = $picked->name ?: $picked->slug;
        $this->pollProgress();
    }

    /**
     * polling وضعیت نصب‌های در جریان (پورت progress.js قدیمی)
     * وقتی نصب کامل/ناموفق شد، پیام نتیجه + رفرش لیست
     */
    public function refreshPending(): void
    {
        if (empty($this->pendingSlugs)) {
            return;
        }

        $watched = array_keys($this->pendingSlugs);
        $this->loadPackages();

        foreach ($watched as $slug) {
            if (isset($this->pendingSlugs[$slug])) {
                continue; // هنوز در جریان است
            }

            $module = InstalledModule::where('slug', $slug)->first();

            if ($module && $module->status === InstalledModule::STATUS_INSTALLED) {
                $this->dispatch('toast', message: 'نصب «'.($module->name ?: $slug).'» با موفقیت کامل شد.', type: 'success');

                // نیاز محصول — رفرش صفحه تا پکیج تازه‌نصب در منوی سایدبار بیاید
                $this->js('setTimeout(() => window.location.reload(), 1500)');
            } else {
                $lastError = ModuleInstallLog::where('module_slug', $slug)
                    ->where('status', ModuleInstallLog::STATUS_FAILED)
                    ->orderByDesc('created_at')
                    ->value('message');

                $this->dispatch('toast', message: 'نصب «'.$slug.'» ناموفق بود.'.($lastError ? ' ('.Str::limit($lastError, 120).')' : ''), type: 'error');
            }
        }
    }

    /* ---------------- polling مودال پیشرفت (پورت progress.js قدیمی) ---------------- */

    /**
     * هر ۲ ثانیه از blade با wire:poll صدا زده می‌شود (فقط وقتی مودال پیشرفت باز است).
     * وضعیت InstalledModule + آخرین لاگ → درصد و مرحله؛ پایان = toast + بستن مودال.
     * نصب قالب هم از همین مودال پیشرفت می‌رود (pollTemplateProgress).
     */
    public function pollProgress(): void
    {
        if (empty($this->progressSlug)) {
            return;
        }

        if ($this->progressKind === 'template') {
            $this->pollTemplateProgress();

            return;
        }

        $slug = $this->progressSlug;
        $module = InstalledModule::where('slug', $slug)->first();

        // فاز ۲۹۵ — رفع «قفل ابدی صفحه»: نصب/بروزرسانی که بیش از سقف بدون پیشرفت
        // مانده (job مرده روی هاست، قطع شبکه، کرش PHP) را خودکار failed می‌کنیم
        // تا مودال بلوکه‌شده همیشه بالاخره بسته شود و صفحه آزاد بماند.
        $staleMessage = $this->releaseStalePackageInstall($module);
        if ($staleMessage !== null) {
            $module = InstalledModule::where('slug', $slug)->first();
        }

        $lastLog = ModuleInstallLog::where('module_slug', $slug)->latest()->first();

        $status = $module?->status;
        $percent = 15;
        $stepIndex = 0; // دانلود
        $done = false;
        $failed = false;
        $message = 'در حال نصب — لطفاً صبر کنید…';

        // فاز ۲۹۵ — رکورد نصب و لاگ هر دو نیستند ⇒ نصبی در جریان نیست؛ مودال آزاد شود
        if ($module === null && $lastLog === null) {
            $failed = true;
            $percent = 100;
            $message = 'وضعیت نصب یافت نشد — مودال بسته شد؛ دوباره تلاش کنید.';
        } elseif ($module === null && $lastLog !== null
            && $lastLog->status === ModuleInstallLog::STATUS_RUNNING
            && $lastLog->created_at !== null
            && $lastLog->created_at->lt(now()->subMinutes(self::STALE_INSTALL_MINUTES))) {
            // فاز ۲۹۵ — رکورد پاک شده ولی لاگِ running کهنه مانده ⇒ لغو
            $failed = true;
            $percent = 100;
            $message = 'پیشرفت نصب بیش از '.self::STALE_INSTALL_MINUTES.' دقیقه متوقف ماند — نصب لغو شد؛ دوباره تلاش کنید.';
        }

        if ($lastLog) {
            if ($lastLog->status === ModuleInstallLog::STATUS_RUNNING) {
                $percent = max($percent, 55);
                $stepIndex = 2; // استخراج
            } elseif ($lastLog->status === ModuleInstallLog::STATUS_SUCCESS) {
                $percent = 100;
            } elseif ($lastLog->status === ModuleInstallLog::STATUS_FAILED) {
                $percent = 100;
                $failed = true;
                $message = $lastLog->message ?: 'خطا در نصب پکیج';
            }
        }

        if ($status === InstalledModule::STATUS_UPDATING) {
            // فاز ۲۹۵ — Updatingِ کهنه بالاتر با releaseStalePackageInstall خودکار failed شده است
            $percent = max($percent, 35);
        } elseif ($status === InstalledModule::STATUS_INSTALLED) {
            $percent = 100;
            $done = true;
        } elseif ($status === InstalledModule::STATUS_FAILED) {
            $percent = 100;
            $failed = true;
            $message = $module->last_error ?: $message;
        }

        if ($done) {
            $stepIndex = count(self::$progressSteps); // همه مراحل کامل
            $message = 'نصب با موفقیت کامل شد';
        }

        $this->progressState = [
            'percent' => $percent,
            'step' => $stepIndex,
            'status' => $failed ? 'failed' : ($done ? 'installed' : 'installing'),
            'message' => $message,
            'error' => $failed ? $message : null,
        ];

        if ($done || $failed) {
            $name = $this->progressName ?: $slug;

            $this->dispatch('toast', message: $done
                ? "نصب «{$name}» با موفقیت کامل شد."
                : "نصب «{$name}» ناموفق بود.".($failed && $message ? ' ('.Str::limit($message, 120).')' : ''),
                type: $done ? 'success' : 'error');

            /*
             * نیاز محصول — پس از نصب کامل، صفحه رفرش شود تا پکیج تازه‌نصب
             * در منوی «پکیج‌ها»ی سایدبار ظاهر شود (منو سمت سرور از InstalledModule
             * ساخته می‌شود و با Livewire آپدیت نمی‌شود). تأخیر کوتاه تا toast دیده شود.
             */
            if ($done) {
                $this->js('setTimeout(() => window.location.reload(), 1500)');
            }

            $this->progressSlug = null;
            $this->progressName = null;
            $this->progressState = [];
            $this->loadPackages();
        }
    }

    /**
     * polling پیشرفت نصب قالب (از همان مودال بلوکه‌شده)
     * نصب قالب لاگ مرحله‌ای ندارد (PackageInstallerService::installTemplate) —
     * وضعیت کلی InstalledTheme: updating → نصب جریان دارد | installed | failed.
     */
    protected function pollTemplateProgress(): void
    {
        $slug = $this->progressSlug;
        $theme = InstalledTheme::where('slug', $slug)->first();

        // فاز ۲۹۵ — رفع «قفل ابدی صفحه» برای قالب‌ها هم: updating کهنه ⇒ failed
        if ($theme && $theme->status === InstalledTheme::STATUS_UPDATING
            && $theme->updated_at !== null
            && $theme->updated_at->lt(now()->subMinutes(self::STALE_INSTALL_MINUTES))) {
            $theme->forceFill([
                'status' => InstalledTheme::STATUS_FAILED,
                'last_error' => $theme->last_error ?: ('نصب/بروزرسانی قالب بیش از '
                    .self::STALE_INSTALL_MINUTES.' دقیقه بدون پیشرفت ماند و به‌صورت خودکار لغو شد — دوباره تلاش کنید.'),
            ])->save();
            $theme->refresh();
        }

        $done = $theme !== null && $theme->status === InstalledTheme::STATUS_INSTALLED;
        $failed = $theme !== null && $theme->status === InstalledTheme::STATUS_FAILED;
        $errorMessage = $failed ? ($theme->last_error ?: 'خطا در نصب قالب') : null;

        $this->progressState = [
            'percent' => ($done || $failed) ? 100 : 55,
            'step' => $done ? count(self::$progressSteps) : 2, // استخراج (نمایشی)
            'status' => $failed ? 'failed' : ($done ? 'installed' : 'installing'),
            'message' => $errorMessage ?? 'در حال نصب قالب — لطفاً صبر کنید…',
            'error' => $errorMessage,
        ];

        if ($done || $failed) {
            $name = $this->progressName ?: $slug;

            $this->dispatch('toast', message: $done
                ? "نصب قالب «{$name}» با موفقیت کامل شد."
                : "نصب قالب «{$name}» ناموفق بود.".($errorMessage ? ' ('.Str::limit($errorMessage, 120).')' : ''),
                type: $done ? 'success' : 'error');

            $this->progressSlug = null;
            $this->progressName = null;
            $this->progressState = [];

            if (method_exists($this, 'loadTemplates')) {
                $this->loadTemplates();
            } else {
                $this->loadPackages();
            }
        }
    }

    /** بستن دستی نوار پیشرفت (بدون قطع polling وضعیت‌های دیگر — polling با خالی شدن progressSlug متوقف می‌شود) */
    public function dismissProgress(): void
    {
        $this->progressSlug = null;
        $this->progressName = null;
        $this->progressState = [];
    }

    /**
     * فاز ۲۹۵ — آزادسازی نصب/بروزرسانیِ «رهاشده» پکیج.
     *
     * ریشهٔ «مودال پیشرفت برای همیشه باز می‌ماند و کل صفحه قفل است» (زنده روی
     * هاست: اسمبل هوشمند روی percent 35 قفل): اگر job نصب/آپدیت روی هاست بمیرد
     * (کرش PHP، قطع شبکه، نبود worker)، رکورد InstalledModule برای همیشه روی
     * updating می‌ماند؛ resumeActiveInstall هم بعد از هر ورود دوباره مودال را
     * باز می‌کند. راهکار: بعد از سقف بدون پیشرفت (آخرین لاگ یا updated_at)،
     * رکورد را failed می‌کنیم + لاگ شفاف می‌نویسیم تا مودال با پیام خطا بسته شود.
     *
     * @return string|null پیام لغو در صورت آزادسازی، وگرنه null
     */
    protected function releaseStalePackageInstall(?InstalledModule $module): ?string
    {
        if ($module === null || $module->status !== InstalledModule::STATUS_UPDATING) {
            return null;
        }

        // مرجع پیشرفت: آخرین لاگ نصب (اگر هست) وگرنه زمان‌بروزرسانی خود رکورد
        $lastLogAt = ModuleInstallLog::where('module_slug', $module->slug)->max('created_at');
        $reference = $lastLogAt !== null ? Carbon::parse($lastLogAt) : $module->updated_at;

        if ($reference === null || $reference->gt(now()->subMinutes(self::STALE_INSTALL_MINUTES))) {
            return null; // هنوز تازه است — نصب احتمالاً در جریان است
        }

        $staleMessage = 'نصب/بروزرسانی «'.($module->name ?: $module->slug).'» بیش از '
            .self::STALE_INSTALL_MINUTES.' دقیقه بدون پیشرفت ماند و به‌صورت خودکار لغو شد — دوباره تلاش کنید.';

        $module->forceFill([
            'status' => InstalledModule::STATUS_FAILED,
            'last_error' => $module->last_error ?: $staleMessage,
        ])->save();

        ModuleInstallLog::create([
            'admin_id' => auth('adminPanel')->id(),
            'module_slug' => $module->slug,
            'module_name' => $module->name,
            'action' => ModuleInstallLog::ACTION_UPDATE,
            'status' => ModuleInstallLog::STATUS_FAILED,
            'message' => $staleMessage,
        ]);

        return $staleMessage;
    }

    /* ---------------- مودال جزئیات (جایگزین تک‌صفحه packages/{slug}) ---------------- */

    /**
     * باز کردن مودال جزئیات — دقیقاً مثل مودال پنل قدیمی (modal.js):
     * جزئیات کامل + گالری + توضیحات + تاریخچه نسخه + پیش‌نیاز + وضعیت نصب + لاگ‌ها + پلن‌ها
     */
    public function openDetail(string $slug): void
    {
        auth('adminPanel')->user()?->can('packages.index') ?: abort(403);

        $this->detailOpen = true;
        $this->detailLoading = true;
        $this->detailError = null;
        $this->detail = null;
        $this->detailLogs = [];
        $this->detailWarning = null;
        $this->detailMode = 'paid';
        $this->detailLicense = [];
        $this->detailPlanId = null;
        $this->detailConfirmingUninstall = false;

        try {
            $cacheKey = 'packages.detail.'.$slug;

            $data = Cache::remember($cacheKey, now()->addMinutes(config('packages.cache.detail_ttl')), function () use ($slug) {
                return $this->api()->getPackage($slug);
            });

            $package = $data['data'] ?? $data;

            // نرمال‌سازی is_free (هر شکلی از API → بولین تمیز برای نشان «رایگان» مودال)
            $package['is_free'] = self::normalizeIsFree($package['is_free'] ?? null);

            // اصلاح اعتبار اشتراک (به دلیل کش شدن detail — پورت show قدیمی)
            // کلیدهای نمایشی «کمتر از ۱ روز» با SubscriptionDisplay
            if (! empty($package['subscription']['subscription_expires_at'])) {
                $package['subscription'] = SubscriptionDisplay::annotate($package['subscription'], 'subscription_expires_at');
                if (Carbon::parse($package['subscription']['subscription_expires_at'])->isPast()) {
                    $package['subscription']['is_free_with_subscription'] = false;
                }
            }

            // خرید قبلی معتبر؟ (پورت purchased قدیمی)
            // علاوه بر رکورد محلی، پرچم is_purchased سرور بازار هم ملاک است —
            // خریدِ انجام‌شده مستقیم روی سایت بازار رکورد محلی ندارد ولی معتبر است.
            $package['purchased'] = (bool) ($package['is_purchased'] ?? false)
                || PackagePurchase::where('package_slug', $slug)
                    ->where('status', PackagePurchase::STATUS_PAID)
                    ->whereNotNull('license_key')
                    ->exists();

            // اطلاعات نصب محلی
            $installed = InstalledModule::where('slug', $slug)->first();
            $activeVersions = $package['active_versions'] ?? [];

            if (! empty($activeVersions)) {
                usort($activeVersions, fn ($a, $b) => version_compare($b['version'], $a['version']));
                $latestVersion = $activeVersions[0]['version'];
            } else {
                $latestVersion = $package['latest_version']['version'] ?? $package['version'] ?? '';
            }

            $package['installed'] = $installed ? [
                'version' => $installed->version,
                'status' => $installed->status,
                'is_active' => $installed->is_active,
                'is_expired' => $installed->isExpired(),
                'license_expires_at' => $installed->license_expires_at?->toDateTimeString(),
                'license_expires_human' => $this->jexpiry($installed->license_expires_at?->toDateTimeString()),
                'last_error' => $installed->last_error,
            ] : null;
            $package['latestVersion'] = $latestVersion;
            $package['has_update'] = $installed && $latestVersion !== ''
                && version_compare($latestVersion, (string) $installed->version, '>');

            // لاگ‌های اخیر (پورت show قدیمی)
            $this->detailLogs = ModuleInstallLog::where('module_slug', $slug)
                ->latest()
                ->limit(10)
                ->get()
                ->map(fn ($log) => [
                    'id' => $log->id,
                    'action' => $log->action,
                    'from_version' => $log->from_version,
                    'to_version' => $log->to_version,
                    'status' => $log->status,
                    'message' => $log->message,
                    'created_at' => $log->created_at->diffForHumans(),
                ])
                ->all();

            // فاز ۲۹۵ — متن‌های سنگین مودال برش می‌خورند تا POST بعدی هم سبک بماند
            $this->detail = self::slimDetailForSnapshot($package);

            // پلن پیش‌فرض: ارزان‌ترین (پورت modal.js قدیمی)
            $plans = $package['active_pricing_plans'] ?? $package['pricing_plans'] ?? $package['plans'] ?? [];
            $this->detailPlanId = self::cheapestPlanId($plans);

            // وضعیت خرید/اشتراک (پورت checkModalLicense/applyModalSubscriptionMode قدیمی)
            $subscription = $package['subscription'] ?? null;

            if (! $installed && ($subscription['is_free_with_subscription'] ?? false)) {
                $this->detailMode = 'subscription';
            } else {
                $state = $this->checkPurchaseState($slug);

                if (($state['mode'] ?? 'paid') === 'license') {
                    $this->detailMode = 'license';
                    $this->detailLicense = [
                        'expires_at_jalali' => $state['expires_at_jalali'] ?? null,
                        'days_remaining' => $state['days_remaining'] ?? null,
                        'license_key' => $state['license_key'] ?? null,
                    ];
                } else {
                    $this->detailMode = 'paid';
                    $this->detailWarning = $state['warning'] ?? null;
                }
            }
        } catch (RuntimeException $e) {
            $this->detailError = $e->getMessage();
        } catch (\Throwable $e) {
            report($e);
            $this->detailError = 'خطا در دریافت اطلاعات پکیج.';
        } finally {
            $this->detailLoading = false;
        }
    }

    public function closeDetail(): void
    {
        $this->detailOpen = false;
        $this->detailConfirmingUninstall = false;
        $this->detailLicense = [];
        $this->installError = null;
    }

    /** انتخاب پلن داخل مودال (پورت کلیک روی pkg-plan-card قدیمی) */
    public function setDetailPlan(int $planId): void
    {
        $this->detailPlanId = $planId;
        $this->detailWarning = null;
        $this->installError = null;
    }

    /**
     * دکمه‌ی نصب داخل مودال جزئیات — مسیر همان confirmInstall مودال تأیید است؛
     * بعد از موفقیت مودال جزئیات بسته و مودال پیشرفت باز می‌شود.
     */
    public function installFromDetail(): void
    {
        if (empty($this->detail['slug'])) {
            return;
        }

        $slug = $this->detail['slug'];

        // جلوگیری از نصب تکراری وقتی در حال نصب است
        $installed = InstalledModule::where('slug', $slug)->first();
        if ($installed && $installed->status === InstalledModule::STATUS_UPDATING) {
            $this->dispatch('toast', message: 'نصب این پکیج همچنان در جریان است.', type: 'error');

            return;
        }

        // رفع «نصب پکیج مستقل بدون هیچ پیغامی شکست می‌خورد»:
        // خطا به‌جای فقط یک toast گذرا، داخل مودال (installError) هم نمایش
        // داده می‌شود و مودال باز می‌ماند تا کاربر متن واقعیِ سرور (مثلاً
        // «این طرح فقط یک‌بار قابل خریداری است») را ببیند و پلن دیگری انتخاب کند.
        $this->installError = null;

        match ($this->detailMode) {
            'subscription' => $this->startInstall($slug, null, true, false),
            'license' => $this->startInstall($slug, null, false, true),
            default => $this->startInstall($slug, $this->detailPlanId),
        };

        if (filled($this->lastInstallError ?? null)) {
            $this->installError = $this->lastInstallError;
        }

        /*
         * اگر نصب آغاز شده باشد (رکورد updating ساخته شده) یا مسیر پرداخت فعال باشد،
         * مودال بسته می‌شود و مودال پیشرفت/درگاه جای آن را می‌گیرد؛ اگر خطا رخ داده
         * باشد مودال باز می‌ماند تا پیام خطا دیده شود.
         */
        $pending = InstalledModule::where('slug', $slug)
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->exists();

        if ($pending || $this->detailMode !== 'paid') {
            $this->closeDetail();
        }
    }

    /** آپدیت از داخل مودال جزئیات (پورت modal-btn-update قدیمی) */
    public function updateFromDetail(): void
    {
        if (empty($this->detail['slug'])) {
            return;
        }

        $slug = $this->detail['slug'];

        $installed = InstalledModule::where('slug', $slug)->first();

        if (! $installed) {
            $this->dispatch('toast', message: 'ماژول نصب نشده است.', type: 'error');

            return;
        }

        if ($installed->status === InstalledModule::STATUS_UPDATING) {
            $this->dispatch('toast', message: 'آپدیت قبلی همچنان در حال اجراست.', type: 'error');

            return;
        }

        // گیت نصب/به‌روزرسانی: آپدیت هم از سرور بازار دانلود می‌شود ⇒ زیرمجموعهٔ allow_install
        if (! MarketplaceSettings::marketEnabled() || ! MarketplaceSettings::allowInstall()) {
            $this->dispatch('toast', message: MarketplaceSettings::installDisabledMessage(), type: 'error');

            return;
        }

        // قفل نصب همزمان: اگر نصب دیگری (پکیج/قالب) در جریان است، آپدیت شروع نشود
        if ($this->hasOtherInstallationInProgress($slug)) {
            $this->dispatch('toast', message: $this->installationLockMessage(), type: 'error');

            return;
        }

        if ($installed->isExpired()) {
            /*
             * فاز ۲۹۷ — رفع «لایسنس تموم شده ولی من تازه لایسنس خریدم»:
             * تاریخِ آینه‌ایِ محلی (license_expires_at) فقط بعد از چک آنلاین موفق
             * تازه می‌شود؛ کاربری که در بازار تمدید/خرید تازه کرده، تا چک بعدی
             * (۲۴ ساعت) با تاریخِ کهنه اینجا قفل می‌شد. کلیدِ خریدشدهٔ تازه از
             * سرور گرفته و رکورد محلی همگام می‌شود؛ اگر واقعاً خرید معتبری نیست،
             * همان پیغام قبلی.
             */
            $this->resyncLicenseFromMarket($installed);
            $installed->refresh();

            if ($installed->isExpired()) {
                $this->dispatch('toast', message: 'لایسنس ماژول منقضی شده است. ابتدا آن را تمدید کنید.', type: 'error');

                return;
            }
        }

        // آپدیت هم از لحظه‌ی درخواست «در حال نصب» نمایش داده شود
        $this->markUpdatingBeforeDispatch($slug);

        UpdatePackageJob::dispatch($slug, auth('adminPanel')->id());

        $this->closeDetail();
        $this->refreshAfterInstall($slug);
    }

    /** فعال/غیرفعال از داخل مودال (پورت modal-btn-toggle قدیمی) */
    public function toggleFromDetail(): void
    {
        if (empty($this->detail['slug'])) {
            return;
        }

        $slug = $this->detail['slug'];

        try {
            $installed = app(PackageInstallerService::class)->toggleActivation($slug);

            $this->dispatch('toast', message: $installed->is_active ? 'ماژول فعال شد.' : 'ماژول غیرفعال شد.', type: 'success');
            $this->openDetail($slug); // رفرش داده‌های مودال
        } catch (\Throwable $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    /** تأیید دو مرحله‌ای حذف داخل مودال (پورت Swal confirm قدیمی) */
    public function confirmDetailUninstall(): void
    {
        $this->detailConfirmingUninstall = true;
    }

    public function cancelDetailUninstall(): void
    {
        $this->detailConfirmingUninstall = false;
    }

    public function uninstallFromDetail(): void
    {
        if (empty($this->detail['slug'])) {
            return;
        }

        $slug = $this->detail['slug'];
        $this->detailConfirmingUninstall = false;

        // گیت حذف (گارد سروری، نه فقط UI)
        if (! MarketplaceSettings::marketEnabled() || ! MarketplaceSettings::allowUninstall()) {
            $this->dispatch('toast', message: MarketplaceSettings::uninstallDisabledMessage(), type: 'error');

            return;
        }

        try {
            app(PackageInstallerService::class)->uninstall($slug, auth('adminPanel')->id());

            $this->dispatch('toast', message: 'ماژول با موفقیت حذف شد.', type: 'success');
            $this->closeDetail();
            $this->loadPackages();
        } catch (\Throwable $e) {
            $this->dispatch('toast', message: 'حذف ناموفق بود: '.$e->getMessage(), type: 'error');
        }
    }

    /* ---------------- کمکی‌های پلن‌ها (پورت index.js قدیمی) ---------------- */

    /** فاز ۲۸۰ — گارد ورودی mixed (پلن‌های خوانده‌شده از API هم می‌توانند خراب باشند) */
    public static function planFinalPrice(mixed $plan): int
    {
        if (! is_array($plan)) {
            return 0;
        }

        $price = (int) ($plan['price'] ?? 0);

        /*
         * تخفیف مطلق پلن — هم‌قرارداد با PackagePricingPlan سرور بازار:
         * discount_price فقط وقتی معتبر است که > ۰ و < قیمت اصلی باشد
         * (صفر = «بدون تخفیف»، نه «رایگان» — وگرنه طرحِ پولی با
         * discount_price=۰ اشتباهی ۰ تومان/رایگان نمایش داده می‌شد).
         */
        $discountPrice = $plan['discount_price'] ?? null;
        if (is_numeric($discountPrice) && (int) $discountPrice > 0 && (int) $discountPrice < $price) {
            return (int) $discountPrice;
        }

        return $price;
    }

    /** فاز ۲۸۰ — گارد ورودی mixed */
    public static function planDurationLabel(mixed $plan): string
    {
        if (! is_array($plan)) {
            return '';
        }

        $months = (int) ($plan['duration_months'] ?? 0);
        if ($months === 0) {
            return 'نامحدود';
        }
        if ($months < 12) {
            return "{$months} ماه";
        }
        $years = $months / 12;

        return ($years === floor($years) ? floor($years) : $years).' سال';
    }

    /**
     * ارزان‌ترین پلن (برای انتخاب پیش‌فرض مودال تأیید نصب)
     * فاز ۲۸۰ — گارد ورودی mixed + نادیده‌گرفتن پلن‌های غیر آرایه‌ای
     */
    public static function cheapestPlanId(mixed $plans): ?int
    {
        if (! is_array($plans) || $plans === []) {
            return null;
        }

        $cheapest = null;

        foreach ($plans as $plan) {
            if (! is_array($plan)) {
                continue;
            }

            if ($cheapest === null || self::planFinalPrice($plan) < self::planFinalPrice($cheapest)) {
                $cheapest = $plan;
            }
        }

        return $cheapest ? (int) ($cheapest['id'] ?? 0) ?: null : null;
    }

    /**
     * وضعیت آپدیت هر پکیج — برای دکمه «آپدیت» کارت (پورت hasUpdate قدیمی)
     * فاز ۲۸۰ — گارد ورودی mixed برای $pkg
     */
    public function hasUpdate(string $slug, mixed $pkg, $installedVersion): bool
    {
        if ($installedVersion === null || ! is_array($pkg)) {
            return false;
        }

        $latest = $pkg['latest_version']['version'] ?? ($pkg['version'] ?? '');

        return $latest !== '' && version_compare($latest, (string) $installedVersion, '>');
    }

    /** برچسب جلالی تاریخ انقضا برای مودال لایسنس/اشتراک */
    public static function jexpiry(?string $date): ?string
    {
        if (empty($date)) {
            return null;
        }

        try {
            return jdate(Carbon::parse($date))->format('Y/m/d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    /* ---------------- بررسی آپدیت همه ماژول‌ها (پورت checkUpdates قدیمی) ---------------- */

    public function checkUpdates(): void
    {
        auth('adminPanel')->user()?->can('packages.index') ?: abort(403);

        $modules = InstalledModule::all();
        $updates = [];

        foreach ($modules as $module) {
            try {
                $result = $this->api()->checkUpdate($module->slug, $module->version);
                if ($result['has_update'] ?? false) {
                    $updates[] = [
                        'slug' => $module->slug,
                        'name' => $module->name,
                        'current' => $module->version,
                        'latest' => $result['latest_version'],
                        // فاز ۲۹۵ — چنج‌لاگ سنگین را به props نمی‌بریم (کنترل حجم snapshot)
                        'changelog' => Str::limit((string) ($result['changelog'] ?? ''), 2000),
                    ];
                }
            } catch (\Exception $e) {
                Log::warning("Update check failed for {$module->slug}: ".$e->getMessage());
            }
        }

        $this->updateResults = $updates;

        if (empty($updates)) {
            $this->dispatch('toast', message: 'همه چیز به‌روز است — هیچ آپدیتی برای ماژول‌های نصب‌شده موجود نیست.', type: 'success');
        } else {
            $this->dispatch('toast', message: count($updates).' بروزرسانی برای ماژول‌های نصب‌شده یافت شد.', type: 'info');
        }
    }

    /* ---------------- Private Helpers (پورت syncCache قدیمی) ---------------- */

    private function syncCache(array $packages): void
    {
        // هر پکیج جداگانه ذخیره می‌شود تا یک رکورد خراب (مثلاً descriptionِ
        // HTMLِ چندصدکیلوبایتی که خطای ۱۴۰۶ می‌دهد) کل کش را در تراکنشِ واحد
        // رول‌بک نکند. پیام خطا هم «استریل» لاگ می‌شود (بدون بدنهٔ SQL و bindingها)
        // تا سند HTML چندخطی دیگر laravel.log را منفجر نکند.
        foreach ($packages as $pkg) {
            // فاز ۲۸۲ — رکورد خراب/فاقد slug هرگز نوشته نمی‌شود (ریشهٔ هشدار
            // «Undefined array key slug» بعد از حذف پکیج)
            if (! is_array($pkg) || ! isset($pkg['slug']) || ! is_string($pkg['slug']) || $pkg['slug'] === '') {
                continue;
            }

            try {
                PackageCache::updateOrCreate(
                    ['slug' => $pkg['slug']],
                    [
                        'name' => $pkg['name'] ?? $pkg['slug'],
                        'description' => $pkg['description'] ?? null,
                        'latest_version' => ($pkg['latest_version']['version'] ?? $pkg['version'] ?? ''),
                        'author' => $pkg['author'] ?? null,
                        'category' => $pkg['category'] ?? null,
                        'thumbnail' => $pkg['thumbnail'] ?? null,
                        'price' => $pkg['price'] ?? 0,
                        'is_free' => $pkg['is_free'] ?? false,
                        'meta' => $pkg,
                        'versions' => $pkg['versions'] ?? null,
                        'fetched_at' => now(),
                    ]
                );
            } catch (\Throwable $e) {
                Log::warning('Packages cache row sync failed', [
                    'slug' => $pkg['slug'] ?? null,
                    'error' => Str::limit(preg_replace('/\s*\(Connection:.*$/s', '', (string) $e->getMessage()), 300),
                ]);
            }
        }
    }

    /* ===================================================================
     * فاز ۲۹۵ — کنترل حجم snapshot لایووایر (رفع «صفحه دوم پکیج نمی‌رود»)
     *
     * ریشهٔ خطای ERR_CONNECTION_RESET هنگام صفحه‌بندی بازار: پاسخ سرور بازار
     * برای «یک» پکیج می‌تواند descriptionِ ~۶۴KB (HTML کامل معرفی) داشته باشد؛
     * با ۱۲ پکیج در هر صفحه، snapshot هر درخواست لایووایر تا ~۴۲۰KB می‌رسید و
     * هر POST به /livewire/update این بدنهٔ بزرگ را می‌برد — WAF سرور
     * (BitNinja) و شبکهٔ داخلی ایران چنین آپلودی را به‌صورت متناوب RESET می‌کنند
     * (رفتار مشاهده‌شده: «صفحه دوم نمی‌رود / گاهی باید چند بار رفرش کنم»).
     *
     * کارت‌های بازار فقط short_description (و در نبودش برشِ کوتاهِ description)
     * را نشان می‌دهند و مودال جزئیات دیتای خودش را مستقیم از packages.detail
     * می‌خواند — پس دیتای سنگین پیش از ورود به props حذف/برش می‌شود تا هر POST
     * چند کیلوبایتی بماند و هیچ میانه‌رویِ شبکه‌ای آن را نَبُرد.
     * =================================================================== */

    /** سقف طول description در props ویو (کارت‌ها همین برش کوتاه را نشان می‌دهند) */
    protected const SNAPSHOT_DESC_LIMIT = 300;

    /** سقف متن‌های توضیحی مودال جزئیات — ۱۲ هزار کاراکتر = چند صفحهٔ کامل متن */
    protected const SNAPSHOT_DETAIL_TEXT_LIMIT = 12000;

    /** کلیدهای سنگینی که در کارت‌ها استفاده نمی‌شوند (مودال جزئیات دیتای خودش را جدا می‌خواند) */
    protected static array $snapshotHeavyKeys = [
        'long_description', 'content', 'readme', 'docs', 'changelog',
        'plans', 'active_pricing_plans', 'pricing_plans',
        'versions', 'features', 'faq', 'screenshots', 'gallery', 'images', 'meta',
    ];

    /** لاغرسازی یک آیتم پکیج برای props ویو (enrich/syncCache/آمار قبل از این صدا زده می‌شوند) */
    public static function slimPackageForSnapshot(mixed $pkg): mixed
    {
        return self::slimItemForSnapshot($pkg);
    }

    /** لاغرسازی یک آیتم قالب برای props ویو (templateFinalPrice به فیلدهای سبک قیمت وابسته است) */
    public static function slimTemplateForSnapshot(mixed $tpl): mixed
    {
        return self::slimItemForSnapshot($tpl);
    }

    protected static function slimItemForSnapshot(mixed $item): mixed
    {
        if (! is_array($item)) {
            return $item;
        }

        foreach (['description', 'short_description', 'meta_description'] as $key) {
            if (isset($item[$key]) && is_string($item[$key]) && mb_strlen($item[$key]) > self::SNAPSHOT_DESC_LIMIT) {
                $item[$key] = Str::limit(strip_tags($item[$key]), self::SNAPSHOT_DESC_LIMIT, '…');
            }
        }

        foreach (self::$snapshotHeavyKeys as $key) {
            unset($item[$key]);
        }

        // چنج‌لاگ داخل latest_version هم می‌تواند سنگین شود — کارت فقط نسخه/تاریخ می‌خواهد
        if (isset($item['latest_version']) && is_array($item['latest_version'])) {
            $item['latest_version'] = array_intersect_key(
                $item['latest_version'],
                ['version' => true, 'released_at' => true, 'critical' => true, 'is_critical' => true]
            );
        }

        return $item;
    }

    /**
     * لاغرسازی دیتای مودال جزئیات (پکیج/قالب) — فاز ۲۹۵.
     *
     * مودال جزئیات long_descriptionِ ~۶۴KB را کامل نشان می‌دهد؛ با باز شدن مودال،
     * POSTهای بعدی لایووایر دوباره چند صد کیلوبایتی می‌شدند (همان ریشهٔ RESET).
     * متن‌های توضیحی تا سقف سخاوتمندانه‌ای برش می‌خورند (۱۲ هزار کاراکتر —
     * معادل چند صفحهٔ کامل متن) و تاریخچهٔ نسخه‌ها به ۱۰ نسخهٔ آخر محدود می‌شود.
     *
     * مهم ۱ (مودال بهم‌ریختهٔ بازار): توضیحاتِ پکیج/قالب HTMLِ کامل است و برشِ خامِ
     * آن (Str::limit) تگ‌ها را «وسط تگ» می‌بُرد؛ تگِ بازِ بقیهٔ مودال (وضعیت نصب،
     * لاگ‌ها، فوتر) را قورت می‌داد و چیدمان مودال کاملاً به‌هم می‌ریخت. برش از
     * truncate_package_html می‌گذرد تا HTML خروجی همیشه متعادل بماند.
     *
     * مهم ۲ (فوتر نابودشدهٔ صفحهٔ معرفی پکیج): متنِ کاملِ توضیحات «خارج از
     * اسنپ‌شات» در کشِ سرور ذخیره می‌شود (packages.detail.desc.*) و Blade موقع
     * رندر از کش می‌خواند؛ یعنی مودال کل صفحهٔ معرفی — حتی انتهای آن — را کامل
     * نشان می‌دهد ولی POSTهای لایووایر همچنان سبک می‌مانند.
     */
    public static function slimDetailForSnapshot(mixed $package, string $kind = 'package'): mixed
    {
        if (! is_array($package)) {
            return $package;
        }

        $slug = is_scalar($package['slug'] ?? null) ? trim((string) $package['slug']) : '';
        $descKey = ($slug !== '') ? 'packages.detail.desc.'.$kind.'.'.$slug : null;

        // توضیحاتِ HTML کامل — برشِ آگاه به تگ (بستن خودکار تگ‌های بازمانده)
        foreach (['long_description', 'description', 'content'] as $key) {
            if (isset($package[$key]) && is_string($package[$key]) && mb_strlen($package[$key]) > self::SNAPSHOT_DETAIL_TEXT_LIMIT) {
                // متن کامل → کشِ سمت سرور (خارج از اسنپ‌شات؛ Blade از همین کلید می‌خواند)
                if ($descKey !== null) {
                    Cache::put($descKey.'.'.$key, $package[$key], now()->addHours(6));
                }
                // نسخهٔ داخل اسنپ‌شات → برشِ متعادل (fallback وقتی کش منقضی شد)
                $package[$key] = truncate_package_html($package[$key], self::SNAPSHOT_DETAIL_TEXT_LIMIT);
            }
        }

        // requirements معمولاً آرایه است؛ اگر رشتهٔ طولانی بیاید برش سادهٔ متن کافی است
        if (isset($package['requirements']) && is_string($package['requirements']) && mb_strlen($package['requirements']) > self::SNAPSHOT_DETAIL_TEXT_LIMIT) {
            $package['requirements'] = Str::limit($package['requirements'], self::SNAPSHOT_DETAIL_TEXT_LIMIT, '…');
        }

        // چنج‌لاگ طبق قرارداد API آرایه است (نسخه => تغییرات)؛ هر شکلی که بیاید مهار می‌شود
        if (isset($package['changelog']) && is_array($package['changelog'])) {
            if (count($package['changelog']) > 10) {
                $package['changelog'] = array_slice($package['changelog'], 0, 10, true);
            }

            foreach ($package['changelog'] as $ver => $changes) {
                if (is_array($changes) && count($changes) > 10) {
                    $package['changelog'][$ver] = array_slice($changes, 0, 10);
                }
            }
        } elseif (isset($package['changelog']) && is_string($package['changelog']) && mb_strlen($package['changelog']) > 4000) {
            $package['changelog'] = truncate_package_html($package['changelog'], 4000);
        }

        foreach (['versions', 'active_versions'] as $key) {
            if (isset($package[$key]) && is_array($package[$key]) && count($package[$key]) > 10) {
                $package[$key] = array_slice($package[$key], 0, 10);
            }
        }

        return $package;
    }

    /* ---------------- ابزار ویو ---------------- */

    /** فاز ۲۸۰ — گارد ورودی mixed */
    public static function priceLabel(mixed $pkg): string
    {
        if (! is_array($pkg)) {
            return '';
        }

        if (! empty($pkg['is_free'])) {
            return 'رایگان';
        }

        return number_format($pkg['min_price'] ?? 0).' تومان';
    }

    public function render()
    {
        /*
         * گیت کلید اصلی بازارچه: با خاموشی packages_market_enabled،
         * به‌جای لیست بازار، ویوی پیام تمیز «بازارچه از تنظیمات غیرفعال شده است»
         * رندر می‌شود (نه کرش/۴۰۳ — خودِ کلید تصمیم می‌گیرد).
         */
        if (! MarketplaceSettings::marketEnabled()) {
            return view('admin-panel::livewire.admin.packages.disabled')
                ->layout('admin-panel::layout');
        }

        return view('admin-panel::livewire.admin.packages.index')
            ->layout('admin-panel::layout');
    }
}
