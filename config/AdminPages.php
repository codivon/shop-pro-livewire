<?php

/*
 |--------------------------------------------------------------------------
 | NexusTheme — صفحات اختصاصی پنل مدیریت قالب
 |--------------------------------------------------------------------------
 | فاز ۶ — قالب می‌تواند «امکانات اضافه» خود را به‌صورت صفحات مستقل پنل
 | مدیریت اعلام کند؛ اپ این فایل را می‌خواند و برای هر صفحهٔ اعلام‌شده:
 |   • یک زیرمنو داخل گروه «امور ظاهری» می‌سازد (عنوان گروه: کلید menu)
 |   • یک مسیر اختصاصی و یک صفحهٔ کامل با فرم «آیتم‌های نامحدود» می‌سازد
 |   • مقادیر را در جدول option با کلید «theme_page_{key}» ذخیره می‌کند
 | قالبی که این فایل را نداشته باشد یا pages خالی باشد، هیچ منو و صفحه‌ای
 | اضافه نمی‌شود — رفتار «نیست = هیچ» دقیقاً برقرار است.
 |
 | ساختار هر صفحه:
 |   key         — شناسهٔ یکتا (لاتین)؛ در روت و کلید option استفاده می‌شود
 |   title       — عنوان صفحه و آیتم منو
 |   description — توضیح کوتاه بالای فرم
 |   icon        — نام آیکون Lucide پنل ادمین (مثل activity / monitor)
 |   entries.label   — نام واحد آیتم («آیتم»، «GPU»، «سؤال» و…)
 |   entries.fields  — فیلدهای هر آیتم: key/label/type(text|select|textarea|
 |                     number)/placeholder/help/required/options/default/col
 |   entries.defaults — (اختیاری) آیتم‌های پیش‌فرض قالب برای شروع
 |--------------------------------------------------------------------------
 */

return [
    'menu' => [
        'title' => 'امکانات قالب',
        'icon'  => 'sparkles',
    ],

    'pages' => [
        /* صفحهٔ مدیریت آیتم‌های ویجت «آزمایشگاه فریم» (NX-10):
           کارت‌های گرافیک و بازی‌ها به‌صورت نامحدود — ویجت خودش از همین
           داده می‌خواند (option با کلید theme_page_nx10-fps-lab). */
        [
            'key'         => 'nx10-fps-lab',
            'title'       => 'آزمایشگاه فریم (ابزارک NX-10)',
            'description' => 'کارت‌های گرافیک و بازی‌های ویجت «آزمایشگاه فریم» را به‌صورت نامحدود وارد کنید؛ ویجت صفحهٔ اصلی از همین آیتم‌ها می‌خواند.',
            'icon'        => 'activity',
            'entries'     => [
                'label'  => 'آیتم',
                'fields' => [
                    [
                        'key'         => 'title',
                        'label'       => 'نام',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً RTX 5070 Ti یا Cyberpunk 2077',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'type',
                        'label'    => 'نوع آیتم',
                        'type'     => 'select',
                        'default'  => 'gpu',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'gpu',  'title' => 'کارت گرافیک'],
                            ['value' => 'game', 'title' => 'بازی'],
                        ],
                    ],
                    [
                        'key'         => 'data',
                        'label'       => 'دادهٔ آیتم',
                        'type'        => 'text',
                        'placeholder' => 'کارت: 240,165,144,112,86 — بازی: 1',
                        'help'        => 'کارت گرافیک: پنج مقدار فریم با کاما (1080p High/Medium/Ultra؟ خیر — High, Mid, Ultra, Low, Min). بازی: ضریب سخت‌افزاری (مثلاً 1 یا .92)',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'product_id',
                        'label'       => 'شناسهٔ کالا برای لینک خرید (اختیاری — فقط کارت)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً 12',
                        'col'         => 'half',
                    ],
                ],
                /* آیتم‌های پیش‌فرض قالب — فقط بار اول (وقتی هنوز چیزی ذخیره نشده) */
                'defaults' => [
                    ['title' => 'RTX 5060',    'type' => 'gpu',  'data' => '240,165,144,112,86', 'product_id' => ''],
                    ['title' => 'RTX 5070 Ti', 'type' => 'gpu',  'data' => '300,210,178,140,108', 'product_id' => ''],
                    ['title' => 'RTX 5090',    'type' => 'gpu',  'data' => '380,290,240,190,150', 'product_id' => ''],
                    ['title' => 'Cyberpunk 2077', 'type' => 'game', 'data' => '1',   'product_id' => ''],
                    ['title' => 'Call of Duty',   'type' => 'game', 'data' => '.92', 'product_id' => ''],
                    ['title' => 'CS 2',           'type' => 'game', 'data' => '1.25','product_id' => ''],
                    ['title' => 'Starfield',      'type' => 'game', 'data' => '.68', 'product_id' => ''],
                    ['title' => 'Warzone',        'type' => 'game', 'data' => '1.1', 'product_id' => ''],
                    ['title' => 'Forza Horizon',  'type' => 'game', 'data' => '.82', 'product_id' => ''],
                ],
            ],
        ],

        /* صفحهٔ مدیریت خدمات ویجت «خدمات ویژه» (NX-15):
           کارت‌های خدمات نامحدود — ویجت صفحهٔ اصلی از همین آیتم‌ها می‌خواند
           (option با کلید theme_page_nx15-services) و طبق تنظیمات خود ویجت
           به‌صورت «زیر هم» یا «اسلایدر» رندر می‌شود. */
        [
            'key'         => 'nx15-services',
            'title'       => 'خدمات ویژه (ابزارک NX-15)',
            'description' => 'کارت‌های خدمات ویجت «خدمات ویژه» را به‌صورت نامحدود وارد کنید؛ ویجت صفحهٔ اصلی از همین آیتم‌ها می‌خواند. رنگ هر کارت از همان پالت چهارگانهٔ قالب (سبز/آبی/صورتی/زرد) انتخاب می‌شود.',
            'icon'        => 'wrench',
            'entries'     => [
                'label'  => 'خدمت',
                'fields' => [
                    [
                        'key'         => 'title',
                        'label'       => 'عنوان خدمت',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً مونتاژ تخصصی',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'color',
                        'label'    => 'رنگ آیکون',
                        'type'     => 'select',
                        'default'  => 'v1',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'v1', 'title' => 'سبز ولت'],
                            ['value' => 'v2', 'title' => 'آبی سایان'],
                            ['value' => 'v3', 'title' => 'صورتی مگنتا'],
                            ['value' => 'v4', 'title' => 'زرد کهربایی'],
                        ],
                    ],
                    [
                        'key'       => 'icon',
                        'label'     => 'آیکون',
                        'type'      => 'select',
                        'default'   => 'wrench',
                        'col'       => 'half',
                        'options'   => [
                            ['value' => 'wrench',   'title' => 'آچار (مونتاژ/تعمیر)'],
                            ['value' => 'fan',      'title' => 'فن (خنک‌کاری)'],
                            ['value' => 'refresh',  'title' => 'به‌روزرسانی (ارتقا/تبدیل)'],
                            ['value' => 'wallet',   'title' => 'کیف پول (استوک‌گیری/فروش)'],
                            ['value' => 'headset',  'title' => 'هدست (پشتیبانی)'],
                            ['value' => 'truck',    'title' => 'کامیون (ارسال)'],
                            ['value' => 'shield',   'title' => 'سپر (گارانتی)'],
                            ['value' => 'zap',      'title' => 'برق (انرژی/سرعت)'],
                            ['value' => 'cpu',      'title' => 'پردازنده'],
                            ['value' => 'monitor',  'title' => 'نمایشگر'],
                            ['value' => 'box',      'title' => 'جعبه (بسته‌بندی)'],
                            ['value' => 'package',  'title' => 'بسته'],
                            ['value' => 'store',    'title' => 'فروشگاه'],
                            ['value' => 'return',   'title' => 'مرجوعی'],
                            ['value' => 'coupon',   'title' => 'کوپن'],
                            ['value' => 'gift',     'title' => 'هدیه'],
                            ['value' => 'rocket',   'title' => 'راکت (سرعت)'],
                            ['value' => 'sparkles', 'title' => 'درخشش'],
                        ],
                    ],
                    [
                        'key'         => 'link',
                        'label'       => 'لینک (اختیاری — خالی = بدون لینک)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً /contact یا /search',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'desc',
                        'label'       => 'توضیح خدمت',
                        'type'        => 'textarea',
                        'placeholder' => 'توضیح کوتاه دو سه خطی زیر عنوان کارت',
                        'col'         => 'full',
                    ],
                ],
                /* خدمات پیش‌فرض قالب — فقط بار اول (وقتی هنوز چیزی ذخیره نشده) */
                'defaults' => [
                    ['title' => 'مونتاژ تخصصی',   'color' => 'v1', 'icon' => 'wrench',  'link' => '', 'desc' => 'قطعات را بخر؛ ما با ترموزیر و کابل‌منیجمنت حرفه‌ای می‌سازیم و ۲۴ ساعت تست استرس می‌کنیم.'],
                    ['title' => 'خنک‌کاری سفارشی', 'color' => 'v2', 'icon' => 'fan',     'link' => '', 'desc' => 'سفارشی‌سازی کامل مدار آب، رنگ خنک‌کننده و تنظیم منحنی فن‌ها زیر ۲۴ دسی‌بل.'],
                    ['title' => 'ارتقا درجا',      'color' => 'v3', 'icon' => 'refresh', 'link' => '', 'desc' => 'سیستم فعلی را بیار؛ ما با مانیتورینگ سخت‌افزاری گلوگاه را پیدا و ارتقای بهینه پیشنهاد می‌دهیم.'],
                    ['title' => 'استوک‌گیری',      'color' => 'v4', 'icon' => 'wallet',  'link' => '', 'desc' => 'قطعات قدیمی را قیمت‌گذاری آنی می‌کنیم و مبلغ را مستقیم در کیف پول شارژ می‌کنیم.'],
                ],
            ],
        ],

        /* صفحهٔ مدیریت نظرات ویجت «صدای مشتری‌ها» (NX-16):
           نظرات نامحدود — ویجت صفحهٔ اصلی با منبع «صفحهٔ امکانات قالب» از
           همین آیتم‌ها می‌خواند (option با کلید theme_page_nx16-reviews). */
        [
            'key'         => 'nx16-reviews',
            'title'       => 'نظرات مشتریان (ابزارک NX-16)',
            'description' => 'نظرات نمایش‌داده‌شده در ویجت «صدای مشتری‌ها» صفحهٔ اصلی را به‌صورت نامحدود وارد کنید؛ در تنظیمات خود ویجت، منبع را روی «صفحهٔ امکانات قالب» بگذارید و نمایش زیر هم یا اسلایدر را انتخاب کنید.',
            'icon'        => 'message',
            'entries'     => [
                'label'  => 'نظر',
                'fields' => [
                    [
                        'key'         => 'name',
                        'label'       => 'نام مشتری',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً آرش رستمی',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'sub',
                        'label'       => 'عنوان خریدار',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً خریدار سیستم Titan',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'rating',
                        'label'    => 'امتیاز',
                        'type'     => 'select',
                        'default'  => '5',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => '5',   'title' => '۵'],
                            ['value' => '4.8', 'title' => '۴٫۸'],
                            ['value' => '4.5', 'title' => '۴٫۵'],
                            ['value' => '4',   'title' => '۴'],
                            ['value' => '3.5', 'title' => '۳٫۵'],
                            ['value' => '3',   'title' => '۳'],
                        ],
                    ],
                    [
                        'key'         => 'votes',
                        'label'       => 'تعداد «مفید بود» (اختیاری)',
                        'type'        => 'number',
                        'placeholder' => 'مثلاً 12',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'text',
                        'label'       => 'متن نظر',
                        'type'        => 'textarea',
                        'required'    => true,
                        'placeholder' => 'تجربهٔ خرید مشتری…',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'date',
                        'label'       => 'تاریخ (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً ۱۲ آبان ۱۴۰۳',
                        'col'         => 'half',
                    ],
                ],
                /* نظرات پیش‌فرض قالب — فقط بار اول */
                'defaults' => [
                    ['name' => 'آرش رستمی', 'sub' => 'خریدار سیستم Titan',     'rating' => '5',   'votes' => '12', 'text' => 'بسته‌بندی فوق‌العاده و بنچمارک چاپ‌شده دقیقاً هم‌سان با سیستم خودم؛ کابل‌منیجمنت پشت کیس حرف ندارد.', 'date' => '۱۲ آبان ۱۴۰۳'],
                    ['name' => 'سارا محمدی', 'sub' => 'خریدار لپ‌تاپ Phantom',  'rating' => '4.8', 'votes' => '8',  'text' => 'صفحهٔ معرفی سه‌بعدی واقعاً حشمت را درمی‌آورد؛ کیفیت ساخت هم بی‌نظیر است.', 'date' => '۳ آبان ۱۴۰۳'],
                    ['name' => 'امیر کاظمی', 'sub' => 'خریدار کارت گرافیک',     'rating' => '4.5', 'votes' => '15', 'text' => 'آزمایشگاه FPS سایت را قبل از خرید چک کردم؛ دقیقاً همان فریم‌ها را می‌گیرم. شفاف‌فروشی واقعی.', 'date' => '۲۸ مهر ۱۴۰۳'],
                ],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت گزینه‌های ویجت «کوییز تعاملی» (NX-18):
           گزینه‌های کوییز نامحدود — هر گزینه متن/آیکون/رنگ + عنوان و
           توضیح نتیجه + کالای پیشنهادی (کارت کالا داخل جعبهٔ نتیجه) +
           لینک و متن دکمهٔ نتیجه. ویجت با منبع «صفحهٔ امکانات قالب» از
           همین آیتم‌ها می‌خواند (option با کلید theme_page_nx18-quiz). */
        [
            'key'         => 'nx18-quiz',
            'title'       => 'کوییز تعاملی (ابزارک NX-18)',
            'description' => 'گزینه‌های کوییز «تو چه نوع مشتری هستی؟» را به‌صورت نامحدود وارد کنید؛ هر گزینه نتیجهٔ اختصاصی با کالای پیشنهادی و لینک دارد. ویجت با منبع «صفحهٔ امکانات قالب» از همین آیتم‌ها می‌خواند.',
            'icon'        => 'help-circle',
            'entries'     => [
                'label'  => 'گزینهٔ کوییز',
                'fields' => [
                    [
                        'key'         => 'text',
                        'label'       => 'متن گزینه',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً رقابتی و سریع',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'icon',
                        'label'    => 'آیکون گزینه',
                        'type'     => 'select',
                        'default'  => 'gamepad',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'gamepad',  'title' => 'دستهٔ بازی'],
                            ['value' => 'swords',   'title' => 'شمشیرها (رقابتی)'],
                            ['value' => 'trophy',   'title' => 'جام (برنده)'],
                            ['value' => 'rocket',   'title' => 'راکت (سرعت)'],
                            ['value' => 'cpu',      'title' => 'پردازنده'],
                            ['value' => 'gpu-sym',  'title' => 'کارت گرافیک'],
                            ['value' => 'monitor',  'title' => 'نمایشگر'],
                            ['value' => 'fan',      'title' => 'فن'],
                            ['value' => 'zap',      'title' => 'برق (انرژی)'],
                            ['value' => 'shield',   'title' => 'سپر'],
                            ['value' => 'headset',  'title' => 'هدست'],
                            ['value' => 'wallet',   'title' => 'کیف پول'],
                            ['value' => 'gift',     'title' => 'هدیه'],
                            ['value' => 'sparkles', 'title' => 'درخشش'],
                            ['value' => 'twitch',   'title' => 'استریم'],
                            ['value' => 'video',    'title' => 'ویدیو'],
                            ['value' => 'mouse',    'title' => 'ماوس'],
                            ['value' => 'keyboard', 'title' => 'کیبورد'],
                            ['value' => 'ram',      'title' => 'رم'],
                            ['value' => 'star',     'title' => 'ستاره'],
                            ['value' => 'flame',    'title' => 'شعله'],
                            ['value' => 'wrench',   'title' => 'آچار (ساخت)'],
                        ],
                    ],
                    [
                        'key'      => 'color',
                        'label'    => 'رنگ گزینه',
                        'type'     => 'select',
                        'default'  => 'v1',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'v1', 'title' => 'سبز ولت'],
                            ['value' => 'v2', 'title' => 'آبی سایان'],
                            ['value' => 'v3', 'title' => 'صورتی مگنتا'],
                            ['value' => 'v4', 'title' => 'زرد کهربایی'],
                        ],
                    ],
                    [
                        'key'         => 'result_title',
                        'label'       => 'عنوان نتیجه',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً کینه‌ی میدان!',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'result_text',
                        'label'       => 'توضیح نتیجه',
                        'type'        => 'textarea',
                        'placeholder' => 'پیشنهاد ما: هدست حرفه‌ای + ماوس سبک — مجموعه‌ی Competitive را ببین',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'product_id',
                        'label'       => 'کالای پیشنهادی — شناسهٔ کالا (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً 3',
                        'help'        => 'با پرشدن، کارت کالا (تصویر، قیمت و لینک خرید) داخل جعبهٔ نتیجه نمایش داده می‌شود.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'link',
                        'label'       => 'لینک دکمهٔ نتیجه (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً /search یا مسیر دسته',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'link_text',
                        'label'       => 'متن دکمهٔ نتیجه (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً مشاهدهٔ پیشنهادها',
                        'col'         => 'half',
                    ],
                ],
                'defaults' => [
                    ['text' => 'رقابتی و سریع',          'icon' => 'swords',  'color' => 'v1', 'result_title' => 'کینه‌ی میدان!',    'result_text' => 'واکنش و فریم بالا همه‌چیز است؛ پیشنهاد ما: هدست حرفه‌ای + ماوس سبک — مجموعه‌ی Competitive را ببین.', 'product_id' => '', 'link' => '', 'link_text' => ''],
                    ['text' => 'سازنده و خلق دنیا',      'icon' => 'gpu-sym', 'color' => 'v2', 'result_title' => 'معمار دنیاها!',    'result_text' => 'رندر و تایم‌لاین روان یعنی VRAM بالا؛ پیشنهاد ما: گرافیک پرچمدار + مانیتور اولترا واید — مجموعه‌ی Creator را ببین.', 'product_id' => '', 'link' => '', 'link_text' => ''],
                    ['text' => 'ماراتن‌رو (داستانی/MMO)', 'icon' => 'rocket',  'color' => 'v3', 'result_title' => 'استراتژیست!',      'result_text' => 'ساعت‌ها نشستن راحت مهم‌تر از فریم خام است؛ پیشنهاد ما: کیس خوش‌تهویه + صندلی ارگونومیک — مجموعه‌ی Marathon را ببین.', 'product_id' => '', 'link' => '', 'link_text' => ''],
                    ['text' => 'نوستالژی و رترو',        'icon' => 'star',    'color' => 'v4', 'result_title' => 'شکارچی امتیاز!',   'result_text' => 'حس و حال کلاسیک با سخت‌افزار امروز؛ پیشنهاد ما: کیبورد مکانیکال + ماوس نوری — مجموعه‌ی Arcade را ببین.', 'product_id' => '', 'link' => '', 'link_text' => ''],
                ],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت پیشنهادهای ویجت «هوش پیشنهادگر» (NX-19):
           پیشنهادها نامحدود؛ «بودجه» و «کاربرد» به‌طور خودکار از برچسب‌های
           همین آیتم‌ها ساخته می‌شوند (اولین تکرار = ترتیب چیپ). هر پیشنهاد
           می‌تواند کالای متصل داشته باشد؛ دکمهٔ سفارش به همان کالا می‌رود. */
        [
            'key'         => 'nx19-genius',
            'title'       => 'پیشنهادگر هوشمند (ابزارک NX-19)',
            'description' => 'پیشنهادهای ویجت «هوش پیشنهادگر» را نامحدود وارد کنید؛ چیپ‌های بودجه و کاربرد از برچسب‌های همین آیتم‌ها به‌طور خودکار ساخته می‌شوند و هر پیشنهاد می‌تواند به یک کالای واقع فروشگاه وصل شود.',
            'icon'        => 'sparkles',
            'entries'     => [
                'label'  => 'پیشنهاد',
                'fields' => [
                    [
                        'key'         => 'budget_label',
                        'label'       => 'برچسب بودجه',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً تا ۵۰ میلیون',
                        'help'        => 'برچسب‌های یکسان ادغام می‌شوند؛ اولین ترتیبِ هر برچسب، ترتیب چیپ‌ها را تعیین می‌کند.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'use_label',
                        'label'       => 'برچسب کاربرد',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً گیم خالص',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'name',
                        'label'       => 'نام سیستم',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً Titan 4080S',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'badge',
                        'label'       => 'برچسب ویژه (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً پرفروش هفته',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'tagline',
                        'label'       => 'شعار / توضیح کوتاه',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً قهرمان 1440p اولترا',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'specs',
                        'label'       => 'قطعات (هر خط یک قطعه)',
                        'type'        => 'textarea',
                        'placeholder' => "RTX 4080 Super\nRyzen 7 9800X3D\n32GB DDR5",
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'price',
                        'label'       => 'قیمت (تومان)',
                        'type'        => 'number',
                        'placeholder' => 'مثلاً 152000000',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'product_id',
                        'label'       => 'کالای متصل — شناسهٔ کالا (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً 2',
                        'help'        => 'دکمهٔ «مشاهده و سفارش» به صفحهٔ همین کالا می‌رود و قیمت واقعی جای قیمت دستی می‌نشیند.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'link',
                        'label'       => 'لینک سفارش (اختیاری — خالی = کالای متصل یا لینک عمومی)',
                        'type'        => 'text',
                        'placeholder' => '/search',
                        'col'         => 'half',
                    ],
                ],
                'defaults' => [
                    ['budget_label' => 'تا ۵۰ میلیون', 'use_label' => 'گیم خالص', 'name' => 'Spark 4060', 'badge' => '', 'tagline' => 'ورود به دنیای روان', 'specs' => "RTX 4060 8GB\nRyzen 5 8600G\n16GB DDR5", 'price' => '42500000', 'product_id' => '', 'link' => ''],
                    ['budget_label' => 'تا ۵۰ میلیون', 'use_label' => 'استریم و تولید محتوا', 'name' => 'Stream One', 'badge' => '', 'tagline' => 'استریم 1080p60 روان', 'specs' => "RTX 4070 12GB\ni5-14600KF\n32GB DDR5", 'price' => '68500000', 'product_id' => '', 'link' => ''],
                    ['budget_label' => '۷۵ تا ۱۰۰ میلیون', 'use_label' => 'گیم خالص', 'name' => 'Titan 4080S', 'badge' => 'پرفروش', 'tagline' => '4K توان‌مند بی‌رحمانه', 'specs' => "RTX 4080 Super\nRyzen 7 9800X3D\n32GB DDR5 6400", 'price' => '152000000', 'product_id' => '', 'link' => ''],
                    ['budget_label' => '۷۵ تا ۱۰۰ میلیون', 'use_label' => 'رندر و ادیت', 'name' => 'Studio 7950X', 'badge' => '', 'tagline' => 'رندر و ادیت حرفه‌ای', 'specs' => "RTX 4080 Super\nRyzen 9 7950X\n64GB DDR5", 'price' => '165000000', 'product_id' => '', 'link' => ''],
                ],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت جوایز ویجت «جعبهٔ شانس» (NX-20):
           جوایز نامحدود با سه نوع (کالای فروشگاه / کد تخفیف / جایزهٔ متنی)
           و وزن شانس؛ هر بازدیدکننده در هر روز فقط یک‌بار می‌تواند جعبه را
           باز کند (محدودیت روزانهٔ خودکار — پشتیبانی با option تم). */
        [
            'key'         => 'nx20-lootbox',
            'title'       => 'جعبهٔ شانس (ابزارک NX-20)',
            'description' => 'جوایز جعبهٔ شانس را نامحدود وارد کنید؛ هر جایزه می‌تواند کالای فروشگاه، کد تخفیف یا جایزهٔ متنی باشد و وزن شانس هرکدام قابل تنظیم است. هر کاربر روزی یک‌بار می‌تواند جایزه بگیرد.',
            'icon'        => 'gift',
            'entries'     => [
                'label'  => 'جایزه',
                'fields' => [
                    [
                        'key'         => 'title',
                        'label'       => 'نام جایزه',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً ماوس Phantom Pro Wireless',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'type',
                        'label'    => 'نوع جایزه',
                        'type'     => 'select',
                        'default'  => 'product',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'product', 'title' => 'کالای فروشگاه'],
                            ['value' => 'code',    'title' => 'کد تخفیف'],
                            ['value' => 'text',    'title' => 'جایزهٔ متنی'],
                        ],
                    ],
                    [
                        'key'         => 'product_id',
                        'label'       => 'شناسهٔ کالا (نوع «کالای فروشگاه»)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً 4',
                        'help'        => 'تصویر، قیمت و لینک خرید از خود کالا خوانده می‌شود.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'code',
                        'label'       => 'کد تخفیف (نوع «کد تخفیف»)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً NEXUS40',
                        'help'        => 'کد باید در پنل (مدیریت کدهای تخفیف) ساخته شده باشد؛ با بردن جایزه، کد به کاربر نشان داده می‌شود.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'desc',
                        'label'       => 'توضیح جایزه',
                        'type'        => 'textarea',
                        'placeholder' => 'مثلاً ۲۶ هزار DPI — فقط ۵۴ گرم',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'weight',
                        'label'       => 'وزن شانس',
                        'type'        => 'number',
                        'default'     => '1',
                        'placeholder' => '۱ = عادی؛ بیشتر = شانس بیشتر؛ صفر = غیرفعال',
                        'help'        => 'احتمال بردن هر جایزه نسبت به «مجموع وزن‌ها» است.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'link',
                        'label'       => 'لینک دکمهٔ جایزه (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => '/product/specials',
                        'col'         => 'half',
                    ],
                ],
                'defaults' => [
                    ['title' => 'ماوس Phantom Pro Wireless', 'type' => 'product', 'product_id' => '', 'code' => '', 'desc' => '۲۶ هزار DPI — فقط ۵۴ گرم', 'weight' => '3', 'link' => ''],
                    ['title' => '۴۰٪ تخفیف روی سبد خرید',    'type' => 'code',    'product_id' => '', 'code' => 'NEXUS40', 'desc' => 'یک کد اختصاصی برای همین امروز', 'weight' => '1', 'link' => '/search'],
                    ['title' => 'کیت RAM Vortex RGB 16GB',   'type' => 'product', 'product_id' => '', 'code' => '', 'desc' => 'DDR5 6000 CL30', 'weight' => '2', 'link' => ''],
                    ['title' => '۱۲۰ امتیاز پاس فصل',        'type' => 'text',    'product_id' => '', 'code' => '', 'desc' => 'مستقیم به حساب کاربری شما اضافه می‌شود', 'weight' => '2', 'link' => ''],
                ],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت کالاهای ویجت «نبض قیمت بازار» (NX-21):
           چند کالا (نامحدود) انتخاب می‌شود؛ نمودار هر کالا از «تغییرات
           قیمت» واقعی همان کالا در بازه‌های ۷/۳۰/۹۱ روز ساخته می‌شود و
           بازدیدکننده از چیپ‌های بالای نمودار بین کالاها جابه‌جا می‌شود. */
        [
            'key'         => 'nx21-price-pulse',
            'title'       => 'نبض قیمت بازار (ابزارک NX-21)',
            'description' => 'کالاهای مورد بررسی را نامحدود انتخاب کنید؛ نمودار هر کالا از تاریخچهٔ واقعی قیمت (تغییرات ثبت‌شده) در بازه‌های ۷، ۳۰ و ۹۱ روزه ساخته می‌شود و بازدیدکننده می‌تواند بین کالاها جابه‌جا شود. عنوان نمایشی هر کالا هم قابل تغییر است.',
            'icon'        => 'trending-up',
            'entries'     => [
                'label'  => 'کالا',
                'fields' => [
                    [
                        'key'         => 'product_id',
                        'label'       => 'شناسهٔ کالا',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً 1',
                        'help'        => 'نمودار از «تغییرات قیمت» ثبت‌شدهٔ همین کالا پر می‌شود؛ قیمت امروز هم از خود کالا خوانده می‌شود.',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'title_display',
                        'label'       => 'عنوان نمایشی (اختیاری — خالی = عنوان خود کالا)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً کارت گرافیک Phantom RTX 5080',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'badge',
                        'label'       => 'برچسب چیپ انتخابگر (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً RTX 5080',
                        'col'         => 'half',
                    ],
                ],
                /* بدون کالای پیش‌فرض: شناسهٔ کالا وابستهٔ هر فروشگاه است؛
                   ادمین خودش کالاهای واقعی را انتخاب می‌کند. تا پیش از آن
                   ویجت با منبع قبلی (تک‌کالا/دستی) رندر می‌شود. */
                'defaults' => [],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت بازی‌های ویجت «آزمایشگاه VRAM» (NX-22):
           بازی‌ها نامحدود؛ برای هر بازی نیاز حافظهٔ گرافیکی در سه رزولوشن
           (گیگابایت) ثبت می‌شود و کیفیت (متوسط/بالا/اولترا) ضرب‌کار می‌شود. */
        [
            'key'         => 'nx22-vram-lab',
            'title'       => 'آزمایشگاه VRAM (ابزارک NX-22)',
            'description' => 'بازی‌های آزمایشگاه «آیا رم گرافیکت کافی است؟» را نامحدود وارد کنید؛ نیاز VRAM هر بازی در رزولوشن‌های 1080p/1440p/4K (گیگابایت) و آیکون چیپ را همین‌جا تنظیم کنید.',
            'icon'        => 'monitor',
            'entries'     => [
                'label'  => 'بازی',
                'fields' => [
                    [
                        'key'         => 'label',
                        'label'       => 'برچسب چیپ بازی',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً Cyber Odyssey 2177',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'name',
                        'label'       => 'نام کامل بازی (اختیاری — خالی = برچسب)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً Cyber Odyssey 2177 — نسخهٔ Ultimate',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'need_1080',
                        'label'       => 'نیاز 1080p (GB)',
                        'type'        => 'number',
                        'default'     => '8',
                        'placeholder' => 'مثلاً 8',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'need_1440',
                        'label'       => 'نیاز 1440p (GB)',
                        'type'        => 'number',
                        'default'     => '10',
                        'placeholder' => 'مثلاً 10',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'need_4k',
                        'label'       => 'نیاز 4K (GB)',
                        'type'        => 'number',
                        'default'     => '14',
                        'placeholder' => 'مثلاً 14',
                        'col'         => 'half',
                    ],
                    [
                        'key'      => 'icon',
                        'label'    => 'آیکون چیپ',
                        'type'     => 'select',
                        'default'  => 'gamepad',
                        'col'      => 'half',
                        'options'  => [
                            ['value' => 'gamepad', 'title' => 'دستهٔ بازی'],
                            ['value' => 'swords',  'title' => 'شمشیرها'],
                            ['value' => 'trophy',  'title' => 'جام'],
                            ['value' => 'rocket',  'title' => 'راکت'],
                            ['value' => 'cpu',     'title' => 'پردازنده'],
                            ['value' => 'monitor', 'title' => 'نمایشگر'],
                            ['value' => 'zap',     'title' => 'برق'],
                            ['value' => 'fan',     'title' => 'فن'],
                        ],
                    ],
                ],
                'defaults' => [
                    ['label' => 'Cyber Odyssey 2177', 'name' => 'Cyber Odyssey 2177',      'need_1080' => '7', 'need_1440' => '9',  'need_4k' => '12', 'icon' => 'gamepad'],
                    ['label' => 'Warfare X',          'name' => 'Call of Duty: Warfare X', 'need_1080' => '8', 'need_1440' => '10', 'need_4k' => '14', 'icon' => 'swords'],
                    ['label' => 'Arena Legends',      'name' => 'Arena Legends (eSport)',  'need_1080' => '4', 'need_1440' => '5',  'need_4k' => '7',  'icon' => 'trophy'],
                    ['label' => 'Sky Simulator Pro',  'name' => 'Sky Simulator Pro',       'need_1080' => '9', 'need_1440' => '11', 'need_4k' => '15', 'icon' => 'rocket'],
                ],
            ],
        ],

        /* فاز ۸ — صفحهٔ مدیریت ویدیوهای ویجت «ویدیوهای ویژه» (NX-24):
           ویدیوها نامحدود با عنوان/توضیح/تصویر پوستر/لینک ویدیو؛ ویجت
           صفحهٔ اصلی همین ویدیوها را با پخش‌کنندهٔ مودال نشان می‌دهد.
           لینک ویدیو: یوتیوب، آپارات، ویمیو یا فایل مستقیم mp4/webm. */
        [
            'key'         => 'nx24-videos',
            'title'       => 'ویدیوهای ویژه (ابزارک NX-24)',
            'description' => 'ویدیوهای معرفی فروشگاه را نامحدود وارد کنید؛ عنوان، توضیح، تصویر پوستر و لینک ویدیو (یوتیوب/آپارات/ویمیو/فایل مستقیم). ویجت صفحهٔ اصلی این ویدیوها را با کارت پوستر و پخش داخل مودال نشان می‌دهد.',
            'icon'        => 'youtube',
            'entries'     => [
                'label'  => 'ویدیو',
                'fields' => [
                    [
                        'key'         => 'title',
                        'label'       => 'عنوان ویدیو',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً تور سه‌بعدی کیس NEXUS Titan',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'badge',
                        'label'       => 'برچسب (اختیاری)',
                        'type'        => 'text',
                        'placeholder' => 'مثلاً تریلر / ریویو / آموزش',
                        'col'         => 'half',
                    ],
                    [
                        'key'         => 'image',
                        'label'       => 'تصویر پوستر',
                        'type'        => 'text',
                        'placeholder' => 'آدرس کامل تصویر یا مسیر آپلود',
                        'help'        => 'خالی = پوستر پیش‌فرض قالب.',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'video',
                        'label'       => 'لینک ویدیو',
                        'type'        => 'text',
                        'required'    => true,
                        'placeholder' => 'مثلاً https://www.aparat.com/v/xxxx یا https://youtu.be/xxxx',
                        'help'        => 'یوتیوب، آپارات، ویمیو یا فایل مستقیم mp4/webm.',
                        'col'         => 'full',
                    ],
                    [
                        'key'         => 'desc',
                        'label'       => 'توضیح ویدیو',
                        'type'        => 'textarea',
                        'placeholder' => 'دو سه خط توضیح زیر عنوان کارت…',
                        'col'         => 'full',
                    ],
                ],
                /* بدون ویدیوی پیش‌فرض: لینک ویدیو مالِ هر فروشگاه است؛
                   تا وقتی ادمین ویدیو ثبت نکرده، ویجت رندر نمی‌شود. */
                'defaults' => [],
            ],
        ],

        /* ═══════════ فاز ۹ — صفحات آرنا (سکشن‌های index-2) ═══════════ */

        /* صفحهٔ طرف‌های دوئل ویجت «دوئل آرنا» (NX-29): دو آیتم اول = طرف اول
           (ولت) و طرف دوم (ماژنتا)؛ تصویر/نام/چیپ‌ها/نرخ برد هر طرف. */
        [
            'key'         => 'nx29-duel-hero',
            'title'       => 'دوئل آرنا (ابزارک NX-29)',
            'description' => 'دو طرف دوئل را وارد کنید (دو آیتم اول رندر می‌شوند: اولی تیم ولت، دومی تیم ماژنتا). تصویر، نشان، نام، ویژگی‌ها و نرخ برد هر تیم — با انتخاب تیم در فرانت، رنگ کل آرنا همان‌طرف می‌شود.',
            'icon'        => 'flame',
            'entries'     => [
                'label'  => 'طرف دوئل',
                'fields' => [
                    ['key' => 'name', 'label' => 'نام تیم', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً TEAM VOLT', 'col' => 'half'],
                    ['key' => 'badge', 'label' => 'نشان بالای نام', 'type' => 'text', 'placeholder' => 'مثلاً GPU SQUAD', 'col' => 'half'],
                    ['key' => 'desc', 'label' => 'توضیح یک‌خطی تیم', 'type' => 'textarea', 'placeholder' => 'مثلاً گرافیک‌بازهای فریم‌بالا — پرچم‌دار: Phantom RTX 5080 OC', 'col' => 'full'],
                    ['key' => 'chips', 'label' => 'چیپ‌های ویژگی (هر خط یک چیپ)', 'type' => 'textarea', 'placeholder' => "۱۲٬۴۰۰ عضو\nنرخ برد ۶۸٪\nبرتری: فریم خام", 'col' => 'full'],
                    ['key' => 'win_rate', 'label' => 'نرخ برد (عدد ٪)', 'type' => 'number', 'placeholder' => '68', 'col' => 'half'],
                    ['key' => 'image', 'label' => 'آدرس تصویر پس‌زمینه', 'type' => 'text', 'placeholder' => 'مثلاً /themes/NexusTheme/img/gpu.jpg', 'col' => 'half'],
                ],
                'defaults' => [
                    [
                        'name' => 'TEAM VOLT', 'badge' => 'GPU SQUAD',
                        'desc' => 'گرافیک‌بازهای فریم‌بالا — پرچم‌دار: Phantom RTX 5080 OC',
                        'chips' => "۱۲٬۴۰۰ عضو\nنرخ برد ۶۸٪\nبرتری: فریم خام",
                        'win_rate' => '68', 'image' => '/themes/NexusTheme/img/gpu.jpg',
                    ],
                    [
                        'name' => 'TEAM MAGENTA', 'badge' => 'RGB CREW',
                        'desc' => 'نورپردازهای استتارکار — پرچم‌دار: Ryzen 9 9950X3D',
                        'chips' => "۱۰٬۸۵۰ عضو\nنرخ برد ۶۵٪\nبرتری: همگامی نور",
                        'win_rate' => '65', 'image' => '/themes/NexusTheme/img/cpu.jpg',
                    ],
                ],
            ],
        ],

        /* صفحهٔ بازی‌های نبرد بنچمارک ویجت «نبرد بنچمارک» (NX-30):
           هر آیتم یک بازی با میانگین فریم دو طرف در سه رزولوشن. */
        [
            'key'         => 'nx30-bench-war',
            'title'       => 'نبرد بنچمارک (ابزارک NX-30)',
            'description' => 'بازی‌های نبرد بنچمارک را نامحدود وارد کنید؛ برای هر بازی میانگین فریم دو طرف در رزولوشن‌های ۱۰۸۰p / 2K / 4K. کالاهای دو طرف از خود ویجت انتخاب می‌شوند.',
            'icon'        => 'trending-up',
            'entries'     => [
                'label'  => 'بازی',
                'fields' => [
                    ['key' => 'title', 'label' => 'نام بازی', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً Cyberpunk 2077', 'col' => 'half'],
                    ['key' => 'fhd_a', 'label' => '۱۰۸۰p — طرف اول', 'type' => 'number', 'placeholder' => '214', 'col' => 'half'],
                    ['key' => 'fhd_b', 'label' => '۱۰۸۰p — طرف دوم', 'type' => 'number', 'placeholder' => '198', 'col' => 'half'],
                    ['key' => 'qhd_a', 'label' => '2K — طرف اول', 'type' => 'number', 'placeholder' => '162', 'col' => 'half'],
                    ['key' => 'qhd_b', 'label' => '2K — طرف دوم', 'type' => 'number', 'placeholder' => '158', 'col' => 'half'],
                    ['key' => 'uhd_a', 'label' => '4K — طرف اول', 'type' => 'number', 'placeholder' => '98', 'col' => 'half'],
                    ['key' => 'uhd_b', 'label' => '4K — طرف دوم', 'type' => 'number', 'placeholder' => '102', 'col' => 'half'],
                ],
                'defaults' => [
                    ['title' => 'Cyberpunk 2077', 'fhd_a' => '214', 'fhd_b' => '198', 'qhd_a' => '162', 'qhd_b' => '158', 'uhd_a' => '98',  'uhd_b' => '102'],
                    ['title' => 'CS 2',          'fhd_a' => '386', 'fhd_b' => '402', 'qhd_a' => '291', 'qhd_b' => '322', 'uhd_a' => '176', 'uhd_b' => '196'],
                    ['title' => 'Warzone',       'fhd_a' => '298', 'fhd_b' => '276', 'qhd_a' => '224', 'qhd_b' => '215', 'uhd_a' => '134', 'uhd_b' => '124'],
                ],
            ],
        ],

        /* صفحهٔ چالش‌های هفتگی ویجت «چالش‌های هفتگی آرنا» (NX-31):
           نشان/امتیاز/عنوان/جایزه/توضیح/شمارش معکوس/پیشرفت/دکمهٔ ورود. */
        [
            'key'         => 'nx31-challenges',
            'title'       => 'چالش‌های هفتگی آرنا (ابزارک NX-31)',
            'description' => 'چالش‌های هفتگی را نامحدود وارد کنید؛ هر چالش نشان، امتیاز آرنا، توضیح، شمارش معکوس پایان، نوار پیشرفت ثبت‌نام و دکمهٔ ورود دارد.',
            'icon'        => 'timer',
            'entries'     => [
                'label'  => 'چالش',
                'fields' => [
                    ['key' => 'badge', 'label' => 'نشان چالش', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً چالش فریم‌سنجی', 'col' => 'half'],
                    ['key' => 'points', 'label' => 'امتیاز آرنا', 'type' => 'text', 'placeholder' => 'مثلاً +۱۵۰ امتیاز آرنا', 'col' => 'half'],
                    ['key' => 'name', 'label' => 'عنوان چالش', 'type' => 'text', 'placeholder' => 'مثلاً بیشترین میانگین FPS ثبت‌شده', 'col' => 'half'],
                    ['key' => 'prize', 'label' => 'نشان جایزه', 'type' => 'text', 'placeholder' => 'مثلاً جایزه: RTX 5060', 'col' => 'half'],
                    ['key' => 'desc', 'label' => 'توضیح چالش', 'type' => 'textarea', 'col' => 'full'],
                    ['key' => 'ends_at', 'label' => 'زمان پایان (شمارش معکوس)', 'type' => 'text', 'placeholder' => '2026-12-19T21:00:00', 'col' => 'half'],
                    ['key' => 'progress', 'label' => 'پیشرفت ثبت‌نام (٪)', 'type' => 'number', 'placeholder' => '74', 'col' => 'half'],
                    ['key' => 'participants', 'label' => 'متن ثبت‌نام‌کننده‌ها', 'type' => 'text', 'placeholder' => 'مثلاً ۹۲۴ گیمر ثبت‌نام کرده', 'col' => 'half'],
                    ['key' => 'btn_text', 'label' => 'متن دکمهٔ ورود', 'type' => 'text', 'placeholder' => 'مثلاً ورود به چالش', 'col' => 'half'],
                    ['key' => 'join_message', 'label' => 'پیام بعد از کلیک ورود', 'type' => 'text', 'placeholder' => 'مثلاً به چالش فریم‌سنجی وارد شدی', 'col' => 'half'],
                    [
                        'key' => 'color', 'label' => 'رنگ نشان و خط بالای کارت', 'type' => 'select', 'default' => 'volt', 'col' => 'half',
                        'options' => [
                            ['value' => 'volt', 'title' => 'سبز ولت'],
                            ['value' => 'cyan', 'title' => 'آبی سایان'],
                            ['value' => 'magenta', 'title' => 'صورتی ماژنتا'],
                            ['value' => 'amber', 'title' => 'زرد کهربایی'],
                            ['value' => 'green', 'title' => 'سبز موفقیت'],
                        ],
                    ],
                ],
                'defaults' => [
                    [
                        'badge' => 'چالش فریم‌سنجی', 'points' => '+۱۵۰ امتیاز آرنا',
                        'name' => 'بیشترین میانگین FPS ثبت‌شده', 'prize' => 'جایزه: RTX 5060',
                        'desc' => 'در آزمایشگاه آرنا با تنظیمات یکسان اسکرین‌شات بنچمارک بفرست؛ سه نفر اول جوایز سخت‌افزاری می‌گیرند.',
                        'ends_at' => '2026-12-19T21:00:00', 'progress' => '74',
                        'participants' => '۹۲۴ گیمر ثبت‌نام کرده', 'btn_text' => 'ورود به چالش',
                        'join_message' => 'به چالش فریم‌سنجی وارد شدی — کد پیگیری: ARN-7-FR', 'color' => 'volt',
                    ],
                    [
                        'badge' => 'چالش کابل‌منیجمنت', 'points' => '+۱۲۰ امتیاز آرنا',
                        'name' => 'تمیزترین مسیرکشی پشت کیس', 'prize' => 'جایزه: کیس آرنایی + فن RGB',
                        'desc' => 'عکس پشت کیس را با هشتگ آرنا بفرست؛ داوری ترکیبی از امتیاز جامعه و هیئت داوران نکسو.',
                        'ends_at' => '2026-12-22T18:30:00', 'progress' => '52',
                        'participants' => '۶۱۰ گیمر ثبت‌نام کرده', 'btn_text' => 'ورود به چالش',
                        'join_message' => 'به چالش کابل‌منیجمنت وارد شدی — کد پیگیری: ARN-7-CM', 'color' => 'cyan',
                    ],
                    [
                        'badge' => 'چالش RGB-sync', 'points' => '+۱۰۰ امتیاز آرنا',
                        'name' => 'همگام‌سازی نور با فریم', 'prize' => 'جایزه: هدست بی‌سیم',
                        'desc' => 'بهترین افکت همگام‌شده با نرخ فریم، پخش زنده روی صفحه توییچ آرنا می‌شود؛ رأی جامعه در امتیاز نهایی است.',
                        'ends_at' => '2026-12-25T20:00:00', 'progress' => '38',
                        'participants' => '۴۴۸ گیمر ثبت‌نام کرده', 'btn_text' => 'ورود به چالش',
                        'join_message' => 'به چالش RGB-sync وارد شدی — کد پیگیری: ARN-7-RG', 'color' => 'magenta',
                    ],
                ],
            ],
        ],

        /* صفحهٔ تیم‌های فصل ویجت «تیم‌های فصل» (NX-32): اسکوادهای نامحدود. */
        [
            'key'         => 'nx32-teams',
            'title'       => 'تیم‌های فصل (ابزارک NX-32)',
            'description' => 'اسکوادهای فصل را نامحدود وارد کنید؛ نام، دپارتمان، نرخ برد، تعداد مپ، نشان رتبه و لوگوی هر تیم.',
            'icon'        => 'users',
            'entries'     => [
                'label'  => 'تیم',
                'fields' => [
                    ['key' => 'name', 'label' => 'نام تیم', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً Volt Storm', 'col' => 'half'],
                    ['key' => 'division', 'label' => 'دپارتمان', 'type' => 'text', 'placeholder' => 'مثلاً WARZONE DIVISION', 'col' => 'half'],
                    ['key' => 'win', 'label' => 'نرخ برد', 'type' => 'text', 'placeholder' => 'مثلاً ۸۶٪', 'col' => 'half'],
                    ['key' => 'maps', 'label' => 'تعداد مپ', 'type' => 'text', 'placeholder' => 'مثلاً ۹۶', 'col' => 'half'],
                    ['key' => 'rank_text', 'label' => 'نشان رتبه', 'type' => 'text', 'placeholder' => 'مثلاً رتبه ۱ · ۹۸,۴۰۰ امتیاز', 'col' => 'half'],
                    [
                        'key' => 'badge', 'label' => 'رنگ نشان رتبه', 'type' => 'select', 'default' => 'line', 'col' => 'half',
                        'options' => [
                            ['value' => 'volt', 'title' => 'سبز ولت (رتبه ۱)'],
                            ['value' => 'line', 'title' => 'خطی ساده'],
                            ['value' => 'magenta', 'title' => 'صورتی ماژنتا'],
                        ],
                    ],
                    ['key' => 'image', 'label' => 'آدرس لوگوی تیم', 'type' => 'text', 'placeholder' => 'خالی = لوگوی پیش‌فرض', 'col' => 'full'],
                ],
                'defaults' => [
                    ['name' => 'Volt Storm',       'division' => 'WARZONE DIVISION', 'win' => '۸۶٪', 'maps' => '۹۶',  'rank_text' => 'رتبه ۱ · ۹۸,۴۰۰ امتیاز', 'badge' => 'volt',    'image' => ''],
                    ['name' => 'Nexsu Wolves',     'division' => 'CS2 DIVISION',     'win' => '۸۴٪', 'maps' => '۱۲۰', 'rank_text' => 'رتبه ۲ · ۹۱,۲۰۰ امتیاز', 'badge' => 'line',    'image' => ''],
                    ['name' => 'Nexsu Falcons',    'division' => 'VALORANT',         'win' => '۷۹٪', 'maps' => '۹۸',  'rank_text' => 'رتبه ۳ · ۸۷,۶۵۰ امتیاز', 'badge' => 'line',    'image' => ''],
                    ['name' => 'Pixel Gang',       'division' => 'FORTNITE',         'win' => '۷۳٪', 'maps' => '۵۹',  'rank_text' => 'رتبه ۴ · ۸۲,۳۰۰ امتیاز', 'badge' => 'line',    'image' => ''],
                    ['name' => 'Iron Claw',        'division' => 'CS2 DIVISION',     'win' => '۶۹٪', 'maps' => '۶۴',  'rank_text' => 'رتبه ۵ · ۷۸,۹۰۰ امتیاز', 'badge' => 'line',    'image' => ''],
                    ['name' => 'Magenta Reapers',  'division' => 'WARZONE DIVISION', 'win' => '۷۷٪', 'maps' => '۸۳',  'rank_text' => 'رتبه ۶ · ۷۶,۲۰۰ امتیاز', 'badge' => 'magenta', 'image' => ''],
                ],
            ],
        ],

        /* صفحهٔ جدول امتیازات ویجت «جدول امتیازات آرنا» (NX-33):
           ردیف‌های نامحدود جدول گیمرهای برتر. */
        [
            'key'         => 'nx33-leaderboard',
            'title'       => 'جدول امتیازات آرنا (ابزارک NX-33)',
            'description' => 'گیمرهای برتر فصل را نامحدود وارد کنید؛ رتبه از ترتیب آیتم‌ها ساخته می‌شود (ردیف اول = رتبه ۱ با نشان سبز ولت).',
            'icon'        => 'trophy',
            'entries'     => [
                'label'  => 'گیمر',
                'fields' => [
                    ['key' => 'name', 'label' => 'نام گیمر', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً آرسن «Phoenix» رستمی', 'col' => 'half'],
                    ['key' => 'tagline', 'label' => 'زیرنویس نام', 'type' => 'text', 'placeholder' => 'مثلاً کاپیتان فصل ۷', 'col' => 'half'],
                    ['key' => 'team', 'label' => 'تیم', 'type' => 'text', 'placeholder' => 'مثلاً Volt Storm', 'col' => 'half'],
                    ['key' => 'fps', 'label' => 'میانگین FPS', 'type' => 'text', 'placeholder' => 'مثلاً ۳۴۲', 'col' => 'half'],
                    ['key' => 'score', 'label' => 'امتیاز', 'type' => 'text', 'placeholder' => 'مثلاً ۹۸,۴۰۰', 'col' => 'half'],
                ],
                'defaults' => [
                    ['name' => 'آرسن «Phoenix» رستمی', 'tagline' => 'کاپیتان فصل ۷', 'team' => 'Volt Storm',    'fps' => '۳۴۲',   'score' => '۹۸,۴۰۰'],
                    ['name' => 'مریم «Sn1per» کاظمی',  'tagline' => '',              'team' => 'Nexsu Wolves',  'fps' => '۳۱۸',   'score' => '۹۱,۲۰۰'],
                    ['name' => 'سینا «Ghost» احمدی',   'tagline' => '',              'team' => 'Pixel Gang',    'fps' => '۳۰۱',   'score' => '۸۷,۶۵۰'],
                    ['name' => 'نگار «Vex» موسوی',     'tagline' => '',              'team' => 'Nexsu Falcons', 'fps' => '۲۸۹',   'score' => '۸۲,۳۰۰'],
                    ['name' => 'پویا «Blaze» کریمی',   'tagline' => '',              'team' => 'Iron Claw',     'fps' => '۲۷۴',   'score' => '۷۸,۹۰۰'],
                ],
            ],
        ],

        /* صفحهٔ دروپ‌های زنده ویجت «دروپ‌های زنده» (NX-34):
           هر دروپ به یک کالای واقعی وصل می‌شود؛ تصویر/قیمت/لینک از کالا. */
        [
            'key'         => 'nx34-live-drops',
            'title'       => 'دروپ‌های زنده (ابزارک NX-34)',
            'description' => 'دروپ‌های محدود را نامحدود وارد کنید؛ هر دروپ به یک کالای فروشگاه وصل می‌شود (تصویر و قیمت از خود کالا) با شمارش معکوس پایان و نوار استوک رزرو.',
            'icon'        => 'radio',
            'entries'     => [
                'label'  => 'دروپ',
                'fields' => [
                    ['key' => 'title_display', 'label' => 'عنوان نمایشی (خالی = عنوان کالا)', 'type' => 'text', 'col' => 'half'],
                    ['key' => 'product_id', 'label' => 'شناسهٔ کالا', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً 12', 'col' => 'half'],
                    ['key' => 'ends_at', 'label' => 'پایان دروپ (شمارش معکوس)', 'type' => 'text', 'placeholder' => '2026-12-18T19:00:00', 'col' => 'half'],
                    ['key' => 'badge', 'label' => 'نشان کارت', 'type' => 'text', 'placeholder' => 'مثلاً محدود', 'col' => 'half'],
                    ['key' => 'reserved', 'label' => 'تعداد رزروشده', 'type' => 'number', 'placeholder' => '19', 'col' => 'half'],
                    ['key' => 'total', 'label' => 'مجموع موجودی', 'type' => 'number', 'placeholder' => '50', 'col' => 'half'],
                ],
                'defaults' => [],
            ],
        ],

        /* صفحهٔ کارت‌های جامعه ویجت «جامعهٔ آرنا» (NX-35):
           کارت‌های پیوستن (دیسکورد/توییچ/مسابقات و…) نامحدود. */
        [
            'key'         => 'nx35-community',
            'title'       => 'جامعهٔ آرنا (ابزارک NX-35)',
            'description' => 'کارت‌های پیوستن به جامعه را نامحدود وارد کنید؛ هر کارت آیکون، رنگ، توضیح، عدد شاخص و لینک دارد.',
            'icon'        => 'message-circle',
            'entries'     => [
                'label'  => 'کارت جامعه',
                'fields' => [
                    ['key' => 'title', 'label' => 'عنوان کارت', 'type' => 'text', 'required' => true, 'placeholder' => 'مثلاً دیسکورد آرنا', 'col' => 'half'],
                    ['key' => 'desc', 'label' => 'توضیح کارت', 'type' => 'textarea', 'col' => 'full'],
                    ['key' => 'count', 'label' => 'عدد شاخص', 'type' => 'text', 'placeholder' => 'مثلاً ۴۸٬۲۰۰', 'col' => 'half'],
                    ['key' => 'count_label', 'label' => 'برچسب عدد', 'type' => 'text', 'placeholder' => 'مثلاً عضو فعال', 'col' => 'half'],
                    [
                        'key' => 'icon', 'label' => 'آیکون', 'type' => 'select', 'default' => 'gamepad', 'col' => 'half',
                        'options' => [
                            ['value' => 'gamepad', 'title' => 'دستهٔ بازی'],
                            ['value' => 'twitch', 'title' => 'توییچ'],
                            ['value' => 'trophy', 'title' => 'جام'],
                            ['value' => 'bell', 'title' => 'زنگ'],
                            ['value' => 'zap', 'title' => 'برق'],
                            ['value' => 'flame', 'title' => 'شعله'],
                            ['value' => 'star', 'title' => 'ستاره'],
                            ['value' => 'gift', 'title' => 'هدیه'],
                        ],
                    ],
                    [
                        'key' => 'color', 'label' => 'رنگ کارت', 'type' => 'select', 'default' => 'v1', 'col' => 'half',
                        'options' => [
                            ['value' => 'v1', 'title' => 'سبز ولت'],
                            ['value' => 'v2', 'title' => 'صورتی ماژنتا'],
                            ['value' => 'v3', 'title' => 'آبی سایان'],
                            ['value' => 'v4', 'title' => 'زرد کهربایی'],
                            ['value' => 'v5', 'title' => 'قرمز'],
                        ],
                    ],
                    ['key' => 'link', 'label' => 'لینک کارت', 'type' => 'text', 'placeholder' => 'مثلاً /contact-us', 'col' => 'half'],
                ],
                'defaults' => [
                    [
                        'title' => 'دیسکورد آرنا',
                        'desc' => 'چت تیمی، فرمان چالش‌ها و اعلام لحظه‌ای دروپ‌ها؛',
                        'count' => '۴۸٬۲۰۰', 'count_label' => 'عضو فعال', 'icon' => 'gamepad', 'color' => 'v1', 'link' => '',
                    ],
                    [
                        'title' => 'توییچ آرنا',
                        'desc' => 'پخش زنده مسابقات و رأی‌گیری تیم‌ها هر شب ساعت ۲۱؛',
                        'count' => '۱۲٬۶۰۰', 'count_label' => 'فالوور', 'icon' => 'twitch', 'color' => 'v2', 'link' => '',
                    ],
                    [
                        'title' => 'مسابقات هفتگی',
                        'desc' => 'ثبت‌نام رایگان تورنمنت‌های تیمی؛',
                        'count' => '۴۶۰', 'count_label' => 'تورنمنت برگزارشده', 'icon' => 'trophy', 'color' => 'v3', 'link' => '',
                    ],
                ],
            ],
        ],
    ],
];
