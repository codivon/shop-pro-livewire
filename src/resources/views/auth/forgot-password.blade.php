@extends('front::auth.layouts.master', ['title' => 'فراموشی رمز عبور'])

@section('content')
    {{-- ============================================================
         یادآوری کلمه عبور — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('password.send') + data-redirect
         + کپچا از تنظیمات تب امنیت (نقطهٔ forgot_password):
         وقتی کپچای اصلی خاموش است یا این نقطه خاموش است، ویجت رندر نمی‌شود.
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>یاد آوری کلمه عبور</h1>
        <p>شماره موبایلی که با آن ثبت‌نام کرده‌اید را وارد کنید؛ کد تایید برای بازیابی رمز پیامک می‌شود.</p>
    </div>

    <form id="forgot-password-form" data-redirect="{{ route('one-time-login') }}" action="{{ route('password.send') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="mobile">شماره موبایل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" type="text" name="mobile" id="mobile" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
            </div>
        </div>
        @error('mobile')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        {{-- کپچای چنددرایوره — نقطهٔ forgot_password از تب امنیت.
            وقتی کپچای اصلی یا این نقطه خاموش است، ویجت کاملاً رندر نمی‌شود. --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('forgot_password'))
            @php $fpDriver = \App\Services\Captcha\CaptchaManager::driver('forgot_password'); @endphp
            @php $fpField  = \App\Services\Captcha\CaptchaManager::fieldFor($fpDriver); @endphp
            <div class="mt16">
                <x-captcha point="forgot_password" />
            </div>
            @error($fpField)
                <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="text-muted mt16" style="font-size:11.5px;text-align:center">رمز خود را به یاد دارید؟ <a href="{{ route('login') }}" class="nxa-link">وارد شوید</a></div>
@endsection

@push('scripts')
@endpush
