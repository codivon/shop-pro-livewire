<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use RachidLaasri\LaravelInstaller\Middleware\canInstall as BaseCanInstall;

/**
 * فاز ۲۵۳ — گارد هوشمند نصب‌کننده (جانشین canInstall پکیج)
 *
 * مشکل گزارش‌شدهٔ کاربر: وسط کارِ نصب، اینترنت قطع شد و با رفرش صفحهٔ ۴۰۴ دید.
 *
 * ریشهٔ ۴۰۴: پکیج rachidlaasri/laravel-installer در canInstall وقتی نشان
 * storage/installed وجود دارد، بلافاصله abort(404) می‌کند
 * (config/installer.php → installedAlreadyAction=abort / type=404). یعنی:
 *   ۱) نصبِ ناتمامی که نشانِ آن‌ها از تلاش قبلی مانده بود (نصب مجدد روی دیتابیسِ
 *      پاک‌شده) با رفرشِ هر مسیر /install* به ۴۰۴ خام می‌رسید؛
 *   ۲) کاربری که صفحهٔ «نصب کامل شد» را رفرش می‌کرد، قبل از رسیدن به صفحهٔ
 *      ثبت‌نام مدیر به ۴۰۴ می‌خورد و راه برگشتی نداشت.
 *
 * رفتار جدید (فقط وقتی نشان نصب وجود دارد — در حالت عادی رفتارِ پکیج دست‌نخورده):
 *   - دیتابیس در دسترس نیست یا جدول migrations ساخته نشده → «نصب ناتمام»:
 *     ادامهٔ نصب مجاز است؛ اگر جدول migrations نیست یعنی دیتابیس پاک شده، پس
 *     نشان‌های نصبِ قبلی (installed / installer-seeded / installer-seeded.json)
 *     هم پاک می‌شوند تا کل اپ دوباره به حالت نصب برگردد و مایگریشن‌ها از نو اجرا شوند.
 *   - مایگریشن/سید ناتمام → ادامهٔ نصب مجاز است (صفحهٔ پیشرفت با رفرش از همان‌جا
 *     ادامه می‌دهد — همان قرارداد step-per-request فازهای قبلی).
 *   - نصب کامل (همهٔ مایگریشن‌ها + سید) ولی «هیچ مدیری در جدول admins نیست» →
 *     ریدایرکت به صفحهٔ ثبت‌نام مدیر (/setup) — طبق درخواست کاربر.
 *   - نصب کامل + مدیر موجود → رفتار امنیتی قبلی (abort 404؛ اجرای مجدد نصب ممنوع).
 *
 * نکتهٔ امنیتی: پاک‌سازی نشان‌ها فقط وقتی انجام می‌شود که اتصال دیتابیس «برقرار»
 * است ولی جدول migrations وجود ندارد (یعنی واقعاً دیتابیس خالی/پاک‌شده است)؛
 * اگر اتصال برقرار نشود نشان دست نمی‌خورد تا یک قطعیِ گذرای دیتابیس روی سایتِ
 * نصب‌شده، آن را به اشتباه به حالت نصب نبرد.
 */
class InstallGate extends BaseCanInstall
{
    public function handle($request, Closure $next)
    {
        if (! $this->alreadyInstalled()) {
            return $next($request);
        }

        switch ($this->detectInstallState()) {
            case 'awaiting_admin':
                // نصب کامل است ولی مدیر ثبت نشده → صفحهٔ ثبت‌نام مدیر
                return redirect()->route('register');

            case 'incomplete':
                // نصب ناتمام → اجازهٔ ادامه از همان مرحله (رفرش = ادامه)
                return $next($request);
        }

        // نصب کامل + مدیر موجود → رفتار امنیتی پکیج (404) حفظ شود
        return parent::handle($request, $next);
    }

    /**
     * وضعیت نصب را از دیتابیس استخراج می‌کند
     *
     * @return 'incomplete'|'awaiting_admin'|'complete'
     */
    private function detectInstallState(): string
    {
        try {
            $hasMigrationsTable = \Schema::hasTable('migrations');
        } catch (\Throwable $e) {
            // اتصال دیتابیس در دسترس نیست → نشان حذف نشود (قطعیِ گذرا روی سایتِ
            // نصب‌شده نباید اپ را به حالت نصب ببرد)؛ ولی اجازهٔ بازکردن نصب‌کننده
            // هست تا کاربر بتواند اعتبارنامه‌ها را در ویزارد اصلاح کند.
            return 'incomplete';
        }

        if (! $hasMigrationsTable) {
            // اتصال برقرار است ولی جدول migrations نیست = دیتابیس خالی/پاک‌شده.
            // نشان‌های نصب قبلی پاک شوند تا کل اپ به حالت نصب برگردد.
            $this->cleanupStaleMarkers();

            return 'incomplete';
        }

        try {
            // مایگریشن‌های اجرانشده؟ (منبع حقیقت: خودِ جدول migrations — همان
            // منطق MigrateController@step تا هر دو از یک زبان حرف بزنند)
            $files = collect(glob(database_path('migrations/*.php')))
                ->map(fn ($f) => basename($f, '.php'))
                ->sort()
                ->values();

            $ran = DB::table('migrations')->pluck('migration')->all();

            if ($files->reject(fn ($f) => in_array($f, $ran))->isNotEmpty()) {
                return 'incomplete';
            }

            // ساخت جداول تمام شده → وضعیت سید (همان اکتشاف MigrateController@step)
            if (! $this->seedsAreDone()) {
                return 'incomplete';
            }

            // نصب کامل → آیا مدیری وجود دارد؟
            if (\Schema::hasTable('admins')) {
                if (DB::table('admins')->count() === 0) {
                    return 'awaiting_admin';
                }
            }

            return 'complete';
        } catch (\Throwable $e) {
            // خطای میانهٔ اکتشاف → محافظه‌کارانه: نصب ناتمام فرض شود تا کاربر
            // در مسیر نصب گیر نکند (رفتار قبلی ۴۰۴ِ خام بود)
            return 'incomplete';
        }
    }

    /**
     * آیا مرحلهٔ سید تمام شده؟ (مطابق اکتشاف MigrateController@step)
     */
    private function seedsAreDone(): bool
    {
        $tracker = ['done' => [], 'finished' => false];

        try {
            $path = storage_path('app/installer-seeded.json');
            if (is_file($path)) {
                $json = json_decode((string) file_get_contents($path), true);
                if (is_array($json)) {
                    $tracker['done'] = array_values((array) ($json['done'] ?? []));
                    $tracker['finished'] = (bool) ($json['finished'] ?? false);
                }
            }
        } catch (\Throwable $e) {
            // فایل خراب است → پایین‌تر با دادهٔ موجود جبران می‌شود
        }

        $legacyMarker = is_file(storage_path('app/installer-seeded'));

        if ($tracker['finished'] || $legacyMarker) {
            return true;
        }

        // بدون ردیاب ولی دیتابیس دادهٔ سیدشده دارد = نصب قبلی با نسخهٔ قدیمی نصاب
        foreach (['roles', 'admins', 'users'] as $table) {
            try {
                if (\Schema::hasTable($table) && DB::table($table)->count() > 0) {
                    return true;
                }
            } catch (\Throwable $e) {
                // جدول هنوز ساخته نشده — ادامه
            }
        }

        return false;
    }

    /**
     * پاک‌سازی نشان‌های نصبِ قبلی وقتی دیتابیس واقعاً خالی است
     * (تا گیتِ pre-boot در bootstrap/app.php هم دوباره همه‌چیز را به /install هدایت کند)
     */
    private function cleanupStaleMarkers(): void
    {
        foreach ([
            storage_path('installed'),
            storage_path('app/installer-seeded'),
            storage_path('app/installer-seeded.json'),
        ] as $stale) {
            try {
                if (is_file($stale)) {
                    @unlink($stale);
                }
            } catch (\Throwable $e) {
                // غیرحیاتی — canInstall همین درخواست هم اجازهٔ ادامه می‌دهد
            }
        }
    }
}
