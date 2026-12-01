@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت پس از ورود + پارامتر معرف ---- */
    $redirect_url = request("redirect") ?: \Illuminate\Support\Facades\Redirect::intended()->getTargetUrl();
    $params = null;
    if (request('ref')) {
        $params = "?ref=" . request('ref');
    }
@endphp

@section('content')
    {{-- ============================================================
         ورود / ثبت‌نام — مرحله اول (شماره موبایل یا ایمیل)
         مارک‌آپ auth.html قالب ویترین: minitabs + فرم واقعی + کپچا
         منطق قدیمی حفظ شده: تلهٔ زمان، هانی‌پات، کپچای نقطهٔ customer_login
    ============================================================ --}}

    {{-- تب‌های ورود / ثبت‌نام (مطابق minitabs قالب) --}}
    <div class="minitabs underline mb20" style="justify-content:center">
        <button type="button" class="on" onclick="location.href='{{ route('login') }}'">ورود</button>
        <button type="button" onclick="location.href='{{ route('register') }}'">ثبت‌نام</button>
    </div>

    <form action="{{ route('front.user.CheckMobileEmail').$params }}" id="login" method="post">
        @csrf

        {{-- تلهٔ زمان (زمان رندر فرم) --}}
        <input type="hidden" name="rendered_at" value="{{ time() }}">

        {{-- هانی‌پات: فیلد مخفی که فقط ربات‌ها پر می‌کنند --}}
        @if(\App\Services\SecuritySettings::honeypotEnabled())
            <div style="position:absolute !important;height:0 !important;width:0 !important;margin:0 !important;padding:0 !important;overflow:hidden;opacity:0;" aria-hidden="true" tabindex="-1">
                <label for="website_url">وب‌سایت شما</label>
                <input id="website_url" type="text" name="website_url" tabindex="-1" autocomplete="off">
                <label for="confirm_email">تأیید ایمیل</label>
                <input id="confirm_email" type="text" name="confirm_email" tabindex="-1" autocomplete="off">
            </div>
        @endif

        <div class="field">
            <label for="email-phone">شماره موبایل یا ایمیل</label>
            <input class="inp" name="username" type="text" id="email-phone" value="{{ old('username') }}" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric" required>
        </div>
        @error('username')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- کپچاهای چندگانه — درایور نقطهٔ customer_login از تب امنیت --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('customer_login'))
            @php $clDriver = \App\Services\Captcha\CaptchaManager::driver('customer_login'); @endphp
            @php $clField  = \App\Services\Captcha\CaptchaManager::fieldFor($clDriver); @endphp
            <div class="mt16">
                <x-captcha point="customer_login" />
            </div>
            @error($clField)
                <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-phone"/></svg> ورود / ثبت‌نام</button>
    </form>

    <div class="row g10 mt16">
        <span class="divider grow"></span>
        <span class="fs11 sub">یا</span>
        <span class="divider grow"></span>
    </div>

    <div class="row between mt16">
        <a href="{{ route('front.user.CheckMobileEmailPassword') }}" class="fs11 fw7 sub"><svg class="ic ic14" style="vertical-align:-3px"><use href="#i-shield"/></svg> ورود با رمز عبور</a>
        @if (option('forgot_password_link', 'on') == 'on')
            <a href="{{ route('password.request') }}" class="fs11 red fw8">فراموشی رمز؟</a>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>

    <script src="{{ theme_asset('js/pages/login.js') }}"></script>
@endpush
