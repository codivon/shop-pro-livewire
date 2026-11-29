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

    {{-- خودمیزبانی FA: cdnjs روی IPهای ایران کند است و رندر را بلاک می‌کرد --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">

    {{-- سانیار — CSS تمپلیت (ترتیب دقیق مطابق index.html) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/bootstrap.rtl.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/waves/waves.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/timer/timer.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v=191">
    <link rel="stylesheet" href="{{ theme_asset('css/responsive.css') }}?v=176">

    {{-- اسلایدر owl در ویجت‌های پنل کاربری استفاده می‌شود؛
         بدون این CSS آفست افقی تمام‌صفحه ایجاد می‌شد --}}
    <link rel="stylesheet" href="{{ theme_asset('css/owl.carousel.min.css') }}">

    {{-- اصلاحات ظاهری ریز (هدر/محصول/صفحات) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/theme-header.css') }}?v=168">
    <link rel="stylesheet" href="{{ theme_asset('css/theme-product.css') }}?v=21">
    <link rel="stylesheet" href="{{ theme_asset('css/theme-pages.css') }}">

    {{-- /۱۵۸ — حالت شب (دارک مود) — بعد از همهٔ استایل‌ها تا بتواند بازنویسی کند --}}
    <link rel="stylesheet" href="{{ theme_asset('css/theme-dark.css') }}?v=35">

    {{-- CSS عملکردی مشترک (توست‌ها + آیکون‌های منوهای داینامیک) --}}
    <link rel="stylesheet" href="{{ theme_asset('js/plugins/toastr/toastr.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('plugin/rasta-contact/style.css') }}">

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

    /* ---------- ۳) فونت فارسی (IRANYekan FaNum) ---------- */
    @font-face {
        font-family: 'main-font';
        src: url(data:font/woff;base64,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) format("woff");
    }

    @font-face {
        font-family: 'title-font';
        src: url(data:font/woff2;base64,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) format("woff2");
    }
    </style>

    {!! option('info_header_codes', '') !!}

    @if(auth('adminPanel')->check())
        <link rel="stylesheet" href="{{ theme_asset('css/admin-loggedin-navbar.css') }}?v=3">
    @endif

    {{-- آیکون‌های اعلان‌ها (mdi) — فقط برای کاربر وارد شده تا رندر هدر کند نشود --}}
    @if(auth('web')->check())
        <link rel="stylesheet" href="{{ theme_asset('css/materialdesignicons.css?v=2') }}">
    @endif

    @stack('styles')

    {{-- GTM & Meta Pixel --}}
    @php
        $gtm_id = option('info_gtm_id', '');
        $meta_pixel_id = option('info_meta_pixel', '');
    @endphp

    @if(!empty($gtm_id))
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{{ $gtm_id }}');</script>
    @endif

    @if(!empty($meta_pixel_id))
        <script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{{ $meta_pixel_id }}');fbq('track','PageView');</script>
        <noscript><img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id={{ $meta_pixel_id }}&ev=PageView&noscript=1"/></noscript>
    @endif

    @if(function_exists('module_is_active') && module_is_active('SeoAudit'))
        {!! app(\Modules\SeoAudit\Services\BreadcrumbsService::class)->render() !!}
    @endif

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
                            <div class="offcanvas-header snr-menu-top">
                                <h5 class="offcanvas-title" id="offcanvasRightLabel">{{ option('info_site_title', 'فروشگاه سانیار') }}</h5>
                                <button type="button" class="snr-menu-close" data-bs-dismiss="offcanvas"
                                        aria-label="بستن منو">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </div>
                            <div class="offcanvas-body">
                                {{-- فاز ۲۱۵ — لوگوی دوحالتهٔ روشن/تیره --}}
                                <a href="{{ route('front.index') }}" class="text-center d-block mb-3">
                                    @include('front::partials.site-logo', ['width' => 200])
                                </a>
                                <div class="header-bottom-form mb-4 w-100">
                                    <div class="search-form">
                                        <form action="{{ route('front.products.index') }}" id="search-form-mobile">
                                            <div class="search-filed">
                                                <input type="text" name="q" placeholder="جستجو در همه کالاها ..."
                                                       class="form-control search-input">
                                                <button type="submit"
                                                        class="btn search-btn main-color-one-bg rounded-pill"><i
                                                        class="bi bi-search"></i></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @include('front::partials.mobile-menu.menu')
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

                    {{-- فاز ۲۰۳ — اسلایدر جستجو (گروه «اسلایدر جستجو» بخش اسلایدرها):
                         تصویرهای این گروه در حالت خالیِ پنل جستجو به‌صورت یک اسلایدر
                         تمام‌عرض و کامل «زیر» جستجوهای اخیر و پرطرفدار نمایش داده می‌شوند
                         (چرخش خودکار + دات‌های قابل کلیک + توقف با هاور؛ دسکتاپ و موبایل).
                         قالب مخفی است؛ theme-header.js آن را داخل پنل کلون می‌کند.
                         مهم: دستور PHP در این layout باید همیشه بلوکی نوشته شود؛
                         ترکیب فرم درون‌خطی (با پرانتز) با بلوک‌های PHP باعث
                         بلعیده‌شدن نیمهٔ فایل توسط storePhpBlocks لاراول و
                         خطای «unexpected token» هنگام کامپایل می‌شود. --}}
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

{{-- دکمهٔ «برگشت به بالا» — مستطیلی، لبهٔ چپ، وسط ارتفاع صفحه --}}
<button type="button" id="back-to-top" aria-label="برگشت به بالا">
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
<script src="{{theme_asset('js/app.js')}}?v=170" data-navigate-once></script>
<script src="{{theme_asset('js/jquery-app.js')}}?v=7" data-navigate-once></script>

{{-- سانیار — پلاگین‌های جانبی تمپلیت --}}
{{-- پلاگین go-to-top حذف شد؛ دکمهٔ مستطیلی «برگشت به بالا» در theme-header.js --}}
<script src="{{theme_asset('plugin/rasta-contact/script.js')}}" data-navigate-once></script>
<script src="{{theme_asset('js/saniar-init.js')}}?v=167" data-navigate-once></script>
<script src="{{theme_asset('js/theme-header.js')}}?v=32" data-navigate-once></script>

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
<script src="{{theme_asset('js/saniar-spa.js')}}?v=10" data-navigate-once></script>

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
</body>

</html>

@php
    session()->forget('showOrderResultInfo');
@endphp
@php session()->forget('toast-success'); @endphp
@php session()->forget('toast-error'); @endphp
@php session()->forget('toast-warning'); @endphp
