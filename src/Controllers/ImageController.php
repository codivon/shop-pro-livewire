<?php

namespace Themes\NexusTheme\src\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver as GdDriver;
use Symfony\Component\HttpFoundation\Response;

/**
 * فاز ۲۸۵ — خط لولهٔ تصویر پاسخگو (ریشهٔ «Improve image delivery ~۳۳۲۷KB»
 * و «Avoid enormous network payloads ~۷۵۸۳KB» در گزارش PageSpeed):
 *
 * تصاویر آپلودی با «ابعاد اصلی» سرو می‌شدند (لپ‌تاپ ۳۰۰۰×۴۵۰۰ ۵۱۲KB، لوگو
 * ۲۰۰۷×۶۴۷ ۱۱۳KB، کارت‌های محصول ۸۰۰×۸۰۰ ۱۰۷KB …) در حالی که جعبهٔ نمایش
 * آن‌ها ۹۰ تا ۶۰۰ پیکسل است. این کنترلر نسخهٔ تغییراندازه‌شدهٔ WebP را
 * یک‌بار می‌سازد و در public/imgcache/{preset}/{path}.webp می‌نویسد؛
 * درخواست‌های بعدی بدون PHP (RewriteCond !-f در public/.htaccess فقط
 * فایل‌های ناموجود را به index.php می‌فرستد) مستقیم از دیسک سرو می‌شوند.
 *
 * قرارداد URL:  /img/{preset}/{path}
 *   preset = [c]{W}x{H}   →  W×H
 *   • بدون پیشوند c  = scaleDown (جا شدن در جعبه، حفظ نسبت، بدون بزرگ‌سازی)
 *   • با پیشوند c   = cover (برش مرکزی به دقیقاً W×H — برای بنر/اسلایدر)
 *   path = مسیر نسبی فایل داخل public (مثل uploads/products/x.jpg)
 *
 * امنیت:
 *   • path هرگز نمی‌تواند از public بیرون بزند (نرمال‌سازی + گارد traversal)
 *   • فقط پسوندهای تصویری مجاز
 *   • پریست با الگوی سخت‌گیرانه اعتبارسنجی می‌شود
 */
class ImageController extends Controller
{
    /** حداکثر ابعاد مجاز (دفاعی؛ درخواست‌های غول‌پیکر نمی‌سازد) */
    private const MAX_W = 2560;
    private const MAX_H = 2560;

    /** پسوندهای مجاز ورودی */
    private const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'bmp'];

    public function resize(Request $request, string $preset, string $path): Response
    {
        /* ۱) اعتبارسنجی پریست: [c]WxH — اعداد صحیح ۸ تا ۲۵۶۰ */
        if (! preg_match('/^(c)?(\d{1,4})x(\d{1,4})$/i', $preset, $m)) {
            abort(404);
        }
        $crop = strtolower((string) $m[1]) === 'c';
        $w = (int) $m[2];
        $h = (int) $m[3];
        if ($w < 8 || $h < 8 || $w > self::MAX_W || $h > self::MAX_H) {
            abort(404);
        }

        /* ۲) نرمال‌سازی مسیر + گارد traversal — فقط داخل public مجاز است */
        $path = str_replace('\\', '/', $path);
        $path = preg_replace('#/+#', '/', $path) ?? $path;
        if (Str::contains($path, ['..', "\0"])) {
            abort(404);
        }
        $path = ltrim($path, '/');
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($ext, self::ALLOWED_EXT, true)) {
            abort(404);
        }

        $absolute = public_path($path);
        $realBase = realpath(public_path());
        $realFile = realpath($absolute);
        /* فاز ۲۰ — public/themes/{تم} ممکن است symlink زندهٔ دارایی تم باشد؛
           در آن حالت realpath فایل بیرون از public می‌افتد و این گارد همهٔ
           درخواست‌های خط لولهٔ تصویر را ۴۰۴ می‌کرد. ریشهٔ واقعی هر تم هم
           به‌عنوان مبنای مجاز پذیرفته می‌شود (گارد traversal با گارد '..'
           بالاتر پوشش داده شده است). */
        $allowedRoots = [$realBase];
        foreach ((array) glob(public_path('themes') . '/*', GLOB_ONLYDIR) as $themeDir) {
            $themeReal = realpath($themeDir);
            if ($themeReal) {
                $allowedRoots[] = $themeReal;
            }
        }
        $pathAllowed = false;
        foreach ($allowedRoots as $root) {
            if ($root && $realFile && str_starts_with($realFile, $root . DIRECTORY_SEPARATOR)) {
                $pathAllowed = true;
                break;
            }
        }
        if (!$realFile || !$pathAllowed || !is_file($realFile)) {
            abort(404);
        }

        /* ۳) مسیر کش — ساختار پوشه حفظ می‌شود تا قابل بازرسی باشد */
        $cacheRel = 'imgcache/' . $preset . '/' . preg_replace('#\.[a-z0-9]+$#i', '', $path) . '.webp';
        $cacheAbs = public_path($cacheRel);

        /* ۴) اگر کش جدیدتر یا هم‌سن فایل مبناست، مستقیم سرو (بدون PHP سنگین) */
        if (is_file($cacheAbs) && filemtime($cacheAbs) >= filemtime($realFile)) {
            return $this->webpResponse($cacheAbs);
        }

        /* ۵) تولید — با قفل کوتاه تا چند درخواست هم‌زمان یک فایل نسازند؛
              خطای GD/حافظه هرگز نباید صفحهٔ شکست بدهد: فالبک = فایل اصلی */
        try {
            if (! is_dir(dirname($cacheAbs))) {
                @mkdir(dirname($cacheAbs), 0755, true);
            }

            $lockPath = storage_path('framework/cache/imgcache-' . sha1($cacheRel) . '.lock');
            $lockFp = @fopen($lockPath, 'c');
            $locked = $lockFp ? @flock($lockFp, LOCK_EX) : false;

            /* پس از گرفتن قفل دوباره چک کش (دومین درخواست صبر کرده) */
            if (!(is_file($cacheAbs) && filemtime($cacheAbs) >= filemtime($realFile))) {
                $manager = new ImageManager(new GdDriver());
                $image = $manager->read($realFile);

                if ($crop) {
                    $image->cover(min($w, self::MAX_W), min($h, self::MAX_H));
                } else {
                    $image->scaleDown(min($w, self::MAX_W), min($h, self::MAX_H));
                }

                $encoded = $image->toWebp(quality: 82);
                $encoded->save($cacheAbs);
                @chmod($cacheAbs, 0644);
            }

            if ($lockFp) {
                @flock($lockFp, LOCK_UN);
                @fclose($lockFp);
            }

            if (is_file($cacheAbs)) {
                return $this->webpResponse($cacheAbs);
            }
        } catch (\Throwable $imgException) {
            report($imgException);
        }

        /* ۶) فالبک: نسخهٔ اصلی (سایت هرگز تصویر ندارد نمی‌ماند) */
        return response()->file($realFile, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    private function webpResponse(string $absolute): Response
    {
        return response()->file($absolute, [
            'Content-Type'  => 'image/webp',
            'Cache-Control' => 'public, max-age=31536000, immutable',
        ]);
    }
}
