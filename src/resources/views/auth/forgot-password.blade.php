@extends('front::auth.layouts.master', ['title' => 'فراموشی رمز عبور'])

@section('content')
    {{-- ============================================================
         یادآوری کلمه عبور — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: route('password.send') + data-redirect
         برای js/pages/forgot-password.js + کپچا
         فاز ۲۶۲ — کپچا از تنظیمات تب امنیت (نقطهٔ forgot_password) خوانده می‌شود:
         وقتی کپچای اصلی خاموش است یا این نقطه خاموش است، ویجت رندر نمی‌شود.
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">یاد آوری کلمه عبور</h2>

    <p class="fs12 sub tc mb16" style="line-height:2">شماره موبایلی که با آن ثبت‌نام کرده‌اید را وارد کنید؛ کد تایید برای بازیابی رمز پیامک می‌شود.</p>

    <form id="forgot-password-form" data-redirect="{{ route('one-time-login') }}" action="{{ route('password.send') }}" method="POST">
        @csrf

        <div class="field">
            <label for="mobile">شماره موبایل</label>
            <input class="inp" type="text" name="mobile" id="mobile" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
        </div>
        @error('mobile')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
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
                <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
            @enderror
        @endif

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="fs11 sub tc mt16">رمز خود را به یاد دارید؟ <a href="{{ route('login') }}" class="red fw8">وارد شوید</a></div>
@endsection

@push('scripts')
    <script src="{{ theme_asset('js/pages/forgot-password.js') }}?v=2"></script>
@endpush
