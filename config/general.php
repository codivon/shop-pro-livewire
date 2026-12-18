<?php

return [
    'theme_name' => 'NexusTheme',

    /* فاز ۲۱۴ اصلاحیه ۲ — نسخهٔ تم: با هر انتشار جدید باید افزایش یابد.
       ThemeAssetSync این مقدار را با مُهرِ داخل مارکر .shoplink-copy در public
       مقایسه می‌کند؛ در صورت اختلاف، دارایی‌ها بدون توجه به mtime از نو کپی
       می‌شوند تا «کپیِ کهنه» بعد از هر به‌روزرسانی تم خودکار ترمیم شود. */
    'version' => '1.10.0',

    /* فاز ۴ — شناسهٔ نمایشی قالب در پنل ادمین:
       • asset_path — پیشوند URL دارایی‌های منتشرشدهٔ تم در public (الگوی VitrinTheme)
       • demo — کارت قالب در «فهرست قالب‌های پنل»: نام فارسی، توضیح و تصویر شاخص
         (1200×675، نسبت 16:9 هم‌نسبت با قاب aspect-video کارت پنل)؛ مسیر تصویر
         نسبت به asset_path پس از انتشار دارایی‌ها: themes/NexusTheme/img/theme-preview.jpg */
    'asset_path'    => 'themes/NexusTheme/',
    'mainfest_path' => 'themes/NexusTheme',
    'demo' => [
        'name'        => 'نکسوس',
        'description' => 'قالب فروشگاهی گیمینگ با طراحی تاریک نئون (NEXUS)',
        'image'       => 'img/theme-preview.jpg',
    ],

    'sliderGroups' => [
        'home' => [
            /* فاز ۴ — گروه «اسلایدر هیرو»: ابزارک NX-01 هر اسلایدرِ این گروه را
               به‌صورت یک پنِ کامل هیرو رندر می‌کند (تصویر + عنوان + توضیحات که
               از خود رکورد اسلایدر می‌آیند). با تیک‌زدن این گروه در فرم
               افزودن/ویرایش اسلایدر، «fields» زیر در پنل باز می‌شود و ادمین
               برای همان اسلاید: متن/آدرس/آیکون دو دکمهٔ CTA، سه کارت شناور
               دور تصویر (با آیکون) و چهار آیتم آماری زیر دکمه‌ها را وارد می‌کند.
               مقادیر در ستون JSON «group_settings» رکورد اسلایدر ذخیره می‌شود؛
               هر فیلد خالی = فالبک خودکار به تنظیمات دستی ابزارک NX-01. */
            [
                'group' => 'hero_slider',
                'name' => 'اسلایدر هیرو (ابزارک NX-01)',
                'width' => 1780,
                'height' => 890,
                'count' => 5,
                'size' => '890 * 1780',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
                /* چیدمان فیلدها: 'w' => 'half' دو فیلد کنار هم، 'w' => 'full' ردیف کامل.
                   هر «بخش» (section) جدا می‌شود و زیر هر بخش خط کشیده می‌شود:
                   متن+آیکون دکمه کنار هم، آدرس دکمه ردیف کامل، زیرش خط — و همین
                   الگو برای کارت‌های شناور و آمار. */
                'fields' => [
                    /* — دکمهٔ اصلی — */
                    ['key' => 'btn1_text', 'label' => 'متن دکمهٔ اصلی', 'type' => 'text', 'default' => 'ساخت ریگ تو', 'section' => 'دکمهٔ اصلی', 'w' => 'half'],
                    ['key' => 'btn1_icon', 'label' => 'آیکون دکمهٔ اصلی', 'type' => 'icon', 'default' => 'rocket', 'section' => 'دکمهٔ اصلی', 'w' => 'half'],
                    ['key' => 'btn1_url', 'label' => 'آدرس دکمهٔ اصلی', 'type' => 'url', 'default' => '/search', 'section' => 'دکمهٔ اصلی', 'w' => 'full'],
                    /* — دکمهٔ دوم — */
                    ['key' => 'btn2_text', 'label' => 'متن دکمهٔ دوم', 'type' => 'text', 'default' => 'تماشای شاهکارها', 'section' => 'دکمهٔ دوم', 'w' => 'half'],
                    ['key' => 'btn2_icon', 'label' => 'آیکون دکمهٔ دوم', 'type' => 'icon', 'default' => 'play', 'section' => 'دکمهٔ دوم', 'w' => 'half'],
                    ['key' => 'btn2_url', 'label' => 'آدرس دکمهٔ دوم', 'type' => 'url', 'default' => '/blog', 'section' => 'دکمهٔ دوم', 'w' => 'full'],
                    /* — کارت شناور ۱ — */
                    ['key' => 'float1_icon', 'label' => 'آیکون کارت ۱', 'type' => 'icon', 'default' => 'zap', 'section' => 'کارت شناور ۱', 'w' => 'half'],
                    ['key' => 'float1_title', 'label' => 'عنوان کارت ۱', 'type' => 'text', 'default' => 'پرفروش +۲۸۰', 'section' => 'کارت شناور ۱', 'w' => 'half'],
                    ['key' => 'float1_sub', 'label' => 'توضیح کارت ۱', 'type' => 'text', 'default' => 'محبوب‌ترین ریگ ماه', 'section' => 'کارت شناور ۱', 'w' => 'full'],
                    /* — کارت شناور ۲ — */
                    ['key' => 'float2_icon', 'label' => 'آیکون کارت ۲', 'type' => 'icon', 'default' => 'cpu', 'section' => 'کارت شناور ۲', 'w' => 'half'],
                    ['key' => 'float2_title', 'label' => 'عنوان کارت ۲', 'type' => 'text', 'default' => 'مونتاژ سایت', 'section' => 'کارت شناور ۲', 'w' => 'half'],
                    ['key' => 'float2_sub', 'label' => 'توضیح کارت ۲', 'type' => 'text', 'default' => '۲۴ ساعته', 'section' => 'کارت شناور ۲', 'w' => 'full'],
                    /* — کارت شناور ۳ — */
                    ['key' => 'float3_icon', 'label' => 'آیکون کارت ۳', 'type' => 'icon', 'default' => 'shield', 'section' => 'کارت شناور ۳', 'w' => 'half'],
                    ['key' => 'float3_title', 'label' => 'عنوان کارت ۳', 'type' => 'text', 'default' => 'گارانتی طلایی', 'section' => 'کارت شناور ۳', 'w' => 'half'],
                    ['key' => 'float3_sub', 'label' => 'توضیح کارت ۳', 'type' => 'text', 'default' => '۲۴ ماه گارانتی قطعات', 'section' => 'کارت شناور ۳', 'w' => 'full'],
                    /* — آمار زیر دکمه‌ها (جفت عدد+عنوان کنار هم) — */
                    ['key' => 'stat1_value', 'label' => 'آمار ۱ — عدد', 'type' => 'text', 'default' => '18400', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat1_label', 'label' => 'آمار ۱ — عنوان', 'type' => 'text', 'default' => 'سیستم مونتاژشده', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat2_value', 'label' => 'آمار ۲ — عدد', 'type' => 'text', 'default' => '96', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat2_label', 'label' => 'آمار ۲ — عنوان', 'type' => 'text', 'default' => 'برند رسمی', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat3_value', 'label' => 'آمار ۳ — عدد', 'type' => 'text', 'default' => '24', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat3_label', 'label' => 'آمار ۳ — عنوان', 'type' => 'text', 'default' => 'ساعت تست استرس', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat4_value', 'label' => 'آمار ۴ — عدد', 'type' => 'text', 'default' => '780', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                    ['key' => 'stat4_label', 'label' => 'آمار ۴ — عنوان', 'type' => 'text', 'default' => 'تخصص فنی ثبت‌شده', 'section' => 'آمار زیر دکمه‌ها', 'w' => 'half'],
                ],
                /* گزینه‌های مجاز آیکون — همان اسپرایت i-* قالب NEXSU */
                'iconOptions' => ['monitor', 'fan', 'shield', 'zap', 'cpu', 'gpu-sym', 'trophy', 'rocket', 'play', 'news', 'user', 'wallet'],
            ],
            /* فاز ۶ — گروه «ریگ هفته»: ابزارک NX-06 هر رکورد این گروه را به‌صورت
               یک پنِ کامل «ریگ هفته» رندر می‌کند (تصویر با نقاط داغ + ستون متن).
               از خود رکورد اسلایدر: تصویر / عنوان (با واژهٔ تاکیدی که با |
               جدا یا فیلد title_accent رنگی می‌شود) / توضیح (متن معرفی) /
               motionTitle (نشان بالای عنوان) / لینک (فالبک دکمهٔ اصلی).
               از «شخصی‌سازی گروه»: چیپ‌های مشخصات، قیمت‌ها، دکمه‌ها و سه
               نقطهٔ داغ دور تصویر — همه مالِ همان اسلاید. */
            [
                'group' => 'rig_week_slider',
                'name' => 'ریگ هفته (ابزارک NX-06)',
                'width' => 900,
                'height' => 700,
                'count' => 4,
                'size' => '700 * 900',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
                'fields' => [
                    /* — مشخصات (چیپ‌های زیر عنوان) — */
                    ['key' => 'specs_text', 'label' => 'چیپ‌های مشخصات (هر خط یک مورد)', 'type' => 'textarea', 'default' => "Ryzen 9 9950X3D\nRTX 5080 16GB\n64GB DDR5 6400\n2TB NVMe Gen5", 'section' => 'متن معرفی', 'w' => 'full'],
                    /* — قیمت و نشان — */
                    ['key' => 'old_price', 'label' => 'قیمت قبلی (اختیاری)', 'type' => 'text', 'default' => '۲۱۴,۰۰۰,۰۰۰', 'section' => 'قیمت و نشان', 'w' => 'half'],
                    ['key' => 'price', 'label' => 'قیمت فعلی', 'type' => 'text', 'default' => '۱۹۷,۵۰۰,۰۰۰ تومان', 'section' => 'قیمت و نشان', 'w' => 'half'],
                    ['key' => 'badge_text', 'label' => 'نشان کنار قیمت', 'type' => 'text', 'default' => 'آماده ارسال', 'section' => 'قیمت و نشان', 'w' => 'half'],
                    /* — دکمهٔ اصلی — */
                    ['key' => 'btn1_text', 'label' => 'متن دکمهٔ اصلی', 'type' => 'text', 'default' => 'سفارش ریگ', 'section' => 'دکمهٔ اصلی', 'w' => 'half'],
                    ['key' => 'btn1_icon', 'label' => 'آیکون دکمهٔ اصلی', 'type' => 'icon', 'default' => 'cart', 'section' => 'دکمهٔ اصلی', 'w' => 'half'],
                    ['key' => 'btn1_url', 'label' => 'آدرس دکمهٔ اصلی', 'type' => 'url', 'default' => '/products', 'section' => 'دکمهٔ اصلی', 'w' => 'full'],
                    /* — دکمهٔ دوم — */
                    ['key' => 'btn2_text', 'label' => 'متن دکمهٔ دوم', 'type' => 'text', 'default' => 'تور سه‌بعدی', 'section' => 'دکمهٔ دوم', 'w' => 'half'],
                    ['key' => 'btn2_icon', 'label' => 'آیکون دکمهٔ دوم', 'type' => 'icon', 'default' => 'play', 'section' => 'دکمهٔ دوم', 'w' => 'half'],
                    ['key' => 'btn2_url', 'label' => 'آدرس دکمهٔ دوم', 'type' => 'url', 'default' => '/blog', 'section' => 'دکمهٔ دوم', 'w' => 'full'],
                    /* — نقطهٔ داغ ۱ — */
                    ['key' => 'spot1_top', 'label' => 'نقطهٔ داغ ۱ — موقعیت عمودی ٪', 'type' => 'text', 'default' => '18', 'section' => 'نقطهٔ داغ ۱', 'w' => 'half'],
                    ['key' => 'spot1_start', 'label' => 'نقطهٔ داغ ۱ — موقعیت افقی ٪', 'type' => 'text', 'default' => '16', 'section' => 'نقطهٔ داغ ۱', 'w' => 'half'],
                    ['key' => 'spot1_title', 'label' => 'نقطهٔ داغ ۱ — عنوان', 'type' => 'text', 'default' => 'کارت گرافیک', 'section' => 'نقطهٔ داغ ۱', 'w' => 'full'],
                    ['key' => 'spot1_desc', 'label' => 'نقطهٔ داغ ۱ — توضیح', 'type' => 'text', 'default' => 'Phantom RTX 5080 OC با خنک‌کار سه‌فن', 'section' => 'نقطهٔ داغ ۱', 'w' => 'full'],
                    /* — نقطهٔ داغ ۲ — */
                    ['key' => 'spot2_top', 'label' => 'نقطهٔ داغ ۲ — موقعیت عمودی ٪', 'type' => 'text', 'default' => '46', 'section' => 'نقطهٔ داغ ۲', 'w' => 'half'],
                    ['key' => 'spot2_start', 'label' => 'نقطهٔ داغ ۲ — موقعیت افقی ٪', 'type' => 'text', 'default' => '62', 'section' => 'نقطهٔ داغ ۲', 'w' => 'half'],
                    ['key' => 'spot2_title', 'label' => 'نقطهٔ داغ ۲ — عنوان', 'type' => 'text', 'default' => 'خنک‌کنندهٔ آب', 'section' => 'نقطهٔ داغ ۲', 'w' => 'full'],
                    ['key' => 'spot2_desc', 'label' => 'نقطهٔ داغ ۲ — توضیح', 'type' => 'text', 'default' => 'AIO 360 با پمپ بی‌صدا زیر ۲۲ دسی‌بل', 'section' => 'نقطهٔ داغ ۲', 'w' => 'full'],
                    /* — نقطهٔ داغ ۳ — */
                    ['key' => 'spot3_top', 'label' => 'نقطهٔ داغ ۳ — موقعیت عمودی ٪', 'type' => 'text', 'default' => '74', 'section' => 'نقطهٔ داغ ۳', 'w' => 'half'],
                    ['key' => 'spot3_start', 'label' => 'نقطهٔ داغ ۳ — موقعیت افقی ٪', 'type' => 'text', 'default' => '30', 'section' => 'نقطهٔ داغ ۳', 'w' => 'half'],
                    ['key' => 'spot3_title', 'label' => 'نقطهٔ داغ ۳ — عنوان', 'type' => 'text', 'default' => 'منبع تغذیه', 'section' => 'نقطهٔ داغ ۳', 'w' => 'full'],
                    ['key' => 'spot3_desc', 'label' => 'نقطهٔ داغ ۳ — توضیح', 'type' => 'text', 'default' => '۸۵۰ وات طلایی ماژولار با کابل‌های تاشو', 'section' => 'نقطهٔ داغ ۳', 'w' => 'full'],
                ],
                'iconOptions' => ['cart', 'play', 'monitor', 'cpu', 'gpu-sym', 'zap', 'shield', 'rocket', 'trophy', 'fan', 'wallet', 'user'],
            ],
            [
                'group' => 'main_sliders',
                'name' => 'اسلایدر اصلی',
                'width' => 1780,
                'height' => 890,
                'count' => 5,
                'size' => '890 * 1780',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'fullscreen_slider',
                'name' => 'اسلایدر تمام صفحه',
                'width' => 1600,
                'height' => 600,
                'count' => 2,
                'size' => '600 * 1800',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/laptop.jpg',
                    'themes/NexusTheme/src/resources/assets/img/screen.jpg',
                ],
            ],
            [
                'group' => 'search_sliders',
                'name' => 'اسلایدر جستجو',
                'width' => 518,
                'height' => 189,
                'count' => 2,
                'size' => '518 * 189',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            /* [
                 'group' => 'mobile_sliders',
                 'name'  => 'اسلایدر حالت موبایل',
                 'width' => 658,
                 'height' => 436,
                 'count' => 2,
                 'size'  => '436 * 658',
                 'images'  => [
                     'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                     'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                     'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                     'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                     'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                 ],
             ],*/
            [
                'group' => 'coworker_sliders',
                'name' => 'اسلایدر لوگو همکاران',
                'width' => 100,
                'height' => 100,
                'count' => 6,
                'size' => '100 * 100',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'sevices_sliders',
                'name' => 'اسلایدر خدمات',
                'width' => 60,
                'height' => 60,
                'count' => 5,
                'size' => '60 * 60',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
        ],
        'posts' => [
            /* فاز ۲۲۸ — گروه «اسلایدر هیرو» برای مجله */
            [
                'group' => 'hero_slider',
                'name' => 'اسلایدر هیرو',
                'width' => 1780,
                'height' => 890,
                'count' => 5,
                'size' => '890 * 1780',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/laptop.jpg',
                    'themes/NexusTheme/src/resources/assets/img/screen.jpg',
                ],
            ],
            [
                'group' => 'main_sliders',
                'name' => 'اسلایدر اصلی',
                'width' => 1780,
                'height' => 890,
                'count' => 5,
                'size' => '890 * 1780',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'fullscreen_slider',
                'name' => 'اسلایدر تمام صفحه',
                'width' => 1600,
                'height' => 600,
                'count' => 2,
                'size' => '600 * 1800',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/laptop.jpg',
                    'themes/NexusTheme/src/resources/assets/img/screen.jpg',
                ],
            ],

        ],
        'sellers' => [
            [
                'group' => 'fullscreen_slider',
                'name' => 'اسلایدر تمام صفحه',
                'width' => 1600,
                'height' => 600,
                'count' => 2,
                'size' => '600 * 1800',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/laptop.jpg',
                    'themes/NexusTheme/src/resources/assets/img/screen.jpg',
                ],
            ],
        ],
    ],

    'bannerGroups' => [
        'home' => [
            /* فاز ۲۲۶ — گروه بنرهای کنار اسلایدر اصلی؛ ابزارک «اسلایدر اصلی و
               محصولات شگفت‌انگیز» (main-slider) با گزینهٔ «نمایش دو بنر کناری»
               بنرهای این گروه را کنار اسلایدر می‌چیند. */
            [
                'group' => 'main_slider_banners',
                'name' => 'بنر کنار اسلایدر اصلی (main-slider)',
                'width' => 300,
                'height' => 480,
                'count' => 2,
                'size' => '480 * 300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w04_two_banners',
                'name' => 'دو بنر (W-04)',
                'width' => 820,
                'height' => 300,
                'count' => 2,
                'size' => '300 * 820',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w07_three_banners',
                'name' => 'سه بنر (W-07)',
                'width' => 540,
                'height' => 300,
                'count' => 3,
                'size' => '300 * 540',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            /* فاز ۲۵۶ — گروه بنر ویجت «چهار بنر» (W-91)؛ با تعریف این ردیف،
               گروه به‌صورت خودکار در «گروه‌های نمایش» فرم افزودن/ویرایش بنر
               (theme_banner_groups) ظاهر می‌شود و ادمین می‌تواند بنرهایش را
               به همین گروه متصل کند. */
            [
                'group' => 'w91_four_banners',
                'name' => 'چهار بنر (W-91)',
                'width' => 400,
                'height' => 300,
                'count' => 4,
                'size' => '300 * 400',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w09_sale_wide_banner',
                'name' => 'بنر عریض حراج پایان فصل (W-09)',
                'width' => 1300,
                'height' => 300,
                'count' => 1,
                'size' => '300 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w16_instagram',
                'name' => 'اینستاگرام (W-16)',
                'width' => 220,
                'height' => 170,
                'count' => 6,
                'size' => '170 * 220',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w20_magazine_video_banner',
                'name' => 'بنر ویدیویی مجله (W-20)',
                'width' => 1300,
                'height' => 300,
                'count' => 1,
                'size' => '300 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w24_gift_side_banner',
                'name' => 'بنر کنار ایده‌های کادویی (W-24)',
                'width' => 540,
                'height' => 520,
                'count' => 1,
                'size' => '520 * 540',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w28_wallet_banner',
                'name' => 'کیف پول (W-28)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w29_installment_banner',
                'name' => 'خرید اقساطی (W-29)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w31_daily_fresh_banner',
                'name' => 'تازگی هر روز (W-31)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w35_half_banners',
                'name' => 'بنرهای دونیمه (W-35)',
                'width' => 820,
                'height' => 300,
                'count' => 2,
                'size' => '300 * 820',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w36_season_collections',
                'name' => 'کالکشن‌های فصل (W-36)',
                'width' => 540,
                'height' => 260,
                'count' => 3,
                'size' => '260 * 540',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w43_giftcard_banner',
                'name' => 'گیفت‌کارت (W-43)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w44_warranty_banner',
                'name' => 'گارانتی و ضمانت (W-44)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w45_corporate_buy_banner',
                'name' => 'خرید سازمانی (W-45)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w49_club_banner',
                'name' => 'باشگاه مشتریان (W-49)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w52_flash_sale_banner',
                'name' => 'فلاش سیل (W-52)',
                'width' => 1300,
                'height' => 300,
                'count' => 1,
                'size' => '300 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w58_economy_packs',
                'name' => 'پک‌های اقتصادی (W-58)',
                'width' => 420,
                'height' => 320,
                'count' => 6,
                'size' => '320 * 420',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w60_stock_retrieval_banner',
                'name' => 'استوک‌برد و تحویل (W-60)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w65_buyers_photos',
                'name' => 'عکس خریداران (W-65)',
                'width' => 300,
                'height' => 180,
                'count' => 6,
                'size' => '180 * 300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w73_staggered_discount_banner',
                'name' => 'تخفیف پلکانی (W-73)',
                'width' => 1300,
                'height' => 300,
                'count' => 1,
                'size' => '300 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w76_become_seller_banner',
                'name' => 'فروشنده شوید (W-76)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w83_rent_instead_banner',
                'name' => 'اجاره به‌جای خرید (W-83)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w86_phone_insurance_banner',
                'name' => 'بیمه گوشی (W-86)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w87_corporate_gift_banner',
                'name' => 'گیفت سازمانی (W-87)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
            [
                'group' => 'w88_bulk_buy_banner',
                'name' => 'خرید عمده (W-88)',
                'width' => 1300,
                'height' => 220,
                'count' => 1,
                'size' => '220 * 1300',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
        ],

            'posts' => [
            [
                'group' => 'b20_sidebar_banner',
                'name' => 'بنر سایدبار مجله (B-20)',
                'width' => 320,
                'height' => 280,
                'count' => 1,
                'size' => '280 * 320',
                'images' => [
                    'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
                ],
            ],
        ],

            'sellers'=>[]
    ],

    'bannerGroupsPlace' => [
        [
            'group' => 'index_banners_place1',
            'name' => 'گروه اول',
            'width' => 820,
            'height' => 300,
            'count' => 2,
            'size' => '300 * 820',
            'images' => [
                'themes/NexusTheme/src/resources/assets/img/hero-rig.jpg',
            ],
        ],
        [
            'group' => 'index_banners_place2',
            'name' => 'گروه دوم',
            'width' => 820,
            'height' => 300,
            'count' => 4,
            'size' => '300 * 820'
        ],
        [
            'group' => 'index_banners_place3',
            'name' => 'گروه سوم',
            'width' => 856,
            'height' => 428,
            'count' => 2,
            'size' => '428 * 856'
        ],
        [
            'group' => 'index_banners_place4',
            'name' => 'گروه چهارم',
            'width' => 856,
            'height' => 428,
            'count' => 4,
            'size' => '428 * 856'
        ],
    ],

    'slider_sections' => [
        [
            'name' => 'صفحه اصلی',
            'key' => 'home',
        ],
        [
            'name' => 'صفحه اصلی مقالات',
            'key' => 'posts',
        ],
        [
            'name' => 'صفحه اصلی فروشندگان',
            'key' => 'sellers',
        ],
    ],
    'banner_sections' => [
        [
            'name' => 'صفحه اصلی',
            'key' => 'home',
        ],
        [
            'name' => 'صفحه اصلی مقالات',
            'key' => 'posts',
        ],
    ],


    'imageSizes' => [
        'productCategoryImage' => '500 * 500',
        'CategoryImage' => '500 * 500',
        'postImage' => '300 * 400',
        'productGalleryImage' => '720 * 1280',
        'productImage' => '600 * 600',
        'logo' => '36 * 128',
        'icon' => '32 * 32',
    ],

    'linkGroups' => [
        [
            'name' => 'گروه اول',
            'key' => 1,
        ],
        [
            'name' => 'گروه دوم',
            'key' => 2,
        ],
        [
            'name' => 'گروه سوم',
            'key' => 3,
        ],
    ],

    'errors' => [
        '404' => 'front::errors.404'
    ],

    'pages' => [
        'login' => 'front::auth.login',
        'register' => 'front::auth.register',
        'forgot-password' => 'front::auth.forgot-password',
        'login-with-code' => 'front::auth.login-with-code',
        'one-time-login' => 'front::auth.one-time-login',
    ],

    'routes' => [
        'verify' => 'front.verify.showVerify',
        'change-password' => 'front.user.force-change-password',
        'change-password-routes' => ['front.user.force-change-password', 'front.user.force-update-password'],
    ],

    'exceptVerifyCsrfToken' => [
        'orders/payment/callback/*',
        'wallet/payment/callback/*',
        // callback اسنپ‌پی از خود پکیج DigiPay مستثنی می‌شود (withoutMiddleware روی مسیر)؛
        // این آرایه در هیچ‌جای کد مصرف نمی‌شود، پس مسیر POST از اینجا مستثنی نمی‌شد (419 می‌گرفت)
    ],

    /* فاز ۴ — کلیدهای تکراری asset_path/mainfest_path/demo که از الگوی
       VitrinTheme در انتهای همین فایل باقی مانده بودند حذف شدند؛ تعریف رسمی
       آن‌ها بالای فایل (کنار version) است — کلید تکراری PHP، مقدار قبلی را
       بازنویسی می‌کرد و کارت قالب در پنل «ویترین» نشان می‌داد. */

    'socials' => [
        [
            'name' => 'تلگرام',
            'key' => 'social_telegram',
            'icon' => 'fa fa-telegram',
        ],
        [
            'name' => 'اینستاگرام',
            'key' => 'social_instagram',
            'icon' => 'feather icon-instagram',
        ],
        [
            'name' => 'واتساپ',
            'key' => 'social_whatsapp',
            'icon' => 'fa fa-whatsapp',
        ],
    ],

    'settings' => [
        'fields' => [
            /* فاز ۲۰۸ — بخش اختصاصی قالب: تنظیمات ظاهری (پالت‌های رنگی).
               input-type=custom ⇒ در پنل بدون قاب عمومی و با سربرگ و طراحی
               خودش رندر می‌شود (پشتیبانی generic در ویو settings پنل اضافه شد)
               و ذخیره هم مستقل داخل کامپوننت خودش انجام می‌شود
               (option «nexus_appearance» — کلید در هستهٔ پلتفرم ثبت شده و مستقل از زبان است). */
            [
                'input-type' => 'linebreak',
                'title'      => 'ظاهر و رنگ‌بندی',
            ],
            [
                'title'      => 'ظاهر و رنگ‌بندی',
                'key'        => 'nexus_appearance_ui',
                'input-type' => 'custom',
                'view'       => 'front::admin.appearance',
            ],
            /* پایان بخش اختصاصی — با linebreak بعدی، فیلدهای عمومی بخش خودشان را می‌گیرند */

            /* فاز ۲۳۷ — نوار بالای هدر کاملاً داینامیک شد: به‌جای فیلدهای ثابت،
               سازندهٔ ردیف‌ها (عنوان + آیکون + لینک + سمت) با پیکر آیکون؛
               ذخیره در option «nexus_hstrip_items» توسط کامپوننت مستقل. */
            [
                'input-type' => 'linebreak',
                'title'      => 'نوار بالای هدر (Hstrip)',
            ],
            [
                'title' => 'نمایش نوار بالای هدر',
                'key' => 'nexus_hstrip_status',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no',  'title' => 'خیر'],
                ],
                'attributes' => 'required'
            ],
            [
                'title'      => 'سازندهٔ ردیف‌های نوار',
                'key'        => 'nexus_hstrip_builder_ui',
                'input-type' => 'custom',
                'view'       => 'front::admin.hstrip',
            ],

            /* فاز ۲۳۷ — فوتر: نوار اعتماد (trust-strip) به ابزارک مستقل (W-89)
               تبدیل شد؛ کلید زیر فقط «نمایش آن در خود فوتر» را کنترل می‌کند. */
            [
                'input-type' => 'linebreak',
                'title'      => 'فوتر',
            ],
            [
                'title' => 'نمایش نوار اعتماد در فوتر',
                'key' => 'nexus_footer_trust_status',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no',  'title' => 'خیر'],
                ],
                'attributes' => 'required'
            ],

            [
                'input-type' => 'linebreak',
                'html' => '<hr>'
            ],
            [
                'input-type' => 'linebreak',
                'html' => '<hr>'
            ],

            [
                'input-type' => 'linebreak',
                'title'      => 'تنظیمات عمومی',
            ],
            /*[
                'title'      => 'رنگ بندی قالب',
                'key'        => 'dt_theme_color',
                'input-type' => 'select',
                'class'      => 'col-md-4 col-6',
                'options'    => [
                    [
                        'value' => 'default',
                        'title' => 'پیش فرض'
                    ],
                    [
                        'value' => 'amber-color',
                        'title' => 'کهربایی'
                    ],
                    [
                        'value' => 'blue-color',
                        'title' => 'آبی'
                    ],
                    [
                        'value' => 'blue-grey-color',
                        'title' => 'آبی خاکستری'
                    ],
                    [
                        'value' => 'brown-color',
                        'title' => 'قهوه ای'
                    ],
                    [
                        'value' => 'cyan-color',
                        'title' => 'فیروزه ای'
                    ],
                    [
                        'value' => 'green-color',
                        'title' => 'سبز'
                    ],
                    [
                        'value' => 'indigo-color',
                        'title' => 'نیلی'
                    ],
                    [
                        'value' => 'lime-color',
                        'title' => 'لیمویی'
                    ],
                    [
                        'value' => 'orange-color',
                        'title' => 'نارنجی'
                    ],
                    [
                        'value' => 'purple-color',
                        'title' => 'بنفش'
                    ],
                    [
                        'value' => 'red-color',
                        'title' => 'قرمز'
                    ],
                    [
                        'value' => 'teal-color',
                        'title' => 'سبز پر رنگ'
                    ],
                ],
                'attributes' => 'required'
            ],*/
            [
                'title' => 'نمایش نمودار قیمت محصول',
                'key' => 'dt_show_price_change_chart',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => 'yes',
                        'title' => 'بله'
                    ],
                    [
                        'value' => 'no',
                        'title' => 'خیر'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'نمایش اشتراک گذاری محصول',
                'key' => 'show_product_share_links',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => '1',
                        'title' => 'بله'
                    ],
                    [
                        'value' => '0',
                        'title' => 'خیر'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'متن توضیحات نظرات محصول',
                'key' => 'dt_product_reviews_description',
                'input-type' => 'inline-editor',
                'class' => 'col-md-7',
            ],
            [
                'input-type' => 'linebreak',
                'html' => '<hr>'
            ],
            [
                'title' => 'نوع پاپ آپ صفحه اصلی',
                'key' => 'dt_index_popup_type',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => 'none',
                        'title' => 'هیچکدام'
                    ],
                    [
                        'value' => 'image',
                        'title' => 'تصویر'
                    ],
                    [
                        'value' => 'text',
                        'title' => 'متن'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'تصویر پاپ آپ',
                'key' => 'dt_index_popup_image',
                'input-type' => 'file',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'تصویر پاپ آپ مخصوص موبایل',
                'key' => 'dt_index_popup_image_mobile',
                'input-type' => 'file',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک تصویر',
                'key' => 'dt_index_popup_link',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'متن پاپ آپ',
                'key' => 'dt_index_popup_text',
                'input-type' => 'inline-editor',
                'class' => 'col-md-7',
            ],
            [
                'input-type' => 'linebreak',
                'html' => '<hr>'
            ],
            [
                'title' => 'نمایش فرم تماس در صفحه تماس باما',
                'key' => 'dt_show_form_in_contact',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => 'yes',
                        'title' => 'بله'
                    ],
                    [
                        'value' => 'no',
                        'title' => 'خیر'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'نمایش نقشه در صفحه تماس باما',
                'key' => 'dt_show_map_in_contact',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => 'yes',
                        'title' => 'بله'
                    ],
                    [
                        'value' => 'no',
                        'title' => 'خیر'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'متن توضیحات صفحه تماس باما بالای صفحه',
                'key' => 'dt_show_contact_top_description',
                'input-type' => 'inline-editor',
                'class' => 'col-md-12',
            ],
            [
                'title' => 'نمایش متن توضیحات صفحه تماس باما قسمت پایین',
                'key' => 'dt_show_contact_bottom_description',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    [
                        'value' => 'yes',
                        'title' => 'بله'
                    ],
                    [
                        'value' => 'no',
                        'title' => 'خیر'
                    ]
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'متن توضیحات صفحه تماس باما قسمت پایین',
                'key' => 'dt_contact_bottom_description',
                'input-type' => 'inline-editor',
                'class' => 'col-md-12',
            ],
            // تنظیمات هشدار کاهش قیمت و پیش‌فروش به صفحه «تنظیمات دیگر» سایت منتقل شد
            // (این قابلیت‌ها متعلق به خود سایت هستند نه قالب — کلیدها همان optionهای سراسری‌اند:
            // dt_price_alert_status / dt_price_alert_button_text / dt_price_alert_button_icon /
            // dt_pre_order_status / dt_pre_order_button_text / dt_pre_order_badge_text)
        ],
        'rules' => [
            'dt_show_price_change_chart' => 'required|in:yes,no'
        ]
    ],

    'links' => [
        public_path('themes/NexusTheme') => base_path('themes/NexusTheme/src/resources/assets'),
    ],

    'home-widgets' => require __DIR__ . '/../config/HomeWidgets.php',
    'posts-widgets' => require __DIR__ . '/../config/PostsWidgets.php',

    'cache-forget' => [
        'categories' => [
            'front.productcats',
            'front.index.categories',
            'front.category.map'
        ],
        'products' => [
            'front.user_layout.random_products'
        ],
        'posts' => [
            'front.blog.latest_posts'
        ],
        'sliders' => [],
        'banners' => []
    ]
];
