{{-- ============================================================
     NexusTheme — لایهٔ مستقل چک‌اوت (بر پایهٔ checkout.html قالب NEXSU)
     ------------------------------------------------------------
     • طبق نیاز محصول: نه هدر اصلی سایت و نه فوتر — فقط نوار کمینهٔ
       «لوگو + مراحل خرید» (ch-top) و محتوای فرم تسویه
     • تم روشن/تیره: کوکی nx-theme (سمت سرور روی <html> رندر می‌شود)
       + localStorage «nx-theme» — main.js قبل از رندر اجرا می‌شود
     • پوستهٔ رنگی پنل (PaletteEngine → option nexus_appearance)
       به‌صورت override متغیرهای CSS قالب (--volt و ...) تزریق می‌شود
     • اسکریپت‌های لازم چک‌اوت: main.js + nx-app.js + Livewire
     • Section/Stackها که صفحهٔ چک‌اوت پر می‌کند:
       @section('content') | @section('ch-step') (پیش‌فرض ۲)
       @push('styles') | @push('scripts-top-js') | @push('scripts')
     • GTM & Meta Pixel از لایهٔ قدیمی حفظ شده (پیگیری تبدیل در چک‌اوت)
     ============================================================ --}}

@php
    /* ---- تم روشن/تیره: کوکی کاربر مقدم بر انتخاب مدیر ---- */
    $nx_theme_cookie = $_COOKIE['nx-theme'] ?? '';

    try {
        $vit_appearance_state = \Themes\NexusTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $vit_appearance_error) {
        $vit_appearance_state = null;
    }

    $nx_appearance_payload = $vit_appearance_state['payload'] ?? null;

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

    $vit_theme_attr = match ($nx_theme_cookie) {
        'dark'  => 'dark',
        'light' => 'light',
        default => ($nx_appearance_payload['mode'] ?? 'dark') === 'light' ? 'light' : 'dark',
    };

    /* ---- رنگ‌های پوسته برای تزریق متغیرهای CSS قالب نکسو ---- */
    $vit_base  = $nx_appearance_payload['base'] ?? '#c8ff2e';
    $vit_hover = $nx_appearance_payload['hover'] ?? '#8fb800';
    $vit_dark_base  = $nx_appearance_payload['dark_base'] ?? '#c8ff2e';
    $vit_dark_hover = $nx_appearance_payload['dark_hover'] ?? '#d9ff5c';

    try {
        $vit_engine  = \Themes\NexusTheme\src\Support\PaletteEngine::class;
        $vit_rgb     = $vit_engine::hexToRgbString($vit_base);
        $vit_rgb_dk  = $vit_engine::hexToRgbString($vit_dark_base);
    } catch (\Throwable $vit_rgb_error) {
        $vit_rgb    = '200, 255, 46';
        $vit_rgb_dk = '200, 255, 46';
    }

    /* گرادیان دلخواه مدیر */
    $nx_gradient_co = collect($nx_appearance_payload['gradient'] ?? [])->filter()->values();
    $nx_grad_css_co = $nx_gradient_co->count() >= 2
        ? 'linear-gradient(' . (int) ($nx_appearance_payload['gradient_angle'] ?? 120) . 'deg, ' . $nx_gradient_co->take(2)->implode(', ') . ')'
        : 'linear-gradient(120deg,#c8ff2e 0%,#38e1ff 100%)';

    $vit_font      = $nx_appearance_payload['font_color'] ?? null;
    $vit_font_dark = $nx_appearance_payload['font_color_dark'] ?? null;

    /* ---- برند و تماس (دیتای واقعی فروشگاه) ---- */
    $vitSiteTitle  = option('info_site_title', 'فروشگاه');
    $vitSupportTel = trim((string) option('info_support_phone', '')) ?: trim((string) option('info_tel', ''));
    $vitLogo       = trim((string) option('info_logo', ''));
    /* فاز ۱۷ — لوگوی دارک‌مود در چک‌اوت: مثل هدر اصلی، در تم تیره «info_logo_dark»
       و در تم روشن لوگوی اصلی رندر می‌شود (مارک‌آپ دوتایی + CSS سوییچ nx-extra.css) */
    $vitLogoDark   = trim((string) option('info_logo_dark', ''));

    /* فاز ۱۷ — رنگ‌بندی نئون (data-accent) هم با کوکی همگام می‌شود تا چک‌اوت
       دقیقاً مثل صفحات دیگر رفتار کند (ریشهٔ «چک‌اوت از تم رنگی پشتیبانی نمی‌کند») */
    $vit_accent_cookie = $_COOKIE['nx-accent'] ?? '';

    /* ---- مرحلهٔ فعال خرید: ویو می‌تواند @section('ch-step','3') بدهد (پیش‌فرض: چک‌اوت = ۲) ---- */
    $vitCoStep  = (int) trim((string) $__env->yieldContent('ch-step')) ?: 2;
    $vitCoSteps = [1 => 'سبد خرید', 2 => 'آدرس و ارسال', 3 => 'پرداخت'];
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $vit_theme_attr }}"@if(in_array($vit_accent_cookie, ['volt','magenta','cyan','amber','red'], true)) data-accent="{{ $vit_accent_cookie }}"@endif>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره + رنگ‌بندی نئون: مقداردهی قبل از رندر برای جلوگیری از فلش (الگوی master) --}}
    <script>
/* NEXUS — anti-FOUC guard (نسخهٔ تم با همگام‌سازی کوکی سرور + رنگ‌بندی نئون) */
(function () {
    'use strict';
    function currentTheme() {
        try {
            var s = localStorage.getItem('nx-theme');
            if (s === 'dark' || s === 'light') return s;
        } catch (e) { /* localStorage در دسترس نیست */ }
        return document.documentElement.getAttribute('data-theme') || 'dark';
    }
    (function applyTheme() {
        try {
            var t = localStorage.getItem('nx-theme');
            if (t === 'dark' || t === 'light') document.documentElement.setAttribute('data-theme', t);
            var a = localStorage.getItem('nx-accent');
            if (a) document.documentElement.setAttribute('data-accent', a);
        } catch (e) { /* localStorage در دسترس نیست */ }
        document.documentElement.setAttribute('data-theme', currentTheme());
    })();
    try {
        if (document.cookie.indexOf('nx-theme=' + currentTheme()) === -1) {
            document.cookie = 'nx-theme=' + currentTheme() + ';path=/;max-age=31536000;SameSite=Lax';
        }
    } catch (e) { /* کوکی در دسترس نیست */ }
})();
    </script>

    <title>@isset($title){{ $title }} | @endisset{{ $vitSiteTitle }}</title>
    <meta name="robots" content="noindex, follow">

    {{-- برای ایجکسی‌های چک‌اوت (قیمت‌ها، آدرس، کد تخفیف) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- Styles — قالب NEXSU (+ nx-profile برای مودال نقشه/آدرس) --}}
    <link rel="stylesheet" href="{{ theme_asset('css/fonts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/style.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-extra.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/extra-carts.css') }}?v={{ config('front.version') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/nx-profile.css') }}?v={{ config('front.version') }}">

    {{-- پوستهٔ رنگی پنل — بعد از همهٔ CSSها تا override کند (مثل master)
         نکسو دارک بومی است؛ :root = حالت تیره، [data-theme=light] = حالت روشن --}}
    <style data-nexus-appearance>
        :root {
            --volt: {{ $vit_dark_base }};
            --volt-strong: {{ $vit_dark_hover }};
            --volt-dim: rgba({{ $vit_rgb_dk }}, 0.14);
            --grad-volt: {{ $nx_grad_css_co }};
            --shadow-volt: 0 12px 42px -10px rgba({{ $vit_rgb_dk }}, 0.35);
            @if(!empty($vit_font_dark))
            --text: {{ $vit_font_dark }};
            @endif
        }
        html[data-theme="light"] {
            --volt: {{ $vit_base }};
            --volt-strong: {{ $vit_hover }};
            --volt-dim: rgba({{ $vit_rgb }}, 0.13);
            @if(!empty($vit_font))
            --text: {{ $vit_font }};
            @endif
        }
        html[data-accent="magenta"] { --volt: #ff2d78 !important; --volt-dim: rgba(255,45,120,.14) !important; }
        html[data-accent="cyan"] { --volt: #38e1ff !important; --volt-dim: rgba(56,225,255,.13) !important; }
        html[data-accent="amber"] { --volt: #ffb020 !important; --volt-dim: rgba(255,176,32,.15) !important; }
        html[data-accent="red"] { --volt: #ff4757 !important; --volt-dim: rgba(255,71,87,.14) !important; }
    </style>

    @stack('styles')

    {{-- GTM & Meta Pixel — پیگیری تبدیل در چک‌اوت (از لایهٔ قدیمی) --}}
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
</head>

{{-- data-nomnav: صفحهٔ چک‌اوت ناوبری موبایل قالب را نمی‌گیرد (رفتار cart.html/checkout.html قالب) --}}
<body data-nomnav>

<div class="nx-checkout-page">

    {{-- ═══════════ نوار کمینهٔ چک‌اوت: فقط لوگو + مراحل خرید + تماس ═══════════ --}}
    <header class="ch-top">
        <div class="nx-container ch-top-in">
            <a class="nx-logo{{ $vitLogoDark ? ' nx-has-darklogo' : '' }}" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                @if($vitLogo)
@php /* فاز ۱۷ — رندر دوتایی لوگو: در تم تاریک نسخهٔ دارک (info_logo_dark) و در تم روشن لوگوی اصلی نمایش داده می‌شود (CSS: nx-extra.css .nx-has-darklogo) */ @endphp
                    <img class="nx-logo-light" src="{{ nexus_img($vitLogo, 300, 300) }}"
                         alt="{{ $vitSiteTitle }}" style="width:auto;height:38px;max-width:none">
                    @if($vitLogoDark)
                        <img class="nx-logo-dark" src="{{ nexus_img($vitLogoDark, 300, 300) }}"
                             alt="{{ $vitSiteTitle }}" style="width:auto;height:38px;max-width:none">
                    @endif
                @else
                    <span><b>{{ strtoupper($vitSiteTitle) }}</b><small>{{ $vitSiteTitle }}</small></span>
                @endif
            </a>

            <div class="ch-steps" aria-label="مراحل خرید">
                @foreach($vitCoSteps as $vitCoStepIndex => $vitCoStepLabel)
                    @if($vitCoStepIndex > 1)
                        <span class="ch-line {{ $vitCoStep >= $vitCoStepIndex ? 'on' : '' }}"></span>
                    @endif
                    @if($vitCoStepIndex < $vitCoStep)
                        <span class="done"><svg width="13" height="13"><use href="#i-check"/></svg><i>{{ $vitCoStepLabel }}</i></span>
                    @elseif($vitCoStepIndex === $vitCoStep)
                        <span class="cur"><b class="nx-num">{{ nexus_fa_num($vitCoStepIndex) }}</b><i>{{ $vitCoStepLabel }}</i></span>
                    @else
                        <span><b class="nx-num">{{ nexus_fa_num($vitCoStepIndex) }}</b><i>{{ $vitCoStepLabel }}</i></span>
                    @endif
                @endforeach
            </div>

            <div class="ch-actions">
                @if($vitSupportTel)
                    <a class="ch-support" href="tel:{{ preg_replace('/\s+/', '', $vitSupportTel) }}">
                        <svg width="15" height="15" style="color:var(--green)"><use href="#i-headset"/></svg> <span dir="ltr">{{ nexus_fa_num($vitSupportTel) }}</span>
                    </a>
                @endif
                <span class="ch-secure"><svg width="15" height="15"><use href="#i-shield"/></svg> درگاه امن شاپرک</span>
                <button class="nx-icon-btn nx-theme-btn" data-theme-toggle aria-label="تغییر تم">
                    <svg class="i-moon" width="17" height="17"><use href="#i-moon"/></svg>
                    <svg class="i-sun" width="17" height="17"><use href="#i-sun"/></svg>
                </button>
            </div>
        </div>
    </header>

    @yield('content')

</div>{{-- /.page.co-page --}}

<!-- اسپرایت آیکون‌های قالب -->
@include('front::partials.nx-sprite')

<script>
    var BASE_URL = "{{ route('front.index') }}";
    var IS_RTL = {{ $current_local['direction'] == 'rtl' ? 1 : 0 }};
    var site_title = @js($vitSiteTitle);
</script>

{{-- هستهٔ قالب NEXSU + چسب فروشگاه -- data-navigate-once + نسخه‌دار مثل master --}}
{{-- jQuery برای پکیج‌ها --}}
<script src="{{ theme_asset('vendor/jquery/jquery.min.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
<script src="{{ theme_asset('js/main.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
<script src="{{ theme_asset('js/nx-app.js') }}?v={{ config('front.version') }}" data-navigate-once></script>

{{-- ═══ فاز ۲۳۹ — شیمِ Bootstrap-Modal برای پکیج‌های پرداخت اقساطی/اعتباری ═══
     علت: پکیج‌های InstallmentPayment/CreditPay مارک‌آپ بوت‌استرپی دارند و
     «window.bootstrap.Modal» را صدا می‌زنند؛ قبلاً این شیم فقط در carts/layout
     بود (صفحهٔ نتیجهٔ پرداخت) و خود صفحهٔ چک‌اوت آن را نداشت ⇒ سوییچ اقساط
     هیچ مودالی باز نمی‌کرد. API سازگار بوت‌استرپ (show/hide/dispose/
     getOrCreateInstance + data-bs-dismiss/toggle + بک‌دراپ + ESC) فقط وقتی
     بوت‌استرپ واقعی موجود نباشد تعریف می‌شود. اسکلت CSS در checkout-bridge.css. --}}
<script>
(function () {
    'use strict';
    if (window.bootstrap && window.bootstrap.Modal) { return; } /* بوت‌استرپ واقعی موجود است */

    var instances = new WeakMap();

    function emit(el, type) {
        try { el.dispatchEvent(new CustomEvent(type, { bubbles: true, cancelable: true })); } catch (e) { /*noop*/ }
    }

    function Modal(el, config) {
        this._el = el || null;
        this._backdrop = null;
        this._config = Object.assign({ backdrop: true, keyboard: true }, config || {});
        if (el && el.getAttribute && el.getAttribute('data-bs-backdrop') === 'static') {
            this._config.backdrop = 'static';
        }
        if (el) { instances.set(el, this); }
    }

    Modal.prototype.show = function () {
        var el = this._el;
        if (!el) { return; }
        window.__vitModalStack = window.__vitModalStack || [];
        var stack = window.__vitModalStack;
        if (stack.indexOf(this) === -1) { stack.push(this); }

        emit(el, 'show.bs.modal');
        if (!this._backdrop && this._config.backdrop) {
            var bd = document.createElement('div');
            bd.className = 'modal-backdrop';
            document.body.appendChild(bd);
            var self = this;
            bd.addEventListener('click', function () {
                if (self._config.backdrop !== 'static') { self.hide(); }
            });
            this._backdrop = bd;
        }
        el.classList.add('show');
        el.style.display = 'flex';
        document.body.classList.add('modal-open');
        emit(el, 'shown.bs.modal');
    };

    Modal.prototype.hide = function () {
        var el = this._el;
        if (!el) { return; }
        emit(el, 'hide.bs.modal');
        el.classList.remove('show');
        el.style.display = 'none';
        if (this._backdrop && this._backdrop.parentNode) {
            this._backdrop.parentNode.removeChild(this._backdrop);
        }
        this._backdrop = null;
        var stack = window.__vitModalStack || [];
        var idx = stack.indexOf(this);
        if (idx !== -1) { stack.splice(idx, 1); }
        if (stack.length === 0) { document.body.classList.remove('modal-open'); }
        emit(el, 'hidden.bs.modal');
    };

    Modal.prototype.dispose = function () {
        this.hide();
        if (this._el) { instances.delete(this._el); }
    };

    Modal.getInstance = function (el) {
        return (el && instances.get(el)) || null;
    };
    Modal.getOrCreateInstance = function (el, config) {
        return Modal.getInstance(el) || new Modal(el, config);
    };

    window.bootstrap = window.bootstrap || {};
    window.bootstrap.Modal = Modal;

    /* بستن با [data-bs-dismiss="modal"] و بازکردن با [data-bs-toggle="modal"] */
    document.addEventListener('click', function (e) {
        var dis = e.target.closest ? e.target.closest('[data-bs-dismiss="modal"]') : null;
        if (dis) {
            var m = dis.closest('.modal');
            if (m) { Modal.getOrCreateInstance(m).hide(); }
            return;
        }
        var tog = e.target.closest ? e.target.closest('[data-bs-toggle="modal"]') : null;
        if (tog) {
            var target = tog.getAttribute('data-bs-target') || tog.getAttribute('href') || '';
            if (target) {
                var t = document.querySelector(target);
                if (t) { Modal.getOrCreateInstance(t).show(); }
            }
        }
    });

    /* ESC — فقط بالاترین مودالِ باز */
    document.addEventListener('keydown', function (e) {
        if (e.key !== 'Escape') { return; }
        var stack = window.__vitModalStack || [];
        var top = stack[stack.length - 1];
        if (top && top._config.keyboard !== false) { top.hide(); }
    });

    /* ─── پشتیبانِ تم: بازکردن مودالِ اقساط با سوییچ حتی اگر JS خود پکیج
           نابجار بود ───
       ۱) چک‌باکس استاندارد InstallmentPayment: اگر ۴۵۰ms بعد از کلیک نه مودالی
          باز شده نه هشدار صلاحیت رندر شده، مودال #installment-modal باز می‌شود.
       ۲) هر المان toggle اقساط (سوییچ/چک‌باکس/دکمهٔ کلاس یا id شامل
          installment-toggle): اولین مودال مخفیِ بخش پرداخت باز می‌شود —
          مگر اینکه JS پکیج خودش مودالی باز کرده باشد. */
    function vitOpenFallbackModal() {
        if (document.querySelector('.modal.show')) { return; }
        var modals = document.querySelectorAll('.co-pay-list .modal, .vit-inst-hub .modal, #checkout-form .modal');
        for (var i = 0; i < modals.length; i++) {
            if (!modals[i].classList.contains('show')) {
                Modal.getOrCreateInstance(modals[i]).show();
                return;
            }
        }
    }
    document.addEventListener('change', function (e) {
        var t = e.target;
        if (!t || t.type !== 'checkbox' || !t.checked) { return; }
        /* فقط چک‌باکس‌های داخل بخش پرداخت اقساطی/اعتباری */
        if (!(t.closest && t.closest('.vit-inst-hub, .co-pay-list'))) { return; }
        setTimeout(function () {
            if (document.querySelector('.modal.show')) { return; }
            /* فقط هشدارِ عدم صلاحیت جلوی بازشدن را می‌گیرد؛ badge تأییدِ صلاحیت
               یعنی کاربر واجد شرط است و باید مودال تنظیمات دیده شود */
            if (document.getElementById('eligibility-alert')) { return; }
            var m = document.getElementById('installment-modal');
            if (m && !m.classList.contains('show')) { Modal.getOrCreateInstance(m).show(); return; }
            vitOpenFallbackModal();
        }, 450);
    });
    document.addEventListener('click', function (e) {
        var t = e.target.closest ? e.target.closest('[class*="installment-toggle"], [id*="installment-toggle"]') : null;
        if (!t || t.closest('#installment-toggle-card')) { return; }
        setTimeout(vitOpenFallbackModal, 350);
    });
})();
</script>

@stack('scripts-top-js')

{{-- فاز ۱۸۸ — اسکریپت‌های لایووایر تا ویجت‌های لایووایر صفحه کار کنند (با گارد نصب نبودن پکیج) --}}
@if (class_exists(\Livewire\Livewire::class))
    <livewire:scripts />
@endif

{{-- موتور SPA (بعد از livewire:scripts؛ برگشت «بازگشت به سبد خرید» هم نرم می‌شود) --}}
@if (class_exists(\Livewire\Livewire::class))
    <script src="{{ theme_asset('js/nx-spa.js') }}?v={{ config('front.version') }}" data-navigate-once></script>
@endif

@stack('scripts')

{{-- اسکریپت‌های دلخواه مدیر --}}
{!! option('info_scripts') !!}

{{-- توست‌های سرور با موتور توست قالب ویترین --}}
@if(session('toast-success'))
    <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-success'))); });</script>
@endif
@if(session('toast-error'))
    <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-error'))); });</script>
@endif
@if(session('toast-warning'))
    <script>window.addEventListener('DOMContentLoaded',function(){ if(window.nxToast) window.nxToast(@js(session('toast-warning'))); });</script>
@endif

</body>

</html>

@php
    session()->forget('showOrderResultInfo');
@endphp
@php session()->forget('toast-success'); @endphp
@php session()->forget('toast-error'); @endphp
@php session()->forget('toast-warning'); @endphp
