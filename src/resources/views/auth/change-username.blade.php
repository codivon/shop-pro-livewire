@extends('front::auth.layouts.master', ['title' => 'تغییر شماره همراه'])

@section('content')
    {{-- ============================================================
         تغییر شماره همراه — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: route('front.verify.changeUsername')
         + data-redirect به route('front.verify.showVerify')
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">تغییر شماره همراه</h2>

    <p class="fs12 sub tc mb16" style="line-height:2">شماره موبایل جدید خود را وارد کنید تا کد تایید به آن پیامک شود.</p>

    <form id="change-username-form" data-redirect="{{ route('front.verify.showVerify') }}" action="{{ route('front.verify.changeUsername') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email-phone">شماره موبایل</label>
            <input class="inp" type="text" id="email-phone" name="mobile" value="{{ auth('web')->user()->username }}" placeholder="۰۹۱۲ ۳۴۵ ۶۷۸۹" inputmode="numeric">
        </div>
        @error('mobile')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-smartphone"/></svg> ادامه</button>
    </form>
@endsection

@push('scripts')
    <script src="{{ theme_asset('js/pages/change-username.js') }}"></script>
@endpush
