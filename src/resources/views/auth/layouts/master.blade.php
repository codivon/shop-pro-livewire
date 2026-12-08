{{-- ============================================================
     VITRIN Theme — لایوت مستقل احراز هویت (بر پایهٔ auth.html قالب ویترین)
     ------------------------------------------------------------
     • ساختار دوستونهٔ auth.html: auth-art (معرفی + آیکن‌ها + آمار)
       + auth-panel > auth-card (بازگشت به فروشگاه + برند + @yield('content'))
     • بدون هدر/فوتر سایت — body با data-nomnav مثل auth.html قالب
     • تم روشن/تیره: کوکی vit-theme (سمت سرور روی <html>) + localStorage
       — قبل از رندر اعمال می‌شود تا فلش نگیرد (همان گارد layouts/master)
     • پوستهٔ رنگی پنل (PaletteEngine → option vitrin_appearance)
       کپی همان تزریق متغیرهای CSS قالب ویترین از layouts/master.blade.php
     • اسکریپت‌ها: همان ست موردنیاز فرم‌های احراز هویت قدیمی
       (jQuery + blockUI + validate + customToast + scripts.js + countdown)
       تا منطق AJAX فرم‌ها (login.js / verify.js / one-time-login.js و…)
       و افزونهٔ activationCodeInput کد تایید دست‌نخورده بماند + theme.js
     ============================================================ --}}
@php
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

    /* ---- هویت فروشگاه برای ستون معرفی ---- */
    $vitSiteTitle = option('info_site_title', 'اوپاشاپ');
    $vitLogo      = trim((string) option('info_logo', ''));

    /* فاز ۲۳۴ — لوگوی صفحات احراز هویت همیشه «تصویر» است:
       • اگر مدیر لوگو را با آدرس کامل (http/https) ثبت کرده باشد همان URL استفاده می‌شود
         (asset() روی URL کامل خراب می‌کند و لوگو را ناپدید می‌کرد)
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

    {{-- صفحات احراز هویت ایندکس نمی‌شوند (مطابق auth.html قالب) --}}
    <meta name="robots" content="noindex, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description ?? option('info_short_description') }}">

    {{-- Title --}}
    <title>{{ isset($title) ? $title . ' | ' : '' }}{{ option('info_site_title', 'اوپاشاپ') }}</title>

    {{-- Styles — همان ست auth.html قالب ویترین —
        فاز ۲۳۲: فونت وزیرمتن از فایل محلی قالب لود می‌شود (CDN در ایران مسدود است) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/vazirmatn.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/shop.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/blog.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/mobile.css') }}">

    {{-- فاز ۲۶۲ — بارگذاری فونت‌های آیکون برای ویجت کپچای مرکزی (captcha.blade.php):
        MDI (Material Design Icons) برای آیکون‌های shield-key/loading/refresh/alert-circle
        و Font Awesome برای آیکون‌های پکیج‌های افزودنی. این فایل‌ها قبلاً در layouts/master
        اصلی لود می‌شدند ولی auth/layouts جداگانه بود و آیکون دکمه «تولید کد کپچا»
        نمایش داده نمی‌شد. --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"
          media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}"></noscript>
    @if (file_exists(public_path('themes/VitrinTheme/vendor/material-icons/material-icons.css')))
        <link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"
              media="print" onload="this.media='all'">
        <noscript><link rel="stylesheet" href="{{ theme_asset('vendor/material-icons/material-icons.css') }}"></noscript>
    @endif

    {{-- پوستهٔ رنگی پنل — کپی تزریق متغیرهای CSS از layouts/master.blade.php --}}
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

    @yield('style')
    @stack('styles')
</head>

<body data-nomnav>

    {{-- ============================================================
         ستون معرفی (auth-art) + پنل فرم (auth-panel > auth-card)
         — ساختار عیناً از auth.html قالب ویترین
    ============================================================ --}}
    <div class="auth-layout">

        <aside class="auth-art">
            <a class="brandlogo" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                <span class="mark vit-logo-mark"><img src="{{ $vitLogoSrc }}" alt="{{ $vitSiteTitle }}" onerror="this.onerror=null;this.src='{{ $vitLogoFallback }}';"></span>
                <span><span class="t1" style="color:#fff">{{ $vitSiteTitle }}</span><span class="t2" style="color:rgba(255,255,255,.7)">ONLINE SHOP</span></span>
            </a>
            <h2 class="fs28 white mt24">به {{ $vitSiteTitle }} خوش آمدید</h2>
            <p class="mt8" style="color:rgba(255,255,255,.75);max-width:420px;line-height:2.2;font-size:13px">با یک حساب کاربری ساده، سفارش‌هایت را پیگیری کن، کالاهای موردعلاقه را ذخیره کن و از تخفیف‌های اختصاصی اعضا جا نمان.</p>
            <div class="col g10 mt24" style="max-width:420px">
                <div class="iconline" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);color:#fff">
                    <span class="ico soft-orange"><svg class="ic ic18"><use href="#i-truck"/></svg></span>
                    <div><div class="t1 white">ارسال سریع به سراسر ایران</div><div class="t2" style="color:rgba(255,255,255,.6)">سفارش امروز، تحویل فردا در تهران</div></div>
                </div>
                <div class="iconline" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);color:#fff">
                    <span class="ico soft-green"><svg class="ic ic18"><use href="#i-shield"/></svg></span>
                    <div><div class="t1 white">خرید مطمئن و امن</div><div class="t2" style="color:rgba(255,255,255,.6)">ضمانت اصالت کالا روی همه سفارش‌ها</div></div>
                </div>
                <div class="iconline" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);color:#fff">
                    <span class="ico soft-gold"><svg class="ic ic18"><use href="#i-percent"/></svg></span>
                    <div><div class="t1 white">خرید اقساطی بدون ضامن</div><div class="t2" style="color:rgba(255,255,255,.6)">تا ۱۲ ماه با اعتبارسنجی آنی</div></div>
                </div>
            </div>
            <div class="grid gc3 mt24" style="max-width:420px">
                <div class="stat tc" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);padding:14px 8px">
                    <div class="num white fs18">۵٬۲۰۰+</div>
                    <div class="lbl" style="color:rgba(255,255,255,.6)">کالای متنوع</div>
                </div>
                <div class="stat tc" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);padding:14px 8px">
                    <div class="num white fs18">۴۸۰ هزار</div>
                    <div class="lbl" style="color:rgba(255,255,255,.6)">مشتری راضی</div>
                </div>
                <div class="stat tc" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.14);padding:14px 8px">
                    <div class="num white fs18">۹۸٪</div>
                    <div class="lbl" style="color:rgba(255,255,255,.6)">رضایت از خرید</div>
                </div>
            </div>
            <div class="row g10 mt24">
                <a href="#" class="btn btn-outline-white btn-sm"><svg class="ic ic16"><use href="#i-download"/></svg> دانلود مستقیم اپ</a>
                <a href="#" class="btn btn-outline-white btn-sm"><svg class="ic ic16"><use href="#i-external"/></svg> کافه بازار</a>
            </div>
        </aside>

        <div class="auth-panel">
            <div class="auth-card">
                <a href="{{ route('front.index') }}" class="vit-auth-back"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت به فروشگاه</a>

                {{-- فاز ۲۶۳ — بازطراحی بخش برند/لوگو در صفحات احراز هویت.
                     قبلاً لوگو و متن در یک ردیف افقی با فاصله‌گذاری ناهماهنگ و
                     برچسب «ONLINE SHOP» تکراری بود. حالا: لوگوی بزرگ‌تر در یک
                     کارت برجسته، فقط نام فروشگاه زیر آن، چیدمان عمودی مدرن. --}}
                <div class="vit-auth-brand">
                    <div class="vit-auth-brand__logo">
                        <img src="{{ $vitLogoSrc }}" alt="{{ $vitSiteTitle }}" onerror="this.onerror=null;this.src='{{ $vitLogoFallback }}';">
                    </div>
                    <h2 class="vit-auth-brand__title">{{ $vitSiteTitle }}</h2>
                </div>

                @yield('content')

                <p class="fs11 sub tc mt16">ورود شما به معنای پذیرش <a href="/rules/" class="red fw8">قوانین و مقررات</a> و <a href="/privacy-polices/" class="red fw8">حریم خصوصی</a> {{ $vitSiteTitle }} است.</p>
            </div>
        </div>

    </div>

    <script>
        var BASE_URL = "{{ route('front.index') }}";
        var IS_RTL = 1;
        var site_title = "{{ option('info_site_title', 'اوپاشاپ') }}";
    </script>

    {{-- ست اسکریپت‌های مشترک فرم‌های احراز هویت (حفظ منطق لایوت قدیمی) —
        block/unblock و افزونهٔ activationCodeInput در scripts.js هستند --}}
    <script src="{{ theme_asset('js/jquery.min.js') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/plugins/jquery.blockUI.js') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/jquery.validate.min.js') }}" data-navigate-once></script>
    <script src="{{ theme_asset('js/plugins/jquery-validation/localization/messages_fa.min.js') }}?v=2" data-navigate-once></script>
    <script src="{{ asset('back/assets/js/customToast.js') }}?v=9" data-navigate-once></script>
    <script src="{{ theme_asset('js/scripts.js') }}?v=14" data-navigate-once></script>
    <script src="{{ theme_asset('js/jquery.countdown.min.js') }}" data-navigate-once></script>

    {{-- اسکریپت قالب ویترین (توست‌ها، تم روشن/تیره و…) --}}
    <script src="{{ theme_asset('js/theme.js') }}?v={{ config('front.version') }}" data-navigate-once></script>

    {{-- فاز ۲۳۹ — لایووایر + موتور SPA: «بازگشت به فروشگاه» و لینک‌های خروج از
         جریان لاگین هم بدون رفرش ناوبری می‌شوند (با گارد نصب نبودن پکیج) --}}
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:scripts />
        <script src="{{ theme_asset('js/vit-spa.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
    @endif

    {{-- توست‌های سرور با موتور توست قالب ویترین --}}
    @if(session('toast-success'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-success'))); });</script>
    @endif
    @if(session('toast-error'))
        {{-- فاز ۲۳۴ — توست خطا با استایل قرمز (نه استایل موفقیت) --}}
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-error')), null, 'error'); });</script>
    @endif
    @if(session('toast-warning'))
        <script>window.addEventListener('DOMContentLoaded',function(){ if(window.vitrinToast) window.vitrinToast(@js(session('toast-warning')), null, 'warn'); });</script>
    @endif

    @stack('scripts')

    {{-- اسکریپت‌های دلخواه مدیر --}}
    {!! option('info_scripts') !!}
</body>

</html>
