{{-- ============================================================
     VITRIN Theme — لایهٔ مستقل چک‌اوت و نتیجهٔ پرداخت (بر پایهٔ checkout.html قالب)
     ------------------------------------------------------------
     • فقط .ch-top (لوگو + مراحل خرید) + محتوا — بدون هدر/فوتر سایت
     • گارد تم روشن/تیره دقیقاً مثل layouts/master (کوکی vit-theme + پوستهٔ پنل)
     • اسکریپت‌ها: theme.js قالب (اسپرایت آیکون‌ها هم خودکار تزریق می‌شود)
     • مرجع مارک‌آپ: vitrin-html-template/checkout.html (.ch-top / .ch-steps / .ch-actions)
     ============================================================ --}}

@php
    /* ---- تم روشن/تیره: همان گارد لایهٔ اصلی (کوکی کاربر مقدم بر انتخاب مدیر) ---- */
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

    /* ---- برند و تماس (دیتای واقعی فروشگاه) ---- */
    $vitSiteTitle  = option('info_site_title', 'اوپاشاپ');
    $vitSupportTel = trim((string) option('info_support_phone', '')) ?: trim((string) option('info_tel', ''));
    $vitLogo       = trim((string) option('info_logo', ''));

    /* ---- مرحلهٔ فعال خرید: ویو می‌تواند @section('ch-step','3') بدهد (پیش‌فرض: چک‌اوت = ۲) ---- */
    $vitCoStep     = (int) trim((string) $__env->yieldContent('ch-step')) ?: 2;
    $vitCoSteps    = [1 => 'سبد خرید', 2 => 'آدرس و ارسال', 3 => 'پرداخت'];
@endphp

<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="rtl" data-theme="{{ $vit_theme_attr }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- تم روشن/تیره: مقداردهی قبل از رندر برای جلوگیری از فلش (مثل master) --}}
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

    <title>@isset($title){{ $title }} | @endisset{{ $vitSiteTitle }}</title>
    <meta name="robots" content="noindex, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Favicon --}}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ option('info_icon', theme_asset('img/logo.png')) }}">

    {{-- Styles — ترتیب دقیق قالب ویترین (+ pages برای pay-card و profile برای مودال نقشه/آدرس) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css">
    <link rel="stylesheet" href="{{ theme_asset('css/base.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/shop.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/blog.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/pages.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/profile.min.css') }}">
    <link rel="stylesheet" href="{{ theme_asset('css/mobile.min.css') }}">

    {{-- پوستهٔ رنگی پنل — بعد از همهٔ CSSها تا override کند (مثل master) --}}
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

    @stack('styles')
</head>

{{-- data-nomnav: صفحهٔ چک‌اوت ناوبری موبایل قالب را نمی‌گیرد (رفتار cart.html/checkout.html قالب) --}}
<body data-nomnav>

<div class="page co-page">

    {{-- ═══════════ نوار بالای چک‌اوت: فقط لوگو + مراحل + تماس ═══════════ --}}
    <header class="ch-top">
        <div class="wrap">
            <a class="brandlogo" href="{{ route('front.index') }}" aria-label="{{ $vitSiteTitle }}">
                @if($vitLogo)
                    <img src="{{ asset($vitLogo) }}" alt="{{ $vitSiteTitle }}" style="max-height:44px">
                @else
                    <span class="mark">
                        <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                    </span>
                    <span><span class="t1">{{ $vitSiteTitle }}</span><span class="t2">{{ $vitSiteTitle }}</span></span>
                @endif
            </a>

            <div class="ch-steps" aria-label="مراحل خرید">
                @foreach($vitCoSteps as $vitCoStepIndex => $vitCoStepLabel)
                    @if($vitCoStepIndex > 1)
                        <span class="ch-line {{ $vitCoStep >= $vitCoStepIndex ? 'on' : '' }}"></span>
                    @endif
                    @if($vitCoStepIndex < $vitCoStep)
                        <span class="done"><svg class="ic ic12"><use href="#i-check"/></svg><i>{{ $vitCoStepLabel }}</i></span>
                    @elseif($vitCoStepIndex === $vitCoStep)
                        <span class="cur"><b>{{ vitrin_fa_num($vitCoStepIndex) }}</b><i>{{ $vitCoStepLabel }}</i></span>
                    @else
                        <span><b>{{ vitrin_fa_num($vitCoStepIndex) }}</b><i>{{ $vitCoStepLabel }}</i></span>
                    @endif
                @endforeach
            </div>

            <div class="ch-actions">
                @if($vitSupportTel)
                    <a class="ch-support" href="tel:{{ preg_replace('/\s+/', '', $vitSupportTel) }}">
                        <svg class="ic ic16 green"><use href="#i-headset"/></svg> <span dir="ltr">{{ vitrin_fa_num($vitSupportTel) }}</span>
                    </a>
                @endif
                <span class="ch-secure"><svg class="ic ic16"><use href="#i-shield"/></svg> درگاه امن شاپرک</span>
                <span class="ch-theme"></span>{{-- toggle تم توسط theme.js تزریق می‌شود --}}
            </div>
        </div>
    </header>

    @yield('content')

</div>{{-- /.page.co-page --}}

<script>
    var BASE_URL = "{{ route('front.index') }}";
    var IS_RTL = 1;
    var site_title = @js($vitSiteTitle);
</script>

{{-- اسکریپت قالب ویترین (اسپرایت آیکون‌ها + initCheckout + toggle تم) --}}
<script src="{{ theme_asset('js/theme.min.js') }}"></script>

{{-- ═══ فاز ۲۳۸ — شیمِ Bootstrap-Modal برای پکیج‌های پرداخت ═══
     پکیج‌های InstallmentPayment و CreditPay مودال‌های بوت‌استرپی دارند و
     js خودشان «window.bootstrap.Modal» را صدا می‌زند؛ قالب ویترین بوت‌استرپ
     لود نمی‌کند، پس مودال یا هیچ‌وقت باز نمی‌شد یا بدون استایل وسط صفحه
     رندر می‌شد. این شیم مینیمالِ سازگار با API بوت‌استرپ (show/hide/dispose/
     getOrCreateInstance + data-bs-dismiss + بک‌دراپ + ESC) فقط وقتی بوت‌استرپ
     واقعی موجود نباشد تعریف می‌شود. اسکلت CSS در css/checkout-bridge.css است. --}}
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
           نابجار بود (module_asset خطا داده باشد) ───
       ۱) چک‌باکس استاندارد InstallmentPayment: اگر ۴۵۰ms بعد از کلیک نه مودالی
          باز شده نه هشدار صلاحیت رندر شده، مودال #installment-modal باز می‌شود.
       ۲) سوییچ/چک‌باکس پکیج‌های دیگر (مثل CreditPay): اولین مودال مخفیِ همان
          بخش پرداخت باز می‌شود — مگر اینکه JS پکیج خودش مودالی باز کرده باشد. */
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
        /* فاز ۲۳۹ — فقط چک‌باکس‌های داخل بخش پرداخت اقساطی/اعتباری */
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
@stack('scripts')

{{-- اسکریپت‌های دلخواه مدیر --}}
{!! option('info_scripts') !!}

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

</body>

</html>

@php
    session()->forget('showOrderResultInfo');
@endphp
@php session()->forget('toast-success'); @endphp
@php session()->forget('toast-error'); @endphp
@php session()->forget('toast-warning'); @endphp
