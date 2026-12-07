<?php

namespace App\Services\Backup;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * موتور بازیابی پس‌زمینه‌ای تکه‌تکه با چک‌پوینت (فاز ۲۵۰)
 *
 * چرا صف artisan نه؟ روی هاست اشتراکی، کارگر صف (queue:work) همیشه در دسترس نیست
 * و جاب ساخته‌شده ممکن است هرگز اجرا نشود. این موتور «صف درون‌برنامه‌ای» است:
 *  - هر فراخوانی processTick فقط در بودجه‌ی ~۴ ثانیه کار می‌کند (بدون تایم‌اوت)
 *  - پیشرفت واقعی بر اساس بایت‌های پردازش‌شده محاسبه و در فایل وضعیت ذخیره می‌شود
 *  - چک‌پوینت روی دیسک است؛ اگر مرورگر بسته شد، با بازکردن دوباره‌ی صفحه از همان‌جا ادامه می‌یابد
 *  - قفل flock جلوی دو تیک هم‌زمان را می‌گیرد
 *
 * منطق داده‌محور (رفع باگ «جدول موجود → کل بلوک رد شد»):
 *  - جدول ناموجود → ساخته می‌شود و همه‌ی رکوردها درج می‌شوند
 *  - جدول موجود → رکوردها ردیف‌به‌ردیف با «کلید اصلی» (یا اولین کلید یکتا) مقایسه
 *    می‌شوند؛ فقط رکوردهای ناهم‌نام درج می‌شوند و رکوردهای موجود در گزارش شمرده می‌شوند
 *  - جدول بدون کلید یکتا → مقایسه‌ی تطابق کامل ردیف (NULL-safe با <=>)
 *  - فایل → بررسی «نام فایل»؛ موجود = رد، جدید = استخراج به همان مسیر نسبی ZIP
 * هیچ داده‌ای حذف یا بازنویسی نمی‌شود؛ DROP هرگز اجرا نمی‌شود.
 */
class ChunkedRestoreRunner
{
    /** زیرپوشه‌ی وضعیت‌ها در storage/app/backups */
    private const STATE_DIR = 'restore-state';

    /** حجم هر بار خواندن دامپ SQL */
    private const READ_CHUNK = 262144; // 256KB

    /** بودجه‌ی زمانی هر تیک مرورگر (ثانیه) — فاز ۲۶۰: ۴→۱۲ (نرخ واقعی ×۳ با همان تعداد درخواست) */
    private const BUDGET_SECONDS = 12.0;

    /** فاز ۲۶۰ — بودجه‌ی پالس کرون (ثانیه)؛ بدون مرورگر هم بازیابی پیش می‌رود */
    private const PULSE_BUDGET_SECONDS = 45.0;

    /** فاز ۲۵۶ — حداکثر ردیف در هر INSERT چندردیفی (کاهش رفت‌وبرگشت با پایگاه‌داده) */
    private const INSERT_BATCH_ROWS = 100;

    /** فاز ۲۵۶ — سقف تقریبی بایت هر INSERT چندردیفی (سلامت max_allowed_packet میزبان‌های اشتراکی) */
    private const INSERT_BATCH_BYTES = 262144;

    /** اندازه‌ی بچ بررسی کلید اصلی */
    private const PK_BATCH = 400;

    /** ثانیه بدون ضربان → بازیابی «مرده» فرض می‌شود */
    private const STALE_SECONDS = 900;

    /** حداکثر ورودی‌های ZIP */
    private const MAX_ZIP_ENTRIES = 200000;

    /** حداکثر حجم غیرفشرده‌ی ZIP (گارد بمب زیپ) */
    private const MAX_RESTORE_UNCOMPRESSED = 4 * 1024 * 1024 * 1024; // 4GB

    /** حداکثر یادداشت‌های خطا */
    private const MAX_NOTES = 30;

    /* ================================================================
     |  شروع بازیابی — ساخت وضعیت و استخراج دامپ به دیسک
     ================================================================ */

    /**
     * آماده‌سازی بازیابی: بازکردن ZIP، فهرست فایل‌ها، استخراج استریمی database.sql
     * خروجی: ['ok' => bool, 'token' => ..., 'total' => ..., 'message' => ..., 'busy' => ...]
     */
    public function start(string $zipPath, string $displayFilename): array
    {
        $this->gc();

        $active = $this->activeState();

        if ($active !== null) {
            return [
                'ok' => false,
                'busy' => true,
                'token' => $active['token'],
                'message' => 'یک بازیابی در حال اجراست؛ ابتدا همان را کامل کنید یا لغو کنید.',
            ];
        }

        if (! is_file($zipPath)) {
            return ['ok' => false, 'message' => 'فایل ZIP یافت نشد.'];
        }

        $zip = new \ZipArchive();

        if ($zip->open($zipPath) !== true) {
            return ['ok' => false, 'message' => 'فایل ZIP قابل بازکردن نیست.'];
        }

        try {
            if ($zip->numFiles > self::MAX_ZIP_ENTRIES) {
                return ['ok' => false, 'message' => 'تعداد فایل‌های داخل ZIP بیش از حد مجاز است.'];
            }

            $sqlIndex = $zip->locateName('database.sql');
            $files = [];
            $filesBytes = 0;
            $totalUncompressed = 0;

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);

                if ($stat === false || $stat['size'] <= 0) {
                    continue;
                }

                $totalUncompressed += (int) $stat['size'];
                $entry = SiteBackupService::normalizeZipEntry($stat['name']);

                if ($entry === null || $entry === 'database.sql' || $entry === 'manifest.json') {
                    continue;
                }

                $files[] = ['i' => $i, 'entry' => $entry, 'size' => (int) $stat['size']];
                $filesBytes += (int) $stat['size'];
            }

            if ($totalUncompressed > self::MAX_RESTORE_UNCOMPRESSED) {
                return ['ok' => false, 'message' => 'حجم کل محتوای ZIP بیش از حد مجاز است.'];
            }

            $token = now()->format('Ymd-His').'-'.substr(bin2hex(random_bytes(4)), 0, 8);
            $dir = $this->stateDir();

            /* فاز ۲۵۰ رفع باگ «استخراج دامپ دیتابیس ناموفق بود.»:
             * mkdir قبلاً فقط در writeState() — که بعد از استخراج دامپ فراخوانی می‌شود — انجام می‌شد؛
             * در نخستین بازیابی، پوشه‌ی restore-state وجود نداشت → fopen دامپ شکست می‌خورد →
             * خطا تکرار می‌شد (چون writeState هرگز اجرا نمی‌شد و پوشه هرگز ساخته نمی‌شد). */
            if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
                return ['ok' => false, 'message' => 'ساخت پوشه‌ی وضعیت بازیابی ناموفق بود: '.$dir];
            }

            $sqlPath = $dir.'/'.$token.'.sql';

            // استخراج استریمی دامپ → دیسک (بدون بار کامل در حافظه)
            $sqlSize = 0;

            if ($sqlIndex !== false) {
                $stream = $zip->getStream($zip->getNameIndex($sqlIndex));
                $out = @fopen($sqlPath, 'wb');

                if (! $stream || ! $out) {
                    if ($stream) {
                        fclose($stream);
                    }

                    // پیام دقیق‌تر: تشخیص این‌که خواندن از ZIP شکست خورده یا نوشتن روی دیسک
                    $lastError = (string) (error_get_last()['message'] ?? '');
                    $detail = $stream === false
                        ? 'استخراج دامپ دیتابیس ناموفق بود (خواندن database.sql از ZIP ممکن نشد).'
                        : 'استخراج دامپ دیتابیس ناموفق بود (نوشتن دامپ در مسیر وضعیت ممکن نشد'.($lastError !== '' ? ': '.$lastError : '').').';

                    return ['ok' => false, 'message' => $detail];
                }

                $sqlSize = (int) stream_copy_to_stream($stream, $out);
                fclose($stream);
                fclose($out);
            }

            $hasSql = $sqlSize > 0;
            $hasFiles = $files !== [];

            $state = [
                'v' => 1,
                'token' => $token,
                'zip' => $zipPath,
                'filename' => $displayFilename,
                'sql_path' => $hasSql ? $sqlPath : null,
                'sql_size' => $sqlSize,
                'sql_done' => 0,
                'files' => $files,
                'files_cursor' => 0,
                'files_done' => 0,
                'total' => $sqlSize + $filesBytes,
                'phase' => $hasSql ? 'sql' : ($hasFiles ? 'files' : 'done'),
                'summary' => [
                    'rows_added' => 0,
                    'rows_skipped' => 0,
                    'rows_failed' => 0,
                    'tables_created' => 0,
                    'tables_skipped' => 0,
                    'tables_failed' => 0,
                    'files_added' => 0,
                    'files_skipped' => 0,
                    'files_failed' => 0,
                ],
                'tables' => [],
                'skipped_tables' => [],
                'failed_notes' => [],
                'pk_cache' => [],
                'table_cache' => [],
                'empty_cache' => [],
                'status' => 'running',
                'error' => null,
                'created_at' => now()->timestamp,
                'updated_at' => now()->timestamp,
                'finished_at' => null,
            ];

            $this->writeState($state);

            return ['ok' => true, 'token' => $token, 'total' => $state['total']];
        } finally {
            $zip->close();
        }
    }

    /* ================================================================
     |  تیک پردازش — بودجه‌دار، چک‌پوینت‌دار، قفل‌دار
     ================================================================ */

    /**
     * یک گام از بازیابی را تا بودجه‌ی زمانی پیش می‌برد و چک‌پوینت می‌نویسد.
     * خروجی: ['ok' => bool, 'state' => array]
     */
    public function processTick(string $token, ?float $budget = null): array
    {
        $state = $this->readState($token);

        if ($state === null) {
            return ['ok' => false, 'message' => 'وضعیت بازیابی یافت نشد.'];
        }

        if ($state['status'] !== 'running') {
            return ['ok' => true, 'state' => $state];
        }

        // قفل ضدتک‌زنی — دو درخواست هم‌زمان نباید تیک بزنند
        $lockPath = $this->stateDir().'/'.$token.'.lock';
        $lockFp = @fopen($lockPath, 'c');

        if ($lockFp === false || ! flock($lockFp, LOCK_EX | LOCK_NB)) {
            if ($lockFp !== false) {
                fclose($lockFp);
            }

            return ['ok' => true, 'state' => $state];
        }

        @ini_set('memory_limit', '512M');
        @set_time_limit(0);

        $budget = $budget ?? self::BUDGET_SECONDS;
        $start = microtime(true);

        try {
            $pdo = DB::connection()->getPdo();
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 0;');

            while (microtime(true) - $start < $budget && $state['status'] === 'running') {
                if ($state['phase'] === 'sql') {
                    if ($this->sqlStep($state, $pdo) === 'done') {
                        $state['phase'] = $state['files_cursor'] < count($state['files']) ? 'files' : 'done';
                    }
                } elseif ($state['phase'] === 'files') {
                    // فاز ۲۶۰ — یک بار بازکردن ZIP و پردازش چند ورودی تا آخر مهلت
                    $this->fileStep($state, $start + $budget);
                } else {
                    break;
                }
            }

            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1;');
        } catch (\Throwable $e) {
            $state['status'] = 'error';
            $state['error'] = $this->shortError($e);
            $this->note($state, 'خطای پردازش: '.$this->shortError($e));
            // بافرهای موقت را دور بریز — ردیف‌هایش هنوز چک‌پوینت نشده‌اند و تیک بعدی دوباره پردازش می‌کند
            unset($state['_pending']);
        }

        if ($state['phase'] === 'done' && $state['status'] === 'running') {
            $state['status'] = 'done';
            $state['finished_at'] = now()->timestamp;
            $this->finalize($state);
        }

        $state['updated_at'] = now()->timestamp;
        $this->writeState($state);

        flock($lockFp, LOCK_UN);
        fclose($lockFp);

        return ['ok' => true, 'state' => $state];
    }

    /**
     * فاز ۲۶۰ — پالس کرون: اگر بازیابی فعالی در جریان است، تا بودجه‌ی ۴۵ ثانیه کار می‌کند.
     * با این، بازیابی حتی با بسته‌شدن مرورگر هم ادامه می‌یابد و فایل‌های بزرگ
     * بسیار سریع‌تر تمام می‌شوند (کرن هاست هر دقیقه این را صدا می‌زند).
     * بدون بازیابی فعال فقط یک خواندن سبک وضعیت‌ها انجام می‌شود — سربار ناچیز.
     */
    public function pulseTick(): void
    {
        $state = $this->activeState();

        if ($state === null || (string) $state['status'] !== 'running') {
            return;
        }

        $before = (int) ($state['sql_done'] ?? 0) + (int) ($state['files_done'] ?? 0);

        $result = $this->processTick((string) $state['token'], self::PULSE_BUDGET_SECONDS);

        if (empty($result['ok']) || ! is_array($result['state'] ?? null)) {
            return;
        }

        $s = $result['state'];
        $after = (int) ($s['sql_done'] ?? 0) + (int) ($s['files_done'] ?? 0);

        // لاگ فقط وقتی پالس واقعاً پیشرفت تولید کرد (نه قفل-اشغال) — برای ردیابی روی هاست
        if ($after > $before) {
            \Illuminate\Support\Facades\Log::info('restore-pulse: progress', [
                'token' => $state['token'],
                'percent' => $this->progressOf($s),
            ]);
        }
    }

    /* ================================================================
     |  مدیریت وضعیت‌ها
     ================================================================ */

    public function state(string $token): ?array
    {
        return $this->readState($token);
    }

    /** آخرین وضعیت (هر وضعیتی) برای نمایش در صفحه */
    public function lastState(): ?array
    {
        $best = null;
        $bestTs = -1;

        foreach ($this->allStates() as $state) {
            $ts = (int) ($state['created_at'] ?? 0);

            if ($ts > $bestTs) {
                $bestTs = $ts;
                $best = $state;
            }
        }

        return $best;
    }

    /** وضعیت «در حال اجرا»ی زنده (با ضربان تازه) */
    public function activeState(): ?array
    {
        foreach ($this->allStates() as $state) {
            if ($state['status'] === 'running'
                && (now()->timestamp - (int) $state['updated_at']) < self::STALE_SECONDS) {
                return $state;
            }
        }

        return null;
    }

    /** درصد پیشرفت ۰ تا ۱۰۰ بر اساس بایت‌های پردازش‌شده */
    public function progressOf(array $state): int
    {
        $total = max(1, (int) ($state['total'] ?? 1));
        $done = (int) ($state['sql_done'] ?? 0) + (int) ($state['files_done'] ?? 0);

        return (int) min(100, floor(100 * $done / $total));
    }

    /** لغو — وضعیت‌های درج‌شده باقی می‌مانند (هیچ چیز حذف نمی‌شود)؛ دامپ برای «ادامه» نگه داشته می‌شود */
    public function cancel(string $token): bool
    {
        $state = $this->readState($token);

        if ($state === null) {
            return false;
        }

        if ($state['status'] === 'running') {
            $state['status'] = 'cancelled';
            $state['updated_at'] = now()->timestamp;
            $this->writeState($state);
        }

        return true;
    }

    /** ادامه پس از خطا/لغو — از آخرین چک‌پوینت */
    public function resume(string $token): bool
    {
        $state = $this->readState($token);

        if ($state === null) {
            return false;
        }

        if (in_array($state['status'], ['error', 'cancelled'], true)) {
            if ($state['status'] === 'cancelled' && ! empty($state['sql_path']) && ! is_file($state['sql_path'])) {
                // دامپ پس از لغو پاک شده — ادامه ممکن نیست؛ شروع تازه لازم است
                return false;
            }

            $state['status'] = 'running';
            $state['error'] = null;
            $state['updated_at'] = now()->timestamp;
            $this->writeState($state);

            return true;
        }

        return false;
    }

    /** پاک‌سازی کامل وضعیت و فایل‌های موقت */
    public function clear(string $token): void
    {
        $dir = $this->stateDir();

        foreach ([$dir.'/'.$token.'.json', $dir.'/'.$token.'.lock', $dir.'/'.$token.'.sql'] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }

    /* ================================================================
     |  گام SQL — خواندن استریمی + اجرای داده‌محور
     ================================================================ */

    /**
     * پردازش یک بلوک از دامپ SQL (حداقل یک دستور کامل یا تا EOF)
     * خروجی: 'progress' یا 'done'
     */
    private function sqlStep(array &$state, \PDO $pdo): string
    {
        $path = (string) $state['sql_path'];

        if ($path === '' || ! is_file($path)) {
            return 'done';
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            return 'done';
        }

        fseek($handle, 0, SEEK_END);
        $size = ftell($handle);
        $offset = (int) $state['sql_done'];

        if ($offset >= $size) {
            fclose($handle);

            return 'done';
        }

        fseek($handle, $offset);

        $buffer = '';
        $statements = [];
        $consumed = 0;
        $eof = false;

        // تا یافتن حداقل یک دستور کامل یا رسیدن به انتهای فایل
        while (true) {
            $data = fread($handle, self::READ_CHUNK);

            if ($data === false || $data === '') {
                $eof = feof($handle);
                break;
            }

            $buffer .= $data;

            $extract = $this->extractStatements($buffer, false);
            $statements = $extract[0];
            $consumed = $extract[1];

            if ($statements !== []) {
                $eof = feof($handle);
                break;
            }

            $eof = feof($handle);

            if ($eof || strlen($buffer) >= 64 * 1048576) {
                break; // دستور غول‌آسا یا انتهای فایل (فاز ۲۶۰: سقف ۱۶→۶۴ مگابایت)
            }
        }

        fclose($handle);

        if ($statements === [] && $eof && $buffer !== '') {
            // انتهای فایل — باقیمانده‌ی بدون «;» هم پردازش می‌شود
            $extract = $this->extractStatements($buffer, true);
            $statements = $extract[0];
            $consumed = $extract[1];
        }

        foreach ($statements as $statement) {
            $this->runStatement($state, $pdo, $statement);
        }

        // فاز ۲۶۰ — تخلیهٔ بافرهای درج «قبل از» ثبت چک‌پوینت؛ هیچ ردیفی گم نمی‌شود
        foreach (array_keys($state['_pending'] ?? []) as $pendingTable) {
            $this->pendingFlush($state, $pdo, $pendingTable);
        }

        $state['sql_done'] = $offset + $consumed;

        if (($offset + $consumed) >= $size && ($eof || $consumed === strlen($buffer))) {
            return 'done';
        }

        if ($consumed === 0 && $statements === [] && ! $eof) {
            // هیچ دستور کاملی در ۶۴ مگابایت پیدا نشد — پرش برای جلوگیری از بن‌بست
            // فاز ۲۶۰: دیگر بی‌صدا نیست؛ در گزارش ثبت می‌شود
            $this->note($state, 'دستور SQL غول‌آسا (بیش از ۶۴ مگابایت بدون «;») رد شد.');
            $state['sql_done'] = $size;

            return 'done';
        }

        return 'progress';
    }

    /**
     * جداسازی دستورات کامل از بافر با دقت به نقل‌قول‌ها و کامنت‌ها
     * خروجی: [دستورها, بایت‌های مصرف‌شده] — دُم ناقص برای خواندن بعدی می‌ماند
     */
    private function extractStatements(string $buffer, bool $eof): array
    {
        $statements = [];
        $length = strlen($buffer);
        $start = 0;
        $lastEnd = -1;
        $inSingle = false;
        $inDouble = false;
        $inBacktick = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $buffer[$i];
            $next = $buffer[$i + 1] ?? '';

            if (! $inSingle && ! $inDouble && ! $inBacktick && $char === '-' && $next === '-') {
                $lineEnd = strpos($buffer, "\n", $i);
                $i = $lineEnd === false ? $length : $lineEnd;
                continue;
            }

            if (! $inSingle && ! $inDouble && ! $inBacktick && $char === '/' && $next === '*') {
                $end = strpos($buffer, '*/', $i + 2);
                $i = $end === false ? $length : $end + 1;
                continue;
            }

            if ($char === "'" && ! $inDouble && ! $inBacktick) {
                if ($inSingle && $next === "'") {
                    $i++;
                    continue;
                }
                $inSingle = ! $inSingle;
            } elseif ($char === '"' && ! $inSingle && ! $inBacktick) {
                $inDouble = ! $inDouble;
            } elseif ($char === '`' && ! $inSingle && ! $inDouble) {
                $inBacktick = ! $inBacktick;
            } elseif ($char === '\\' && ($inSingle || $inDouble)) {
                $i++;
                continue;
            }

            if ($char === ';' && ! $inSingle && ! $inDouble && ! $inBacktick) {
                $stmt = trim(substr($buffer, $start, $i - $start));

                if ($stmt !== '') {
                    $statements[] = $stmt;
                }

                $start = $i + 1;
                $lastEnd = $i;
            }
        }

        $consumed = $eof ? $length : $lastEnd + 1;

        if ($eof && $start < $length) {
            $stmt = trim(substr($buffer, $start));

            if ($stmt !== '') {
                $statements[] = $stmt;
            }
        }

        return [$statements, max(0, $consumed)];
    }

    /** اجرای یک دستور دامپ بر اساس نوعش */
    private function runStatement(array &$state, \PDO $pdo, string $statement): void
    {
        // حذف کامنت‌های آغازین (کامنت‌های درون اسپن دستور باقی می‌مانند)
        while (true) {
            $trimmed = ltrim($statement);

            if ($trimmed === '') {
                return;
            }

            if (str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#')) {
                $nl = strpos($trimmed, "\n");
                $statement = $nl === false ? '' : substr($trimmed, $nl + 1);
                continue;
            }

            if (str_starts_with($trimmed, '/*')) {
                $end = strpos($trimmed, '*/');
                $statement = $end === false ? '' : substr($trimmed, $end + 2);
                continue;
            }

            $statement = $trimmed;
            break;
        }

        if ($statement === '') {
            return;
        }

        $upper = strtoupper($statement);

        // تنظیمات جلسه (SET NAMES و ...) — اجرا؛ خطا بی‌اهمیت
        if (str_starts_with($upper, 'SET')) {
            try {
                $pdo->exec($statement);
            } catch (\Throwable) {
            }

            return;
        }

        // CREATE TABLE — ناموجود → ساخت؛ موجود → فقط شمارش (داده‌ها بعداً مقایسه می‌شوند!)
        if (preg_match('/^CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?([a-zA-Z0-9_]+)`?/i', $statement, $m)) {
            $table = $m[1];
            $this->ensureStats($state['tables'], $table);

            if (Schema::hasTable($table)) {
                $state['summary']['tables_skipped']++;

                if (! in_array($table, $state['skipped_tables'], true)) {
                    $state['skipped_tables'][] = $table;
                }

                return;
            }

            try {
                $pdo->exec($statement);
                $state['tables'][$table]['created'] = true;
                $state['summary']['tables_created']++;
            } catch (\Throwable $e) {
                $state['summary']['tables_failed']++;
                $this->note($state, "CREATE {$table}: ".$this->shortError($e));
            }

            return;
        }

        // INSERT — درج داده‌محور با مقایسه‌ی رکورد
        if (preg_match('/^INSERT\s+(?:IGNORE\s+)?INTO\s+`?([a-zA-Z0-9_]+)`?/i', $statement, $m)) {
            $this->mergeInsert($state, $pdo, $m[1], $statement);

            return;
        }

        // DROP / LOCK / ALTER و بقیه — هرگز اجرا نمی‌شوند (هیچ چیز حذف یا تغییر ساختار نمی‌کند)
    }

    /* ================================================================
     |  درج داده‌محور رکوردها
     ================================================================ */

    private function mergeInsert(array &$state, \PDO $pdo, string $table, string $statement): void
    {
        $this->ensureStats($state['tables'], $table);

        $valuesPos = $this->findValuesKeyword($statement);

        if ($valuesPos === false) {
            $this->execWhole($state, $pdo, $table, $statement);

            return;
        }

        $head = rtrim(substr($statement, 0, $valuesPos));
        $valuesPart = substr($statement, $valuesPos);

        /* فاز ۲۶۰ — ریشهٔ طوفان «Duplicate entry» و مرگِ منطق داده‌محور از فاز ۲۵۰:
         * findValuesKeyword جای «بعد از» کلمهٔ VALUES را می‌دهد، پس head با «... ) VALUES»
         * تمام می‌شود؛ regex استخراج ستون‌ها که انتظار پایان با «)» را دارد هرگز match نمی‌شد
         * ⇒ cols همیشه [] بود ⇒ هر INSERT خام با execWhole اجرا می‌شد (خطای ۱۰۶۲ روی
         * رکورد موجود، بدون skip و بدون هیچ مسیر سریع). حالا کلمهٔ VALUES از head حذف می‌شود. */
        if (str_ends_with(strtolower($head), 'values')) {
            $head = rtrim(substr($head, 0, -6));
        }

        // فهرست ستون‌ها از سرآیند
        $cols = [];

        if (preg_match('/\(((?:[^`\)]|`[^`]*`)+)\)\s*$/s', $head, $cm)) {
            $cols = array_map(
                fn ($c) => trim($c, " \t`"),
                $this->splitTopLevel($cm[1], ',')
            );
        }

        $tuples = $this->extractTuples($valuesPart);

        if ($cols === [] || $tuples === []) {
            $this->execWhole($state, $pdo, $table, $statement);

            return;
        }

        // ردیف‌ها: ['vals' => مقادیر تایپ‌گذاری‌شده یا null, 'raw' => متن خام تیول]
        $rows = [];

        foreach ($tuples as $tuple) {
            $raws = $this->splitTopLevel($tuple, ',');

            if (count($raws) !== count($cols)) {
                $rows[] = ['vals' => null, 'raw' => $tuple];
                continue;
            }

            $rows[] = ['vals' => array_map(fn ($raw) => $this->parseValue($raw), $raws), 'raw' => $tuple];
        }

        // جدول ناموجود → همه درج می‌شود (مسیر سریع)
        // فاز ۲۵۶ — نتیجهٔ «موجود بودن» جدول در state کش می‌شود؛ هر INSERT
        // دیگر یک information_schema کوئری اضافه نمی‌پردازد. فقط جواب «موجود»
        // کش می‌شود تا ساخت‌شدنِ بعدیِ جدول وسط بازیابی همچنان دیده شود.
        if (! isset($state['table_cache'])) {
            $state['table_cache'] = [];
        }

        if (! ($state['table_cache'][$table] ?? false)) {
            if (Schema::hasTable($table)) {
                $state['table_cache'][$table] = true;
            } else {
                $this->execWhole($state, $pdo, $table, $statement);

                return;
            }
        }

        // فاز ۲۶۰ — جدول ناموجود → همه درج می‌شود (مسیر خام). نتیجهٔ «موجود بودن»
        // جدول در state کش می‌شود تا هر INSERT یک information_schema کوئری اضافه نپردازد.
        if (! isset($state['table_cache'])) {
            $state['table_cache'] = [];
        }

        if (! ($state['table_cache'][$table] ?? false)) {
            if (Schema::hasTable($table)) {
                $state['table_cache'][$table] = true;
            } else {
                $this->execWhole($state, $pdo, $table, $statement);

                return;
            }
        }

        $pk = $this->primaryKey($state, $table);

        // کلید یکتا با ستون‌های قابل‌مقایسه
        $pkIndexes = null;

        if ($pk !== null) {
            $pkIndexes = [];

            foreach ($pk as $col) {
                $idx = array_search($col, $cols, true);

                if ($idx === false) {
                    $pkIndexes = null;
                    break;
                }

                $pkIndexes[] = $idx;
            }
        }

        if ($pkIndexes !== null) {
            // فاز ۲۶۰ — مسیر اصلی: ردیف‌ها به بافر «بین‌دستوری» همان جدول می‌روند؛
            // هنگام پرشدن بافر (۱۰۰ ردیف / ~۲۵۶KB) با INSERT IGNORE چندردیفی تخلیه می‌شود
            // (خود IGNORE رکورد موجود را رد می‌کند — شمارش دقیق با rowCount؛
            // جدول خالی یا پُر فرقی نمی‌کند — بدون هیچ SELECT پیش‌آزمون).
            $this->pendingRows($state, $pdo, $table, $cols, $rows);

            return;
        }

        // بدون کلید یکتا (یا کلید در فهرست ستون‌ها نیست):
        // فاز ۲۶۰ — جدول خالی → درج بچی بدون مقایسه؛ غیرخالی → مقایسهٔ تطابق کامل
        if ($this->tableIsEmpty($state, $pdo, $table)) {
            $this->batchInsertRows($state, $pdo, $table, $cols, $rows);

            return;
        }

        $this->mergeByFullMatch($state, $pdo, $table, $cols, $rows);
    }

    /* ================================================================
     |  فاز ۲۶۰ — بافر درج بین‌دستوری (کلید موقت؛ هرگز در state ذخیره نمی‌شود)
     ================================================================ */

    /**
     * افزودن ردیف‌ها به بافر جدول + تخلیهٔ خودکار در سقف ۱۰۰ ردیف / ~۲۵۶KB.
     * دامپ ما هر ردیف را یک INSERT جدا می‌نویسد؛ بدون این بافر هر ردیف یک
     * رفت‌وبرگشت جدا با DB می‌شد (همان کندی قدیمی).
     */
    private function pendingRows(array &$state, \PDO $pdo, string $table, array $cols, array $rows): void
    {
        if (! isset($state['_pending'])) {
            $state['_pending'] = [];
        }

        if (! isset($state['_pending'][$table])) {
            $state['_pending'][$table] = ['cols' => null, 'rows' => [], 'bytes' => 0];
        }

        $bucket = $state['_pending'][$table];

        if ($bucket['cols'] !== null && $bucket['cols'] !== $cols && $bucket['rows'] !== []) {
            // فهرست ستون‌ها عوض شد — بچ قبلی را تخلیه کن
            $this->pendingFlush($state, $pdo, $table);
            $bucket = $state['_pending'][$table];
        }

        $bucket['cols'] = $cols;

        foreach ($rows as $row) {
            if ($row['vals'] === null) {
                // تیول ناهم‌خوان با ستون‌ها — بچ را ببند و خام تک‌ردیفی درج کن
                if ($bucket['rows'] !== []) {
                    $this->pendingFlush($state, $pdo, $table);
                    $bucket = $state['_pending'][$table];
                    $bucket['cols'] = $cols;
                }

                $this->execRawTuple($state, $pdo, $table, $cols, $row['raw']);
                continue;
            }

            $rowBytes = 0;

            foreach ($row['vals'] as $vitVal) {
                $rowBytes += is_string($vitVal) ? strlen($vitVal) : 8;
            }

            $bucket['rows'][] = $row['vals'];
            $bucket['bytes'] += $rowBytes + 8 * count($cols);

            if (count($bucket['rows']) >= self::INSERT_BATCH_ROWS || $bucket['bytes'] >= self::INSERT_BATCH_BYTES) {
                $this->pendingFlush($state, $pdo, $table);
                $bucket = $state['_pending'][$table];
                $bucket['cols'] = $cols;
            }
        }

        $state['_pending'][$table] = $bucket;
    }

    /** تخلیهٔ بافر یک جدول به‌صورت INSERT IGNORE چندردیفی (شمارش با rowCount) */
    private function pendingFlush(array &$state, \PDO $pdo, string $table): void
    {
        if (! isset($state['_pending'][$table])) {
            return;
        }

        $bucket = $state['_pending'][$table];

        if ($bucket['rows'] !== [] && $bucket['cols'] !== null) {
            $rows = array_map(fn ($vals) => ['vals' => $vals, 'raw' => ''], $bucket['rows']);
            $this->flushIgnoreBatch($state, $pdo, $table, $bucket['cols'], $rows);
        }

        $state['_pending'][$table] = ['cols' => null, 'rows' => [], 'bytes' => 0];
    }

    /* ================================================================
     |  فاز ۲۶۰ — مسیر سریع جدول خالی (INSERT IGNORE بچی)
     ================================================================ */

    /**
     * آیا جدول خالی است؟ یک بار برای هر جدول در state کش می‌شود.
     * جدولی که همین بازیابی ساخته (created=true) همیشه خالی است — بدون COUNT.
     */
    private function tableIsEmpty(array &$state, \PDO $pdo, string $table): bool
    {
        if (! isset($state['empty_cache'])) {
            $state['empty_cache'] = [];
        }

        if (array_key_exists($table, $state['empty_cache'])) {
            return (bool) $state['empty_cache'][$table];
        }

        $stats = $state['tables'][$table] ?? null;
        $empty = is_array($stats) && ! empty($stats['created']);

        if (! $empty) {
            try {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM `{$table}`");
                $stmt->execute();
                $empty = ((int) $stmt->fetchColumn()) === 0;
                $stmt->closeCursor();
            } catch (\Throwable) {
                $empty = false;
            }
        }

        $state['empty_cache'][$table] = $empty;

        return $empty;
    }

    /**
     * درج همهٔ ردیف‌ها با INSERT IGNORE چندردیفی (بدون هیچ بررسی/مقایسه‌ای).
     * روی جدول خالی IGNORE هیچ تفاوتی در نتیجه ندارد ولی در برابر ردیف‌های
     * تکراری داخل خود دامپ هم امن است؛ شمارش دقیق با rowCount انجام می‌شود.
     */
    private function batchInsertRows(array &$state, \PDO $pdo, string $table, array $cols, array $rows): void
    {
        $pending = [];
        $pendingBytes = 0;

        foreach ($rows as $row) {
            if ($row['vals'] === null) {
                // تیول ناهم‌خوان با ستون‌ها — بچ را ببند و خام تک‌ردیفی درج کن
                if ($pending !== []) {
                    $this->flushIgnoreBatch($state, $pdo, $table, $cols, $pending);
                    $pending = [];
                    $pendingBytes = 0;
                }

                $this->execRawTuple($state, $pdo, $table, $cols, $row['raw']);
                continue;
            }

            $rowBytes = 0;

            foreach ($row['vals'] as $vitVal) {
                $rowBytes += is_string($vitVal) ? strlen($vitVal) : 8;
            }

            $pending[] = $row;
            $pendingBytes += $rowBytes + 8 * count($cols);

            if (count($pending) >= self::INSERT_BATCH_ROWS || $pendingBytes >= self::INSERT_BATCH_BYTES) {
                $this->flushIgnoreBatch($state, $pdo, $table, $cols, $pending);
                $pending = [];
                $pendingBytes = 0;
            }
        }

        if ($pending !== []) {
            $this->flushIgnoreBatch($state, $pdo, $table, $cols, $pending);
        }
    }

    /** اجرای یک بچ INSERT IGNORE چندردیفی + شمارش دقیق با rowCount + فالبک تک‌ردیفی */
    private function flushIgnoreBatch(array &$state, \PDO $pdo, string $table, array $cols, array $rows): void
    {
        if ($rows === []) {
            return;
        }

        $rowSql = '('.rtrim(str_repeat('?,', count($cols)), ',').')';
        $sql = "INSERT IGNORE INTO `{$table}` (`".implode('`, `', $cols).'`) VALUES '
            .rtrim(str_repeat($rowSql.',', count($rows)), ',');

        $flat = [];

        foreach ($rows as $row) {
            foreach ($row['vals'] as $vitVal) {
                $flat[] = $vitVal;
            }
        }

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($flat);
            $inserted = (int) $stmt->rowCount();
            $stmt->closeCursor();

            $state['summary']['rows_added'] += $inserted;
            $state['tables'][$table]['added'] += $inserted;

            // ردیف‌هایی که IGNORE آن‌ها را رد کرد (تکراری داخل دامپ) = skipped
            $skipped = count($rows) - $inserted;

            if ($skipped > 0) {
                $state['summary']['rows_skipped'] += $skipped;
                $state['tables'][$table]['skipped'] += $skipped;
            }
        } catch (\Throwable $e) {
            // فالبک تک‌ردیفی با IGNORE — شمارش دقیق ردیف‌به‌ردیف
            foreach ($rows as $row) {
                $this->insertSingleRowIgnore($state, $pdo, $table, $cols, $row['vals']);
            }
        }
    }

    /** فاز ۲۶۰ — درج تک‌ردیفی با IGNORE؛ فقط خطای واقعی failed می‌شود (تکراری = skipped) */
    private function insertSingleRowIgnore(array &$state, \PDO $pdo, string $table, array $cols, array $vals): void
    {
        $insertStmt = $pdo->prepare("INSERT IGNORE INTO `{$table}` (`".implode('`, `', $cols).'`) VALUES ('
            .rtrim(str_repeat('?,', count($cols)), ',').')');

        try {
            $insertStmt->execute($vals);
            $inserted = (int) $insertStmt->rowCount();
            $insertStmt->closeCursor();

            if ($inserted > 0) {
                $state['summary']['rows_added'] += $inserted;
                $state['tables'][$table]['added'] += $inserted;
            } else {
                $state['summary']['rows_skipped']++;
                $state['tables'][$table]['skipped']++;
            }
        } catch (\Throwable $e) {
            $state['summary']['rows_failed']++;
            $state['tables'][$table]['failed']++;
            $this->note($state, "INSERT {$table}: ".$this->shortError($e));
        }
    }

    /** درج با مقایسه‌ی تطابق کامل ردیف (NULL-safe با <=>) — برای جدول‌های بدون کلید یکتا */
    private function mergeByFullMatch(array &$state, \PDO $pdo, string $table, array $cols, array $rows): void
    {
        $where = '`'.implode('` <=> ? AND `', $cols).'` <=> ?';
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM `{$table}` WHERE {$where}");
        $insertStmt = $pdo->prepare("INSERT INTO `{$table}` (`".implode('`, `', $cols).'`) VALUES ('
            .rtrim(str_repeat('?,', count($cols)), ',').')');

        foreach ($rows as $row) {
            if ($row['vals'] === null) {
                $this->execRawTuple($state, $pdo, $table, $cols, $row['raw']);
                continue;
            }

            $vals = $row['vals'];

            try {
                $checkStmt->execute($vals);
                $count = (int) $checkStmt->fetchColumn();
                $checkStmt->closeCursor();
            } catch (\Throwable $e) {
                $state['summary']['rows_failed']++;
                $state['tables'][$table]['failed']++;
                $this->note($state, "SELECT {$table}: ".$this->shortError($e));
                continue;
            }

            if ($count > 0) {
                $state['summary']['rows_skipped']++;
                $state['tables'][$table]['skipped']++;
                continue;
            }

            try {
                $insertStmt->execute($vals);
                $insertStmt->closeCursor();
                $state['summary']['rows_added']++;
                $state['tables'][$table]['added']++;
            } catch (\Throwable $e) {
                $state['summary']['rows_failed']++;
                $state['tables'][$table]['failed']++;
                $this->note($state, "INSERT {$table}: ".$this->shortError($e));
            }
        }
    }

    /* ================================================================
     |  ابزار پارسر SQL
     ================================================================ */

    /** یافتن کلیدواژه VALUES بیرون از نقل‌قول‌ها — خروجی: جای شروع بخش مقادیر یا false */
    private function findValuesKeyword(string $statement): int|false
    {
        $length = strlen($statement);
        $inSingle = false;
        $inBacktick = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $statement[$i];

            if ($char === "'" && ! $inBacktick) {
                if ($inSingle && ($statement[$i + 1] ?? '') === "'") {
                    $i++;
                    continue;
                }
                $inSingle = ! $inSingle;
            } elseif ($char === '\\' && $inSingle) {
                $i++;
            } elseif ($char === '`' && ! $inSingle) {
                $inBacktick = ! $inBacktick;
            } elseif (! $inSingle && ! $inBacktick) {
                if (strcasecmp(substr($statement, $i, 6), 'VALUES') === 0) {
                    $after = $statement[$i + 6] ?? '';

                    if ($after === ' ' || $after === "\t" || $after === "\r" || $after === "\n" || $after === '(') {
                        return $i + 6;
                    }
                }
            }
        }

        return false;
    }

    /** تیول‌های سطح‌بالای VALUES — متن داخل هر (...) بدون پرانتز */
    private function extractTuples(string $values): array
    {
        $tuples = [];
        $length = strlen($values);
        $depth = 0;
        $start = -1;
        $inSingle = false;
        $inBacktick = false;

        for ($i = 0; $i < $length; $i++) {
            $char = $values[$i];

            if ($char === "'" && ! $inBacktick) {
                if ($inSingle && ($values[$i + 1] ?? '') === "'") {
                    $i++;
                    continue;
                }
                $inSingle = ! $inSingle;
            } elseif ($char === '\\' && $inSingle) {
                $i++;
            } elseif ($char === '`' && ! $inSingle) {
                $inBacktick = ! $inBacktick;
            } elseif (! $inSingle && ! $inBacktick) {
                if ($char === '(') {
                    if ($depth === 0) {
                        $start = $i + 1;
                    }
                    $depth++;
                } elseif ($char === ')') {
                    $depth--;

                    if ($depth === 0 && $start >= 0) {
                        $tuples[] = substr($values, $start, $i - $start);
                        $start = -1;
                    }
                }
            }
        }

        return $tuples;
    }

    /** جداسازی روی جداکننده‌ی سطح‌بالا (بیرون از پرانتز/نقل‌قول) */
    private function splitTopLevel(string $text, string $sep = ','): array
    {
        $parts = [];
        $current = '';
        $depth = 0;
        $inSingle = false;
        $inBacktick = false;
        $length = strlen($text);

        for ($i = 0; $i < $length; $i++) {
            $char = $text[$i];

            if ($char === "'" && ! $inBacktick) {
                if ($inSingle && ($text[$i + 1] ?? '') === "'") {
                    $current .= $char.($text[$i + 1] ?? '');
                    $i++;
                    continue;
                }
                $inSingle = ! $inSingle;
            } elseif ($char === '\\' && $inSingle) {
                $current .= $char.($text[$i + 1] ?? '');
                $i++;
                continue;
            } elseif ($char === '`' && ! $inSingle) {
                $inBacktick = ! $inBacktick;
            } elseif (! $inSingle && ! $inBacktick) {
                if ($char === '(') {
                    $depth++;
                } elseif ($char === ')') {
                    $depth--;
                }
            }

            if ($char === $sep && $depth === 0 && ! $inSingle && ! $inBacktick) {
                $parts[] = $current;
                $current = '';
                continue;
            }

            $current .= $char;
        }

        if (trim($current) !== '') {
            $parts[] = $current;
        }

        return $parts;
    }

    /**
     * مقدار خام SQL برای bind — فاز ۲۶۰: مقدار ساده (string|int|float|null)
     * رشته‌ها unescape می‌شوند ('' و \x)، عدد و NULL تشخیص داده می‌شوند.
     * (قبلاً ['t','v'] برمی‌گرداند که هیچ مصرف‌کننده‌ای باز نمی‌کرد و در bind
     * «Array to string conversion» می‌داد — دومین لایهٔ مرگ منطق داده‌محور.)
     */
    private function parseValue(string $raw): mixed
    {
        $raw = trim($raw);

        if (strcasecmp($raw, 'NULL') === 0) {
            return null;
        }

        $length = strlen($raw);

        if ($length >= 2 && $raw[0] === "'" && $raw[$length - 1] === "'") {
            $inner = substr($raw, 1, -1);
            $out = '';
            $i = 0;
            $len = strlen($inner);

            while ($i < $len) {
                $ch = $inner[$i];

                if ($ch === '\\' && $i + 1 < $len) {
                    $n = $inner[$i + 1];
                    $out .= match ($n) {
                        'n' => "\n",
                        'r' => "\r",
                        't' => "\t",
                        '0' => "\0",
                        'b' => "\x08",
                        'Z' => "\x1a",
                        "'" => "'",
                        '"' => '"',
                        '\\' => '\\',
                        default => $n,
                    };
                    $i += 2;
                    continue;
                }

                if ($ch === "'" && $i + 1 < $len && $inner[$i + 1] === "'") {
                    $out .= "'";
                    $i += 2;
                    continue;
                }

                $out .= $ch;
                $i++;
            }

            return $out;
        }

        if (preg_match('/^-?\d+$/', $raw)) {
            return (int) $raw;
        }

        if (preg_match('/^-?\d+\.\d+(?:[eE][+-]?\d+)?$/', $raw)) {
            return (float) $raw;
        }

        return $raw;
    }

    /* ================================================================
     |  کلید یکتا و مسیرهای جایگزین
     ================================================================ */

    /** کلید اصلی یا اولین کلید یکتای جدول — کش‌شده در وضعیت */
    private function primaryKey(array &$state, string $table): ?array
    {
        if (array_key_exists($table, $state['pk_cache'])) {
            return $state['pk_cache'][$table];
        }

        $pk = null;

        try {
            $rows = DB::select("SHOW INDEX FROM `{$table}`");
            $primaries = [];
            $uniques = [];

            foreach ($rows as $row) {
                $key = $row->Key_name;
                $seq = (int) $row->Seq_in_index;
                $col = $row->Column_name;

                if ($key === 'PRIMARY') {
                    $primaries[$seq] = $col;
                } elseif (! (int) $row->Non_unique) {
                    $uniques[$key][$seq] = $col;
                }
            }

            if ($primaries !== []) {
                ksort($primaries);
                $pk = array_values($primaries);
            } elseif ($uniques !== []) {
                $first = reset($uniques);
                ksort($first);
                $pk = array_values($first);
            }
        } catch (\Throwable) {
            $pk = null;
        }

        $state['pk_cache'][$table] = $pk;

        return $pk;
    }

    /** اجرای خام کل دستور INSERT (مسیر جایگزین برای ساختارهای ناشناخته) */
    private function execWhole(array &$state, \PDO $pdo, string $table, string $statement): void
    {
        $this->ensureStats($state['tables'], $table);

        $rowCount = 1;
        $valuesPos = $this->findValuesKeyword($statement);

        if ($valuesPos !== false) {
            $tuples = $this->extractTuples(substr($statement, $valuesPos));
            $rowCount = max(1, count($tuples));
        }

        try {
            $pdo->exec($statement);
            $state['tables'][$table]['added'] += $rowCount;
            $state['summary']['rows_added'] += $rowCount;
        } catch (\Throwable $e) {
            $state['tables'][$table]['failed'] += $rowCount;
            $state['summary']['rows_failed'] += $rowCount;
            $this->note($state, "INSERT {$table}: ".$this->shortError($e));
        }
    }

    /** درج خام یک تیول با ستون‌های شناخته‌شده */
    private function execRawTuple(array &$state, \PDO $pdo, string $table, array $cols, string $tupleRaw): void
    {
        $sql = "INSERT INTO `{$table}` (`".implode('`, `', $cols).") VALUES ({$tupleRaw})";

        try {
            $pdo->exec($sql);
            $state['tables'][$table]['added']++;
            $state['summary']['rows_added']++;
        } catch (\Throwable $e) {
            $state['tables'][$table]['failed']++;
            $state['summary']['rows_failed']++;
            $this->note($state, "INSERT {$table}: ".$this->shortError($e));
        }
    }

    private function ensureStats(array &$stats, string $table): void
    {
        if (! isset($stats[$table])) {
            $stats[$table] = ['added' => 0, 'skipped' => 0, 'failed' => 0, 'created' => false];
        }
    }

    private function note(array &$state, string $note): void
    {
        if (count($state['failed_notes']) < self::MAX_NOTES && ! in_array($note, $state['failed_notes'], true)) {
            $state['failed_notes'][] = $note;
        }
    }

    /* ================================================================
     |  گام فایل‌ها — بررسی «نام فایل»
     ================================================================ */

    /**
     * فاز ۲۶۰ — پردازش ورودی‌های فایل ZIP تا پایان مهلت با «یک بار بازکردن ZIP»
     * (قبلاً برای هر فایل ZIP کامل باز و بسته می‌شد — با صدها فایل بسیار کند بود)
     */
    private function fileStep(array &$state, float $deadline): void
    {
        if ($state['files_cursor'] >= count($state['files'])) {
            $state['phase'] = 'done';

            return;
        }

        if (! is_file($state['zip'])) {
            $this->note($state, 'فایل ZIP در دسترس نیست — بازیابی فایل‌ها رد شد.');
            $state['files_done'] += array_sum(array_column(array_slice($state['files'], $state['files_cursor']), 'size'));
            $state['files_cursor'] = count($state['files']);
            $state['phase'] = 'done';

            return;
        }

        $zip = new \ZipArchive();

        if ($zip->open($state['zip']) !== true) {
            $this->note($state, 'بازکردن ZIP ناموفق بود — بازیابی فایل‌ها رد شد.');
            $state['files_done'] += array_sum(array_column(array_slice($state['files'], $state['files_cursor']), 'size'));
            $state['files_cursor'] = count($state['files']);
            $state['phase'] = 'done';

            return;
        }

        try {
            while ($state['files_cursor'] < count($state['files'])) {
                $entry = $state['files'][$state['files_cursor']];
                $this->restoreFileEntry($zip, $state, $entry);
                $state['files_cursor']++;
                $state['files_done'] += (int) $entry['size'];

                if (microtime(true) >= $deadline) {
                    break;
                }
            }
        } finally {
            $zip->close();
        }

        if ($state['files_cursor'] >= count($state['files'])) {
            $state['phase'] = 'done';
        }
    }

    private function restoreFileEntry(\ZipArchive $zip, array &$state, array $entry): void
    {
        $summary = &$state['summary'];
        $target = base_path($entry['entry']);

        if (! SiteBackupService::isAllowedRestorePath($target)) {
            $summary['files_failed']++;
            $this->note($state, 'مسیر غیرمجاز: '.$entry['entry']);

            return;
        }

        // بررسی «نام فایل» — فایل موجود رد می‌شود (هیچ بازنویسی‌ای رخ نمی‌دهد)
        if (is_file($target)) {
            $summary['files_skipped']++;

            return;
        }

        $dir = dirname($target);

        if (! is_dir($dir) && ! @mkdir($dir, 0775, true)) {
            $summary['files_failed']++;
            $this->note($state, 'ساخت پوشه ناموفق: '.$entry['entry']);

            return;
        }

        $stream = $zip->getStream($zip->getNameIndex($entry['i']));
        $out = @fopen($target, 'wb');

        if (! $stream || ! $out) {
            $summary['files_failed']++;

            if ($stream) {
                fclose($stream);
            }

            $this->note($state, 'استخراج ناموفق: '.$entry['entry']);

            return;
        }

        stream_copy_to_stream($stream, $out);
        fclose($stream);
        fclose($out);
        @chmod($target, 0664);
        $summary['files_added']++;
    }

    /* ================================================================
     |  نتیجه‌گیری و ابزار وضعیت
     ================================================================ */

    /** نوشتن گزارش نهایی (همان ساختار last-restore.json قدیمی) + پاک‌سازی دامپ موقت */
    private function finalize(array &$state): void
    {
        $report = [
            'file' => basename((string) ($state['filename'] !== '' ? $state['filename'] : $state['zip'])),
            'date' => $state['created_at'],
            'date_jalali' => $this->jalali((int) $state['created_at'], 'Y/m/d H:i'),
            'summary' => $state['summary'],
            'tables' => [],
            'skipped_tables' => $state['skipped_tables'],
            'failed_notes' => array_slice(array_unique($state['failed_notes']), 0, self::MAX_NOTES),
            'manifest' => null,
            'background' => true,
        ];

        foreach ($state['tables'] as $name => $stats) {
            $report['tables'][] = [
                'name' => $name,
                'added' => $stats['added'],
                'skipped' => $stats['skipped'],
                'modified' => 0,
                'failed' => $stats['failed'],
                'created' => $stats['created'],
            ];
        }

        usort($report['tables'], fn ($a, $b) => strcmp($a['name'], $b['name']));

        $dir = storage_path('app/backups');

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        file_put_contents(
            $dir.'/last-restore.json',
            json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        if (! empty($state['sql_path']) && is_file($state['sql_path'])) {
            @unlink($state['sql_path']);
        }
    }

    private function stateDir(): string
    {
        return storage_path('app/backups/'.self::STATE_DIR);
    }

    private function writeState(array $state): void
    {
        // کلیدهای موقت نباید در فایل وضعیت ذخیره شوند
        unset($state['_pkIdx']);
        unset($state['_pending']);

        $dir = $this->stateDir();

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $file = $dir.'/'.$state['token'].'.json';
        $tmp = $file.'.tmp';

        file_put_contents($tmp, json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        rename($tmp, $file);
    }

    private function readState(string $token): ?array
    {
        $token = basename($token);
        $file = $this->stateDir().'/'.$token.'.json';

        if (! is_file($file)) {
            return null;
        }

        $decoded = json_decode((string) file_get_contents($file), true);

        return is_array($decoded) ? $decoded : null;
    }

    /** همه‌ی وضعیت‌های معتبر موجود */
    private function allStates(): array
    {
        $dir = $this->stateDir();

        if (! is_dir($dir)) {
            return [];
        }

        $states = [];

        foreach (glob($dir.'/*.json') as $file) {
            if (str_ends_with($file, '.tmp')) {
                continue;
            }

            $decoded = json_decode((string) file_get_contents($file), true);

            if (is_array($decoded) && ! empty($decoded['token'])) {
                $states[] = $decoded;
            }
        }

        return $states;
    }

    /** پاک‌سازی وضعیت‌های قدیمی + علامت‌گذاری بازیابی‌های مرده */
    private function gc(): void
    {
        foreach ($this->allStates() as $state) {
            $status = (string) ($state['status'] ?? '');
            $updated = (int) ($state['updated_at'] ?? 0);
            $idle = now()->timestamp - $updated;

            if ($status === 'running' && $idle > self::STALE_SECONDS) {
                $state['status'] = 'error';
                $state['error'] = 'بازیابی نیمه‌کاره ماند (بدون ضربان). رکوردها و فایل‌های درج‌شده باقی‌اند؛ با «شروع دوباره» موارد جدید درج می‌شوند و موارد موجود رد می‌شوند.';
                $state['updated_at'] = now()->timestamp;
                $this->writeState($state);

                continue;
            }

            if ($status !== 'running' && $idle > 86400) {
                $this->clear((string) $state['token']);
            }
        }
    }

    private function shortError(\Throwable $e): string
    {
        return mb_substr($e->getMessage(), 0, 180);
    }

    private function jalali(int $timestamp, string $format): string
    {
        try {
            return \Morilog\Jalali\Jalalian::fromDateTime(\Carbon\Carbon::createFromTimestamp($timestamp))->format($format);
        } catch (\Throwable) {
            return date('Y/m/d H:i', $timestamp);
        }
    }
}
