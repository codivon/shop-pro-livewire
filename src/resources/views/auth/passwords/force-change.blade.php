@extends('front::auth.layouts.master', ['title' => 'تغییر رمز عبور'])

@section('content')
    {{-- ============================================================
         تغییر اجباری رمز عبور — مارک‌آپ auth.html قالب ویترین
         فرم واقعی قدیمی حفظ شده: route('front.user.force-update-password')
    ============================================================ --}}

    <h2 class="fs18 mb16" style="text-align:center">تغییر رمز عبور</h2>

    {{-- اعلان الزام تغییر رمز --}}
    <div class="iconline mb16" style="background:var(--gold-soft);border-color:rgba(255,180,60,.35)">
        <span class="ico soft-gold"><svg class="ic ic18"><use href="#i-info"/></svg></span>
        <div class="t1" style="font-size:12.5px">شما باید رمز عبور خود را تغییر دهید!</div>
    </div>

    {{-- نمایش خطاهای اعتبارسنجی --}}
    @if ($errors->any())
        <div class="mb16" style="background:var(--red-soft);border:1.5px solid rgba(230,46,77,.25);border-radius:14px;padding:12px 16px">
            <div class="col g4">
                @foreach ($errors->all() as $error)
                    <span class="fs11 red" role="alert"><svg class="ic ic12" style="vertical-align:-2px"><use href="#i-info"/></svg> {{ $error }}</span>
                @endforeach
            </div>
        </div>
    @endif

    <form id="force-password-change-form" action="{{ route('front.user.force-update-password') }}" method="POST">
        @csrf

        <div class="field">
            <label for="password">رمز عبور جدید</label>
            <input class="inp" type="password" name="password" id="password" placeholder="••••••••">
        </div>

        <div class="field mt12">
            <label for="password-new-again">تکرار رمز عبور جدید</label>
            <input class="inp" type="password" name="password_confirmation" id="password-new-again" placeholder="••••••••">
        </div>

        <button type="submit" class="btn btn-red btn-block mt16"><svg class="ic ic16"><use href="#i-refresh"/></svg> تغییر رمز عبور</button>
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

    <script src="{{ theme_asset('js/pages/force-password-change.js') }}"></script>
@endpush
