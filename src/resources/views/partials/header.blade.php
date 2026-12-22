@php /* NexusTheme — هدر فروشگاه (زبان طراحی NEXSU) • nx-topbar: نوار بالای هدر (محتوای داینامیک از سازندهٔ پنل — option «nexus_hstrip_items»؛ خاموش/روشن با «nexus_hstrip_status») • nx-header: لوگو + تریگر جستجو (اورلی nxSearch) + تم/رنگ‌بندی + اعلان‌ها + سبد + ورود/ثبت‌نام • nx-menubar: «همه دسته‌بندی‌ها» (nx-mega سرور-رندر از درخت واقعی دسته‌ها) + منوی داینامیک پنل (جدول menus) + پشتیبانی • nxMobileNav: مودال منوی موبایل (کارت حساب + میان‌برها + دسته‌بندی‌های آکاردئونی + لینک‌های بیشتر) */ @endphp

@php
    /* ---- دیتای کاربر و سبد ---- */
    $nxUser = auth('web')->user();
    $nxCartCount = 0;
    try {
        $nxCartCount = $cart ? $cart->products()->count() : 0;
    } catch (\Throwable $nxCartError) {
        $nxCartCount = 0;
    }

    /* ---- اطلاع‌رسانی‌های خوانده‌نشده ---- */
    $nxUnread = 0;
    if ($nxUser && method_exists($nxUser, 'unreadNotifications')) {
        try { $nxUnread = $nxUser->unreadNotifications->count(); } catch (\Throwable $e) { $nxUnread = 0; }
    }

    $nxSiteTitle = option('info_site_title', 'فروشگاه');
    $nxSupportTel = trim((string) option('info_support_phone', '')) ?: trim((string) option('info_tel', ''));
    $nxLogo = trim((string) option('info_logo', ''));
    /* لوگوی دارک‌مود: در تم تیره «info_logo_dark» نمایش داده می‌شود
       (تنظیمات پنل → اطلاعات → لوگوی حالت دارک). اگر آپلود نشده باشد همان
       لوگوی روشن در هر دو تم استفاده می‌شود. */
    $nxLogoDark = trim((string) option('info_logo_dark', ''));

    /* ---- نوار بالای هدر کاملاً داینامیک: ردیف‌های دلخواه (عنوان +
       آیکون + لینک + سمت) از سازندهٔ پنل (option «nexus_hstrip_items» به‌صورت
       JSON؛ ذخیره توسط کامپوننت nexus-hstrip-settings). خالی بودن = همان
       پیش‌فرض هوشمند قبلی. کل نوار هم با «nexus_hstrip_status» خاموش/روشن می‌شود. */
    $nxHstripOn = option('nexus_hstrip_status', 'yes') !== 'no';

    $nxHstripDefaults = function () use ($nxSiteTitle, $nxSupportTel, $nxUser) {
        $items = [
            ['title' => 'فروشنده شوید',   'url' => (string) route('front.showStore'), 'icon' => '#i-store',  'side' => 'start'],
            ['title' => 'پیگیری سفارش',   'url' => (string) ($nxUser ? route('front.orders.index') : route('front.user.profile')), 'icon' => '#i-package', 'side' => 'start'],
            ['title' => 'سوالات متداول',  'url' => (string) url('pages/faq'), 'icon' => '#i-help', 'side' => 'start'],
            ['title' => 'مجله ' . $nxSiteTitle, 'url' => (string) route('front.blog.index'), 'icon' => '#i-news', 'side' => 'start'],
        ];
        if (trim($nxSupportTel) !== '') {
            $items[] = ['title' => nexus_fa_num($nxSupportTel), 'url' => 'tel:' . preg_replace('/\s+/', '', $nxSupportTel), 'icon' => '#i-headset', 'side' => 'end'];
        }
        $items[] = ['title' => 'ارسال به سراسر ایران', 'url' => (string) route('front.contact.index'), 'icon' => '#i-truck', 'side' => 'end'];
        return $items;
    };

    $nxHstripItems = [];
    try {
        $nxHstripRaw = trim((string) option('nexus_hstrip_items', ''));
        if ($nxHstripRaw !== '') {
            $nxHstripDecoded = json_decode($nxHstripRaw, true, 512, JSON_THROW_ON_ERROR);
            if (is_array($nxHstripDecoded)) {
                foreach ($nxHstripDecoded as $nxRow) {
                    if (! is_array($nxRow)) {
                        continue;
                    }
                    $nxT = trim((string) ($nxRow['title'] ?? ''));
                    $nxU = trim((string) ($nxRow['url'] ?? ''));
                    if ($nxT === '' || $nxU === '') {
                        continue;
                    }
                    $nxHstripItems[] = [
                        'title' => $nxT,
                        'url'   => $nxU,
                        'icon'  => trim((string) ($nxRow['icon'] ?? '')),
                        'side'  => (($nxRow['side'] ?? 'start') === 'end') ? 'end' : 'start',
                    ];
                }
            }
        }
    } catch (\Throwable $nxHstripError) {
        $nxHstripItems = [];
    }
    if (count($nxHstripItems) === 0) {
        $nxHstripItems = $nxHstripDefaults();
    }

    $nxHstripStart = array_values(array_filter($nxHstripItems, fn ($nxRow) => $nxRow['side'] === 'start'));
    $nxHstripEnd   = array_values(array_filter($nxHstripItems, fn ($nxRow) => $nxRow['side'] === 'end'));

    /* ---- دیتای مگامنو از درخت دسته‌های واقعی فروشگاه (سرور-رندر) ---- */
    $nxMega = [];
    foreach ($productcats as $nxCat) {
        $nxCols = [];
        foreach (front_category_children($nxCat) as $nxChild) {
            $nxItems = [];
            foreach (front_category_children($nxChild) as $nxSub) {
                $nxItems[] = ['t' => $nxSub->title, 'href' => $nxSub->link];
            }
            /* فاز ۲۵ — زیرشاخه‌های واقعی سطح ۳ جدا نگه داشته می‌شوند تا فلوئوت
               دسکتاپ فقط برای دسته‌هایی که واقعاً فرزند دارند ساخته شود؛
               آیتم جایگزین «همه محصولات …» فقط برای منوی موبایل است. */
            $nxReal = count($nxItems) > 0;
            if (empty($nxItems)) {
                $nxItems = [['t' => 'همه محصولات ' . $nxChild->title, 'href' => $nxChild->link]];
            }
            $nxCols[] = ['t' => $nxChild->title, 'href' => $nxChild->link, 'items' => $nxItems, 'real' => $nxReal];
        }
        if (empty($nxCols)) {
            $nxCols = [['t' => $nxCat->title, 'href' => $nxCat->link, 'items' => [['t' => 'همه محصولات ' . $nxCat->title, 'href' => $nxCat->link]]]];
        }

        $nxMega[] = [
            't'      => $nxCat->title,
            'icon'   => nexus_cat_icon($nxCat->icon ?? ''),
            'href'   => $nxCat->link,
            'cols'   => $nxCols,
        ];
    }

    /* ---- منوی داینامیک هدر از مدیریت منوها (جدول menus) ---- */
    $nxNavMenus = nexus_menu_top($menus ?? []);

    /* ---- بج سبد ---- */
    $nxCartBadge = $nxCartCount > 0 ? nexus_fa_num($nxCartCount) : '';
@endphp

@php /* نوار بالای هدر (topbar؛ محتوای داینامیک از تنظیمات قالب) */ @endphp
@if($nxHstripOn)
<div class="nx-topbar">
    <div class="nx-container nx-topbar-in">
        <div class="nx-topbar-side">
            @foreach($nxHstripStart as $nxIndex => $nxLink)
                @if($nxIndex > 0)<i class="nx-topbar-sep"></i>@endif
                <a href="{{ $nxLink['url'] }}" @if(str_starts_with($nxLink['url'], 'tel:')) dir="ltr" @endif>{!! $nxLink['icon'] !== '' ? nexus_menu_icon_html($nxLink['icon'], 'nx-topbar-ic') : '' !!} {{ $nxLink['title'] }}</a>
            @endforeach
        </div>
        <div class="nx-topbar-side">
            @foreach($nxHstripEnd as $nxIndex => $nxLink)
                @if($nxIndex > 0)<i class="nx-topbar-sep"></i>@endif
                <a href="{{ $nxLink['url'] }}" @if(str_starts_with($nxLink['url'], 'tel:')) dir="ltr" @endif>{!! $nxLink['icon'] !== '' ? nexus_menu_icon_html($nxLink['icon'], 'nx-topbar-ic') : '' !!} {{ $nxLink['title'] }}</a>
            @endforeach
        </div>
    </div>
</div>
@endif

<header class="nx-header">
    <div class="nx-container">
        <div class="nx-header-main">

            <button class="nx-icon-btn nx-burger nx-hmob" data-modal-open="nxMobileNav" aria-label="منو">
                <svg width="20" height="20"><use href="#i-burger"/></svg>
            </button>

            <a href="{{ route('front.index') }}" class="nx-logo{{ $nxLogoDark ? ' nx-has-darklogo' : '' }}" aria-label="{{ $nxSiteTitle }}">
                @if($nxLogo)
                    @php
                        $nxLogoDim = nexus_img_dim($nxLogo);
                        $nxLogoDarkDim = $nxLogoDark ? nexus_img_dim($nxLogoDark) : null;
                    @endphp
@php /* فاز ۱۲ — رندر دوتایی لوگو: در تم تاریک نسخهٔ دارک (info_logo_dark) و در تم روشن لوگوی اصلی نمایش داده می‌شود (CSS: nx-extra.css) ⇒ جابه‌جایی بی‌درنگ با کلید تغییر تم، بدون JS */ @endphp
                    <img class="nx-logo-light" src="{{ nexus_img($nxLogo, 300, 300) }}"
                         width="{{ $nxLogoDim[0] ?? 160 }}" height="{{ $nxLogoDim[1] ?? 38 }}"
                         alt="{{ $nxSiteTitle }}" style="width:auto;height:38px">
                    @if($nxLogoDark)
                        <img class="nx-logo-dark" src="{{ nexus_img($nxLogoDark, 300, 300) }}"
                             width="{{ $nxLogoDarkDim[0] ?? 160 }}" height="{{ $nxLogoDarkDim[1] ?? 38 }}"
                             alt="{{ $nxSiteTitle }}" style="width:auto;height:38px">
                    @endif
                @else
                    <span><b>{{ strtoupper(substr($nxSiteTitle, 0, 1)) }}<i>{{ substr($nxSiteTitle, 1) }}</i></b><small>{{ $nxSiteTitle }}</small></span>
                @endif
            </a>

            <button class="nx-search-trigger nx-hdesk" data-search-open aria-label="جستجو">
                <svg width="17" height="17"><use href="#i-search"/></svg>
                جستجوی محصول، برند یا دسته‌بندی...
                <span class="nx-kbd">/</span>
            </button>

            <div class="nx-header-actions">
                <button class="nx-icon-btn nx-hmob" data-search-open aria-label="جستجو"><svg width="19" height="19"><use href="#i-search"/></svg></button>
                <span class="nx-hdesk" style="position:relative;display:inline-flex">
                    <button class="nx-icon-btn nx-theme-btn" data-theme-toggle aria-label="تغییر تم">
                        <svg class="i-moon" width="19" height="19"><use href="#i-moon"/></svg>
                        <svg class="i-sun" width="19" height="19"><use href="#i-sun"/></svg>
                    </button>
                </span>
                <span class="nx-hdesk" style="position:relative;display:inline-flex">
                    <button class="nx-icon-btn" data-accent-toggle aria-label="رنگ تم"><svg width="19" height="19"><use href="#i-palette"/></svg></button>
                    <div class="nx-accent-pop">
                        <b style="font-size:12.5px">رنگ‌بندی نئون</b>
                        <span class="text-muted" style="font-size:11px">انتخاب رنگ اصلی سایت</span>
                        <div class="nx-accent-row">
                            <button class="nx-accent-dot is-on" data-accent-dot="volt" aria-label="سبز ولت"></button>
                            <button class="nx-accent-dot" data-accent-dot="magenta" aria-label="صورتی"></button>
                            <button class="nx-accent-dot" data-accent-dot="cyan" aria-label="فیروزه‌ای"></button>
                            <button class="nx-accent-dot" data-accent-dot="amber" aria-label="کهربایی"></button>
                            <button class="nx-accent-dot" data-accent-dot="red" aria-label="قرمز"></button>
                        </div>
                    </div>
                </span>
                @if($nxUser && $nxUnread)
                    <a class="nx-icon-btn" href="{{ route('front.notifications.index') }}" aria-label="اعلان‌ها" style="position:relative">
                        <svg width="19" height="19"><use href="#i-bell"/></svg>
                        <span class="nx-dot-badge">{{ nexus_fa_num($nxUnread) }}</span>
                    </a>
                @endif
                <a href="{{ route('front.cart') }}" class="nx-icon-btn" aria-label="سبد خرید">
                    <svg width="19" height="19"><use href="#i-cart"/></svg>
                    @if($nxCartCount)<span class="nx-dot-badge" data-cart-count>{{ $nxCartBadge }}</span>@endif
                </a>
                @if($nxUser)
                    <a href="{{ route('front.user.profile') }}" class="nx-btn nx-btn--ghost nx-btn--sm nx-hdesk"><svg width="15" height="15"><use href="#i-user"/></svg> {{ $nxUser->full_name ?? $nxUser->username ?? 'حساب من' }}</a>
                @else
                    <a href="{{ route('login') }}" class="nx-btn nx-btn--primary nx-btn--sm nx-hdesk"><svg width="15" height="15"><use href="#i-user"/></svg> ورود / ثبت‌نام</a>
                @endif
            </div>
        </div>
    </div>

    <div class="nx-menubar">
        <div class="nx-container nx-menubar-in">
            <nav aria-label="منوی اصلی" style="min-width:0">
                <ul class="nx-nav nx-menunav">
                    {{-- مگامنوی اصلی دسته‌بندی کالاها — سرور-رندر از درخت واقعی --}}
                    <li data-mega>
                        <a href="{{ route('front.products.index') }}"><svg width="15" height="15"><use href="#i-grid"/></svg> همه دسته‌بندی‌ها <svg class="nx-caret" width="12" height="12"><use href="#i-chev-down"/></svg></a>
                        <div class="nx-mega" role="menu">
                            <div class="nx-mega-grid">
                                <div class="nx-mega-cols">
                                    @forelse($nxMega as $nxM)
                                        <div class="nx-mega-group">
                                            {{-- فاز ۲۵ — همهٔ سطح‌ها لینک‌دار: عنوان گروه (سطح ۱) هم لینک شد --}}
                                            <b><a href="{{ $nxM['href'] }}" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:8px"><svg width="16" height="16"><use href="#i-{{ $nxM['icon'] ?: 'grid' }}"/></svg> {{ $nxM['t'] }}</a></b>
                                            <ul>
                                                @foreach(array_slice($nxM['cols'], 0, 6) as $nxCol)
                                                    @if($nxCol['real'] ?? false)
                                                        {{-- سطح ۲ با زیرشاخهٔ سطح ۳ — فلوئوت با JS باز می‌شود (برش overflow پنل مگا) --}}
                                                        <li class="nx-has-fly">
                                                            <a href="{{ $nxCol['href'] }}">{{ $nxCol['t'] }}<svg class="nx-fly-caret" width="11" height="11"><use href="#i-chev-left"/></svg></a>
                                                            <div class="nx-fly-src" hidden>
                                                                @foreach(array_slice($nxCol['items'], 0, 12) as $nxSub)
                                                                    <a href="{{ $nxSub['href'] }}">{{ $nxSub['t'] }}</a>
                                                                @endforeach
                                                                @if(count($nxCol['items']) > 12)
                                                                    <a class="nx-fly-more" href="{{ $nxCol['href'] }}">همهٔ زیرشاخه‌های {{ $nxCol['t'] }} ←</a>
                                                                @endif
                                                            </div>
                                                        </li>
                                                    @else
                                                        <li><a href="{{ $nxCol['href'] }}">{{ $nxCol['t'] }}</a></li>
                                                    @endif
                                                @endforeach
                                                <li><a href="{{ $nxM['href'] }}" style="color:var(--volt);font-weight:700">همهٔ {{ $nxM['t'] }} ←</a></li>
                                            </ul>
                                        </div>
                                    @empty
                                        <div class="nx-mega-group">
                                            <b><svg width="16" height="16"><use href="#i-grid"/></svg> دسته‌بندی‌ها</b>
                                            <ul><li><a href="{{ route('front.products.index') }}">همهٔ محصولات</a></li></ul>
                                        </div>
                                    @endforelse
                                </div>
                                <div class="nx-mega-aside">
                                    <a href="{{ route('front.products.specials') }}" class="nx-btn nx-btn--primary nx-btn--sm nx-btn--block"><svg width="14" height="14"><use href="#i-flame"/></svg> پیشنهاد شگفت‌انگیز</a>
                                    <a href="{{ route('front.products.discount') }}" class="nx-btn nx-btn--ghost nx-btn--sm nx-btn--block"><svg width="14" height="14"><use href="#i-percent"/></svg> تخفیف‌ها و پیشنهادها</a>
                                    <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--ghost nx-btn--sm nx-btn--block"><svg width="14" height="14"><use href="#i-award"/></svg> برندها</a>
                                </div>
                            </div>
                        </div>
                    </li>

@php /*  منوی داینامیک هدر از مدیریت منوهای پنل (جدول menus)؛ آیکون‌ها از Lucide / Material Icons / Font Awesome / MDI / اسپرایت پشتیبانی می‌کنند */ @endphp
                    @forelse($nxNavMenus as $nxNavItem)
                        @php $nxNavKids = nexus_menu_children($nxNavItem); @endphp
                        <li{{ $nxNavKids->isNotEmpty() ? ' data-mega' : '' }}>
                            <a href="{{ nexus_menu_url($nxNavItem) }}"{!! nexus_menu_target($nxNavItem) !!}>
                                {!! nexus_menu_icon_html($nxNavItem->icon ?? null, '') !!}
                                {{ $nxNavItem->title }}
                                @if($nxNavKids->isNotEmpty())<svg class="nx-caret" width="12" height="12"><use href="#i-chev-down"/></svg>@endif
                            </a>
                            @if($nxNavKids->isNotEmpty())
                                <div class="nx-mega nx-mega--sub" role="menu">
                                    <div class="nx-mega-cols nx-mega-cols--sub">
                                        @foreach($nxNavKids as $nxKid)
                                            @php $nxGrandKids = nexus_menu_children($nxKid); @endphp
                                            <div class="nx-mega-group">
                                                <b>{!! nexus_menu_icon_html($nxKid->icon ?? null, '') !!} <a href="{{ nexus_menu_url($nxKid) }}"{!! nexus_menu_target($nxKid) !!} style="color:inherit;text-decoration:none">{{ $nxKid->title }}</a></b>
                                                <ul>
                                                    @foreach($nxGrandKids as $nxGrand)
                                                        <li><a href="{{ nexus_menu_url($nxGrand) }}"{!! nexus_menu_target($nxGrand) !!}>{{ $nxGrand->title }}</a></li>
                                                    @endforeach
                                                    @if($nxGrandKids->isEmpty())
                                                        <li><a href="{{ nexus_menu_url($nxKid) }}">مشاهده ←</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </li>
                    @empty
                        {{-- فال‌بک — اگر هنوز منویی در پنل ثبت نشده باشد، لینک‌های پیش‌فرض --}}
                        <li><a href="{{ route('front.products.specials') }}" class="nx-hot-link"><svg width="14" height="14"><use href="#i-flame"/></svg> شگفت‌انگیز</a></li>
                        <li><a href="{{ route('front.products.discount') }}"><svg width="14" height="14"><use href="#i-percent"/></svg> تخفیف‌ها و پیشنهادها</a></li>
                        <li><a href="{{ route('front.products.index') }}">جدیدترین‌ها</a></li>
                        <li><a href="{{ route('front.products.index', ['sort_field' => 'sale']) }}">پرفروش‌ترین‌ها</a></li>
                        <li><a href="{{ route('front.blog.index') }}">مجله</a></li>
                    @endforelse
                </ul>
            </nav>
            <div class="nx-menubar-side nx-hdesk">
                <span class="nx-mono" style="letter-spacing:2px;font-size:10px;color:var(--muted)">{{ strtoupper($nxSiteTitle) }}</span>
                <i></i>
                @if($nxSupportTel)
                    <a href="tel:{{ preg_replace('/\s+/', '', $nxSupportTel) }}" style="display:inline-flex;align-items:center;gap:6px;font-family:var(--font);font-size:12px"><svg width="14" height="14" style="color:var(--volt)"><use href="#i-headset"/></svg> پشتیبانی: {{ nexus_fa_num($nxSupportTel) }}</a>
                @endif
            </div>
        </div>
    </div>
</header>

@php /* اورلی جستجوی زنده (nxSearch) — form واقعی + نتایج suggest */ @endphp
<div class="nx-search-overlay" id="nxSearch" role="dialog" aria-modal="true" aria-label="جستجو">
    <div class="nx-search-panel">
        <form class="nx-search-head" action="{{ route('front.products.index') }}" method="GET" role="search">
            <svg width="19" height="19" style="color:var(--muted)"><use href="#i-search"/></svg>
            <input type="text" name="q" placeholder="نام محصول، برند یا دسته‌بندی را بنویس..." aria-label="جستجو" autocomplete="off">
            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-overlay-close>بستن</button>
        </form>
        <div class="nx-search-body">
            <div data-nx-suggest-results id="nxSuggestResults" style="display:none"></div>

            <div class="nx-search-sec">
                <b>جستجوهای اخیر</b>
                <div class="nx-search-tags" data-search-recent></div>
            </div>
            @php $nxPopular = nexus_popular_searches(5); @endphp
            @if($nxPopular->count())
                {{-- فاز ۱۲ — «دسترسی سریع» با «جستجوهای پرطرفدار» جایگزین شد؛
                     منبع = همان دادهٔ صفحهٔ /admin/searches (پنج کلمهٔ بیشترین جستجو) --}}
                <div class="nx-search-sec mt24">
                    <b>جستجوهای پرطرفدار</b>
                    <div class="nx-search-tags">
                        @foreach($nxPopular as $nxPopKw)
                            <a href="{{ route('front.products.index', ['q' => $nxPopKw]) }}" class="nx-chip"><svg width="12" height="12"><use href="#i-trend"/></svg> {{ $nxPopKw }}</a>
                        @endforeach
                    </div>
                </div>
            @endif

            @php $nxSearchSliders = get_search_sliders(5); @endphp
            @if($nxSearchSliders->count())
                {{-- فاز ۱۲ — اسلایدر تصاویر جستجو: گروه «اسلایدر جستجو» صفحهٔ اسلایدرهای پنل
                     فاز ۱۳ — طبق درخواست کاربر اسلایدر به پایین‌ترین نقطهٔ مودال (آخر) منتقل شد --}}
                <div class="nx-search-slider mt24" data-nx-search-slider aria-label="اسلایدر تصاویر جستجو">
                    <div class="nx-search-slider-track">
                        @foreach($nxSearchSliders as $nxSS)
                            @php
                                $nxSSLink = trim((string) ($nxSS->link ?? ''));
                                $nxSSSrc = $nxSS->image ? nexus_img($nxSS->image, 680, 260) : '';
                            @endphp
                            @if($nxSSSrc !== '')
                                <div class="nx-search-slide{{ $loop->first ? ' is-on' : '' }}" data-search-slide="{{ $loop->index }}">
                                    @if($nxSSLink !== '')
                                        <a href="{{ $nxSSLink }}" @if(($nxSS->target ?? '') !== '') target="{{ $nxSS->target }}" rel="noopener" @endif aria-label="{{ $nxSS->title }}">
                                            <img src="{{ $nxSSSrc }}" alt="{{ $nxSS->title }}" loading="lazy" decoding="async" draggable="false">
                                        </a>
                                    @else
                                        <img src="{{ $nxSSSrc }}" alt="{{ $nxSS->title }}" loading="lazy" decoding="async" draggable="false">
                                    @endif
                                </div>
                            @endif
                        @endforeach
                    </div>
                    @if($nxSearchSliders->count() > 1)
                        <div class="nx-search-slider-dots" role="tablist" aria-label="اسلایدها">
                            @foreach($nxSearchSliders as $nxSSi)
                                <button type="button" class="{{ $loop->first ? 'is-on' : '' }}" data-search-slide-dot="{{ $loop->index }}" aria-label="اسلاید {{ nexus_fa_num($loop->index + 1) }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@php /* منوی موبایل (nxMobileNav) */ @endphp
<div class="nx-modal" id="nxMobileNav" role="dialog" aria-modal="true" aria-label="منوی اصلی">
    <div class="nx-modal-panel nx-mnav-panel">
        <div class="nx-mnav-hero">
            @if($nxLogo)
                <img src="{{ nexus_img($nxLogo, 160, 160) }}" alt="{{ $nxSiteTitle }}" width="42" height="42" style="object-fit:contain">
            @else
                <img src="{{ theme_asset('img/logo.png') }}" alt="{{ $nxSiteTitle }}" width="42" height="42" onerror="this.style.display='none'">
            @endif
            <div><b>{{ $nxSiteTitle }}</b><small>{{ option('info_short_description', 'فروشگاه آنلاین') }}</small></div>
            <button class="nx-icon-btn" data-overlay-close aria-label="بستن" style="width:38px;height:38px;margin-inline-start:auto"><svg width="16" height="16"><use href="#i-x"/></svg></button>
        </div>
        <div class="nx-modal-body nx-mnav-body">
            @if($nxUser)
                <a href="{{ route('front.user.profile') }}" class="nx-btn nx-btn--primary nx-btn--block"><svg width="16" height="16"><use href="#i-user"/></svg> {{ $nxUser->full_name ?? $nxUser->username ?? 'حساب من' }}</a>
            @else
                <a href="{{ route('login') }}" class="nx-btn nx-btn--primary nx-btn--block"><svg width="16" height="16"><use href="#i-user"/></svg> ورود / ثبت‌نام</a>
            @endif
            <nav class="nx-mnav-list" aria-label="منوی اصلی موبایل">
                <a href="{{ route('front.index') }}"><svg width="20" height="20"><use href="#i-home"/></svg><span>خانه</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ route('front.products.index') }}"><svg width="20" height="20"><use href="#i-grid"/></svg><span>همه دسته‌بندی‌ها</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ route('front.products.specials') }}" class="is-hot"><svg width="20" height="20"><use href="#i-flame"/></svg><span>شگفت‌انگیز</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ route('front.products.discount') }}"><svg width="20" height="20"><use href="#i-percent"/></svg><span>تخفیف‌ها و پیشنهادها</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ route('front.blog.index') }}"><svg width="20" height="20"><use href="#i-globe"/></svg><span>مجله</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ $nxUser ? route('front.user.profile') : route('login') }}"><svg width="20" height="20"><use href="#i-user"/></svg><span>پنل کاربری</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
                <a href="{{ route('front.cart') }}"><svg width="20" height="20"><use href="#i-cart"/></svg><span>سبد خرید</span><svg class="nx-mnav-chev" width="14" height="14"><use href="#i-chev-left"/></svg></a>
            </nav>

            {{-- دسته‌بندی کالاها — آکاردئونی از درخت واقعی --}}
            @if(count($nxMega))
                <div class="nx-mnav-title">دسته‌بندی کالاها</div>
                <div class="nx-mnav-cats">
                    @foreach($nxMega as $nxM)
                        <details>
                            <summary>
                                <span class="nx-mnav-cic"><svg width="16" height="16"><use href="#i-{{ $nxM['icon'] ?: 'grid' }}"/></svg></span>
                                {{ $nxM['t'] }}
                                <svg width="14" height="14" style="margin-inline-start:auto;color:var(--muted)"><use href="#i-chev-down"/></svg>
                            </summary>
                            <div class="nx-mnav-sub">
                                @foreach($nxM['cols'] as $nxCol)
                                    <a href="{{ $nxCol['href'] ?? '#' }}">{{ $nxCol['t'] }}</a>
                                    @foreach(array_slice($nxCol['items'] ?? [], 0, 6) as $nxItem)
                                        <a href="{{ $nxItem['href'] ?? '#' }}" class="nx-mnav-subitem">{{ $nxItem['t'] }}</a>
                                    @endforeach
                                @endforeach
                            </div>
                        </details>
                    @endforeach
                </div>
            @endif

            {{-- لینک‌های بیشتر --}}
            <div class="nx-mnav-title">لینک‌های بیشتر</div>
            <div class="nx-mnav-chips">
                <a href="{{ url('pages/faq') }}" class="nx-chip">پرسش‌های متداول</a>
                <a href="{{ route('front.contact.index') }}" class="nx-chip">تماس با ما</a>
                <a href="{{ route('front.showStore') }}" class="nx-chip">فروشنده شوید</a>
            </div>
            <div class="nx-mnav-foot">
                <button class="nx-icon-btn nx-theme-btn" data-theme-toggle aria-label="تغییر تم">
                    <svg class="i-moon" width="18" height="18"><use href="#i-moon"/></svg>
                    <svg class="i-sun" width="18" height="18"><use href="#i-sun"/></svg>
                </button>
                <div class="nx-accent-row" style="margin:0">
                    <button class="nx-accent-dot is-on" data-accent-dot="volt" aria-label="سبز ولت"></button>
                    <button class="nx-accent-dot" data-accent-dot="magenta" aria-label="صورتی"></button>
                    <button class="nx-accent-dot" data-accent-dot="cyan" aria-label="فیروزه‌ای"></button>
                    <button class="nx-accent-dot" data-accent-dot="amber" aria-label="کهربایی"></button>
                    <button class="nx-accent-dot" data-accent-dot="red" aria-label="قرمز"></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    window.NX_SEARCH = {
        url: "{{ route('front.products.index') }}",
        suggest: "{{ route('front.products.suggest') }}"
    };
</script>

@php /* فاز ۲۵ — پاپ‌اُور شناور زیرشاخه‌های سطح ۳ مگامنو (خودِ پنل مگا overflow برش دارد؛
        پاپ بیرون درخت با position:fixed و جاگذاری JS کنار آیتمِ هاورشده باز می‌شود) */ @endphp
<div class="nx-fly-pop" id="nxFlyPop" aria-hidden="true"></div>
