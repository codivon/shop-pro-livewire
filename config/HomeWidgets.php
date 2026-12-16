<?php

/*
 |--------------------------------------------------------------------------
 | NexusTheme — کاتالوگ ابزارک‌های صفحهٔ اصلی
 |--------------------------------------------------------------------------
 | هر «سکشن» صفحهٔ اصلی قالب NEXSU (index.html) = یک ابزارک مستقل.
 | ساختار هر ابزارک:
 |   title  — نام نمایشی در پنل
 |   image  — تصویر پیش‌نمایش (widgets/{key}.jpg)
 |   options— تنظیمات شخصی‌سازی؛ همهٔ ابزارک‌ها یک «بستهٔ تنظیمات مشترک»
 |            دارند (پس‌زمینه/عرض/فاصله/کلاس) + سربرگ استاندارد
 |            (نشان/عنوان/زیرعنوان/گلیچ/لینک) + تنظیمات اختصاصی خودش.
 | ترتیب آرایه = ترتیب پیش‌فرض چیدمان (دستور nexus:reset-widgets همین
 | ترتیب را می‌سازد و پنل اجازهٔ جابه‌جایی می‌دهد).
 |--------------------------------------------------------------------------
 */

/* بستهٔ تنظیمات مشترک همهٔ ابزارک‌ها — فقط بار اول ساخته می‌شود */
if (!function_exists('nx_shared_opts')) {
    function nx_shared_opts(string $bgDefault = 'none', bool $withClass = true): array
    {
        $opts = [
            [
                'title' => 'پس‌زمینهٔ بخش',
                'key' => 'bg_style',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'none', 'title' => 'بدون پس‌زمینه (رنگ صفحه)'],
                    ['value' => 'panel', 'title' => 'کارت پنلی (سطح روشن‌تر)'],
                    ['value' => 'pbox', 'title' => 'جعبهٔ برجستهٔ پنلی'],
                    ['value' => 'grad-volt', 'title' => 'گرادیان ولت (سبز نئونی)'],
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
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'عرض بخش',
                'key' => 'container',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'wrap', 'title' => 'عرض استاندارد (کانتینر)'],
                    ['value' => 'full', 'title' => 'تمام‌عرض (بدون حاشیه)'],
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
        ];
        if ($withClass) {
            $opts[] = [
                'title' => 'کلاس سفارشی CSS',
                'key' => 'custom_class',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-6 dir-ltr',
            ];
        }
        return $opts;
    }
}

/* بستهٔ سربرگ استاندارد سکشن‌ها (nx-sec-head قالب) */
if (!function_exists('nx_head_opts')) {
    function nx_head_opts(
        string $tag = '',
        string $title = '',
        string $subtitle = '',
        string $link = '',
        string $linkText = 'نمایش همه',
        bool $withGlitch = true,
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
                'default' => $withNav ? 'yes' : 'no',
            ];
        }
        return $opts;
    }
}

/* رنگ‌های تاکیدی قالب برای سلکت‌ها */
if (!function_exists('nx_accent_opts')) {
    function nx_accent_opts(string $default = 'volt'): array
    {
        return [
            'title' => 'رنگ تاکیدی',
            'key' => 'accent',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'options' => [
                ['value' => 'volt', 'title' => 'ولت (سبز نئونی)'],
                ['value' => 'magenta', 'title' => 'مجنتا'],
                ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                ['value' => 'amber', 'title' => 'کهربایی'],
                ['value' => 'red', 'title' => 'قرمز'],
                ['value' => 'green', 'title' => 'سبز'],
            ],
            'default' => $default,
        ];
    }
}

/* سلکت آیکون‌های اسپرایت قالب */
if (!function_exists('nx_icon_opts')) {
    function nx_icon_opts(string $key, string $title, string $default = 'star'): array
    {
        $icons = ['star', 'zap', 'rocket', 'truck', 'shield', 'refresh', 'headset', 'wallet', 'monitor', 'cpu', 'gamepad', 'headset', 'keyboard', 'mouse', 'drive', 'fan', 'gift', 'trophy', 'swords', 'wrench', 'play', 'sparkles', 'flame', 'bell', 'box', 'pc', 'gpu-sym', 'ram', 'percent', 'tag', 'cart', 'user', 'heart', 'chat', 'news', 'trend', 'twitch', 'instagram', 'youtube', 'globe', 'cam', 'mic' => 'chat', 'file', 'coupon', 'return', 'compare', 'basket', 'package', 'store', 'help', 'message', 'send'];
        $iconList = ['star', 'zap', 'rocket', 'truck', 'shield', 'refresh', 'headset', 'wallet', 'monitor', 'cpu', 'gamepad', 'keyboard', 'mouse', 'drive', 'fan', 'gift', 'trophy', 'swords', 'wrench', 'play', 'sparkles', 'flame', 'bell', 'box', 'pc', 'gpu-sym', 'ram', 'percent', 'tag', 'cart', 'user', 'heart', 'chat', 'news', 'trend', 'twitch', 'instagram', 'youtube', 'globe', 'cam', 'file', 'coupon', 'return', 'compare', 'basket', 'package', 'store', 'help', 'message', 'send'];
        $options = [];
        foreach ($iconList as $icon) {
            $options[] = ['value' => $icon, 'title' => $icon];
        }
        return [
            'title' => $title,
            'key' => $key,
            'input-type' => 'select',
            'class' => 'col-md-4 col-6 dir-ltr',
            'options' => $options,
            'default' => $default,
        ];
    }
}


/* فاز ۳ — انتخابگر گروه اسلایدر/بنر از تنظیمات خود تم (بدون اینکلود مجدد general.php) */
if (!function_exists('nx_media_group_options')) {
    function nx_media_group_options(string $sectionKey, string $emptyLabel): array
    {
        $out = [['value' => '', 'title' => $emptyLabel]];
        try {
            $src = (string) file_get_contents(__DIR__ . '/general.php');
            $start = strpos($src, "'" . $sectionKey . "'");
            if ($start !== false) {
                $endPos = strpos($src, "\n    '", $start + 10);
                $seg = substr($src, $start, (($endPos !== false ? $endPos : $start + 40000) - $start));
                preg_match_all("/'group'\s*=>\s*'([^']+)'(.{0,260}?)'name'\s*=>\s*'([^']+)'/s", $seg, $m, PREG_SET_ORDER);
                foreach ($m as $x) {
                    $out[] = ['value' => $x[1], 'title' => $x[3] . ' (' . $x[1] . ')'];
                }
            }
        } catch (\Throwable $e) {
        }
        return $out;
    }
}

if (!function_exists('nx_slider_group_options')) {
    function nx_slider_group_options(): array
    {
        return nx_media_group_options('sliderGroups', '— گروه اسلایدر —');
    }
}

if (!function_exists('nx_banner_group_options')) {
    function nx_banner_group_options(): array
    {
        return nx_media_group_options('bannerGroups', '— بدون بنر —');
    }
}

/* فاز ۳ — ورودی شناسهٔ کالا (انتخاب محصول واقعی برای ابزارک) */
if (!function_exists('nx_product_id_opts')) {
    function nx_product_id_opts(string $key, string $title, string $hint = ''): array
    {
        return [
            'title' => $hint !== '' ? $title . ' — ' . $hint : $title,
            'key' => $key,
            'input-type' => 'input',
            'type' => 'text',
            'default' => '',
            'class' => 'col-md-4 col-6 dir-ltr',
        ];
    }
}

/* فاز ۳ — سلکت منبع داده (دیتابیس فروشگاه ↔ محتوای دستی) */
if (!function_exists('nx_source_opts')) {
    function nx_source_opts(array $values, string $default): array
    {
        $map = [
            'db'       => 'واقعی — از دادهٔ فروشگاه',
            'manual'   => 'دستی — محتوای تنظیم‌شدهٔ زیر',
            'products' => 'کالاهای واقعی فروشگاه',
            'preorder' => 'پیش‌فروش‌های واقعی فروشگاه',
            'video'    => 'مقالات ویدیویی مجله',
            'posts'    => 'مقالات پربازدید مجله',
            'tags'     => 'تگ‌های واقعی مقالات',
        ];
        $options = [];
        foreach ($values as $v) {
            $options[] = ['value' => $v, 'title' => $map[$v] ?? $v];
        }
        return [
            'title' => 'منبع محتوا',
            'key' => 'source',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'options' => $options,
            'default' => $default,
        ];
    }
}

/* فاز ۳ — سلکت دستهٔ محصولات (multi-select) */
if (!function_exists('nx_prodcat_opts')) {
    function nx_prodcat_opts(string $key, string $title): array
    {
        return [
            'title' => $title,
            'key' => $key,
            'input-type' => 'product_categories',
            'class' => 'col-span-full',
        ];
    }
}

return [

    /* ═══════════ ۰۱ — اسلایدر هیرو (nx-hero) ═══════════ */

    'nx01-hero' => [
        'title' => 'اسلایدر هیرو — معرفی فروشگاه',
        'image' => 'widgets/nx01-hero.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نوار بالای عنوان (کیکر)',
                'key' => 'kicker',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سرویس آنلاین — ۲۴/۷ پشتیبانی فنی',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'عنوان — خط اول',
                'key' => 'title_1',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'قدرتِ',
                'class' => 'col-md-4 col-4',
            ],
            [
                'title' => 'عنوان — خط دوم (توخالی نمایش داده می‌شود)',
                'key' => 'title_2',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خام',
                'class' => 'col-md-4 col-4',
            ],
            [
                'title' => 'عنوان — خط سوم',
                'key' => 'title_3',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'را بساز.',
                'class' => 'col-md-4 col-4',
            ],
            [
                'title' => 'متن معرفی',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'نکسو فقط فروشگاه نیست؛ آزمایشگاه سخت‌افزار توست. سیستم آماده، قطعه‌ی پرچمدار یا ریگ سفارشی — با تست استرس واقعی، بنچمارک چاپ‌شده و مونتاژ متخصص.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'دکمهٔ اول — متن',
                'key' => 'btn1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ساخت ریگ تو',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ اول — لینک',
                'key' => 'btn1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/search',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            nx_icon_opts('btn1_icon', 'دکمهٔ اول — آیکون', 'rocket'),
            [
                'title' => 'دکمهٔ دوم — متن',
                'key' => 'btn2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تماشای شاهکارها',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ دوم — لینک',
                'key' => 'btn2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            nx_icon_opts('btn2_icon', 'دکمهٔ دوم — آیکون', 'play'),
            [
                'title' => 'آمار ۱ — عدد',
                'key' => 'stat1_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '18400',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۱ — عنوان',
                'key' => 'stat1_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سیستم مونتاژ شده',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'آمار ۲ — عدد',
                'key' => 'stat2_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '96',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۲ — عنوان',
                'key' => 'stat2_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'برند رسمی',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'آمار ۳ — عدد',
                'key' => 'stat3_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '24',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۳ — عنوان',
                'key' => 'stat3_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ساعت تست استرس',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'آمار ۴ — عدد',
                'key' => 'stat4_value',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '780',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'آمار ۴ — عنوان',
                'key' => 'stat4_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تخصص فنی ثبت‌شده',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'تصویر سمت مقابل',
                'key' => 'hero_image',
                'input-type' => 'input',
                'type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'کارت شناور ۱ — عنوان',
                'key' => 'float1_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پرفورمنس +۳۸٪',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۱ — توضیح',
                'key' => 'float1_sub',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'با اورکلاک امن',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۱ — آیکون',
                'key' => 'float1_icon',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6 dir-ltr',
                'options' => [
                    ['value' => 'monitor', 'title' => 'monitor'],
                    ['value' => 'fan', 'title' => 'fan'],
                    ['value' => 'shield', 'title' => 'shield'],
                    ['value' => 'zap', 'title' => 'zap'],
                    ['value' => 'cpu', 'title' => 'cpu'],
                    ['value' => 'gpu-sym', 'title' => 'gpu-sym'],
                    ['value' => 'trophy', 'title' => 'trophy'],
                ],
                'default' => 'monitor',
            ],
            [
                'title' => 'کارت شناور ۲ — عنوان',
                'key' => 'float2_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خنک‌کاری سایلنت',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۲ — توضیح',
                'key' => 'float2_sub',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'دبی ۲۸°C زیر لود',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۲ — آیکون',
                'key' => 'float2_icon',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6 dir-ltr',
                'options' => [
                    ['value' => 'fan', 'title' => 'fan'],
                    ['value' => 'monitor', 'title' => 'monitor'],
                    ['value' => 'shield', 'title' => 'shield'],
                    ['value' => 'zap', 'title' => 'zap'],
                    ['value' => 'cpu', 'title' => 'cpu'],
                    ['value' => 'gpu-sym', 'title' => 'gpu-sym'],
                    ['value' => 'trophy', 'title' => 'trophy'],
                ],
                'default' => 'fan',
            ],
            [
                'title' => 'کارت شناور ۳ — عنوان',
                'key' => 'float3_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'گارانتی طلایی',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۳ — توضیح',
                'key' => 'float3_sub',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۲۴ ماه تعویض قطعه',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت شناور ۳ — آیکون',
                'key' => 'float3_icon',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6 dir-ltr',
                'options' => [
                    ['value' => 'shield', 'title' => 'shield'],
                    ['value' => 'fan', 'title' => 'fan'],
                    ['value' => 'monitor', 'title' => 'monitor'],
                    ['value' => 'zap', 'title' => 'zap'],
                    ['value' => 'cpu', 'title' => 'cpu'],
                    ['value' => 'gpu-sym', 'title' => 'gpu-sym'],
                    ['value' => 'trophy', 'title' => 'trophy'],
                ],
                'default' => 'shield',
            ],
            [
                'title' => 'پس‌زمینهٔ شبکه‌ای (گرید)',
                'key' => 'show_grid',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'هاله‌های نئونی',
                'key' => 'show_glow',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'خطوط اسکن (Scanlines)',
                'key' => 'show_scanlines',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'نشان اسکرول پایین (SCROLL)',
                'key' => 'show_hint',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            nx_source_opts(['db','manual'], 'db'),
            [
                'title' => 'منبع محتوای هیرو',
                'key' => 'media_source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'slider', 'title' => 'اسلایدر فروشگاه — هر اسلاید یک هیروی کامل'],
                    ['value' => 'file', 'title' => 'محتوای دستی همین ابزارک (فایل و متن ثابت)'],
                ],
                'default' => 'slider',
            ],
            [
                'title' => 'گروه اسلایدر هیرو (اگر منبع، اسلایدر باشد)',
                'key' => 'hero_slider_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_slider_group_options(),
                'default' => 'hero_slider',
            ],
            /* فاز ۴ — هر اسلاید از «شخصی‌سازی گروه» در فرم اسلایدر پنل تغذیه می‌شود؛
               مقادیر خالی به همین تنظیمات دستی فالبک می‌کند */
            [
                'title' => 'فاصلهٔ زمانی چرخش اسلایدها (میلی‌ثانیه)',
                'key' => 'slider_interval',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '6500',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۰۲ — نوار اعتماد (مزایای خرید) ═══════════ */

    'nx02-trust-bar' => [
        'title' => 'نوار اعتماد — مزایای خرید',
        'image' => 'widgets/nx02-trust-bar.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'مورد ۱ — متن',
                'key' => 'item1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ارسال اکسپرس سراسری',
                'class' => 'col-md-4 col-6',
            ],
            nx_icon_opts('item1_icon', 'مورد ۱ — آیکون', 'truck'),
            [
                'title' => 'رنگ مورد ۱',
                'key' => 'item1_color',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                    ['value' => 'green', 'title' => 'سبز'],
                    ['value' => 'red', 'title' => 'قرمز'],
                ],
                'default' => 'volt',
            ],
            [
                'title' => 'مورد ۲ — متن',
                'key' => 'item2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ضمانت اصالت کالا',
                'class' => 'col-md-4 col-6',
            ],
            nx_icon_opts('item2_icon', 'مورد ۲ — آیکون', 'shield'),
            [
                'title' => 'رنگ مورد ۲',
                'key' => 'item2_color',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                    ['value' => 'green', 'title' => 'سبز'],
                    ['value' => 'red', 'title' => 'قرمز'],
                ],
                'default' => 'cyan',
            ],
            [
                'title' => 'مورد ۳ — متن',
                'key' => 'item3_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۷ روز مهلت بازگشت',
                'class' => 'col-md-4 col-6',
            ],
            nx_icon_opts('item3_icon', 'مورد ۳ — آیکون', 'return'),
            [
                'title' => 'رنگ مورد ۳',
                'key' => 'item3_color',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                    ['value' => 'green', 'title' => 'سبز'],
                    ['value' => 'red', 'title' => 'قرمز'],
                ],
                'default' => 'magenta',
            ],
            [
                'title' => 'مورد ۴ — متن',
                'key' => 'item4_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشاوره فنی رایگان',
                'class' => 'col-md-4 col-6',
            ],
            nx_icon_opts('item4_icon', 'مورد ۴ — آیکون', 'headset'),
            [
                'title' => 'رنگ مورد ۴',
                'key' => 'item4_color',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                    ['value' => 'green', 'title' => 'سبز'],
                    ['value' => 'red', 'title' => 'قرمز'],
                ],
                'default' => 'amber',
            ],
            [
                'title' => 'مورد ۵ — متن (فقط دسکتاپ)',
                'key' => 'item5_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پرداخت اقساطی',
                'class' => 'col-md-4 col-6',
            ],
            nx_icon_opts('item5_icon', 'مورد ۵ — آیکون', 'wallet'),
            [
                'title' => 'رنگ مورد ۵',
                'key' => 'item5_color',
                'input-type' => 'select',
                'class' => 'col-md-2 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                    ['value' => 'green', 'title' => 'سبز'],
                    ['value' => 'red', 'title' => 'قرمز'],
                ],
                'default' => 'volt',
            ],
            [
                'title' => 'مورد ۵ — لینک (اختیاری)',
                'key' => 'item5_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            nx_source_opts(['db','manual'], 'db'),
        ]),
    ],

    /* ═══════════ ۰۳ — مارکی برندها ═══════════ */

    'nx03-brands-ticker' => [
        'title' => 'نوار متحرک برندها',
        'image' => 'widgets/nx03-brands-ticker.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'منبع برندها',
                'key' => 'source',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'db', 'title' => 'برندهای فروشگاه (مدیریت برندها)'],
                    ['value' => 'manual', 'title' => 'فهرست دستی'],
                ],
                'default' => 'db',
            ],
            [
                'title' => 'تعداد برند (حالت فروشگاه)',
                'key' => 'brand_count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '10',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'فهرست دستی (هر خط یک نام)',
                'key' => 'brands_text',
                'input-type' => 'textarea',
                'default' => "ASUS ROG\nNVIDIA RTX\nAMD RYZEN\nMSI\nRAZER\nCORSAIR\nLOGITECH G\nHYPERX\nNZXT\nGIGABYTE AORUS",
                'class' => 'col-span-full dir-ltr',
            ],
            [
                'title' => 'مدت هر دور انیمیشن (ثانیه)',
                'key' => 'speed',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '30',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'اندازهٔ فونت (px)',
                'key' => 'font_size',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '22',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'پس‌زمینهٔ نوار',
                'key' => 'show_bg',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله (سطح روشن‌تر + خط بالا و پایین)'],
                    ['value' => 'no', 'title' => 'خیر (شفاف)'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'نمایش لوگوی برندها (از پنل برندها)',
                'key' => 'show_logos',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [['value' => 'yes', 'title' => 'بله — لوگو یا نام'],['value' => 'no', 'title' => 'خیر — فقط نام متنی'],],
                'default' => 'yes',
            ],
        ]),
    ],

    /* ═══════════ ۰۴ — نقشهٔ دسته‌بندی‌ها (صورت فلکی) ═══════════ */

    'nx04-constellation' => [
        'title' => 'نقشهٔ دسته‌بندی‌ها (صورت فلکی)',
        'image' => 'widgets/nx04-constellation.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('GAME MAP', 'نقشه‌ی دنیای گیمینگ', 'از اینجا هر مسیر به سمت تجهیزات موردنیازت باز می‌شود', '/products', 'همه دسته‌ها'),
            [
                [
                    'title' => 'منبع دسته‌ها',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'دسته‌های فروشگاه'],
                        ['value' => 'manual', 'title' => 'فهرست دستی'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد دسته',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '8',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: عنوان|شمارش|آیکون)',
                    'key' => 'cats_text',
                    'input-type' => 'textarea',
                    'default' => "سیستم آماده|۱۲۸ محصول|pc\nکارت گرافیک|۹۴ محصول|monitor\nپردازنده|۶۲ محصول|cpu\nکنترلر|۴۵ محصول|gamepad\nهدست|۷۱ محصول|headset\nکیبورد|۸۳ محصول|keyboard\nماوس|۹۶ محصول|mouse\nحافظه SSD|۵۸ محصول|drive",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'انتخاب دسته‌ها از فروشگاه',
                    'key' => 'product_categories',
                    'input-type' => 'product_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'چیپ‌های پایین (هر خط یک مورد)',
                    'key' => 'chips_text',
                    'input-type' => 'textarea',
                    'default' => "همه\nزیر ۲۰ میلیون\nپرچمداران\nاستریم\nسبک و جمع‌وجور\nلیگ حرفه‌ای\nRGB کامل\nسایلنت",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش چیپ‌های پایین',
                    'key' => 'show_chips',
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

    /* ═══════════ ۰۵ — فلش‌سیل: بنر + ریل تخفیف‌ها ═══════════ */

    'nx05-flash-deals' => [
        'title' => 'پیشنهاد شگفت‌انگیز (فلش‌سیل)',
        'image' => 'widgets/nx05-flash-deals.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            [
                [
                    'title' => 'نشان بنر',
                    'key' => 'badge_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'FLASH SALE',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'عنوان بنر — خط اول',
                    'key' => 'banner_title_1',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'قطعات پرچمدار،',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'عنوان بنر — خط دوم (گرادیان آتشین)',
                    'key' => 'banner_title_2',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'چند ساعت آتشین',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'پایان شمارش معکوس (yyyy-mm-ddTHH:mm)',
                    'key' => 'countdown_target',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '',
                    'class' => 'col-md-4 col-6 dir-ltr',
                    'help' => 'خالی = ۲۶ ساعت بعد از همین لحظه',
                ],
                [
                    'title' => 'تصویر بنر',
                    'key' => 'banner_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'متن دکمهٔ بنر',
                    'key' => 'cta_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مشاهده همه پیشنهادها',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'لینک دکمهٔ بنر',
                    'key' => 'cta_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '/product/specials',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'عنوان سربرگ ریل',
                    'key' => 'title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'سوخت‌رسان تخفیف‌ها',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'نشان سربرگ ریل',
                    'key' => 'head_tag',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'DEALS FEED',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تعداد محصولات',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '8',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌ها',
                    'key' => 'product_categories',
                    'input-type' => 'product_categories',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نوار موجودی روی کارت‌ها',
                    'key' => 'show_stock',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'افکت تیلت سه‌بعدی کارت‌ها',
                    'key' => 'show_tilt',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
            [
                'title' => 'رسانهٔ بنر شگفت‌انگیز — گروه بنرها (خالی = فایل زیر)',
                'key' => 'banner_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_banner_group_options(),
                'default' => '',
            ],
            ]
        ),
    ],

    /* ═══════════ ۰۶ — ریگ هفته (هات‌اسپات) ═══════════ */

    'nx06-rig-week' => [
        'title' => 'ریگ هفته (تصویر با نقاط داغ)',
        'image' => 'widgets/nx06-rig-week.jpg',
        'options' => array_merge(nx_shared_opts('panel'), [
            [
                'title' => 'تصویر اصلی',
                'key' => 'main_image',
                'input-type' => 'input',
                'type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'موقعیت تصویر',
                'key' => 'image_side',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'start', 'title' => 'سمت راست (شروع)'],
                    ['value' => 'end', 'title' => 'سمت چپ (پایان)'],
                ],
                'default' => 'start',
            ],
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'RIG OF THE WEEK',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ریگ هفته: NEXSU Titan 5080',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'واژهٔ تاکیدی داخل عنوان (رنگ ولت)',
                'key' => 'title_accent',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'NEXSU Titan',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'متن معرفی',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'ساخته‌شده برای فریم‌های بی‌رحم؛ ۲۴ ساعت تست استرس، کابل‌منیجمنت سفارشی، ویندوز اکتیو + درایورهای بهینه‌شده. نتیجه‌ی بنچمارک چاپ‌شده داخل جعبه.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'چیپ‌های مشخصات (هر خط یک مورد)',
                'key' => 'specs_text',
                'input-type' => 'textarea',
                'default' => "Ryzen 9 9950X3D\nRTX 5080 16GB\n64GB DDR5 6400\n2TB NVMe Gen5\nAIO 360",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'قیمت قبلی (اختیاری)',
                'key' => 'old_price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۲۱۴,۰۰۰,۰۰۰',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'قیمت فعلی',
                'key' => 'price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۱۹۷,۵۰۰,۰۰۰ تومان',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'نشان کنار قیمت',
                'key' => 'badge_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'آماده ارسال',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'دکمهٔ اول — متن',
                'key' => 'btn1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سفارش ریگ',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ اول — لینک',
                'key' => 'btn1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/products',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'دکمهٔ دوم — متن',
                'key' => 'btn2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تور سه‌بعدی',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ دوم — لینک',
                'key' => 'btn2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۱ — موقعیت عمودی ٪',
                'key' => 'spot1_top',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '26',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۱ — موقعیت افقی ٪',
                'key' => 'spot1_start',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '30',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۱ — عنوان',
                'key' => 'spot1_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'کارت گرافیک',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'نقطهٔ داغ ۱ — توضیح',
                'key' => 'spot1_desc',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'Phantom RTX 5080 OC با خنک‌کار سه‌فن Vapor-X',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'نقطهٔ داغ ۲ — موقعیت عمودی ٪',
                'key' => 'spot2_top',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '56',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۲ — موقعیت افقی ٪',
                'key' => 'spot2_start',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '58',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۲ — عنوان',
                'key' => 'spot2_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'خنک‌کننده آب',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'نقطهٔ داغ ۲ — توضیح',
                'key' => 'spot2_desc',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'AIO 360 میلی‌متری با پمپ بی‌صدا زیر ۲۲ دسی‌بل',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'نقطهٔ داغ ۳ — موقعیت عمودی ٪',
                'key' => 'spot3_top',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '78',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۳ — موقعیت افقی ٪',
                'key' => 'spot3_start',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '22',
                'class' => 'col-md-2 col-4 dir-ltr',
            ],
            [
                'title' => 'نقطهٔ داغ ۳ — عنوان',
                'key' => 'spot3_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'منبع تغذیه',
                'class' => 'col-md-4 col-8',
            ],
            [
                'title' => 'نقطهٔ داغ ۳ — توضیح',
                'key' => 'spot3_desc',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '850 وات طلایی ماژولار با کابل‌های تاشو',
                'class' => 'col-span-full',
            ],
            nx_source_opts(['product','manual'], 'product'),
            [
                'title' => 'شناسهٔ کالای «ریگ هفته» — خالی = خودکار از دسته',
                'key' => 'product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'دستهٔ منبع کالای ریگ هفته',
                'key' => 'product_categories',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
        ]),
    ],

    /* ═══════════ ۰۷ — سیستم‌های آماده (تب‌ها + ریل محصول) ═══════════ */

    'nx07-prebuilt' => [
        'title' => 'سیستم‌های آماده (ریل محصول با تب)',
        'image' => 'widgets/nx07-prebuilt.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('PREBUILT ARSENAL', 'سیستم‌های آماده', 'تست‌شده، مونتاژشده، آماده‌ی جنگ', '', '', true, true),
            [
                [
                    'title' => 'نمایش تب‌ها',
                    'key' => 'show_tabs',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'برچسب تب‌ها (هر خط یک تب)',
                    'key' => 'tabs_text',
                    'input-type' => 'textarea',
                    'default' => "همه\nپرفروش\nگیمینگ\nاقتصادی\nاستریم\nورک‌استیشن",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'تعداد محصولات',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '8',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'انتخاب دسته‌ها',
                    'key' => 'product_categories',
                    'input-type' => 'product_categories',
                    'class' => 'col-span-full',
                ],
            ]
        ),
    ],

    /* ═══════════ ۰۸ — اسپات‌لایت پرچمداران (دو کارت) ═══════════ */

    'nx08-spotlight' => [
        'title' => 'اسپات‌لایت پرچمداران (دو کارت ویژه)',
        'image' => 'widgets/nx08-spotlight.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'کارت ۱ — رنگ نشان',
                'key' => 'card1_color',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                ],
                'default' => 'volt',
            ],
            [
                'title' => 'کارت ۱ — متن نشان',
                'key' => 'card1_badge',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'GPU SPOTLIGHT',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — متن فنی گوشه',
                'key' => 'card1_meta',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'AD103 · TSMC 4N',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — تصویر',
                'key' => 'card1_image',
                'input-type' => 'input',
                'type' => 'file',
                'default' => '',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۱ — عنوان',
                'key' => 'card1_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'Phantom RTX 5090 Fusion',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'کارت ۱ — توضیح',
                'key' => 'card1_desc',
                'input-type' => 'textarea',
                'default' => '۳۲ گیگ GDDR7، DLSS 4.5 چندفریم‌سازی، و خنک‌کاری بخارگرم. برای 8K 240Hz ساخته شده.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'کارت ۱ — قیمت',
                'key' => 'card1_price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۲۸۹,۰۰۰,۰۰۰ تومان',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۱ — متن دکمه',
                'key' => 'card1_btn',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشخصات کامل',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۱ — لینک دکمه',
                'key' => 'card1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/products',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — رنگ نشان',
                'key' => 'card2_color',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'volt', 'title' => 'ولت'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                ],
                'default' => 'cyan',
            ],
            [
                'title' => 'کارت ۲ — متن نشان',
                'key' => 'card2_badge',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'CPU SPOTLIGHT',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — متن فنی گوشه',
                'key' => 'card2_meta',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ZEN 5 · 4nm',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — تصویر',
                'key' => 'card2_image',
                'input-type' => 'input',
                'type' => 'file',
                'default' => '',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۲ — عنوان',
                'key' => 'card2_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'Ryzen 9 9950X3D V-Cache',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'کارت ۲ — توضیح',
                'key' => 'card2_desc',
                'input-type' => 'textarea',
                'default' => '۱۶ هسته تا 5.7GHz، کش 144MB سه‌بعدی. پادشاه مطلق فریم در بازی‌های رقابتی.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'کارت ۲ — قیمت',
                'key' => 'card2_price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۵۶,۵۰۰,۰۰۰ تومان',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۲ — متن دکمه',
                'key' => 'card2_btn',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشخصات کامل',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'کارت ۲ — لینک دکمه',
                'key' => 'card2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/products',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — شناسهٔ کالا — خالی = تصویر و متن دستی',
                'key' => 'card1_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — شناسهٔ کالا — خالی = تصویر و متن دستی',
                'key' => 'card2_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۰۹ — مقایسهٔ رهگیری پرتو (RT ON/OFF) ═══════════ */

    'nx09-rt-compare' => [
        'title' => 'مقایسهٔ کشیدنی (قبل/بعد)',
        'image' => 'widgets/nx09-rt-compare.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('RT ON / OFF', 'دنیا را با و بدون رهگیری پرتو ببین', 'دستگیره را بکش و تفاوت واقعی را حس کن', '', '', false),
            [
                [
                    'title' => 'تصویر سمت شروع (قبل)',
                    'key' => 'image_a',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'تصویر سمت پایان (بعد)',
                    'key' => 'image_b',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'برچسب تصویر «قبل»',
                    'key' => 'label_a',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'RT OFF',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'برچسب تصویر «بعد»',
                    'key' => 'label_b',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'RT ON',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'ارتفاع صحنه (px)',
                    'key' => 'height',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '430',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
            [
                'title' => 'تصویر «قبل» — شناسهٔ کالا — خالی = فایل زیر',
                'key' => 'product_a_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'تصویر «بعد» — شناسهٔ کالا — خالی = فایل زیر',
                'key' => 'product_b_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            ]
        ),
    ],

    /* ═══════════ ۱۰ — آزمایشگاه FPS ═══════════ */

    'nx10-fps-lab' => [
        'title' => 'آزمایشگاه فریم (FPS Lab)',
        'image' => 'widgets/nx10-fps-lab.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('FPS LAB', 'آزمایشگاه فریم — کشو را بکش', '', '', '', false),
            [
                [
                    'title' => 'کارت ۱ — نام',
                    'key' => 'gpu1_name',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'RTX 5060',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'کارت ۱ — فریم پایه (1080p high, Ultra, Mid, Low, Min) با کاما',
                    'key' => 'gpu1_data',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '240,165,144,112,86',
                    'class' => 'col-md-8 col-12 dir-ltr',
                ],
                [
                    'title' => 'کارت ۲ — نام',
                    'key' => 'gpu2_name',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'RTX 5070 Ti',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'کارت ۲ — فریم پایه با کاما',
                    'key' => 'gpu2_data',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '300,210,178,140,108',
                    'class' => 'col-md-8 col-12 dir-ltr',
                ],
                [
                    'title' => 'کارت ۳ — نام',
                    'key' => 'gpu3_name',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'RTX 5090',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'کارت ۳ — فریم پایه با کاما',
                    'key' => 'gpu3_data',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '380,290,240,190,150',
                    'class' => 'col-md-8 col-12 dir-ltr',
                ],
                [
                    'title' => 'کارت پیش‌فرض',
                    'key' => 'default_gpu',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => '1', 'title' => 'کارت ۱'],
                        ['value' => '2', 'title' => 'کارت ۲'],
                        ['value' => '3', 'title' => 'کارت ۳'],
                    ],
                    'default' => '2',
                ],
                [
                    'title' => 'نام بازی‌ها (هر خط یک بازی)',
                    'key' => 'games_text',
                    'input-type' => 'textarea',
                    'default' => "Cyberpunk 2077\nCall of Duty\nCS 2\nStarfield\nWarzone\nForza Horizon",
                    'class' => 'col-span-full dir-ltr',
                ],
                [
                    'title' => 'ضریب بازی‌ها (به ترتیب، با کاما)',
                    'key' => 'game_factors',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '1,.92,1.25,.68,1.1,.82',
                    'class' => 'col-span-full dir-ltr',
                ],
            [
                'title' => 'GPU ۱ — شناسهٔ کالا — نام از کالا',
                'key' => 'gpu1_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'GPU ۲ — شناسهٔ کالا — نام از کالا',
                'key' => 'gpu2_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'GPU ۳ — شناسهٔ کالا — نام از کالا',
                'key' => 'gpu3_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            ]
        ),
    ],

    /* ═══════════ ۱۱ — سازندهٔ سیستم (مینی‌بیلدر) ═══════════ */

    'nx11-builder' => [
        'title' => 'سازندهٔ سیستم (مینی‌بیلدر تعاملی)',
        'image' => 'widgets/nx11-builder.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('RIG FORGE', 'سیستم تو را خودت بساز', 'سه قدم تا ریگ رؤیایی؛ بقیه‌اش با مونتاژ تخصصی ما', '/products', 'قطعات بیشتر'),
            [
                [
                    'title' => 'گروه ۱ — عنوان (مثلاً پردازنده)',
                    'key' => 'group1_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۱. پردازنده را انتخاب کن',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'گروه ۱ — گزینه‌ها (هر خط: نام|توضیح|قیمت)',
                    'key' => 'group1_items',
                    'input-type' => 'textarea',
                    'default' => "Ryzen 7 9800X3D|۸ هسته · پادشاه گیمینگ|31500000\nRyzen 9 9950X3D|۱۶ هسته · کش 144MB|56500000\nCore i7-14700K|۲۰ رشته · اقتصادی|24500000",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'گروه ۲ — عنوان',
                    'key' => 'group2_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۲. کارت گرافیک',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'گروه ۲ — گزینه‌ها (هر خط: نام|توضیح|قیمت)',
                    'key' => 'group2_items',
                    'input-type' => 'textarea',
                    'default' => "Phantom RTX 5070 Ti|16GB GDDR7 · 2K Ultra|62000000\nPhantom RTX 5080 OC|16GB · 4K High|74300000",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'گروه ۳ — عنوان',
                    'key' => 'group3_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۳. رم',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'گروه ۳ — گزینه‌ها (هر خط: نام|توضیح|قیمت)',
                    'key' => 'group3_items',
                    'input-type' => 'textarea',
                    'default' => "32GB DDR5 6000 CL30|دو کانال · RGB|9800000\n64GB DDR5 6400 CL32|دو کانال · استریم|18500000",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نشان بالای بیلدر',
                    'key' => 'badge_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مونتاژ رایگان',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'عنوان جمع‌بندی',
                    'key' => 'summary_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'خلاصه ریگ',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'ردیف ثابت ۱ — عنوان',
                    'key' => 'fixed1_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مونتاژ + تست ۲۴س',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'ردیف ثابت ۱ — مقدار',
                    'key' => 'fixed1_value',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'رایگان',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'ردیف ثابت ۲ — عنوان',
                    'key' => 'fixed2_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'گارانتی طلایی',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'ردیف ثابت ۲ — مقدار',
                    'key' => 'fixed2_value',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۲۴ ماه',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'متن دکمهٔ ثبت',
                    'key' => 'cta_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ثبت و مونتاژ',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'پیام موفقیت ثبت',
                    'key' => 'cta_toast',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ریگ سفارشی شما ثبت شد',
                    'class' => 'col-md-8 col-12',
                ],
                [
                    'title' => 'یادداشت پایین بیلدر',
                    'key' => 'note',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'این ابزارک دمو است؛ در نسخهٔ نهایی به سیستم سازگاری قطعات متصل می‌شود.',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'کارت مقایسه — عنوان',
                    'key' => 'cmp_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ساخت یا آماده؟',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'کارت مقایسه — توضیح',
                    'key' => 'cmp_desc',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مقایسه‌ی هوشمند هزینه و زمان دو مسیر',
                    'class' => 'col-md-8 col-12',
                ],
                [
                    'title' => 'کارت مقایسه — چیپ ۱',
                    'key' => 'cmp_chip1',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ساخت شخصی',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'کارت مقایسه — چیپ ۲',
                    'key' => 'cmp_chip2',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'سیستم آماده',
                    'class' => 'col-md-3 col-6',
                ],
            [
                'title' => 'دستهٔ کالاهای گروه ۱ (بیلدر واقعی)',
                'key' => 'group1_cats',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'دستهٔ کالاهای گروه ۲',
                'key' => 'group2_cats',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'دستهٔ کالاهای گروه ۳',
                'key' => 'group3_cats',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            ]
        ),
    ],

    /* ═══════════ ۱۲ — گنجینهٔ قطعات (کارت‌های لینک‌دار) ═══════════ */

    'nx12-vault' => [
        'title' => 'گنجینهٔ دسته‌ها (کارت‌های لینک‌دار)',
        'image' => 'widgets/nx12-vault.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('HARDWARE VAULT', 'گنجینه‌ی قطعات', '', '/products', 'مشاهده همه'),
            [
                [
                    'title' => 'منبع کارت‌ها',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'دسته‌های فروشگاه (با شمارش واقعی)'],
                        ['value' => 'manual', 'title' => 'فهرست دستی'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد کارت',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '4',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: عنوان|شمارش|آیکون|لینک)',
                    'key' => 'items_text',
                    'input-type' => 'textarea',
                    'default' => "مادربرد|۱۴۶ مدل|cpu|/products\nSSD و حافظه|۹۸ مدل|drive|/products\nخنک‌کننده|۶۴ مدل|fan|/products\nمنبع تغذیه|۵۲ مدل|zap|/products",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'انتخاب دسته‌ها',
                    'key' => 'product_categories',
                    'input-type' => 'product_categories',
                    'class' => 'col-span-full',
                ],
            ]
        ),
    ],

    /* ═══════════ ۱۳ — میدان نکسو (ای‌اسپورت) ═══════════ */

    'nx13-arena' => [
        'title' => 'میدان نکسو (ای‌اسپورت)',
        'image' => 'widgets/nx13-arena.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('NEXSU ARENA', 'میدان جنگ نکسو', 'حامی تیم‌های ایرانی در صحنه‌ی جهانی', '/blog', 'آرشیو مسابقات'),
            [
                [
                    'title' => 'تصویر خبر اصلی',
                    'key' => 'hero_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'نشان خبر اصلی',
                    'key' => 'hero_badge',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'جام تابستانی — فینال',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'عنوان خبر اصلی',
                    'key' => 'hero_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'بزرگ‌ترین تورنمنت CS2 ایران؛ جایزه ۱۰۰ میلیون تومان',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'توضیح خبر اصلی',
                    'key' => 'hero_desc',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۱۶ تیم · دو هفته جنگ · پخش زنده',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'لینک خبر اصلی',
                    'key' => 'hero_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '/blog',
                    'class' => 'col-md-6 col-12 dir-ltr',
                ],
                [
                    'title' => 'تیم ۱ — لوگو',
                    'key' => 'team1_logo',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'تیم ۱ — نام',
                    'key' => 'team1_name',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Nexsu Wolves',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تیم ۱ — بخش',
                    'key' => 'team1_div',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'CS2 DIVISION',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تیم ۱ — برد٪ / نقشه',
                    'key' => 'team1_stats',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۸۴٪|۱۲۰',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'تیم ۲ — لوگو',
                    'key' => 'team2_logo',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'تیم ۲ — نام',
                    'key' => 'team2_name',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Nexsu Falcons',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تیم ۲ — بخش',
                    'key' => 'team2_div',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'VALORANT',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'تیم ۲ — برد٪ / نقشه',
                    'key' => 'team2_stats',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۷۹٪|۹۸',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'دراکت — راند ۱ بازی ۱ (تیم‌الف|امتیاز|تیم‌ب)',
                    'key' => 'match1',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Wolves|13–9|Falcons',
                    'class' => 'col-md-6 col-12 dir-ltr',
                ],
                [
                    'title' => 'دراکت — راند ۱ بازی ۲',
                    'key' => 'match2',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Iron Claw|13–11|Pixel Gang',
                    'class' => 'col-md-6 col-12 dir-ltr',
                ],
                [
                    'title' => 'دراکت — فینال',
                    'key' => 'match3',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Wolves|16–12|Iron Claw',
                    'class' => 'col-md-6 col-12 dir-ltr',
                ],
                [
                    'title' => 'دراکت — قهرمان',
                    'key' => 'champion',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Wolves',
                    'class' => 'col-md-6 col-12 dir-ltr',
                ],
            [
                'title' => 'تصویر میدان — گروه بنرها (خالی = فایل زیر)',
                'key' => 'banner_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_banner_group_options(),
                'default' => '',
            ],
            ]
        ),
    ],

    /* ═══════════ ۱۴ — مجلهٔ سخت‌افزار (ریل مقاله + تیکر اصطلاحات) ═══════════ */

    'nx14-magazine' => [
        'title' => 'مجلهٔ فروشگاه (ریل مقاله + تیکر)',
        'image' => 'widgets/nx14-magazine.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('NEXSU MAG', 'مجله‌ی سخت‌افزار', 'راهنمای خرید، بنچمارک واقعی و ترفندهای اورکلاک', '/blog', 'همه مقالات'),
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
                    'title' => 'نمایش تیکر اصطلاحات پایین',
                    'key' => 'show_ticker',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'اصطلاحات تیکر (هر خط: کلمه‌ی لاتین|معنی فارسی)',
                    'key' => 'ticker_terms',
                    'input-type' => 'textarea',
                    'default' => "FPS|فریم بر ثانیه\nVRAM|حافظه گرافیکی\nRay Tracing|رهگیری پرتو\nOverclock|اورکلاک\nLatency|تأخیر ورودی\nUndervolt|کاهش ولتاژ\nFreeSync|همگام‌سازی نرخ",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'مدت هر دور تیکر (ثانیه)',
                    'key' => 'ticker_speed',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '36',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
            nx_source_opts(['tags','manual'], 'tags'),
            ]
        ),
    ],

    /* ═══════════ ۱۵ — خدمات پس از احتراق ═══════════ */

    'nx15-services' => [
        'title' => 'خدمات ویژه (کارت‌های خدمات)',
        'image' => 'widgets/nx15-services.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('NEXSU CARE', 'خدمات پس از احتراق', '', '', '', false),
            [
                [
                    'title' => 'خدمت ۱ — عنوان',
                    'key' => 'slot1_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مونتاژ تخصصی',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'خدمت ۱ — توضیح',
                    'key' => 'slot1_desc',
                    'input-type' => 'textarea',
                    'default' => 'قطعات را بخر؛ ما با ترموزیر و کابل‌منیجمنت حرفه‌ای می‌سازیم و ۲۴ ساعت تست استرس می‌کنیم.',
                    'class' => 'col-span-full',
                ],
                nx_icon_opts('slot1_icon', 'خدمت ۱ — آیکون', 'wrench'),
                [
                    'title' => 'خدمت ۲ — عنوان',
                    'key' => 'slot2_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'خنک‌کاری سفارشی',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'خدمت ۲ — توضیح',
                    'key' => 'slot2_desc',
                    'input-type' => 'textarea',
                    'default' => 'سفارشی‌سازی کامل مدار آب، رنگ خنک‌کننده و تنظیم منحنی فن‌ها زیر ۲۴ دسی‌بل.',
                    'class' => 'col-span-full',
                ],
                nx_icon_opts('slot2_icon', 'خدمت ۲ — آیکون', 'fan'),
                [
                    'title' => 'خدمت ۳ — عنوان',
                    'key' => 'slot3_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ارتقا درجا',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'خدمت ۳ — توضیح',
                    'key' => 'slot3_desc',
                    'input-type' => 'textarea',
                    'default' => 'سیستم فعلی را بیار؛ ما با مانیتورینگ سخت‌افزاری گلوگاه را پیدا و ارتقای بهینه پیشنهاد می‌دهیم.',
                    'class' => 'col-span-full',
                ],
                nx_icon_opts('slot3_icon', 'خدمت ۳ — آیکون', 'refresh'),
                [
                    'title' => 'خدمت ۴ — عنوان',
                    'key' => 'slot4_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'استوک‌گیری',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'خدمت ۴ — توضیح',
                    'key' => 'slot4_desc',
                    'input-type' => 'textarea',
                    'default' => 'قطعات قدیمی را قیمت‌گذاری آنی می‌کنیم و مبلغ را مستقیم در کیف پول شارژ می‌کنیم.',
                    'class' => 'col-span-full',
                ],
                nx_icon_opts('slot4_icon', 'خدمت ۴ — آیکون', 'wallet'),
            [
                'title' => 'نوار بنر زیر خدمات — گروه بنرها (خالی = بدون بنر)',
                'key' => 'banner_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_banner_group_options(),
                'default' => '',
            ],
            ]
        ),
    ],

    /* ═══════════ ۱۶ — صدای گیمرها (نظرات + آمار) ═══════════ */

    'nx16-reviews' => [
        'title' => 'نظرات مشتریان + نوار آمار',
        'image' => 'widgets/nx16-reviews.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('COMMUNITY SIGNAL', 'صدای مشتری‌ها', '', '', '', false),
            [
                [
                    'title' => 'منبع نظرات',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'نقدهای تأییدشدهٔ فروشگاه'],
                        ['value' => 'manual', 'title' => 'فهرست دستی'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد نظرات',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '3',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'حداقل امتیاز (حالت فروشگاه)',
                    'key' => 'min_rating',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '4',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: نام|عنوان خرید|امتیاز|متن نظر)',
                    'key' => 'reviews_text',
                    'input-type' => 'textarea',
                    'default' => "آرش رستمی|خریدار سیستم Titan|۵|بسته‌بندی فوق‌العاده و بنچمارک چاپ‌شده دقیقاً هم‌سان با سیستم خودم؛ کابل‌منیجمنت پشت کیس حرف ندارد.\nسارا محمدی|خریدار لپ‌تاپ Phantom|۴٫۸|صفحهٔ معرفی سه‌بعدی واقعاً حشمت را درمی‌آورد؛ کیفیت ساخت هم بی‌نظیر است.\nامیر کاظمی|خریدار کارت گرافیک|۴٫۹|آزمایشگاه FPS سایت را قبل از خرید چک کردم؛ دقیقاً همان فریم‌ها را می‌گیرم. شفاف‌فروشی واقعی.",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش نوار آمار پایین',
                    'key' => 'show_stats',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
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
                    'default' => '18400',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۱ — پسوند',
                    'key' => 'stat1_suffix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '+',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۱ — عنوان',
                    'key' => 'stat1_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'سفارش تحویل‌شده',
                    'class' => 'col-md-8 col-4',
                ],
                [
                    'title' => 'آمار ۲ — عدد',
                    'key' => 'stat2_value',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '98',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۲ — پسوند',
                    'key' => 'stat2_suffix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '٪',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۲ — عنوان',
                    'key' => 'stat2_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'رضایت پس از خرید',
                    'class' => 'col-md-8 col-4',
                ],
                [
                    'title' => 'آمار ۳ — عدد',
                    'key' => 'stat3_value',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '460',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۳ — پسوند',
                    'key' => 'stat3_suffix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '+',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۳ — عنوان',
                    'key' => 'stat3_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'رویداد برگزارشده',
                    'class' => 'col-md-8 col-4',
                ],
                [
                    'title' => 'آمار ۴ — عدد',
                    'key' => 'stat4_value',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '31',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۴ — پسوند',
                    'key' => 'stat4_suffix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => ' دقیقه',
                    'class' => 'col-md-2 col-4 dir-ltr',
                ],
                [
                    'title' => 'آمار ۴ — عنوان',
                    'key' => 'stat4_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'میانگین پاسخ پشتیبانی',
                    'class' => 'col-md-8 col-4',
                ],
            ]
        ),
    ],

    /* ═══════════ ۱۷ — وضعیت سیستم (ترمینال + رادار) ═══════════ */

    'nx17-status' => [
        'title' => 'وضعیت سیستم (ترمینال + رادار پوشش)',
        'image' => 'widgets/nx17-status.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نمایش ترمینال',
                'key' => 'show_terminal',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'عنوان ترمینال',
                'key' => 'terminal_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'shop@status',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'خطوط ترمینال (هر خط: OK|متن یا VOLT|متن یا CMD|متن)',
                'key' => 'terminal_lines',
                'input-type' => 'textarea',
                'default' => "CMD|shop --status\nOK|سرور فروش: آنلاین — پاسخ ۳۸ms\nOK|انبار: ۲٫۴۱۸ کالای موجود\nVOLT|صف ارسال امروز: ۱۴ سفارش\nVOLT|ارسال اکسپرس فعال در ۲۸ شهر",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'نمایش کارت پوشش (رادار)',
                'key' => 'show_radar',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no', 'title' => 'خیر'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'نشان کارت پوشش',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'COVERAGE',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان کارت پوشش',
                'key' => 'coverage_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ارسال اکسپرس در ۲۸ شهر',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'متن کارت پوشش',
                'key' => 'coverage_text',
                'input-type' => 'textarea',
                'default' => 'سفارش امروز را بزن؛ فردا روی میز توست. تهران در ۶ ساعت.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'دکمهٔ کارت پوشش — متن',
                'key' => 'coverage_btn',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'بررسی شهر تو',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'دکمهٔ کارت پوشش — لینک',
                'key' => 'coverage_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/contact-us',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'نقاط رادار (هر خط: شهر|عمودی٪|افقی٪)',
                'key' => 'radar_dots',
                'input-type' => 'textarea',
                'default' => "تهران|30|40\nشیراز|58|62\nمشهد|42|70\nاهواز|70|34",
                'class' => 'col-span-full',
            ],
            nx_source_opts(['db','manual'], 'db'),
        ]),
    ],

    /* ═══════════ ۱۸ — کوییز گیمر ═══════════ */

    'nx18-quiz' => [
        'title' => 'کوییز تعاملی (تو چه نوعی هستی؟)',
        'image' => 'widgets/nx18-quiz.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'WHICH GAMER ARE YOU?',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تو چه نوع مشتری هستی؟',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح',
                'key' => 'subtitle',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'یک انتخاب؛ پیشنهاد تجهیزات شخصی‌سازی‌شده بگیر',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'گزینهٔ ۱ — متن',
                'key' => 'opt1',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'رقابتی و سریع',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'گزینهٔ ۱ — نتیجه',
                'key' => 'res1',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'کینه‌ی میدان! پیشنهاد ما: هدست حرفه‌ای + ماوس سبک — مجموعه‌ی Competitive را ببین',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'گزینهٔ ۲ — متن',
                'key' => 'opt2',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سازنده و خلق دنیا',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'گزینهٔ ۲ — نتیجه',
                'key' => 'res2',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'معمار دنیاها! پیشنهاد ما: گرافیک پرچمدار + مانیتور اولترا واید — مجموعه‌ی Creator را ببین',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'گزینهٔ ۳ — متن',
                'key' => 'opt3',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ماراتن‌رو (داستانی/MMO)',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'گزینهٔ ۳ — نتیجه',
                'key' => 'res3',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'استراتژیست! پیشنهاد ما: کیس خوش‌تهویه + صندلی ارگونومیک — مجموعه‌ی Marathon را ببین',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'گزینهٔ ۴ — متن',
                'key' => 'opt4',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'نوستالژی و رترو',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'گزینهٔ ۴ — نتیجه',
                'key' => 'res4',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'شکارچی امتیاز! پیشنهاد ما: کیبورد مکانیکال + ماوس نوری — مجموعه‌ی Arcade را ببین',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'لینک نتیجهٔ گزینهٔ a (مثلاً صفحهٔ دسته)',
                'key' => 'opt1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'لینک نتیجهٔ گزینهٔ b',
                'key' => 'opt2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'لینک نتیجهٔ گزینهٔ c',
                'key' => 'opt3_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'لینک نتیجهٔ گزینهٔ d',
                'key' => 'opt4_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۱۹ — هوش ساختمان (پیشنهادگر) ═══════════ */

    'nx19-genius' => [
        'title' => 'پیشنهادگر هوشمند (بودجه + کاربرد)',
        'image' => 'widgets/nx19-genius.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('BUILD GENIUS', 'هوش پیشنهادگر', 'بودجه و کاربردت را بگو؛ همان لحظه بهترین ترکیب را می‌سازیم', '', '', true),
            [
                [
                    'title' => 'عنوان ستون انتخاب‌ها',
                    'key' => 'intro_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'دو انتخاب، یک پیشنهاد کامل',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'متن معرفی',
                    'key' => 'intro_desc',
                    'input-type' => 'textarea',
                    'default' => 'موتور پیشنهاد بر اساس فروش واقعی، تست دما و بنچمارک داخلی بهترین ترکیب را پیشنهاد می‌دهد.',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'بازه‌های بودجه (هر خط: برچسب|کد)',
                    'key' => 'budgets_text',
                    'input-type' => 'textarea',
                    'default' => "تا ۵۰ میلیون|40\n۵۰ تا ۷۵ میلیون|60\n۷۵ تا ۱۰۰ میلیون|80\n۱۰۰ میلیون و بالاتر|120",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'گزینه‌های کاربرد (هر خط: برچسب|آیکون|کد)',
                    'key' => 'uses_text',
                    'input-type' => 'textarea',
                    'default' => "گیم خالص|gamepad|game\nاستریم و تولید محتوا|twitch|stream\nرندر و ادیت|wrench|render",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'پیشنهادها (هر خط: کد بودجه|کد کاربرد|نام|شعار|مشخصات با کاما|قیمت)',
                    'key' => 'rigs_text',
                    'input-type' => 'textarea',
                    'default' => "40|game|Spark 4060|ورود به دنیای روان|RTX 4060 8GB,Ryzen 5 8600G,16GB DDR5|42500000\n40|stream|Stream One|استریم 1080p60 روان|RTX 4070 12GB,i5-14600KF,32GB DDR5|68500000\n60|game|Vector 4070S|قهرمان 1440p اولترا|RTX 4070 Super,Ryzen 7 9700X,32GB DDR5|92000000\n60|stream|Stream Pro|دوال PC + استریم همزمان|RTX 4070 Ti Super,i7-14700KF,32GB DDR5|118000000\n80|game|Titan 4080S|4K توان‌مند بی‌رحمانه|RTX 4080 Super,Ryzen 7 9800X3D,32GB DDR5 6400|152000000\n80|render|Studio 7950X|رندر و ادیت حرفه‌ای|RTX 4080 Super,Ryzen 9 7950X,64GB DDR5|165000000\n120|game|Titan 5090|پادشاه مطلق 4K/240|RTX 5090 32GB,Ryzen 9 9950X3D,64GB DDR5|218000000\n120|render|Beast 5090|ورک‌استیشن بی‌رقیب|RTX 5090 32GB,Threadripper Pro,128GB DDR5|295000000",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'متن حالت انتظار',
                    'key' => 'placeholder_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'دو گزینه را انتخاب کن تا پیشنهاد اختصاصی‌ات را همین‌جا ببینی...',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'متن دکمهٔ پیشنهاد',
                    'key' => 'cta_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مشاهده و سفارش',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'لینک دکمهٔ پیشنهاد',
                    'key' => 'cta_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '/products',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
            ]
        ),
    ],

    /* ═══════════ ۲۰ — جعبه شانس ═══════════ */

    'nx20-lootbox' => [
        'title' => 'جعبه شانس (لوتباکس تعاملی)',
        'image' => 'widgets/nx20-lootbox.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'LUCKY BOX',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'جعبه شانس',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'هر روز یک جعبه؛ داخلش یک کالای تخفیف‌خوردهٔ مخفی است. کلیک کن و بازش کن!',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'جایزه‌ها (هر خط: نام|توضیح|قیمت)',
                'key' => 'prizes_text',
                'input-type' => 'textarea',
                'default' => "ماوس Phantom Pro Wireless|26K DPI — 54gr|2890000\nکیت RAM Vortex RGB 16GB|DDR5 6000 CL30|4350000\nSSD Bolt NVMe 1TB Gen4|7400MB/s خواندن|3890000\nهدست Sonic 7.1 Gaming|درایور 50mm|3290000\nفن آرام Storm 120 ×3|RGB — 22dBA|1850000",
                'class' => 'col-span-full',
            ],
            [
                'title' => 'متن حالت بسته',
                'key' => 'closed_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'هنوز بسته است... روی جعبه بزن تا تکون بخورد و باز شود.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'متن دکمهٔ بردن جایزه',
                'key' => 'cta_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'با ۴۰٪ تخفیف بردنش',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'لینک دکمهٔ جایزه',
                'key' => 'cta_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/product/specials',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'متن دکمهٔ «دوباره»',
                'key' => 'again_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'یک‌بار دیگر',
                'class' => 'col-md-4 col-6',
            ],
            nx_source_opts(['products','manual'], 'products'),
            [
                'title' => 'دستهٔ کالاهای جعبهٔ شانس',
                'key' => 'product_categories',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'تعداد جایزه',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '6',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۲۱ — نبض قیمت بازار ═══════════ */

    'nx21-price-pulse' => [
        'title' => 'نبض قیمت بازار (نمودار زنده)',
        'image' => 'widgets/nx21-price-pulse.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('PRICE PULSE', 'نبض قیمت بازار', 'روند قیمت پرتقاضاترین کالای بازار را زنده ببین و تصمیم هوشمند بگیر', '', '', true),
            [
                [
                    'title' => 'نام کالای مورد بررسی',
                    'key' => 'product_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'کارت گرافیک Phantom RTX 5080 Gaming OC',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'قیمت امروز (تومان)',
                    'key' => 'price_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۸۴,۳۰۰,۰۰۰',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'برچسب قیمت امروز',
                    'key' => 'price_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'قیمت امروز — تومان',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'دادهٔ ۷ روز (اعداد با کاما)',
                    'key' => 'data_7',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '86,88,87,90,92,91,94',
                    'class' => 'col-span-full dir-ltr',
                ],
                [
                    'title' => 'دادهٔ ۳۰ روز (اعداد با کاما)',
                    'key' => 'data_30',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '99,97,95,96,93,94,91,92,89,91,88,90,87,89,86,88,85,87,89,86,88,85,87,86,88,87,89,88,90,89',
                    'class' => 'col-span-full dir-ltr',
                ],
                [
                    'title' => 'دادهٔ ۹۰ روز (اعداد با کاما)',
                    'key' => 'data_90',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '112,110,108,109,106,104,105,103,101,102,99,100,97,98,96,97,95,96,94,95,93,94,92,93,91,92,90,91,89,90',
                    'class' => 'col-span-full dir-ltr',
                ],
                [
                    'title' => 'برچسب بازه‌ها (با کاما: ۷ روز,۳۰ روز,۹۰ روز)',
                    'key' => 'range_labels',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '۷ روز,ماه گذشته,سه ماه',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'متن دکمهٔ هشدار موجودی',
                    'key' => 'alert_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'خبرم کن وقتی موجود شد',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'لینک روت هشدار قیمت (اختیاری)',
                    'key' => 'alert_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '',
                    'class' => 'col-md-8 col-12 dir-ltr',
                ],
            nx_source_opts(['db','manual'], 'db'),
            [
                'title' => 'شناسهٔ کالای نبض قیمت — خالی = پربازدیدترین',
                'key' => 'pulse_product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            ]
        ),
    ],

    /* ═══════════ ۲۲ — آزمایشگاه VRAM ═══════════ */

    'nx22-vram-lab' => [
        'title' => 'آزمایشگاه VRAM (حافظهٔ گرافیکی کافی است؟)',
        'image' => 'widgets/nx22-vram-lab.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('VRAM LAB', 'آیا رم گرافیکت کافی است؟', 'بازی و رزولوشن را انتخاب کن؛ آزمایشگاه جواب دقیق می‌دهد', '', '', true),
            [
                [
                    'title' => 'بازی‌ها (هر خط: برچسب|نام کامل|نیاز 1080p|نیاز 1440p|نیاز 4K)',
                    'key' => 'games_text',
                    'input-type' => 'textarea',
                    'default' => "Cyber Odyssey 2177|Cyber Odyssey 2177|7|9|12\nWarfare X|Call of Duty: Warfare X|8|10|14\nArena Legends|Arena Legends (eSport)|4|5|7\nSky Simulator Pro|Sky Simulator Pro|9|11|15",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'متن پایهٔ جملهٔ نتیجه',
                    'key' => 'sentence_prefix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مصرف VRAM تخمینی برای',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'متن پایهٔ جملهٔ نتیجه ۲',
                    'key' => 'sentence_suffix',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'در این تنظیمات:',
                    'class' => 'col-md-6 col-12',
                ],
            [
                'title' => 'کارت پیشنهادی آزمایشگاه — شناسهٔ کالا — خالی = بدون کارت',
                'key' => 'product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            ]
        ),
    ],

    /* ═══════════ ۲۳ — پاس فصل (XP) ═══════════ */

    'nx23-xpass' => [
        'title' => 'پاس فصل (امتیاز و سطح کاربر)',
        'image' => 'widgets/nx23-xpass.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پاس فصل — سیزن ۳',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'توضیح',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'با هر خرید، دیدگاه و حضور در رویدادها امتیاز می‌گیری؛ سطح بالاتر یعنی تخفیف و هدیه‌ی بیشتر.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'سطح گیمر (عدد داخل حلقه)',
                'key' => 'level',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '72',
                'class' => 'col-md-2 col-6 dir-ltr',
            ],
            [
                'title' => 'زیرنویس حلقه',
                'key' => 'level_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سطح مشتری',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'درصد پرشدن حلقه',
                'key' => 'ring_percent',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '72',
                'class' => 'col-md-2 col-6 dir-ltr',
            ],
            [
                'title' => 'برچسب فصل',
                'key' => 'season_label',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'SEASON 3',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'متن پیشرفت امتیاز',
                'key' => 'xp_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۷,۲۰۰ / ۱۰,۰۰۰ امتیاز تا سطح ۸',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'پاداش ۱ — متن',
                'key' => 'mile1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'کوپن ۵٪ — دریافت شد',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'پاداش ۱ — وضعیت',
                'key' => 'mile1_state',
                'input-type' => 'select',
                'class' => 'col-md-6 col-6',
                'options' => [
                    ['value' => 'got', 'title' => 'دریافت‌شده'],
                    ['value' => 'lock', 'title' => 'قفل'],
                ],
                'default' => 'got',
            ],
            [
                'title' => 'پاداش ۲ — متن',
                'key' => 'mile2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ارسال رایگان — فعال',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'پاداش ۲ — وضعیت',
                'key' => 'mile2_state',
                'input-type' => 'select',
                'class' => 'col-md-6 col-6',
                'options' => [
                    ['value' => 'got', 'title' => 'دریافت‌شده'],
                    ['value' => 'lock', 'title' => 'قفل'],
                ],
                'default' => 'got',
            ],
            [
                'title' => 'پاداش ۳ — متن',
                'key' => 'mile3_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'سطح ۸: ماوس Phantom Pro',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'پاداش ۳ — وضعیت',
                'key' => 'mile3_state',
                'input-type' => 'select',
                'class' => 'col-md-6 col-6',
                'options' => [
                    ['value' => 'got', 'title' => 'دریافت‌شده'],
                    ['value' => 'lock', 'title' => 'قفل'],
                ],
                'default' => 'lock',
            ],
            [
                'title' => 'متن دکمهٔ جایزهٔ روزانه',
                'key' => 'claim_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'جایزه‌ی روزانه',
                'class' => 'col-md-6 col-6',
            ],
            [
                'title' => 'متن دکمه پس از دریافت',
                'key' => 'claim_done',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۱۲۰ امتیاز دریافت شد',
                'class' => 'col-md-6 col-6',
            ],
            nx_source_opts(['db','manual'], 'db'),
        ]),
    ],

    /* ═══════════ ۲۴ — شمارش معکوس دراپ ═══════════ */

    'nx24-next-drop' => [
        'title' => 'دراپ بعدی (شمارش معکوس فلپی)',
        'image' => 'widgets/nx24-next-drop.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'NEXT DROP',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'رسیدن نسخهٔ محدود جدید',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح',
                'key' => 'subtitle',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'نسخه‌ی محدود؛ پیش‌ثبت‌نام با اولویت ارسال و قیمت لانچ',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'چیپ ظرفیت',
                'key' => 'capacity_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ظرفیت پیش‌ثبت‌نام: ۸۲٪ پر شده',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'پایان شمارش (yyyy-mm-ddTHH:mm)',
                'key' => 'countdown_target',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
                'help' => 'خالی = ۹ روز بعد از همین لحظه',
            ],
            [
                'title' => 'دکمهٔ اول — متن',
                'key' => 'btn1_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پیش‌ثبت‌نام',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ اول — لینک',
                'key' => 'btn1_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/products',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'دکمهٔ دوم — متن',
                'key' => 'btn2_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'تور سه‌بعدی',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'دکمهٔ دوم — لینک',
                'key' => 'btn2_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '/blog',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            nx_source_opts(['preorder','manual'], 'preorder'),
            [
                'title' => 'دستهٔ کالاهای دراپ',
                'key' => 'product_categories',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'تعداد کالای دراپ',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '4',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۲۵ — استریمرهای زنده ═══════════ */

    'nx25-live-streams' => [
        'title' => 'استریمرهای زنده (LIVE)',
        'image' => 'widgets/nx25-live-streams.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('LIVE NOW', 'استریمرها، همین حالا زنده', 'پخش‌های امشب — برو تماشا کن', '/blog', 'همه‌ی استریم‌ها', true),
            [
                [
                    'title' => 'اسلاید ۱ — تصویر',
                    'key' => 'slot1_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'اسلاید ۱ — عنوان',
                    'key' => 'slot1_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'فینال جام تابستانی — Team Volt',
                    'class' => 'col-md-8 col-6',
                ],
                [
                    'title' => 'اسلاید ۱ — زیرعنوان',
                    'key' => 'slot1_sub',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Arena Legends | ریگ Titan',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'اسلاید ۲ — تصویر',
                    'key' => 'slot2_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'اسلاید ۲ — عنوان',
                    'key' => 'slot2_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'شب‌های Warfare با Dantan',
                    'class' => 'col-md-8 col-6',
                ],
                [
                    'title' => 'اسلاید ۲ — زیرعنوان',
                    'key' => 'slot2_sub',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'Warfare X | ریگ Vector',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'اسلاید ۳ — تصویر',
                    'key' => 'slot3_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'اسلاید ۳ — عنوان',
                    'key' => 'slot3_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'مونتاژ زنده ریگ ۱۰۰ میلیونی',
                    'class' => 'col-md-8 col-6',
                ],
                [
                    'title' => 'اسلاید ۳ — زیرعنوان',
                    'key' => 'slot3_sub',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'کارگاه مونتاژ | از صفر تا تست',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'اسلاید ۴ — تصویر',
                    'key' => 'slot4_image',
                    'input-type' => 'input',
                    'type' => 'file',
                    'default' => '',
                    'class' => 'col-md-4 col-6',
                ],
                [
                    'title' => 'اسلاید ۴ — عنوان',
                    'key' => 'slot4_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'بنچمارک RTX 5090 در ۵ بازی',
                    'class' => 'col-md-8 col-6',
                ],
                [
                    'title' => 'اسلاید ۴ — زیرعنوان',
                    'key' => 'slot4_sub',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'آزمایشگاه | تست دما و مصرف',
                    'class' => 'col-span-full',
                ],
            nx_source_opts(['video','manual'], 'video'),
            [
                'title' => 'تعداد پخش زنده',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '4',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            ]
        ),
    ],

    /* ═══════════ ۲۶ — استعلام گارانتی ═══════════ */

    'nx26-serial-check' => [
        'title' => 'استعلام فوری گارانتی (سریال)',
        'image' => 'widgets/nx26-serial-check.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نشان بالای عنوان',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'WARRANTY CHECK',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان بخش',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'استعلام فوری گارانتی',
                'class' => 'col-md-8 col-12',
            ],
            [
                'title' => 'توضیح',
                'key' => 'subtitle',
                'input-type' => 'textarea',
                'default' => 'سریال هولوگرام روی جعبه را وارد کن؛ اصالت و اعتبار گارانتی را همین لحظه ببین',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'Placeholder فیلد سریال',
                'key' => 'placeholder',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مثلاً: NSU-X16-8F2K4',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'متن دکمهٔ استعلام',
                'key' => 'btn_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'استعلام',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'عنوان پاسخ موفق',
                'key' => 'success_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'اصالت کد تأیید شد',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'متن پاسخ موفق',
                'key' => 'success_text',
                'input-type' => 'textarea',
                'default' => 'گارانتی رسمی فروشگاه فعال است — پوشش کامل کالا و کار. این کد قبلاً ثبت شده و متعلق به یک دستگاه است.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'عنوان پاسخ ناقص',
                'key' => 'error_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'کد کامل نیست',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'متن پاسخ ناقص',
                'key' => 'error_text',
                'input-type' => 'textarea',
                'default' => 'سریال گارانتی روی برچسب هولوگرام جعبه، ۱۰ کاراکتر است.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'کالای پیشنهادی زیر فرم — شناسهٔ کالا — خالی = بدون کالا',
                'key' => 'product_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۲۷ — سوالات پرتکرار + جامعه ═══════════ */

    'nx27-faq-community' => [
        'title' => 'سوالات پرتکرار + جعبهٔ جامعه',
        'image' => 'widgets/nx27-faq-community.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('FAQ', 'سوالات پرتکرار', '', '/faq', 'همه سوالات', false),
            [
                [
                    'title' => 'منبع سوالات',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'db', 'title' => 'سوالات متداول فروشگاه'],
                        ['value' => 'manual', 'title' => 'فهرست دستی'],
                    ],
                    'default' => 'db',
                ],
                [
                    'title' => 'تعداد سوالات',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '4',
                    'class' => 'col-md-2 col-6 dir-ltr',
                ],
                [
                    'title' => 'فهرست دستی (هر خط: سوال|پاسخ)',
                    'key' => 'faq_text',
                    'input-type' => 'textarea',
                    'default' => "گارانتی کالاها چقدر است؟|کالاها ۱۸ تا ۳۶ ماه بسته به نوع کالا گارانتی رسمی دارند؛ شامل تعویض قطعه در ۷۲ ساعت اول.\nمونتاژ رایگان است یا هزینه دارد؟|خرید همهٔ قطعات = مونتاژ، تست ۲۴ ساعته و نصب سیستم‌عامل/درایور کاملاً رایگان.\nامکان پرداخت اقساطی هست؟|بله؛ تا ۱۲ قسط برای سفارش‌های بالای ۵۰ میلیون تومان.\nسفارش چقدر طول می‌کشد؟|مونتاژ ۶ ساعت، تست ۲۴ ساعت؛ جمعاً معمولاً بین ۲۴ تا ۴۸ ساعت آمادهٔ ارسال می‌شود.",
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'نمایش جعبهٔ جامعه',
                    'key' => 'show_community',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'نشان جعبهٔ جامعه',
                    'key' => 'community_badge',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'COMMUNITY',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
                [
                    'title' => 'عنوان جعبهٔ جامعه',
                    'key' => 'community_title',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'به شبکه ۴۸ هزار نفری بپیوند',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'توضیح جعبهٔ جامعه',
                    'key' => 'community_desc',
                    'input-type' => 'textarea',
                    'default' => 'کدهای تخفیف اعضا، پشتیبانی همتا‌به‌همتا و اعلام زودهنگام دراپ‌های محدود.',
                    'class' => 'col-span-full',
                ],
                [
                    'title' => 'دکمهٔ اول — متن',
                    'key' => 'cbtn1_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'عضویت در کانال',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'دکمهٔ اول — لینک',
                    'key' => 'cbtn1_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '#',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'دکمهٔ دوم — متن',
                    'key' => 'cbtn2_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'اینستاگرام',
                    'class' => 'col-md-3 col-6',
                ],
                [
                    'title' => 'دکمهٔ دوم — لینک',
                    'key' => 'cbtn2_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '#',
                    'class' => 'col-md-3 col-6 dir-ltr',
                ],
                [
                    'title' => 'نمایش فرم خبرنامه',
                    'key' => 'show_newsletter',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                [
                    'title' => 'Placeholder خبرنامه',
                    'key' => 'newsletter_placeholder',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'ایمیل برای خبرنامهٔ هفتگی',
                    'class' => 'col-md-8 col-6',
                ],
            ]
        ),
    ],

];
