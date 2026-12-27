@extends('front::auth.layouts.master', ['title' => 'ثبت نام در سایت'])

@section('content')
    {{-- ============================================================
         ثبت‌نام در سایت — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی (route('register')) با همهٔ فیلدها + کپچا حفظ شده
    ============================================================ --}}

    {{-- فاز ۲۳۰ — ورود و ثبت‌نام یکپارچه شده؛ فقط لینک بازگشت به صفحهٔ ورود --}}
    <div class="mt16" style="display:flex;justify-content:center">
        <button type="button" class="nx-btn nx-btn--dark nx-btn--sm" onclick="location.href='{{ route('login') }}'">ورود / ثبت‌نام</button>
    </div>

    <form id="register-form" action="{{ route('register') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="first-name">نام</label>
            <input class="nx-input" type="text" id="first-name" name="first_name" value="{{ old('first_name') }}" placeholder="مثلاً: سارا">
        </div>
        @error('first_name')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="nx-field mt12">
            <label class="nx-label" for="last-name">نام خانوادگی</label>
            <input class="nx-input" type="text" id="last-name" name="last_name" value="{{ old('last_name') }}" placeholder="مثلاً: محمدی">
        </div>
        @error('last_name')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="nx-field mt12">
            <label class="nx-label" for="reg-username">شماره موبایل</label>
            <input class="nx-input" type="text" id="reg-username" name="username" value="{{ old('username') }}" placeholder="&#8294;۰۹۱۲ ۳۴۵ ۶۷۸۹&#8297;" inputmode="numeric">
        </div>
        @error('username')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- id="password" — وابسته به JS: قاعدهٔ equalTo:"#password" در js/pages/register.js --}}
        <div class="nx-field mt12">
            <label class="nx-label" for="password">رمز عبور</label>
            <input class="nx-input" type="password" id="password" name="password" placeholder="••••••••">
        </div>
        @error('password')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="nx-field mt12">
            <label class="nx-label" for="reg-password-confirmation">تکرار رمز عبور</label>
            <input class="nx-input" type="password" id="reg-password-confirmation" name="password_confirmation" placeholder="••••••••">
        </div>
        @error('password_confirmation')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- کپچاهای چندگانه — درایور نقطهٔ register از تب امنیت (تصویری/ریاضی/ابری) --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('register'))
            <div class="mt16">
                <x-captcha point="register" />
            </div>
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-user"/></svg> ثبت نام در سایت</button>

        <div class="text-muted mt16" style="font-size:11.5px;text-align:center">قبلا ثبت نام کرده اید؟ <a href="{{ route('login') }}" class="nxa-link">وارد شوید</a></div>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ request("redirect") ?: Redirect::intended()->getTargetUrl() }}';
    </script>
@endpush
