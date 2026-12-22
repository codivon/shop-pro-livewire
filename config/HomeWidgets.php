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
                'class' => 'col-md-6 col-12',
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

/* فاز ۲۰ — تعداد نمایش ریل‌های محصولی به انتخاب ادمین (پیش‌فرض: دسکتاپ ۶ / موبایل ۲).
   ویو با همین مقادیر کلاس nx-per-set و متغیرهای --nx-perd/--nx-perm را روی ریل می‌گذارد. */
if (!function_exists('nx_per_opts')) {
    function nx_per_opts(): array
    {
        return [
            [
                'title' => 'تعداد در دسکتاپ',
                'key' => 'per_desktop',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '6',
                'class' => 'col-md-3 col-6 dir-ltr',
                'help' => 'در دسکتاپ یک ردیفِ ریل چند کارت نشان دهد (پیش‌فرض ۶)',
            ],
            [
                'title' => 'تعداد در موبایل',
                'key' => 'per_mobile',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '2',
                'class' => 'col-md-3 col-6 dir-ltr',
                'help' => 'در موبایل چند کارت کنار هم بیاید (پیش‌فرض ۲)',
            ],
        ];
    }
}

/* فاز ۲۰ — گزینه‌های مشترک ویجت‌های بنر (دو/سه/چهار بنر):
   گروه نمایش از گروه‌های بنر پنل + ارتفاع/گردی/برش/تب جدید + فایل فال‌بک */
if (!function_exists('nx_banner_row_opts')) {
    function nx_banner_row_opts(string $groupKey, string $groupLabel): array
    {
        return [
            [
                'title' => 'گروه بنرها (از مدیریت بنرها)',
                'key' => 'banner_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_banner_group_options(),
                'default' => $groupKey,
                'help' => 'پیش‌فرض همین ویجت: «' . $groupLabel . '» — بنرها را در پنل «بنرها» به این گروه وصل کنید',
            ],
            [
                'title' => 'ترتیب بنرها',
                'key' => 'banner_ordering',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'asc', 'title' => 'ترتیب دستی (صعودی)'],
                    ['value' => 'desc', 'title' => 'برعکس (نزولی)'],
                ],
                'default' => 'asc',
            ],
            [
                'title' => 'ارتفاع بنرها (px)',
                'key' => 'banner_height',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '260',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'گردی گوشه‌ها (px)',
                'key' => 'banner_radius',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '18',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'برش تصویر',
                'key' => 'banner_fit',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'cover', 'title' => 'پرکردن کادر (cover)'],
                    ['value' => 'contain', 'title' => 'جای‌دادن کامل (contain)'],
                ],
                'default' => 'cover',
            ],
            [
                'title' => 'باز شدن در تب جدید',
                'key' => 'banner_new_tab',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'no', 'title' => 'خیر'],
                    ['value' => 'yes', 'title' => 'بله'],
                ],
                'default' => 'no',
            ],
            [
                'title' => 'تصویر فال‌بک (وقتی گروه بنر خالی است) — فایل',
                'key' => 'fallback_image',
                'input-type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'آدرس تصویر فال‌بک (URL — خارجی/داخلی؛ بر فایل اولویت دارد)',
                'key' => 'fallback_image_url',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'لینک فال‌بک',
                'key' => 'fallback_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '#',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
        ];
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
            'page'     => 'صفحهٔ امکانات قالب (مدیریت آیتم‌های تم)',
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

/* فاز ۲۵ — بستهٔ استاندارد فیلترهای محصولات ویجت‌های محصولی:
   «مرتب‌سازی بر اساس» + «بر اساس دسته‌بندی» + «محصولات ویژه» +
   «محصولات تخفیف‌خورده» + «فقط کالاهای موجود» + «تعداد نمایش».
   با پارامترها فقط فیلدهای لازم ساخته می‌شود تا فیلد تکراری در فرم نیفتد
   (ویجت‌هایی که count/product_categories اختصاصی خودشان را دارند false می‌دهند). */
if (!function_exists('nx_product_filter_opts')) {
    function nx_product_filter_opts(
        string $sortDefault = 'newest',
        bool $withSort = true,
        bool $withCats = true,
        bool $withCount = true,
        int $countDefault = 8,
        string $sortHelp = '',
        string $specialDefault = 'no'
    ): array {
        $opts = [];
        if ($withSort) {
            $sortField = [
                'title' => 'مرتب‌سازی بر اساس',
                'key' => 'sort',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'newest', 'title' => 'جدیدترین'],
                    ['value' => 'mostviewed', 'title' => 'پربازدیدترین'],
                    ['value' => 'mostsale', 'title' => 'پرفروش‌ترین'],
                    ['value' => 'cheapest', 'title' => 'ارزان‌ترین'],
                    ['value' => 'expensive', 'title' => 'گران‌ترین'],
                    ['value' => 'rating', 'title' => 'بهترین امتیاز'],
                    ['value' => 'special', 'title' => 'فقط شگفت‌انگیزها (ویژه‌ها)'],
                    ['value' => 'discount', 'title' => 'فقط تخفیف‌خورده‌ها'],
                    ['value' => 'preorder', 'title' => 'پیش‌فروش‌ها'],
                ],
                'default' => $sortDefault,
            ];
            $sortField['help'] = $sortHelp !== ''
                ? $sortHelp
                : 'چیدمان محصولات بر اساس همین معیار انتخاب می‌شود';
            $opts[] = $sortField;
        }
        if ($withCats) {
            $opts[] = nx_prodcat_opts('product_categories', 'بر اساس دسته‌بندی (خالی = همهٔ دسته‌ها)');
        }
        $opts[] = [
            'title' => 'محصولات ویژه',
            'key' => 'only_special',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'options' => [
                ['value' => 'yes', 'title' => 'بله — فقط کالاهای شگفت‌انگیز (ویژه)'],
                ['value' => 'no', 'title' => 'خیر — همهٔ کالاها'],
            ],
            'default' => $specialDefault,
        ];
        $opts[] = [
            'title' => 'محصولات تخفیف‌خورده',
            'key' => 'only_discount',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'options' => [
                ['value' => 'yes', 'title' => 'بله — فقط کالاهای دارای تخفیف'],
                ['value' => 'no', 'title' => 'خیر — همهٔ کالاها'],
            ],
            'default' => 'no',
        ];
        $opts[] = [
            'title' => 'فقط کالاهای موجود',
            'key' => 'only_available',
            'input-type' => 'select',
            'class' => 'col-md-4 col-6',
            'options' => [
                ['value' => 'yes', 'title' => 'بله — کالاهای ناموجود حذف می‌شوند'],
                ['value' => 'no', 'title' => 'خیر — ناموجودها هم نمایش داده می‌شوند'],
            ],
            'default' => 'yes',
        ];
        if ($withCount) {
            $opts[] = [
                'title' => 'تعداد نمایش',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => (string) $countDefault,
                'class' => 'col-md-2 col-6 dir-ltr',
            ];
        }
        return $opts;
    }
}

return [

    /* ═══════════ ۱۳ — تیکر اخبار لحظه‌ای (بالای اسلایدر) ═══════════ */

    'nx13-ticker' => [
        'title' => 'تیکر اخبار لحظه‌ای',
        'image' => 'widgets/nx13-ticker.jpg',
        /* فاز ۲۰ — نوار خبر NX-004 قالب NEXSU که بالای اسلایدر اصلی می‌نشیند.
           آیتم‌ها (متن + آیکون) از صفحهٔ «تیکر اخبار (ابزارک NX-13)»
           امکانات قالب خوانده می‌شوند — نامحدود با جابه‌جایی. */
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'رنگ اولیه از پوستهٔ رنگی پنل',
                'key' => 'panel_color',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله — نوار از رنگ اصلی پنل (پوستهٔ رنگی قالب) پیروی می‌کند'],
                    ['value' => 'no', 'title' => 'خیر — همیشه سبز ولت پیش‌فرض خود قالب (#c8ff2e)'],
                ],
                'default' => 'yes',
                'help' => 'تغییر رنگ دلخواه با فیلد «رنگ دلخواه پس‌زمینه» پایین‌تر همچنان بر هر دو حالت اولویت دارد',
            ],
            [
                'title' => 'مدت هر دور انیمیشن (ثانیه)',
                'key' => 'speed',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '28',
                'class' => 'col-md-4 col-6 dir-ltr',
                'help' => 'عدد بزرگ‌تر = حرکت آرام‌تر (پیش‌فرض ۲۸)',
            ],
            [
                'title' => 'توقف حرکت با هاور',
                'key' => 'pause_hover',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله — با بردن ماوس توقف می‌کند'],
                    ['value' => 'no', 'title' => 'خیر — همیشه در حرکت'],
                ],
                'default' => 'yes',
            ],
            [
                'title' => 'مدیریت آیتم‌ها',
                'key' => 'items_note',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'page', 'title' => 'امکانات قالب ← تیکر اخبار'],
                ],
                'default' => 'page',
                'help' => 'اخبار با آیکون در صفحهٔ «تیکر اخبار (ابزارک NX-13)» امکانات قالب وارد می‌شوند',
            ],
        ]),
    ],

    /* ═══════════ ۰۱ — اسلایدر هیرو (nx-hero) ═══════════ */

    'nx01-hero' => [
        'title' => 'اسلایدر هیرو — معرفی فروشگاه',
        'image' => 'widgets/nx01-hero.jpg',
        /* فاز ۵ — ابزارک به اسلایدر دیتابیس‌محورِ خالص تبدیل شد: هر رکورد اسلایدرِ
           گروه «اسلایدر هیرو» یک پنِ کامل هیرو است و همهٔ محتوای هر اسلاید
           (عنوان/توضیحات/لینک از خود رکورد + دکمه‌های CTA/کارت‌های شناور/آمار زیر
           دکمه‌ها از «شخصی‌سازی گروه» همان اسلاید) از پنل ادمین (فرم افزودن/ویرایش
           اسلایدر) می‌آید. هیچ فیلد محتوای ثابتی در تنظیمات ابزارک نیست تا محتوا
           برای همهٔ اسلایدها یکسان نماند — فقط گزینه‌های رفتاری چرخاننده اینجاست. */
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'گروه اسلایدر هیرو',
                'key' => 'hero_slider_group',
                'input-type' => 'select',
                'class' => 'col-md-6 col-12',
                'options' => nx_slider_group_options(),
                'default' => 'hero_slider',
            ],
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
        /* فاز ۲۰ — آیتم‌ها به صفحهٔ «نوار اعتماد (ابزارک NX-02)» امکانات قالب
           منتقل شدند (متن + آیکون + رنگ + لینک + مخفی‌در-موبایل، نامحدود)؛
           فیلدهای item1..item5 و «منبع» از تنظیمات ویجت حذف شدند — آیتم‌ها
           همیشه از صفحهٔ امکانات قالب می‌آیند (فالبک: optionهای قدیمی رکورد
           برای دورهٔ گذار نصب‌های موجود). */
        'options' => nx_shared_opts('none'),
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
                    'title' => 'نوع نمایش دسته‌ها',
                    'key' => 'layout',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'constellation', 'title' => 'صورت فلکی (خطوط و گره‌ها)'],
                        ['value' => 'list', 'title' => 'لیست زیرهم (کاشی در هر ردیف)'],
                        ['value' => 'slider', 'title' => 'اسلایدر (ریل افقی — برای دسته‌های زیاد)'],
                    ],
                    'default' => 'constellation',
                ],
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

    /* ═══════════ ۰۵ — ریل تخفیف‌ها (DEALS FEED) ═══════════ */

    'nx05-flash-deals' => [
        'title' => 'ریل تخفیف‌ها (DEALS FEED)',
        'image' => 'widgets/nx05-flash-deals.jpg',
        /* فاز ۲۰ — جداسازی: بخش بنرِ «پیشنهاد شگفت‌انگیز» به ویجت مستقل
           «nx23-deal-banner» منتقل شد و این ویجت فقط ریل تخفیف‌هاست.
           رکوردهای قدیمی همچنان ریل را رندر می‌کنند؛ برای بنر، ویجت جدید
           را به صفحه اضافه کنید. تعداد نمایش دسکتاپ/موبایل هم اضافه شد. */
        'options' => array_merge(
            nx_shared_opts('none'),
            [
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
                /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی + ویژه/تخفیف/موجود */
                ...nx_product_filter_opts('special', true, false, false, 8, 'پیش‌فرض این ویجت = شگفت‌انگیزها (ویژه‌ها)'),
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
            ],
            nx_per_opts()
        ),
    ],

    /* ═══════════ ۲۳ — بنر شگفت‌انگیز (جداشده از NX-05) ═══════════ */

    'nx23-deal-banner' => [
        'title' => 'بنر شگفت‌انگیز (FLASH SALE)',
        'image' => 'widgets/nx23-deal-banner.jpg',
        /* فاز ۲۰ — بنر «قطعات پرچمدار / چند ساعت آتشین» با شمارش معکوس
           به‌صورت ویجت مستقل. اولویت تصویر: آدرس URL > فایل آپلودی >
           بنر گروه بنرها > تصویر پیش‌فرض قالب. تاریخ شمارش معکوس شمسی است. */
        'options' => array_merge(nx_shared_opts('none'), [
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
                'title' => 'تاریخ پایان شمارش معکوس (شمسی)',
                'key' => 'countdown_date',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6',
                'help' => 'نمونه: ۱۴۰۵/۰۳/۲۵ — خالی = ۲۶ ساعت بعد از همین لحظه',
            ],
            [
                'title' => 'ساعت پایان شمارش معکوس',
                'key' => 'countdown_time',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '23:59',
                'class' => 'col-md-4 col-6 dir-ltr',
                'help' => 'نمونه: 23:59 — ساعت و دقیقه با دو رقم؛ دقیقه اختیاری است (نمونه: 21)',
            ],
            [
                'title' => 'تصویر بنر — فایل',
                'key' => 'banner_image',
                'input-type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'آدرس تصویر بنر (URL — خارجی/داخلی؛ بر فایل اولویت دارد)',
                'key' => 'banner_image_url',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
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
            /* فاز ۲۵ — فیلترهای استاندارد محصولات: کدام کالا روی بنر بیاید + مرتب‌سازی/دسته */
            ...nx_product_filter_opts('special', true, true, false, 1, 'کالای نمایش‌داده‌شده روی بنر با همین معیار انتخاب می‌شود', 'yes'),
            [
                'title' => 'رسانهٔ بنر — گروه بنرها (اولویت پایین‌تر از فایل/URL)',
                'key' => 'banner_group',
                'input-type' => 'select',
                'class' => 'col-md-8 col-12',
                'options' => nx_banner_group_options(),
                'default' => '',
            ],
        ]),
    ],

    /* ═══════════ ۰۶ — ریگ هفته (اسلایدر دیتابیس‌محور با نقاط داغ) ═══════════ */

    'nx06-rig-week' => [
        'title' => 'ریگ هفته (اسلایدر با نقاط داغ)',
        'image' => 'widgets/nx06-rig-week.jpg',
        /* فاز ۶ — ابزارک مثل NX-01 به اسلایدر دیتابیس‌محورِ خالص تبدیل شد:
           هر رکورد اسلایدر گروه rig_week_slider = یک پنِ کامل «ریگ هفته» و
           همهٔ محتوا (تصویر/عنوان/متن معرفی + شخصی‌سازی گروه: مشخصات،
           قیمت‌ها، دکمه‌ها و سه نقطهٔ داغ) مالِ همان اسلاید است؛ پس هیچ
           فیلد محتوایی در تنظیمات ابزارک باقی نمی‌ماند. */
        'options' => array_merge(nx_shared_opts('panel'), [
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
                'title' => 'فاصلهٔ زمانی چرخش اسلایدها (ms)',
                'key' => 'slider_interval',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '7000',
                'class' => 'col-md-3 col-6 dir-ltr',
                'help' => 'با یک اسلاید چرخش غیرفعال است',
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
                    /* فاز ۱۵ — تب‌ها ثابت شدند: همه/جدیدترین/پربازدیدترین/
                       پرفروش‌ترین/ارزان‌ترین/گران‌ترین؛ ریل با انتخاب هر تب
                       بر اساس همان معیار مرتب‌سازی می‌شود؛ تب «همه» پیش‌فرض است */
                    'help' => 'تب‌ها ثابت‌اند: همه، جدیدترین، پربازدیدترین، پرفروش‌ترین، ارزان‌ترین، گران‌ترین — هر تب ریل را با همان معیار مرتب می‌کند و «همه» پیش‌فرض انتخاب است.',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
                ],
                /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی + ویژه/تخفیف/موجود */
                ...nx_product_filter_opts('newest', true, false, false, 8, 'ترتیب پایهٔ ریل؛ تب‌های بالای ریل می‌توانند مرتب‌سازی را روی همان مجموعه عوض کنند'),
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
            ], nx_per_opts()
        ),
    ],

    /* ═══════════ ۰۸ — اسپات‌لایت پرچمداران (اسلایدر محصولی) ═══════════ */

    'nx08-spotlight' => [
        'title' => 'اسپات‌لایت پرچمداران (اسلایدر محصولی)',
        'image' => 'widgets/nx08-spotlight.jpg',
        /* فاز ۶ — به اسلایدر محصولی تبدیل شد؛ کارت‌های دستی ۱ و ۲ حذف شدند.
           منبع محصولات: شگفت‌انگیزها (تیک)، دسته‌ها، مرتب‌سازی، تعداد یا
           شناسهٔ مشخص محصولات (با کاما) — شناسهٔ پرشده بر بقیه اولویت دارد. */
        'options' => array_merge(nx_shared_opts('none'), [
            /* فاز ۲۵ — فیلترهای استاندارد محصولات جایگزین special_only/sort پراکنده شدند
               (special_only قدیمی همچنان در ویو به‌عنوان فالبک خوانده می‌شود) */
            ...nx_product_filter_opts('mostsale', true, false, false, 6, '', 'yes'),
            [
                'title' => 'تعداد نمایش',
                'key' => 'count',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '6',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
            [
                'title' => 'انتخاب دسته‌ها (اختیاری)',
                'key' => 'product_categories',
                'input-type' => 'product_categories',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'شناسهٔ محصولات (با کاما) — پرشده = فقط این‌ها',
                'key' => 'product_ids',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-span-full dir-ltr',
                'help' => 'در صورت پر بودن، محصولات مشخص‌شده به همان ترتیب نمایش داده می‌شوند و بقیهٔ گزینه‌ها نادیده گرفته می‌شود',
            ],
            [
                'title' => 'نشان سربرگ (خالی = بدون سربرگ)',
                'key' => 'head_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'SPOTLIGHT',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'عنوان سربرگ',
                'key' => 'title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'پرچمداران فروشگاه',
                'class' => 'col-md-8 col-12',
            ],
        ], nx_per_opts()),
    ],

    /* ═══════════ ۰۹ — مقایسهٔ رهگیری پرتو (RT ON/OFF) ═══════════ */

    'nx09-rt-compare' => [
        'title' => 'مقایسهٔ کشیدنی تمام‌عرض (قبل/بعد)',
        'image' => 'widgets/nx09-rt-compare.jpg',
        /* فاز ۶ — سکشن همیشه تمام‌عرض رندر می‌شود؛ درگ با preventDefault
           رفع شد (درگ بومی مرورگر روی تصویر، «بلند شدن تصویر» می‌ساخت) و
           برای هر تصویر علاوه بر فایل، فیلد آدرس (URL) هم اضافه شد —
           اولویت: آدرس > فایل > تصویر کالا > تصویر پیش‌فرض قالب. */
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('RT ON / OFF', 'دنیا را با و بدون رهگیری پرتو ببین', 'دستگیره را بکش و تفاوت واقعی را حس کن', '', '', false),
            [
                [
                    'title' => 'تصویر سمت شروع (قبل) — فایل',
                    'key' => 'image_a',
                    'input-type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'آدرس تصویر «قبل» (URL)',
                    'key' => 'image_a_url',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '',
                    'class' => 'col-md-12 col-12 dir-ltr',
                    'help' => 'در صورت پر بودن بر فایل بالا اولویت دارد',
                ],
                [
                    'title' => 'تصویر سمت پایان (بعد) — فایل',
                    'key' => 'image_b',
                    'input-type' => 'file',
                    'default' => '',
                    'class' => 'col-md-6 col-12',
                ],
                [
                    'title' => 'آدرس تصویر «بعد» (URL)',
                    'key' => 'image_b_url',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '',
                    'class' => 'col-md-12 col-12 dir-ltr',
                    'help' => 'در صورت پر بودن بر فایل بالا اولویت دارد',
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
                    'default' => '560',
                    'class' => 'col-md-4 col-6 dir-ltr',
                ],
            [
                'title' => 'تصویر «قبل» — شناسهٔ کالا — خالی = فایل/آدرس بالا',
                'key' => 'product_a_id',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'تصویر «بعد» — شناسهٔ کالا — خالی = فایل/آدرس بالا',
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
            /* فاز ۹ — کارت‌ها و بازی‌ها فقط از «امکانات قالب ← آزمایشگاه فریم»
               می‌آیند؛ فیلدهای دستی قدیمی (gpu1..3، بازی‌ها، ضریب‌ها، شناسهٔ کالاها)
               حذف شدند چون صفحهٔ اختصاصی همهٔ این‌ها را نامحدود مدیریت می‌کند. */
            /* فاز ۲۱ — دکمهٔ «خرید کارت انتخابی» بالاخره قابل تغییر است؛ تا قبل
               از این متن و لینکش هاردکد بود و از پنل عوض نمی‌شد. */
            [
                [
                    'title' => 'متن دکمهٔ خرید کارت',
                    'key' => 'buy_text',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'خرید کارت انتخابی',
                    'class' => 'col-md-4 col-6',
                    'help' => 'دکمهٔ «خرید کارت انتخابی» کنار چیپ‌های انتخاب کارت',
                ],
                [
                    'title' => 'لینک دکمهٔ خرید کارت',
                    'key' => 'buy_link',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => '',
                    'class' => 'col-md-4 col-6 dir-ltr',
                    'help' => 'خالی = لینک کالای متصل به کارتِ انتخاب‌شده (کارت بدون کالا = /products)؛ عدد = شناسهٔ کالا؛ مسیر مثل /products هم قبول است',
                ],
            ]
        ),
    ],

    /* ═══════════ ۱۱ — اسپات‌لایت دوگانه (GPU/CPU) ═══════════ */

    'nx11-spotlights' => [
        'title' => 'اسپات‌لایت دوگانه (GPU/CPU)',
        'image' => 'widgets/nx11-spotlights.jpg',
        /* فاز ۲۰ — سکشن NX-011 قالب NEXSU: دو کارت پرچمدار کنار هم
           (GPU SPOTLIGHT / CPU SPOTLIGHT) با تصویر، توضیح، قیمت و دکمه.
           اولویت تصویر هر کارت: آدرس URL > فایل آپلودی > تصویر پیش‌فرض قالب.
           لینک دکمه: شناسهٔ کالا (عدد) → صفحهٔ همان کالا؛ رشته → مسیر. */
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'کارت ۱ — نشان',
                'key' => 'c1_badge',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'GPU SPOTLIGHT',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — برچسب مونو (گوشه)',
                'key' => 'c1_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'AD103 · TSMC 4N',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — تصویر (فایل)',
                'key' => 'c1_image',
                'input-type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'کارت ۱ — آدرس تصویر (URL — بر فایل اولویت دارد)',
                'key' => 'c1_image_url',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — عنوان',
                'key' => 'c1_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'Phantom RTX 5090 Fusion',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'کارت ۱ — توضیح',
                'key' => 'c1_desc',
                'input-type' => 'textarea',
                'default' => '۳۲ گیگ GDDR7، DLSS 4.5 چندفریم‌سازی، و خنک‌کاری بخارگرم. برای 8K 240Hz ساخته شده.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'کارت ۱ — قیمت (نمایشی)',
                'key' => 'c1_price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۲۸۹,۰۰۰,۰۰۰',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت ۱ — متن دکمه',
                'key' => 'c1_btn_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشخصات کامل',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت ۱ — لینک دکمه (شناسهٔ کالا یا مسیر)',
                'key' => 'c1_btn_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
                'help' => 'عدد = شناسهٔ کالا (لینک خرید همان کالا)؛ رشته = مسیر؛ خالی = بدون دکمه',
            ],
            [
                'title' => 'کارت ۱ — رنگ تزئینی',
                'key' => 'c1_color',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'volt', 'title' => 'ولت (سبز)'],
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                ],
                'default' => 'volt',
            ],
            [
                'title' => 'کارت ۲ — نشان',
                'key' => 'c2_badge',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'CPU SPOTLIGHT',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — برچسب مونو (گوشه)',
                'key' => 'c2_tag',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'ZEN 5 · 4nm',
                'class' => 'col-md-4 col-6 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — تصویر (فایل)',
                'key' => 'c2_image',
                'input-type' => 'file',
                'default' => '',
                'class' => 'col-md-6 col-12',
            ],
            [
                'title' => 'کارت ۲ — آدرس تصویر (URL — بر فایل اولویت دارد)',
                'key' => 'c2_image_url',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — عنوان',
                'key' => 'c2_title',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'Ryzen 9 9950X3D V-Cache',
                'class' => 'col-md-6 col-12 dir-ltr',
            ],
            [
                'title' => 'کارت ۲ — توضیح',
                'key' => 'c2_desc',
                'input-type' => 'textarea',
                'default' => '۱۶ هسته تا 5.7GHz، کش 144MB سه‌بعدی. پادشاه مطلق فریم در بازی‌های رقابتی.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'کارت ۲ — قیمت (نمایشی)',
                'key' => 'c2_price',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '۵۶,۵۰۰,۰۰۰',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت ۲ — متن دکمه',
                'key' => 'c2_btn_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'مشخصات کامل',
                'class' => 'col-md-4 col-6',
            ],
            [
                'title' => 'کارت ۲ — لینک دکمه (شناسهٔ کالا یا مسیر)',
                'key' => 'c2_btn_link',
                'input-type' => 'input',
                'type' => 'text',
                'default' => '',
                'class' => 'col-md-4 col-6 dir-ltr',
                'help' => 'عدد = شناسهٔ کالا (لینک خرید همان کالا)؛ رشته = مسیر؛ خالی = بدون دکمه',
            ],
            [
                'title' => 'کارت ۲ — رنگ تزئینی',
                'key' => 'c2_color',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'cyan', 'title' => 'فیروزه‌ای'],
                    ['value' => 'volt', 'title' => 'ولت (سبز)'],
                    ['value' => 'magenta', 'title' => 'مجنتا'],
                    ['value' => 'amber', 'title' => 'کهربایی'],
                ],
                'default' => 'cyan',
            ],
        ]),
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
                    'title' => 'نمایش شمارش کالاها',
                    'key' => 'show_count',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'yes', 'title' => 'بله — با زیردسته‌ها (مثلاً کالای دیجیتال = خودش + موبایل و…)'],
                        ['value' => 'no', 'title' => 'خیر'],
                    ],
                    'default' => 'yes',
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

    /* ═══════════ ۱۴ — مجلهٔ سخت‌افزار (ریل مقاله) ═══════════ */

    'nx14-magazine' => [
        'title' => 'مجلهٔ فروشگاه (ریل مقاله)',
        'image' => 'widgets/nx14-magazine.jpg',
        /* فاز ۲۱ — تیکر اصطلاحات زیر ریل به درخواست کاربر حذف شد؛ گزینه‌های
           show_ticker/ticker_terms/ticker_speed از کاتالوگ برداشته شدند و
           «منبع مقالات» به مقادیر واقعی nexus_widget_posts وصل شد. */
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
                    'title' => 'منبع مقالات',
                    'key' => 'source',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'latest', 'title' => 'جدیدترین مقالات'],
                        ['value' => 'mostviewed', 'title' => 'پربازدیدترین مقالات'],
                        ['value' => 'category', 'title' => 'دسته‌های انتخابی بالا'],
                    ],
                    'default' => 'latest',
                ],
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
                    'title' => 'نوع نمایش خدمات',
                    'key' => 'layout',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'stack', 'title' => 'زیر هم (گرید ردیفی)'],
                        ['value' => 'slider', 'title' => 'اسلایدر (اسکرول افقی)'],
                    ],
                    'default' => 'stack',
                ],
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
                        ['value' => 'page', 'title' => 'صفحهٔ امکانات قالب (نظرات NX-16)'],
                        ['value' => 'db', 'title' => 'نقدهای تأییدشدهٔ فروشگاه'],
                    ],
                    'default' => 'page',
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
                    'title' => 'نوع نمایش نظرات',
                    'key' => 'layout',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'stack', 'title' => 'زیر هم (گرید ردیفی)'],
                        ['value' => 'slider', 'title' => 'اسلایدر (اسکرول افقی)'],
                    ],
                    'default' => 'stack',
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
            /* فاز ۹ — سربرگ ویجت؛ گزینه‌ها/نتایج فقط از «امکانات قالب ← کوییز تعاملی»
               می‌آیند — فیلدهای دستی قدیمی (opt1..4/res1..4/لینک‌ها) حذف شدند. */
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
        ]),
    ],

    /* ═══════════ ۱۹ — هوش ساختمان (پیشنهادگر) ═══════════ */

    'nx19-genius' => [
        'title' => 'پیشنهادگر هوشمند (بودجه + کاربرد)',
        'image' => 'widgets/nx19-genius.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('BUILD GENIUS', 'هوش پیشنهادگر', 'بودجه و کاربردت را بگو؛ همان لحظه بهترین ترکیب را می‌سازیم', '', '', true),
            /* فاز ۹ — پیشنهادها/چیپ‌ها فقط از «امکانات قالب ← پیشنهادگر هوشمند»
               می‌آیند (چیپ‌ها خودکار از برچسب‌های آیتم‌ها ساخته می‌شوند) —
               فیلدهای دستی قدیمی (بازه‌ها/کاربردها/پیشنهادها) حذف شدند. */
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
                'title' => 'متن حالت بسته',
                'key' => 'closed_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'هنوز بسته است... روی جعبه بزن تا تکون بخورد و باز شود.',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'متن حالت «امروز جایزه گرفتی» (محدودیت روزانه)',
                'key' => 'claimed_text',
                'input-type' => 'input',
                'type' => 'text',
                'default' => 'امروز جایزه‌ات را گرفتی! فردا دوباره سر بزن.',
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
            nx_source_opts(['page','products'], 'page'),
            /* فاز ۲۵ — فیلترهای استاندارد محصولات: مرتب‌سازی + ویژه/تخفیف/موجود */
            ...nx_product_filter_opts('newest', true, false, false, 6, 'ترتیب انتخاب جوایز از کالاهای فروشگاه (وقتی منبع = کالاهای واقعی)'),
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
                    'title' => 'برچسب قیمت امروز',
                    'key' => 'price_label',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'قیمت امروز — تومان',
                    'class' => 'col-md-4 col-6',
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
            nx_source_opts(['page','db'], 'page'),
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

    /* ═══════════ ۲۴ — ویدیوهای ویژه ═══════════ */

    'nx24-videos' => [
        'title' => 'ویدیوهای ویژه (ریل معرفی با پخش مودال)',
        'image' => 'widgets/nx24-videos.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('VIDEO HUB', 'ویدیوهای ویژه', 'معرفی‌ها، تریلرها و آموزش‌های فروشگاه — همه یک‌جا', '', '', false, true),
            [
                [
                    'title' => 'نوع نمایش ویدیوها',
                    'key' => 'layout',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'rail', 'title' => 'اسلایدر (ریل افقی با فلش)'],
                        ['value' => 'grid', 'title' => 'گرید (کارت‌های کنار هم)'],
                    ],
                    'default' => 'rail',
                ],
                [
                    'title' => 'تعداد نمایش (خالی = همه)',
                    'key' => 'count',
                    'input-type' => 'input',
                    'type' => 'number',
                    'default' => '6',
                    'class' => 'col-md-3 col-6 dir-ltr',
                    'help' => 'محتوای ویدیوها از «امکانات قالب ← ویدیوهای ویژه (ابزارک NX-24)» خوانده می‌شود؛ بدون ویدیو، ویجت رندر نمی‌شود.',
                ],
            ]
        ),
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

    /* ═══════════ ۲۶ — دو بنر ═══════════ */

    'nx26-duo-banners' => [
        'title' => 'دو بنر (کنار هم)',
        'image' => 'widgets/nx26-duo-banners.jpg',
        /* فاز ۲۰ — دو تصویر بنر کنار هم از گروه بنرهای پنل (ساده، مثل نمونه). */
        'options' => array_merge(nx_shared_opts('none'), nx_banner_row_opts('nx_banner_duo', 'دو بنر')),
    ],

    /* ═══════════ ۲۹ — سه بنر ═══════════ */

    'nx29-trio-banners' => [
        'title' => 'سه بنر (کنار هم)',
        'image' => 'widgets/nx29-trio-banners.jpg',
        /* فاز ۲۰ — سه تصویر بنر کنار هم از گروه بنرهای پنل (ساده، مثل نمونه). */
        'options' => array_merge(nx_shared_opts('none'), nx_banner_row_opts('nx_banner_trio', 'سه بنر')),
    ],

    /* ═══════════ ۳۱ — چهار بنر ═══════════ */

    'nx31-quad-banners' => [
        'title' => 'چهار بنر (کنار هم)',
        'image' => 'widgets/nx31-quad-banners.jpg',
        /* فاز ۲۰ — چهار تصویر بنر کنار هم از گروه بنرهای پنل (ساده، مثل نمونه). */
        'options' => array_merge(nx_shared_opts('none'), nx_banner_row_opts('nx_banner_quad', 'چهار بنر')),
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

    /* ═══════════ فاز ۹ — ویجت‌های آرنا (صفحهٔ دوم قالب خام index-2) ═══════════ */

    /* ═══════════ ۲۸ — تیکر خبری آرنا ═══════════ */

    'nx28-arena-ticker' => [
        'title' => 'تیکر خبری آرنا (نوار خبر + مارکی زنده)',
        'image' => 'widgets/nx28-arena-ticker.jpg',
        'options' => array_merge(nx_shared_opts('none'), [
            [
                'title' => 'نوع نوار',
                'key' => 'style',
                'input-type' => 'select',
                'class' => 'col-md-4 col-6',
                'options' => [
                    ['value' => 'strip', 'title' => 'نوار خبر سبز (بالای صفحه — آیکون + متن)'],
                    ['value' => 'feed', 'title' => 'مارکی زندهٔ آرنا (برچسب بولد + متن)'],
                ],
                'default' => 'feed',
            ],
            [
                'title' => 'آیتم‌ها (هر خط: آیکون یا برچسب|متن)',
                'key' => 'items_text',
                'input-type' => 'textarea',
                'default' => "zap|فصل ۷ آرنا آغاز شد؛ جایزه نقدی ۱۰۰ میلیون تومان\ntrophy|تیم ولت با نرخ برد ۶۸٪ صدرنشین جدول امتیازات است\nflame|تیم ماژنتا در رزولوشن 4K بازگشتی دراماتیک داشت\ngift|دروپ زنده RTX 5090 — جمعه ساعت ۱۹\nswords|چالش فریم‌سنجی: ۹۲۴ گیمر ثبت‌نام کرده‌اند\ntruck|جوایز چالش‌ها با پیک اکسپرس در ۲۸ شهر",
                'help' => 'نوار خبر: نام آیکون اسپرایت (zap/trophy/flame/gift/swords/truck/gamepad/bell) — مارکی: برچسب کوتاه بولد مثل LIVE یا RANK',
                'class' => 'col-span-full',
            ],
            [
                'title' => 'مدت هر دور (ثانیه)',
                'key' => 'speed',
                'input-type' => 'input',
                'type' => 'number',
                'default' => '36',
                'class' => 'col-md-3 col-6 dir-ltr',
            ],
        ]),
    ],

    /* ═══════════ ۳۰ — نبرد بنچمارک ═══════════ */

    'nx30-bench-war' => [
        'title' => 'نبرد بنچمارک (دو طرف: کالا یا تصویر + عنوان)',
        'image' => 'widgets/nx30-bench-war.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('BENCHMARK WAR', 'نبرد بنچمارک', 'دو غول‌آجر، یک میدان؛ میانگین فریم سه عنوان رقابتی با تنظیمات یکسان', '', '', true),
            [
                /* فاز ۱۰ — طرف‌های نبرد (کالا یا تصویر+عنوان و نشان هر طرف) از
                   «امکانات قالب ← نبرد بنچمارک» می‌آیند؛ گزینه‌های دستی طرفین حذف شدند. */
                [
                    'title' => 'نوع نمایش کارت‌ها',
                    'key' => 'layout',
                    'input-type' => 'select',
                    'class' => 'col-md-4 col-6',
                    'options' => [
                        ['value' => 'bench', 'title' => 'دوئل سه‌ستونه با نشان برتری (پیش‌فرض قالب)'],
                        ['value' => 'plain', 'title' => 'دو کارت سادهٔ کنار هم'],
                    ],
                    'default' => 'bench',
                ],
                [
                    'title' => 'یادداشت به‌روزرسانی',
                    'key' => 'update_note',
                    'input-type' => 'input',
                    'type' => 'text',
                    'default' => 'به‌روزرسانی: هر پنجشنبه',
                    'class' => 'col-md-4 col-6',
                ],
            ]
        ),
    ],

    /* ═══════════ ۳۵ — باند جامعهٔ آرنا ═══════════ */

    'nx35-community' => [
        'title' => 'جامعهٔ آرنا (دیسکورد/توییچ/مسابقات)',
        'image' => 'widgets/nx35-community.jpg',
        'options' => array_merge(
            nx_shared_opts('none'),
            nx_head_opts('JOIN THE ARENA', 'میدان، تیم، جامعه', 'راه‌های پیوستن به میدان؛ هر سه در دو دقیقه', '', '', true),
            [
                /* فاز ۹ — کارت‌های جامعه از «امکانات قالب ← جامعهٔ آرنا» می‌آیند. */
            ]
        ),
    ],

];
