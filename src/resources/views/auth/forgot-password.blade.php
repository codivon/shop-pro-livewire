@extends('front::auth.layouts.master', ['title' => 'فراموشی رمز عبور'])

@section('content')
    {{-- ============================================================
         یادآوری کلمه عبور — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('password.send') + data-redirect
         + کپچا از تنظیمات تب امنیت (نقطهٔ forgot_password):
         وقتی کپچای اصلی خاموش است یا این نقطه خاموش است، ویجت رندر نمی‌شود.
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>یاد آوری کلمه عبور</h1>
        <p>شماره موبایلی که با آن ثبت‌نام کرده‌اید را وارد کنید؛ کد تایید برای بازیابی رمز پیامک می‌شود.</p>
    </div>

    <form id="forgot-password-form" data-redirect="{{ route('one-time-login') }}" action="{{ route('password.send') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="mobile">شماره موبایل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" type="text" name="mobile" id="mobile" placeholder="&#8294;۰۹۱۲ ۳۴۵ ۶۷۸۹&#8297;" inputmode="numeric">
            </div>
        </div>
        @error('mobile')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- کپچای چنددرایوره — نقطهٔ forgot_password از تب امنیت.
            وقتی کپچای اصلی یا این نقطه خاموش است، ویجت کاملاً رندر نمی‌شود. --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('forgot_password'))
            @php $fpDriver = \App\Services\Captcha\CaptchaManager::driver('forgot_password'); @endphp
            @php $fpField  = \App\Services\Captcha\CaptchaManager::fieldFor($fpDriver); @endphp
            <div class="mt16">
                <x-captcha point="forgot_password" />
            </div>
            @error($fpField)
                <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="text-muted mt16" style="font-size:11.5px;text-align:center">رمز خود را به یاد دارید؟ <a href="{{ route('login') }}" class="nxa-link">وارد شوید</a></div>
@endsection

@push('scripts')
    {{-- ارسال آجاکسی — عینِ جریان قدیمی js/pages/forgot-password.js:
       POST موفق ⇒ ریدایرکت به data-redirect همراه با ?mobile= تا صفحهٔ
       «تغییر رمز با کد تایید» باز شود؛ خطا ⇒ توست قرمز + کپچای تازه.
       اگر شبکه/سرور پاسخ نداد، برگشت به ارسال معمولی تا جریان هرگز نشکند. --}}
    <script>
/* NexusTheme — فراموشی رمز عبور: درخواست کد */
(function () {
    'use strict';
    var form = document.getElementById('forgot-password-form');
    if (!form) return;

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
                /* جریان قدیمی: ریدایرکت به صفحهٔ تغییر رمز همراه با شمارهٔ موبایل */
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

            var first = msgs[0] || '';
            if (first && window.nxToast) { window.nxToast(first, 'error'); }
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
