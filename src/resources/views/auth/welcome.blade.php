@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت ---- */
    $redirect_url = request("redirect") ?: Redirect::intended()->getTargetUrl();
@endphp

@section('content')
    {{-- ============================================================
         خوش‌آمدگویی (ساخت حساب) — مارک‌آپ auth.html قالب NEXSU
         لینک‌های واقعی قدیمی: تکمیل حساب کاربری + بازگشت به صفحه اصلی
    ============================================================ --}}

    <div style="text-align:center;margin-top:8px;margin-bottom:20px">
        <span class="nx-ntile nx-ntile--green" style="width:64px;height:64px;border-radius:20px;margin:0 auto">
            <svg width="26" height="26"><use href="#i-check"/></svg>
        </span>
        <h2 style="font-size:18px;margin-top:12px">حساب کاربری شما در {{ option('info_site_title', 'اوپاشاپ') }} ساخته شد</h2>
        <p class="text-muted" style="font-size:12px;line-height:2.1;margin-top:8px">اکنون می‌توانید به صفحه‌ای که در آن بودید بازگردید و یا با تکمیل اطلاعات حساب کاربری خود به کلیه امکانات و سرویس‌های {{ option('info_site_title', 'اوپاشاپ') }} و سرویس‌های وابسته به آن دسترسی داشته باشید</p>
    </div>

    <a href="{{ route('front.user.profile.edit') }}" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg"><svg width="17" height="17"><use href="#i-user"/></svg> تکمیل حساب کاربری</a>
    <div class="text-muted mt16" style="font-size:11.5px;text-align:center">
        <a href="{{ route('front.index') }}" class="nxa-link">بازگشت به صفحه‌ای اصلی</a>
    </div>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>
@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
