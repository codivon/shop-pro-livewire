@extends('front::auth.layouts.master', ['title' => 'تایید شماره همراه'])

@php
    /* ---- منطق قدیمی: URL بازگشت پس از تایید + زمان ارسال مجدد ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
@endphp

@section('content')
    {{-- ============================================================
         تایید شماره همراه (کد تایید OTP) — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: POST route('front.verify.verifyCode') + @csrf
         فیلد با name واقعی قدیمی (verify_code) به‌صورت hidden و
         ردیف otp-row قالب (۵ خانه) با همگام‌سازی جاوااسکریپت
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">تایید شماره همراه</h2>

    {{-- اعلان ارسال کد (marcup iconline قالب) --}}
    <div class="iconline mb16" style="background:var(--green-soft);border-color:rgba(60,180,120,.3)">
        <span class="ico soft-green"><svg class="ic ic18"><use href="#i-smartphone"/></svg></span>
        <div>
            <div class="t1" style="font-size:12.5px">برای شماره همراه <b dir="ltr">{{ auth('web')->user()->username }}</b> کد تایید ارسال گردید</div>
            <a href="{{ route('front.verify.showChangeUsername') }}" class="fs11 fw7" style="color:var(--red)">ویرایش شماره</a>
        </div>
    </div>

    <form id="verify-username-form" action="{{ route('front.verify.verifyCode') }}" method="POST">
        @csrf

        <div class="field">
            <label for="verify_code">کد ۵ رقمی پیامک‌شده</label>
            <div class="otp-row mt8" data-otp-sync>
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم اول">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم دوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم سوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم چهارم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم پنجم">
            </div>
            {{-- name واقعی قدیمی: verify_code --}}
            <input type="hidden" name="verify_code" id="verify_code">
        </div>

        @error('verify_code')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="vit-form-error" role="alert"><svg class="ic ic16"><use href="#i-alert"/></svg><span>{{ $message }}</span></div>
        @enderror

        {{-- فاز ۲۳۴ — جعبهٔ خطای AJAX (کد اشتباه بدون رفرش صفحه اینجا قرمز نمایش داده می‌شود) --}}
        <div class="vit-form-error" id="vit-verify-error" hidden role="alert"><svg class="ic ic16"><use href="#i-alert"/></svg><span></span></div>

        {{-- تایمر ارسال مجدد کد (همان #countdown-verify-end قدیمی برای js/pages/verify.js) --}}
        <div class="fs11 sub tc mt12"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-timer"/></svg> ارسال مجدد کد تا <span id="countdown-verify-end"></span> دیگر</div>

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
    <script src="{{ theme_asset('js/pages/verify.js?v=3') }}"></script>
@endpush
