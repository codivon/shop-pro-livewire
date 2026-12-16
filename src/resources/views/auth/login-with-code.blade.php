@extends('front::auth.layouts.master', ['title' => 'ورود با رمز یکبار مصرف'])

@section('content')
    {{-- ============================================================
         ورود با رمز یکبار مصرف — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('login-with-code.send')
         + data-redirect برای جریان قدیمی + کپچا
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>ورود با رمز یکبار مصرف</h1>
        <p>شماره موبایل خود را وارد کنید تا یک کد تایید یکبارمصرف برایتان پیامک شود.</p>
    </div>

    <form id="login-with-code-form" data-redirect="{{ route('one-time-login', ['type' => 'login']) }}" action="{{ route('login-with-code.send') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="mobile">شماره موبایل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" type="text" name="mobile" id="mobile" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
            </div>
        </div>
        @error('mobile')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
        @enderror

        {{-- فاز ۲۳۴ — جعبهٔ خطای AJAX (خطای ارسال کد بدون رفرش صفحه) --}}
        <div class="nxa-error" id="vit-lwc-error" hidden role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span></span></div>

        <div class="mt16">
            <x-captcha />
        </div>

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-shield"/></svg> درخواست کد تایید</button>
    </form>

    <div class="text-muted mt16" style="font-size:11.5px;text-align:center">
        <a href="{{ route('login') }}" class="nxa-link">ورود با رمز عبور</a>
    </div>
@endsection

@push('scripts')
    {{-- فاز ۲۳۴ — اعلام زیبای خطا با توست قرمز پس از ریدایرکت سرور --}}
    @if($errors->has('mobile'))
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                if (window.nxToast) nxToast(@js($errors->first('mobile')), 'error');
            });
        </script>
    @endif
@endpush
