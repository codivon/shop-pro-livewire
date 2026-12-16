@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت + لینک بازگشت به مرحله اول ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
    $type = request()->type;
    $back_url = $type == 'login';
@endphp

@section('content')
    {{-- ============================================================
         ثبت‌نام با کد تایید (شمارهٔ بدون حساب) — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: POST route('front.user.Register_Mobile')
         + hidden mobile از سشن + فیلد verify_code با name واقعی قدیمی
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>کد تایید را وارد کنید</h1>
    </div>

    <form id="register-with-code-form" action="{{ route('front.user.Register_Mobile') }}" method="post" class="mt24">
        @csrf

        {{-- اعلان ساخت حساب جدید --}}
        <div class="nx-otp-note nx-otp-note--green">
            <svg width="15" height="15"><use href="#i-help"/></svg>
            <span>حساب کاربری با شماره موبایل <b dir="ltr">{{ session('ShowPasswordForm_Mobile_Email') }}</b> وجود ندارد. برای ساخت حساب جدید، کد تایید برای این شماره ارسال گردید.</span>
        </div>

        <input name="mobile" type="hidden" value="{{ session('ShowPasswordForm_Mobile_Email') }}">

        <div class="nx-field mt16">
            <label class="nx-label">کد ۵ رقمی پیامک‌شده</label>
            <div class="nx-otp mt8" data-otp-sync aria-label="کد پنج رقمی تأیید">
                <input type="text" maxlength="1" inputmode="numeric" autocomplete="one-time-code" aria-label="رقم اول">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم دوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم سوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم چهارم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم پنجم">
            </div>
            {{-- name واقعی قدیمی: verify_code --}}
            <input type="hidden" name="verify_code">
        </div>

        {{-- تایمر ارسال مجدد — همان #countdown-verify-end قدیمی با data-action (رندر با زیرساخت لایوت) --}}
        <div class="nxa-resend"><svg width="13" height="13"><use href="#i-clock"/></svg> ارسال مجدد کد تا <b class="nx-num" id="countdown-verify-end" data-action="{{ $back_url }}"></b> دیگر</div>

        @if ($errors->any())
            <span class="nxa-error-inline mt16" style="display:block;text-align:center" role="alert">
                <strong>{{ $errors->all()[0] }}</strong>
            </span>
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-user"/></svg> ادامه</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
        var resend_time = {{ $resend_time }};
    </script>

    {{-- همگام‌سازی خانه‌های کد تایید با فیلد واقعی قدیمی (verify_code) --}}
    <script>
/* NexusTheme — همگام‌سازی خانه‌های کد تایید با name واقعی فرم */
(function () {
    'use strict';
    document.querySelectorAll('[data-otp-sync]').forEach(function (row) {
        var form = row.closest('form');
        if (!form) return;
        var target = form.querySelector('input[name="verify_code"]');
        if (!target) return;
        var boxes = Array.prototype.slice.call(row.querySelectorAll('input'));

        function sync() {
            target.value = boxes.map(function (b) { return (b.value || '').replace(/\D/g, ''); }).join('');
        }

        boxes.forEach(function (box, i) {
            box.addEventListener('input', function () {
                box.value = box.value.replace(/\D/g, '').slice(-1);
                sync();
                if (box.value && boxes[i + 1]) boxes[i + 1].focus();
            });
            box.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !box.value && boxes[i - 1]) {
                    boxes[i - 1].focus();
                    boxes[i - 1].value = '';
                    sync();
                }
            });
            box.addEventListener('paste', function (e) {
                e.preventDefault();
                var digits = (e.clipboardData ? e.clipboardData.getData('text') : '').replace(/\D/g, '');
                boxes.forEach(function (b, j) { b.value = digits[j] || ''; });
                sync();
                var last = Math.min(digits.length, boxes.length) - 1;
                if (last >= 0) boxes[last].focus();
            });
        });
    });
})();
    </script>
@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
