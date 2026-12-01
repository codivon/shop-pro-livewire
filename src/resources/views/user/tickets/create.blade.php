@extends('front::user.layouts.master')

@section('pf-title', 'ثبت تیکت جدید')

@section('panel')

    {{-- ثبت تیکت جدید — مارک‌آپ profile-ticket-new.html قالب ویترین + فرم واقعی route('front.tickets.store')
         فیلدهای واقعی قدیمی: subject / priority (low|medium|hight) / message / upload_files[] --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-headset"/></svg></span>
        <div>
            <h2>ثبت تیکت جدید</h2>
            <p>پرسش یا مشکل خود را برای تیم پشتیبانی ارسال کنید</p>
        </div>
        <a href="{{ route('front.tickets.index') }}" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت به لیست</a>
    </div>

    <div class="nt-grid">
        <div class="nt-card">
            <form class="nt-form" id="ticket-create-form" data-redirect="{{ route('front.tickets.index') }}"
                  action="{{ route('front.tickets.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="fcell wide">
                    <label class="flabel" for="nt-subject">موضوع تیکت<span class="req">*</span></label>
                    <input class="inp" id="nt-subject" type="text" name="subject" placeholder="مثلاً: پیگیری مرسوله سفارش">
                </div>
                <div class="fcell wide">
                    <label class="flabel">اولویت رسیدگی</label>
                    <div class="nt-prios" role="radiogroup" aria-label="اولویت">
                        <label class="nt-prio on" data-p="low"><input class="js-prio-input" type="radio" name="priority" value="low" checked style="position:absolute;opacity:0;pointer-events:none"><span class="pd"></span> کم</label>
                        <label class="nt-prio" data-p="mid"><input class="js-prio-input" type="radio" name="priority" value="medium" style="position:absolute;opacity:0;pointer-events:none"><span class="pd"></span> متوسط</label>
                        <label class="nt-prio" data-p="high"><input class="js-prio-input" type="radio" name="priority" value="hight" style="position:absolute;opacity:0;pointer-events:none"><span class="pd"></span> زیاد</label>
                    </div>
                </div>
                <div class="fcell wide">
                    <label class="flabel" for="nt-msg">پیام<span class="req">*</span></label>
                    <textarea class="inp" id="nt-msg" name="message" placeholder="مشکل یا درخواست خود را کامل توضیح دهید؛ ذکر کد سفارش و جزئیات، سرعت پاسخ‌گویی را بالا می‌برد." data-nt-area></textarea>
                    <span class="nt-count"><b data-nt-chars>۰</b> کاراکتر نوشته‌اید</span>
                </div>
                <div class="fcell wide">
                    <label class="flabel">فایل‌های پیوست (اختیاری)</label>
                    <label class="nt-up" for="nt-files"><svg class="ic"><use href="#i-download"/></svg> افزودن فایل یا تصویر — حداکثر ۵ مگابایت</label>
                    <input type="file" id="nt-files" name="upload_files[]" multiple accept="image/png,image/jpeg,.zip" style="display:none">
                </div>
                <div class="fcell wide">
                    <div class="nt-note"><svg class="ic"><use href="#i-info"/></svg> تیکت‌های «زیاد» در اولویت پاسخ‌گویی قرار می‌گیرند. از ثبت تیکت تکراری برای یک موضوع خودداری کنید.</div>
                </div>
                <div class="fcell wide">
                    <button id="submit-btn" type="submit" class="btn btn-red" style="height:48px;display:flex;align-items:center;justify-content:center;gap:8px">
                        <svg class="ic ic16"><use href="#i-send"/></svg> ایجاد تیکت
                    </button>
                </div>
            </form>
        </div>

        <aside class="tk-aside">
            <div class="tk-acard">
                <h3><svg class="ic"><use href="#i-zap"/></svg> پاسخ سریع‌تر بخواهید؟</h3>
                <div class="tk-rows">
                    <div class="tk-row"><span>موضوع را دقیق بنویسید</span><svg class="ic ic16 green"><use href="#i-checkc"/></svg></div>
                    <div class="tk-row"><span>کد سفارش را ذکر کنید</span><svg class="ic ic16 green"><use href="#i-checkc"/></svg></div>
                    <div class="tk-row"><span>تصویر مشکل را پیوست کنید</span><svg class="ic ic16 green"><use href="#i-checkc"/></svg></div>
                </div>
            </div>
            <div class="tk-acard">
                <h3><svg class="ic"><use href="#i-clock"/></svg> میانگین زمان پاسخ</h3>
                <div class="tk-rows">
                    <div class="tk-row"><span>اولویت زیاد</span><b class="green">کمتر از ۲۴ ساعت</b></div>
                    <div class="tk-row"><span>اولویت متوسط</span><b>کمتر از ۲۴ ساعت</b></div>
                    <div class="tk-row"><span>اولویت کم</span><b>در نوبت بررسی</b></div>
                </div>
            </div>
        </aside>
    </div>

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* اولویت — چرخهٔ کلاس .on روی چیپ‌های قالب (مقدار واقعی در radio) */
            document.querySelectorAll('.js-prio-input').forEach(function (inp) {
                inp.addEventListener('change', function () {
                    document.querySelectorAll('.nt-prio').forEach(function (x) { x.classList.remove('on'); });
                    inp.closest('.nt-prio').classList.add('on');
                });
            });

            /* شمارندهٔ کاراکتر — همان رفتار data-nt-chars قالب */
            var area = document.querySelector('[data-nt-area]');
            var chars = document.querySelector('[data-nt-chars]');
            var FA = '۰۱۲۳۴۵۶۷۸۹';
            function fa(n) { return String(n).replace(/\d/g, function (d) { return FA[+d]; }); }
            if (area && chars) {
                chars.textContent = fa(area.value.length);
                area.addEventListener('input', function () { chars.textContent = fa(area.value.length); });
            }

            /* ارسال آجاکسی تیکت — همان رفتار قدیمی (پاسخ success + پیام موفقیت سپس ریدایرکت data-redirect) */
            var form = document.getElementById('ticket-create-form');
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = document.getElementById('submit-btn');
                if (btn) btn.disabled = true;
                fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) {
                        if (r.ok) {
                            /* حالت موفقیت قدیمی: پیام «تیکت با موفقیت ایجاد شد» سپس ریدایرکت */
                            if (window.vitrinToast) { window.vitrinToast('تیکت با موفقیت ایجاد شد', null); }
                            window.location.href = form.getAttribute('data-redirect');
                            return null;
                        }
                        return r.json().catch(function () { return null; }).then(function (d) {
                            var msg = (d && d.message) ? d.message : 'ثبت تیکت ناموفق بود؛ فیلدهای ستاره‌دار را کامل کنید.';
                            if (d && d.errors) { var first = Object.values(d.errors)[0]; if (first && first[0]) msg = first[0]; }
                            if (window.vitrinToast) { window.vitrinToast(msg); } else { alert(msg); }
                            if (btn) btn.disabled = false;
                        });
                    })
                    .catch(function () { if (btn) btn.disabled = false; });
            });
        })();
    </script>
@endpush
