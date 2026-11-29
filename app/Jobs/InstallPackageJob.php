<?php

namespace App\Jobs;

use App\Models\InstalledModule;
use App\Models\PackagePurchase;
use App\Services\PackageInstallerService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class InstallPackageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;       // در صورت fail، retry دستی
    public int $timeout = 600;   // 10 دقیقه

    public function __construct(
        public string $slug,
        public string $licenseKey,
        public ?int $adminId = null,
        public ?int $purchaseId = null,
        public ?string $downloadToken = null,
        public ?string $licenseExpiresAt = null
    ) {
        $this->onQueue(config('packages.queue.queue', 'default'));
        $this->onConnection(config('packages.queue.connection', 'database'));
    }

    public function handle(PackageInstallerService $installer): void
    {
        Log::info('InstallPackageJob started', ['slug' => $this->slug]);

        /*
         * فاز ۲۱۷ اصلاحیه ۵ — رفع «تاریخ پایان اعتبار پکیجِ خریداری‌شده با طرح
         * آغازین، نامحدود نشان داده می‌شود»: وقتی جاب با توکن دانلودِ آماده
         * اجرا می‌شود (نصب مجدد با لایسنس / callback پرداخت)، install() مرحلهٔ
         * verifyLicense را skip می‌کند و پاسخِ آن (که expires_at دارد) در
         * registerInstall در دسترس نیست ⇒ license_expires_at با null بازنویسی
         * می‌شد. الان تاریخِ شناخته‌شدهٔ لایسنس به install() پاس می‌شود تا
         * بازنویسی با null اتفاق نیفتد.
         */
        $installed = $installer->install(
            $this->slug,
            $this->licenseKey,
            $this->adminId,
            $this->downloadToken,
            $this->licenseExpiresAt
        );

        // ترمیم نگهبان: اگر به هر دلیل تاریخ روی رکورد ماژول خالی ماند ولی
        // فراخوانی‌کننده آن را می‌داند، همین‌جا روی رکورد ماژول نوشته می‌شود
        if (empty($installed->license_expires_at) && filled($this->licenseExpiresAt)) {
            $installed->forceFill(['license_expires_at' => $this->licenseExpiresAt])->save();
            $installed->refresh();
        }

        // بروزرسانی رکورد خرید در صورت وجود
        if ($this->purchaseId) {
            $purchase = PackagePurchase::find($this->purchaseId);
            if ($purchase) {
                $purchase->update([
                    'license_key'         => $this->licenseKey,
                    // تاریخِ معلومِ قبلی هرگز با null بازنویسی نمی‌شود (رفع «نامحدود»)
                    'license_expires_at'  => $installed->license_expires_at
                        ?? $purchase->license_expires_at,
                ]);
            }
        }
    }

    public function failed(Throwable $e): void
    {
        Log::error('InstallPackageJob FAILED', [
            'slug'  => $this->slug,
            'error' => $e->getMessage(),
        ]);

        if ($this->purchaseId) {
            PackagePurchase::where('id', $this->purchaseId)
                ->where('status', PackagePurchase::STATUS_PENDING)
                ->update(['status' => PackagePurchase::STATUS_FAILED]);
        }

        // علامت‌گذاری ماژول (در صورت وجود) به‌عنوان failed
        InstalledModule::where('slug', $this->slug)
            ->where('status', InstalledModule::STATUS_UPDATING)
            ->update(['status' => InstalledModule::STATUS_FAILED, 'last_error' => $e->getMessage()]);
    }
}
