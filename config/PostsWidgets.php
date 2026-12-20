<?php

/*
 |--------------------------------------------------------------------------
 | NexusTheme — کاتالوگ ابزارک‌های مجله (صفحهٔ blog)
 |--------------------------------------------------------------------------
 | هر «سکشن» صفحهٔ مجلهٔ قالب NEXSU (blog.html) = یک ابزارک مستقل.
 | نواحی: top (همیشه فول‌عرض) / main (با یا بدون سایدبار) /
 |        sidebar (ستون کنار) / bottom (همیشه فول‌عرض).
 | بستهٔ تنظیمات مشترک + سربرگ استاندارد مثل صفحهٔ اصلی؛ تنظیمات
 | اختصاصی هر ابزارک مخصوص خودش.
 |--------------------------------------------------------------------------
 */

if (!function_exists('nbx_shared_opts')) {
    function nbx_shared_opts(string $bgDefault = 'none'): array
    {
        return [
            [
                'title' => 'پس‌زمینهٔ بخش',
                'key' => 'bg_style',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'none', 'title' => 'بدون پس‌زمینه (رنگ صفحه)'],
                    ['value' => 'panel', 'title' => 'کارت پنلی (سطح روشن‌تر)'],
                    ['value' => 'pbox', 'title' => 'جعبهٔ برجستهٔ پنلی'],
                    ['value' => 'grad-volt', 'title' => 'گرادیان ولت'],
                    ['value' => 'grad-magenta', 'title' => 'گرادیان مجنتا'],
                    ['value' => 'grad-dark', 'title' => 'گرادیان تیره'],
                    ['value' => 'grad-fire', 'title' => 'گرادیان آتشین'],
                    ['value' => 'soft-volt', 'title' => 'سبز ولت ملایم'],
                    ['value' => 'soft-magenta', 'title' => 'مجنتا ملایم'],
                    ['value' => 'soft-cyan', 'title' => 'فیروزه‌ای ملایم'],
                    ['value' => 'soft-amber', 'title' => 'کهربایی ملایم'],
                    ['value' => 'soft-green', 'title' => 'سبز ملایم'],
                ],
                'default' => $bgDefault,
            ],
            [
                'title' => 'رنگ دلخواه پس‌زمینه (کد HEX)',
                'key' => 'bg_custom',
                'input-type' => 'input',
                'type' => 'color',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'عرض بخش',
                'key' => 'container',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'wrap', 'title' => 'عرض استاندارد (کانتینر)'],
                    ['value' => 'full', 'title' => 'تمام‌عرض'],
                ],
                'default' => 'wrap',
            ],
            [
                'title' => 'فاصلهٔ اضافی از بالا (px)',
                'key' => 'mt',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '0',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'فاصلهٔ اضافی از پایین (px)',
                'key' => 'mb',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '0',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کلاس سفارشی CSS',
                'key' => 'custom_class',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
        ];
    }
}

if (!function_exists('nbx_head_opts')) {
    function nbx_head_opts(
        string $tag = '',
        string $title = '',
        string $subtitle = '',
        string $link = '',
        string $linkText = 'نمایش همه',
        bool $withGlitch = false,
        bool $withNav = false
    ): array {
        $opts = [
            [
                'title' => 'نمایش سربرگ',
                'key' => 'show_title',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'نشان بالای عنوان (لاتین)',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => $tag,
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => $title,
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'توضیح زیر عنوان',
                'key' => 'subtitle',
                'input-type' => 'input',
                'type' => 'text',
                'default' => $subtitle,
                'class' => 'col-md-12 col-12',
            ],
        ];
        if ($withGlitch) {
            $opts[] = [
                'title' => 'افکت گلیچ عنوان',
                'key' => 'head_glitch',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'no',
            ];
        }
        $opts[] = [
            'title' => 'لینک دکمهٔ کنار سربرگ',
            'key' => 'title_link',
            'input-type' => 'input',
            'type' => 'text',
            'default' => $link,
            'class' => 'col-md-5 col-6 dir-ltr',
        ];
        $opts[] = [
            'title' => 'متن دکمهٔ سربرگ',
            'key' => 'title_link_text',
            'input-type' => 'input',
            'type' => 'text',
            'default' => $linkText,
            'class' => 'col-md-4 col-6',
        ];
        if ($withNav) {
            $opts[] = [
                'title' => 'فلش‌های اسکرول کنار سربرگ',
                'key' => 'head_nav',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله (نیاز به ریل)'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ];
        }
        return $opts;
    }
}

if (!function_exists('nbx_sidebar_toggle')) {
    /**
     * فاز ۲۳ — گزینهٔ مشترک «نمایش سایدبار کنار ویجت».
     * وقتی «بله» باشد، ستون سایدبار (۳۲۰px سمت چپ در RTL — کنارِ این ویجت)
     * رندر می‌شود و ابزارک‌های ناحیهٔ sidebar به ترتیب خودشان داخلش می‌نشینند.
     * فاز ۲۴ (درخواست کاربر) — سخت‌گیری کامل: با «خیر» ویجت یک سطرِ کاملِ
     * مستقل می‌گیرد و هیچ فالبکی سایدبار را کنارش رندر نمی‌کند؛ اگر هیچ
     * ویجتی «بله» نباشد، ستون سایدبار اصلاً نمایش داده نمی‌شود.
     */
    function nbx_sidebar_toggle(string $default = 'no'): array
    {
        return [
            'title' => 'نمایش سایدبار کنار ویجت',
            'key' => 'sidebar_active',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'help' => 'با «بله»، ستون سایدبار (ابزارک‌های ناحیهٔ sidebar) کنار همین ویجت و در سمت چپ رندر می‌شود؛ با «خیر» این ویجت یک سطر کامل مستقل می‌گیرد و سایدبار کنارش نمی‌آید.',
            'options' => [
                ['value' => 'yes', 'title' => 'بله — سایدبار کنار این ویجت'],
                ['value' => 'no', 'title' => 'خیر — سطر کامل مستقل'],
            ],
            'default' => $default,
        ];
    }
}

if (!function_exists('nbx_side_opts')) {
    /**
     * فاز ۲۳ — بستهٔ تنظیمات مشترک ابزارک‌های ناحیهٔ sidebar.
     * این ابزارک‌ها کارت‌های nx-side-card داخل ستون سایدبار هستند؛
     * bg_style/container/shared مثل سکشن‌های تمام‌عرض معنا ندارند.
     */
    function nbx_side_opts(): array
    {
        return [
            [
                'title' => 'رنگ دلخواه پس‌زمینه (کد HEX)',
                'key' => 'bg_custom',
                'input-type' => 'input',
                'type' => 'color',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'فاصلهٔ اضافی از بالا (px)',
                'key' => 'mt',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '0',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'فاصلهٔ اضافی از پایین (px)',
                'key' => 'mb',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '0',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کلاس سفارشی CSS',
                'key' => 'custom_class',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
        ];
    }
}

return [

    /* ═══════════ ۰۱ — سرصفحهٔ مجله ═══════════ */

    'nb01-mag-head' => [
        'title' => 'سرصفحهٔ مجله (عنوان بزرگ + آمار)',
        'area' => 'top',
        'image' => 'img/widgets/nb01-mag-head.jpg',
        'options' => array_merge(nbx_shared_opts('none'), [
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'NEXSU MAG',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان صفحه',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مجلهٔ فروشگاه',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح زیر عنوان',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'هر هفته راهنمای خرید، بررسی واقعی و آموزش؛ بدون تبلیغ چرب و نرم، فقط دیتا.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'افکت گلیچ عنوان',
                'key' => 'head_glitch',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'آمار ۱ — عدد',
                'key' => 'stat1_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '312',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۱ — عنوان',
                'key' => 'stat1_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مقاله منتشرشده',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'آمار ۲ — عدد',
                'key' => 'stat2_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '48',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۲ — عنوان',
                'key' => 'stat2_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'بررسی اختصاصی',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'آمار ۳ — عدد',
                'key' => 'stat3_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '26',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۳ — عنوان',
                'key' => 'stat3_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'نویسنده و کارشناس',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'منبع آمار — واقعی یا دستی',
                'key' => 'stats_source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'db', 'title' => 'واقعی — تعداد مقاله/نویسنده/بازدید/دیدگاه'],
                    ['value' => 'manual', 'title' => 'دستی — اعداد زیر'],
                ],
                'default' => 'db',
            ],
            nbx_sidebar_toggle(),
        ]),
    ],

    /* ═══════════ ۰۲ — مقاله شاخص هفته ═══════════ */

    'nb02-featured-hero' => [
        'title' => 'مقاله شاخص (بنر بزرگ مقاله)',
        'area' => 'top',
        'image' => 'img/widgets/nb02-featured-hero.jpg',
        'options' => array_merge(nbx_shared_opts('none'), [
            [
                'title' => 'منبع مقاله',
                'key' => 'source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'db', 'title' => 'جدیدترین/دسته‌بندی‌شده از مجله'],
                    ['value' => 'manual', 'title' => 'فهرست دستی (زیر)'],
                ],
                'default' => 'db',
            ],
            [
                'title' => 'فهرست دستی — تصویر (فایل)',
                'key' => 'manual_image',
                'input-type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'فهرست دستی — آدرس تصویر (URL — بر فایل اولویت دارد)',
                'key' => 'manual_image_url',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'فهرست دستی — نشان',
                'key' => 'manual_badge',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'داغ این هفته',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'فهرست دستی — عنوان',
                'key' => 'manual_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'عنوان مقاله شاخص این هفته',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'فهرست دستی — توضیح',
                'key' => 'manual_desc',
                'input-type' => 'textarea',
                'default' => 'خلاصه‌ای کوتاه از مقالهٔ شاخص؛ چرا خواندنش ارزش دارد.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'فهرست دستی — لینک',
                'key' => 'manual_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog/articles',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'متن دکمهٔ مطالعه',
                'key' => 'cta_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مطالعه مقاله',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'نشان روی بنر (حالت مجله)',
                'key' => 'badge_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'داغ این هفته',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'ارتفاع بنر (px)',
                'key' => 'height',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '430',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'نمایش متادیتا (نویسنده/تاریخ/زمان/بازدید)',
                'key' => 'show_meta',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'انتخاب دسته‌های مجله (حالت مجله)',
                'key' => 'post_categories',
                'input-type' => 'post_categories',
                'class' => 'col-span-full',
            ],
            nbx_sidebar_toggle(),
        ]),
    ],

    /* ═══════════ ۰۳ — انتخاب سردبیر ═══════════ */

    'nb03-editors-pick' => [
        'title' => 'انتخاب سردبیر (ریل مقالات)',
        'area' => 'main',
        'image' => 'img/widgets/nb03-editors-pick.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('EDITORS PICK', 'انتخاب سردبیر', 'مطالبی که تیم تحریریه خواندنی‌تر دانست', '', '', false, true),
            [
                [
                    'title' => 'تعداد مقالات',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '6',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نشان دسته روی کارت',
                    'key' => 'show_cat_badge',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش زمان مطالعه',
                    'key' => 'show_reading',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش بازدید',
                    'key' => 'show_views',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۰۴ — دسته‌بندی مقالات (چیپ‌ها) ═══════════ */

    'nb04-category-chips' => [
        'title' => 'دسته‌بندی مقالات (چیپ‌ها)',
        'area' => 'main',
        'image' => 'img/widgets/nb04-category-chips.jpg',
        'options' => array_merge(nbx_shared_opts('none'), [
            [
                'title' => 'منبع دسته‌ها',
                'key' => 'source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'db', 'title' => 'دسته‌های مجله'],
                    ['value' => 'manual', 'title' => 'فهرست دستی'],
                ],
                'default' => 'db',
            ],
            [
                'title' => 'تعداد دسته (حالت مجله)',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '7',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'فهرست دستی (هر خط یک دسته)',
                'key' => 'chips_text',
                'input-type' => 'textarea',
                'default' => "همه\nراهنمای خرید\nبررسی\nلوازم جانبی\nتورنمنت\nمصاحبه",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'چیپ ویژهٔ پایین — متن',
                'key' => 'extra_chip_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خبرنامه فناوری',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'چیپ ویژهٔ پایین — لینک',
                'key' => 'extra_chip_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog/articles',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
            nbx_sidebar_toggle(),
        ]),
    ],

    /* ═══════════ ۰۵ — جدیدترین مقالات (گرید با صفحه‌بندی) ═══════════ */

    'nb05-latest-grid' => [
        'title' => 'جدیدترین مقالات (گرید اصلی مجله)',
        'area' => 'main',
        'image' => 'img/widgets/nb05-latest-grid.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('FRESH DROP', 'جدیدترین مقالات', 'تازه‌های تحریریه؛ به‌روزرسانی هر روز صبح', '', 'نسخه‌ی خبرنامه'),
            [
                [
                    'title' => 'صفحه‌بندی',
                    'key' => 'paginated',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله (صفحه‌بندی خودکار زیر گرید)'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'تعداد در هر صفحه',
                    'key' => 'per_page',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '9',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تعداد ستون‌های گرید',
                    'key' => 'grid_cols',
                    'input-type' => 'select',
                    'class' => 'col-md-3 col-6',
                    'options' => [
                        ['value' => '2', 'title' => '۲ ستون'],
                        ['value' => '3', 'title' => '۳ ستون (پیش‌فرض قالب)'],
                        ['value' => '4', 'title' => '۴ ستون'],
                    ],
                    'default' => '3',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نشان دسته',
                    'key' => 'show_cat_badge',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش خلاصه مقاله',
                    'key' => 'show_excerpt',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش بازدید',
                    'key' => 'show_views',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش زمان مطالعه',
                    'key' => 'show_reading',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۰۶ — ویدیوهای مجله ═══════════ */

    'nb06-video-grid' => [
        'title' => 'ویدیوهای مجله (کارت‌های ویدیویی)',
        'area' => 'bottom',
        'image' => 'img/widgets/nb06-video-grid.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('TV', 'ویدیوهای مجله', 'بازکردن جعبه، تست دما و مصاحبه‌های اختصاصی', '', '', false),
            [
                [
                    'title' => 'منبع ویدیوها',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'video', 'title' => 'مقالات ویدیویی مجله'],
                        ['value' => 'latest', 'title' => 'آخرین مقالات'],
                    ],
                    'default' => 'video',
                ],
                [
                    'title' => 'تعداد ویدیوها',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '3',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۰۷ — ترندهای جستجو (تیکر) ═══════════ */

    'nb07-trends-ticker' => [
        'title' => 'ترندهای جستجو (تیکر داغ)',
        'area' => 'bottom',
        'image' => 'img/widgets/nb07-trends-ticker.jpg',
        'options' => array_merge(nbx_shared_opts('none'), [
            [
                'title' => 'ترندها (هر خط یک مورد، با یا بدون #)',
                'key' => 'terms_text',
                'input-type' => 'textarea',
                'default' => "#پرفروش‌ترین‌ها\n#بررسی_۲۰۲۵\n#راهنمای_خرید\n#تورنمنت\n#اورکلاک_امن\n#مقایسه\n#تخفیف‌های_امروز",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'مدت هر دور انیمیشن (ثانیه)',
                'key' => 'speed',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '28',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'لینک ترندها',
                'key' => 'terms_link',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'search', 'title' => 'جستجوی فروشگاه (?q=)'],
                    ['value' => 'none', 'title' => 'بدون لینک'],
                ],
                'default' => 'search',
            ],
            nx_source_opts(['posts','manual'], 'posts'),
            [
                'title' => 'تعداد ترندها',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '10',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            nbx_sidebar_toggle(),
        ]),
    ],

    /* ═══════════ سایدبار — ابزارک‌های ستون کنار (فاز ۲۳) ═══════════
       این ابزارک‌ها فقط داخل ستون سایدبار رندر می‌شوند؛ ستون سایدبار
       کنارِ اولین ویجتِ دارای «نمایش سایدبار» (sidebar_active=yes) ظاهر
       می‌شود و ترتیب ابزارک‌های داخل آن = ترتیب پنل است. */

    /* ═══════════ SB-01 — جعبهٔ جستجو ═══════════ */

    'b18-sidebar-search' => [
        'title' => 'سایدبار: جعبهٔ جستجو',
        'area' => 'sidebar',
        'image' => 'img/widgets/b18-sidebar-search.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'جستجو در مجله',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'متن جای‌گزین فیلد',
                'key' => 'placeholder',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مثلاً: بهترین گوشی تا ۲۰ میلیون',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'search',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ SB-02 — دسته‌های مجله ═══════════ */

    'b19-sidebar-categories' => [
        'title' => 'سایدبار: دسته‌های مجله',
        'area' => 'sidebar',
        'image' => 'img/widgets/b19-sidebar-categories.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'دسته‌های مجله',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'grid',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'تعداد دسته‌ها',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '7',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ SB-03 — پربازدیدترین مقالات (جدید فاز ۲۳) ═══════════ */

    'b20-sidebar-mostviewed' => [
        'title' => 'سایدبار: پربازدیدترین مقالات (رتبه‌دار)',
        'area' => 'sidebar',
        'image' => 'img/widgets/b20-sidebar-mostviewed.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پربازدیدترین‌های این ماه',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'flame',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'بازهٔ زمانی',
                'key' => 'range',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'month', 'title' => 'این ۳۰ روز'],
                    ['value' => 'quarter', 'title' => 'این ۹۰ روز'],
                    ['value' => 'all', 'title' => 'همهٔ زمان‌ها'],
                ],
                'default' => 'month',
            ],
            [
                'title' => 'تعداد مقالات',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '5',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'نمایش تعداد بازدید',
                'key' => 'show_views',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'نمایش تاریخ',
                'key' => 'show_date',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'لینک پایین کارت',
                'key' => 'more_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog/articles?sort=most_viewed',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
            [
                'title' => 'متن لینک پایین کارت',
                'key' => 'more_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشاهدهٔ همهٔ پرخواننده‌ها',
                'class' => 'col-md-6 col-6',
            ],
        ]),
    ],

    /* ═══════════ SB-04 — دسترسی سریع به آرشیو (جدید فاز ۲۳) ═══════════ */

    'b21-sidebar-archive' => [
        'title' => 'سایدبار: دسترسی سریع به آرشیو',
        'area' => 'sidebar',
        'image' => 'img/widgets/b21-sidebar-archive.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'دسترسی سریع به آرشیو',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح کوتاه',
                'key' => 'desc',
                'input-type' => 'textarea',
                'default' => 'می‌توانید بین بیش از ۵۰ کلیدواژهٔ فنی جستجو کنید یا مستقیم سراغ تازه‌ترین‌ها بروید.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'نمایش فیلد جستجو',
                'key' => 'show_search',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'متن جای‌گزین جستجو',
                'key' => 'search_placeholder',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'کلیدواژه را بنویسید…',
                'class' => 'col-md-8 col-6',
            ],
            [
                'title' => 'منبع کلیدواژه‌های داغ',
                'key' => 'keywords_source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'popular', 'title' => 'جستجوهای پرطرفدار سایت'],
                    ['value' => 'manual', 'title' => 'فهرست دستی (زیر)'],
                    ['value' => 'none', 'title' => 'بدون کلیدواژه'],
                ],
                'default' => 'popular',
            ],
            [
                'title' => 'تعداد کلیدواژه‌ها',
                'key' => 'keywords_count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '6',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'فهرست دستی کلیدواژه‌ها (هر خط یک مورد)',
                'key' => 'keywords_text',
                'input-type' => 'textarea',
                'default' => "RTX 5090\nگیمینگ\n240Hz\nHDR\nDDR5\nکیبورد مکانیکی",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'دکمهٔ ۱ — متن',
                'key' => 'btn1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مقالات این هفته',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'دکمهٔ ۱ — لینک',
                'key' => 'btn1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog/articles',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
            [
                'title' => 'دکمهٔ ۲ — متن',
                'key' => 'btn2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خبرنامهٔ تکنولوژی',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'دکمهٔ ۲ — لینک',
                'key' => 'btn2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog/articles?sort=most_viewed',
                'class' => 'col-md-6 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ SB-05 — خبرنامهٔ مجله ═══════════ */

    'b16-newsletter-mini' => [
        'title' => 'سایدبار: خبرنامهٔ مجله',
        'area' => 'sidebar',
        'image' => 'img/widgets/b16-newsletter-mini.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'نمایش عنوان',
                'key' => 'show_title',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خبرنامهٔ مجله',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح زیر عنوان',
                'key' => 'subtitle',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خلاصهٔ هفتگی؛ هر شنبه صبح در صندوق ایمیل شما.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'متن دکمهٔ عضویت',
                'key' => 'button_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'عضویت در خبرنامه',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'mail',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ SB-06 — برچسب‌های داغ ═══════════ */

    'b15-tags-cloud' => [
        'title' => 'سایدبار: برچسب‌های داغ',
        'area' => 'sidebar',
        'image' => 'img/widgets/b15-tags-cloud.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'نمایش عنوان',
                'key' => 'show_title',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'برچسب‌های داغ',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'tag',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'تعداد برچسب‌ها',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '12',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ SB-07 — شبکه‌های اجتماعی (جدید فاز ۲۳) ═══════════ */

    'b22-sidebar-social' => [
        'title' => 'سایدبار: شبکه‌های اجتماعی (آمار دنبال‌کننده)',
        'area' => 'sidebar',
        'image' => 'img/widgets/b22-sidebar-social.jpg',
        'options' => array_merge(nbx_side_opts(), [
            [
                'title' => 'عنوان کارت',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مجله را دنبال کنید',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'آیکون عنوان',
                'key' => 'icon',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'share',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'توضیح کوتاه',
                'key' => 'note',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تازه‌ترین بررسی‌ها را زودتر از همه ببینید.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'نمایش تلگرام',
                'key' => 'show_telegram',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'شمارش تلگرام (مثلاً 23.5K)',
                'key' => 'telegram_members',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '23.5K',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'نمایش اینستاگرام',
                'key' => 'show_instagram',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'شمارش اینستاگرام',
                'key' => 'instagram_followers',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '18.1K',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'نمایش یوتیوب',
                'key' => 'show_youtube',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'شمارش یوتیوب',
                'key' => 'youtube_subscribers',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '9.6K',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'نمایش آپارات',
                'key' => 'show_aparat',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'no',
            ],
            [
                'title' => 'شمارش آپارات',
                'key' => 'aparat_followers',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۰۸ — موضوعات داغ مجله (جدید فاز ۲۳) ═══════════ */

    'nb08-topics-grid' => [
        'title' => 'موضوعات داغ مجله (کارت‌های موضوعی)',
        'area' => 'main',
        'image' => 'img/widgets/nb08-topics-grid.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('HOT TOPICS', 'موضوعات داغ مجله', 'از راهنمای خرید تا تورنمنت؛ هر موضوع یک ایستگاه کامل', '', '', false),
            [
                [
                    'title' => 'منبع موضوعات',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'دسته‌های مجله (واقعی)'],
                        ['value' => 'manual', 'title' => 'فهرست دستی (زیر)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد کارت‌ها',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '6',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تعداد ستون‌ها',
                    'key' => 'cols',
                    'input-type' => 'select',
                    'class' => 'col-md-3 col-6',
                    'options' => [
                        ['value' => '2', 'title' => '۲ ستون'],
                        ['value' => '3', 'title' => '۳ ستون (پیش‌فرض)'],
                        ['value' => '4', 'title' => '۴ ستون'],
                    ],
                    'default' => '3',
                ],
                [
                    'title' => 'نمایش تعداد مقاله',
                    'key' => 'show_count',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش آخرین مقالهٔ موضوع',
                    'key' => 'show_latest',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: عنوان | لینک | توضیح کوتاه)',
                    'key' => 'manual_text',
                    'input-type' => 'textarea',
                    'default' => "راهنمای خرید |/blog/articles|دکمه‌ها و معیارهای انتخاب درست\nبررسی سخت‌افزار |/blog/articles|تست واقعی روی میز تحریریه\nگیمینگ و تورنمنت |/blog/articles|اخبار مسابقات و تجهیزات رقابتی\nهوش مصنوعی |/blog/articles|ابزارها و مدل‌های کاربردی",
                    'class' => 'col-span-full',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۰۹ — نویسندگان مجله (جدید فاز ۲۳) ═══════════ */

    'nb09-authors' => [
        'title' => 'نویسندگان مجله (کارت‌های نویسنده)',
        'area' => 'main',
        'image' => 'img/widgets/nb09-authors.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('AUTHORS', 'نویسندگان و کارشناسان', 'چهره‌های پشت بررسی‌ها، تست‌ها و راهنماهای خرید', '', '', false),
            [
                [
                    'title' => 'منبع نویسندگان',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'نویسندگان واقعی مقالات'],
                        ['value' => 'manual', 'title' => 'فهرست دستی (زیر)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد نویسنده',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '4',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تعداد ستون‌ها',
                    'key' => 'cols',
                    'input-type' => 'select',
                    'class' => 'col-md-3 col-6',
                    'options' => [
                        ['value' => '2', 'title' => '۲ ستون'],
                        ['value' => '3', 'title' => '۳ ستون'],
                        ['value' => '4', 'title' => '۴ ستون (پیش‌فرض)'],
                    ],
                    'default' => '4',
                ],
                [
                    'title' => 'نمایش شمارش مقاله',
                    'key' => 'show_count',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'عنوان نقش پیش‌فرض',
                    'key' => 'role_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'نویسنده و کارشناس',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: نام | نقش | لینک)',
                    'key' => 'manual_text',
                    'input-type' => 'textarea',
                    'default' => "مهدی رضایی |سردبیر سخت‌افزار|/blog/articles\nسارا کریمی |کارشناس موبایل|/blog/articles\nعلی نادری |تست‌کنندهٔ گیمینگ|/blog/articles",
                    'class' => 'col-span-full',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۱۰ — تقویم تکنولوژی (جدید فاز ۲۳) ═══════════
       فاز ۲۴ — رویدادها فقط از «امکانات قالب ← تقویم تکنولوژی (NB-10)»
       می‌آیند (آیتم‌های نامحدود: عنوان/تاریخ شمسی/ساعت/نشان/توضیح/لینک)؛
       فیلدهای دستی قدیمی ev1..ev4 از تنظیمات ویجت حذف شدند چون صفحهٔ
       اختصاصی همهٔ این‌ها را نامحدود مدیریت می‌کند. ویو اگر صفحه هنوز
       ذخیره نشده باشد به اسلات‌های قدیمی ev1..ev4 فالبک می‌کند. */

    'nb10-tech-calendar' => [
        'title' => 'تقویم رویدادهای تکنولوژی (تایم‌لاین با شمارش معکوس)',
        'area' => 'main',
        'image' => 'img/widgets/nb10-tech-calendar.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('TECH CALENDAR', 'تقویم تکنولوژی', 'رونمایی‌ها، کمپین‌ها و رویدادهای پیشِ رو؛ با شمارش معکوس زنده', '', '', false),
            [
                [
                    'title' => 'نمایش شمارش معکوس رویدادهای آینده',
                    'key' => 'show_countdown',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'help' => 'رویدادها از «امکانات قالب ← تقویم تکنولوژی (NB-10)» مدیریت می‌شوند (عنوان، تاریخ شمسی، ساعت، نشان، توضیح و لینک هر رویداد).',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۱۱ — مقالات بزرگ + کوچک (جدید فاز ۲۴) ═══════════
       یک کارت بزرگ شاخص کنار ستون کارت‌های کوچک افقی — «بزرگ کوچک». */

    'nb11-posts-split' => [
        'title' => 'مقالات بزرگ + کوچک (لیست دوستونه)',
        'area' => 'main',
        'image' => 'img/widgets/nb11-posts-split.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('BIG & SMALL', 'بزرگ و کوچک', 'یک مقالهٔ شاخص کنار تازه‌ترین‌های تحریریه', '', 'همه مقالات'),
            [
                [
                    'title' => 'منبع محتوا',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'help' => 'حالت «دستی» آیتم‌های خودش را از «امکانات قالب ← مقالات بزرگ + کوچک (NB-11)» می‌خواند (آیتم اول = کارت بزرگ).',
                    'options' => [
                        ['value' => 'db', 'title' => 'مقالات واقعی مجله'],
                        ['value' => 'page', 'title' => 'صفحهٔ امکانات قالب (NB-11)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'ترتیب مقالات (حالت مجله)',
                    'key' => 'sort',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'latest', 'title' => 'تازه‌ترین'],
                        ['value' => 'mostviewed', 'title' => 'پربازدیدترین'],
                    ],
                    'default' => 'latest',
                ],
                [
                    'title' => 'تعداد کارت کوچک',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '4',
                    'help' => 'کارت بزرگ همیشه اولین مقاله است؛ این تعداد کنارش ستون کوچک می‌شود.',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نشان دسته',
                    'key' => 'show_cat_badge',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش متادیتا (بازدید/زمان مطالعه)',
                    'key' => 'show_meta',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۱۲ — مقالات سه‌تایی برجسته (جدید فاز ۲۴) ═══════════
       کارت‌های عریض تصویر-محور با عنوان روی گرادیان تصویر — «۳تایی». */

    'nb12-posts-trio' => [
        'title' => 'مقالات سه‌تایی برجسته (عنوان روی تصویر)',
        'area' => 'main',
        'image' => 'img/widgets/nb12-posts-trio.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('FEATURED TRIO', 'سه‌تایی برجسته', 'سه مقالهٔ ویژه با تصویر تمام‌قد و عنوان روی گرادیان', '', 'همه مقالات'),
            [
                [
                    'title' => 'منبع محتوا',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'help' => 'حالت «دستی» آیتم‌های خودش را از «امکانات قالب ← مقالات سه‌تایی برجسته (NB-12)» می‌خواند.',
                    'options' => [
                        ['value' => 'db', 'title' => 'مقالات واقعی مجله'],
                        ['value' => 'page', 'title' => 'صفحهٔ امکانات قالب (NB-12)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'ترتیب مقالات (حالت مجله)',
                    'key' => 'sort',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'latest', 'title' => 'تازه‌ترین'],
                        ['value' => 'mostviewed', 'title' => 'پربازدیدترین'],
                    ],
                    'default' => 'latest',
                ],
                [
                    'title' => 'تعداد کارت‌ها',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '3',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تعداد ستون‌ها',
                    'key' => 'cols',
                    'input-type' => 'select',
                    'class' => 'col-md-3 col-6',
                    'options' => [
                        ['value' => '2', 'title' => '۲ ستون'],
                        ['value' => '3', 'title' => '۳ ستون (پیش‌فرض)'],
                        ['value' => '4', 'title' => '۴ ستون'],
                    ],
                    'default' => '3',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نشان دسته',
                    'key' => 'show_cat_badge',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نمایش متادیتا (بازدید/زمان مطالعه)',
                    'key' => 'show_meta',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۱۳ — موزاییک مقالات (جدید فاز ۲۴) ═══════════
       گرید ترکیبی: اولین مقاله ۲×۲ بزرگ و بقیه خانه‌های ۱×۱ — «موزاییک». */

    'nb13-posts-mosaic' => [
        'title' => 'موزاییک مقالات (کارت بزرگ ۲×۲ + خانه‌های کوچک)',
        'area' => 'main',
        'image' => 'img/widgets/nb13-posts-mosaic.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('MOSAIC', 'موزاییک مجله', 'چیدمان ترکیبی تصویر-محور؛ اولین مقاله بزرگ‌تر از بقیه', '', 'همه مقالات'),
            [
                [
                    'title' => 'منبع محتوا',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'help' => 'حالت «دستی» آیتم‌های خودش را از «امکانات قالب ← موزاییک مقالات (NB-13)» می‌خواند (آیتم اول = خانهٔ بزرگ).',
                    'options' => [
                        ['value' => 'db', 'title' => 'مقالات واقعی مجله'],
                        ['value' => 'page', 'title' => 'صفحهٔ امکانات قالب (NB-13)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'ترتیب مقالات (حالت مجله)',
                    'key' => 'sort',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'latest', 'title' => 'تازه‌ترین'],
                        ['value' => 'mostviewed', 'title' => 'پربازدیدترین'],
                    ],
                    'default' => 'latest',
                ],
                [
                    'title' => 'تعداد خانه‌ها',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '6',
                    'help' => 'پیشنهاد: ۶ یا ۹ — گرید ۳ ستونه کامل می‌شود (یک بزرگ ۲×۲ + بقیه خانه‌های کوچک).',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نشان دسته',
                    'key' => 'show_cat_badge',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

    /* ═══════════ ۱۴ — فهرست رتبه‌دار مقالات (جدید فاز ۲۴) ═══════════
       ردیف‌های شماره‌دار (۰۱..) با تصویر بندانگشتی — سبک «برترین‌ها». */

    'nb14-posts-ranked' => [
        'title' => 'فهرست رتبه‌دار مقالات (برترین‌ها)',
        'area' => 'main',
        'image' => 'img/widgets/nb14-posts-ranked.jpg',
        'options' => array_merge(
            nbx_shared_opts('none'),
            nbx_head_opts('TOP RANKED', 'برترین‌های مجله', 'پرخواننده‌ترین‌ها با شمارهٔ رتبهٔ بزرگ', '', 'همه مقالات'),
            [
                [
                    'title' => 'منبع محتوا',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'help' => 'حالت «دستی» آیتم‌های خودش را از «امکانات قالب ← فهرست رتبه‌دار مقالات (NB-14)» می‌خواند.',
                    'options' => [
                        ['value' => 'db', 'title' => 'مقالات واقعی مجله'],
                        ['value' => 'page', 'title' => 'صفحهٔ امکانات قالب (NB-14)'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'ترتیب رتبه‌بندی (حالت مجله)',
                    'key' => 'sort',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'mostviewed', 'title' => 'پربازدیدترین'],
                        ['value' => 'latest', 'title' => 'تازه‌ترین'],
                    ],
                    'default' => 'mostviewed',
                ],
                [
                    'title' => 'تعداد ردیف‌ها',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '6',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'چیدمان دوستونه در دسکتاپ',
                    'key' => 'twocol',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله — دو ستون'],
                        ['value' => 'no', 'title' => 'خیر — تک‌ستون'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'انتخاب دسته‌های مجله',
                    'key' => 'post_categories',
                    'input-type' => 'post_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش تصویر بندانگشتی',
                    'key' => 'show_thumb',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                nbx_sidebar_toggle(),
            ]
        ),
    ],

];
