@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت پس از ورود ---- */
    $redirect_url = request("redirect") ?: \Illuminate\Support\Facades\Redirect::intended()->getTargetUrl();

    /* فاز ۲۳۴ — رمز اشتباه: پیام سرور (admin_login_error) یا خطای اعتبارسنجی
       با توست زیبا هم اعلام می‌شود (قبل از forget شدن سشن در پایین صفحه خوانده شد) */
    $vitPwToast = session('admin_login_error')
        ?: ($errors->has('password') ? $errors->first('password') : null);
@endphp

@section('content')
    {{-- ============================================================
         ورود با رمز عبور — مارک‌آپ auth.html قالب NEXSU
         منطق قدیمی حفظ شده: هشدار SettFirstOnePassword، فیلد مخفی
         username از سشن، remember، خطای admin_login_error، لینک‌های
         فراموشی رمز / ورود با کد (بر اساس optionها) و کد معرف
    ============================================================ --}}

    {{-- دکمه بازگشت به مرحله اول (شماره موبایل / ایمیل) --}}
    <a href="{{ route('login') }}" class="flex aic g6 text-muted mb16" style="font-size:12px;font-weight:700"><svg width="14" height="14"><use href="#i-chevr"/></svg> بازگشت به مرحله اول</a>

    <div class="nx-auth-head">
        <h1>ورود با رمز عبور</h1>
    </div>

    @if(session('SettFirstOnePassword'))
        <div class="nx-otp-note nx-otp-note--amber">
            <svg width="15" height="15"><use href="#i-shield"/></svg>
            <span>رمز عبور جدید را وارد کنید</span>
        </div>
    @endif

    <form action="{{ route('front.user.CheckPassword') }}" id="login" method="post" class="mt24">
        @csrf
        <input name="username" value="{{ session('ShowPasswordForm_Mobile_Email') }}" type="hidden">
        <div class="nx-field">
            <label class="nx-label" for="password-field">رمز عبور</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" autofocus required name="password" type="password" id="password-field" value="{{ old('password') }}" placeholder="••••••••">
            </div>
        </div>
        <input name="remember" type="hidden" value="1">

        @error('password')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
        @enderror
        @if(session('admin_login_error'))
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ session('admin_login_error') }}</span></div>
        @endif

        @if(!session('SettFirstOnePassword'))
            <div class="flex aic jbc g8 mt16" style="flex-wrap:wrap">
                @if (option('forgot_password_link', 'on') == 'on')
                    <a href="{{ route('password.request') }}" class="text-muted" style="font-size:11.5px;font-weight:700">رمز خود را فراموش کرده ام</a>
                @endif
                @if (option('login_with_code', 'on') == 'on')
                    <a href="{{ route('login-with-code.request') }}" class="nxa-link" style="font-size:11.5px">ورود با رمز یکبار مصرف</a>
                @endif
            </div>
        @endif

        @if(session('SettFirstOnePassword') and option('user_referrals_enable', "false") == "true")
            <div class="nx-field mt16">
                <label class="nx-label" for="referral-code">کد معرف را وارد کنید (اختیاری)</label>
                <input class="nx-input" name="referralCode" type="text" id="referral-code" value="{{ @request('ref') }}" placeholder="کد معرف">
            </div>
            @error('referralCode')
                <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
            @enderror
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> تایید</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>

    {{-- فاز ۲۳۴ — اعلام زیبای «رمز عبور اشتباه» با توست قرمز --}}
    @if($vitPwToast)
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                if (window.nxToast) nxToast(@js($vitPwToast), 'error');
            });
        </script>
    @endif
@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
@php session()->forget('admin_login_error'); @endphp
