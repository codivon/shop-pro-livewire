@extends('front::auth.layouts.master', ['title' => 'ثبت نام در سایت'])

@section('content')
    {{-- ============================================================
         ثبت‌نام در سایت — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی (route('register')) با همهٔ فیلدها + کپچا حفظ شده
    ============================================================ --}}

    {{-- تب‌های ورود / ثبت‌نام (مطابق minitabs قالب) --}}
    <div class="minitabs underline mb20" style="justify-content:center">
        <button type="button" onclick="location.href='{{ route('login') }}'">ورود</button>
        <button type="button" class="on" onclick="location.href='{{ route('register') }}'">ثبت‌نام</button>
    </div>

    <form id="register-form" action="{{ route('register') }}" method="POST">
        @csrf

        <div class="field">
            <label for="first-name">نام</label>
            <input class="inp" type="text" id="first-name" name="first_name" value="{{ old('first_name') }}" placeholder="مثلاً: سارا">
        </div>
        @error('first_name')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="field mt12">
            <label for="last-name">نام خانوادگی</label>
            <input class="inp" type="text" id="last-name" name="last_name" value="{{ old('last_name') }}" placeholder="مثلاً: محمدی">
        </div>
        @error('last_name')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="field mt12">
            <label for="reg-username">شماره موبایل</label>
            <input class="inp" type="text" id="reg-username" name="username" value="{{ old('username') }}" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
        </div>
        @error('username')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- id="password" — وابسته به JS: قاعدهٔ equalTo:"#password" در js/pages/register.js --}}
        <div class="field mt12">
            <label for="password">رمز عبور</label>
            <input class="inp" type="password" id="password" name="password" placeholder="••••••••">
        </div>
        @error('password')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="field mt12">
            <label for="reg-password-confirmation">تکرار رمز عبور</label>
            <input class="inp" type="password" id="reg-password-confirmation" name="password_confirmation" placeholder="••••••••">
        </div>
        @error('password_confirmation')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- کپچاهای چندگانه — درایور نقطهٔ register از تب امنیت (تصویری/ریاضی/ابری) --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('register'))
            <div class="mt16">
                <x-captcha point="register" />
            </div>
        @endif

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-userplus"/></svg> ثبت نام در سایت</button>

        <div class="fs11 sub tc mt16">قبلا ثبت نام کرده اید؟ <a href="{{ route('login') }}" class="red fw8">وارد شوید</a></div>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ request("redirect") ?: Redirect::intended()->getTargetUrl() }}';
    </script>

    <script src="{{ theme_asset('js/pages/register.js') }}?v=2"></script>
@endpush
