@extends('front::auth.layouts.master', ['title' => 'ورود به سایت'])

@php
    /* ---- منطق قدیمی: URL بازگشت ---- */
    $redirect_url = request("redirect") ?: Redirect::intended()->getTargetUrl();
@endphp

@section('content')
    {{-- ============================================================
         خوش‌آمدگویی (ساخت حساب) — مارک‌آپ auth.html قالب ویترین
         لینک‌های واقعی قدیمی: تکمیل حساب کاربری + بازگشت به صفحه اصلی
    ============================================================ --}}

    <div class="tc mb20">
        <span class="soft-green" style="width:64px;height:64px;border-radius:20px;display:grid;place-items:center;margin:0 auto">
            <svg class="ic ic24" style="color:var(--green)"><use href="#i-checkc"/></svg>
        </span>
        <h2 class="fs18 mt12">حساب کاربری شما در {{ option('info_site_title', 'اوپاشاپ') }} ساخته شد</h2>
        <p class="fs12 sub fw5 mt8" style="line-height:2.1">اکنون می‌توانید به صفحه‌ای که در آن بودید بازگردید و یا با تکمیل اطلاعات حساب کاربری خود به کلیه امکانات و سرویس‌های {{ option('info_site_title', 'اوپاشاپ') }} و سرویس‌های وابسته به آن دسترسی داشته باشید</p>
    </div>

    <a href="{{ route('front.user.profile.edit') }}" class="btn btn-red btn-block"><svg class="ic ic16"><use href="#i-user"/></svg> تکمیل حساب کاربری</a>
    <div class="fs11 sub tc mt16">
        <a href="{{ route('front.index') }}" class="red fw8">بازگشت به صفحه‌ای اصلی</a>
    </div>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>

@endpush

@php session()->forget('ShowPasswordForm_Mobile_Email'); @endphp
