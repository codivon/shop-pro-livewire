{{-- ============================================================
     VITRIN Theme — صفحهٔ خطای ۴۰۴ (بر پایهٔ 404.html قالب ویترین)
     ------------------------------------------------------------
     لایوت مستقل کوتاه: HTML کامل با CSSهای قالب (بدون هدر/فوتر سایت)
     — مطابق تعریف صفحات خطای قالب؛ با theme guard + پوستهٔ رنگی پنل
     منطق قدیمی: fallback Laravel این ویو را بدون دیتا رندر می‌کند و
     دکمهٔ بازگشت به route('front.index') حفظ شده است.
     ============================================================ --}}
@php
    /* ---- پوستهٔ رنگی پنل (کپی تزریق متغیرهای CSS از layouts/master) ---- */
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
        $vit_engine  = \Themes\VitrinTheme\src\Support\PaletteEngine::class;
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
/* VITRIN — anti-FOUC guard */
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

    <title>صفحه پیدا نشد (۴۰۴) | {{ $vitSiteTitle }}</title>
    <meta name="description" content="متأسفانه صفحه‌ای که دنبالش بودید در {{ $vitSiteTitle }} پیدا نشد؛ از اینجا به صفحه اصلی، دسته‌بندی محصولات یا پشتیبانی بروید.">
    <meta name="robots" content="noindex, follow">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
    <link rel="stylesheet" href="{{ theme_asset('css/base.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/shop.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/pages.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/mobile.min.css') }}">

    {{-- پوستهٔ رنگی پنل --}}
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
</head>

<body>
    <div class="wrap">
        {{-- برند کوچک بالای صفحه --}}
        <a class="brandlogo" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}" style="display:inline-flex;padding-block:22px">
            <span class="mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            </span>
            <span><span class="t1">{{ $vitSiteTitle }}</span><span class="t2">ONLINE SHOP</span></span>
        </a>

        {{-- کارت خطا (err-card قالب) --}}
        <div class="err-wrap">
            <div class="err-card">
                <div class="err-code">۴۰۴</div>
                <div class="err-ico"><svg class="ic" style="width:34px;height:34px"><use href="#i-search"/></svg></div>
                <h1 class="err-title">صفحه‌ای که دنبالش بودید پیدا نشد</h1>
                <p class="err-desc">ممکن است آدرس را اشتباه وارد کرده باشید یا این صفحه جابه‌جا یا حذف شده باشد. نگران نباشید، همه چیز سر جایش است!</p>
                <div class="err-actions">
                    <a class="btn btn-red" href="{{ route('front.index') }}">بازگشت به صفحه اصلی</a>
                    <a class="btn btn-ghost" href="{{ route('front.products.index') }}">مشاهده محصولات</a>
                </div>
                <div class="err-links">
                    <div class="lk">شاید دنبال یکی از این‌ها بودید:</div>
                    <div class="chips">
                        <a class="chip" href="{{ route('front.products.specials') }}">پیشنهادهای شگفت‌انگیز</a>
                        <a class="chip" href="{{ url('pages/faq') }}">سوالات متداول</a>
                        <a class="chip" href="{{ route('front.contact.index') }}">تماس با ما</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ theme_asset('js/theme.min.js') }}"></script>
</body>

</html>
