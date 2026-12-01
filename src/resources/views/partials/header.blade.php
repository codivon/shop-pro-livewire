{{-- ============================================================
     VITRIN Theme — هدر فروشگاه (hstrip + hmain + hnav + مگامنو)
     مگامنو با دیتای واقعی دسته‌ها (window.VITRIN_MEGA) در theme.js ساخته می‌شود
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

<header>
    {{-- نوار بالای هدر --}}
    <div class="hstrip">
        <div class="wrap-w">
            <div class="row g14">
                <a href="{{ route('front.showStore') }}">فروشنده شوید</a><span class="vsep"></span>
                <a href="{{ $vitUser ? route('front.orders.index') : route('front.user.profile') }}">پیگیری سفارش</a><span class="vsep"></span>
                <a href="{{ url('pages/faq') }}">سوالات متداول</a><span class="vsep"></span>
                <a href="{{ route('front.blog.index') }}" class="blog-link">مجله {{ $vitSiteTitle }}</a>
            </div>
            <div class="row g14">
                @if($vitSupportTel)
                    <a href="tel:{{ preg_replace('/\s+/', '', $vitSupportTel) }}" dir="ltr"><svg class="ic ic14 green"><use href="#i-headset"/></svg> {{ vitrin_fa_num($vitSupportTel) }}</a>
                    <span class="vsep"></span>
                @endif
                <a href="{{ route('front.contact.index') }}"><svg class="ic ic14 orange"><use href="#i-truck"/></svg> ارسال به سراسر ایران</a>
            </div>
        </div>
    </div>

    {{-- بخش اصلی هدر: لوگو + جستجو + اکشن‌ها --}}
    <div class="hmain">
        <div class="wrap-w">
            <a class="brandlogo" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                @if($vitLogo)
                    <img src="{{ asset($vitLogo) }}" alt="{{ $vitSiteTitle }}" style="max-height:44px">
                @else
                    <span class="mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                    </span>
                    <span><span class="t1">{{ $vitSiteTitle }}</span><span class="t2">{{ $vitSiteTitle }}</span></span>
                @endif
            </a>
            <div class="hsearch">
                {{-- فرم واقعی جستجو؛ theme.js با کلیک اورلی جستجوی زنده را باز می‌کند --}}
                <form class="box" action="{{ route('front.products.index') }}" method="GET" role="search">
                    <svg class="ic ic20 sub"><use href="#i-search"/></svg>
                    <input type="text" name="q" placeholder="جستجو در محصولات..." autocomplete="off" aria-label="جستجو در فروشگاه">
                    <svg class="ic ic18 sub"><use href="#i-mic"/></svg>
                    <span class="vsep"></span>
                    <svg class="ic ic18 red"><use href="#i-camera"/></svg>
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
            <a class="link orange" href="{{ route('front.products.specials') }}"><svg class="ic ic16"><use href="#i-flame"/></svg> شگفت‌انگیز</a>
            <a class="link" href="{{ route('front.products.discount') }}"><svg class="ic ic16 gold"><use href="#i-percent"/></svg> تخفیف‌ها و پیشنهادها</a>
            <a class="link" href="{{ route('front.products.index') }}">جدیدترین‌ها</a>
            <a class="link" href="{{ route('front.products.index', ['sort_field' => 'sale']) }}">پرفروش‌ترین‌ها</a>
            <a class="link ms-auto green" href="{{ route('front.contact.index') }}"><svg class="ic ic16"><use href="#i-headset"/></svg> پشتیبانی ۲۴/۷</a>
        </div>
    </div>
</header>

<script>
    window.VITRIN_MEGA = @js($vitMega);
    window.VITRIN_NAV = @js($vitNav);
    window.VITRIN_SEARCH = {
        url: "{{ route('front.products.index') }}",
        suggest: "{{ route('front.products.suggest') }}"
    };
</script>
