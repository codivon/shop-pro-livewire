{{-- ============================================================
     NexusTheme — لایوت مستقل احراز هویت (زبان auth.html قالب NEXSU)
     ------------------------------------------------------------
     • ساختار عیناً auth.html قالب NEXSU: nx-auth-wrap (پس‌زمینهٔ صحنه:
       nx-auth-backdrop + nx-grid-bg + nx-glow-orbها) > nx-auth-card
       (nx-auth-logo + @yield('content') + اعتماد/قوانین)
     • بدون هدر/فوتر سایت
     • تم روشن/تیره: کوکی nx-theme (سمت سرور روی <html>) + localStorage
       — قبل از رندر اعمال می‌شود تا فلش نگیرید (همان گارد layouts/master)
     • پوستهٔ رنگی پنل: پارشیال front::partials.appearance-vars (زبان nx)
     • اسکریپت‌ها: زیرساخت NEXSU (main.js → window.nxToast) + SPA ناوبری نرم
       بازگشت به فروشگاه (nx-spa.js با گارد Livewire)؛ اسکریپت‌های قدیمی
       ویترین (theme.js/scripts.js/pages/…) از دارایی‌های تم حذف شده‌اند.
    ============================================================ --}}
@php
    /* ---- تم روشن/تیره: کوکی کاربر مقدم بر انتخاب مدیر ---- */
    $vit_theme_cookie = $_COOKIE['nx-theme'] ?? '';

    try {
        $vit_appearance_state = \Themes\NexusTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $vit_appearance_error) {
        $vit_appearance_state = null;
    }

    $vit_appearance_mode = $vit_appearance_state['payload']['mode'] ?? 'dark';

    $vit_theme_attr = match ($vit_theme_cookie) {
        'dark'  => 'dark',
        'light' => 'light',
        default => $vit_appearance_mode === 'light' ? 'light' : 'dark',
    };

    /* ---- هویت فروشگاه ---- */
    $vitSiteTitle = option('info_site_title', 'اوپاشاپ');
    $vitLogo      = trim((string) option('info_logo', ''));

    /* فاز ۲۳۴ — لوگوی صفحات احراز هویت همیشه «تصویر» است:
       • اگر مدیر لوگو را با آدرس کامل (http/https) ثبت کرده باشد همان URL استفاده می‌شود
       • اگر مسیر نسبی باشد با asset() کامل می‌شود
       • اگر هیچ لوگویی ثبت نشده باشد، لوگوی واقعی قالب (img/logo.png) نمایش داده می‌شود
       • اگر هم آدرس لوگوی مدیر و هم فال‌بک خطا بدهند، onerror به فال‌بک قالب برمی‌گردد */
    $vitLogoIsUrl    = str_starts_with($vitLogo, 'http://') || str_starts_with($vitLogo, 'https://');
    $vitLogoFallback = theme_asset('img/logo.png');
    $vitLogoSrc      = $vitLogo
        ? ($vitLogoIsUrl ? $vitLogo : asset($vitLogo))
        : $vitLogoFallback;
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $vit_theme_attr }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره: مقداردهی قبل از رندر برای جلوگیری از فلش (کپی layouts/master) --}}
    <script>
/* NexusTheme — anti-FOUC guard (نسخهٔ تم با همگام‌سازی کوکی سرور) */
(function () {
    'use strict';
    function currentTheme() {
        var theme = 'dark';
        try {
            if (document.documentElement.getAttribute('data-theme') === 'light') theme = 'light';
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

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- صفحات احراز هویت ایندکس نمی‌شوند (مطابق auth.html قالب) --}}
    <meta name="robots" content="noindex, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description ?? option('info_short_description') }}">

    {{-- Title --}}
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ option('info_site_title', 'اوپاشاپ') }}</title>

    {{-- Styles — ست قالب NEXSU --}}
    <link rel="preload" href="{{ theme_asset('fonts/vazirmatn/Vazirmatn-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ theme_asset('css/fonts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-extra.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-auth.css') }}?v={{ config('front.version') }}">

    {{-- فاز ۲۶۲ — بارگذاری فونت‌های آیکون برای ویجت کپچای مرکزی (captcha.blade.php):
        MDI (Material Design Icons) برای آیکون‌های shield-key/loading/refresh/alert-circle
        و Font Awesome برای آیکون‌های پکیج‌های افزودنی --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"
          media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"></noscript>
    @if (file_exists(public_path('themes/NexusTheme/vendor/material-icons/material-icons.css')))
        <link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"
              media="print" onload="this.media='all'">
        <noscript><link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"></noscript>
    @endif

    {{-- پوستهٔ رنگی پنل — پارشیال مشترک لایوت‌های مستقل (زبان NEXSU) --}}
    @include('front::partials.appearance-vars')

    @yield('style')
    @stack('styles')
</head>

<body data-nomnav>

    {{-- اسپرایت SVG قالب — بدون آن هیچ آیکونی (i-phone/i-shield/i-x/i-clock/i-check)
         در صفحات احراز هویت رندر نمی‌شود؛ سایر لایوت‌ها همین include را در ابتدای body دارند --}}
    @include('front::partials.nx-sprite')

    {{-- ============================================================
         صحنهٔ ورود — ساختار عیناً auth.html قالب NEXSU
    ============================================================ --}}
    <main class="nx-auth-wrap">
        <div class="nx-auth-backdrop" aria-hidden="true"></div>
        <div class="nx-grid-bg" aria-hidden="true"></div>
        <div class="nx-glow-orb nx-glow-orb--volt" style="width:480px;height:480px;top:-150px;inset-inline-start:-150px" aria-hidden="true"></div>
        <div class="nx-glow-orb nx-glow-orb--cyan" style="width:400px;height:400px;bottom:-140px;inset-inline-end:-120px" aria-hidden="true"></div>
        <div class="nx-glow-orb nx-glow-orb--magenta" style="width:280px;height:280px;top:32%;inset-inline-end:-130px" aria-hidden="true"></div>

        <div class="nx-auth-card">

            <a href="{{ route('front.index') }}" class="nx-auth-logo" aria-label="{{ $vitSiteTitle }}">
                <img src="{{ $vitLogoSrc }}" alt="{{ $vitSiteTitle }}" width="42" height="42" onerror="this.onerror=null;this.src='{{ $vitLogoFallback }}';">
                <b>{{ $vitSiteTitle }}</b>
            </a>

            @yield('content')

            <p class="text-muted" style="text-align:center;font-size:11px;margin-top:16px;line-height:2">ورود شما به معنای پذیرش <a href="/rules/" class="nxa-link">قوانین و مقررات</a> و <a href="/privacy-polices/" class="nxa-link">حریم خصوصی</a> {{ $vitSiteTitle }} است.</p>

            <p class="nx-auth-trust">
                <svg width="14" height="14"><use href="#i-shield"/></svg> ورود امن با کد یکبارمصرف یا رمز عبور شخصی
            </p>

        </div>
    </main>

    <script>
        var BASE_URL = "{{ route('front.index') }}";
        var IS_RTL = 1;
        var site_title = "{{ option('info_site_title', 'اوپاشاپ') }}";
    </script>

    {{-- هستهٔ قالب NEXSU: window.nxToast برای توست‌های سرور و فرم‌ها --}}
    <script src="{{ theme_asset('js/main.js') }}?v={{ config('front.version') }}" data-navigate-once></script>

    {{-- تایمر ارسال مجدد کد (#countdown-verify-end) — زیرساخت لایوت؛
        جایگزین js/pages/verify.js قدیمی که از دارایی‌های تم حذف شده است.
        ثانیه‌ها از متغیر resend_time فرم‌ها (همان var قدیمی) خوانده می‌شود. --}}
    <script>
/* NexusTheme — شمارش معکوس ارسال مجدد کد تایید */
(function () {
    'use strict';
    function start() {
        var el = document.getElementById('countdown-verify-end');
        if (!el) return;
        var total = parseInt(String(window.resend_time || '0'), 10);
        if (!(total > 0)) return;
        var FA = '۰۱۲۳۴۵۶۷۸۹';
        function fa(n) { return String(n).replace(/\d/g, function (d) { return FA[+d]; }); }
        function render() {
            var m = Math.floor(total / 60), s = total % 60;
            el.textContent = fa(m) + ':' + fa(s < 10 ? '0' + s : s);
        }
        render();
        var timerId = setInterval(function () {
            total--;
            if (total <= 0) {
                clearInterval(timerId);
                /* پایان مهلت — بازگشت به مرحلهٔ قبلی (مطابق رفتار data-action قدیمی) */
                var action = el.getAttribute('data-action');
                if (action) { window.location.href = action; }
                return;
            }
            render();
        }, 1000);
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else { start(); }
})();
    </script>

    {{-- فاز ۲۳۹ — لایووایر + موتور SPA: «بازگشت به فروشگاه» و لینک‌های خروج از
         جریان لاگین هم بدون رفرش ناوبری می‌شوند (با گارد نصب نبودن پکیج) --}}
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:scripts />
        <script src="{{ theme_asset('js/nx-spa.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    @endif

    {{-- توست‌های سرور با موتور توست قالب NEXSU --}}
    @if(session('toast-success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-success'))); });</script>
    @endif
    @if(session('toast-error'))
        {{-- فاز ۲۳۴ — توست خطا با استایل قرمز (نه استایل موفقیت) --}}
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-error')), 'error'); });</script>
    @endif
    @if(session('toast-warning'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-warning')), 'warn'); });</script>
    @endif

    @stack('scripts')

    {{-- اسکریپت‌های دلخواه مدیر --}}
    {!! option('info_scripts') !!}
</body>

</html>
