{{-- ============================================================
     NexusTheme — صفحهٔ خطای ۴۰۴ (بر پایهٔ 404.html قالب NEXSU)
     ------------------------------------------------------------
     لایوت مستقل کوتاه: HTML کامل با CSS قالب (بدون هدر/فوتر سایت)
     — مارک‌آپ nx-error-wrap/nx-error-box قالب با theme guard
     منطق قدیمی: fallback Laravel این ویو را بدون دیتا رندر می‌کند و
     دکمهٔ بازگشت به route('front.index') حفظ شده است.
     ============================================================ --}}
@php
    /* ---- پوستهٔ رنگی پنل (کپی تزریق متغیرهای CSS از layouts/master) ---- */
    $vit_theme_cookie = $_COOKIE['nx-theme'] ?? '';

    try {
        $vit_appearance_state = \Themes\NexusTheme\src\Support\PaletteEngine::stateFromOption();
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

    $vit_base  = $vit_appearance_payload['base'] ?? '#e62e4d';
    $vit_hover = $vit_appearance_payload['hover'] ?? '#9e1330';
    $vit_dark_base  = $vit_appearance_payload['dark_base'] ?? '#ff5a72';
    $vit_dark_hover = $vit_appearance_payload['dark_hover'] ?? '#c01d3d';

    try {
        $vit_engine  = \Themes\NexusTheme\src\Support\PaletteEngine::class;
        $vit_rgb     = $vit_engine::hexToRgbString($vit_base);
        $vit_rgb_dk  = $vit_engine::hexToRgbString($vit_dark_base);
    } catch (\Throwable $vit_rgb_error) {
        $vit_rgb    = '230, 46, 77';
        $vit_rgb_dk = '255, 90, 114';
    }

    $vit_font      = $vit_appearance_payload['font_color'] ?? null;
    $vit_font_dark = $vit_appearance_payload['font_color_dark'] ?? null;

    $vitSiteTitle = option('info_site_title', 'اوپاشاپ');
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $vit_theme_attr }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره: مقداردهی قبل از رندر (کپی layouts/master) --}}
    <script>
/* NexusTheme — anti-FOUC guard */
(function () {
    'use strict';
    function currentTheme() {
        var theme = 'light';
        try {
            if (document.documentElement.getAttribute('data-theme') === 'dark') theme = 'dark';
            var s = localStorage.getItem('nx-theme');
            theme = s === 'dark' ? 'dark' : (s === 'light' ? 'light' : theme);
        } catch (e) { /* localStorage در دسترس نیست */ }
        return theme;
    }
    function applyTheme() { document.documentElement.setAttribute('data-theme', currentTheme()); }
    applyTheme();
    try {
        if (document.cookie.indexOf('nx-theme=' + currentTheme()) === -1) {
            document.cookie = 'nx-theme=' + currentTheme() + ';path=/;max-age=31536000;SameSite=Lax';
        }
    } catch (e) { /* کوکی در دسترس نیست */ }
})();
    </script>

    <title>صفحه پیدا نشد (۴۰۴) | {{ $vitSiteTitle }}</title>
    <meta name="description" content="متأسفانه صفحه‌ای که دنبالش بودید در {{ $vitSiteTitle }} پیدا نشد؛ از اینجا به صفحه اصلی، دسته‌بندی محصولات یا پشتیبانی بروید.">
    <meta name="robots" content="noindex, follow">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="stylesheet" href="{{ theme_asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-misc.css') }}">

    {{-- پوستهٔ رنگی پنل --}}
    <style data-nexus-appearance>
        :root {
            --red: {{ $vit_base }};
            --red-deep: {{ $vit_hover }};
            --red-soft: rgba({{ $vit_rgb }}, 0.10);
            --grad-red: linear-gradient(140deg, {{ $vit_base }}, {{ $vit_hover }});
            --grad-deep: linear-gradient(140deg, {{ $vit_hover }}, {{ $vit_base }} 65%);
            --shadow-red: 0 10px 20px -6px rgba({{ $vit_rgb }}, 0.55);
            --volt: {{ $vit_base }};
            --volt-dim: rgba({{ $vit_rgb }}, 0.12);
            --grad-volt: linear-gradient(120deg, {{ $vit_base }}, {{ $vit_dark_base }});
            @if(!empty($vit_font))
            --ink: {{ $vit_font }};
            --text: {{ $vit_font }};
            @endif
        }
        html[data-theme="dark"] {
            --red: {{ $vit_dark_base }};
            --red-deep: {{ $vit_dark_hover }};
            --red-soft: rgba({{ $vit_rgb_dk }}, 0.17);
            --grad-red: linear-gradient(140deg, {{ $vit_dark_base }}, {{ $vit_dark_hover }});
            --grad-deep: linear-gradient(140deg, {{ $vit_dark_hover }}, {{ $vit_dark_base }} 65%);
            --shadow-red: 0 10px 26px -6px rgba({{ $vit_rgb_dk }}, 0.5);
            --volt: {{ $vit_dark_base }};
            --volt-dim: rgba({{ $vit_rgb_dk }}, 0.16);
            --grad-volt: linear-gradient(120deg, {{ $vit_dark_base }}, {{ $vit_dark_hover }});
            @if(!empty($vit_font_dark))
            --ink: {{ $vit_font_dark }};
            --text: {{ $vit_font_dark }};
            @endif
        }
    </style>
</head>

<body>
    @include('front::partials.nx-sprite')

    <div class="nx-noise" aria-hidden="true"></div>

    {{-- برند کوچک بالای صفحه --}}
    <a class="nxm-errbrand" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
        <span class="nxm-errbrand-mark">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
        </span>
        <span><b>{{ $vitSiteTitle }}</b><i>ONLINE SHOP</i></span>
    </a>

    {{-- صفحهٔ خطا (nx-error قالب NEXSU) --}}
    <main class="nx-error-wrap">
        <div class="nx-grid-bg" aria-hidden="true"></div>
        <div class="nx-glow-orb" style="width:540px;height:540px;top:-190px;inset-inline-start:-170px" aria-hidden="true"></div>
        <div class="nx-glow-orb nx-glow-orb--cyan" style="width:440px;height:440px;bottom:-170px;inset-inline-end:-150px" aria-hidden="true"></div>
        <div class="nx-stars" aria-hidden="true"></div>

        <div class="nx-error-box">
            <div class="nx-error-code nx-error-glitch" data-text="۴۰۴">۴۰۴</div>
            <h1 class="nx-error-title">صفحه‌ای که دنبالش بودید پیدا نشد</h1>
            <p class="nx-error-sub">ممکن است آدرس را اشتباه وارد کرده باشید یا این صفحه جابه‌جا یا حذف شده باشد. نگران نباشید، همه چیز سر جایش است!</p>
            <div class="nx-error-actions">
                <a class="nx-btn nx-btn--acc nx-btn--lg" href="{{ route('front.index') }}"><svg width="17" height="17"><use href="#i-home"/></svg> بازگشت به صفحه اصلی</a>
                <a class="nx-btn nx-btn--outline nx-btn--lg" href="{{ route('front.products.index') }}"><svg width="17" height="17"><use href="#i-basket"/></svg> مشاهده محصولات</a>
            </div>
            <div class="nxm-err-links">
                <div class="nxm-err-links-t">شاید دنبال یکی از این‌ها بودید:</div>
                <div class="flex g8" style="flex-wrap:wrap;justify-content:center">
                    <a class="nx-chip" href="{{ route('front.products.specials') }}">پیشنهادهای شگفت‌انگیز</a>
                    <a class="nx-chip" href="{{ url('pages/faq') }}">سوالات متداول</a>
                    <a class="nx-chip" href="{{ route('front.contact.index') }}">تماس با ما</a>
                </div>
            </div>
        </div>
    </main>

    <div class="nx-error-bar">
        <span>© {{ nexus_fa_num(jdate(now())->format('Y')) }} {{ $vitSiteTitle }}</span>
        <i class="nxm-err-sep" aria-hidden="true"></i>
        <a href="{{ route('front.index') }}"><svg width="13" height="13"><use href="#i-home"/></svg> خانه</a>
        <i class="nxm-err-sep" aria-hidden="true"></i>
        <a href="{{ route('front.products.index') }}">محصولات</a>
        <i class="nxm-err-sep" aria-hidden="true"></i>
        <a href="{{ route('front.contact.index') }}">پشتیبانی</a>
    </div>
</body>

</html>
