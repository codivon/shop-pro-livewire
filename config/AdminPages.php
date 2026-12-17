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
    ],
];
