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

return [

    /* ═══════════ ۰۱ — سرصفحهٔ مجله ═══════════ */

    'nb01-mag-head' => [
        'title' => 'سرصفحهٔ مجله (عنوان بزرگ + آمار)',
        'area' => 'top',
        'image' => 'widgets/nb01-mag-head.jpg',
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
        ]),
    ],

    /* ═══════════ ۰۲ — مقاله شاخص هفته ═══════════ */

    'nb02-featured-hero' => [
        'title' => 'مقاله شاخص (بنر بزرگ مقاله)',
        'area' => 'top',
        'image' => 'widgets/nb02-featured-hero.jpg',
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
        ]),
    ],

    /* ═══════════ ۰۳ — انتخاب سردبیر ═══════════ */

    'nb03-editors-pick' => [
        'title' => 'انتخاب سردبیر (ریل مقالات)',
        'area' => 'main',
        'image' => 'widgets/nb03-editors-pick.jpg',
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
            ]
        ),
    ],

    /* ═══════════ ۰۴ — دسته‌بندی مقالات (چیپ‌ها) ═══════════ */

    'nb04-category-chips' => [
        'title' => 'دسته‌بندی مقالات (چیپ‌ها)',
        'area' => 'main',
        'image' => 'widgets/nb04-category-chips.jpg',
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
        ]),
    ],

    /* ═══════════ ۰۵ — جدیدترین مقالات (گرید با صفحه‌بندی) ═══════════ */

    'nb05-latest-grid' => [
        'title' => 'جدیدترین مقالات (گرید اصلی مجله)',
        'area' => 'main',
        'image' => 'widgets/nb05-latest-grid.jpg',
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
            ]
        ),
    ],

    /* ═══════════ ۰۶ — ویدیوهای مجله ═══════════ */

    'nb06-video-grid' => [
        'title' => 'ویدیوهای مجله (کارت‌های ویدیویی)',
        'area' => 'bottom',
        'image' => 'widgets/nb06-video-grid.jpg',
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
            ]
        ),
    ],

    /* ═══════════ ۰۷ — ترندهای جستجو (تیکر) ═══════════ */

    'nb07-trends-ticker' => [
        'title' => 'ترندهای جستجو (تیکر داغ)',
        'area' => 'bottom',
        'image' => 'widgets/nb07-trends-ticker.jpg',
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
        ]),
    ],

];
