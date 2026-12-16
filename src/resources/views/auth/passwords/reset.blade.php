@extends('front::auth.layouts.master', ['title' => 'تغییر رمز عبور'])

@section('content')
    {{-- ============================================================
         تغییر رمز عبور (پنل کاربری) — مارک‌آپ auth.html قالب NEXSU
         فرم واقعی قدیمی حفظ شده: PUT route('front.user.password.update')
    ============================================================ --}}

    <div class="nx-auth-head">
        <h1>تغییر رمز عبور</h1>
    </div>

    <form id="reset-form" action="{{ route('front.user.password.update') }}" method="POST" class="mt24">
        @csrf
        @method('put')

        <div class="nx-field">
            <label class="nx-label" for="password-old">رمز عبور قبلی</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" name="prev_password" id="password-old" placeholder="••••••••">
            </div>
        </div>
        @error('prev_password')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="nx-field mt12">
            <label class="nx-label" for="password">رمز عبور جدید</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" id="password" name="password" placeholder="••••••••">
            </div>
        </div>
        @error('password')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="nx-field mt12">
            <label class="nx-label" for="password-new-again">تکرار رمز عبور جدید</label>
            <div class="nx-input-wrap">
                <svg class="nx-input-icon" aria-hidden="true"><use href="#i-lock"/></svg>
                <input class="nx-input" type="password" id="password-new-again" name="password_confirmation" placeholder="••••••••">
            </div>
        </div>
        @error('password_confirmation')
            <span class="nxa-error-inline" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <button type="submit" class="nx-btn nx-btn--primary nx-btn--glow nx-btn--block nx-btn--lg mt16"><svg width="17" height="17"><use href="#i-refresh"/></svg> تغییر رمز عبور</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ route("front.user.profile") }}';
    </script>
@endpush
