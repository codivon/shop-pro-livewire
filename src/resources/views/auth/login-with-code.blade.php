@extends('front::auth.layouts.master', ['title' => 'ورود با رمز یکبار مصرف'])

@php
    /* نقطهٔ کپچا «customer_login» — عینِ auth/login.blade.php:
       روشن/خاموش و نوع ربات‌گیر (تصویری/ریاضی/ابری) از تب «امنیت» پنل مدیریت
       تعیین می‌شود؛ وقتی مدیر خاموشش کند هیچ ویجتی رندر نمی‌شود. */
    $vitCaptchaOn    = \App\Services\SecuritySettings::captchaEnabled('customer_login');
    $vitCaptchaDriver = $vitCaptchaOn ? \App\Services\Captcha\CaptchaManager::driver('customer_login') : null;
    $vitCaptchaField  = $vitCaptchaOn ? \App\Services\Captcha\CaptchaManager::fieldFor($vitCaptchaDriver) : 'captcha';
@endphp

@section('content')
    {{-- ============================================================
         ورود با رمز یکبار مصرف — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('login-with-code.send')
         + data-redirect برای جریان قدیمی + کپچای نقطهٔ customer_login
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>ورود با رمز یکبار مصرف</h1>
        <p>شماره موبایل خود را وارد کنید تا یک کد تایید یکبارمصرف برایتان پیامک شود.</p>
    </div>

    <form id="login-with-code-form" data-redirect="{{ route('one-time-login', ['type' => 'login']) }}" action="{{ route('login-with-code.send') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="mobile">شماره موبایل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" type="text" name="mobile" id="mobile" value="{{ old('mobile') }}" placeholder="&#8294;۰۹۱۲ ۳۴۵ ۶۷۸۹&#8297;" inputmode="numeric">
            </div>
        </div>
        @error('mobile')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
        @enderror

        @if($vitCaptchaOn)
            {{-- کپچای چنددرایوره — تنظیم از تب «امنیت» پنل مدیریت --}}
            <div class="mt16">
                <x-captcha point="customer_login" />
            </div>
            @error($vitCaptchaField)
                <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
            @enderror
        @endif

        {{-- فاز ۲۳۴ — جعبهٔ خطای AJAX (خطای ارسال کد بدون رفرش صفحه) --}}
        <div class="nxa-error" id="vit-lwc-error" hidden role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span></span></div>

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="text-muted mt16" style="font-size:11.5px;text-align:center">
        <a href="{{ route('login') }}" class="nxa-link">ورود با رمز عبور</a>
    </div>
@endsection

@push('scripts')
    {{-- فاز ۲۳۴ — اعلام زیبای خطا با توست قرمز پس از ریدایرکت سرور --}}
    @if($errors->any())
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                if (window.nxToast) nxToast(@js($errors->first()), 'error');
            });
        </script>
    @endif

    {{-- ارسال آجاکسی مرحلهٔ اول — عینِ جریان قدیمی js/pages/login-with-code.js:
       POST موفق ⇒ ریدایرکت به data-redirect همراه با ?mobile= تا صفحهٔ
       «ورود با کد تایید» باز شود؛ خطا ⇒ جعبهٔ قرمز + توست + کپچای تازه.
       اگر شبکه/سرور پاسخ نداد، برگشت به ارسال معمولی تا جریان هرگز نشکند. --}}
    <script>
/* NexusTheme — ورود با رمز یکبار مصرف: مرحلهٔ اول (درخواست کد) */
(function () {
    'use strict';
    var form = document.getElementById('login-with-code-form');
    if (!form) return;

    var errBox  = document.getElementById('vit-lwc-error');
    var errText = errBox ? errBox.querySelector('span') : null;

    function showErrors(msgs) {
        if (errBox && errText) {
            errText.textContent = '';
            (msgs || []).forEach(function (m) {
                if (errText.textContent) { errText.appendChild(document.createElement('br')); }
                errText.appendChild(document.createTextNode(m));
            });
            errBox.hidden = !errText.textContent;
        }
        var first = (msgs && msgs[0]) || '';
        if (first && window.nxToast) { window.nxToast(first, 'error'); }
    }

    function refreshCaptcha() {
        try {
            if (typeof window.spCaptchaRefreshAll === 'function') { window.spCaptchaRefreshAll(); }
            else if (typeof window.spCaptchaReset === 'function') { window.spCaptchaReset(); }
        } catch (e) { /* noop */ }
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        var mobile = form.querySelector('input[name="mobile"]');
        var btn    = form.querySelector('button[type="submit"]');
        if (btn) { btn.disabled = true; }

        fetch(form.getAttribute('action'), {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            body: new FormData(form)
        }).then(function (r) {
            return r.text().then(function (t) {
                var j = null;
                try { j = JSON.parse(t); } catch (e2) { /* پاسخ متنی (success) */ }
                return { status: r.status, json: j, text: t };
            });
        }).then(function (res) {
            if (res.status >= 200 && res.status < 300) {
                /* جریان قدیمی: ریدایرکت به صفحهٔ ورود کد همراه با شمارهٔ موبایل */
                var url = new URL(form.getAttribute('data-redirect'), window.location.href);
                if (mobile) { url.searchParams.set('mobile', mobile.value || ''); }
                window.location.href = url.toString();
                return;
            }

            var msgs = [];
            if (res.json && res.json.errors) {
                Object.keys(res.json.errors).forEach(function (k) {
                    (res.json.errors[k] || []).forEach(function (m) {
                        if (msgs.indexOf(m) === -1) { msgs.push(m); }
                    });
                });
            }
            if (!msgs.length && res.json && res.json.message) { msgs.push(String(res.json.message)); }
            if (!msgs.length && res.text) { msgs.push(String(res.text).substring(0, 220)); }
            if (!msgs.length) { msgs.push('ارسال کد تایید ناموفق بود؛ لطفاً دوباره تلاش کنید.'); }

            showErrors(msgs);
            refreshCaptcha();
            if (btn) { btn.disabled = false; }
        }).catch(function () {
            /* شبکه/سرور پاسخ نداد — ارسال معمولی (form.submit رویداد submit را fire نمی‌کند) */
            if (btn) { btn.disabled = false; }
            form.submit();
        });
    });
})();
    </script>
@endpush
