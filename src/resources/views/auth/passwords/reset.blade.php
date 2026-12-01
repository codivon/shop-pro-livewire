@extends('front::auth.layouts.master', ['title' => 'تغییر رمز عبور'])

@section('content')
    {{-- ============================================================
         تغییر رمز عبور (پنل کاربری) — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: PUT route('front.user.password.update')
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">تغییر رمز عبور</h2>

    <form id="reset-form" action="{{ route('front.user.password.update') }}" method="POST">
        @csrf
        @method('put')

        <div class="field">
            <label for="password-old">رمز عبور قبلی</label>
            <input class="inp" type="password" name="prev_password" id="password-old" placeholder="••••••••">
        </div>
        @error('prev_password')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="field mt12">
            <label for="password">رمز عبور جدید</label>
            <input class="inp" type="password" id="password" name="password" placeholder="••••••••">
        </div>
        @error('password')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <div class="field mt12">
            <label for="password-new-again">تکرار رمز عبور جدید</label>
            <input class="inp" type="password" id="password-new-again" name="password_confirmation" placeholder="••••••••">
        </div>
        @error('password_confirmation')
            <span class="fs11 red mt8" style="display:block" role="alert"><strong>{{ $message }}</strong></span>
        @enderror

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-refresh"/></svg> تغییر رمز عبور</button>
    </form>
@endsection

@push('scripts')
    <script>
        var redirect_url = '{{ route("front.user.profile") }}';
    </script>
    <script src="{{ theme_asset('js/pages/reset.js') }}"></script>
@endpush
