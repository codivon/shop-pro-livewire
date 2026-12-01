@extends('front::auth.layouts.master', ['title' => 'ورود با رمز یکبار مصرف'])

@section('content')
    {{-- ============================================================
         ورود با رمز یکبار مصرف — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: route('login-with-code.send')
         + data-redirect برای js/pages/login-with-code.js + کپچا
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">ورود با رمز یکبار مصرف</h2>

    <p class="fs12 sub tc mb16" style="line-height:2">شماره موبایل خود را وارد کنید تا یک کد تایید یکبارمصرف برایتان پیامک شود.</p>

    <form id="login-with-code-form" data-redirect="{{ route('one-time-login', ['type' => 'login']) }}" action="{{ route('login-with-code.send') }}" method="POST">
        @csrf

        <div class="field">
            <label for="mobile">شماره موبایل</label>
            <input class="inp" type="text" name="mobile" id="mobile" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
        </div>
        @error('mobile')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="mt16">
            <x-captcha />
        </div>

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="fs11 sub tc mt16">
        <a href="{{ route('login') }}" class="red fw8">ورود با رمز عبور</a>
    </div>
@endsection

@push('scripts')
    <script src="{{ theme_asset('js/pages/login-with-code.js') }}"></script>
@endpush
