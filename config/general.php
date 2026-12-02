<?php

return [
    'theme_name' => 'VitrinTheme',

    /* فاز ۲۱۴ اصلاحیه ۲ — نسخهٔ تم: با هر انتشار جدید باید افزایش یابد.
       ThemeAssetSync این مقدار را با مُهرِ داخل مارکر .shoplink-copy در public
       مقایسه می‌کند؛ در صورت اختلاف، دارایی‌ها بدون توجه به mtime از نو کپی
       می‌شوند تا «کپیِ کهنه» بعد از هر به‌روزرسانی تم خودکار ترمیم شود. */
    'version' => '1.11.0',

    'sliderGroups' => [
        'home' => [
            /* فاز ۲۲۸ — گروه «اسلایدر هیرو»: اسلایدهای متنی/تبلیغاتی ابزارک
               W-01 (اسلایدر هیرو) — مثل اسلایدر اصلی است ولی محتوای آن در
               ابزارک هیرو با عنوان/توضیحات/دکمه نمایش داده می‌شود. */
            [
                'group' => 'hero_slider',
                'name' => 'اسلایدر هیرو',
                'width' => 1780,
                'height' => 890,
                'count' => 5,
                'size' => '890 * 1780',
                'images' => [
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/hero1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/home.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0565cc02f3f.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0724a0b232f.jpg',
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
                     'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                     'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                     'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                     'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                     'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/laptop.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/gaming.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/watch.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/audio.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/kitchen.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/news.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/guide.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/review.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/video.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/ai.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/news.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/hero1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/home.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/hero1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/home.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/blog/hero1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/blog/home.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0565cc02f3f.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0565cc02f3f.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0b1870e63a1.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b007226b37a3.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b04b15dcdb1d.jpg',
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b0565cc02f3f.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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
                    'themes/VitrinTheme/src/resources/assets/img/products/products-6b07237717520.jpg',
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
                'themes/VitrinTheme/src/resources/assets/img/products/products-6aff5de9e1f31.jpg',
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

    'asset_path' => 'themes/VitrinTheme/',
    'mainfest_path' => 'themes/VitrinTheme',
    'demo' => [
        'image' => 'img/logo.png',
        'name' => 'ویترین',
        'description' => 'قالب فروشگاهی و مجله‌ای ویترین (VITRIN)'
    ],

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
               (option «vitrin_appearance» — کلید در هستهٔ پلتفرم ثبت شده و مستقل از زبان است). */
            [
                'input-type' => 'linebreak',
                'title'      => 'ظاهر و رنگ‌بندی',
            ],
            [
                'title'      => 'ظاهر و رنگ‌بندی',
                'key'        => 'vitrin_appearance_ui',
                'input-type' => 'custom',
                'view'       => 'front::admin.appearance',
            ],
            /* پایان بخش اختصاصی — با linebreak بعدی، فیلدهای عمومی بخش خودشان را می‌گیرند */

            /* فاز ۲۳۵ — نوار بالای هدر (.hstrip) داینامیک:
               عنوان/لینک چهار آیتم سمت راست، شمارهٔ تماس، متن و لینک پیام
               سمت چپ + کلید خاموش/روشن کل نوار. خالی بودن هر فیلد یعنی
               مقدار پیش‌فرض هوشمند قالب (همان لینک‌های واقعی فروشگاه). */
            [
                'input-type' => 'linebreak',
                'title'      => 'نوار بالای هدر (Hstrip)',
            ],
            [
                'title' => 'نمایش نوار بالای هدر',
                'key' => 'vitrin_hstrip_status',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no',  'title' => 'خیر'],
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'لینک ۱ — عنوان',
                'key' => 'vitrin_hstrip_link1_title',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۱ — آدرس',
                'key' => 'vitrin_hstrip_link1_url',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۲ — عنوان',
                'key' => 'vitrin_hstrip_link2_title',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۲ — آدرس',
                'key' => 'vitrin_hstrip_link2_url',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۳ — عنوان',
                'key' => 'vitrin_hstrip_link3_title',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۳ — آدرس',
                'key' => 'vitrin_hstrip_link3_url',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۴ — عنوان',
                'key' => 'vitrin_hstrip_link4_title',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک ۴ — آدرس',
                'key' => 'vitrin_hstrip_link4_url',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'شماره تماس پشتیبانی (خالی = شمارهٔ اطلاعات تماس سایت)',
                'key' => 'vitrin_hstrip_phone',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'نمایش پیام ارسال (سمت چپ نوار)',
                'key' => 'vitrin_hstrip_note_status',
                'input-type' => 'select',
                'class' => 'col-md-3 col-6',
                'options' => [
                    ['value' => 'yes', 'title' => 'بله'],
                    ['value' => 'no',  'title' => 'خیر'],
                ],
                'attributes' => 'required'
            ],
            [
                'title' => 'متن پیام ارسال',
                'key' => 'vitrin_hstrip_note_title',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
            ],
            [
                'title' => 'لینک پیام ارسال',
                'key' => 'vitrin_hstrip_note_url',
                'input-type' => 'input',
                'type' => 'text',
                'class' => 'col-md-3 col-6',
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
        public_path('themes/VitrinTheme') => base_path('themes/VitrinTheme/src/resources/assets'),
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
