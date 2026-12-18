@php
    $cart = get_cart();

    /* فاز ۲۰۸ — پوستهٔ رنگی قالب (تنظیمات ظاهری پنل مدیریت):
       option «saniar_appearance» (JSON ساخت PaletteEngine) خوانده می‌شود و
       در <head> به‌صورت متغیرهای CSS تزریق می‌گردد تا کل تم فرانت با رنگ‌های
       پوستهٔ انتخابی رنگ بگیرد. اگر چیزی ذخیره نشده یا مقدار خراب باشد،
       payload پیش‌فرض (گرادیان اینستاگرامی) استفاده می‌شود. */
    $saniar_theme_cookie = $_COOKIE['saniar-theme'] ?? '';

    try {
        $saniar_appearance_state = \Themes\SaniarTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $saniar_appearance_error) {
        $saniar_appearance_state = null;
    }

    $saniar_appearance_payload = $saniar_appearance_state['payload'] ?? null;

    if (! is_array($saniar_appearance_payload) || empty($saniar_appearance_payload['base'])) {
        $saniar_appearance_payload = [
            'base'           => '#D62976',
            'hover'          => '#B4215F',
            'dark_base'      => '#E8468A',
            'dark_hover'     => '#F06AA5',
            'scale'          => [],
            'gradient'       => ['#F58529', '#DD2A7B', '#8134AF', '#515BD4'],
            'gradient_angle' => 45,
            'mode'           => 'light',
            'font_color'      => null,
            'font_color_dark' => null,
        ];
    }

    /* فاز ۱۹۲ — حالت روز/شب از کوکی (همراه localStorage) در سمت سرور:
       Livewire.navigate اتریبیوت‌های <html> را از HTML صفحهٔ جدید می‌گیرد؛
       اگر data-theme سمت سرور رندر نشود، بعد از هر ناوبری تم روشن می‌شد
       تا کاربر رفرش کند. اکنون کوکی saniar-theme مقدار اولیهٔ صحیح را
       هم در لود کامل و هم در ناوبری SPA تضمین می‌کند.

       فاز ۲۰۸ — حالت پیش‌فرض سایت از تنظیمات ظاهری پنل: کوکی/انتخابِ
       قبلیِ کاربر مقدم است؛ فقط وقتی کوکی‌ای نیست، انتخاب مدیر
       (روشن/تیره در کارت «ظاهر و رنگ‌بندی») ملاک می‌شود. */
    if ($saniar_theme_cookie === 'dark') {
        $saniar_theme_attr = 'dark';
    } elseif ($saniar_theme_cookie === 'light') {
        $saniar_theme_attr = 'light';
    } else {
        $saniar_theme_attr = ($saniar_appearance_payload['mode'] ?? 'light') === 'dark' ? 'dark' : 'light';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $saniar_theme_attr }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- حالت روز/شب: مقداردهی قبل از رندر برای جلوگیری از فلش --}}
    {{-- فاز ۲۱۴ اصلاحیه ۲ — theme-init به‌صورت inline (فایل روی هاست ۴۰۴ می‌شد) --}}
    <script>
/* ============================================================
   SaniarTheme — theme-init.js
   ابتدایی‌ساز حالت روز/شب — در <head> و پیش از رندر لود می‌شود
   تا اگر کاربر حالت شب را انتخاب کرده بود، صفحه از همان قاب
   اول تیره رندر شود (بدون چشمک/فلش پس‌زمینهٔ روشن).
   هیچ وابستگی به DOM ندارد؛ فقط attribute روی <html> می‌گذارد.

   فاز ۱۹۲ — رفع «تم روشن بعد از ناوبری تا رفرش»:
   • منبع اولیه: کوکی saniar-theme (سمت سرور روی <html> رندر شده)؛
     اگر کوکی نبود، localStorage مرجع است.
   • بعد از هر ناوبری SPA مقدار هم دوباره اعمال می‌شود (حتی اگر
     morph اتریبیوت <html> را به مقدار پیش‌فرض برگرداند).
   ============================================================ */
(function () {
    'use strict';

    function currentTheme() {
        var theme = 'light';

        try {
            if (document.documentElement.getAttribute('data-theme') === 'dark') {
                theme = 'dark';
            }
            theme = localStorage.getItem('saniar-theme') === 'dark' ? 'dark'
                : (localStorage.getItem('saniar-theme') === 'light' ? 'light' : theme);
        } catch (e) { /* localStorage در دسترس نیست — مقدار سرور/پیش‌فرض */ }

        return theme;
    }

    function applyTheme() {
        document.documentElement.setAttribute('data-theme', currentTheme());
    }

    /* اجرای اولیه (قبل از رندر بادی) */
    applyTheme();

    /* فاز ۱۹۲ — همگرایی: اگر کوکی با localStorage فرق دارد یا نبود،
       کوکی همگام شود تا رندر سمت سرور ناوبری‌های بعدی هم درست باشد */
    try {
        if (document.cookie.indexOf('saniar-theme=' + currentTheme()) === -1) {
            document.cookie = 'saniar-theme=' + currentTheme() +
                ';path=/;max-age=31536000;SameSite=Lax';
        }
    } catch (e) { /* کوکی در دسترس نیست */ }

    /* فاز ۱۹۲ — پس از هر ناوبری SPA هم اعمال شود (بelt & suspenders
       برای وقتی کوکی/سرور مقدار درست را رندر نکرده باشد) */
    if (window.Livewire) {
        document.addEventListener('livewire:navigated', applyTheme);
    }
})();
    </script>
    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('images/logo-default.png')) }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ option('info_icon', theme_asset('images/logo-default.png')) }}">

    {{-- SEO & Robots --}}
    <meta name="robots" content="{{ $robots ?? 'index, follow' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="Auth" content="@auth('web') Yes @else No @endauth">
    <meta name="description" content="{{ $description ?? option('info_short_description') }}">

    {{-- Canonical URL (مهم) --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph (پایه - برای صفحه اصلی) --}}
    <meta property="og:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'او پی شاپ') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ option('info_site_title', 'او پی شاپ') }}">
    <meta property="og:description" content="{{ $description ?? option('info_short_description') }}">
    @php $ogImage = $og_image ?? option('info_logo', theme_asset('images/logo-default.png')); @endphp
    <meta property="og:image" content="{{ $ogImage }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@isset($title){{ $title }} | @endisset{{ option('info_site_title', 'او پی شاپ') }}">
    <meta name="twitter:description" content="{{ $description ?? option('info_short_description') }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    {{-- Dynamic Meta Tags from Pages --}}
    @stack('meta')

    {{-- Title --}}
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ option('info_site_title', 'او پی شاپ') }}</title>

    {{-- اندپوینت جستجوی زنده برای JS هدر --}}
    <meta name="saniar-ajax-search" content="{{ route('front.products.index') }}">
    {{-- اندپوینت جستجوی لحظه‌ای پیشرفته (محصولات/دسته‌بندی/برند) --}}
    <meta name="saniar-suggest" content="{{ route('front.products.suggest') }}">
    {{-- فاز ۱۸۵ — صفحهٔ ورود برای هدایت مهمان‌ها (علاقه‌مندی و …) --}}
    <meta name="saniar-login" content="{{ route('login') }}">

    {{-- Styles --}}
    @stack('befor-styles')

    {{-- فاز ۲۲۴ — بهینه‌سازی رندر:
         ۱) preconnect برای مبدأهای تحلیلی بیرونی فقط وقتی فعال‌اند
         ۲) CSSهای «غیرحیاتی» (افکت/ویجت‌های گوشه/توست/ادمین) به‌صورت
            async با ترفند media=print→all لود می‌شوند؛ دیگر رندر اولیه
            را بلاک نمی‌کنند. با noscript فالبک کامل حفظ شده است. --}}
    @php
        $snr_gtm_id = option('info_gtm_id', '');
        $snr_meta_pixel = option('info_meta_pixel', '');
    @endphp
    @if(!empty($snr_gtm_id))
        <link rel="preconnect" href="https://www.googletagmanager.com" crossorigin>
        <link rel="preconnect" href="https://www.google-analytics.com" crossorigin>
    @endif
    @if(!empty($snr_meta_pixel))
        <link rel="preconnect" href="https://connect.facebook.net" crossorigin>
    @endif

    {{-- خودمیزبانی FA: cdnjs روی IPهای ایران کند است — فاز ۲۲۴: async
         (آیکون‌های FA فقط نوار ادمین و ویجت شناور را می‌پوشانند) --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"></noscript>

    {{-- فاز ۲۶۲ — پشتیبانی از آیکون‌های Lucide / Material Design Icons / Font Awesome:
         پنل مدیریت به مدیر اجازه می‌دهد آیکون منو/دسته/ابزارک را از هر سه کتابخانه انتخاب کند.
         FA بالا لود شد؛ MDI CSS اضافه می‌شود تا کلاس‌های mdi mdi-* در فرانت رندر شوند.
         Lucide به‌صورت SVG inline توسط IconRegistry::render() رندر می‌شود (بدون نیاز به JS). --}}
    <link rel="stylesheet" href="{{ theme_asset('css/materialdesignicons.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('css/materialdesignicons.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('css/material-icons.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('css/material-icons.css') }}"></noscript>

    {{-- سانیار — CSS تمپلیت (ترتیب دقیق مطابق index.html) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/bootstrap.rtl.min.css') }}">
    {{-- افکت موجی دکمه‌ها — صرفاً تزئینی، async --}}
    <link rel="stylesheet" href="{{ theme_asset('plugin/waves/waves.min.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('plugin/waves/waves.min.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('plugin/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/timer/timer.css') }}">
    {{-- شمارندهٔ محصول (تک‌صفحه) — async --}}
    <link rel="stylesheet" href="{{ theme_asset('plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v=194">
    <link rel="stylesheet" href="{{ theme_asset('css/responsive.css') }}?v=178">

    {{-- فاز ۲۸۸ — پولیش «اسمبل هوشمند»: هم‌رنگی پکیج با قالب + حالت شب + مودال.
         فقط روی خودِ صفحه بارگذاری می‌شود تا هیچ اثری روی بقیهٔ صفحات نداشته باشد. --}}
    @if(request()->is('smart-assembly') || request()->is('smart-assembly/*'))
        <link rel="stylesheet" href="{{ theme_asset('css/smart-assembly.min.css') }}?v={{ config('front.version') }}">
    @endif

    {{-- اسلایدر owl در ویجت‌های پنل کاربری استفاده می‌شود؛
         بدون این CSS آفست افقی تمام‌صفحه ایجاد می‌شد --}}
    <link rel="stylesheet" href="{{ theme_asset('css/owl.carousel.min.css') }}">

    {{-- اصلاحات ظاهری ریز (هدر/محصول/صفحات) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/theme-header.css') }}?v=172">
    <link rel="stylesheet" href="{{ theme_asset('css/theme-product.css') }}?v=21">
    <link rel="stylesheet" href="{{ theme_asset('css/theme-pages.css') }}?v=3">

    {{-- /۱۵۸ — حالت شب (دارک مود) — بعد از همهٔ استایل‌ها تا بتواند بازنویسی کند --}}
    <link rel="stylesheet" href="{{ theme_asset('css/theme-dark.css') }}?v=38">

    {{-- CSS عملکردی مشترک — توست‌ها و ویجت تماس: async (غیرحیاتی برای رندر اولیه) --}}
    <link rel="stylesheet" href="{{ theme_asset('js/plugins/toastr/toastr.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('js/plugins/toastr/toastr.css') }}"></noscript>
    <link rel="stylesheet" href="{{ theme_asset('plugin/rasta-contact/style.css') }}"
          media="print" onload="this.media='all'; this.onload=null;">
    <noscript><link rel="stylesheet" href="{{ theme_asset('plugin/rasta-contact/style.css') }}"></noscript>

    {{-- فاز ۱۹۴ — CSS ویجت شناور و پیام popup به head منتقل شد:
         قبلاً <link> داخل body بود؛ در morph لایووایر لحظه‌ای حذف/جایگزین می‌شد
         و تا اعمال مجدد CSS، پنل ویجت (که با opacity:0 مخفی می‌شود) کاملاً
         دیده می‌شد و سپس با ترنزیشن جمع می‌شد — همان «باز و بسته شدن خودکار»
         ویجت پشتیبانی پس از هر ناوبری SPA (حتی دوبار). در head، mergeNewHead
         تگ یکسان را dedupe می‌کند و هرگز unload نمی‌شود. --}}
    <link rel="stylesheet" href="{{ theme_asset('css/floating-widget.css') }}?v=176">
    <link rel="stylesheet" href="{{ theme_asset('css/notifications-popup.css') }}?v=2">

    @php
        /* فاز ۲۰۸ — ساخت CSS پوستهٔ رنگی.
           بعد از theme-dark.css می‌آید تا هم :root و هم نسخهٔ تیره بازنویسی شود؛
           و قبل از info_header_codes تا CSS سفارشی مدیر همچنان آخرین حرف را بزند.
           کل تم (۸۳+ مصرف var(--main-color-one) و هدر/محصول/حالت شب) با همین
           چند متغیر یک‌جا رنگ می‌گیرد — بدون دست‌زدن به کلاس‌ها.

           فاز ۲۱۰ —
             • ‎--main-color-one-rgb: برای همهٔ سایه/پس‌زمینه‌های rgba(39,95,224,…)
               که در CSSهای قالب هاردکد بودند (محصول/پنل کاربر/برندها/نتیجهٔ
               پرداخت) — با تغییر پوسته همه هم‌رنگ می‌شوند.
             • ‎--color-site: رنگ فونت (متن) سایت از تنظیمات ظاهری؛ جدا برای
               حالت روشن و تم شب. خالی بودن = پیش‌فرض قالب (بدون بازنویسی). */
        $sa_payload = $saniar_appearance_payload;
        $sa_gradient = 'linear-gradient(' . (int) ($sa_payload['gradient_angle'] ?? 135) . 'deg, '
            . implode(', ', $sa_payload['gradient'] ?? ['#D62976']) . ')';

        try {
            $sa_engine = \Themes\SaniarTheme\src\Support\PaletteEngine::class;
            $sa_rgb = $sa_engine::hexToRgbString($sa_payload['base'] ?? '#D62976');
            $sa_rgb_dark = $sa_engine::hexToRgbString($sa_payload['dark_base'] ?? ($sa_payload['base'] ?? '#D62976'));
        } catch (\Throwable $sa_rgb_error) {
            $sa_rgb = '214, 41, 118';
            $sa_rgb_dark = $sa_rgb;
        }

        $sa_font_color = $sa_payload['font_color'] ?? null;
        $sa_font_color_dark = $sa_payload['font_color_dark'] ?? null;
    @endphp
    <style id="saniar-appearance-vars">
        :root {
            --main-color-one: {{ $sa_payload['base'] }};
            --main-color-one-hover: {{ $sa_payload['hover'] }};
            --main-color-one-shadow: {{ $sa_payload['base'] }}31;
            --main-color-one-rgb: {{ $sa_rgb }};
            --st-gradient: {{ $sa_gradient }};
@if (! empty($sa_payload['scale']) && is_array($sa_payload['scale']))
@foreach ($sa_payload['scale'] as $sa_step => $sa_hex)
            --st-primary-{{ $sa_step }}: {{ $sa_hex }};
@endforeach
@endif
@if ($sa_font_color)
            --color-site: {{ $sa_font_color }};
@endif
        }

        html[data-theme="dark"] {
            --main-color-one: {{ $sa_payload['dark_base'] ?? $sa_payload['base'] }};
            --main-color-one-hover: {{ $sa_payload['dark_hover'] ?? $sa_payload['hover'] }};
            --main-color-one-shadow: {{ $sa_payload['dark_base'] ?? $sa_payload['base'] }}31;
            --main-color-one-rgb: {{ $sa_rgb_dark }};
@if ($sa_font_color_dark)
            --color-site: {{ $sa_font_color_dark }};
@endif
        }

        {{-- ابزارهای گرادیان پالت برای بخش‌های ویژهٔ قالب --}}
        .st-gradient {
            background-image: var(--st-gradient) !important;
        }

        .st-gradient-text {
            background-image: var(--st-gradient);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }
    </style>

    {{-- فاز ۲۱۴ اصلاحیه ۲ — دارایی‌های حیاتی inline تا خرابیِ دیپلوی assets هرگز فرانت را نشکند --}}
    <style id="snr-critical-inline">
    /* ============================================================
       بلوک حیاتی سانیار — مستقیماً داخل خودِ صفحه رندر می‌شود.
       چرا؟ روی هاست، فرآیند دیپلوی برخی پوشه‌های دارایی را منتقل نمی‌کند و
       فونت آیکون‌ها/فونت فارسی ۴۰۴ می‌شدند؛ نتیجه: همبرگر منو، آیکون‌های
       هدر، منوی پایین موبایل و سبد خرید ناپدید می‌شدند.
       این بلوک مستقل از فایل‌های سرور کار می‌کند (فونت‌ها base64 داخل خود صفحه).
       ============================================================ */

    /* ---------- ۱) bootstrap-icons (فونت زیرمجموعه + گلیف‌ها) ---------- */
    @font-face {
        font-display: block;
        font-family: "bootstrap-icons";
        src: url(data:font/woff2;base64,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) format("woff2");
    }

    /* قواعد پایهٔ .bi — مطابق bootstrap-icons.css رسمی */
.bi::before,
[class^="bi-"]::before,
[class*=" bi-"]::before {
  display: inline-block;
  font-family: bootstrap-icons !important;
  font-style: normal;
  font-weight: normal !important;
  font-variant: normal;
  text-transform: none;
  line-height: 1;
  vertical-align: -.125em;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

    /* گلیف‌های استفاده‌شده در قالب/منوها (182 آیکون) */
    .bi-activity::before { content: "\f66b"; }
    .bi-alarm::before { content: "\f102"; }
    .bi-archive::before { content: "\f10d"; }
    .bi-arrow-clockwise::before { content: "\f116"; }
    .bi-arrow-counterclockwise::before { content: "\f117"; }
    .bi-arrow-down::before { content: "\f128"; }
    .bi-arrow-left::before { content: "\f12f"; }
    .bi-arrow-left-right::before { content: "\f12b"; }
    .bi-arrow-repeat::before { content: "\f130"; }
    .bi-arrow-right::before { content: "\f138"; }
    .bi-arrow-right-square::before { content: "\f137"; }
    .bi-arrow-up::before { content: "\f148"; }
    .bi-arrow-up-short::before { content: "\f145"; }
    .bi-award::before { content: "\f154"; }
    .bi-award-fill::before { content: "\f153"; }
    .bi-bag::before { content: "\f179"; }
    .bi-bag-check::before { content: "\f171"; }
    .bi-bag-check-fill::before { content: "\f170"; }
    .bi-bag-heart::before { content: "\f705"; }
    .bi-bank::before { content: "\f62e"; }
    .bi-bar-chart::before { content: "\f17e"; }
    .bi-basket::before { content: "\f180"; }
    .bi-basket2::before { content: "\f182"; }
    .bi-bell::before { content: "\f18a"; }
    .bi-bell-slash::before { content: "\f631"; }
    .bi-book::before { content: "\f194"; }
    .bi-bounding-box-circles::before { content: "\f1b5"; }
    .bi-box::before { content: "\f1c8"; }
    .bi-box-arrow-down::before { content: "\f1b9"; }
    .bi-box-arrow-in-left::before { content: "\f1bd"; }
    .bi-box-seam::before { content: "\f1c7"; }
    .bi-calendar2-week::before { content: "\f209"; }
    .bi-calendar3::before { content: "\f214"; }
    .bi-card-list::before { content: "\f227"; }
    .bi-card-text::before { content: "\f228"; }
    .bi-cart-check::before { content: "\f23a"; }
    .bi-cart-plus::before { content: "\f23f"; }
    .bi-cash-coin::before { content: "\f632"; }
    .bi-chat::before { content: "\f268"; }
    .bi-chat-dots::before { content: "\f24a"; }
    .bi-chat-left-text::before { content: "\f252"; }
    .bi-chat-square::before { content: "\f265"; }
    .bi-chat-square-dots::before { content: "\f25f"; }
    .bi-chat-square-text::before { content: "\f264"; }
    .bi-check::before { content: "\f26e"; }
    .bi-check-circle::before { content: "\f26b"; }
    .bi-check-lg::before { content: "\f633"; }
    .bi-check2::before { content: "\f272"; }
    .bi-check2-all::before { content: "\f26f"; }
    .bi-chevron-double-left::before { content: "\f27f"; }
    .bi-chevron-double-right::before { content: "\f280"; }
    .bi-chevron-down::before { content: "\f282"; }
    .bi-chevron-left::before { content: "\f284"; }
    .bi-chevron-right::before { content: "\f285"; }
    .bi-chevron-up::before { content: "\f286"; }
    .bi-circle-fill::before { content: "\f287"; }
    .bi-clipboard-check::before { content: "\f28b"; }
    .bi-clock::before { content: "\f293"; }
    .bi-clock-fill::before { content: "\f291"; }
    .bi-clock-history::before { content: "\f292"; }
    .bi-cloud-arrow-up::before { content: "\f297"; }
    .bi-collection::before { content: "\f2cc"; }
    .bi-controller::before { content: "\f2d4"; }
    .bi-copy::before { content: "\f759"; }
    .bi-credit-card::before { content: "\f2dc"; }
    .bi-credit-card-2-back::before { content: "\f2d8"; }
    .bi-credit-card-2-front::before { content: "\f2da"; }
    .bi-credit-card-2-front-fill::before { content: "\f2d9"; }
    .bi-cup-hot::before { content: "\f7eb"; }
    .bi-dash::before { content: "\f2ea"; }
    .bi-dash-lg::before { content: "\f63b"; }
    .bi-download::before { content: "\f30a"; }
    .bi-envelope::before { content: "\f32f"; }
    .bi-envelope-exclamation::before { content: "\f692"; }
    .bi-envelope-open::before { content: "\f32e"; }
    .bi-exclamation-circle::before { content: "\f333"; }
    .bi-exclamation-triangle::before { content: "\f33b"; }
    .bi-exclamation-triangle-fill::before { content: "\f33a"; }
    .bi-eye::before { content: "\f341"; }
    .bi-eye-fill::before { content: "\f33e"; }
    .bi-eye-slash::before { content: "\f340"; }
    .bi-facebook::before { content: "\f344"; }
    .bi-film::before { content: "\f3c3"; }
    .bi-fire::before { content: "\f7f6"; }
    .bi-funnel::before { content: "\f3e1"; }
    .bi-gem::before { content: "\f3e6"; }
    .bi-geo-alt::before { content: "\f3e8"; }
    .bi-geo-alt-fill::before { content: "\f3e7"; }
    .bi-gift::before { content: "\f3ec"; }
    .bi-graph-up-arrow::before { content: "\f673"; }
    .bi-grid::before { content: "\f3fc"; }
    .bi-grid-fill::before { content: "\f3fb"; }
    .bi-hand-thumbs-down::before { content: "\f405"; }
    .bi-hand-thumbs-up::before { content: "\f407"; }
    .bi-hand-thumbs-up-fill::before { content: "\f406"; }
    .bi-hash::before { content: "\f40a"; }
    .bi-headphones::before { content: "\f413"; }
    .bi-headset::before { content: "\f414"; }
    .bi-heart::before { content: "\f417"; }
    .bi-heart-fill::before { content: "\f415"; }
    .bi-hourglass-split::before { content: "\f41f"; }
    .bi-house::before { content: "\f425"; }
    .bi-house-door::before { content: "\f423"; }
    .bi-image::before { content: "\f42a"; }
    .bi-images::before { content: "\f42b"; }
    .bi-inbox::before { content: "\f42d"; }
    .bi-info-circle::before { content: "\f431"; }
    .bi-instagram::before { content: "\f437"; }
    .bi-journal-richtext::before { content: "\f443"; }
    .bi-journal-text::before { content: "\f444"; }
    .bi-key::before { content: "\f44f"; }
    .bi-lightning-charge-fill::before { content: "\f46c"; }
    .bi-link-45deg::before { content: "\f470"; }
    .bi-linkedin::before { content: "\f472"; }
    .bi-list::before { content: "\f479"; }
    .bi-lock::before { content: "\f47b"; }
    .bi-lock-fill::before { content: "\f47a"; }
    .bi-megaphone::before { content: "\f484"; }
    .bi-moon-stars::before { content: "\f496"; }
    .bi-newspaper::before { content: "\f4a3"; }
    .bi-palette2::before { content: "\f4b2"; }
    .bi-patch-check-fill::before { content: "\f4b5"; }
    .bi-patch-question::before { content: "\f4be"; }
    .bi-pause-fill::before { content: "\f4c3"; }
    .bi-pencil::before { content: "\f4cb"; }
    .bi-pencil-square::before { content: "\f4ca"; }
    .bi-people::before { content: "\f4d0"; }
    .bi-person::before { content: "\f4e1"; }
    .bi-person-check::before { content: "\f4d6"; }
    .bi-person-circle::before { content: "\f4d7"; }
    .bi-person-gear::before { content: "\f8a7"; }
    .bi-person-plus::before { content: "\f4dd"; }
    .bi-phone::before { content: "\f4e7"; }
    .bi-pin-map::before { content: "\f64c"; }
    .bi-play-btn-fill::before { content: "\f4f0"; }
    .bi-play-circle-fill::before { content: "\f4f2"; }
    .bi-play-fill::before { content: "\f4f4"; }
    .bi-plus::before { content: "\f4fe"; }
    .bi-plus-circle::before { content: "\f4fa"; }
    .bi-plus-lg::before { content: "\f64d"; }
    .bi-printer::before { content: "\f501"; }
    .bi-qr-code::before { content: "\f6ae"; }
    .bi-question-circle::before { content: "\f505"; }
    .bi-receipt::before { content: "\f50f"; }
    .bi-receipt-cutoff::before { content: "\f50e"; }
    .bi-reply::before { content: "\f520"; }
    .bi-rulers::before { content: "\f523"; }
    .bi-search::before { content: "\f52a"; }
    .bi-send::before { content: "\f6c0"; }
    .bi-send-fill::before { content: "\f6b9"; }
    .bi-share::before { content: "\f52e"; }
    .bi-shield-check::before { content: "\f52f"; }
    .bi-shield-lock::before { content: "\f538"; }
    .bi-shop::before { content: "\f543"; }
    .bi-slash-circle::before { content: "\f567"; }
    .bi-sort-down::before { content: "\f575"; }
    .bi-speedometer2::before { content: "\f580"; }
    .bi-stack::before { content: "\f585"; }
    .bi-star::before { content: "\f588"; }
    .bi-star-fill::before { content: "\f586"; }
    .bi-star-half::before { content: "\f587"; }
    .bi-stars::before { content: "\f589"; }
    .bi-sun::before { content: "\f5a2"; }
    .bi-tag::before { content: "\f5b0"; }
    .bi-tag-fill::before { content: "\f5af"; }
    .bi-telegram::before { content: "\f5b3"; }
    .bi-telephone::before { content: "\f5c1"; }
    .bi-telephone-fill::before { content: "\f5b4"; }
    .bi-three-dots-vertical::before { content: "\f5d3"; }
    .bi-ticket-detailed::before { content: "\f6c7"; }
    .bi-ticket-perforated::before { content: "\f6ca"; }
    .bi-trash::before { content: "\f5de"; }
    .bi-trash-fill::before { content: "\f5dd"; }
    .bi-trash3::before { content: "\f78b"; }
    .bi-truck::before { content: "\f5ea"; }
    .bi-twitter::before { content: "\f5ef"; }
    .bi-wallet2::before { content: "\f615"; }
    .bi-whatsapp::before { content: "\f618"; }
    .bi-x::before { content: "\f62a"; }
    .bi-x-circle::before { content: "\f623"; }
    .bi-x-circle-fill::before { content: "\f622"; }
    .bi-x-lg::before { content: "\f659"; }

    /* ---------- ۲) Material Design Icons (اعلان‌های هدر) ---------- */
    @font-face {
        font-display: block;
        font-family: "Material Design Icons";
        src: url(data:font/woff2;base64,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) format("woff2");
    }

    .mdi:before,
.mdi-set {
  display: inline-block;
  font: normal normal normal 24px/1 "Material Design Icons";
  font-size: inherit;
  text-rendering: auto;
  line-height: inherit;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

    /* گلیف‌های mdi استفاده‌شده (33 آیکون) */
    .mdi-bell-off-outline::before { content: "\fa90"; }
    .mdi-bell-outline::before { content: "\f09c"; }
    .mdi-bell-ring::before { content: "\f09e"; }
    .mdi-bell-ring-outline::before { content: "\f09f"; }
    .mdi-chart-line::before { content: "\f12a"; }
    .mdi-check::before { content: "\f12c"; }
    .mdi-check-circle-outline::before { content: "\f5e1"; }
    .mdi-chevron-down::before { content: "\f140"; }
    .mdi-chevron-left::before { content: "\f141"; }
    .mdi-chevron-right::before { content: "\f142"; }
    .mdi-clock::before { content: "\f953"; }
    .mdi-clock-outline::before { content: "\f150"; }
    .mdi-comment-text-outline::before { content: "\f189"; }
    .mdi-compare::before { content: "\f18a"; }
    .mdi-content-copy::before { content: "\f18f"; }
    .mdi-content-save-outline::before { content: "\f817"; }
    .mdi-delete-outline::before { content: "\f9e6"; }
    .mdi-heart-outline::before { content: "\f2d5"; }
    .mdi-help::before { content: "\f2d6"; }
    .mdi-information-outline::before { content: "\f2fd"; }
    .mdi-linkedin::before { content: "\f33b"; }
    .mdi-loading::before { content: "\f771"; }
    .mdi-lock::before { content: "\f33e"; }
    .mdi-minus::before { content: "\f374"; }
    .mdi-refresh::before { content: "\f450"; }
    .mdi-share-variant::before { content: "\f497"; }
    .mdi-sort::before { content: "\f4ba"; }
    .mdi-storefront::before { content: "\f00ec"; }
    .mdi-telegram::before { content: "\f501"; }
    .mdi-thumb-down-outline::before { content: "\f512"; }
    .mdi-thumb-up-outline::before { content: "\f514"; }
    .mdi-twitter::before { content: "\f544"; }
    .mdi-whatsapp::before { content: "\f5a3"; }

    /* ---------- ۳) فونت فارسی (IRANYekan FaNum) ----------
       فاز ۲۲۴ — فونت‌های فارسی به فایل خارجی منتقل شدند:
       قبلاً main-font (وoo≈۳۳KB) و title-font (≈۲۵KB) به‌صورت base64 داخل
       HTML رندر می‌شدند؛ یعنی ~۷۸KB payload اضافه به‌ازای «هر» صفحه —
       و چون لایووایر در ناوبری SPA کل HTML را دوباره می‌گیرد، این فونت‌ها
       با هر ناوبری هم دوباره دانلود می‌شدند و کش مرورگر هیچ استفاده‌ای نداشت.
       اکنون از فایل‌های موجود در تم (plugin/iran-yekan) که style.css از قبل
       @font-face خارجی برایشان دارد لود می‌شوند: یک‌بار دانلود، کش دائمی،
       و HTML خروجی ~۷۸KB سبک‌تر. پیش‌بارگیری با <link rel=preload> بالای head
       انجام می‌شود تا فاصلهٔ FOUT به حداقل برسد. */
    </style>

    {{-- فاز ۲۲۴ — پیش‌بارگیری فونت‌های فارسی (فایل خارجی، cacheable) --}}
    <link rel="preload" as="font" type="font/woff" crossorigin
          href="{{ theme_asset('plugin/iran-yekan/iranyekanwebregularfanum.woff') }}">
    <link rel="preload" as="font" type="font/woff2" crossorigin
          href="{{ theme_asset('plugin/iran-yekan/IRANSansWeb-FaNum-Black.woff2') }}">

    {{-- فاز ۲۲۶ — info_header_codes به پارشیال seo-head منتقل شد تا همهٔ کدهای
         سئو/آنالیتیکس در یکجا متمرکز باشند و دوبار لود نشوند. --}}

    @if(auth('adminPanel')->check())
        <link rel="stylesheet" href="{{ theme_asset('css/admin-loggedin-navbar.css') }}?v=3">
    @endif

    {{-- آیکون‌های اعلان‌ها (mdi) — فقط برای کاربر وارد شده تا رندر هدر کند نشود --}}
    @if(auth('web')->check())
        <link rel="stylesheet" href="{{ theme_asset('css/materialdesignicons.css?v=3') }}">
    @endif

    {{-- فاز ۲۲۴ — آیکون‌های متریال گوگل (پکیج‌ها): self-hosted بدون تحریم CDN --}}
    <link rel="stylesheet" href="{{ theme_asset('css/material-icons.css?v=1') }}">

    @stack('styles')

    {{-- فاز ۲۲۶ — GTM/Pixel/header_codes/JSON-LD همه در یک پارشیال: front::partials.seo-head
         (قبلاً اینجا inline بودند و با seo-head تداخل ایجاد می‌کردند) --}}

    @if(function_exists('module_is_active') && module_is_active('SeoAudit'))
        {!! app(\Modules\SeoAudit\Services\BreadcrumbsService::class)->render() !!}
    @endif

    {{-- فاز ۲۶۵ — کدهای سئوی تازهٔ تنظیمات کلی (GA4، GTM، Pixel، تأیید وب‌مسترها، JSON-LD، header_codes) --}}
    @include('front::partials.seo-head')

</head>

<body>
@if(auth('adminPanel')->check())
    {{-- کلاس‌های قدیمی main-menu/dt-sl حذف شدند: JS مگامنو روی این نوار
         اعمال می‌شد و منوها بعد از هاور باز می‌ماندند + بک‌گراند سفید می‌گرفتند --}}
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark admin-loggedin-navbar">
        <div class="container-fluid">

            <ul class="list float-right hidden-md new-list-menu">

                {{-- منوی محصولات --}}
                @if(auth('adminPanel')->user()->can('products'))
                    <li class="list-item list-item-has-children menu-col-1">
                        <a class="nav-link" >محصولات</a>
                        <ul class="sub-menu nav">
                            @if(auth('adminPanel')->user()->can('products.index'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.products.index') }}"><i
                                            class="fa-solid fa-list"></i> لیست محصولات</a>
                                </li>
                            @endif
                            @if(auth('adminPanel')->user()->can('products.create'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.products.create') }}"><i
                                            class="fa-solid fa-plus"></i> ایجاد محصول جدید</a>
                                </li>
                            @endif
                            @if(auth('adminPanel')->user()->can('products.category'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.categories.product') }}"><i
                                            class="fa-solid fa-tags"></i> دسته بندی ها</a>
                                </li>
                            @endif
                            @if(auth('adminPanel')->user()->can('products.brands'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.brands.index') }}"><i
                                            class="fa-solid fa-trademark"></i> برندها</a>
                                </li>
                            @endif
                            @if(auth('adminPanel')->user()->can('products.comments'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.comments.products') }}"><i
                                            class="fa-solid fa-comment"></i> دیدگاه ها</a>
                                </li>
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.reviews.index') }}"><i
                                            class="fa-solid fa-question-circle"></i> پرسش و پاسخ ها</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                {{-- منوی مقالات --}}
                @if(auth('adminPanel')->user()->can('posts'))
                    <li class="list-item list-item-has-children menu-col-1">
                        <a class="nav-link" >مقالات</a>
                        <ul class="sub-menu nav">
                            @if(auth('adminPanel')->user()->can('posts.index'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.posts.index') }}"><i
                                            class="fa-solid fa-newspaper"></i> لیست مقالات</a>
                                </li>
                            @endif

                            @if(auth('adminPanel')->user()->can('posts.create'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.posts.create') }}"><i
                                            class="fa-solid fa-plus"></i> ایجاد مقاله جدید</a>
                                </li>
                            @endif

                            @if(auth('adminPanel')->user()->can('posts.category'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.categories.post') }}"><i
                                            class="fa-solid fa-tags"></i> دسته بندی ها</a>
                                </li>
                            @endif
                            @if(auth('adminPanel')->user()->can('posts.comments'))
                                <li class="list-item">
                                    <a class="nav-link" href="{{ route('np.comments.posts') }}"><i
                                            class="fa-solid fa-comment"></i> دیدگاه ها</a>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endif

                @if(auth('adminPanel')->user()->can('settings.information'))
                    <li class="list-item">
                        <a class="nav-link" href="{{ route('np.settings.information') }}"> تنظیمات</a>
                    </li>
                @endif
                @if(auth('adminPanel')->user()->can('themes.settings'))
                    <li class="list-item">
                        <a class="nav-link" href="{{ route('np.widgets.index') }}"> ویرایش صفحه</a>
                    </li>
                @endif

            </ul>

            {{-- منوی سمت چپ (آواتار و منوی کشویی) --}}

            <ul class="dropdown-user-menu list float-right hidden-md new-list-menu">
                <li class="list-item list-item-has-children menu-col-1">
                    <a class="navbar-brand" role="button" aria-haspopup="true" aria-expanded="false">
                        <img src="{{ auth('adminPanel')->user()->image_url }}" alt="Avatar Logo" class="rounded-pill">
                        <span class="dropdown-username">{{auth('adminPanel')->user()->full_name}}</span>
                    </a>
                    <ul class="sub-menu nav">
                        <li class="list-item">
                            <a class="nav-link" href="{{ route('np.dashboard') }}"><i
                                    class="fa-solid fa-chart-line"></i> پیشخوان</a>
                        </li>
                        <li class="list-item">
                            <a class="nav-link" href="{{ route('np.profile') }}"><i
                                    class="fa-solid fa-user-edit"></i>ویرایش پروفایل</a>
                        </li>
                        <li class="list-item">
                            <a class="nav-link" href="{{ route('np.sessions.index') }}"><i
                                    class="fa-solid fa-desktop"></i> نشست های فعال</a>
                        </li>
                        <li class="list-item">
                            <a class="nav-link" href="{{ route('np.notifications.index') }}"><i
                                    class="fa-solid fa-bell"></i> اعلان ها</a>
                        </li>
                        <li class="list-item">
                            <a class="nav-link" href="{{ route('np.logout') }}"><i
                                    class="fa-solid fa-sign-out-alt"></i> خروج از حساب کاربری</a>
                        </li>

                    </ul>
                </li>
            </ul>

        </div>
    </nav>
@endif
@if(count(highest_banner()))
    @foreach(highest_banner() as $banner)
        <div class='highest-banner' style=" height: auto; ">
            <a href="" class="image-data-src"><img
                    data-src="{{ $banner->image ? asset($banner->image) : asset('/no-image-product.svg') }}"
                    src="{{ theme_asset('images/600-600.png') }}" alt="{{ $banner->title }}"></a>
        </div>
    @endforeach

@endif

<header>
    <div class="container-fluid">
        <div class="row align-items-center">

            {{-- لوگو + منوی موبایل --}}
            <div class="col-lg-2 col-6 order-lg-1 order-1">
                <div class="d-flex align-items-center">
                    <div class="responsive-menu d-lg-none d-block">
                        <button class="btn border-0 p-0 btn-responsive-menu" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#responsiveMenu"
                                aria-controls="responsive menu"
                                aria-label="باز کردن منوی اصلی">
                            {{-- فاز ۲۱۹ — آیکون منوی نازک سه‌خط با طول‌های متفاوت مثل نمونهٔ دیجی‌کالا --}}
                            <svg class="snr-burger-icon" width="26" height="26" viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor" stroke-width="1.7" stroke-linecap="round" aria-hidden="true"
                                 focusable="false">
                                <path d="M3.5 6h17M3.5 12h12.5M3.5 18h8"></path>
                            </svg>
                        </button>
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="responsiveMenu"
                             aria-labelledby="responsive menu">
                            {{-- فاز ۲۱۴ — هدر منوی موبایل با دکمهٔ بستن (×) واضح و مدرن --}}
                            {{-- فاز ۲۲۴ — بازطراحی کامل منوی کناری موبایل: نوار رنگی،
                                 کارت ورود/حساب، آیتم‌های کارتی مدرن و فوتر اختصاصی --}}
                            <div class="offcanvas-header snr-menu-top">
                                <h5 class="offcanvas-title" id="offcanvasRightLabel">{{ option('info_site_title', 'فروشگاه سانیار') }}</h5>
                                <button type="button" class="snr-menu-close" data-bs-dismiss="offcanvas"
                                        aria-label="بستن منو">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <div class="offcanvas-body snr-menu-body">
                                {{-- فاز ۲۲۴ — کارت ورود/حساب کاربری بالای منو (به‌جای سرچ‌بار حذف‌شده) --}}
                                <a href="{{ auth('web')->check() ? route('front.user.profile') : route('login') }}"
                                   class="snr-menu-account"
                                   {{ auth('web')->check() ? '' : 'data-bs-dismiss="offcanvas"' }}>
                                    <span class="snr-menu-account-ico" aria-hidden="true">
                                        @if (auth('web')->check())
                                            <img src="{{ auth('web')->user()->image_url ?? theme_asset('images/user.png') }}"
                                                 alt="حساب کاربری" loading="lazy" decoding="async">
                                        @else
                                            <i class="bi bi-person"></i>
                                        @endif
                                    </span>
                                    <span class="snr-menu-account-meta">
                                        <strong>{{ auth('web')->check() ? 'حساب کاربری من' : 'ورود | ثبت‌نام' }}</strong>
                                        <span>{{ auth('web')->check() ? 'پیگیری سفارش‌ها، کیف پول و اعلان‌ها' : 'برای خرید و پیگیری سفارش وارد شوید' }}</span>
                                    </span>
                                    <i class="bi bi-chevron-left snr-menu-account-arrow" aria-hidden="true"></i>
                                </a>
                                @include('front::partials.mobile-menu.menu')
                            </div>
                            <div class="snr-menu-foot">
                                <a href="{{ route('front.products.index') }}" class="snr-menu-foot-link" data-bs-dismiss="offcanvas">
                                    <i class="bi bi-grid" aria-hidden="true"></i>
                                    <span>همهٔ دسته‌بندی‌ها</span>
                                </a>
                                <a href="{{ route('front.contact.index') }}" class="snr-menu-foot-link" data-bs-dismiss="offcanvas">
                                    <i class="bi bi-headset" aria-hidden="true"></i>
                                    <span>تماس با ما</span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('front.index') }}">
                        <div class="logo">
                            {{-- فاز ۲۱۵ — لوگوی دوحالتهٔ روشن/تیره --}}
                            @include('front::partials.site-logo')
                        </div>
                    </a>
                </div>
            </div>
            {{-- پایان لوگو --}}

            {{-- اکشن موبایل (سبد + حساب) — فاز ۲۱۴: چیپ‌های کوچک و مدرن --}}
            {{-- فاز ۲۱۸: ترتیب مطابق نمونهٔ دیجی‌کالا (روز/شب ← حساب ← سبد) و آیکون‌های ساده بدون پس‌زمینه --}}
            <div class="d-lg-none d-block col-6 order-lg-5 order-2">
                <div class="d-flex align-items-center justify-content-end mobile-header-actions">
                    {{-- کلید روز/شب (موبایل) --}}
                    <button type="button" class="theme-toggle-btn shadow-sm"
                            aria-pressed="false" aria-label="تغییر حالت روز و شب"
                            title="تغییر حالت روز و شب">
                        <i class="bi bi-sun icon-sun"></i>
                        <i class="bi bi-moon-stars icon-moon"></i>
                    </button>
                    <div class="dropdown">
                        @if(auth('web')->check())
                            <a href="#" data-bs-toggle="dropdown" aria-expanded="false" role="button"
                               class="btn btn-white header-register border-0 rounded-pill">
                                <figure class="avatar">
                                    <img src="{{ auth('web')->user()->image_url ?? theme_asset('images/user.png') }}" alt="user">
                                </figure>
                            </a>
                            @include('front::partials.user-menu')
                        @else
                            <a href="{{ route('login') }}" role="button" aria-label="حساب کاربری"
                               class="btn btn-white header-register border-0 rounded-pill">
                                <i class="bi bi-person"></i>
                            </a>
                        @endif
                    </div>
                    <a class="btn btn-light no-highlight btn-action-cart"
                       data-bs-toggle="offcanvas" href="#offcanvasCart" role="button"
                       aria-controls="offcanvasCart" aria-label="سبد خرید">
                        <i class="bi bi-basket"></i>
                        <span class="header-cart-counter main-color-one-bg d-inline-block rounded-pill">
                            {{ $cart ? $cart->products()->count() : 0 }}
                        </span>
                    </a>
                </div>
            </div>
            {{-- پایان اکشن موبایل --}}

            {{-- جستجو --}}
            <div class="col-lg-6 order-lg-2 d-lg-block d-none">
                <div class="search-form search-header">
                    <form action="{{ route('front.products.index') }}" id="search-form">
                        <div class="search-filed">
                            <input type="text" name="q" id="search-input" class="form-control search-input"
                                   autocomplete="off" placeholder="جستجو در همه کالاها ...">
                            <button type="submit" id="search-header-btn-search"
                                    class="btn search-btn main-color-one-bg rounded-pill"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    {{-- پنل جستجوی لحظه‌ای توسط theme-header.js ساخته می‌شود --}}

                    {{-- فاز ۲۲۱ — قالب اسلایدر جستجو به بیرون ستونِ فقط‌دسکتاپ
                         منتقل شد تا در مودال جستجوی موبایل هم در دسترس باشد؛
                         خود قالب hidden است و در هیچ حالتی دیده نمی‌شود.
                         مهم: دستور PHP در این layout باید همیشه بلوکی نوشته شود؛
                         ترکیب فرم درون‌خطی (با پرانتز) با بلوک‌های PHP باعث
                         بلعیده‌شدن نیمهٔ فایل توسط storePhpBlocks لاراول و
                         خطای «unexpected token» هنگام کامپایل می‌شود. --}}
                </div>
            </div>
            {{-- پایان جستجو --}}

            {{-- ورود / حساب کاربری + علاقه مندی + سبد --}}
            <div class="col-lg-4 order-lg-3 d-lg-block d-none">
                <div class="d-flex align-items-center justify-content-end">
                    @if(auth('web')->check())
                        <div class="btn-group header-btn-group shadow-sm rounded-pill">
                            <div class="dropdown">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false" role="button"
                                   class="btn btn-white header-register border-0 rounded-pill">
                                    <i class="bi bi-person-circle font-20 text-muted me-1"></i>
                                    <span>@if(auth('web')->user()->fullname !== null && auth('web')->user()->fullname != ''){{ auth('web')->user()->fullname }}@else{{ auth('web')->user()->mobile }}@endif</span>
                                </a>
                                @include('front::partials.user-menu')
                            </div>
                        </div>

                        @include('front::partials.notifications')
                    @else
                        <div class="btn-group header-btn-group shadow-sm rounded-pill">
                            <div class="dropdown">
                                {{-- فاز ۱۷۷ — لینک ثبت‌نام به /login: در این فروشگاه روت
                                     register مسیر نصب‌کننده (/setup) است و نباید در فرانت لینک شود --}}
                                <a href="{{ route('login') }}" class="btn btn-white header-register border-0 rounded-pill">
                                    <i class="bi bi-person-circle font-20 text-muted me-1"></i>
                                    <span>ثبت نام</span>
                                </a>
                            </div>
                            <a href="{{ route('login') }}" class="btn btn-white header-login border-0 rounded-pill">ورود</a>
                        </div>
                    @endif

                    {{-- کلید روز/شب: جایگزین آیکون علاقه‌مندی هدر --}}
                    <button type="button" class="theme-toggle-btn shadow-sm"
                            aria-pressed="false" aria-label="تغییر حالت روز و شب"
                            title="تغییر حالت روز و شب">
                        <i class="bi bi-sun icon-sun"></i>
                        <i class="bi bi-moon-stars icon-moon"></i>
                    </button>

                    <div class="header-cart ms-1">
                        <a class="btn header-cart-toggle rounded-pill btn-white border-0 shadow-sm"
                           data-bs-toggle="offcanvas" href="#offcanvasCart" role="button"
                           aria-controls="offcanvasCart">
                            <i class="bi bi-shop font-20 text-muted me-1"></i>
                            <span class="header-cart-counter main-color-one-bg d-inline-block rounded-pill">
                                {{ $cart ? $cart->products()->count() : 0 }}
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            {{-- پایان ورود / حساب --}}

        </div>
    </div>

    {{-- فاز ۲۲۱ — قالب اسلایدر جستجو (گروه «اسلایدر جستجو» بخش اسلایدرها):
         تصویرهای این گروه در حالت خالیِ پنل/مودال جستجو، به‌صورت یک اسلایدر
         تمام‌عرض «زیر» جستجوهای اخیر و پرطرفدار کلون می‌شود.
         قالب از ستون فقط‌دسکتاپ به این‌جا منتقل شد تا در مودال موبایل هم موجود باشد.
         template مخفی است؛ theme-header.js آن را داخل پنل/مودال کلون می‌کند. --}}
    @php
        $searchSliders = function_exists('get_search_sliders') ? get_search_sliders() : collect();
    @endphp
    @if($searchSliders->count())
        <div id="saniarSearchPromo" hidden aria-hidden="true">
            @foreach($searchSliders as $promoSlider)
                <a href="{{ $promoSlider->link ?: '#' }}"
                   class="snr-search-promo-item {{ $loop->first ? 'is-active' : '' }}"
                   data-title="{{ $promoSlider->title }}"
                   tabindex="-1">
                    <img src="{{ asset($promoSlider->image) }}"
                         alt="{{ $promoSlider->title ?: 'اسلایدر جستجو' }}"
                         loading="lazy" decoding="async">
                </a>
            @endforeach
        </div>
    @endif

    {{-- فاز ۲۱۸ — نوار جستجوی هدر موبایل (شبیه نمونهٔ دیجی‌کالا):
         جستجو از داخل منوی کناری به خود هدر منتقل شد؛ هنگام اسکرول به پایین
         با JS کلاس snr-search-collapsed روی header می‌آید و این نوار جمع می‌شود --}}
    <div class="snr-mobile-search d-lg-none">
        <div class="search-form snr-mobile-search-form">
            <form action="{{ route('front.products.index') }}" id="search-form-mobile-header">
                <div class="search-filed">
                    <input type="text" name="q" class="form-control search-input"
                           autocomplete="off" placeholder="جستجو در همه کالاها ..."
                           aria-label="جستجو در فروشگاه">
                    <button type="submit" class="btn snr-mobile-search-btn" aria-label="جستجو">
                        <i class="bi bi-search"></i>
                    </button>
                    <a href="{{ route('front.products.index') }}" class="snr-mobile-search-archive">
                        آرشیو محصولات
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </div>
            </form>

            {{-- پنل جستجوی لحظه‌ای توسط theme-header.js ساخته می‌شود (اتصال خودکار به .search-form) --}}
        </div>
    </div>
</header>

{{-- شروع مگا منو --}}
@include('front::partials.menu.menu')
{{-- پایان مگا منو --}}

@yield('content')

{{-- ویجت شناور (تماس / ابزارک‌های ادمین) --}}
@include('front::partials.floating-widget')

{{-- فوتر --}}
@include('front::partials.footer')

{{-- منوی پایین موبایل — فاز ۲۱۸: بازطراحی کامل شبیه نمونهٔ دیجی‌کالا --}}
{{-- پنج آیتم با آیکون + برچسب؛ آیتم فعال (خانه/دسته‌بندی/مجله) با پیل رنگی --}}
@php
    /* وضعیت فعال سمت سرور (برای لود کامل و اولین رندر SPA)؛
       بعد از هر ناوبری SPA هم initBottomNavActive در theme-header.js دقیق‌سازی می‌کند */
    $snrNavPath = request()->getPathInfo();
    $snrNavPath = rtrim($snrNavPath, '/');
    if ($snrNavPath === '') { $snrNavPath = '/'; }
@endphp
<nav class="mobile-footer snr-bottom-nav d-lg-none d-flex" aria-label="منوی اصلی موبایل">
    <div class="parent">
        {{-- data-snr-active: الگوی فعال‌شدن سمت JS بعد از ناوبری SPA؛
             «exact:/» فقط ریشه، «prefix:/blog» پیشوند مسیر؛ بدون صفت = هرگز فعال نشود
             (سبد خرید و ناحیه کاربری نباید هرگز پیل فعال بگیرند — فاز ۲۱۹) --}}
        <div class="item{{ $snrNavPath === '/blog' || str_starts_with($snrNavPath, '/blog/') ? ' active' : '' }}"
             data-snr-active="prefix:/blog">
            <a href="{{ route('front.blog.index') }}">
                <span class="snr-nav-icon"><i class="bi bi-chat-left-text"></i></span>
                <span class="snr-nav-label">مجله</span>
            </a>
        </div>
        <div class="item{{ $snrNavPath === '/search' || str_starts_with($snrNavPath, '/search/category') ? ' active' : '' }}"
             data-snr-active="prefix:/search">
            <a href="{{ route('front.products.index') }}">
                <span class="snr-nav-icon"><i class="bi bi-grid"></i></span>
                <span class="snr-nav-label">دسته‌بندی</span>
            </a>
        </div>
        <div class="item{{ $snrNavPath === '/' ? ' active' : '' }}" data-snr-active="exact:/">
            <a href="{{ route('front.index') }}">
                <span class="snr-nav-icon"><i class="bi bi-house"></i></span>
                <span class="snr-nav-label">خانه</span>
            </a>
        </div>
        <div class="item">
            <a data-bs-toggle="offcanvas" href="#offcanvasCart" role="button"
               aria-controls="offcanvasCart" aria-label="سبد خرید">
                <span class="snr-nav-icon">
                    <i class="bi bi-basket"></i>
                    @if ($cart && $cart->products()->count())
                        <span class="snr-nav-badge">{{ $cart->products()->count() }}</span>
                    @endif
                </span>
                <span class="snr-nav-label">سبد خرید</span>
            </a>
        </div>
        <div class="item">
            <a href="{{ auth('web')->check() ? route('front.user.profile') : route('login') }}">
                {{-- bi-emoji-smile در زیرمجموعهٔ فونت آیکون‌ها نیست؛ bi-person به‌جای آن --}}
                <span class="snr-nav-icon"><i class="bi bi-person"></i></span>
                <span class="snr-nav-label">ناحیه کاربری</span>
            </a>
        </div>
    </div>
</nav>

{{-- سبد خرید کشویی (offcanvas) --}}
@include('front::partials.cart')

{{-- دکمهٔ «برگشت به بالا» — مستطیلی، لبهٔ چپ، وسط ارتفاع صفحه
     (فاز ۱۵ — به درخواست کاربر فعلاً مخفی شد؛ برای فعال‌شدن style="display:none" را بردارید) --}}
<button type="button" id="back-to-top" aria-label="برگشت به بالا" style="display:none">
    <i class="bi bi-arrow-up-short"></i>
    <span>برگشت به بالا</span>
</button>

<script>
    var BASE_URL = "{{ route('front.index') }}";
    var IS_RTL = {{ $current_local['direction'] == 'rtl' ? 1 : 0 }};
    var site_title = "{{ option('info_site_title', 'او پی شاپ') }}";
</script>

{{-- سانیار — اسکریپت‌های تمپلیت (ترتیب دقیق مطابق index.html) --}}
{{-- فاز ۱۸۵ (SPA) — همهٔ اسکریپت‌های سراسری data-navigate-once دارند:
     با هر ناوبری wire:navigate دوباره اجرا نمی‌شوند؛ هندلرهای delegated
     jQuery روی document زنده می‌مانند و اجزای وابسته به DOM با
     window.saniarReinit (saniar-spa.js) بعد از هر ناوبری مقداردهی می‌شوند --}}
<script src="{{theme_asset('js/jquery.min.js')}}" data-navigate-once></script>
@stack('scripts-top-js')
<script src="{{theme_asset('js/bootstrap.bundle.min.js')}}" data-navigate-once></script>
<script src="{{theme_asset('plugin/waves/waves.min.js')}}" data-navigate-once></script>
<script src="{{theme_asset('plugin/swiper/swiper-bundle.min.js')}}" data-navigate-once></script>
<script src="{{theme_asset('plugin/timer/timer.js')}}" data-navigate-once></script>
<script src="{{theme_asset('plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js')}}" data-navigate-once></script>
<script src="{{theme_asset('js/app.js')}}?v=171" data-navigate-once></script>
<script src="{{theme_asset('js/jquery-app.js')}}?v=7" data-navigate-once></script>

{{-- سانیار — پلاگین‌های جانبی تمپلیت --}}
{{-- پلاگین go-to-top حذف شد؛ دکمهٔ مستطیلی «برگشت به بالا» در theme-header.js --}}
<script src="{{theme_asset('plugin/rasta-contact/script.js')}}" data-navigate-once></script>
<script src="{{theme_asset('js/saniar-init.js')}}?v=167" data-navigate-once></script>
<script src="{{theme_asset('js/theme-header.js')}}?v=34" data-navigate-once></script>

{{-- اسکریپت‌های عملکردی فروشگاه --}}
<script src="{{ theme_asset("js/plugins/sweetalert2.all.min.js") }}" data-navigate-once></script>
<script src="{{ theme_asset("js/plugins/jquery.blockUI.js") }}" data-navigate-once></script>
<script src="{{ theme_asset("js/plugins/toastr/toastr.min.js") }}" data-navigate-once></script>
<script src="{{ theme_asset('js/vendor/jquery.fancybox.min.js') }}" data-navigate-once></script>
<script src="{{ theme_asset('js/vendor/jquery.lazyloadxt.min.js') }}" data-navigate-once></script>
<script src="{{theme_asset('js/jquery.countdown.min.js')}}" data-navigate-once></script>
<script src="{{theme_asset('js/owl.carousel.min.js')}}" data-navigate-once></script>
<script src="{{ asset('back/assets/js/customToast.js') }}?v=9" data-navigate-once></script>
<script src="{{ theme_asset("js/scripts.js") }}?v=14" data-navigate-once></script>
<script src="{{theme_asset('js/main.js')}}?v=25" data-navigate-once></script>
@stack('scripts')

{!! option('info_scripts') !!}

{{-- فاز ۱۸۵ — اسکریپت‌های لایووایر (پیش از موتور SPA تم) --}}
{{-- فاز ۱۸۶ — گارد: اگر پکیج Livewire هنوز نصب نشده باشد، تگ خام در خروجی نمی‌آید؛
     پیش‌نیازها از پنل (قالب‌ها ← اجرای پیش‌نیازها) به‌صورت خودکار نصب می‌شود --}}
@if (class_exists(\Livewire\Livewire::class))
<livewire:scripts />
@endif

{{-- موتور SPA تم سانیار (intercept کلیک در فاز capture + Livewire.navigate) — باید بعد از livewire:scripts باشد --}}
<script src="{{theme_asset('js/saniar-spa.js')}}?v=12" data-navigate-once></script>

{{-- فاز ۲۲۴ — زیرمجموعهٔ داینامیک گلیف‌های mdi منوها (جمع‌شده از snr_menu_icon)؛
     بدون آیکون mdi در صفحه = خروجی خالی = هیچ هزینه‌ای --}}
{!! snr_mdi_subset_style() !!}

@if(session('toast-success'))
    <script data-navigate-once>
        showCustomToast('{{session('toast-success')}}','success');
    </script>
@endif
@if(session('toast-error'))
    <script data-navigate-once>
        showCustomToast('{{session('toast-error')}}','error');
    </script>
@endif
@if(session('toast-warning'))
    <script data-navigate-once>
        showCustomToast('{{session('toast-warning')}}','warning');
    </script>
@endif

@include('front::partials.popup-message')

{{-- فاز ۲۸۴ — ارتفاع واقعیِ دیدنیِ viewport (--vit-vvp) برای قاب استوری و
     مودال نظرات: کروم اندروید با «آدرس‌بار پایینِ داینامیک» — وقتی نوار پیدا
     است، visualViewport.height کوتاه‌تر است ⇒ قاب تا بالای نوار می‌آید؛ وقتی
     نوار با اسکرول محو می‌شود ⇒ رویداد resize ⇒ قاب فول می‌شود. فالبک بدون
     JS: همان ۱۰۰svh فاز ۲۸۲ در style.css. --}}
<script data-navigate-once>
(function () {
    'use strict';
    function vitSyncViewportVar() {
        try {
            var vv = window.visualViewport;
            var h = vv ? Math.round(vv.height) : 0;
            if (h > 0) {
                document.documentElement.style.setProperty('--vit-vvp', h + 'px');
            }
        } catch (err) { /* فالبک svh */ }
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
        ['show.bs.modal', 'shown.bs.modal'].forEach(function (evt) {
            document.addEventListener(evt, vitSyncViewportVar);
        });
    }
    if (document.readyState !== 'loading') { vitBindViewportSync(); }
    else { document.addEventListener('DOMContentLoaded', vitBindViewportSync); }
})();
</script>
</body>

</html>

@php
    session()->forget('showOrderResultInfo');
@endphp
@php session()->forget('toast-success'); @endphp
@php session()->forget('toast-error'); @endphp
@php session()->forget('toast-warning'); @endphp
