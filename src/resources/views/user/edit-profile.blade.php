@extends('front::user.layouts.master')

@section('pf-title', 'اطلاعات حساب')

@section('panel')

    {{-- ویرایش اطلاعات شخصی — زبان profile-info.html قالب NEXSU + همهٔ فیلدهای واقعی قدیمی --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-user"/></svg></span> ویرایش اطلاعات شخصی</h1>
            <p class="nx-page-sub">مشخصات شخصی شما — فقط شما این اطلاعات را می‌بینید</p>
        </div>
        <a href="{{ route('front.user.password') }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-shield"/></svg> تغییر رمز ورود</a>
    </div>

    <div class="nx-card nx-card-pad">
        <form id="profile-form" action="{{ route('front.user.profile.update') }}" method="POST">
            @method('put')
            @csrf
            <div class="nxu-form-grid">
                <div class="nxu-field">
                    <label for="name-first">نام</label>
                    <input class="nx-input" type="text" value="{{ $user->first_name }}" name="first_name" id="name-first" placeholder="نام خود را وارد کنید" required>
                </div>
                <div class="nxu-field">
                    <label for="name-last">نام خانوادگی</label>
                    <input class="nx-input" name="last_name" type="text" id="name-last" placeholder="نام خانوادگی خود را وارد کنید" value="{{ $user->last_name }}" required>
                </div>

                @php $birth_date = explode('/', $user->birth_date) @endphp
                <div class="nxu-field">
                    <label for="day">روز تولد</label>
                    <select name="day" id="day" class="nx-input">
                        <option value="date-desc" selected="selected">روز</option>
                        @for($i=1;$i<=31;$i++)
                            <option @if(@$birth_date[2]==$i) selected @endif value="{{ $i }}">{{ nexus_fa_num($i) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="nxu-field">
                    <label for="month">ماه تولد</label>
                    <select name="month" id="month" class="nx-input">
                        <option value="date-desc" selected="selected">ماه</option>
                        <option @if(@$birth_date[1]==1) selected @endif value="1">فروردین</option>
                        <option @if(@$birth_date[1]==2) selected @endif value="2">اردیبهشت</option>
                        <option @if(@$birth_date[1]==3) selected @endif value="3">خرداد</option>
                        <option @if(@$birth_date[1]==4) selected @endif value="4">تیر</option>
                        <option @if(@$birth_date[1]==5) selected @endif value="5">مرداد</option>
                        <option @if(@$birth_date[1]==6) selected @endif value="6">شهریور</option>
                        <option @if(@$birth_date[1]==7) selected @endif value="7">مهر</option>
                        <option @if(@$birth_date[1]==8) selected @endif value="8">آبان</option>
                        <option @if(@$birth_date[1]==9) selected @endif value="9">آذر</option>
                        <option @if(@$birth_date[1]==10) selected @endif value="10">دی</option>
                        <option @if(@$birth_date[1]==11) selected @endif value="11">بهمن</option>
                        <option @if(@$birth_date[1]==12) selected @endif value="12">اسفند</option>
                    </select>
                </div>
                <div class="nxu-field">
                    <label for="year">سال تولد</label>
                    <select name="year" id="year" class="nx-input">
                        <option value="date-desc" selected="selected">سال</option>
                        @for($i=1360;$i<=1400;$i++)
                            <option @if(@$birth_date[0]==$i) selected @endif value="{{ $i }}">{{ nexus_fa_num($i) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="nxu-field">
                    <label for="phone">شماره موبایل</label>
                    <input class="nx-input" type="text" id="phone" disabled value="{{ $user->username }}" placeholder="شماره موبایل خود را وارد کنید" dir="ltr" style="text-align:center">
                </div>
                <div class="nxu-field">
                    <label for="email">ایمیل</label>
                    <input class="nx-input" type="email" id="email" name="email" value="{{ $user->email }}" placeholder="آدرس ایمیل خود را وارد کنید" dir="ltr" style="text-align:center">
                </div>
                <div class="nxu-field">
                    <label for="code-national">کد ملی</label>
                    <input class="nx-input" type="text" id="code-national" name="national_code" value="{{ $user->national_code }}" placeholder="کد ملی خود را وارد کنید" inputmode="numeric">
                </div>
                <div class="nxu-field">
                    <label for="number-card">شماره کارت</label>
                    <input class="nx-input" type="text" id="number-card" name="card_number" placeholder="شماره کارت خود را وارد کنید" value="{{ $user->card_number }}" inputmode="numeric">
                </div>
                <div class="nxu-field wide">
                    <label class="nx-check">
                        <input type="checkbox" value="1" name="newsletter" @if($user->newsletter==1) checked @endif id="remember2">
                        <span>اشتراک در خبرنامه {{ option('info_site_title', 'او پی شاپ') }}</span>
                    </label>
                </div>
            </div>

            <div class="flex aic jbc g8 mt16" style="flex-wrap:wrap">
                <button id="submit-btn" type="submit" class="nx-btn nx-btn--primary"><svg width="16" height="16"><use href="#i-check"/></svg> ثبت اطلاعات کاربری</button>
                <span class="flex aic g6 text-muted" style="font-size:11px;font-weight:700"><svg width="14" height="14" class="nxu-green"><use href="#i-shield"/></svg> اطلاعات شما با رمزنگاری محفوظ است</span>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* ارسال آجاکسی پروفایل — همان رفتار قدیمی (پاسخ success) */
            var form = document.getElementById('profile-form');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = document.getElementById('submit-btn');
                if (btn) btn.disabled = true;
                fetch(form.getAttribute('action'), {
                    method: 'POST', /* با @method('put') همان PUT قدیمی */
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).then(function (r) {
                    if (r.ok) {
                        if (window.nxToast) { window.nxToast('اطلاعات کاربری با موفقیت ثبت شد'); }
                        /* فاز ۵ — بدون رفرش: با ناوبری نرم پنل به داشبورد برمی‌گردیم */
                        setTimeout(function () {
                            if (window.nexusPanelNavigate) { window.nexusPanelNavigate('{{ route('front.user.profile') }}'); }
                            else { window.location.href = '{{ route('front.user.profile') }}'; }
                        }, 700);
                        return null;
                    }
                    return r.json().catch(function () { return null; }).then(function (d) {
                        var msg = (d && d.message) ? d.message : 'ثبت اطلاعات ناموفق بود؛ فیلدها را بررسی کنید.';
                        if (d && d.errors) { var first = Object.values(d.errors)[0]; if (first && first[0]) msg = first[0]; }
                        if (window.nxToast) { window.nxToast(msg); } else { alert(msg); }
                        if (btn) btn.disabled = false;
                    });
                }).catch(function () { if (btn) btn.disabled = false; });
            });
        })();
    </script>
@endpush
