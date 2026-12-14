{{-- ============================================================
     VITRIN Theme — هدر فروشگاه (hstrip + hmain + hnav + مگامنو)
     مگامنو با دیتای واقعی دسته‌ها (window.VITRIN_MEGA) در theme.js ساخته می‌شود
     فاز ۲۳۵ — نوار بالای هدر (.hstrip) بیرون از <header> رندر می‌شود تا
     position:sticky آن در کل طول صفحه کار کند (ثابت‌ماندن در دکستاپ و موبایل)
     ============================================================ --}}

@php
    /* ---- دیتای کاربر و سبد ---- */
    $vitUser = auth('web')->user();
    $vitCartCount = 0;
    try {
        $vitCartCount = $cart ? $cart->products()->count() : 0;
    } catch (\Throwable $vitCartError) {
        $vitCartCount = 0;
    }

    /* ---- اطلاع‌رسانی‌های خوانده‌نشده ---- */
    $vitUnread = 0;
    if ($vitUser && method_exists($vitUser, 'unreadNotifications')) {
        try { $vitUnread = $vitUser->unreadNotifications->count(); } catch (\Throwable $e) { $vitUnread = 0; }
    }

    $vitSiteTitle = option('info_site_title', 'اوپاشاپ');
    $vitSupportTel = trim((string) option('info_support_phone', '')) ?: trim((string) option('info_tel', ''));
    $vitLogo = trim((string) option('info_logo', ''));
    /* فاز ۲۹۲ — لوگوی دارک‌مود: در تم تیره «info_logo_dark» نمایش داده می‌شود
       (تنظیمات پنل → اطلاعات → لوگوی حالت دارک). اگر آپلود نشده باشد همان
       لوگوی روشن در هر دو تم استفاده می‌شود. */
    $vitLogoDark = trim((string) option('info_logo_dark', ''));

    /* فاز ۲۳۷ — نوار بالای هدر کاملاً داینامیک: ردیف‌های دلخواه (عنوان +
       آیکون + لینک + سمت) از سازندهٔ پنل (option «vitrin_hstrip_items» به‌صورت
       JSON؛ ذخیره توسط کامپوننت vitrin-hstrip-settings). خالی بودن = همان
       پیش‌فرض هوشمند قبلی. آیکون‌ها با همان قرارداد منوها رندر می‌شوند
       (اسپرایت تم #i-* / lucide / material / font-awesome). کل نوار هم با
       «vitrin_hstrip_status» خاموش/روشن می‌شود. */
    $vitHstripOn = option('vitrin_hstrip_status', 'yes') !== 'no';

    $vitHstripDefaults = function () use ($vitSiteTitle, $vitSupportTel, $vitUser) {
        $items = [
            ['title' => 'فروشنده شوید',   'url' => (string) route('front.showStore'), 'icon' => '#i-store',  'side' => 'start'],
            ['title' => 'پیگیری سفارش',   'url' => (string) ($vitUser ? route('front.orders.index') : route('front.user.profile')), 'icon' => '#i-package', 'side' => 'start'],
            ['title' => 'سوالات متداول',  'url' => (string) url('pages/faq'), 'icon' => '#i-help', 'side' => 'start'],
            ['title' => 'مجله ' . $vitSiteTitle, 'url' => (string) route('front.blog.index'), 'icon' => '#i-news', 'side' => 'start'],
        ];
        if (trim($vitSupportTel) !== '') {
            $items[] = ['title' => vitrin_fa_num($vitSupportTel), 'url' => 'tel:' . preg_replace('/\s+/', '', $vitSupportTel), 'icon' => '#i-headset', 'side' => 'end'];
        }
        $items[] = ['title' => 'ارسال به سراسر ایران', 'url' => (string) route('front.contact.index'), 'icon' => '#i-truck', 'side' => 'end'];
        return $items;
    };

    $vitHstripItems = [];
    try {
        $vitHstripRaw = trim((string) option('vitrin_hstrip_items', ''));
        if ($vitHstripRaw !== '') {
            $vitHstripDecoded = json_decode($vitHstripRaw, true, 512, JSON_THROW_ON_ERROR);
            if (is_array($vitHstripDecoded)) {
                foreach ($vitHstripDecoded as $vitRow) {
                    if (! is_array($vitRow)) {
                        continue;
                    }
                    $vitT = trim((string) ($vitRow['title'] ?? ''));
                    $vitU = trim((string) ($vitRow['url'] ?? ''));
                    if ($vitT === '' || $vitU === '') {
                        continue;
                    }
                    $vitHstripItems[] = [
                        'title' => $vitT,
                        'url'   => $vitU,
                        'icon'  => trim((string) ($vitRow['icon'] ?? '')),
                        'side'  => (($vitRow['side'] ?? 'start') === 'end') ? 'end' : 'start',
                    ];
                }
            }
        }
    } catch (\Throwable $vitHstripError) {
        $vitHstripItems = [];
    }
    if (count($vitHstripItems) === 0) {
        $vitHstripItems = $vitHstripDefaults();
    }

    $vitHstripStart = array_values(array_filter($vitHstripItems, fn ($vitRow) => $vitRow['side'] === 'start'));
    $vitHstripEnd   = array_values(array_filter($vitHstripItems, fn ($vitRow) => $vitRow['side'] === 'end'));

    /* ---- دیتای مگامنو از درخت دسته‌های واقعی فروشگاه ---- */
    $vitMega = [];
    foreach ($productcats as $vitCat) {
        $vitCols = [];
        foreach (front_category_children($vitCat) as $vitChild) {
            $vitItems = [];
            foreach (front_category_children($vitChild) as $vitSub) {
                $vitItems[] = ['t' => $vitSub->title, 'href' => $vitSub->link];
            }
            if (empty($vitItems)) {
                $vitItems = [['t' => 'همه محصولات ' . $vitChild->title, 'href' => $vitChild->link]];
            }
            $vitCols[] = ['t' => $vitChild->title, 'href' => $vitChild->link, 'items' => $vitItems];
        }
        if (empty($vitCols)) {
            $vitCols = [['t' => $vitCat->title, 'href' => $vitCat->link, 'items' => [['t' => 'همه محصولات ' . $vitCat->title, 'href' => $vitCat->link]]]];
        }

        $vitMega[] = [
            't'      => $vitCat->title,
            'icon'   => vitrin_cat_icon($vitCat->icon ?? ''),
            'href'   => $vitCat->link,
            'cols'   => $vitCols,
            'hot'    => [],
            'banner' => null,
        ];
    }

    /* ---- ناوبری موبایل ---- */
    $vitCartBadge = $vitCartCount > 0 ? vitrin_fa_num($vitCartCount) : '';
    $vitRouteName = request()->route() ? request()->route()->getName() : '';

    /* فاز ۲۳۳ — منوی داینامیک هدر از مدیریت منوها (جدول menus)
       با فیلتر دفاعی published و مرتب‌سازی ordering */
    $vitNavMenus = vitrin_menu_top($menus ?? []);

    /* ---- فاز ۲۲۹ — دیتای منوی کشویی موبایل (mdrawer) ---- */
    $vitDrawerUser = $vitUser;

    $vitActive = match (true) {
        $vitRouteName === 'front.index' => 'home',
        str_starts_with($vitRouteName, 'front.products') || str_starts_with($vitRouteName, 'front.categories') => 'category',
        str_starts_with($vitRouteName, 'front.blog') || str_starts_with($vitRouteName, 'front.articles') => 'blog',
        str_starts_with($vitRouteName, 'front.cart') => 'cart',
        str_starts_with($vitRouteName, 'front.user') || str_starts_with($vitRouteName, 'front.orders')
            || str_starts_with($vitRouteName, 'front.wallet') || str_starts_with($vitRouteName, 'front.favorites')
            || str_starts_with($vitRouteName, 'front.tickets') || str_starts_with($vitRouteName, 'front.addresses') => 'profile',
        default => '',
    };

    $vitNav = [
        'active' => $vitActive,
        'items'  => [
            ['id' => 'home',     'href' => route('front.index'),           'icon' => 'home',  'label' => 'خانه'],
            ['id' => 'category', 'href' => route('front.products.index'),  'icon' => 'grid',  'label' => 'دسته‌بندی'],
            ['id' => 'cart',     'href' => route('front.cart'),            'icon' => 'cart',  'label' => 'سبد خرید', 'fab' => true, 'badge' => $vitCartBadge],
            ['id' => 'blog',     'href' => route('front.blog.index'),      'icon' => 'news',  'label' => 'مجله'],
            ['id' => 'profile',  'href' => $vitUser ? route('front.user.profile') : route('login'), 'icon' => 'user', 'label' => 'پروفایل'],
        ],
    ];
@endphp

{{-- ============================================================
     فاز ۲۳۵ — نوار بالای هدر (sticky؛ محتوای داینامیک از تنظیمات قالب)
     ============================================================ --}}
@if($vitHstripOn)
<div class="hstrip">
    <div class="wrap-w">
        <div class="row g14">
            @foreach($vitHstripStart as $vitIndex => $vitLink)
                @if($vitIndex > 0)<span class="vsep"></span>@endif
                <a href="{{ $vitLink['url'] }}" @if(str_starts_with($vitLink['url'], 'tel:')) dir="ltr" @endif>{!! $vitLink['icon'] !== '' ? vitrin_menu_icon_html($vitLink['icon'], 'ic14') : '' !!} {{ $vitLink['title'] }}</a>
            @endforeach
        </div>
        <div class="row g14">
            @foreach($vitHstripEnd as $vitIndex => $vitLink)
                @if($vitIndex > 0)<span class="vsep"></span>@endif
                <a href="{{ $vitLink['url'] }}" @if(str_starts_with($vitLink['url'], 'tel:')) dir="ltr" @endif>{!! $vitLink['icon'] !== '' ? vitrin_menu_icon_html($vitLink['icon'], 'ic14') : '' !!} {{ $vitLink['title'] }}</a>
            @endforeach
        </div>
    </div>
</div>
@endif

<header>
    {{-- بخش اصلی هدر: لوگو + جستجو + اکشن‌ها --}}
    <div class="hmain">
        <div class="wrap-w">
            {{-- فاز ۲۲۹ — دکمهٔ منوی کشویی موبایل (فقط ≤ ۸۲۰px دیده می‌شود) --}}
            <button class="hburger" type="button" aria-label="باز کردن منو" aria-controls="vit-mdrawer" aria-expanded="false">
                <svg class="ic ic20"><use href="#i-menu"/></svg>
            </button>
            <a class="brandlogo{{ $vitLogoDark ? ' vit-has-darklogo' : '' }}" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                @if($vitLogo)
                    {{-- فاز ۲۸۵ — لوگو پاسخگو تا ۳۰۰px (نمایش ≈۴۴px + رتینا) —
                         قبلاً فایل اصلی تا ۲۰۰۷px (۱۱۳KB) بارگیری می‌شد؛
                         width/height = ابعاد واقعی فایل (کش‌شده) + width:auto CSS
                         ⇒ نسبت درست قبل از لود، بدون له‌شدگی و بدون CLS
                         فاز ۲۹۲ — رندر دوتایی لوگو: نسخهٔ روشن در دارک‌مود و
                         نسخهٔ تیره (info_logo_dark) در تم روشن با CSS مخفی می‌شوند
                         ⇒ جابه‌جایی بی‌درنگ با کلید تغییر تم، بدون JS --}}
                    @php
                        $vitLogoDim = vitrin_img_dim($vitLogo);
                        $vitLogoDarkDim = $vitLogoDark ? vitrin_img_dim($vitLogoDark) : null;
                    @endphp
                    <img class="vit-logo-light" src="{{ vitrin_img($vitLogo, 300, 300) }}"
                         width="{{ $vitLogoDim[0] ?? 300 }}" height="{{ $vitLogoDim[1] ?? 120 }}"
                         alt="{{ $vitSiteTitle }}" style="width:auto;max-height:44px">
                    @if($vitLogoDark)
                        <img class="vit-logo-dark" src="{{ vitrin_img($vitLogoDark, 300, 300) }}"
                             width="{{ $vitLogoDarkDim[0] ?? 300 }}" height="{{ $vitLogoDarkDim[1] ?? 120 }}"
                             alt="{{ $vitSiteTitle }}" style="width:auto;max-height:44px">
                    @endif
                @else
                    <span class="mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                    </span>
                    <span><span class="t1">{{ $vitSiteTitle }}</span><span class="t2">{{ $vitSiteTitle }}</span></span>
                @endif
            </a>
            <div class="hsearch">
                {{-- فرم واقعی جستجو؛ theme.js با کلیک اورلی جستجوی زنده را باز می‌کند
                     فاز ۲۳۵ — آیکون‌های صدا (mic) و دوربین (camera) حذف شدند --}}
                <form class="box" action="{{ route('front.products.index') }}" method="GET" role="search">
                    <svg class="ic ic20 sub"><use href="#i-search"/></svg>
                    <input type="text" name="q" placeholder="جستجو در محصولات..." autocomplete="off" aria-label="جستجو در فروشگاه">
                </form>
            </div>
            <div class="hacts">
                @if($vitUser)
                    <a class="hbell" href="{{ route('front.notifications.index') }}" aria-label="اعلان‌ها" style="{{ $vitUnread ? '' : 'opacity:.85' }}">
                        <svg class="ic ic20"><use href="#i-bell"/></svg>
                        @if($vitUnread)<span class="cnt">{{ vitrin_fa_num($vitUnread) }}</span>@endif
                    </a>
                    <a class="hlogin" href="{{ route('front.user.profile') }}"><svg class="ic ic18"><use href="#i-user"/></svg> {{ $vitUser->full_name ?? $vitUser->username ?? 'حساب من' }}</a>
                @else
                    <a class="hlogin" href="{{ route('login') }}"><svg class="ic ic18"><use href="#i-user"/></svg> ورود | ثبت‌نام</a>
                @endif
                <a class="hcart" href="{{ route('front.cart') }}" aria-label="سبد خرید">
                    <svg class="ic ic20 red"><use href="#i-cart"/></svg>
                    @if($vitCartCount)<span class="cnt">{{ vitrin_fa_num($vitCartCount) }}</span>@endif
                </a>
            </div>
        </div>
    </div>

    {{-- نوار ناوبری + مگامنو --}}
    <div class="hnav">
        <div class="wrap-w">
            {{-- مگامنوی اصلی دسته‌بندی کالاها — محتوا با دیتای واقعی توسط theme.js ساخته می‌شود --}}
            <div class="cat-menu">
                <button class="catbtn" type="button"><svg class="ic ic18"><use href="#i-grid"/></svg> دسته‌بندی کالاها <svg class="ic ic14"><use href="#i-chevd"/></svg></button>
                <div class="mega"></div>
            </div>
            <span class="vsep"></span>

            {{-- فاز ۲۳۳ — منوی داینامیک هدر از مدیریت منوهای پنل (جدول menus)؛
                 آیکون‌ها از Lucide / Material Icons / Font Awesome / MDI پشتیبانی می‌کنند --}}
            @forelse($vitNavMenus as $vitNavItem)
                @php $vitNavKids = vitrin_menu_children($vitNavItem); @endphp
                <div class="vit-item{{ $vitNavKids->isNotEmpty() ? ' has-sub' : '' }}">
                    <a class="link" href="{{ vitrin_menu_url($vitNavItem) }}"{!! vitrin_menu_target($vitNavItem) !!}>
                        {!! vitrin_menu_icon_html($vitNavItem->icon ?? null, 'ic16') !!}
                        {{ $vitNavItem->title }}
                        @if($vitNavKids->isNotEmpty())<svg class="ic ic12 vit-chev"><use href="#i-chevd"/></svg>@endif
                    </a>
                    @if($vitNavKids->isNotEmpty())
                        <div class="vit-sub">
                            @foreach($vitNavKids as $vitKid)
                                <a href="{{ vitrin_menu_url($vitKid) }}"{!! vitrin_menu_target($vitKid) !!}>
                                    {!! vitrin_menu_icon_html($vitKid->icon ?? null, 'ic16') !!}
                                    <span>{{ $vitKid->title }}</span>
                                </a>
                                @php $vitGrandKids = vitrin_menu_children($vitKid); @endphp
                                @foreach($vitGrandKids as $vitGrand)
                                    <a class="is-deep" href="{{ vitrin_menu_url($vitGrand) }}"{!! vitrin_menu_target($vitGrand) !!}>
                                        {!! vitrin_menu_icon_html($vitGrand->icon ?? null, 'ic14') !!}
                                        <span>{{ $vitGrand->title }}</span>
                                    </a>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                {{-- فال‌بک — اگر هنوز منویی در پنل ثبت نشده باشد، همان لینک‌های پیش‌فرض قبلی --}}
                <a class="link orange" href="{{ route('front.products.specials') }}"><svg class="ic ic16"><use href="#i-flame"/></svg> شگفت‌انگیز</a>
                <a class="link" href="{{ route('front.products.discount') }}"><svg class="ic ic16 gold"><use href="#i-percent"/></svg> تخفیف‌ها و پیشنهادها</a>
                <a class="link" href="{{ route('front.products.index') }}">جدیدترین‌ها</a>
                <a class="link" href="{{ route('front.products.index', ['sort_field' => 'sale']) }}">پرفروش‌ترین‌ها</a>
            @endforelse

            <a class="link ms-auto green" href="{{ route('front.contact.index') }}"><svg class="ic ic16"><use href="#i-headset"/></svg> پشتیبانی ۲۴/۷</a>
        </div>
    </div>
</header>

{{-- ============================================================
    فاز ۲۲۹ — منوی کشویی مدرن موبایل (mdrawer)
    کارت حساب + میان‌برهای فروشگاه + دسته‌بندی‌های آکاردئونی
    (دیتای واقعی درخت دسته‌ها) + لینک‌های بیشتر + پانوشت پشتیبانی
    ============================================================ --}}
<div class="mdrawer-ov" id="vit-mdrawer" aria-hidden="true">
    <aside class="mdrawer" role="dialog" aria-modal="true" aria-label="منوی اصلی">
        <div class="md-head">
            <div class="row between">
                <span class="md-brand">
                    <span class="mark"><svg class="ic ic20"><use href="#i-basket"/></svg></span>
                    {{ $vitSiteTitle }}
                </span>
                <button class="md-x" type="button" aria-label="بستن منو">
                    <svg class="ic ic20"><use href="#i-x"/></svg>
                </button>
            </div>
        </div>

        <div class="md-body">
            {{-- کارت حساب کاربری --}}
            @if($vitDrawerUser)
                <a class="md-account" href="{{ route('front.user.profile') }}">
                    <span class="md-av">
                        @if($vitDrawerUser->image_url)
                            <img src="{{ $vitDrawerUser->image_url }}" alt="{{ $vitDrawerUser->full_name ?? $vitDrawerUser->username ?? 'حساب من' }}">
                        @else
                            <svg class="ic ic22"><use href="#i-user"/></svg>
                        @endif
                    </span>
                    <span>
                        <b>{{ $vitDrawerUser->full_name ?? $vitDrawerUser->username ?? 'حساب من' }}</b>
                        <small>حساب کاربری من • پروفایل و سفارش‌ها</small>
                    </span>
                    <svg class="ic ic16 chevl"><use href="#i-chevl"/></svg>
                </a>
            @else
                <a class="md-account" href="{{ route('login') }}">
                    <span class="md-av"><svg class="ic ic22"><use href="#i-user"/></svg></span>
                    <span>
                        <b>ورود | ثبت‌نام</b>
                        <small>برای خرید و پیگیری سفارش‌ها</small>
                    </span>
                    <svg class="ic ic16 chevl"><use href="#i-chevl"/></svg>
                </a>
            @endif

            {{-- میان‌برهای فروشگاه — فاز ۲۳۳: منوی داینامیک از مدیریت منوها
                 (همان آیتم‌های نوار هدر) با فال‌بک به لینک‌های پیش‌فرض --}}
            <div class="md-title">میان‌برهای فروشگاه</div>
            <div class="md-links">
                @forelse($vitNavMenus as $vitNavItem)
                    <a href="{{ vitrin_menu_url($vitNavItem) }}"{!! vitrin_menu_target($vitNavItem) !!}>
                        {!! vitrin_menu_icon_html($vitNavItem->icon ?? null, 'ic16') !!}
                        {{ $vitNavItem->title }}
                    </a>
                @empty
                    <a href="{{ route('front.products.specials') }}"><svg class="ic ic16"><use href="#i-flame"/></svg> شگفت‌انگیز</a>
                    <a href="{{ route('front.products.discount') }}"><svg class="ic ic16"><use href="#i-percent"/></svg> تخفیف‌ها</a>
                    <a href="{{ route('front.products.index') }}"><svg class="ic ic16"><use href="#i-zap"/></svg> جدیدترین‌ها</a>
                    <a href="{{ route('front.products.index', ['sort_field' => 'sale']) }}"><svg class="ic ic16"><use href="#i-trend"/></svg> پرفروش‌ترین‌ها</a>
                    <a href="{{ route('front.blog.index') }}"><svg class="ic ic16"><use href="#i-news"/></svg> مجله</a>
                    <a href="{{ route('front.showStore') }}"><svg class="ic ic16"><use href="#i-store"/></svg> فروشنده شوید</a>
                @endforelse
            </div>

            {{-- دسته‌بندی کالاها — آکاردئونی از درخت واقعی --}}
            @if(count($vitMega))
                <div class="md-title">دسته‌بندی کالاها</div>
                <div class="md-cats">
                    @foreach($vitMega as $vitM)
                        <details>
                            <summary>
                                {{-- فاز ۲۷۹ — آیکون همیشه با پیشوند #i- رندر شود؛ خروجی vitrin_cat_icon نام لخت است
                                     و بدون پیشوند، مرورگر آن را URL نسبی می‌خواند (GET /grid → 404 در کنسول) --}}
                                <span class="cic"><svg class="ic ic16"><use href="#i-{{ $vitM['icon'] ?: 'grid' }}"/></svg></span>
                                {{ $vitM['t'] }}
                                <svg class="ic ic14 chev"><use href="#i-chevl"/></svg>
                            </summary>
                            <div class="md-sub">
                                @foreach($vitM['cols'] as $vitCol)
                                    <a href="{{ $vitCol['href'] ?? '#' }}">{{ $vitCol['t'] }}</a>
                                    @foreach(array_slice($vitCol['items'] ?? [], 0, 6) as $vitItem)
                                        <a href="{{ $vitItem['href'] ?? '#' }}" class="md-subitem">{{ $vitItem['t'] }}</a>
                                    @endforeach
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

            {{-- لینک‌های بیشتر --}}
            <div class="md-title">لینک‌های بیشتر</div>
            <div class="md-links">
                <a href="{{ $vitUser ? route('front.orders.index') : route('front.user.profile') }}"><svg class="ic ic16"><use href="#i-package"/></svg> پیگیری سفارش</a>
                <a href="{{ url('pages/faq') }}"><svg class="ic ic16"><use href="#i-help"/></svg> سوالات متداول</a>
                <a href="{{ route('front.contact.index') }}"><svg class="ic ic16"><use href="#i-headset"/></svg> تماس با ما</a>
                <a href="{{ route('front.cart') }}"><svg class="ic ic16"><use href="#i-cart"/></svg> سبد خرید</a>
            </div>
        </div>

        {{-- پانوشت — پشتیبانی --}}
        <div class="md-foot">
            @if($vitSupportTel)
                <a href="tel:{{ preg_replace('/\s+/', '', $vitSupportTel) }}"><svg class="ic ic16"><use href="#i-headset"/></svg> {{ vitrin_fa_num($vitSupportTel) }}</a>
            @endif
            <span style="margin-inline-start:auto">پشتیبانی ۲۴/۷</span>
        </div>
    </aside>
</div>

<script>
    window.VITRIN_MEGA = @js($vitMega);
    window.VITRIN_NAV = @js($vitNav);
    window.VITRIN_SEARCH = {
        url: "{{ route('front.products.index') }}",
        suggest: "{{ route('front.products.suggest') }}"
    };
</script>
