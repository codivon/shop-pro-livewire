{{-- ============================================================
     VITRIN Theme — لایهٔ اصلی فروشگاه (بر پایهٔ قالب ویترین)
     ------------------------------------------------------------
     • ساختار PAGE SHELL قالب: header پارشیال + main + footer پارشیال
     • تم روشن/تیره: کوکی vit-theme (سمت سرور روی <html> رندر می‌شود)
       + localStorage — قبل از رندر اعمال می‌شود تا فلش نگیرد
     • پوستهٔ رنگی پنل (PaletteEngine → option vitrin_appearance)
       به‌صورت override متغیرهای CSS قالب (--red و ...) تزریق می‌شود
     • اسکریپت‌ها: theme.js + profile.js (هر دو با گارد داخلی امن)
     ============================================================ --}}

@php
    $cart = get_cart();

    /* ---- تم روشن/تیره: کوکی کاربر مقدم بر انتخاب مدیر ---- */
    $vit_theme_cookie = $_COOKIE['vit-theme'] ?? '';

    try {
        $vit_appearance_state = \Themes\VitrinTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $vit_appearance_error) {
        $vit_appearance_state = null;
    }

    $vit_appearance_payload = $vit_appearance_state['payload'] ?? null;

    if (! is_array($vit_appearance_payload) || empty($vit_appearance_payload['base'])) {
        $vit_appearance_payload = [
            'base'            => '#e62e4d',
            'hover'           => '#9e1330',
            'dark_base'       => '#ff5a72',
            'dark_hover'      => '#c01d3d',
            'scale'           => [],
            'gradient'        => ['#ff5a72', '#e62e4d', '#9e1330'],
            'gradient_angle'  => 140,
            'mode'            => 'light',
            'font_color'      => null,
            'font_color_dark' => null,
        ];
    }

    $vit_theme_attr = match ($vit_theme_cookie) {
        'dark'  => 'dark',
        'light' => 'light',
        default => ($vit_appearance_payload['mode'] ?? 'light') === 'dark' ? 'dark' : 'light',
    };

    /* ---- رنگ‌های پوسته برای تزریق متغیرهای CSS قالب ویترین ---- */
    $vit_base  = $vit_appearance_payload['base'] ?? '#e62e4d';
    $vit_hover = $vit_appearance_payload['hover'] ?? '#9e1330';
    $vit_dark_base  = $vit_appearance_payload['dark_base'] ?? '#ff5a72';
    $vit_dark_hover = $vit_appearance_payload['dark_hover'] ?? '#c01d3d';

    try {
        $vit_engine  = \Themes\VitrinTheme\src\Support\PaletteEngine::class;
        $vit_rgb     = $vit_engine::hexToRgbString($vit_base);
        $vit_rgb_dk  = $vit_engine::hexToRgbString($vit_dark_base);
    } catch (\Throwable $vit_rgb_error) {
        $vit_rgb    = '230, 46, 77';
        $vit_rgb_dk = '255, 90, 114';
    }

    $vit_font      = $vit_appearance_payload['font_color'] ?? null;
    $vit_font_dark = $vit_appearance_payload['font_color_dark'] ?? null;
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $vit_theme_attr }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره: مقداردهی قبل از رندر برای جلوگیری از فلش --}}
    <script>
/* VITRIN — anti-FOUC guard (نسخهٔ تم با همگام‌سازی کوکی سرور) */
(function () {
    'use strict';
    function currentTheme() {
        var theme = 'light';
        try {
            if (document.documentElement.getAttribute('data-theme') === 'dark') theme = 'dark';
            var s = localStorage.getItem('vit-theme');
            theme = s === 'dark' ? 'dark' : (s === 'light' ? 'light' : theme);
        } catch (e) { /* localStorage در دسترس نیست */ }
        return theme;
    }
    function applyTheme() { document.documentElement.setAttribute('data-theme', currentTheme()); }
    applyTheme();
    try {
        if (document.cookie.indexOf('vit-theme=' + currentTheme()) === -1) {
            document.cookie = 'vit-theme=' + currentTheme() + ';path=/;max-age=31536000;SameSite=Lax';
        }
    } catch (e) { /* کوکی در دسترس نیست */ }
})();
    </script>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- PWA (فاز ۲۶۹) --}}
    <link rel="manifest" href="{{ route('front.pwa.manifest') }}">
    <meta name="theme-color" content="{{ option('info_primary_color', '#6366f1') }}">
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
    {{-- فاز ۲۸۵ — توضیح متا هرگز خالی نیست (PageSpeed: «Description text is empty»):
         صفحه → تنظیمات ادمین → فالبک متن پیش‌فرض از نام سایت (vitrin_meta_description) --}}
    @php $vitMetaDescription = vitrin_meta_description($description ?? null); @endphp
    <meta name="description" content="{{ $vitMetaDescription }}">

    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'اوپاشاپ') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ option('info_site_title', 'اوپاشاپ') }}">
    @php $vitMetaDescription = vitrin_meta_description($description ?? null); @endphp
    <meta property="og:description" content="{{ $vitMetaDescription }}">
    @php $vitOgImage = $og_image ?? option('info_logo', theme_asset('img/logo.png')); @endphp
    <meta property="og:image" content="{{ $vitOgImage }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'اوپاشاپ') }}">
    <meta name="twitter:description" content="{{ $vitMetaDescription }}">
    <meta name="twitter:image" content="{{ $vitOgImage }}">

    {{-- Dynamic Meta Tags from Pages --}}
    @stack('meta')

    {{-- Title --}}
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ option('info_site_title', 'اوپاشاپ') }}</title>

    {{-- اندپوینت‌های جستجو برای theme.js --}}
    <meta name="vitrin-search" content="{{ route('front.products.index') }}">
    <meta name="vitrin-suggest" content="{{ route('front.products.suggest') }}">
    <meta name="vitrin-login" content="{{ route('login') }}">

    {{-- Styles — ترتیب دقیق مطابق قالب ویترین --}}
    {{-- فاز ۲۸۶ — پیش‌بارگذاری دو وزن پرکاربرد وزیرمتن؛ چون font-display:swap است،
         متن با فونت جایگزین بلافاصله رندر می‌شود و این preload تعویض را جلو می‌اندازد --}}
    <link rel="preload" href="{{ theme_asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ theme_asset('fonts/vazirmatn/Vazirmatn-Black.woff2') }}" as="font" type="font/woff2" crossorigin>
    {{-- فونت وزیرمتن — میزبانی محلی (بدون وابستگی به CDN خارجی که روی برخی شبکه‌ها قطع می‌شود) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/vazirmatn.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/base.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/shop.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/blog.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/pages.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/profile.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/mobile.min.css') }}?v={{ config('front.version') }}">

    {{-- فاز ۲۸۸ — پل «اسمبل هوشمند»: پکیج با مارک‌آپ Bootstrap رندر می‌شود و
         تم ویترین بوت‌استرپ ندارد ⇒ چیدمان صفحهٔ /smart-assembly به‌هم می‌ریخت.
         این پل (گرید + ابزارها + بازطراحی sa-* در زبان طراحی ویترین) فقط روی
         خودِ صفحه بارگذاری می‌شود تا هیچ اثری روی بقیهٔ صفحات نداشته باشد. --}}
    @if(request()->is('smart-assembly') || request()->is('smart-assembly/*'))
        <link rel="stylesheet" href="{{ theme_asset('css/smart-assembly.min.css') }}?v={{ config('front.version') }}">
    @endif

    {{-- زیرساخت اعلان‌ها و ویجت شناور (فایل‌های مستقل با کلاس‌های مختص خودشان) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/notifications-popup.min.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/floating-widget.min.css') }}?v={{ config('front.version') }}">

    {{-- بازسازی کنتراست حالت تاریک ویجت‌ها — بعد از همهٔ CSSهای قالب تا ترتیب کاسکید حفظ شود --}}
    <link rel="stylesheet" href="{{ theme_asset('css/widgets-dark.min.css') }}?v={{ config('front.version') }}">

    {{-- فاز ۲۳۳ — پشتیبانی آیکون‌های چندکتابخانه‌ای:
         • Font Awesome (خودمیزبانی) — منوهای پکیج‌های افزودنی پنل مشتری
         • Material Icons (لینگچر، خودمیزبانی) — کلاس‌های .material-icons/.material-icons-outlined/...
         هر دو async تا رندر بلاک نشود. --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"></noscript>

    {{-- پوستهٔ رنگی پنل — بعد از همهٔ CSSها تا override کند --}}
    <style data-vitrin-appearance>
        :root {
            --red: {{ $vit_base }};
            --red-deep: {{ $vit_hover }};
            --red-soft: rgba({{ $vit_rgb }}, 0.10);
            --grad-red: linear-gradient(140deg, {{ $vit_base }}, {{ $vit_hover }});
            --grad-deep: linear-gradient(140deg, {{ $vit_hover }}, {{ $vit_base }} 65%);
            --shadow-red: 0 10px 20px -6px rgba({{ $vit_rgb }}, 0.55);
            @if(!empty($vit_font))
            --ink: {{ $vit_font }};
            @endif
        }
        html[data-theme="dark"] {
            --red: {{ $vit_dark_base }};
            --red-deep: {{ $vit_dark_hover }};
            --red-soft: rgba({{ $vit_rgb_dk }}, 0.17);
            --grad-red: linear-gradient(140deg, {{ $vit_dark_base }}, {{ $vit_dark_hover }});
            --grad-deep: linear-gradient(140deg, {{ $vit_dark_hover }}, {{ $vit_dark_base }} 65%);
            --shadow-red: 0 10px 26px -6px rgba({{ $vit_rgb_dk }}, 0.5);
            @if(!empty($vit_font_dark))
            --ink: {{ $vit_font_dark }};
            @endif
        }
    </style>

    {{-- فاز ۲۶۵ — کدهای سئو/آنالیتیکس مدیر (تنظیمات کلی: GTM، GA4،
         Meta Pixel، کدهای تأیید وب‌مسترها، کدهای هدر و اسکیمای JSON-LD)
         بعد از پوستهٔ رنگی تا CSS دلخواه مدیر آخرین حرف را بزند --}}
    @include('front::partials.seo-head')

    @stack('styles')
</head>

<body data-vitrin-page="{{ request()->route() ? request()->route()->getName() : '' }}">

    {{-- فاز ۲۶۵ — noscript گوگل تگ منیجر (درست بعد از باز شدن body) --}}
    @php
        $vitGtmVal = trim((string) option('info_gtm_id', ''));
        $vitGtmIsId = $vitGtmVal !== '' && !preg_match('/<(script|iframe|noscript)|function\s*\(|gtm\.js/i', $vitGtmVal);
    @endphp
    @if ($vitGtmIsId)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $vitGtmVal }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{-- هدر فروشگاه (سفارشی: صفحهٔ چک‌اوت و احراز هویت لایهٔ خودشان را دارند) --}}
    @include('front::partials.header')

    {{-- فاز ۲۳۷ — جای‌نگه‌دار ارتفاع منو: منو (hnav) لایهٔ شناور است و در
         جریان سند فضا نمی‌گیرد؛ این فاصله جای طبیعی منو در بالای صفحه را
         نگه می‌دارد تا محتوای اول صفحه زیر منو نرود --}}
    <div class="vit-nav-space" aria-hidden="true"></div>

    {{-- فاز ۲۸۵ — لندمارک اصلی صفحه (PageSpeed Accessiblity: «Document does not
         have a main landmark»): محتوای اصلی داخل <main> قرار می‌گیرد؛ main بلوکی
         است و چیدمان قبلی را نمی‌شکند --}}

    <main id="main-content">
    @yield('content')
    </main>

    {{-- ویجت شناور (تماس / ابزارک‌های ادمین) — زیرساخت مختص خودش --}}
    @include('front::partials.floating-widget')

    {{-- فوتر --}}
    @include('front::partials.footer')

    {{-- دکمهٔ «بازگشت به بالا» — رفتار در theme.js
         (فاز ۱۵ — به درخواست کاربر فعلاً مخفی شد؛ برای فعال‌شدن style="display:none" را بردارید) --}}
    <button class="to-top" aria-label="بازگشت به بالا" style="display:none"><svg class="ic ic20"><use href="#i-arrowup"/></svg></button>

    <script>
        var BASE_URL = "{{ route('front.index') }}";
        var IS_RTL = 1;
        var site_title = "{{ option('info_site_title', 'اوپاشاپ') }}";
        /* فاز ۲۳۳ — نشانی کتابخانهٔ آیکون‌ها برای theme.js (لود لِزی Lucide) */
        window.VITRIN_ICONS = {
            lucide: "{{ theme_asset('vendor/lucide/lucide.min.js') }}"
        };
    </script>

    {{-- اسکریپت‌های قالب ویترین + زیرساخت اعلان‌ها/ویجت شناور --}}
    {{-- فاز ۲۳۹ — اسکریپت‌های سراسری data-navigate-once دارند تا با هر ناوبری
         SPA دوباره اجرا نشوند؛ اتصال مجدد اجزا با window.vitrinReinit انجام می‌شود --}}
    {{-- فاز ۲۷۲ — jQuery برای پکیج‌ها (استوری، رگال لباس، ...) که به $ نیاز دارند --}}
    <script src="{{ theme_asset('js/jquery.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/theme.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/floating-widget.min.js') }}?v={{ config('front.version') }}"></script>
    <script src="{{ theme_asset('js/popup-notifications.min.js') }}?v={{ config('front.version') }}"></script>
    <script src="{{ theme_asset('js/profile.min.js') }}?v={{ config('front.version') }}"></script>
    {{-- فاز ۲۳۵/۲۴۴ — SPA پنل مشتری (ناوبری بدون رفرش) — data-navigate-once:
         interceptorهای document آن ماندگارند؛ ورود به پنل از فروشگاه هم اکنون
         نرم است (Livewire.navigate) و پس از تعویض صفحه، vit-spa.js با
         window.vitrinProfileSpaBoot این موتور را دوباره مسلح می‌کند --}}
    <script src="{{ theme_asset('js/profile-spa.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>

    {{-- فاز ۲۷۳/۲۷۴ — Bootstrap Modal shim برای پکیج‌ها (استوری، رگال لباس، ...)
         data-toggle="modal" + data-target="#id" را هندل می‌کند
         + $.fn.modal برای کدهایی که jQuery().modal() صدا می‌زنند --}}
    {{-- فاز ۲۸۱ — شیم حالا چرخهٔ کامل رویدادهای استاندارد بوت‌استرپ را هم منتشر می‌کند
         (show/shown/hide/hidden.bs.modal با قابلیت cancel). پکیج استوری ادامهٔ پخش را
         روی hidden.bs.modal مودال دیدگاه‌ها سوار کرده بود و چون شیم قبلی هیچ رویدادی
         منتشر نمی‌کرد، بعد از بستن نظرات، استوری برای همیشه متوقف می‌ماند. --}}
    <script>
    (function () {
        'use strict';
        if (window.bootstrap && window.bootstrap.Modal && window.bootstrap._vitShim) return;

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
            /* فاز ۲۸۹ — پس‌زمینه روی خودِ عنصر مودال ثبت می‌شود، نه روی نمونه.
               پکیج‌ها گاهی «new bootstrap.Modal(el)» می‌سازند و بستن از مسیر
               data-dismiss به getOrCreateInstance می‌رسد؛ اگر پس‌زمینه ملکِ نمونه
               بود، نمونهٔ دوم پس‌زمینهٔ نمونهٔ اول را نمی‌شناخت و کاور تیره برای
               همیشه می‌ماند (باگ صفحهٔ smart-assembly). با ثبت روی el هر دو
               نمونه همان پس‌زمینهٔ واحد را مدیریت می‌کنند. */
            if (!el._vitBackdrop || !el._vitBackdrop.parentNode) {
                var bd = document.createElement('div'); bd.className = 'modal-backdrop fade show';
                document.body.appendChild(bd);
                var self = this;
                bd.addEventListener('click', function () { self.hide(); });
                el._vitBackdrop = bd;
            }
            this._backdrop = el._vitBackdrop;
            el.classList.add('show'); el.style.display = 'flex';
            document.body.classList.add('modal-open'); document.body.style.overflow = 'hidden';
            fireModalEvent(el, 'shown.bs.modal', { relatedTarget: relatedTarget });
        };
        Modal.prototype.hide = function () {
            var el = this._el; if (!el) return;
            var bd = el._vitBackdrop || this._backdrop;
            /* حتی اگر مودال از مسیری دیگر (بدون show) بسته شده باشد،
               پس‌زمینهٔ بی‌صاحب باید پاک شود — ریشهٔ «صفحهٔ تیرهٔ مانده» */
            if (!el.classList.contains('show')) {
                if (bd && bd.parentNode) bd.parentNode.removeChild(bd);
                el._vitBackdrop = null; this._backdrop = null;
                return;
            }
            if (!fireModalEvent(el, 'hide.bs.modal')) return;
            el.classList.remove('show'); el.style.display = 'none';
            if (bd && bd.parentNode) bd.parentNode.removeChild(bd);
            el._vitBackdrop = null; this._backdrop = null;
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
        Modal.getInstance = function (el) { return el && el._vitModal || null; };
        Modal.getOrCreateInstance = function (el) {
            if (!el._vitModal) el._vitModal = new Modal(el);
            return el._vitModal;
        };
        window.bootstrap = window.bootstrap || {};
        window.bootstrap.Modal = Modal;
        window.bootstrap._vitShim = true;

        /* فاز ۲۷۴ — $.fn.modal برای پکیج استوری که $(el).modal('show') صدا می‌زند */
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

    {{-- فاز ۲۸۱ — ترمیم «ادامهٔ پخش استوری» بعد از بستن مودال دیدگاه‌ها
         پکیج استوری در hidden.bs.modal عرض نوار پیشرفت را «پیکسلی» می‌خواند
         و با عدد ۹۸ مقایسه می‌کند (در قاب ~۴۰۰px یعنی فقط ~۲۵٪ پیشرفت)؛
         بعد از آن ادامهٔ پخش بدون دلیل رد می‌شود. چون منطق پکیج داخل closure است،
         هنگام hide شدن مودال دیدگاه‌ها عرض fill موقتاً ۱٪ می‌شود تا چکِ پکیج پاس
         شود و خودِ پکیج پخش را از سر بگیرد (تصویر: تایمر، ویدیو: play). نوار
         پیشرفت در همان tick بعدی توسط خود پکیج به مقدار واقعی برمی‌گردد و
         چون مودال بدون انیمیشن بسته می‌شود، هیچ پرشی دیده نمی‌شود. --}}
    <script>
    (function () {
        'use strict';
        function bindVitStoryResumePatch() {
            if (!window.jQuery) return;
            var $ = window.jQuery;
            $('#storyCommentsModal').off('hide.bs.modal.vitStoryResume').on('hide.bs.modal.vitStoryResume', function () {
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
        if (document.readyState !== 'loading') { bindVitStoryResumePatch(); }
        else { document.addEventListener('DOMContentLoaded', bindVitStoryResumePatch); }
    })();
    </script>

    {{-- فاز ۲۷۶ — Lazy load استوری + stop media on modal close + mute rack --}}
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

        /* فاز ۲۷۶ — وقتی مودال بسته می‌شود، ویدیو/صدا متوقف شود */
        function stopModalMedia(modal) {
            if (!modal) return;
            modal.querySelectorAll('video').forEach(function (v) {
                v.pause(); v.currentTime = 0;
            });
            modal.querySelectorAll('audio').forEach(function (a) { a.pause(); a.currentTime = 0; });
            /* plyr players */
            if (window.Plyr) {
                modal.querySelectorAll('.plyr').forEach(function (el) {
                    if (el.plyr) { el.plyr.stop(); }
                });
            }
        }

        /* Hook into modal hide */
        document.addEventListener('click', function (e) {
            var dis = e.target.closest('[data-dismiss="modal"], [data-bs-dismiss="modal"]');
            if (dis) {
                var m = dis.closest('.modal');
                if (m) stopModalMedia(m);
            }
        });

        /* ESC key */
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                var modals = document.querySelectorAll('.modal.show');
                modals.forEach(function (m) { stopModalMedia(m); });
            }
        });

        /* فاز ۲۷۶ — کلیک روی backdrop مودال استوری → بسته شود */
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

        /* فاز ۲۷۶ — mute rack widget sound (صدای رگال لباس مدام پخش می‌شود) */
        function muteRackAudio() {
            document.querySelectorAll('.crw audio, .crw-frame audio').forEach(function (a) {
                a.muted = true; a.volume = 0;
            });
            /* Also stop any Audio objects created by rack JS */
            if (window.crwAudios) {
                window.crwAudios.forEach(function (a) { a.muted = true; a.volume = 0; a.pause(); });
            }
        }
        setTimeout(muteRackAudio, 1000);
        setTimeout(muteRackAudio, 3000);
        window.addEventListener('load', function () { setTimeout(muteRackAudio, 500); });
    })();
    </script>

    {{-- فاز ۲۸۴ — ارتفاع واقعیِ دیدنیِ viewport (--vit-vvp) برای قاب استوری و
         مودال‌های تمام‌صفحه. کروم اندروید با «آدرس‌بار پایینِ داینامیک»: وقتی نوار
         پیدا است، visualViewport.height کوتاه‌تر است ⇒ قاب استوری تا بالای نوار
         (لینک/محصول پین‌شده هرگز زیر نوار نمی‌رود)؛ وقتی با اسکرول نوار محو می‌شود
         ⇒ رویداد resize می‌آید ⇒ قاب خودکار فول می‌شود. فالبک بدون JS: همان
         ۱۰۰svh فاز ۲۸۲ در shop.css. --}}
    <script>
    (function () {
        'use strict';
        function vitSyncViewportVar() {
            try {
                var vv = window.visualViewport;
                var h = vv ? Math.round(vv.height) : 0;
                if (h > 0) {
                    document.documentElement.style.setProperty('--vit-vvp', h + 'px');
                }
            } catch (err) { /* بدون visualViewport هم فالبک svh کار می‌کند */ }
        }
        function vitBindViewportSync() {
            vitSyncViewportVar();
            var vv = window.visualViewport;
            if (vv && typeof vv.addEventListener === 'function') {
                vv.addEventListener('resize', vitSyncViewportVar);
                vv.addEventListener('scroll', vitSyncViewportVar);
            }
            window.addEventListener('resize', vitSyncViewportVar);
            window.addEventListener('orientationchange', vitSyncViewportVar);
            /* هنگام باز شدن مودال استوری/نظرات هم یک اندازه‌گیری تازه */
            ['show.bs.modal', 'shown.bs.modal'].forEach(function (evt) {
                document.addEventListener(evt, vitSyncViewportVar);
            });
        }
        if (document.readyState !== 'loading') { vitBindViewportSync(); }
        else { document.addEventListener('DOMContentLoaded', vitBindViewportSync); }
    })();
    </script>

    @stack('scripts-top-js')
    @stack('scripts')

    {{-- اسکریپت‌های دلخواه مدیر --}}
    {!! option('info_scripts') !!}

    {{-- فاز ۱۸۶ — گارد: اگر پکیج Livewire هنوز نصب نشده باشد، تگ خام در خروجی نمی‌آید --}}
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:scripts />
    @endif

    {{-- فاز ۲۳۹ — موتور SPA کل فروشگاه (intercept کلیک + Livewire.navigate)
         باید بعد از livewire:scripts باشد تا window.Livewire در دسترس باشد --}}
    @if (class_exists(\Livewire\Livewire::class))
        <script src="{{ theme_asset('js/vit-spa.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    @endif

    {{-- توست‌های سرور با موتور توست قالب ویترین --}}
    @if(session('toast-success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-success'))); });</script>
    @endif
    @if(session('toast-error'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-error'))); });</script>
    @endif
    @if(session('toast-warning'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-warning'))); });</script>
    @endif

    @include('front::partials.popup-message')

    {{-- فاز ۲۶۹ — PWA Service Worker Registration --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', function () {
                navigator.serviceWorker.register('{{ route("front.pwa.sw") }}', { scope: '/' })
                    .catch(function (e) { /* بی‌صدا */ });
            });
        }
    </script>

    {{-- فاز ۲۳۳ — زیرمجموعهٔ داینامیک گلیف‌های MDI استفاده‌شده در صفحه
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
