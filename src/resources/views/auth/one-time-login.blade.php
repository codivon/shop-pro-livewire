@extends('front::auth.layouts.master', ['title' => 'ورود با کد تایید'])

@php
    /* ---- منطق قدیمی: نوع مسیر (ورود / تغییر رمز) و اکشن فرم ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
    $type = request()->type;
    $back_url = $type == 'login' ? route('login-with-code.request') : route('password.request');
    $action = $type == 'login' ? route('login-with-code.confirm') : route('one-time-login');
@endphp

@section('content')
    {{-- ============================================================
         ورود با کد تایید — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: id one-time-login-form + hidden mobile
         + فیلد verify_code با name واقعی قدیمی + تایمر ارسال مجدد
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">ورود با کد تایید</h2>

    {{-- اعلان ارسال کد --}}
    <div class="iconline mb16" style="background:var(--green-soft);border-color:rgba(60,180,120,.3)">
        <span class="ico soft-green"><svg class="ic ic18"><use href="#i-smartphone"/></svg></span>
        <div>
            <div class="t1" style="font-size:12.5px">برای شماره همراه <b dir="ltr">{{ $user->username }}</b> کد تایید ارسال گردید</div>
            <a href="{{ $back_url }}" class="fs11 fw7" style="color:var(--red)">ویرایش شماره</a>
        </div>
    </div>

    <form id="one-time-login-form" action="{{ $action }}" method="POST">
        @csrf
        <input name="mobile" type="hidden" value="{{ $user->username }}">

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

        @error('verify_code')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="vit-form-error" role="alert"><svg class="ic ic16"><use href="#i-alert"/></svg><span>{{ $message }}</span></div>
        @enderror

        {{-- فاز ۲۳۴ — جعبهٔ خطای AJAX (کد اشتباه بدون رفرش صفحه اینجا قرمز نمایش داده می‌شود) --}}
        <div class="vit-form-error" id="vit-otp-error" hidden role="alert"><svg class="ic ic16"><use href="#i-alert"/></svg><span></span></div>

        {{-- تایمر ارسال مجدد — همان #countdown-verify-end قدیمی با data-action برای js/pages/one-time-login.js --}}
        <div class="fs11 sub tc mt12"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-timer"/></svg> ارسال مجدد کد تا <span id="countdown-verify-end" data-action="{{ $back_url }}"></span> دیگر</div>

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-check"/></svg> تایید شماره همراه</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
        var resend_time = {{ $resend_time }};
    </script>

    {{-- فاز ۲۳۴ — اعلام زیبای «کد اشتباه» با توست قرمز پس از ریدایرکت سرور --}}
    @if($errors->has('verify_code'))
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                if (window.vitrinToast) vitrinToast(@js($errors->first('verify_code')), null, 'error');
            });
        </script>
    @endif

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
                boxes.forEach(function (b, j) {
                    b.value = digits[j] || '';
                });
                sync();
                var last = Math.min(digits.length, boxes.length) - 1;
                if (last >= 0) boxes[last].focus();
            });
        });
    });
})();
    </script>

    <script src="{{ theme_asset('js/vendor/countdown.min.js') }}"></script>
    <script src="{{ theme_asset('js/pages/one-time-login.js?v=3') }}"></script>
@endpush
