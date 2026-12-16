@extends('front::auth.layouts.master', ['title' => 'تغییر رمز عبور'])

@php
    /* ---- منطق قدیمی: نوع مسیر (ورود / تغییر رمز) و اکشن فرم ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
    $type = request()->type;
    $back_url = $type == 'login' ? route('login-with-code.request') : route('password.request');
    $action = $type == 'login' ? route('login-with-code.confirm') : route('password.change-password');
@endphp

@section('content')
    {{-- ============================================================
         تغییر رمز عبور با کد تایید — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: id one-time-login-form + hidden mobile
         + فیلد verify_code با name واقعی قدیمی + رمز جدید و تکرار آن
         + نمایش خطاها با استایل پنل + نمایشگر قدرت رمز (idهای قدیمی)
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>تغییر رمز عبور</h1>
    </div>

    {{-- اعلان ارسال کد --}}
    <div class="nx-otp-note nx-otp-note--green">
        <svg width="15" height="15"><use href="#i-phone"/></svg>
        <span>کد تایید به شماره همراه <b dir="ltr">{{ $user->username }}</b> ارسال گردید
            <span class="nxa-note-sub">برای تغییر رمز عبور، کد تایید و رمز جدید را وارد کنید</span>
            <a href="{{ $back_url }}" class="nx-otp-edit">ویرایش شماره</a>
        </span>
    </div>

    {{-- نمایش خطاهای اعتبارسنجی --}}
    @if ($errors->any())
        <div class="nxa-error">
            <svg width="15" height="15"><use href="#i-x"/></svg>
            <span>
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </span>
        </div>
    @endif

    <form id="one-time-login-form" action="{{ route('password.change-password') }}" method="POST" class="mt24">
        @csrf
        <input name="mobile" type="hidden" value="{{ $user->username }}">

        {{-- فیلد کد تایید — ۶ خانه (کد ۶ رقمی) با name واقعی قدیمی --}}
        <div class="nx-field">
            <label class="nx-label">کد تایید ۶ رقمی</label>
            <div class="nx-otp mt8" data-otp-sync aria-label="کد شش رقمی تأیید">
                <input type="text" maxlength="1" inputmode="numeric" autocomplete="one-time-code" aria-label="رقم اول">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم دوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم سوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم چهارم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم پنجم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم ششم">
            </div>
            {{-- name واقعی قدیمی: verify_code --}}
            <input type="hidden" name="verify_code" id="verify_code">
        </div>

        {{-- تایمر و دکمه دریافت مجدد — همان #countdown-verify-end قدیمی (رندر با زیرساخت لایوت) --}}
        <div class="nxa-resend"><svg width="13" height="13"><use href="#i-clock"/></svg> ارسال مجدد کد تا <b class="nx-num" id="countdown-verify-end" data-action="{{ $back_url }}"></b> دیگر</div>

        {{-- فیلد رمز عبور جدید --}}
        <div class="nx-field mt16">
            <label class="nx-label" for="password">رمز عبور جدید</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" name="password" id="password" placeholder="حداقل ۸ کاراکتر (حروف و اعداد)" minlength="8" required>
                <button type="button" class="nxa-eye" style="inset-inline-end:10px" onclick="togglePasswordVisibility('password')" aria-label="نمایش یا مخفی‌کردن رمز">
                    <svg width="16" height="16"><use href="#i-eye"/></svg>
                </button>
            </div>
            {{-- نمایشگر قدرت رمز — idهای قدیمی برای js حفظ شده --}}
            <div id="password-strength" style="display:none">
                <div class="nx-progress mt8"><i id="strength-bar" role="progressbar" style="width:0%"></i></div>
                <span class="text-muted nxa-resend" style="font-size:10.5px;margin-top:0" id="strength-text"></span>
            </div>
            <span class="text-muted" style="font-size:10.5px">رمز عبور باید حداقل ۸ کاراکتر شامل حروف و اعداد باشد</span>
        </div>

        {{-- فیلد تکرار رمز عبور --}}
        <div class="nx-field mt12">
            <label class="nx-label" for="password_confirmation">تکرار رمز عبور</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" name="password_confirmation" id="password_confirmation" placeholder="رمز عبور را مجدداً وارد کنید" required>
                <button type="button" class="nxa-eye" style="inset-inline-end:10px" onclick="togglePasswordVisibility('password_confirmation')" aria-label="نمایش یا مخفی‌کردن رمز">
                    <svg width="16" height="16"><use href="#i-eye"/></svg>
                </button>
            </div>
            <span id="password-match" class="nxa-resend" style="font-size:10.5px;margin-top:0"></span>
        </div>

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> تغییر رمز عبور</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
        var resend_time = {{ $resend_time }};
    </script>

    {{-- منطق نمایش/مخفی‌کردن رمز + قدرت رمز + تطابق تکرار (idهای قدیمی حفظ شده) --}}
    <script>
/* NexusTheme — togglePasswordVisibility و بررسی تطابق رمز (جایگزین js/pages/auth/change-password.js حذف‌شده) */
function togglePasswordVisibility(fieldId) {
    var input = document.getElementById(fieldId);
    if (input) input.type = input.type === 'password' ? 'text' : 'password';
}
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

    /* ---- قدرت رمز + تطابق ---- */
    var pass = document.getElementById('password');
    var conf = document.getElementById('password_confirmation');
    var strength = document.getElementById('password-strength');
    var bar = document.getElementById('strength-bar');
    var txt = document.getElementById('strength-text');
    var match = document.getElementById('password-match');

    function passScore(v) {
        var s = 0;
        if (v.length >= 8) s++;
        if (/[a-zA-Z]/.test(v) && /\d/.test(v)) s++;
        if (v.length >= 12) s++;
        return s;
    }
    if (pass && strength) {
        pass.addEventListener('input', function () {
            var v = pass.value;
            strength.style.display = v ? 'block' : 'none';
            var s = passScore(v);
            bar.style.width = (s * 33.4) + '%';
            bar.style.background = s <= 1 ? 'var(--red)' : (s === 2 ? 'var(--amber)' : 'var(--green)');
            txt.textContent = v ? (s <= 1 ? 'ضعیف' : (s === 2 ? 'متوسط' : 'قوی')) : '';
        });
    }
    if (pass && conf && match) {
        function checkMatch() {
            if (!conf.value) { match.textContent = ''; return; }
            match.textContent = pass.value === conf.value ? 'رمزها یکسان هستند' : 'رمزها یکسان نیستند';
            match.style.color = pass.value === conf.value ? 'var(--green)' : 'var(--red)';
        }
        pass.addEventListener('input', checkMatch);
        conf.addEventListener('input', checkMatch);
    }
})();
    </script>
@endpush
