{{-- ============================================================
     NexusTheme — لایهٔ اصلی فروشگاه (بر پایهٔ قالب NEXSU)
     ------------------------------------------------------------
     • ساختار PAGE SHELL قالب: اسپرایت آیکون‌ها + header پارشیال
       + main + footer پارشیال + اورلی‌های سراسری
     • تم دارک بومی است؛ تم روشن/تیره با nx-theme (کوکی سرور +
       localStorage) قبل از رندر اعمال می‌شود تا فلش نگیرد
     • رنگ‌بندی: پنج رنگ تاکیدی نکسو (volt/magenta/cyan/amber/red)
       با data-accent + پوستهٔ رنگی پنل (PaletteEngine → option
       nexus_appearance) به‌صورت override متغیرهای CSS قالب
       (--volt و ...) تزریق می‌شود
     • اسکریپت‌ها: main.js (هستهٔ nx) + nx-app.js + زیرساخت‌های
       عملکردی فروشگاه (SPA، ویجت شناور، اعلان‌ها، پنل مشتری)
     ============================================================ --}}

@php
    $cart = get_cart();

    /* ---- تم روشن/تیره: کوکی کاربر مقدم بر انتخاب مدیر ---- */
    $nx_theme_cookie = $_COOKIE['nx-theme'] ?? '';

    /* فاز ۱۲ — رنگ‌بندی نئون هم با کوکی همگام می‌شود تا بعد از ناوبری
       SPA (به‌روزرسانی اتریبیوت‌های html در wire:navigate) رنگ انتخابی
       کاربر باقی بماند؛ ریشهٔ «تم بعد از رفتن به صفحهٔ دیگر تغییر می‌کند» */
    $nx_accent_cookie = $_COOKIE['nx-accent'] ?? '';

    try {
        $nx_appearance_state = \Themes\NexusTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $nx_appearance_error) {
        $nx_appearance_state = null;
    }

    $nx_appearance_payload = $nx_appearance_state['payload'] ?? null;

    if (! is_array($nx_appearance_payload) || empty($nx_appearance_payload['base'])) {
        $nx_appearance_payload = [
            'base'            => '#c8ff2e',
            'hover'           => '#8fb800',
            'dark_base'       => '#c8ff2e',
            'dark_hover'      => '#d9ff5c',
            'scale'           => [],
            'gradient'        => ['#c8ff2e', '#38e1ff'],
            'gradient_angle'  => 120,
            'mode'            => 'dark',
            'font_color'      => null,
            'font_color_dark' => null,
        ];
    }

    $nx_theme_attr = match ($nx_theme_cookie) {
        'dark'  => 'dark',
        'light' => 'light',
        default => ($nx_appearance_payload['mode'] ?? 'dark') === 'light' ? 'light' : 'dark',
    };

    /* ---- رنگ‌های پوسته برای تزریق متغیرهای CSS قالب نکسو ----
       نکسو دارک بومی است: مقدار پیش‌فرض (:root) = رنگ حالت تیره،
       و بازنویسی [data-theme=light] = رنگ حالت روشن. */
    $nx_light_base = $nx_appearance_payload['base'] ?? '#c8ff2e';
    $nx_light_hover = $nx_appearance_payload['hover'] ?? '#8fb800';
    $nx_dark_base  = $nx_appearance_payload['dark_base'] ?? ($nx_appearance_payload['base'] ?? '#c8ff2e');
    $nx_dark_hover = $nx_appearance_payload['dark_hover'] ?? '#d9ff5c';

    try {
        $nx_engine    = \Themes\NexusTheme\src\Support\PaletteEngine::class;
        $nx_rgb_lt    = $nx_engine::hexToRgbString($nx_light_base);
        $nx_rgb_dk    = $nx_engine::hexToRgbString($nx_dark_base);
    } catch (\Throwable $nx_rgb_error) {
        $nx_rgb_lt = '200, 255, 46';
        $nx_rgb_dk = '200, 255, 46';
    }

    /* گرادیان دلخواه مدیر (رنگ‌ها + زاویه) — فال‌بک گرادیان ولت نکسو */
    $nx_gradient = collect($nx_appearance_payload['gradient'] ?? [])->filter()->values();
    $nx_grad_css = $nx_gradient->count() >= 2
        ? 'linear-gradient(' . (int) ($nx_appearance_payload['gradient_angle'] ?? 120) . 'deg, ' . $nx_gradient->take(2)->implode(', ') . ')'
        : 'linear-gradient(120deg,#c8ff2e 0%,#38e1ff 100%)';

    $nx_font      = $nx_appearance_payload['font_color'] ?? null;
    $nx_font_dark = $nx_appearance_payload['font_color_dark'] ?? null;
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $nx_theme_attr }}"@if(in_array($nx_accent_cookie ?? '', ['volt','magenta','cyan','amber','red'], true)) data-accent="{{ $nx_accent_cookie }}"@endif>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره + رنگ‌بندی: مقداردهی قبل از رندر برای جلوگیری از فلش --}}
    <script>
/* NEXUS — anti-FOUC guard (نسخهٔ تم با همگام‌سازی کوکی سرور) */
(function () {
    'use strict';
    try {
        var t = localStorage.getItem('nx-theme');
        if (t) document.documentElement.setAttribute('data-theme', t);
        var a = localStorage.getItem('nx-accent');
        if (a) document.documentElement.setAttribute('data-accent', a);
    } catch (e) { /* localStorage در دسترس نیست */ }
    function currentTheme() {
        try {
            var s = localStorage.getItem('nx-theme');
            if (s === 'dark' || s === 'light') return s;
        } catch (e) { /* noop */ }
        return document.documentElement.getAttribute('data-theme') || 'dark';
    }
    try {
        if (document.cookie.indexOf('nx-theme=' + currentTheme()) === -1) {
            document.cookie = 'nx-theme=' + currentTheme() + ';path=/;max-age=31536000;SameSite=Lax';
        }
    } catch (e) { /* کوکی در دسترس نیست */ }
})();
    </script>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- PWA --}}
    <link rel="manifest" href="{{ route('front.pwa.manifest') }}">
    <meta name="theme-color" content="{{ option('info_primary_color', '#05070c') }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ option('info_site_title', 'فروشگاه') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <link rel="apple-touch-icon" sizes="192x192" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="apple-touch-icon" sizes="512x512" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- SEO & Robots --}}
    <meta name="robots" content="{{ $robots ?? 'index, follow' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="Auth" content="@auth('web') Yes @else No @endauth">
    {{-- توضیح متا هرگز خالی نیست (PageSpeed: «Description text is empty»):
         صفحه → تنظیمات ادمین → فالبک متن پیش‌فرض از نام سایت (nexus_meta_description) --}}
    @php $nxMetaDescription = nexus_meta_description($description ?? null); @endphp
    <meta name="description" content="{{ $nxMetaDescription }}">

    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'فروشگاه') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ option('info_site_title', 'فروشگاه') }}">
    <meta property="og:description" content="{{ $nxMetaDescription }}">
    @php $nxOgImage = $og_image ?? option('info_logo', theme_asset('img/logo.png')); @endphp
    <meta property="og:image" content="{{ $nxOgImage }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'فروشگاه') }}">
    <meta name="twitter:description" content="{{ $nxMetaDescription }}">
    <meta name="twitter:image" content="{{ $nxOgImage }}">

    {{-- Dynamic Meta Tags from Pages --}}
    @stack('meta')

    {{-- Title --}}
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ option('info_site_title', 'فروشگاه') }}</title>

    {{-- اندپوینت‌های جستجو برای nx-app.js --}}
    <meta name="nexus-search" content="{{ route('front.products.index') }}">
    <meta name="nexus-suggest" content="{{ route('front.products.suggest') }}">
    <meta name="nexus-login" content="{{ route('login') }}">

    {{-- Styles — قالب NEXSU --}}
    {{-- پیش‌بارگذاری وزن‌های پرکاربرد؛ font-display:swap است، متن بلافاصله رندر می‌شود --}}
    <link rel="preload" href="{{ theme_asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ theme_asset('fonts/vazirmatn/Vazirmatn-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ theme_asset('fonts/rajdhani/Rajdhani-600.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ theme_asset('css/fonts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-extra.css') }}?v={{ config('front.version') }}">

    {{-- زیرساخت اعلان‌ها و ویجت شناور (فایل‌های مستقل با کلاس‌های مختص خودشان) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/nx-notifications.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-floating.css') }}?v={{ config('front.version') }}">

    {{-- استایل‌های گروهی فروشگاه (ابزارک‌ها/محصولات/سبد/پنل/ورود/مجله/متفرقه) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/extra-widgets.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-products.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-carts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-user.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-auth.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-blogs.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-misc.css') }}?v={{ config('front.version') }}">

    {{-- پنل مشتری (زیرساخت عملکردی pf-*/aw-*/tk-* روی توکن‌های nx) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/nx-profile.css') }}?v={{ config('front.version') }}">

    {{-- فاز ۲۳۳ — پشتیبانی آیکون‌های چندکتابخانه‌ای (پکیج‌های افزودنی):
         • Font Awesome (خودمیزبانی از هسته)
         • Material Icons (لینگچر، خودمیزبانی از تم)
         هر دو async تا رندر بلاک نشود. --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"></noscript>

    {{-- پوستهٔ رنگی پنل — بعد از همهٔ CSSها تا override کند
         نکسو دارک بومی است؛ :root = حالت تیره، [data-theme=light] = حالت روشن --}}
    <style data-nexus-appearance>
        :root {
            --volt: {{ $nx_dark_base }};
            --volt-strong: {{ $nx_dark_hover }};
            --volt-dim: rgba({{ $nx_rgb_dk }}, 0.14);
            --grad-volt: {{ $nx_grad_css }};
            --shadow-volt: 0 12px 42px -10px rgba({{ $nx_rgb_dk }}, 0.35);
            @if(!empty($nx_font_dark))
            --text: {{ $nx_font_dark }};
            @endif
        }
        html[data-theme="light"] {
            --volt: {{ $nx_light_base }};
            --volt-strong: {{ $nx_light_hover }};
            --volt-dim: rgba({{ $nx_rgb_lt }}, 0.13);
            @if(!empty($nx_font))
            --text: {{ $nx_font }};
            @endif
        }
        html[data-accent="magenta"] { --volt: #ff2d78 !important; --volt-dim: rgba(255,45,120,.14) !important; }
        html[data-accent="cyan"] { --volt: #38e1ff !important; --volt-dim: rgba(56,225,255,.13) !important; }
        html[data-accent="amber"] { --volt: #ffb020 !important; --volt-dim: rgba(255,176,32,.15) !important; }
        html[data-accent="red"] { --volt: #ff4757 !important; --volt-dim: rgba(255,71,87,.14) !important; }
    </style>

    {{-- کدهای سئو/آنالیتیکس مدیر (GTM، GA4، Meta Pixel، وب‌مسترها، کدهای هدر و JSON-LD)
         بعد از پوستهٔ رنگی تا CSS دلخواه مدیر آخرین حرف را بزند --}}
    @include('front::partials.seo-head')

    @stack('styles')

    {{-- فاز ۳۰ — هماهنگ‌سازی پکیج SmartAssembly با تم (صفحات sav2-* + ویجت saw-*):
         ریشه‌ها: متغیرهای روشنِ هاردکدِ پکیج روی دارک‌مود + کلاس‌های بوت‌استرپِ
         لودنشدنی (container-xxl/col/pull-right). این فایل عمداً بعد از
         @stack('styles') است تا روی CSS خودِ پکیج (که آنجا push می‌شود) برنده باشد. --}}
    <link rel="stylesheet" href="{{ theme_asset('css/extra-smartassembly.css') }}?v={{ config('front.version') }}">
</head>

<body data-nexus-page="{{ request()->route() ? request()->route()->getName() : '' }}">

    {{-- اسپرایت آیکون‌های قالب (همهٔ ویوها با <use href="#i-..."> استفاده می‌کنند) --}}
    @include('front::partials.nx-sprite')

    {{-- noscript گوگل تگ منیجر (درست بعد از باز شدن body) --}}
    @php
        $nxGtmVal = trim((string) option('info_gtm_id', ''));
        $nxGtmIsId = $nxGtmVal !== '' && !preg_match('/<(script|iframe|noscript)|function\s*\(|gtm\.js/i', $nxGtmVal);
    @endphp
    @if ($nxGtmIsId)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $nxGtmVal }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- هدر فروشگاه (سفارشی: صفحهٔ چک‌اوت و احراز هویت لایهٔ خودشان را دارند) --}}
    @include('front::partials.header')

    {{-- لندمارک اصلی صفحه (PageSpeed Accessibility: «Document does not have a main landmark») --}}
    <main id="main-content">
    @yield('content')
    </main>

    {{-- ویجت شناور (تماس / ابزارک‌های ادمین) — زیرساخت مختص خودش --}}
    @include('front::partials.floating-widget')

    {{-- فوتر --}}
    @include('front::partials.footer')

    {{-- فاز ۱۱ — [NX-030] ناوبری پایین موبایل: مارک‌آپ قالب خام index.html که در
         تم جا مانده بود (ریشهٔ «منوهای زیر صفحه در موبایل نمایش داده نمی‌شوند»).
         زیر 1024px نمایش داده می‌شود (CSS تم) و body در همان بریک‌پوینت
         padding-bottom:64px دارد. --}}
    @php
        $nxBnavUser = auth('web')->user();
        $nxBnavCartCount = 0;
        try { $nxBnavCartCount = $cart ? $cart->products()->count() : 0; } catch (\Throwable $e) { $nxBnavCartCount = 0; }
    @endphp
    <nav class="nx-bnav" aria-label="ناوبری موبایل">
        <ul>
            <li><a href="{{ route('front.index') }}"@if(request()->routeIs('front.index')) class="is-active"@endif><svg><use href="#i-pc"/></svg>خانه</a></li>
            <li><a href="{{ route('front.products.index') }}"@if(request()->routeIs('front.products.index')) class="is-active"@endif><svg><use href="#i-grid"/></svg>دسته‌ها</a></li>
            <li><a href="{{ route('front.products.specials') }}" class="nx-bnav-cta"><i><svg width="20" height="20"><use href="#i-flame"/></svg></i>شگفت‌انگیز</a></li>
            <li><a href="{{ route('front.cart') }}" style="position:relative"><svg><use href="#i-cart"/></svg>سبد@if($nxBnavCartCount)<span class="nx-dot-badge" data-cart-count>{{ $nxBnavCartCount }}</span>@endif</a></li>
            <li><a href="{{ $nxBnavUser ? route('front.user.profile') : route('login') }}"><svg><use href="#i-user"/></svg>پنل</a></li>
        </ul>
    </nav>

    {{-- دکمهٔ «بازگشت به بالا» — رفتار در main.js
         (فاز ۱۵ — به درخواست کاربر فعلاً مخفی شد؛ برای فعال‌شدن style="display:none" را بردارید) --}}
    <button class="nx-fab nx-fab--top" aria-label="بازگشت به بالا" style="display:none"><svg width="19" height="19" style="transform:rotate(180deg)"><use href="#i-chev-down"/></svg></button>

    <script>
        var BASE_URL = "{{ route('front.index') }}";
        var IS_RTL = 1;
        var site_title = "{{ option('info_site_title', 'فروشگاه') }}";
    </script>

    {{-- اسکریپت‌های سراسری data-navigate-once دارند تا با هر ناوبری SPA دوباره اجرا نشوند؛
         اتصال مجدد اجزا با window.nxReinit انجام می‌شود --}}
    {{-- jQuery برای پکیج‌ها (استوری، رگال لباس، ...) که به $ نیاز دارند --}}
    <script src="{{ theme_asset('vendor/jquery/jquery.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/main.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/nx-app.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/nx-widgets.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/nx-floating.js') }}?v={{ config('front.version') }}"></script>
    <script src="{{ theme_asset('js/nx-notifications.js') }}?v={{ config('front.version') }}"></script>
    <script src="{{ theme_asset('js/nx-profile.js') }}?v={{ config('front.version') }}"></script>
    {{-- فاز ۵ — SPA اختصاصی پنل مشتری (منوی پنل بدون رفرش جابه‌جا می‌شود؛
         روی صفحات غیر پنل بی‌اثر است چون main[data-profile] را می‌خواهد) --}}
    <script src="{{ theme_asset('js/nx-profile-spa.js') }}?v={{ config('front.version') }}"></script>

    {{-- Bootstrap Modal shim برای پکیج‌ها (استوری، رگال لباس، ...)
         data-toggle="modal" + data-target="#id" را هندل می‌کند
         + $.fn.modal برای کدهایی که jQuery().modal() صدا می‌زنند --}}
    <script>
    (function () {
        'use strict';
        if (window.bootstrap && window.bootstrap.Modal && window.bootstrap._nxShim) return;

        /* انتشار رویداد استاندارد بوت‌استرپ روی عنصر مودال (از مسیر jQuery تا
           هندلرهای .on('hidden.bs.modal') پکیج‌ها دقیقاً مثل بوت‌استرپ واقعی اجرا شوند) */
        function fireModalEvent(el, type, extra) {
            if (!window.jQuery) return true;
            var e = window.jQuery.Event(type, extra || {});
            window.jQuery(el).trigger(e);
            return !e.isDefaultPrevented();
        }

        function Modal(el) { this._el = el; this._backdrop = null; }
        Modal.prototype.show = function (relatedTarget) {
            var el = this._el; if (!el) return;
            if (el.classList.contains('show')) return; /* idempotent */
            if (!fireModalEvent(el, 'show.bs.modal', { relatedTarget: relatedTarget })) return;
            /* پس‌زمینه روی خودِ عنصر مودال ثبت می‌شود تا نمونه‌های موازی همان
               پس‌زمینهٔ واحد را مدیریت کنند (باگ «صفحهٔ تیرهٔ مانده») */
            if (!el._nxBackdrop || !el._nxBackdrop.parentNode) {
                var bd = document.createElement('div'); bd.className = 'modal-backdrop fade show';
                document.body.appendChild(bd);
                var self = this;
                bd.addEventListener('click', function () { self.hide(); });
                el._nxBackdrop = bd;
            }
            this._backdrop = el._nxBackdrop;
            el.classList.add('show'); el.style.display = 'flex';
            document.body.classList.add('modal-open'); document.body.style.overflow = 'hidden';
            fireModalEvent(el, 'shown.bs.modal', { relatedTarget: relatedTarget });
        };
        Modal.prototype.hide = function () {
            var el = this._el; if (!el) return;
            var bd = el._nxBackdrop || this._backdrop;
            /* حتی اگر مودال از مسیری دیگر (بدون show) بسته شده باشد،
               پس‌زمینهٔ بی‌صاحب باید پاک شود — ریشهٔ «صفحهٔ تیرهٔ مانده» */
            if (!el.classList.contains('show')) {
                if (bd && bd.parentNode) bd.parentNode.removeChild(bd);
                el._nxBackdrop = null; this._backdrop = null;
                return;
            }
            if (!fireModalEvent(el, 'hide.bs.modal')) return;
            el.classList.remove('show'); el.style.display = 'none';
            if (bd && bd.parentNode) bd.parentNode.removeChild(bd);
            el._nxBackdrop = null; this._backdrop = null;
            if (!document.querySelector('.modal.show')) {
                document.body.classList.remove('modal-open'); document.body.style.overflow = '';
                /* جاروی نهایی: هر modal-backdrop بی‌صاحبی که از نمونه‌های
                   موازی مانده باشد هم پاک می‌شود */
                document.querySelectorAll('.modal-backdrop').forEach(function (o) {
                    if (o.parentNode) o.parentNode.removeChild(o);
                });
            }
            fireModalEvent(el, 'hidden.bs.modal');
        };
        Modal.getInstance = function (el) { return el && el._nxModal || null; };
        Modal.getOrCreateInstance = function (el) {
            if (!el._nxModal) el._nxModal = new Modal(el);
            return el._nxModal;
        };
        window.bootstrap = window.bootstrap || {};
        window.bootstrap.Modal = Modal;
        window.bootstrap._nxShim = true;

        /* $.fn.modal برای پکیج استوری که $(el).modal('show') صدا می‌زند */
        if (window.jQuery && !window.jQuery.fn.modal) {
            window.jQuery.fn.modal = function (action) {
                this.each(function () {
                    if (action === 'show' || action === 'toggle') Modal.getOrCreateInstance(this).show();
                    else if (action === 'hide') Modal.getOrCreateInstance(this).hide();
                });
                return this;
            };
        }

        /* بازکردن با data-toggle="modal" و data-bs-toggle="modal" */
        document.addEventListener('click', function (e) {
            var tog = e.target.closest ? e.target.closest('[data-toggle="modal"], [data-bs-toggle="modal"]') : null;
            if (tog) {
                var target = tog.getAttribute('data-target') || tog.getAttribute('data-bs-target') || tog.getAttribute('href') || '';
                if (target) { var t = document.querySelector(target); if (t) Modal.getOrCreateInstance(t).show(); }
                return;
            }
            var dis = e.target.closest ? e.target.closest('[data-dismiss="modal"], [data-bs-dismiss="modal"]') : null;
            if (dis) { var m = dis.closest('.modal'); if (m) Modal.getOrCreateInstance(m).hide(); return; }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var modals = document.querySelectorAll('.modal.show');
                if (modals.length) Modal.getOrCreateInstance(modals[modals.length - 1]).hide();
            }
        });
    })();
    </script>

    {{-- ترمیم «ادامهٔ پخش استوری» بعد از بستن مودال دیدگاه‌ها (سازگاری پکیج) --}}
    <script>
    (function () {
        'use strict';
        function bindNxStoryResumePatch() {
            if (!window.jQuery) return;
            var $ = window.jQuery;
            $('#storyCommentsModal').off('hide.bs.modal.nxStoryResume').on('hide.bs.modal.nxStoryResume', function () {
                try {
                    if (!$('#story-modal').hasClass('show')) return;
                    var item = document.querySelector('#story-container .progress-bar-item');
                    var fill = document.querySelector('#story-container .progress-bar-fill');
                    if (!item || !fill) return;
                    var itemW = item.getBoundingClientRect().width;
                    if (!itemW) return;
                    var pct = (fill.getBoundingClientRect().width / itemW) * 100;
                    if (pct < 98) { fill.style.width = '1%'; }
                } catch (err) { /* noop */ }
            });
        }
        if (document.readyState !== 'loading') { bindNxStoryResumePatch(); }
        else { document.addEventListener('DOMContentLoaded', bindNxStoryResumePatch); }
    })();
    </script>

    {{-- Lazy load استوری + stop media on modal close + mute rack (سازگاری پکیج) --}}
    <script>
    (function () {
        /* Lazy load story images */
        function loadStoryImages() {
            document.querySelectorAll('.storyItem img[data-src]').forEach(function (img) {
                if (!img.src || img.src.indexOf('600-600') > -1 || img.src.indexOf('placeholder') > -1) {
                    img.src = img.getAttribute('data-src');
                }
            });
        }
        if (document.readyState !== 'loading') { setTimeout(loadStoryImages, 100); }
        else { document.addEventListener('DOMContentLoaded', function () { setTimeout(loadStoryImages, 100); }); }
        window.addEventListener('load', loadStoryImages);

        /* وقتی مودال بسته می‌شود، ویدیو/صدا متوقف شود */
        function stopModalMedia(modal) {
            if (!modal) return;
            modal.querySelectorAll('video').forEach(function (v) {
                v.pause(); v.currentTime = 0;
            });
            modal.querySelectorAll('audio').forEach(function (a) { a.pause(); a.currentTime = 0; });
            if (window.Plyr) {
                modal.querySelectorAll('.plyr').forEach(function (el) {
                    if (el.plyr) { el.plyr.stop(); }
                });
            }
        }

        document.addEventListener('click', function (e) {
            var dis = e.target.closest('[data-dismiss="modal"], [data-bs-dismiss="modal"]');
            if (dis) {
                var m = dis.closest('.modal');
                if (m) stopModalMedia(m);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var modals = document.querySelectorAll('.modal.show');
                modals.forEach(function (m) { stopModalMedia(m); });
            }
        });

        /* کلیک روی backdrop مودال استوری → بسته شود */
        document.addEventListener('click', function (e) {
            if (e.target.classList && e.target.classList.contains('modal-backdrop')) {
                var modal = document.querySelector('.modal.show');
                if (modal) {
                    if (window.bootstrap && window.bootstrap.Modal) {
                        window.bootstrap.Modal.getOrCreateInstance(modal).hide();
                    } else {
                        modal.classList.remove('show');
                        modal.style.display = 'none';
                    }
                    stopModalMedia(modal);
                    e.target.remove();
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                }
            }
        });

        /* mute rack widget sound (سازگاری پکیج رگال) */
        function muteRackAudio() {
            document.querySelectorAll('.crw audio, .crw-frame audio').forEach(function (a) {
                a.muted = true; a.volume = 0;
            });
            if (window.crwAudios) {
                window.crwAudios.forEach(function (a) { a.muted = true; a.volume = 0; a.pause(); });
            }
        }
        setTimeout(muteRackAudio, 1000);
        setTimeout(muteRackAudio, 3000);
        window.addEventListener('load', function () { setTimeout(muteRackAudio, 500); });
    })();
    </script>

    {{-- ارتفاع واقعیِ دیدنیِ viewport (--nx-vvp) برای مودال‌های تمام‌صفحه --}}
    <script>
    (function () {
        'use strict';
        function nxSyncViewportVar() {
            try {
                var vv = window.visualViewport;
                var h = vv ? Math.round(vv.height) : 0;
                if (h > 0) {
                    document.documentElement.style.setProperty('--nx-vvp', h + 'px');
                }
            } catch (err) { /* بدون visualViewport هم فالبک svh کار می‌کند */ }
        }
        function nxBindViewportSync() {
            nxSyncViewportVar();
            var vv = window.visualViewport;
            if (vv && typeof vv.addEventListener === 'function') {
                vv.addEventListener('resize', nxSyncViewportVar);
                vv.addEventListener('scroll', nxSyncViewportVar);
            }
            window.addEventListener('resize', nxSyncViewportVar);
            window.addEventListener('orientationchange', nxSyncViewportVar);
            ['show.bs.modal', 'shown.bs.modal'].forEach(function (evt) {
                document.addEventListener(evt, nxSyncViewportVar);
            });
        }
        if (document.readyState !== 'loading') { nxBindViewportSync(); }
        else { document.addEventListener('DOMContentLoaded', nxBindViewportSync); }
    })();
    </script>

    @stack('scripts-top-js')
    @stack('scripts')

    {{-- اسکریپت‌های دلخواه مدیر --}}
    {!! option('info_scripts') !!}

    {{-- گارد: اگر پکیج Livewire هنوز نصب نشده باشد، تگ خام در خروجی نمی‌آید --}}
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:scripts />
    @endif

    {{-- موتور SPA کل فروشگاه (intercept کلیک + Livewire.navigate)
         باید بعد از livewire:scripts باشد تا window.Livewire در دسترس باشد --}}
    @if (class_exists(\Livewire\Livewire::class))
        <script src="{{ theme_asset('js/nx-spa.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    @endif

    {{-- توست‌های سرور با موتور توست قالب نکسو --}}
    @if(session('toast-success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-success'))); });</script>
    @endif
    @if(session('toast-error'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-error')),'error'); });</script>
    @endif
    @if(session('toast-warning'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-warning')),'warn'); });</script>
    @endif

    @include('front::partials.popup-message')

    {{-- PWA Service Worker Registration --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ route("front.pwa.sw") }}', { scope: '/' })
                    .catch(function (e) { /* بی‌صدا */ });
            });
        }
    </script>

    {{-- زیرمجموعهٔ داینامیک گلیف‌های MDI استفاده‌شده در صفحه
         (آیکون‌های منوها/پکیج‌ها برای همهٔ کاربران، مهمان هم) --}}
    @if (function_exists('snr_mdi_subset_style')){!! snr_mdi_subset_style() !!}@endif
</body>

</html>

@php
    session()->forget('showOrderResultInfo');
@endphp
@php session()->forget('toast-success'); @endphp
@php session()->forget('toast-error'); @endphp
@php session()->forget('toast-warning'); @endphp
