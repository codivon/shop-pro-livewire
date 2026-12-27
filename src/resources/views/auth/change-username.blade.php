@extends('front::auth.layouts.master', ['title' => 'تغییر شماره همراه'])

@section('content')
    {{-- ============================================================
         تغییر شماره همراه — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('front.verify.changeUsername')
         + data-redirect به route('front.verify.showVerify')
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>تغییر شماره همراه</h1>
        <p>شماره موبایل جدید خود را وارد کنید تا کد تایید به آن پیامک شود.</p>
    </div>

    <form id="change-username-form" data-redirect="{{ route('front.verify.showVerify') }}" action="{{ route('front.verify.changeUsername') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="email-phone">شماره موبایل</label>
            <div class="nx-input-wrap nx-phone-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-phone"/></svg>
                <input class="nx-input" type="text" id="email-phone" name="mobile" value="{{ auth('web')->user()->username }}" placeholder="&#8294;۰۹۱۲ ۳۴۵ ۶۷۸۹&#8297;" inputmode="numeric">
            </div>
        </div>
        @error('mobile')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-phone"/></svg> ادامه</button>
    </form>
@endsection

@push('scripts')
@endpush
