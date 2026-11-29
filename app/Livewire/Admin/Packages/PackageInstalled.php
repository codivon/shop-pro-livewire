<?php

namespace App\Livewire\Admin\Packages;

use App\Jobs\UpdatePackageJob;
use App\Livewire\Admin\Packages\Concerns\InteractsWithPackages;
use App\Models\InstalledModule;
use App\Models\InstalledTheme;
use App\Models\PackagePurchase;
use App\Services\ModuleRecoveryService;
use App\Services\PackageApiService;
use App\Services\PackageInstallerService;
use App\Services\PackageSubscriptionService;
use App\Support\MarketplaceSettings;
use App\Support\PackageMedia;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

#[Title('ماژول‌های نصب‌شده')]
class PackageInstalled extends Component
{
    use InteractsWithPackages;
    use WithPagination;

    public int $perPage = 20;

    /** حذف ماژول (پورت uninstall قدیمی) */
    public ?string $confirmingUninstall = null;

    /* ---------------- مودال آپدیت ماژول ---------------- */

    /** باز بودن مودال آپدیت (entangle با Alpine) */
    public bool $updatingModal = false;

    /** ماژولی که مودال آپدیتش باز است */
    public ?string $updatingSlug = null;

    /**
     * دادهٔ مودال آپدیت — state:
     *   idle (اول کار) | has_update (نسخهٔ جدید یافت شد) | up_to_date (به‌روز) | error
     */
    public array $updateModal = [
        'name'           => '',
        'version'        => '',
        'thumbnail'      => '',
        'latest_version' => null,
        'changelog'      => [],
        'state'          => 'idle',
        'message'        => null,
    ];

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);
    }

    /* ---------------- لیست (پورت installed قدیمی) ---------------- */

    public function getModulesProperty()
    {
        return InstalledModule::with('cache')
            ->latest('installed_at')
            ->paginate($this->perPage);
    }

    /* ---------------- آپدیت ماژول (پورت ۱:۱ update قدیمی) ---------------- */

    public function updateModule(string $slug): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        $this->dispatchUpdateJob($slug);
    }

    /**
     * گیت‌های آپدیت + dispatch جاب — نتیجه: true = جاب در صف قرار گرفت.
     *
     */
    private function dispatchUpdateJob(string $slug): bool
    {
        $installed = InstalledModule::where('slug', $slug)->first();

        if (!$installed) {
            $this->dispatch('toast', message: 'ماژول نصب نشده است.', type: 'error');
            return false;
        }

        if ($installed->status === InstalledModule::STATUS_UPDATING) {
            $this->dispatch('toast', message: 'آپدیت قبلی همچنان در حال اجراست.', type: 'error');
            return false;
        }

        /*
         * گیت نصب/به‌روزرسانی (گارد سروری): آپدیت ماژول هم دانلود از
         * سرور بازار است ⇒ با خاموشی کلید اصلی یا allow_install مسدود می‌شود.
         */
        if (! MarketplaceSettings::marketEnabled() || ! MarketplaceSettings::allowInstall()) {
            $this->dispatch('toast', message: MarketplaceSettings::installDisabledMessage(), type: 'error');
            return false;
        }

        /*
         * قفل نصب همزمان: اگر نصب دیگری (پکیج/قالب) در جریان است، آپدیت شروع نشود.
         * پنجرهٔ تازگی ۱۰ دقیقه‌ای مثل PackageIndex::hasOtherInstallationInProgress.
         */
        $freshAfter = now()->subMinutes(10);
        $locked = InstalledModule::query()
                ->where('status', InstalledModule::STATUS_UPDATING)
                ->where('updated_at', '>', $freshAfter)
                ->exists()
            || InstalledTheme::query()
                ->where('status', InstalledTheme::STATUS_UPDATING)
                ->where('updated_at', '>', $freshAfter)
                ->exists();

        if ($locked) {
            $this->dispatch('toast', message: 'یک نصب دیگر در جریان است؛ تا پایان آن امکان شروع نصب پکیج یا قالب دیگری وجود ندارد.', type: 'error');
            return false;
        }

        /*
         * پوشش اشتراک: لایسنس تکی منقضی اما پکیج داخل اشتراکِ فعالِ بازار
         * ⇒ تا پایان اشتراک آپدیت بلاک نمی‌شود (مشکل گزارش‌شده). فقط برای ماژول‌های
         * واقعاً منقضی سراغ API می‌رویم (کش ۳۰ دقیقه‌ای هر اسلاگ در سرویس).
         */
        if ($installed->isExpired()) {
            $coverage = app(PackageSubscriptionService::class)->coverageUntil($slug);

            if ($coverage === null) {
                $this->dispatch('toast', message: 'لایسنس ماژول منقضی شده است. ابتدا آن را تمدید کنید.', type: 'error');
                return false;
            }
        }

        UpdatePackageJob::dispatch($slug, auth('adminPanel')->id());

        $this->dispatch('toast', message: 'آپدیت در صف پردازش قرار گرفت.', type: 'success');

        return true;
    }

    /* ---------------- جریان مودال آپدیت (بررسی نسخه ← بروزرسانی) ---------------- */

    /** باز کردن مودال آپدیت — نمایش نام/تصویر/نسخهٔ پکیج (از کش بازار) */
    public function openUpdateModal(string $slug): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        $installed = InstalledModule::with('cache')->where('slug', $slug)->first();

        if (! $installed) {
            $this->dispatch('toast', message: 'ماژول نصب نشده است.', type: 'error');
            return;
        }

        $this->updatingSlug = $slug;

        /*
         * تصویر مودال آپدیت می‌پرید: کش بازار معمولاً «مسیر نسبی»
         * ذخیره می‌کند و مرورگر آن را روی دامنهٔ خودِ شاپ ۴۰۴ می‌زد (همان ریشهٔ
         * الان در PackageMedia::thumbnailUrl متمرکز است). thumbnail_url
         * از meta (آرایهٔ کامل پاسخ API در کش) با اولویت خوانده می‌شود.
         */
        $meta   = (array) ($installed->cache->meta ?? []);
        $thumb  = PackageMedia::thumbnailUrl([
            'thumbnail_url' => $meta['thumbnail_url'] ?? null,
            'thumbnail'     => $installed->cache->thumbnail,
        ]);

        $this->updateModal = [
            'name'           => $installed->displayName(),
            'version'        => (string) $installed->version,
            'thumbnail'      => (string) $thumb,
            'latest_version' => $installed->cache->latest_version ?? null,
            'changelog'      => [],
            'state'          => 'idle',
            'message'        => null,
        ];
        $this->updatingModal = true;
    }

    /**
     * «بررسی نسخه جدید» — اتصال به API بازار برای یک ماژول.
     * نتیجه در state مودال ثبت می‌شود: has_update / up_to_date / error.
     */
    public function checkNewVersion(): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        $slug = (string) $this->updatingSlug;

        if ($slug === '') {
            return;
        }

        $installed = InstalledModule::where('slug', $slug)->first();

        if (! $installed) {
            $this->updatingModal = false;
            $this->dispatch('toast', message: 'ماژول نصب نشده است.', type: 'error');
            return;
        }

        try {
            $check = app(PackageApiService::class)->checkUpdate($slug, $installed->version);

            $hasUpdate = (bool) ($check['has_update'] ?? false);

            $this->updateModal['state']          = $hasUpdate ? 'has_update' : 'up_to_date';
            $this->updateModal['latest_version'] = $hasUpdate
                ? (string) ($check['latest_version'] ?? $installed->version)
                : $installed->version;
            $this->updateModal['changelog']      = $hasUpdate
                ? $this->normalizeChangelog($check['changelog'] ?? null)
                : [];
            $this->updateModal['message']        = null;
        } catch (Throwable $e) {
            $this->updateModal['state']   = 'error';
            $this->updateModal['message'] = $e->getMessage();
        }
    }

    /**
     * «بروزرسانی» — همان گیت‌ها و dispatch جاب updateModule؛
     * با موفقیت مودال بسته می‌شود.
     */
    public function confirmUpdate(): void
    {
        $slug = (string) $this->updatingSlug;

        if ($slug === '') {
            $this->updatingModal = false;
            return;
        }

        if ($this->dispatchUpdateJob($slug)) {
            $this->updatingModal = false;
            $this->updatingSlug  = null;
        }
    }

    /** آیا ماژولی در وضعیت «در حال بروزرسانی» است؟ (برای wire:poll زندهٔ جدول) */
    public function getHasUpdatingProperty(): bool
    {
        return InstalledModule::query()
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->exists();
    }

    /** نرمال‌سازی changelog API به آرایه‌ای از رشته‌ها برای نمایش در مودال */
    private function normalizeChangelog(mixed $changelog): array
    {
        if (empty($changelog)) {
            return [];
        }

        if (is_string($changelog)) {
            return [$changelog];
        }

        $toStr = fn ($item) => is_string($item) ? $item : (string) json_encode($item, JSON_UNESCAPED_UNICODE);

        $out = [];

        if (array_is_list($changelog)) {
            foreach ($changelog as $item) {
                $out[] = $toStr($item);
            }

            return $out;
        }

        foreach ($changelog as $ver => $items) {
            $text = is_array($items) ? implode(' — ', array_map($toStr, $items)) : $toStr($items);
            $out[] = 'نسخه '.$ver.': '.$text;
        }

        return $out;
    }

    /* ---------------- حذف ماژول (پورت ۱:۱ uninstall قدیمی) ---------------- */

    public function confirmUninstall(string $slug): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        $this->confirmingUninstall = $slug;
    }

    public function uninstall(): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        $slug = (string) $this->confirmingUninstall;
        $this->confirmingUninstall = null;

        if ($slug === '') {
            return;
        }

        /*
         * گیت حذف (گارد سروری، نه فقط UI): با خاموشی allow_uninstall
         * حذف ماژول از صفحهٔ نصب‌شده‌ها هم مسدود می‌شود (حذف تخریب‌کننده است؛
         * فعال/غیرفعال‌سازی محلی بلاک نمی‌شود — حیاتی برای پکیج خراب).
         */
        if (! MarketplaceSettings::allowUninstall()) {
            $this->dispatch('toast', message: MarketplaceSettings::uninstallDisabledMessage(), type: 'error');
            return;
        }

        try {
            app(PackageInstallerService::class)->uninstall($slug, auth('adminPanel')->id());

            $this->dispatch('toast', message: 'ماژول با موفقیت حذف شد.', type: 'success');
        } catch (\Exception $e) {
            $this->dispatch('toast', message: 'حذف ناموفق بود: ' . $e->getMessage(), type: 'error');
        }
    }

    /* ---------------- فعال/غیرفعال‌سازی (پورت ۱:۱ toggleActivation قدیمی) ---------------- */

    public function toggleActivation(string $slug): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        try {
            $installed = app(PackageInstallerService::class)->toggleActivation($slug);

            $this->dispatch(
                'toast',
                message: $installed->is_active ? 'ماژول فعال شد.' : 'ماژول غیرفعال شد.',
                type: 'success'
            );
        } catch (Throwable $e) {
            $this->dispatch('toast', message: $e->getMessage(), type: 'error');
        }
    }

    /* ---------------- بازیابی از پوشهٔ ماژول‌ها ---------------- */

    /**
     * بعد از ریست/بازیابی دیتابیس هاست، رکوردهای installed_modules خالی می‌شوند ولی
     * پوشه‌های Modules/ سر جایشان می‌مانند — نتیجه: بدون منوی پکیج‌ها و با لیست
     * نصب‌شدهٔ خالی. این اکشن ماژول‌های روی دیسک را اسکن و رکوردهای گم‌شده را
     * بازسازی می‌کند (نسخه از module.json + لایسنس از آخرین خرید پرداخت‌شده).
     */
    public function recoverFromDisk(): void
    {
        auth('adminPanel')->user()?->can('packages.installed') ?: abort(403);

        try {
            $report = app(ModuleRecoveryService::class)->recover(auth('adminPanel')->id());
        } catch (Throwable $e) {
            report($e);

            $this->dispatch('toast', message: 'بازیابی ناموفق بود: '.$e->getMessage(), type: 'error');

            return;
        }

        $restored = count($report['restored']);

        if ($restored === 0) {
            $this->dispatch(
                'toast',
                message: 'ماژولی برای بازیابی پیدا نشد — همهٔ ماژول‌های روی دیسک رکورد دیتابیس دارند.',
                type: 'info'
            );

            return;
        }

        $message = $restored.' ماژول از پوشهٔ ماژول‌ها بازیابی شد.';

        if ($report['statuses_rebuilt']) {
            $message .= ' فایل وضعیت ماژول‌ها بازسازی و کش‌ها پاک شد — منوی پکیج‌ها برمی‌گردد.';
        }

        $this->dispatch('toast', message: $message, type: 'success');

        // سایدبار (منوی پکیج‌ها) سمت سرور رندر می‌شود — رفرش کامل لازم است
        $this->js('setTimeout(() => window.location.reload(), 1500)');
    }

    /* ---------------- ابزار ---------------- */

    /**
     * نقشهٔ پوشش اشتراکِ ماژول‌های صفحهٔ جاری (computed یک‌بار در هر رندر).
     * همهٔ ماژول‌ها پرسیده می‌شوند نه فقط منقضی‌های محلی — مشکل گزارش‌شده: هر پکیجی
     * که جزو اشتراک است باید «با اشتراک معتبر» بنشیند. یک درخواست دسته‌ای + کش
     * ۳۰ دقیقه‌ای هر اسلاگ (سرویس) ⇒ لودهای بعدی صفر تماس شبکه.
     *
     * @return array<string, ?\Carbon\CarbonInterface>
     */
    public function getSubscriptionsProperty(): array
    {
        return app(PackageSubscriptionService::class)
            ->coverageMap($this->modules->getCollection()->pluck('slug')->all());
    }

    /*
     * فاز ۲۱۷ اصلاحیه ۵ — خودترمیمی «نامحدود»:
     * رکوردهایی که license_key دارند ولی license_expires_atشان null شده
     * (مسیرهای نصبِ با توکنِ آماده/آپدیت، قبل از این اصلاحیه تاریخ را پاک
     * می‌کردند — مثال واقعی: طرح آغازینِ رایگان). برای هر کدام «یک بار در هر
     * رندر» اعتبار از سرور پرسیده می‌شود (اول verifyLicense، بعد purchased_license
     * پاسخ detail)، روی رکورد ماژول و رکورد خرید نوشته می‌شود و نتیجهٔ موفق و
     * ناموفق هر دو ۳۰ دقیقه کش می‌شود تا هر لود صفحه زنگ API نزند. خروجی این
     * computed، نقشهٔ slug => Carbon برای نمایش فوری تاریخ در همین رندر است.
     *
     * @return array<string, \Illuminate\Support\Carbon>
     */
    public function getFixedExpiriesProperty(): array
    {
        $map = [];

        foreach ($this->modules->getCollection() as $module) {
            if ($module->license_expires_at || ! filled($module->license_key)) {
                continue;
            }

            $expiry = $this->healMissingExpiry($module);

            if ($expiry) {
                $map[$module->slug] = $expiry;
            }
        }

        return $map;
    }

    private function healMissingExpiry(InstalledModule $module): ?Carbon
    {
        $cacheKey = 'packages.expiry-heal.'.md5($module->slug.'|'.$module->license_key);

        $cached = Cache::get($cacheKey);

        if ($cached !== null) {
            // «none» = پاسخ منفی کش‌شده؛ anything else = تاریخ کش‌شده
            return $cached === 'none' ? null : $this->parseExpiry($cached);
        }

        $api = app(PackageApiService::class);

        // ۱) مسیر اصلی: verifyLicense — قرارداد پاسخ: { valid, expires_at, ... }
        try {
            $verify = $api->verifyLicense($module->slug, $module->license_key);

            $expiry = ($verify['valid'] ?? false)
                ? $this->parseExpiry($verify['expires_at'] ?? null)
                : null;

            if ($expiry) {
                $this->persistHealedExpiry($module, $expiry);
                Cache::put($cacheKey, $expiry->toDateTimeString(), now()->addMinutes(30));

                return $expiry;
            }
        } catch (Throwable) {
            // خطای ارتباط — بدون کش منفی؛ بار بعدی دوباره تلاش می‌شود
            return null;
        }

        // ۲) مسیر جایگزین: purchased_license در پاسخ detail بازار
        try {
            $package = $api->getPackage($module->slug, 6);
            $data    = $package['data'] ?? $package;
            $license = $data['purchased_license'] ?? null;

            $expiry = is_array($license)
                ? $this->parseExpiry($license['expires_at'] ?? null)
                : null;

            if ($expiry) {
                $this->persistHealedExpiry($module, $expiry);
                Cache::put($cacheKey, $expiry->toDateTimeString(), now()->addMinutes(30));

                return $expiry;
            }
        } catch (Throwable) {
            return null;
        }

        // پاسخ منفی هم کش می‌شود تا هر لود صفحه دو درخواست زده نشود
        Cache::put($cacheKey, 'none', now()->addMinutes(30));

        return null;
    }

    private function persistHealedExpiry(InstalledModule $module, Carbon $expiry): void
    {
        $module->forceFill(['license_expires_at' => $expiry])->save();

        // رکورد خریدِ همان لایسنس هم (اگر خالی مانده) ترمیم می‌شود
        PackagePurchase::query()
            ->where('package_slug', $module->slug)
            ->where('license_key', $module->license_key)
            ->whereNull('license_expires_at')
            ->update(['license_expires_at' => $expiry]);
    }

    private function parseExpiry(mixed $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        try {
            $date = Carbon::parse($value);
        } catch (Throwable) {
            return null;
        }

        return $date;
    }

    /**
     * خطاهای «لایسنس/اشتراک» برای پکیجِ پوشش‌شده با اشتراک معنایی
     * ندارند (لایسنسِ آن همان اشتراک است) و نباید قرمز نشان داده شوند؛
     * خطاهای فنی دیگر (شکست نصب و…) مثل قبل نمایش داده می‌شوند.
     */
    public function isLicenseNoiseError(?string $error): bool
    {
        if ($error === null || trim($error) === '') {
            return false;
        }

        return str_contains($error, 'لایسنس') || str_contains($error, 'اشتراک');
    }

    public static function jdate($date, $format = 'Y/m/d'): string
    {
        if (! $date) {
            return '—';
        }

        return \Morilog\Jalali\Jalalian::fromDateTime($date)->format($format);
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.packages.installed')
            ->layout('admin-panel::layout');
    }
}
