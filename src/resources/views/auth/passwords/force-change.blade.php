@extends('front::auth.layouts.master', ['title' => 'تغییر رمز عبور'])

@section('content')
    {{-- ============================================================
         تغییر اجباری رمز عبور — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: route('front.user.force-update-password')
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>تغییر رمز عبور</h1>
    </div>

    {{-- اعلان الزام تغییر رمز --}}
    <div class="nx-otp-note nx-otp-note--amber">
        <svg width="15" height="15"><use href="#i-shield"/></svg>
        <span>شما باید رمز عبور خود را تغییر دهید!</span>
    </div>

    {{-- نمایش خطاهای اعتبارسنجی --}}
    @if ($errors->any())
        <div class="nxa-error">
            <svg width="15" height="15"><use href="#i-x"/></svg>
            <span>
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </span>
        </div>
    @endif

    <form id="force-password-change-form" action="{{ route('front.user.force-update-password') }}" method="POST" class="mt24">
        @csrf

        <div class="nx-field">
            <label class="nx-label" for="password">رمز عبور جدید</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" name="password" id="password" placeholder="••••••••">
            </div>
        </div>

        <div class="nx-field mt12">
            <label class="nx-label" for="password-new-again">تکرار رمز عبور جدید</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" name="password_confirmation" id="password-new-again" placeholder="••••••••">
            </div>
        </div>

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-refresh"/></svg> تغییر رمز عبور</button>
    </form>
@endsection

@php
    /* ---- منطق قدیمی: URL بازگشت ---- */
    $redirect_url = Redirect::intended()->getTargetUrl();
@endphp

@push('scripts')
    <script>
        var redirect_url = '{{ $redirect_url }}';
    </script>
@endpush
