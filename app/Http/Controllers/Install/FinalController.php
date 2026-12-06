<?php

namespace App\Http\Controllers\Install;

use Illuminate\Routing\Controller;
use RachidLaasri\LaravelInstaller\Events\LaravelInstallerFinished;
use RachidLaasri\LaravelInstaller\Helpers\EnvironmentManager;
use RachidLaasri\LaravelInstaller\Helpers\InstalledFileManager;

/**
 * کنترلر مرحله‌ی «نصب کامل شد» — جایگزین FinalController پکیج نصب‌کننده.
 *
 * چرا جایگزین شد؟ نسخه‌ی پکیج در runFinal() روی «هر» بازدید از /install/final
 * دستور «key:generate --force» را اجرا می‌کرد؛ یعنی APP_KEY فروشگاه بعد از
 * هر بازدید عوض می‌شد و پیامد آن:
 *   - همه‌ی کوکی‌های رمزشده (سشن/CSRF) قبلی نامعتبر می‌شدند (خروج اجباری همه)؛
 *   - هش اختصاصی endpointهای Livewire (که از APP_KEY ساخته می‌شود) تغییر می‌کرد
 *     و چون route:cache در همان لحظه هش قبلی را «فریز» کرده بود، فایل
 *     livewire.min.js و آپدیت‌های Livewire 404 می‌شدند و کل پنل از کار می‌افتاد.
 *
 * APP_KEY از قبل (wizard / bootstrap) تولید و در .env ذخیره شده است؛ اینجا
 * فقط فایل نصب‌شده ثبت، رویداد آماده‌سازی نهایی ارسال و ویو نمایش داده می‌شود.
 */
class FinalController extends Controller
{
    public function finish(InstalledFileManager $fileManager, EnvironmentManager $environment)
    {
        $finalMessages = 'نصب با موفقیت انجام شد.';
        $finalStatusMessage = $fileManager->update();
        $finalEnvFile = $environment->getEnvContent();

        event(new LaravelInstallerFinished);

        /*
         * فاز ۲۵۳ — آخرین مرحلهٔ نصب: صفحهٔ ثبت‌نام مدیر.
         *
         * درخواست کاربر: «اگر هیچ مدیری در جدول admin وجود نداشت باید صفحهٔ
         * ثبت‌نام مدیر باز شود — البته بعد از نصب کامل از طریق نصب‌کننده».
         * پس به‌جای نمایش صفحهٔ «نصب کامل شد» با دکمهٔ واسط، مستقیم به /setup
         * هدایت می‌شویم (صفحهٔ نصب کامل فقط برای حالت نصبِ مجدد روی مدیرِ
         * موجود نمایش داده می‌شود).
         */
        try {
            $hasAdmin = \Illuminate\Support\Facades\DB::table('admins')->count() > 0;
        } catch (\Throwable $e) {
            // جدول admins در دسترس نیست → مطمئن‌ترین حالت: صفحهٔ ثبت‌نام
            $hasAdmin = false;
        }

        if (! $hasAdmin) {
            return redirect()->route('register');
        }

        return view('vendor.installer.finished', compact('finalMessages', 'finalStatusMessage', 'finalEnvFile'));
    }
}
