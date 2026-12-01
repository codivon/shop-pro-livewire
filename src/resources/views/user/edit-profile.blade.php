@extends('front::user.layouts.master')

@section('pf-title', 'اطلاعات حساب')

@section('panel')

    {{-- ویرایش اطلاعات شخصی — مارک‌آپ profile-info.html قالب ویترین + همهٔ فیلدهای واقعی قدیمی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-user"/></svg></span>
        <div>
            <h2>ویرایش اطلاعات شخصی</h2>
            <p>مشخصات شخصی شما — فقط شما این اطلاعات را می‌بینید</p>
        </div>
        <a href="{{ route('front.user.password') }}" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-shield"/></svg> تغییر رمز ورود</a>
    </div>

    <div class="card r18 p20">
        <form id="profile-form" action="{{ route('front.user.profile.update') }}" method="POST">
            @method('put')
            @csrf
            <div class="pf-form">
                <div class="fcell">
                    <div class="flabel">نام</div>
                    <input class="inp wfull" type="text" value="{{ $user->first_name }}" name="first_name" id="name-first" placeholder="نام خود را وارد کنید" required>
                </div>
                <div class="fcell">
                    <div class="flabel">نام خانوادگی</div>
                    <input class="inp wfull" name="last_name" type="text" id="name-last" placeholder="نام خانوادگی خود را وارد کنید" value="{{ $user->last_name }}" required>
                </div>

                @php $birth_date = explode('/', $user->birth_date) @endphp
                <div class="fcell">
                    <div class="flabel">روز تولد</div>
                    <select name="day" id="day" class="inp wfull">
                        <option value="date-desc" selected="selected">روز</option>
                        @for($i=1;$i<=31;$i++)
                            <option @if(@$birth_date[2]==$i) selected @endif value="{{ $i }}">{{ vitrin_fa_num($i) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="fcell">
                    <div class="flabel">ماه تولد</div>
                    <select name="month" id="month" class="inp wfull">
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
                <div class="fcell">
                    <div class="flabel">سال تولد</div>
                    <select name="year" id="year" class="inp wfull">
                        <option value="date-desc" selected="selected">سال</option>
                        @for($i=1360;$i<=1400;$i++)
                            <option @if(@$birth_date[0]==$i) selected @endif value="{{ $i }}">{{ vitrin_fa_num($i) }}</option>
                        @endfor
                    </select>
                </div>
                <div class="fcell">
                    <div class="flabel">شماره موبایل</div>
                    <input class="inp wfull" type="text" id="phone" disabled value="{{ $user->username }}" placeholder="شماره موبایل خود را وارد کنید" dir="ltr" style="text-align:center">
                </div>
                <div class="fcell">
                    <div class="flabel">ایمیل</div>
                    <input class="inp wfull" type="email" id="email" name="email" value="{{ $user->email }}" placeholder="آدرس ایمیل خود را وارد کنید" dir="ltr" style="text-align:center">
                </div>
                <div class="fcell">
                    <div class="flabel">کد ملی</div>
                    <input class="inp wfull" type="text" id="code-national" name="national_code" value="{{ $user->national_code }}" placeholder="کد ملی خود را وارد کنید" inputmode="numeric">
                </div>
                <div class="fcell">
                    <div class="flabel">شماره کارت</div>
                    <input class="inp wfull" type="text" id="number-card" name="card_number" placeholder="شماره کارت خود را وارد کنید" value="{{ $user->card_number }}" inputmode="numeric">
                </div>
                <div class="fcell wide">
                    <label class="row g8" style="font-size:11.5px;font-weight:800;color:var(--ink);cursor:pointer">
                        <input type="checkbox" value="1" name="newsletter" @if($user->newsletter==1) checked @endif id="remember2" style="width:16px;height:16px;accent-color:var(--red)">
                        اشتراک در خبرنامه {{ option('info_site_title', 'او پی شاپ') }}
                    </label>
                </div>
            </div>

            <div class="row g10 mt16 wrap-f">
                <button id="submit-btn" type="submit" class="btn btn-red"><svg class="ic ic16"><use href="#i-check"/></svg> ثبت اطلاعات کاربری</button>
                <span class="fs11 sub ms-auto row g6"><svg class="ic ic14 green"><use href="#i-shield"/></svg> اطلاعات شما با رمزنگاری محفوظ است</span>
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
                        if (window.vitrinToast) { window.vitrinToast('اطلاعات کاربری با موفقیت ثبت شد'); }
                        setTimeout(function () { window.location.href = '{{ route('front.user.profile') }}'; }, 700);
                        return null;
                    }
                    return r.json().catch(function () { return null; }).then(function (d) {
                        var msg = (d && d.message) ? d.message : 'ثبت اطلاعات ناموفق بود؛ فیلدها را بررسی کنید.';
                        if (d && d.errors) { var first = Object.values(d.errors)[0]; if (first && first[0]) msg = first[0]; }
                        if (window.vitrinToast) { window.vitrinToast(msg); } else { alert(msg); }
                        if (btn) btn.disabled = false;
                    });
                }).catch(function () { if (btn) btn.disabled = false; });
            });
        })();
    </script>
@endpush
