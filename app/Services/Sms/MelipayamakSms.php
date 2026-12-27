<?php

namespace App\Services\Sms;

use App\Contracts\SmsContract;
use App\Contracts\SmsNotificationContract;
use Exception;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class MelipayamakSms extends SmsService implements SmsContract, SmsNotificationContract
{
    /**
     * ملی پیامک — ارسال پترن‌محور از طریق REST «BaseServiceNumber».
     * ==================================================================
     * پورت از پیاده‌سازی تأییدشدهٔ پروژهٔ insta-shop (v0.60/v0.61):
     *  • ملی‌پیامک دیگر رمز عبور پنل را نمی‌پذیرد — «الزام استفاده از ApiKey
     *    به جای رمز عبور در استفاده از API». پارامتر «password» در REST باید
     *     «کلید API وب‌سرویس» از تنظیمات وب‌سرویس پنل باشد.
     *  • کلید تنظیمات جدید: MELIPAYAMAK_PANEL_API_KEY (برچسب «کلید API (ApiKey)»).
     *    مقدار قدیمی MELIPAYAMAK_PANEL_PASSWORD تا اولین ذخیرهٔ مدیر به‌عنوان
     *    فال‌بک خوانده می‌شود تا پنل‌های فعلی هیچ ارسالی را از دست ندهند.
     *  • ترنسپورت: همان قرارداد SDK رسمی (melipayamak/php 2.0.5 →
     *    SmsRest::execute → http_build_query) یعنی FORM-URLENCODED با بدنهٔ
     *    {username, password, text, to, bodyId} — بدنهٔ JSON توسط فایروال/پروکسی
     *    برخی هاست‌ها پیش از رسیدن به سامانه رد می‌شود (صفحهٔ «Bad Request»).
     *  • کدهای خطای مستند به پیام فارسیِ قابل‌اقدام نگاشت می‌شوند (RetStatus=35
     *    همان نشانهٔ رد احراز هویت بدون ApiKey است).
     */

    /** کد «Value» پاسخ BaseServiceNumber → راهنمای فارسی (مستند رسمی) */
    private const VALUE_ERRORS = [
        '-112' => 'دسترسی وب‌سرویس برای این حساب غیرفعال است — در پنل ملی‌پیامک فعال کنید.',
        '-111' => 'IP سرور مجاز نیست — در پنل ملی‌پیامک (تنظیمات وب‌سرویس) IP سرور سایت را مجاز کنید.',
        '-110' => 'استفاده از ApiKey الزامی است — در فیلد «کلید API (ApiKey)» باید کلید API از تنظیمات وب‌سرویس پنل ملی‌پیامک وارد شود، نه رمز ورود پنل.',
        '-109' => 'تنظیم IP مجاز برای API الزامی است — در پنل ملی‌پیامک IP سرور سایت را در تنظیمات وب‌سرویس ثبت کنید.',
        '-108' => 'IP سرور به‌دلیل تلاش ناموفق مسدود شده است — از پنل ملی‌پیامک رفع مسدودی کنید.',
        '-10'  => 'ارسال لینک در متغیرهای الگو مجاز نیست.',
        '-6'   => 'خطای داخلی سامانه ملی‌پیامک — بعداً دوباره تلاش کنید.',
        '-5'   => 'متن ارسالی با متغیرهای الگوی پنل همخوانی ندارد — تعداد و ترتیب متغیرهای قالب را با الگوی تأییدشده در پنل ملی‌پیامک یکسان کنید.',
        '-4'   => 'کد پترن (BodyId) صحیح نیست یا هنوز در پنل ملی‌پیامک تأیید نشده است.',
        '-3'   => 'خط ارسال در سامانه تعریف نشده است.',
        '-2'   => 'در هر فراخوانی فقط یک شماره موبایل قابل ارسال است.',
        '-1'   => 'دسترسی به وب‌سرویس خدماتی (BaseServiceNumber) برای این حساب غیرفعال است — در پنل ملی‌پیامک فعال کنید.',
        '0'    => 'نام کاربری یا کلید API صحیح نیست (رمز ورود پنل به‌جای کلید API پذیرفته نمی‌شود).',
        '2'    => 'اعتبار پنل ملی‌پیامک کافی نیست.',
        '6'    => 'سامانه ملی‌پیامک در حال به‌روزرسانی است.',
        '7'    => 'متن حاوی کلمه فیلترشده است.',
        '10'   => 'حساب ملی‌پیامک فعال نیست.',
        '11'   => 'ارسال انجام نشد.',
        '12'   => 'مدارک حساب ملی‌پیامک کامل نیست.',
        '18'   => 'شماره موبایل گیرنده معتبر نیست.',
        '19'   => 'سقف ارسال روزانه API تکمیل شده است.',
    ];

    /** راهنمای همیشگی برای RetStatus=35 (نشانهٔ مهاجرت احراز هویت به ApiKey) */
    private const RET_35_HINT = 'درخواست نامعتبر (RetStatus=35): ملی‌پیامک اکنون فقط با ApiKey احراز هویت می‌کند — کلید API را از تنظیمات وب‌سرویس پنل ملی‌پیامک بگیرید و در فیلد «کلید API (ApiKey)» تنظیمات پیامک وارد کنید؛ رمز ورود پنل قبلاً پذیرفته نمی‌شود.';

    public function send()
    {
        $method    = $this->method();
        $data      = $this->$method();
        $input_data = $data['input_data'];
        $mobile    = $this->mobile();
        $bodyId    = $data['bodyId'];

        /* کلید API جدید + فال‌بک به رمز قدیمی تا پیش از ذخیرهٔ مدیر هیچ قطعی رخ ندهد */
        $username = trim((string) option('MELIPAYAMAK_PANEL_USERNAME'));
        $apiKey   = trim((string) option('MELIPAYAMAK_PANEL_API_KEY', ''));

        if ($apiKey === '') {
            $apiKey = trim((string) option('MELIPAYAMAK_PANEL_PASSWORD', ''));
        }

        try {
            if ($username === '' || $apiKey === '') {
                return 'ملی‌پیامک: تنظیمات ناقص است — «نام کاربری» و «کلید API (ApiKey)» را در تنظیمات پیامک وارد کنید. کلید API از پنل ملی‌پیامک → تنظیمات وب‌سرویس گرفته می‌شود؛ رمز ورود پنل به‌جای آن پذیرفته نمی‌شود.';
            }

            if (trim((string) $bodyId) === '') {
                return 'ملی‌پیامک: کد پترن (BodyId) برای این پیامک تنظیم نشده است — در تنظیمات پیامک، تب «پترن‌های ارسال»، کد پترن ملی‌پیامک را وارد کنید؛ ارسال بدون پترن امکان‌پذیر نیست.';
            }

            /* FORM-URLENCODED — قرارداد verbatim SDK رسمی؛ «password» = ApiKey */
            $response = Http::timeout(15)
                ->asForm()
                ->post('https://rest.payamak-panel.com/api/SendSMS/BaseServiceNumber', [
                    'username' => $username,
                    'password' => $apiKey,
                    'text'     => implode(';', array_map('strval', $input_data)),
                    'to'       => $mobile,
                    'bodyId'   => $bodyId,
                ]);

            $json = $response->json();

            if (! is_array($json) || ! array_key_exists('RetStatus', $json)) {
                $body = trim((string) $response->body());
                $hint = '';

                if (str_starts_with(strtoupper($body), '<!DOCTYPE') || str_starts_with(strtoupper($body), '<HTML')) {
                    $hint = ' — سرور به‌جای پاسخ API یک صفحهٔ HTML برگرداند؛ درخواست پیش از رسیدن به سامانهٔ ملی‌پیامک در مسیر شبکه یا فایروال رد شده است. چند دقیقه بعد دوباره تلاش کنید و در صورت تکرار، دسترسی خروجی HTTPS سرور به rest.payamak-panel.com را بررسی کنید.';
                }

                return 'ملی‌پیامک: پاسخ نامعتبر از سرور (خطای اتصال یا شبکه) — '.substr($body, 0, 120).$hint;
            }

            if (! $response->successful()
                || (($json['RetStatus'] ?? null) != 1 || strtoupper((string) ($json['StrRetStatus'] ?? '')) !== 'OK')) {
                return 'ملی‌پیامک: '.$this->describeFailure($json);
            }

            return json_encode($json);
        } catch (ConnectionException $e) {
            return 'ملی‌پیامک: خطای اتصال — '.$e->getMessage();
        } catch (Exception $e) {
            return 'ملی‌پیامک: '.$e->getMessage();
        }
    }

    /** نگاشت پاسخ خطای مستند به پیام فارسیِ قابل‌اقدام */
    private function describeFailure(array $json): string
    {
        $value     = (string) ($json['Value'] ?? '');
        $retStatus = (string) ($json['RetStatus'] ?? '?');
        $ret35     = $retStatus === '35';

        if (($message = self::VALUE_ERRORS[$value] ?? null) !== null) {
            return $message.' (کد: '.$value.')'.($ret35 ? ' — '.self::RET_35_HINT : '');
        }

        if ($ret35) {
            return self::RET_35_HINT;
        }

        return 'خطای ناشناخته (Value='.$value.', RetStatus='.$retStatus.')';
    }

    public function verifyCode()
    {
        return [
            'bodyId'       => option('user_verify_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['code']
            ],
        ];
    }

    public function sellerCreated()
    {
        return [
            'bodyId'       => option('seller_register_pattern_code_melipayamak'),
            'input_data'   => [
                '0'   => $this->data['fullname'],
                '1'   => $this->data['username'],
            ],
        ];
    }

    public function userCreated()
    {
        return [
            'bodyId'       => option('user_register_pattern_code_melipayamak'),
            'input_data'   => [
                '0'   => $this->data['fullname'],
                '1'   => $this->data['username'],
            ],
        ];
    }

    public function orderPaid()
    {
        return [
            'bodyId'       => option('order_paid_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['order_id']
            ],
        ];
    }

    public function sellerOrderPaid()
    {
        return [
            'bodyId'       => option('seller_order_paid_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['order_id']
            ],
        ];
    }

    public function userOrderPaid()
    {
        return [
            'bodyId'       => option('user_order_paid_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['order_id']
            ],
        ];
    }

    // ========== متدهای جدید برای لغو سفارش ==========

    /**
     * ارسال پیامک لغو سفارش به ادمین
     */
    public function orderCancelled()
    {
        return [
            'bodyId'       => option('order_cancelled_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['order_id']
            ],
        ];
    }

    /**
     * ارسال پیامک لغو سفارش به فروشنده
     */
    public function sellerOrderCancelled()
    {
        return [
            'bodyId'       => option('seller_order_cancelled_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['order_id']
            ],
        ];
    }

    /**
     * ارسال پیامک لغو سفارش به کاربر
     */
    public function userOrderCancelled()
    {
        $input_data = [
            '0' => $this->data['order_id']
        ];

        // اضافه کردن دلیل لغو در صورت وجود (index 1)
        if (isset($this->data['reason']) && !empty($this->data['reason'])) {
            $input_data['1'] = $this->data['reason'];
        }

        // اضافه کردن مبلغ برگشتی در صورت وجود (index 2)
        if (isset($this->data['refund_amount']) && $this->data['refund_amount'] > 0) {
            $input_data['2'] = (string) $this->data['refund_amount'];
        }

        return [
            'bodyId'       => option('user_order_cancelled_pattern_code_melipayamak'),
            'input_data'   => $input_data,
        ];
    }

    /**
     * ارسال پیامک برگشت وجه به کیف پول
     */
    public function walletRefund()
    {
        $input_data = [
            '0' => $this->data['amount']
        ];

        // اضافه کردن شماره سفارش در صورت وجود (index 1)
        if (isset($this->data['order_id']) && !empty($this->data['order_id'])) {
            $input_data['1'] = $this->data['order_id'];
        }

        return [
            'bodyId'       => option('wallet_refund_pattern_code_melipayamak'),
            'input_data'   => $input_data,
        ];
    }
    // ========== پایان متدهای جدید ==========

    public function walletAmountDecreased()
    {
        return [
            'bodyId'       => option('wallet_decrease_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['amount']
            ],
        ];
    }

    public function walletAmountIncreased()
    {
        return [
            'bodyId'       => option('wallet_increase_pattern_code_melipayamak'),
            'input_data'   => [
                '0' => $this->data['amount']
            ],
        ];
    }

    public function sendMessageUsers()
    {
        return [
            'bodyId' => option('user_message_pattern_code'),
            'input_data'   =>  $this->data,
        ];
    }

    /** هشدار کاهش قیمت (الگو: price_alert_pattern_code — ۰=عنوان، ۱=قیمت) */
    public function priceAlert()
    {
        return [
            'bodyId'       => option('price_alert_pattern_code'),
            'input_data'   => [
                '0' => $this->data['title'],
                '1' => $this->data['price'],
            ],
        ];
    }

    /** یادآور سبد خرید رهاشده (پکیج MarketingMessaging؛ الگو: cart_recovery_pattern_code با متغیرهای name، items و total) */
    public function cartRecovery()
    {
        return [
            'bodyId'       => option('cart_recovery_pattern_code'),
            'input_data'   => [
                '0' => $this->data['name'],
                '1' => $this->data['items'],
                '2' => $this->data['total'],
            ],
        ];
    }

    /** کمپین پیامکی مارکتینگ (پکیج MarketingMessaging؛ متغیرهای name و store)
     * کد پترن اختصاصی کمپین (data.pattern_code) مقدم بر پترن پیش‌فرض option است */
    public function marketingCampaign()
    {
        return [
            'bodyId'       => $this->data['pattern_code'] ?? option('marketing_campaign_pattern_code'),
            'input_data'   => [
                '0' => $this->data['name'],
                '1' => $this->data['store'],
            ],
        ];
    }

    /** پکیج لجستیک: ارسال مرسوله (shipment_sent_pattern_code با متغیرهای {0}name، {1}order، {2}code) */
    public function shipmentSent()
    {
        return [
            'bodyId'       => option('shipment_sent_pattern_code'),
            'input_data'   => [
                '0' => $this->data['name'],
                '1' => $this->data['order'],
                '2' => $this->data['code'],
            ],
        ];
    }

    /** پکیج لجستیک: تحویل مرسوله (shipment_delivered_pattern_code با متغیرهای {0}name، {1}order، {2}code) */
    public function shipmentDelivered()
    {
        return [
            'bodyId'       => option('shipment_delivered_pattern_code'),
            'input_data'   => [
                '0' => $this->data['name'],
                '1' => $this->data['order'],
                '2' => $this->data['code'],
            ],
        ];
    }
}
