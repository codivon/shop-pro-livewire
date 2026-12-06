<?php

namespace App\Http\Controllers\Install;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * اجرای مرحله‌به‌مرحله‌ی مایگریشن‌ها و سیدها (AJAX)
 *
 * هر درخواست فقط «یک» مایگریشن (یا بعد از اتمام مایگریشن‌ها، «یک» سیدر) را اجرا می‌کند.
 * چون هر درخواست کوتاه است، Timeout هاست رخ نمی‌دهد و اگر صفحه قطع شود،
 * با رفرش دقیقاً از همان‌جا ادامه می‌دهد.
 *
 * رفع دو باگ گزارش‌شده‌ی کاربر:
 *  ۱) «آخرِ ساخت جداول پیام خطا می‌آمد و با تلاش مجدد سبز می‌شد ولی سیدرها وارد نشده بودند»
 *     علت: db:seed کل سیدرها را در «یک درخواست» اجرا می‌کرد؛ روی سیستم‌های کند
 *     درخواست وسط کار می‌مرد (بعد از RoleSeeder که جدول roles را پر می‌کند) و
 *     databaseHasSeedData() در تلاش مجدد، «سید ناقص» را «سیدشده‌ی کامل» فرض می‌کرد
 *     و سید را کلاً رد می‌کرد → سبز شدن بدون داده‌ی اولیه.
 *     حالا هر سیدر جدا اجرا و در فایل ردیاب (installer-seeded.json) ثبت می‌شود؛
 *     تلاش مجدد دقیقاً از همان سیدر ناتمام ادامه می‌دهد — نه از صفر، نه رد شدن کامل.
 *  ۲) خطاهای تکراری (۱۰۶۲) ناشی از نیمه‌کاره‌ماندن یک سیدر، به‌عنوان «قبلاً ثبت شده»
 *     مدیریت می‌شوند تا نصب قابل ادامه باشد.
 *
 * فاز ۲۵۴ — نصب‌کنندهٔ ضدّشکست (همهٔ حالت‌های قطع‌شدن وسط کار):
 *  گزارش کاربر: قطع اینترنت وسط «ساخت جدول دیتابیس» → رفرش →
 *  SQLSTATE[42S01]: Table 'provinces' already exists و کارت خطا.
 *  ریشهٔ واقعی: جدول در تلاش قبلی ساخته شده ولی سطرِ آن در جدول migrations ثبت
 *  نشده (پروسهٔ PHP بین CREATE TABLE و ثبتِ سطر مرده، یا دو درخواستِ هم‌زمان —
 *  درخواستِ در جریانِ قبل از قطعی + حلقهٔ رفرشِ بعد از وصل — هر دو همان
 *  مایگریشنِ در انتظار را انتخاب و موازی اجرا کرده‌اند).
 *  سه لایهٔ دفاعی از این پس:
 *   ۱) قفل مرحله (flock روی storage/app/installer-step.lock): در هر لحظه فقط
 *      یک درخواستِ step اجرا می‌شود؛ بقیه پاسخ «busy» می‌گیرند و حلقهٔ JS صبر
 *      می‌کند. قفل با پایان/مرگ پروسه خودبه‌خود آزاد می‌شود — قفلِ گیرکرده ندارد.
 *   ۲) خودترمیمی (repair): اگر اجرای مایگریشنِ در انتظار با خطای «قبلاً موجود»
 *      (SQLSTATE 42S01/42S11/42S21 یا پیام already exists/duplicate) شکست بخورد،
 *      جداولِ هدفِ آن مایگریشن بررسی می‌شوند؛ اگر «همه» موجود باشند یعنی
 *      مایگریشن در تلاش قبلی کامل اعمال شده و فقط ثبتش جا مانده → همین‌جا دستی
 *      در جدول migrations ثبت و به‌عنوان موفق گزارش می‌شود (بدون اجرای مجدد،
 *      بدون دست‌زدن به داده‌ها). اگر «بعضی» جداولش ساخته نشده باشند (فایلِ
 *      چندجدولیِ نیمه‌کاره — بسیار نادر)، خطای شفاف با فهرست جداولِ جاافتاده
 *      برمی‌گردد تا هیچ داده‌ای به‌خطر نیفتد.
 *   ۳) سیدرها هم مقاوم‌تر شدند: اگر db:seed خودِ استثنا را با 1062/duplicate
 *      پرتاب کند (نه فقط وقتی در خروجی نوشته می‌شود)، به‌عنوان «نیمه‌کاره‌ی
 *      تلاش قبلی» ثبت و ادامه داده می‌شود.
 */
class MigrateController extends Controller
{
    /** حداکثر زمان هر درخواستِ مرحله */
    protected const STEP_TIME_LIMIT = 240;

    /**
     * مسیر قفل مرحله (فاز ۲۵۴)
     *
     * فقط یک درخواستِ step در هر لحظه حق اجرا دارد. اگر درخواستِ در جریانِ
     * قبل از قطعیِ اینترنت هنوز روی سرور زنده باشد و کاربر در همین اثنا رفرش
     * کند، درخواستِ جدید به‌جای اجرای موازی همان مایگریشن (عاملِ خطای
     * «already exists») پاسخ busy می‌گیرد و حلقهٔ JS صبر می‌کند.
     * flock با پایان/مرگ پروسه خودبه‌خود آزاد می‌شود؛ پس قفلِ گیرکرده نداریم.
     */
    protected function stepLockPath(): string
    {
        return storage_path('app/installer-step.lock');
    }

    /**
     * آیا متن خطا از جنس «قبلاً وجود دارد» است؟ (فاز ۲۵۴)
     *
     * MySQL/MariaDB: 42S01 (جدول/1050)، 42S21 (ستون/1060)، 42S11 (ایندکس/1061)
     * SQLite: «table X already exists»، «duplicate column name»
     * PostgreSQL: 42P07 (جدول)، 42701 (ستون)، 42P06 (شما)
     */
    protected function isAlreadyExistsFailure(string $text): bool
    {
        if (preg_match('/SQLSTATE\[42S01\]|SQLSTATE\[42S11\]|SQLSTATE\[42S21\]|SQLSTATE\[42P07\]|SQLSTATE\[42701\]|SQLSTATE\[42P06\]/i', $text)) {
            return true;
        }

        return (bool) preg_match('/\balready exists\b|\bduplicate column\b|\bduplicate key name\b|already an object named/i', $text);
    }

    /**
     * جداولی که یک فایل مایگریشن می‌سازد یا تغییر می‌دهد (فاز ۲۵۴)
     *
     * برای تصمیم «آیا این مایگریشن در تلاش قبلی کامل اعمال شده؟» باید بدانیم
     * مالِ چه جداولی است: Schema::create و create table خام = ساختن،
     * Schema::table = تغییردادن.
     */
    protected function migrationTargets(string $migration): array
    {
        $creates = [];
        $alters = [];

        try {
            $code = (string) @file_get_contents(database_path('migrations/'.$migration.'.php'));

            if (preg_match_all('/Schema::create\(\s*[\'"]([^\'"]+)[\'"]/', $code, $m)) {
                $creates = array_merge($creates, $m[1]);
            }

            if (preg_match_all('/Schema::table\(\s*[\'"]([^\'"]+)[\'"]/', $code, $m)) {
                $alters = array_merge($alters, $m[1]);
            }

            if (preg_match_all('/create\s+table\s+(?:if\s+not\s+exists\s+)?[`"\[]?([A-Za-z_][\w]*)/i', $code, $m)) {
                $creates = array_merge($creates, $m[1]);
            }
        } catch (\Throwable $e) {
            // فایل خوانده نشد — فهرست خالی؛ ترمیم محافظه‌کارانه رد می‌شود
        }

        return [
            'creates' => array_values(array_unique($creates)),
            'alters' => array_values(array_unique($alters)),
        ];
    }

    /**
     * خودترمیمی مایگریشنِ «اعمال‌شده ولی ثبت‌نشده» (فاز ۲۵۴)
     *
     * شرط ترمیم: «همهٔ» جداولِ هدفِ مایگریشن واقعاً موجود باشند — یعنی تلاش
     * قبلی کامل اجرایش کرده و فقط ثبتش جا مانده است. در این صورت هرگز دوباره
     * اجرا نمی‌شود (داده‌ها دست‌نخورده می‌مانند)؛ فقط سطرش دستی در جدول
     * migrations نوشته می‌شود تا نصب ادامه یابد.
     * اگر بعضی جداول جا افتاده باشند، ترمیم رد می‌شود و خطای شفاف با فهرست
     * جداولِ جاافتاده برمی‌گردد (حالت بسیار نادرِ فایل چندجدولیِ نیمه‌کاره).
     *
     * @return array{ok: bool, note: string}
     */
    protected function tryRepairSkippedMigration(string $migration): array
    {
        $targets = $this->migrationTargets($migration);
        $missing = [];

        foreach ($targets['creates'] as $table) {
            if (! \Schema::hasTable($table)) {
                $missing[] = $table;
            }
        }

        foreach ($targets['alters'] as $table) {
            if (! \Schema::hasTable($table)) {
                $missing[] = $table.' (جدول تغییرپذیر)';
            }
        }

        if ($missing !== []) {
            return [
                'ok' => false,
                'note' => 'این مایگریشن نیمه‌کاره مانده و این جداول/تغییرها هنوز ساخته نشده‌اند: '
                    .implode('، ', $missing)
                    .' — اگر این جداول باقی‌ماندهٔ تلاش‌های قبلی و خالی هستند، پس از حذفِ دستی آن‌ها «تلاش مجدد» را بزنید تا از نو ساخته شوند.',
            ];
        }

        try {
            $exists = DB::table('migrations')->where('migration', $migration)->exists();

            if (! $exists) {
                $batch = (int) (DB::table('migrations')->max('batch') ?? 0) + 1;
                DB::table('migrations')->insert(['migration' => $migration, 'batch' => $batch]);
            }
        } catch (\Throwable $e) {
            return ['ok' => false, 'note' => 'ثبت مایگریشن در جدول migrations ممکن نشد: '.$e->getMessage()];
        }

        return [
            'ok' => true,
            'note' => 'این مایگریشن در تلاش قبلی (قبل از قطعی) کامل اعمال شده بود؛ فقط ثبتش جا مانده بود — بدون اجرای مجدد ثبت شد و نصب ادامه می‌یابد.',
        ];
    }

    /**
     * آیا دیتابیس از قبل «داده‌ی سیدشده» دارد؟
     *
     * : فقط جدول‌هایی که «فقط» توسط Seeder پر می‌شوند بررسی شوند.
     * (options/currencies/settings از نسخه‌ی قبلی حذف شدند — بعضی مایگریشن‌ها
     * خودشان ردیف پیش‌فرض درج می‌کنند و باعث می‌شد سید کلاً رد شود و
     * جدول settings اصلا ساخته نشود!)
     */
    protected function databaseHasSeedData(): bool
    {
        foreach (['roles', 'admins', 'users'] as $table) {
            try {
                if (\Schema::hasTable($table) && DB::table($table)->count() > 0) {
                    return true;
                }
            } catch (\Throwable $e) {
                // جدول هنوز موجود نیست — ادامه
            }
        }

        return false;
    }

    /**
     * مسیر نشانگر «سید انجام شد» : مسیر قطعی storage/app
     *
     * قبلاً از Storage::disk('local') استفاده می‌شد که در این پروژه ریشه‌اش
     * public/uploads است — یعنی نشانگر داخل وب‌روت می‌افتاد (از وب قابل دسترس،
     * و با هر تغییر پیکربندی دیسک یا پاک‌کردن uploads، رفتار نصب عوض می‌شد).
     */
    protected function seedMarkerPath(): string
    {
        return storage_path('app/installer-seeded');
    }

    /** فایل ردیاب سیدرها (کدام سیدرها کامل شده‌اند) */
    protected function seedTrackerPath(): string
    {
        return storage_path('app/installer-seeded.json');
    }

    /** خواندن ردیاب — ['done' => [کلاس...], 'finished' => bool] */
    protected function readTracker(): array
    {
        try {
            if (is_file($this->seedTrackerPath())) {
                $json = json_decode((string) file_get_contents($this->seedTrackerPath()), true);
                if (is_array($json)) {
                    return [
                        'done'     => array_values((array) ($json['done'] ?? [])),
                        'finished' => (bool) ($json['finished'] ?? false),
                    ];
                }
            }
        } catch (\Throwable $e) {
            // فایل خراب است → از صفر شروع می‌شود
        }

        return ['done' => [], 'finished' => false];
    }

    /** نوشتن ردیاب */
    protected function writeTracker(array $done, bool $finished = false): void
    {
        try {
            @file_put_contents(
                $this->seedTrackerPath(),
                json_encode(['done' => array_values($done), 'finished' => $finished, 'at' => now()->toDateTimeString()], JSON_UNESCAPED_UNICODE),
            );
        } catch (\Throwable $e) {
            // غیرحیاتی
        }
    }

    /*
     * ساخت «مدیر پیش‌فرض» حذف شد.
     *
     * از این پس آخرین مرحله‌ی نصب، صفحه‌ی «ثبت‌نام مدیر» است (/setup):
     * مدیر خودش نام کاربری/گذرواژه/آدرس اختصاصی پنل را انتخاب می‌کند و
     * همه‌ی کارهای پس از نصب (شورت‌کات استایل فرنت در public، theme:config،
     * optimize و…) همان‌جا انجام می‌شود.
     * صفحه‌ی «نصب کامل شد» دکمه‌ای برای هدایت به این صفحه دارد.
     */

    public function index()
    {
        // فاز ۲۵۳: بعد از قطع اینترنت/رفرش، صفحه با «درصد واقعیِ همان لحظه» باز
        // می‌شود و حلقهٔ AJAX دقیقاً از همان مایگریشن/سیدر ناتمام ادامه می‌دهد.
        return view('vendor.installer.database', ['resume' => $this->initialState()]);
    }

    /**
     * وضعیت فعلی نصب برای نمایش درصد اولیه پس از رفرش (فاز ۲۵۳)
     *
     * همان منطق step() است ولی فقط «خواندنی» — هیچ چیز اجرا نمی‌کند.
     */
    private function initialState(): array
    {
        $state = [
            'phase' => 'migrate',
            'total' => 0,
            'done' => 0,
            'seed_done' => 0,
            'seed_total' => 0,
        ];

        try {
            $files = collect(glob(database_path('migrations/*.php')))
                ->map(fn ($f) => basename($f, '.php'))
                ->sort()
                ->values();

            $state['total'] = $files->count();

            try {
                $ran = DB::table('migrations')->pluck('migration')->all();
            } catch (\Throwable $e) {
                // جدول migrations هنوز ساخته نشده — همه pending هستند
                $ran = [];
            }

            $pending = $files->reject(fn ($f) => in_array($f, $ran))->values();
            $state['done'] = $files->count() - $pending->count();

            if ($pending->isNotEmpty()) {
                return $state; // phase=migrate
            }

            $seeders = \Database\Seeders\DatabaseSeeder::seederClasses();
            $tracker = $this->readTracker();

            $state['seed_total'] = count($seeders);
            $state['seed_done'] = count($tracker['done']);

            // همان اکتشاف step(): نشان قدیمی یا دادهٔ موجود = سیدِ کامل
            $alreadySeeded = $tracker['finished']
                || is_file($this->seedMarkerPath())
                || (empty($tracker['done']) && $this->databaseHasSeedData());

            if ($alreadySeeded) {
                $state['phase'] = 'done';
                $state['seed_done'] = count($seeders);

                return $state;
            }

            $remaining = collect($seeders)
                ->reject(fn ($s) => in_array($s, $tracker['done'], true))
                ->count();

            $state['phase'] = $remaining > 0 ? 'seed' : 'done';

            if ($remaining === 0) {
                $state['seed_done'] = count($seeders);
            }

            return $state;
        } catch (\Throwable $e) {
            // دیتابیس هنوز آماده نیست — از صفر شروع می‌شود (phase=migrate)
            return $state;
        }
    }

    public function step(): \Illuminate\Http\JsonResponse
    {
        @set_time_limit(self::STEP_TIME_LIMIT);
        @ignore_user_abort(true);

        $output = new BufferedOutput;

        // ---------- قفل مرحله (فاز ۲۵۴) ----------
        // اگر درخواستِ دیگری (مثلاً درخواستِ در جریانِ قبل از قطعیِ اینترنت که
        // هنوز روی سرور زنده است) مشغول اجرای یک مرحله باشد، به‌جای اجرای موازیِ
        // همان مایگریشن/سیدر — عاملِ خطای «already exists» — پاسخِ busy می‌دهیم
        // تا حلقهٔ JS کمی صبر کند و دوباره بپرسد.
        $lockHandle = null;
        $busy = false;

        try {
            @touch($this->stepLockPath());
            $lockHandle = @fopen($this->stepLockPath(), 'c');

            if ($lockHandle !== false && ! flock($lockHandle, LOCK_EX | LOCK_NB)) {
                fclose($lockHandle);
                $lockHandle = null;
                $busy = true;
            }
        } catch (\Throwable $e) {
            // قفل در دسترس نیست (فایل‌سیستم محدود) — بدون قفل ادامه (رفتار فاز ۲۵۳)
            $lockHandle = null;
        }

        if ($busy) {
            // وضعیتِ لحظه‌ای فقط برای نمایش؛ هیچ اجرایی انجام نمی‌شود
            $state = $this->initialState();
            $state['busy'] = true;
            $state['error'] = null;
            $state['log'] = 'یک درخواست دیگر هنوز در حال اجرای مرحلهٔ قبل است — کمی صبر…';

            return response()->json($state);
        }

        try {
            // ---------- لیست مایگریشن‌های اجرا نشده ----------
            $files = collect(glob(database_path('migrations/*.php')))
                ->map(fn ($f) => basename($f, '.php'))
                ->sort()
                ->values();

            $ran = [];

            try {
                $ran = DB::table('migrations')->pluck('migration')->all();
            } catch (\Throwable $e) {
                // جدول migrations هنوز ساخته نشده — همه pending هستند
            }

            $pending = $files->reject(fn ($f) => in_array($f, $ran))->values();

            // ---------- اجرای یک مایگریشن در هر درخواست ----------
            if ($pending->isNotEmpty()) {
                $current = $pending->first();

                try {
                    Artisan::call('migrate', [
                        '--path' => 'database/migrations/' . $current . '.php',
                        '--force' => true,
                    ], $output);

                    return response()->json([
                        'phase' => 'migrate',
                        'current' => $current,
                        'total' => $files->count(),
                        'done' => $files->count() - $pending->count(),
                        'remaining' => $pending->count() - 1,
                        'log' => trim($output->fetch()),
                        'error' => null,
                    ]);
                } catch (\Throwable $e) {
                    $message = (string) $e->getMessage();
                    $logText = trim($output->fetch());

                    if (! $this->isAlreadyExistsFailure($message.' '.$logText)) {
                        throw $e; // خطای واقعیِ دیگری است — کارت خطا
                    }

                    // فاز ۲۵۴ — خودترمیمی: مایگریشن در تلاش قبلی اعمال شده ولی ثبت نشده
                    $repair = $this->tryRepairSkippedMigration($current);

                    if (! $repair['ok']) {
                        return response()->json([
                            'phase' => 'error',
                            'current' => $current,
                            'total' => $files->count(),
                            'done' => $files->count() - $pending->count(),
                            'remaining' => $pending->count(),
                            'log' => $logText,
                            'error' => $message.' | '.$repair['note'],
                        ], 500);
                    }

                    return response()->json([
                        'phase' => 'migrate',
                        'current' => $current,
                        'total' => $files->count(),
                        'done' => $files->count() - $pending->count() + 1,
                        'remaining' => $pending->count() - 1,
                        'repaired' => true,
                        'log' => $logText !== '' ? $logText."\n".$repair['note'] : $repair['note'],
                        'error' => null,
                    ]);
                }
            }

            // ---------- مایگریشن‌ها تمام شد → سیدرها یکی‌یکی ----------
            $seeders = \Database\Seeders\DatabaseSeeder::seederClasses();
            $tracker = $this->readTracker();

            // نشانگر قدیمی (نصب قبلی کامل) یا داده‌ی موجود (نصب ناقص قبلی روی همین
            // دیتابیس) → سید کلاً رد می‌شود تا داده‌ی سایت زنده تکثیر نشود
            $legacyMarker = is_file($this->seedMarkerPath());

            if ($tracker['finished'] || $legacyMarker) {
                $alreadySeeded = true;
            } elseif (empty($tracker['done']) && $this->databaseHasSeedData()) {
                // بدون ردیاب ولی دیتابیس داده دارد = نصب قبلی با نسخه‌ی قدیمی نصاب
                $alreadySeeded = true;
            } else {
                $alreadySeeded = false;
            }

            if (! $alreadySeeded) {
                // اولین سیدرِ هنوز انجام‌نشده
                $current = null;
                foreach ($seeders as $seeder) {
                    if (! in_array($seeder, $tracker['done'], true)) {
                        $current = $seeder;
                        break;
                    }
                }

                if ($current !== null) {
                    try {
                        Artisan::call('db:seed', [
                            '--class' => $current,
                            '--force' => true,
                        ], $output);
                        $log = trim($output->fetch());
                    } catch (\Throwable $e) {
                        // فاز ۲۵۴: اگر خودِ فراخوانی استثنا بدهد ولی پیامش «درج تکراری»
                        // باشد (نیمه‌کاره‌ی تلاش قبلی)، مثل قبلی به‌عنوان done ثبت و ادامه
                        // می‌دهیم؛ هر خطای دیگری واقعی است و به کارت خطا می‌رود.
                        $log = trim($output->fetch()."\n".$e->getMessage());

                        if (preg_match('/(1062|23000|duplicate entry|duplicate key|unique constraint)/i', $e->getMessage()) !== 1) {
                            throw $e;
                        }
                    }

                    // درج تکراری (نیمه‌کاره‌ی تلاش قبلی) = سیدر قبلاً بخشی از داده را
                    // گذاشته؛ ادامه‌ی نصب مهم‌تر از دوباره‌کاری است — مثل «done» رفتار می‌شود
                    $duplicate = preg_match('/(1062|23000|Duplicate entry|duplicate key|unique constraint)/i', $log) === 1;

                    $tracker['done'][] = $current;
                    $this->writeTracker($tracker['done'], false);

                    return response()->json([
                        'phase' => 'seed',
                        'current' => $current,
                        'total' => $files->count(),
                        'done' => $files->count(),
                        'remaining' => 0,
                        'seed_done' => count($tracker['done']),
                        'seed_total' => count($seeders),
                        'duplicate' => $duplicate,
                        'log' => $log !== '' ? $log : (class_basename($current)),
                        'error' => null,
                    ]);
                }
            }

            // ---------- همه‌ی سیدرها کامل شد (یا سید رد شد) ----------
            $this->writeTracker(count($tracker['done']) === count($seeders) ? $tracker['done'] : $seeders, true);
            @file_put_contents($this->seedMarkerPath(), now()->toDateTimeString());

            // مدیر پیش‌فرض ساخته نمی‌شود؛ مدیر در صفحه‌ی ثبت‌نام (/setup) ساخته می‌شود

            // درایور سشن/صف همین‌جا (بعد از ساخت جداول) دیتابیسی می‌شود
            // تا سشن ثبت‌نامِ مدیر در صفحه‌ی بعد، واقعاً در جدول sessions ذخیره شود
            // و ورود خودکار پس از ثبت‌نام از بین نرود.
            
            // پارامتر سوم «false»: هرگز config:cache داخل همین درخواست!
            //   قبلاً change_env با پیش‌فرض true وسط درخواستِ آخرِ نصب config:cache
            //   اجرا می‌کرد که یک Application دوم را بوت می‌کند؛ روی هاست‌های کند
            //   همین درخواست کشته می‌شد → پیام خطا در پایان کار → «تلاش مجدد» سبز
            //   می‌شد (چون همه‌چیز قبلاً انجام شده بود). درایور جدید در درخواستِ
            //   بعدی (همین حلقه AJAX) خودکار اعمال می‌شود؛ کش نهایی هم SetupFinalizer
            //   بعد از ثبت‌نام مدیر با register_shutdown_function می‌سازد.
            try {
                if (config('session.driver') !== 'database') {
                    change_env('SESSION_DRIVER', 'database', false);
                    change_env('QUEUE_CONNECTION', 'database', false);
                }
            } catch (\Throwable $e) {
                $output->writeln('env skip: ' . $e->getMessage());
            }

            return response()->json([
                'phase' => 'done',
                'current' => null,
                'total' => $files->count(),
                'done' => $files->count(),
                'remaining' => 0,
                'seed_done' => count($seeders),
                'seed_total' => count($seeders),
                'log' => 'نصب دیتابیس کامل شد.',
                'error' => null,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'phase' => 'error',
                'current' => null,
                'total' => 0,
                'done' => 0,
                'remaining' => 0,
                'log' => trim($output->fetch()),
                'error' => $e->getMessage(),
            ], 500);
        } finally {
            // آزادکردن قفل مرحله (فاز ۲۵۴) — حتی هنگام خطا/بازگشت‌های زودهنگام
            if (is_resource($lockHandle)) {
                @flock($lockHandle, LOCK_UN);
                @fclose($lockHandle);
            }
        }
    }
}
