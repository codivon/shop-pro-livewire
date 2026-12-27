<?php

return [

    'api_url' => 'http://webtpro.ir/api/v1',

    'admin_route_prefix' => env('ADMIN_ROUTE_PREFIX'),

    'current_theme' => env('CURRENT_THEME', 'WeblakShop'),

    /*
     * فشرده‌سازی لایهٔ اطمینان پاسخ‌های متنی (CompressResponse).
     * روی هاست‌هایی که mod_deflate/brotli ندارند، HTML چندصدکیلوبایتی پنل و
     * پاسخ‌های آپدیت Livewire خام منتقل می‌شوند و تعامل‌ها کند حس می‌شوند.
     * پیش‌فرض روشن؛ اگر هاست خودش فشرده می‌کند این میدلور بی‌اثر است.
     */
    'compress_responses' => env('RESPONSE_COMPRESSION', true),

    'permissions' => [

        'admins' => [
            'title' => 'مدیریت مدیران',
            'values' => [
                'index' => 'لیست مدیران',
                'view' => 'مشاهده مدیر',
                'create' => 'ایجاد مدیر',
                'update' => 'ویرایش مدیر',
                'delete' => 'حذف مدیر',
                'export' => 'خروجی گرفتن',
            ],
        ],
        'sessions' => [
            'title' => 'مدیریت نشست های فعال',
            'values' => [
                'index' => 'لیست نشست های فعال',
                'exit' => 'خروج دادن',
                'blocked' => 'مسدود سازی',
            ],
        ],
        'pulse' => [
            'title' => 'سنجه‌های سیستمی',
            'values' => [
                'monitor' => 'نمایش وضعیت لحظه‌ای سیستم',
            ],
        ],
        'activity-log' => [
            'title' => 'فعالیت های اخیر',
            'values' => [
                'index' => 'لیست فعالیت ها',
            ],
        ],
        'users' => [
            'title' => 'مدیریت کاربران',
            'values' => [
                'index' => 'لیست کاربران',
                'view' => 'مشاهده کاربر',
                'create' => 'ایجاد کاربر',
                'update' => 'ویرایش کاربر',
                'delete' => 'حذف کاربر',
                'export' => 'خروجی گرفتن',
                'wallet' => 'مدیریت کیف پول',
            ],
        ],

        'posts' => [
            'title' => 'مدیریت نوشته ها',
            'values' => [
                'index' => 'لیست نوشته ها',
                'details' => 'جزئیات نوشته',
                'create' => 'ایجاد نوشته',
                'createAi' => 'ایجاد نوشته توسط هوش مصنویی',
                'update' => 'ویرایش نوشته',
                'delete' => 'حذف نوشته',
                'category' => 'مدیریت دسته بندی ها',
                'comments' => 'مدیریت دیدگاه ها',
            ],
        ],
        'packages' => [
            'title' => 'بازار (پکیج و قالب)',
            'values' => [
                'index' => 'پکیج‌ها و قالب‌ها',
                'installed' => 'پکیج های نصب شده',
            ],
        ],

        'products' => [
            'title' => 'مدیریت محصولات',
            'values' => [
                'index' => 'لیست محصولات',
                'create' => 'ایجاد محصول',
                'update' => 'ویرایش محصول',
                'details' => 'جزئیات محصول',
                'delete' => 'حذف محصول',
                'export' => 'خروجی گرفتن',
                'category' => 'مدیریت دسته بندی ها',
                'spectypes' => 'مدیریت نوع مشخصات',
                'sizetypes' => 'مدیریت سایزبندی ها',
                'stock-notify' => 'مدیریت لیست اطلاع از موجودی',
                'price-alert' => 'مدیریت هشدار کاهش قیمت',
                'brands' => 'مدیریت برندها',
                'prices' => 'قیمت ها',
                'pricesGroup' => 'تغییر گروهی قیمت',
                'reviews' => 'مدیریت دیدگاه ها',
                'comments' => 'مدیریت پرسش و پاسخ ها',
            ],
        ],
        'warehouses' => [
            'title' => 'مدیریت انبارها',
            'values' => [
                'index' => 'لیست انبارها',
                'create' => 'ایجاد انبار',
                'update' => 'ویرایش انبار',
                'show' => 'نمایش انبار',
                'delete' => 'حذف انبار',
                'export' => 'خروجی گرفتن از انبار',
                'movements' => 'تاریخچه انبار',
                'movements_export' => 'خروجی گرفتن از تاریخچه انبار',
            ],
        ],
        'sellers' => [
            'title' => 'مدیریت فروشندگان',
            'values' => [
                'index' => 'لیست فروشندگان',
                'view' => 'مشاهده فروشنده',
                'update' => 'ویرایش فروشنده',
                'delete' => 'حذف فروشنده',
                'export' => 'خروجی گرفتن',
                'wallet' => 'مدیریت کیف پول',
                'products' => 'لیست محصولات',
                'orders' => 'لیست سفارشات',
                'orders.export' => 'خروجی گرفتن سفارشات',
            ],
        ],

        'request_deposit' => 'درخواستی واریز وجه',

        'payments.transactions.seller_deposit' => 'لیست واریزی فروشندگان',

        'discounts' => [
            'title' => 'مدیریت تخفیف ها',
            'values' => [
                'index' => 'لیست تخفیف ها',
                'create' => 'ایجاد تخفیف',
                'update' => 'ویرایش تخفیف',
                'delete' => 'حذف تخفیف',
            ],
        ],

        'attributes' => [
            'title' => 'مدیریت ویژگی ها',
            'values' => [
                'groups.index' => 'لیست گروه ویژگی ها',
                'groups.show' => 'مشاهده گروه ویژگی',
                'groups.create' => 'ایجاد گروه ویژگی',
                'groups.update' => 'ویرایش گروه ویژگی',
                'groups.delete' => 'حذف گروه ویژگی',

                'index' => 'لیست ویژگی ها',
                'create' => 'ایجاد ویژگی',
                'update' => 'ویرایش ویژگی',
                'delete' => 'حذف ویژگی',
            ],
        ],

        'filters' => [
            'title' => 'مدیریت فیلترها',
            'values' => [
                'index' => 'لیست فیلترها',
                'create' => 'ایجاد فیلتر',
                'update' => 'ویرایش فیلتر',
                'delete' => 'حذف فیلتر',
            ],
        ],

        'orders' => [
            'title' => 'مدیریت سفارشات',
            'values' => [
                'index' => 'لیست سفارشات',
                'create' => 'افزودن سفارش جدید',
                'view' => 'مشاهده سفارش',
                'update' => 'ویرایش سفارش',
                'delete' => 'حذف سفارش',
                'export' => 'خروجی گرفتن',
            ],
        ],

        'returns' => [
            'title' => 'مدیریت مرجوعی',
            'values' => [
                'index' => 'لیست مرجوعی‌ها',
                'show' => 'مشاهده مرجوعی',
                'approve' => 'تأیید مرجوعی',
                'received' => 'ثبت دریافت کالا',
                'complete' => 'تکمیل مرجوعی',
                'reject' => 'رد مرجوعی',
                'reasons' => 'مدیریت دلایل مرجوعی',
                'reasons.store' => 'افزودن دلیل مرجوعی',
                'reasons.destroy' => 'حذف دلیل مرجوعی',
                'reasons.toggle' => 'تغییر وضعیت دلیل مرجوعی',
            ],
        ],

        'carriers' => [
            'title' => 'مدیریت حمل و نقل',
            'values' => [
                'provinces.index' => 'لیست استان ها',
                'provinces.update' => 'ویرایش استان',
                'provinces.delete' => 'حذف استان',
                'provinces.create' => 'ایجاد استان',
                'provinces.show' => 'مشاهده استان',
                'cities.update' => 'ویرایش شهر',
                'cities.delete' => 'حذف شهر',
                'cities.create' => 'ایجاد شهر',
            ],
        ],

        'tags' => [
            'title' => 'مدیریت تگ ها',
            'values' => [
                'index' => 'لیست تگ ها',
                'create' => 'ایجاد تگ',
                'update' => 'ویرایش',
                'show' => 'جزئیات',
                'delete' => 'حذف تگ',
            ],
        ],

        'sliders' => [
            'title' => 'مدیریت اسلایدرها',
            'values' => [
                'index' => 'لیست اسلایدرها',
                'create' => 'ایجاد اسلایدر',
                'update' => 'ویرایش اسلایدر',
                'delete' => 'حذف اسلایدر',
            ],
        ],

        'banners' => [
            'title' => 'مدیریت بنرها',
            'values' => [
                'index' => 'لیست بنرها',
                'create' => 'ایجاد بنر',
                'update' => 'ویرایش بنر',
                'delete' => 'حذف بنر',
            ],
        ],

        /* فاز ۱۵ — دسترسی‌های «links» (مدیریت لینک های فوتر) حذف شد؛
           مدیریت فقط از «امکانات قالب ← لینک‌های فوتر» با دسترسی
           themes.settings انجام می‌شود. */

        'backups' => [
            'title' => 'مدیریت بکاپ ها',
            'values' => [
                'index' => 'لیست بکاپ ها',
                'create' => 'ایجاد بکاپ',
                'download' => 'دانلود بکاپ',
                'delete' => 'حذف بکاپ',
            ],
        ],

        'apikeys' => [
            'title' => 'مدیریت کلیدهای وب سرویس',
            'values' => [
                'index' => 'لیست کلیدهای وب سرویس',
                'create' => 'ایجاد کلید وب سرویس',
                'update' => 'ویرایش کلید وب سرویس',
                'delete' => 'حذف کلید وب سرویس',
            ],
        ],

        'pages' => [
            'title' => 'مدیریت صفحات',
            'values' => [
                'index' => 'لیست صفحات',
                'details' => 'جزئیات صفحه',
                'create' => 'ایجاد صفحه',
                'update' => 'ویرایش صفحه',
                'delete' => 'حذف صفحه',
            ],
        ],
        'forms' => [
            'title' => 'مدیریت فرم ها',
            'values' => [
                'index' => 'لیست صفحات',
                'create' => 'ایجاد صفحه',
                'update' => 'ویرایش صفحه',
                'submissions' => 'مشاهده پاسخ ها',
                'preview' => 'پیشنمایش',
                'delete' => 'حذف صفحه',
            ],
        ],

        'roles' => [
            'title' => 'مدیریت مقام ها',
            'values' => [
                'index' => 'لیست مقام ها',
                'create' => 'ایجاد مقام',
                'update' => 'ویرایش مقام',
                'delete' => 'حذف مقام',
            ],
        ],

        'statistics' => [
            'title' => 'گزارشات',
            'values' => [
                'orders' => 'سفارشات',
                'users' => 'کاربران',
                'views' => 'بازدیدها',
                'viewsList' => 'لیست بازدیدها',
                'product' => 'آمارگیری فروش هر محصول',
                'viewers' => 'بازدید کنندگان امروز',
                'sms' => 'لاگ پیامک های ارسالی',
            ],
        ],

        'themes' => [
            'title' => 'مدیریت قالب ها',
            'values' => [
                'index' => 'لیست قالب ها',
                'create' => 'افزودن قالب',
                'update' => 'تغییر قالب',
                'delete' => 'حذف قالب',
                'settings' => 'تنظیمات قالب',
                'widgets' => 'مدیریت صفحه اصلی',
            ],
        ],

        'file-manager' => 'مدیریت فایل ها',

        'filds' => [
            'title' => 'فیلدهای اختصاصی',
            'values' => [
                'index' => 'لیست فیلد ها',
                'create' => 'ایجاد فیلد',
                'update' => 'ویرایش فیلد',
                'delete' => 'حذف فیلد',
            ],
        ],

        'redirects' => [
            'title' => ' ریدایرکت',
            'values' => [
                'index' => 'لیست ریدایرکت ها',
                'create' => 'ایجاد ریدایرکت',
                'update' => 'ویرایش ریدایرکت',
                'delete' => 'حذف ریدایرکت',
            ],
        ],

        'tickets' => [
            'title' => 'مدیریت تیکت ها',
            'values' => [
                'index' => 'لیست تیکت ها',
                'show' => 'مشاهده تیکت',
                'create' => 'ایجاد تیکت',
                'update' => 'ویرایش تیکت',
                'delete' => 'حذف تیکت',
            ],
        ],

        'menus' => [
            'title' => 'مدیریت منو ها',
            'values' => [
                'index' => 'لیست منو ها',
                'create' => 'ایجاد منو',
                'update' => 'ویرایش منو',
                'delete' => 'حذف منو',
            ],
        ],

        'payments' => [
            'title' => 'مدیریت پرداخت',
            'values' => [
                'transactions.index' => 'لیست تراکنش ها',
                'transactions.view' => 'مشاهده تراکنش',
                'transactions.delete' => 'حذف تراکنش',
                'currencies' => 'مدیریت ارزها',
                'wallet-histories.index' => 'تاریخچه کیف پول',
            ],
        ],

        'contacts' => [
            'title' => 'مدیریت تماس با ما',
            'values' => [
                'index' => 'لیست تماس با ما',
                'view' => 'مشاهده تماس با ما',
                'delete' => 'حذف تماس با ما',
            ],
        ],

        'notifications' => [
            'title' => 'مدیریت اعلان ها',
            'values' => [
                'index' => 'لیست اعلان ها',
                'create' => 'ایجاد اعلان',
                'show' => 'مشاهده اعلان',
                'update' => 'ویرایش اعلان',
                'delete' => 'حذف اعلان',
                'panel' => 'مشاهده اعلانات پنل',
            ],
        ],
        'searches' => [
            'title' => 'مدیریت جستجوها',
            'values' => [
                'index' => 'لیست جستجوها',
                'delete' => 'حذف جستجوها',
            ],
        ],
        'newsletters' => [
            'title' => 'مدیریت خبرنامه ها',
            'values' => [
                'index' => 'لیست خبرنامه',
                'show' => 'جزئیات خبرنامه',
                'delete' => 'حذف خبرنامه',
            ],
        ],
        'faqs' => [
            'title' => 'مدیریت سوالات متداول',
            'values' => [
                'index' => 'لیست سوالات متداول',
                'create' => 'ایجاد  سوالات متداول',
                'update' => 'ویرایش  سوالات متداول',
                'delete' => 'حذف سوالات متداول',
            ],
        ],

        'imports' => [
            'title' => 'مدیریت درون ریزی ها',
            'values' => [
                'posts' => 'درون ریزی مقالات',
                'products' => 'درون ریزی محصولات',
                'users' => 'درون ریزی کاربران',
            ],
        ],

        'settings' => [
            'title' => 'تنظیمات',
            'values' => [
                'information' => 'اطلاعات سایت',
                'socials' => 'شبکه های اجتماعی',
                'gateway' => 'درگاه های پرداخت',
                'others' => 'تنظیمات دیگر',
                'sms' => 'تنظیمات پیامک',
                'floating-widget' => 'تنظیمات ویجت شناور',
            ],
        ],

    ],

    'static_menus' => [
        'posts' => [
            'title' => 'وبلاگ',
        ],
        'products' => [
            'title' => 'محصولات',
        ],
    ],

    'supported_gateways' => [
        'behpardakht' => 'به پرداخت ملت',
        'payir' => 'pay.ir',
        'zarinpal' => 'زرین پال',
        'toman' => 'تومن',
        'payping' => 'پی پینگ',
        'irankish' => 'ایران کیش',
        'saman' => 'سامان',
        'sep' => 'درگاه سپ (سمان الکترونیک)',
        'sepehr' => 'بانک صادرات',
        'idpay' => 'idpay',
        'sadad' => 'بانک ملی',
        'zibal' => 'زیبال',
    ],

    'non_language_options' => [
        'multi_language_enabled',
        'debugbar_enabled',
        'user_register_gift_credit',

        // تنظیمات امنیتی (تب «امنیت» تنظیمات برنامه‌نویس) — مستقل از زبان
        'security_captcha_enabled',
        'security_captcha_admin_login',
        'security_captcha_register',
        'security_captcha_customer_login',
        'security_captcha_comments',
        // کپچاهای چندگانه — نقطهٔ seller_login + درایور هر نقطه + کلیدهای ابری + پیچیدگی ریاضی
        // اگر این کلیدها در این لیست نباشند، مقدارِ ذخیره‌شده از تب امنیت فقط برای همان
        // زبانی که ذخیره شده خوانده می‌شود و صفحاتِ زبان دیگر (مثل صفحات فروشنده) کپچا را
        // «خاموش» می‌بینند — پس حتماً همهٔ کلیدهای کپچا اینجا باشند.
        'security_captcha_seller_login',
        // فاز بعدی ۳۲ — نقطهٔ forgot_password و کلیدهای reCAPTCHA از لیست جا مانده بودند؛
        // در سایت‌های چندزبانه مقدارِ ذخیره‌شده فقط برای همان زبان خوانده می‌شد
        'security_captcha_forgot_password',
        'security_captcha_driver_forgot_password',
        'security_captcha_driver_admin_login',
        'security_captcha_driver_register',
        'security_captcha_driver_customer_login',
        'security_captcha_driver_seller_login',
        'security_captcha_driver_comments',
        'captcha_hcaptcha_site_key',
        'captcha_hcaptcha_secret',
        'captcha_turnstile_site_key',
        'captcha_turnstile_secret',
        'captcha_recaptcha_site_key',
        'captcha_recaptcha_secret',
        'captcha_math_operands',
        'security_time_trap_seconds',
        'security_honeypot_enabled',
        'security_lockout_enabled',
        'security_lockout_admin_max',
        'security_lockout_admin_minutes',
        'security_lockout_customer_max',
        'security_lockout_customer_minutes',
        'security_lockout_comments_max',
        'security_lockout_comments_minutes',
        'security_headers_enabled',
        'security_hsts_enabled',
        'security_bot_trap_enabled', // کلید اصلی تلهٔ ربات
        'admin_2fa_enabled',
        'admin_2fa_channel',

        // کلیدهای قابلیت‌های فروشگاه مستقل از زبان‌اند: گیت‌های هسته/تم
        // (dt_price_alert_status / dt_pre_order_status) باید در «همهٔ» زبان‌ها یک مقدار
        // برگردانند؛ وگرنه خاموش‌کردن قابلیت در پنل (fa) روی فرانتِ زبان دیگر بی‌اثر می‌ماند
        'dt_price_alert_status',
        'dt_price_alert_button_text',
        'dt_price_alert_button_icon',
        'dt_price_alert_button_color',
        // /۱۸۲ — رنگ دلخواه/رنگ متن + /۱۸۳ — طول/عرض دلخواه (مستقل از زبان، مثل بقیهٔ کلیدهای قابلیت)
        'dt_price_alert_button_color_custom',
        'dt_price_alert_button_text_color',
        'dt_price_alert_button_height',
        'dt_price_alert_button_width',
        'dt_price_alert_button_size',
        'dt_price_alert_button_radius',
        'dt_price_alert_button_placement',
        // /۱۸۴ — پوزیشن افقی دکمه (راست/وسط/چپ) — مستقل از زبان مثل بقیهٔ کلیدهای قابلیت
        'dt_price_alert_button_align',
        'dt_price_alert_float_pos',
        'dt_price_alert_selectors',
        'dt_price_alert_modal_title',
        'dt_price_alert_modal_desc',
        'dt_price_alert_channels',
        'dt_pre_order_status',
        'dt_pre_order_button_text',
        'dt_pre_order_badge_text',

        // تنظیمات بازارچه (تب «بازارچه» تنظیمات برنامه‌نویس — گیت‌ها در App\Support\MarketplaceSettings)
        'packages_market_enabled',
        'packages_market_allow_install',
        'packages_market_allow_uninstall',
        'packages_market_show_templates',
        'packages_market_auto_check_updates',
        'packages_market_items_per_page',
        'packages_market_notice_text',

        // کلید عمومی راستی‌آزمایی لایسنس (تب «تنظیمات دیگر» تنظیمات برنامه‌نویس،
        // کنار فیلد کد آپدیت — نیاز محصول؛ خواندن در LicenseEnvelopeVerifier::settingsPublicKey؛
        // مستقل از زبان است وگرنه در locale غیر fa از دیتابیس خوانده نمی‌شد)
        'packages_license_public_key',

        // چندفروشندگی پیشرفته (تب «چندفروشندگی» تنظیمات برنامه‌نویس — گیت‌ها در App\Support\MultiVendorSettings)
        // کلید قدیمی multi_vendor_system_status عمداً در این لیست نیست — خواندنش
        // باید دقیقاً مثل با locale جاری بماند تا مقدار ذخیره‌شدهٔ قبلی نشکند
        'multi_vendor_auto_settlement',
        'multi_vendor_seller_commission_override',
        'multi_vendor_bulk_settlement',
        'multi_vendor_dashboard_stats',
        'multi_vendor_default_commission',
        'multi_vendor_withdraw_min_amount',

        // پشتیبان‌گیری خودکار فقط-دیتابیس (صفحهٔ پشتیبان‌گیری — گیت‌ها در
        // App\Services\Backup\AutoBackupRunner) — مستقل از زبان + دفترِ اجرا
        'backup_auto_enabled',
        'backup_auto_period',
        'backup_auto_custom_days',
        'backup_auto_time',
        'backup_auto_delete_days',
        'backup_auto_email_enabled',
        'backup_auto_email_to',
        'backup_auto_last_slot',
        'backup_auto_last_run',
        'backup_auto_last_result',

        // فاز ۲۰۸ — پوستهٔ رنگی قالب (تنظیمات ظاهری پنل ← کارت اختصاصی قالب فعال)
        // JSON پالت/گرمی‌وسردی/حالت پیش‌فرض سایت — مستقل از زبان باید خوانده شود
        'saniar_appearance',

        // فاز ۲۰۸ — پوستهٔ رنگی خودِ پنل مدیریت (صفحهٔ «تنظیمات ظاهری» سایدبار)
        // مستقل از زبان: سایدبار/دکمه‌ها/حالت پیش‌فرض پنل باید در همهٔ زبان‌ها یکی باشد
        'admin_appearance',
    ],
];
