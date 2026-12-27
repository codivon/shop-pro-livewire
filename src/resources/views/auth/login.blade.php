@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت پس از ورود + پارامتر معرف ---- */
    $redirect_url = request("redirect") ?: \Illuminate\Support\Facades\Redirect::intended()->getTargetUrl();
    $params = null;
    if (request('ref')) {
        $params = "?ref=" . request('ref');
    }

    /* فاز ۲۳۴ — خطای اعتبارسنجی سرور (مثل شمارهٔ تکراری/کپچا) با توست زیبا هم اعلام می‌شود */
    $vitLoginToast = $errors->any() ? $errors->first() : null;
@endphp

@section('content')
    {{-- ============================================================
         ورود / ثبت‌نام — مرحله اول (شماره موبایل یا ایمیل)
         فاز ۲۳۰ — تب «ثبت‌نام» حذف شد؛ ورود و ثبت‌نام یکی است:
         با شماره‌ای که حساب نداشته باشد، حساب به‌طور خودکار ساخته می‌شود.
         مارک‌آپ auth.html قالب NEXSU: فرم واقعی + کپچا
         منطق قدیمی حفظ شده: تلهٔ زمان، هانی‌پات، کپچای نقطهٔ customer_login
    ============================================================ --}}

    {{-- عنوان یکپارچهٔ ورود/ثبت‌نام + توضیح برای کاربر --}}
    <div class="nx-auth-head">
        <h1>ورود | ثبت‌نام</h1>
        <p>شمارهٔ موبایل یا ایمیل خود را وارد کنید؛ اگر حساب نداشته باشید، حساب کاربری‌تان به‌طور خودکار ساخته می‌شود.</p>
    </div>

    <form action="{{ route('front.user.CheckMobileEmail').$params }}" id="login" method="post" class="mt24">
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

        <div class="nx-field">
            <label class="nx-label" for="email-phone">شماره موبایل یا ایمیل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" name="username" type="text" id="email-phone" value="{{ old('username') }}" placeholder="&#8294;۰۹۱۲ ۳۴۵ ۶۷۸۹&#8297;" inputmode="numeric" required>
            </div>
        </div>
        @error('username')
            {{-- فاز ۲۳۴ — آلرت زیبا با فونت قرمز به‌جای متن ساده --}}
            <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
        @enderror

        {{-- کپچاهای چندگانه — درایور نقطهٔ customer_login از تب امنیت --}}
        @if(\App\Services\SecuritySettings::captchaEnabled('customer_login'))
            @php $clDriver = \App\Services\Captcha\CaptchaManager::driver('customer_login'); @endphp
            @php $clField  = \App\Services\Captcha\CaptchaManager::fieldFor($clDriver); @endphp
            <div class="mt16">
                <x-captcha point="customer_login" />
            </div>
            @error($clField)
                <div class="nxa-error" role="alert"><svg width="15" height="15"><use href="#i-x"/></svg><span>{{ $message }}</span></div>
            @enderror
        @endif

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-zap"/></svg> ادامه و ورود / ثبت‌نام</button>
    </form>

    <div class="flex aic g10 mt16">
        <span class="nxa-divider"></span>
        <span class="text-muted" style="font-size:11px">یا</span>
        <span class="nxa-divider"></span>
    </div>

    <div class="flex aic jbc g8 mt16" style="flex-wrap:wrap">
        <a href="{{ route('front.user.CheckMobileEmailPassword') }}" class="flex aic g6 text-muted" style="font-size:11.5px;font-weight:700"><svg width="14" height="14"><use href="#i-shield"/></svg> ورود با رمز عبور</a>
        @if (option('forgot_password_link', 'on') == 'on')
            <a href="{{ route('password.request') }}" class="nxa-link" style="font-size:11.5px">فراموشی رمز؟</a>
        @endif
    </div>

    <ul class="nx-benefits">
        <li class="nx-benefit"><i><svg width="16" height="16"><use href="#i-box"/></svg></i><div><b>پیگیری سفارش</b><span>وضعیت لحظه‌ای مرسوله تا دم در</span></div></li>
        <li class="nx-benefit"><i><svg width="16" height="16"><use href="#i-wallet"/></svg></i><div><b>کیف پول</b><span>شارژ سریع و بازگشت وجه خودکار</span></div></li>
        <li class="nx-benefit"><i><svg width="16" height="16"><use href="#i-bell"/></svg></i><div><b>اعلان‌های اختصاصی</b><span>خبر فوری تخفیف‌ها و استوک‌ها</span></div></li>
    </ul>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>

    {{-- فاز ۲۳۴ — اعلام زیبای خطای سرور با توست قرمز --}}
    @if($vitLoginToast)
        <script>
            window.addEventListener('DOMContentLoaded', function () {
                if (window.nxToast) nxToast(@js($vitLoginToast), 'error');
            });
        </script>
    @endif
@endpush
