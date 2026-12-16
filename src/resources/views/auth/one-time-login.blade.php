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
         ورود با کد تایید — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: id one-time-login-form + hidden mobile
         + فیلد verify_code با name واقعی قدیمی + تایمر ارسال مجدد
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>ورود با کد تایید</h1>
    </div>

    {{-- اعلان ارسال کد --}}
    <div class="nx-otp-note nx-otp-note--green">
        <svg width="15" height="15"><use href="#i-phone"/></svg>
        <span>برای شماره همراه <b dir="ltr">{{ $user->username }}</b> کد تایید ارسال گردید
            <a href="{{ $back_url }}" class="nx-otp-edit">ویرایش شماره</a>
        </span>
    </div>

    <form id="one-time-login-form" action="{{ $action }}" method="POST" class="mt24">
        @csrf
        <input name="mobile" type="hidden" value="{{ $user->username }}">

        <div class="nx-field">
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

        @error('verify_code')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
        @enderror

        {{-- فاز ۲۳۴ — جعبهٔ خطای AJAX (کد اشتباه بدون رفرش صفحه اینجا قرمز نمایش داده می‌شود) --}}
        <div class="nxa-error" id="vit-otp-error" hidden role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span></span></div>

        {{-- تایمر ارسال مجدد — همان #countdown-verify-end قدیمی با data-action (رندر با زیرساخت لایوت) --}}
        <div class="nxa-resend"><svg width="13" height="13"><use href="#i-clock"/></svg> ارسال مجدد کد تا <b class="nx-num" id="countdown-verify-end" data-action="{{ $back_url }}"></b> دیگر</div>

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-check"/></svg> تایید شماره همراه</button>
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
                if (window.nxToast) nxToast(@js($errors->first('verify_code')), 'error');
            });
        </script>
    @endif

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
