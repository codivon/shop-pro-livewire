@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت پس از ورود ---- */
    $redirect_url = request("redirect") ?: \Illuminate\Support\Facades\Redirect::intended()->getTargetUrl();
@endphp

@section('content')
    {{-- ============================================================
         ورود با رمز عبور — مارک‌آپ auth.html قالب ویترین
         منطق قدیمی حفظ شده: هشدار SettFirstOnePassword، فیلد مخفی
         username از سشن، remember، خطای admin_login_error، لینک‌های
         فراموشی رمز / ورود با کد (بر اساس optionها) و کد معرف
    ============================================================ --}}

    {{-- دکمه بازگشت به مرحله اول (شماره موبایل / ایمیل) --}}
    <a href="{{ route('login') }}" class="row g6 fs12 fw7 sub mb16"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت به مرحله اول</a>

    <h2 class="fs18 mb16" style="text-align:center">ورود با رمز عبور</h2>

    @if(session('SettFirstOnePassword'))
        <div class="iconline mb16" style="background:var(--gold-soft);border-color:rgba(255,180,60,.35)">
            <span class="ico soft-gold"><svg class="ic ic18"><use href="#i-info"/></svg></span>
            <div class="t1" style="font-size:12.5px">رمز عبور جدید را وارد کنید</div>
        </div>
    @endif

    <form action="{{ route('front.user.CheckPassword') }}" id="login" method="post">
        @csrf
        <input name="username" value="{{ session('ShowPasswordForm_Mobile_Email') }}" type="hidden">
        <div class="field">
            <label for="password-field">رمز عبور</label>
            <input class="inp" autofocus required name="password" type="password" id="password-field" value="{{ old('password') }}" placeholder="••••••••">
        </div>
        <input name="remember" type="hidden" value="1">

        @error('password')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror
        @if(session('admin_login_error'))
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ session('admin_login_error') }}</strong></span>
        @endif

        @if(!session('SettFirstOnePassword'))
            <div class="row between mt16 wrap-f g8">
                @if (option('forgot_password_link', 'on') == 'on')
                    <a href="{{ route('password.request') }}" class="fs11 fw7 sub">رمز خود را فراموش کرده ام</a>
                @endif
                @if (option('login_with_code', 'on') == 'on')
                    <a href="{{ route('login-with-code.request') }}" class="fs11 red fw8">ورود با رمز یکبار مصرف</a>
                @endif
            </div>
        @endif

        @if(session('SettFirstOnePassword') and option('user_referrals_enable', "false") == "true")
            <div class="field mt16">
                <label for="referral-code">کد معرف را وارد کنید (اختیاری)</label>
                <input class="inp" name="referralCode" type="text" id="referral-code" value="{{ @request('ref') }}" placeholder="کد معرف">
            </div>
            @error('referralCode')
                <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-shield"/></svg> تایید</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>

@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
@php session()->forget('admin_login_error'); @endphp
