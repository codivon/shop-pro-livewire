@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت + لینک بازگشت به مرحله اول ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
    $type = request()->type;
    $back_url = $type == 'login';
@endphp

@section('content')
    {{-- ============================================================
         ثبت‌نام با کد تایید (شمارهٔ بدون حساب) — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: POST route('front.user.Register_Mobile')
         + hidden mobile از سشن + فیلد verify_code با name واقعی قدیمی
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">کد تایید را وارد کنید</h2>

    <form id="register-with-code-form" action="{{ route('front.user.Register_Mobile') }}" method="post">
        @csrf

        {{-- اعلان ساخت حساب جدید --}}
        <div class="iconline mb16" style="background:var(--green-soft);border-color:rgba(60,180,120,.3)">
            <span class="ico soft-green"><svg class="ic ic18"><use href="#i-info"/></svg></span>
            <div class="t1" style="font-size:12px;line-height:2">حساب کاربری با شماره موبایل <b dir="ltr">{{ session('ShowPasswordForm_Mobile_Email') }}</b> وجود ندارد. برای ساخت حساب جدید، کد تایید برای این شماره ارسال گردید.</div>
        </div>

        <input name="mobile" type="hidden" value="{{ session('ShowPasswordForm_Mobile_Email') }}">

        <div class="field">
            <label>کد ۵ رقمی پیامک‌شده</label>
            <div class="otp-row mt8" data-otp-sync>
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم اول">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم دوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم سوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم چهارم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم پنجم">
            </div>
            {{-- name واقعی قدیمی: verify_code --}}
            <input type="hidden" name="verify_code">
        </div>

        {{-- تایمر ارسال مجدد — همان #countdown-verify-end قدیمی با data-action --}}
        <div class="fs11 sub tc mt12"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-timer"/></svg> ارسال مجدد کد تا <span id="countdown-verify-end" data-action="{{ $back_url }}"></span> دیگر</div>

        @if ($errors->any())
            <span class="fs11 red mt12 tc" style="display:block" role="alert">
                <strong>{{ $errors->all()[0] }}</strong>
            </span>
        @endif

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-userplus"/></svg> ادامه</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
        var resend_time = {{ $resend_time }};
    </script>

    {{-- همگام‌سازی otp-row قالب با فیلد واقعی قدیمی (verify_code) --}}
    <script>
/* VITRIN — همگام‌سازی خانه‌های کد تایید با name واقعی فرم */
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

    <script src="{{ theme_asset('js/countdown.min.js') }}"></script>
    <script src="{{ theme_asset('js/pages/password-register-verify.js?v=3') }}"></script>
@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
