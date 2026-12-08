<?php

namespace App\Services\Captcha;

use App\Services\SecuritySettings;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/*
 * درایور Google reCAPTCHA v2 (Checkbox)
 * ==================================================================
 * ویجت سمت کلاینت (www.google.com/recaptcha/api.js) + راستی‌آزمایی
 * سمت سرور با siteverify. کلیدها از تب «امنیت» تنظیمات برنامه‌نویس
 * خوانده می‌شوند.
 *
 * قرارداد امنیتی: fail-closed — کلید ناقص، توکن خالی، خطای شبکه یا
 * پاسخ غیرقابل‌اعتماد همگی = رد.
 *
 * فیلد فرم: captcha_token (همان‌طور که CaptchaManager::fieldFor برای
 * درایورهای ابری تعریف شده)؛ Google نام اصلی «g-recaptcha-response» را
 * هم می‌فرستد که requestValue آن را هم می‌پذیرد.
 */
class RecaptchaService
{
    private const VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    /** کلیدها ست شده باشند؟ (بدون آن‌ها ویجت رندر نمی‌شود و verify همیشه رد می‌کند) */
    public function configured(): bool
    {
        return SecuritySettings::recaptchaSiteKey() !== ''
            && SecuritySettings::recaptchaSecret() !== '';
    }

    public function siteKey(): string
    {
        return SecuritySettings::recaptchaSiteKey();
    }

    public function verify(?string $token): bool
    {
        $token = trim((string) $token);

        if ($token === '' || ! $this->configured()) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(8)
                ->connectTimeout(5)
                ->post(self::VERIFY_URL, [
                    'secret'   => SecuritySettings::recaptchaSecret(),
                    'response' => $token,
                    'remoteip' => (string) (request()?->ip() ?? ''),
                ]);

            if (! $response->successful()) {
                Log::warning('reCAPTCHA siteverify HTTP error', ['status' => $response->status()]);

                return false;
            }

            return (bool) ($response->json('success') ?? false);
        } catch (Throwable $e) {
            Log::warning('reCAPTCHA siteverify failed', ['error' => $e->getMessage()]);

            return false; // قطع شبکه با سرور Google = رد (fail-closed)
        }
    }
}
