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
         تغییر رمز عبور با کد تایید — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: id one-time-login-form + hidden mobile
         + فیلد verify_code با name واقعی قدیمی + رمز جدید و تکرار آن
         + نمایش خطاها با استایل قالب + نمایشگر قدرت رمز (idهای قدیمی)
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center"><svg class="ic ic16" style="vertical-align:-3px"><use href="#i-shield"/></svg> تغییر رمز عبور</h2>

    {{-- اعلان ارسال کد --}}
    <div class="iconline mb16" style="background:var(--green-soft);border-color:rgba(60,180,120,.3)">
        <span class="ico soft-green"><svg class="ic ic18"><use href="#i-smartphone"/></svg></span>
        <div>
            <div class="t1" style="font-size:12.5px">کد تایید به شماره همراه <b dir="ltr">{{ $user->username }}</b> ارسال گردید</div>
            <div class="t2 fs11 sub">برای تغییر رمز عبور، کد تایید و رمز جدید را وارد کنید</div>
            <a href="{{ $back_url }}" class="fs11 fw7" style="color:var(--red)">ویرایش شماره</a>
        </div>
    </div>

    {{-- نمایش خطاهای اعتبارسنجی --}}
    @if ($errors->any())
        <div class="mb16" style="background:var(--red-soft);border:1.5px solid rgba(230,46,77,.25);border-radius:14px;padding:12px 16px">
            <div class="col g4">
                @foreach ($errors->all() as $error)
                    <span class="fs11 red" role="alert"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-info"/></svg> {{ $error }}</span>
                @endforeach
            </div>
        </div>
    @endif

    <form id="one-time-login-form" action="{{ route('password.change-password') }}" method="POST">
        @csrf
        <input name="mobile" type="hidden" value="{{ $user->username }}">

        {{-- فیلد کد تایید — ۶ خانه (کد ۶ رقمی) با name واقعی قدیمی --}}
        <div class="field">
            <label>کد تایید ۶ رقمی</label>
            <div class="otp-row mt8" data-otp-sync>
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم اول">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم دوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم سوم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم چهارم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم پنجم">
                <input type="text" maxlength="1" inputmode="numeric" aria-label="رقم ششم">
            </div>
            {{-- name واقعی قدیمی: verify_code --}}
            <input type="hidden" name="verify_code" id="verify_code">
        </div>

        {{-- تایمر و دکمه دریافت مجدد — همان #countdown-verify-end قدیمی --}}
        <div class="fs11 sub tc mt12"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-timer"/></svg> ارسال مجدد کد تا <span id="countdown-verify-end" data-action="{{ $back_url }}"></span> دیگر</div>

        {{-- فیلد رمز عبور جدید --}}
        <div class="field mt16">
            <label for="password">رمز عبور جدید</label>
            <div style="position:relative">
                <input class="inp" type="password" name="password" id="password" placeholder="حداقل ۸ کاراکتر (حروف و اعداد)" minlength="8" required>
                <button type="button" class="fs11 sub" style="position:absolute;inset-inline-end:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer" onclick="togglePasswordVisibility('password')" aria-label="نمایش یا مخفی‌کردن رمز">
                    <svg class="ic ic16"><use href="#i-eye"/></svg>
                </button>
            </div>
            {{-- نمایشگر قدرت رمز — idهای قدیمی برای js حفظ شده --}}
            <div id="password-strength" style="display:none">
                <div style="height:4px;border-radius:99px;background:var(--soft);overflow:hidden;margin-top:6px">
                    <div id="strength-bar" role="progressbar" style="width:0%;height:100%;background:var(--red);transition:width .25s"></div>
                </div>
                <span class="fs10 sub" id="strength-text"></span>
            </div>
            <span class="fs10 sub">رمز عبور باید حداقل ۸ کاراکتر شامل حروف و اعداد باشد</span>
        </div>

        {{-- فیلد تکرار رمز عبور --}}
        <div class="field mt12">
            <label for="password_confirmation">تکرار رمز عبور</label>
            <div style="position:relative">
                <input class="inp" type="password" name="password_confirmation" id="password_confirmation" placeholder="رمز عبور را مجدداً وارد کنید" required>
                <button type="button" class="fs11 sub" style="position:absolute;inset-inline-end:12px;top:50%;transform:translateY(-50%);background:none;border:0;cursor:pointer" onclick="togglePasswordVisibility('password_confirmation')" aria-label="نمایش یا مخفی‌کردن رمز">
                    <svg class="ic ic16"><use href="#i-eye"/></svg>
                </button>
            </div>
            <span id="password-match" class="fs10 sub"></span>
        </div>

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-shield"/></svg> تغییر رمز عبور</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
        var resend_time = {{ $resend_time }};
    </script>

    {{-- منطق نمایش/مخفی‌کردن رمز + قدرت رمز + تطابق تکرار (idهای قدیمی حفظ شده) --}}
    <script>
/* VITRIN — togglePasswordVisibility و بررسی تطابق رمز (جایگزین js/pages/auth/change-password.js حذف‌شده) */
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
            bar.style.background = s <= 1 ? 'var(--red)' : (s === 2 ? 'var(--gold)' : 'var(--green)');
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

    <script src="{{ theme_asset('js/pages/auth/change-password.js') }}"></script>
    <script src="{{ theme_asset('js/vendor/countdown.min.js') }}"></script>
    <script src="{{ theme_asset('js/pages/one-time-login.js?v=3') }}"></script>
@endpush
