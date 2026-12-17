@extends('front::user.layouts.master')

@section('pf-title', 'آدرس‌های من')

@section('panel')

    {{-- آدرس‌های من — زبان profile-addresses.html قالب NEXSU
         + مودال دو مرحله‌ای نقشه/فرم (قلاب aw-* و rv-* عیناً حفظ؛ باز/بستن و نقشه با nx-profile.js)
         قلاب‌های عیناً: pf-addr-grid / pf-addr(.on) / co-addr-new / data-open-aw /
         data-addr-active / data-addr-edit / js-addr-form / js-lat / js-lng / js-map-search /
         js-map-search-results / data-aw-* / [data-lat] / [data-lng]
         همهٔ فیلدهای قدیمی حفظ شده: fullname/mobile/province_id/city_id/address/postal_code/buildingNumber/unit/lat/lng --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-pin"/></svg></span> آدرس‌های من</h1>
            <p class="nx-page-sub">آدرس‌های ثبت‌شده برای ارسال مرسوله‌های شما — سفارش‌ها به آدرس پیش‌فرض ارسال می‌شوند</p>
        </div>
        <button type="button" class="nx-btn nx-btn--primary nx-btn--sm" data-open-aw="aw-modal"><svg width="14" height="14"><use href="#i-plus"/></svg> ثبت آدرس جدید</button>
    </div>

    <input name="map_api" type="hidden" value="{{ option('map_api') }}">

    @if($addresses->count())
        <div class="pf-addr-grid">
            @foreach($addresses as $address)
                <div class="pf-addr @if($address->active) on @endif">
                    <span class="ah"><svg width="16" height="16"><use href="#i-home"/></svg> {{ @$address->fullname ?: 'آدرس من' }} @if($address->active)<span class="nx-badge nx-badge--volt">پیش‌فرض</span>@endif</span>
                    <span class="ab">
                        {{ $address->address }} • پلاک {{ nexus_fa_num(@$address->buildingNumber) }}@if(@$address->unit)، واحد {{ nexus_fa_num($address->unit) }}@endif
                        • کد پستی: {{ nexus_fa_num($address->postal_code) }}
                        • استان: {{ $address->province_name }} — شهر: {{ $address->city_name }}
                        • گیرنده: {{ @$address->fullname }} — {{ nexus_fa_num($address->mobile) }}
                    </span>
                    <div class="abtns">
                        @if(!$address->active)
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-addr-active="{{ route('front.addresses.active', $address) }}"><svg width="14" height="14"><use href="#i-check"/></svg> فعال‌سازی</button>
                        @endif
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-addr-edit
                                data-url="{{ route('front.addresses.show', $address->id) }}"
                                data-update="{{ route('front.addresses.update', $address->id) }}"><svg width="14" height="14"><use href="#i-edit"/></svg> ویرایش نشانی</button>
                        <form action="{{ route('front.addresses.destroy', ['address' => $address]) }}" method="POST" data-addr-delete data-confirm="آیا تمایل به حذف این آدرس از لیست آدرس‌ها دارید؟">
                            @csrf
                            @method('delete')
                            <button type="submit" class="nx-btn nx-btn--ghost nx-btn--sm" style="color:var(--red)"><svg width="14" height="14"><use href="#i-trash"/></svg> حذف</button>
                        </form>
                    </div>
                </div>
            @endforeach
            <button type="button" class="co-addr-new" data-open-aw="aw-modal">
                <svg width="16" height="16"><use href="#i-pin"/></svg> افزودن آدرس جدید
            </button>
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $addresses])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-pin"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هنوز آدرسی ثبت نکرده‌اید</h6>
            <p style="font-size:11.5px;margin-top:6px">برای خرید و ارسال مرسوله‌ها، با دکمهٔ «ثبت آدرس جدید» نخستین آدرس خود را اضافه کنید.</p>
        </div>
    @endif

@endsection

@push('styles')
    {{-- نقشهٔ دو مرحله‌ای پنل — ارتفاع مناسب مودال --}}
    <style>
        .rv-ov .aw-map { height: 250px; }
        .rv-ov .aw-form textarea.nx-input { height: auto; min-height: 76px; }
    </style>
@endpush

@push('scripts')
    @php
        /* استان‌ها و شهرها — همان الگوی checkout.blade.php (روابط مدل Province، بدون endpoint جدید) */
        $vitCityMap = [];
        try {
            $provinces->load('cities');
            foreach ($provinces as $vitProvince) {
                $vitCityMap[$vitProvince->id] = $vitProvince->cities
                    ->map(fn ($vitCity) => ['id' => $vitCity->id, 'name' => $vitCity->name])
                    ->values()
                    ->toArray();
            }
        } catch (\Throwable $vitCityError) { /* در دسترس نبود رابطهٔ cities */ }
    @endphp
    <script>window.NX_CITIES = @js($vitCityMap);</script>
    <script>window.NX_ADDR_STORE_URL = @js(route('front.addresses.store'));</script>
    <script>window.NESHAN_WEB_KEY = @js(option('neshan_web_api', ''));</script>
    <script>window.NESHAN_SERVICE_KEY = @js(option('neshan_service_api', ''));</script>

    {{-- ═══ مودال دو مرحله‌ای آدرس (نقشهٔ نشان → فرم) با فرم واقعی store/update ═══
        فرم با کلاس js-addr-form؛ بازکردن مودال و ویزارد نقشه با data-open-aw پنل (nx-profile.js) --}}
    <div class="rv-ov" id="aw-modal" style="display:none" role="dialog" aria-modal="true" aria-label="افزودن آدرس جدید">
        <div class="rv-modal" style="width:min(560px,94vw)">
            <div class="rv-head">
                <span class="nxu-ico" style="width:38px;height:38px"><svg width="17" height="17"><use href="#i-pin"/></svg></span>
                <div class="rv-title">آدرس جدید</div>
                <div class="rv-step">دو مرحله: نقشه و اطلاعات — مرسوله‌های شما به این موقعیت ارسال خواهد شد</div>
                <button type="button" class="rv-x" data-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <form class="rv-modal-body js-addr-form" action="{{ route('front.addresses.store') }}" method="POST" style="display:contents">
                @csrf
                <div class="rv-body">
                    <input type="hidden" name="lat" class="js-lat" value="">
                    <input type="hidden" name="lng" class="js-lng" value="">

                    <div class="aw-steps">
                        <div class="aw-step on" data-aw-ind="1"><span class="n">۱</span> انتخاب موقعیت از روی نقشه</div>
                        <div class="aw-step" data-aw-ind="2"><span class="n">۲</span> اطلاعات آدرس</div>
                    </div>

                    <div class="aw-pane on" data-aw-pane="1">
                        {{-- فاز ۲۷۱ — جستجوی آدرس --}}
                        <div class="flex g8 mb16">
                            <div class="grow">
                                <input autocomplete="off" type="text" class="nx-input js-map-search" style="width:100%" placeholder="جستجوی آدرس (مثلاً: میدان آزادی تهران)" aria-label="جستجوی آدرس روی نقشه">
                            </div>
                        </div>
                        <div class="js-map-search-results" hidden style="border:1px solid var(--line);border-radius:12px;background:var(--surface);overflow:hidden;max-height:200px;overflow-y:auto;margin-bottom:8px"></div>
                        <div class="aw-map" data-aw-map>
                            <div class="nmap-demo"></div>
                            <div class="aw-pin"><span class="mark"><svg class="ic"><use href="#i-pin"/></svg></span><span class="pulse"></span></div>
                            <div class="nmap-hint"><svg width="16" height="16"><use href="#i-help"/></svg> برای انتخاب محل دقیق، روی نقشه بزنید یا نشان را جابه‌جا کنید</div>
                            <div class="nmap-brand"><i></i> نقشه نشان — Neshan</div>
                            <div data-map-canvas></div>
                        </div>
                        <div class="aw-coords">
                            <svg width="16" height="16"><use href="#i-pin"/></svg> مختصات انتخابی — عرض جغرافیایی: <b data-lat>۳۵٫۶۹۹۷۴</b> • طول جغرافیایی: <b data-lng>۵۱٫۳۳۸۰۹</b>
                        </div>
                    </div>

                    <div class="aw-pane" data-aw-pane="2">
                        <span class="aw-locpill"><svg width="16" height="16"><use href="#i-pin"/></svg> موقعیت روی نقشه ثبت شد — با «مرحله قبل» قابل ویرایش است</span>
                        <div class="aw-form">
                            <div class="nxu-field wide">
                                <label for="aw-address">نشانی پستی<span class="req">*</span></label>
                                <textarea class="nx-input js-address" rows="2" name="address" id="aw-address" required placeholder="آدرس خود را وارد نمایید"></textarea>
                            </div>
                            <div class="nxu-field">
                                <label for="aw-province">استان<span class="req">*</span></label>
                                <select class="nx-input js-province" name="province_id" id="aw-province" required>
                                    <option value="">استان مورد نظر خود را انتخاب کنید</option>
                                    @foreach($provinces as $vitProvince)
                                        <option value="{{ $vitProvince->id }}">{{ $vitProvince->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="nxu-field">
                                <label for="aw-city">شهر<span class="req">*</span></label>
                                <select class="nx-input js-city" name="city_id" id="aw-city" required>
                                    <option value="">شهر مورد نظر خود را انتخاب کنید</option>
                                </select>
                            </div>
                            <div class="nxu-field">
                                <label for="aw-building">پلاک<span class="req">*</span></label>
                                <input class="nx-input" type="number" name="buildingNumber" id="aw-building" placeholder="پلاک" required>
                            </div>
                            <div class="nxu-field">
                                <label for="aw-unit">واحد</label>
                                <input class="nx-input" type="text" name="unit" id="aw-unit" placeholder="واحد">
                            </div>
                            <div class="nxu-field">
                                <label for="aw-postal">کد پستی<span class="req">*</span></label>
                                <input class="nx-input" type="text" name="postal_code" id="aw-postal" inputmode="numeric" placeholder="کد‌پستی باید ۱۰ رقم و بدون خط تیره باشد." required>
                            </div>
                            <div class="nxu-field">
                                <label for="aw-fullname">نام و نام خانوادگی تحویل‌گیرنده<span class="req">*</span></label>
                                <input class="nx-input" type="text" name="fullname" id="aw-fullname" placeholder="نام تحویل گیرنده را وارد نمایید" required>
                            </div>
                            <div class="nxu-field wide">
                                <label for="aw-mobile">شماره موبایل تحویل‌گیرنده<span class="req">*</span></label>
                                <input class="nx-input" type="text" name="mobile" id="aw-mobile" inputmode="tel" dir="ltr" style="text-align:center" placeholder="09xxxxxxxxx" required>
                            </div>
                        </div>
                        <p class="text-muted mt8" style="font-size:10.5px;font-weight:700">آدرس بالا بر اساس موقعیت انتخابی شما وارد شده است؛ پس از تغییر مختصات، نشانی را به‌روز کنید.</p>
                    </div>
                </div>
                <div class="rv-foot">
                    <button type="button" class="nx-btn nx-btn--ghost" data-close>انصراف</button>
                    <button type="button" class="nx-btn nx-btn--ghost" data-aw-back1 style="flex:1;display:none">مرحله قبل (نقشه)</button>
                    <button type="button" class="nx-btn nx-btn--primary" data-aw-to2>تأیید موقعیت و ادامه</button>
                    <button type="submit" class="nx-btn nx-btn--primary js-addr-save" data-aw-save style="flex:1.4;display:none"><svg width="16" height="16"><use href="#i-check"/></svg> ثبت آدرس</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            /* فاز ۵ — همهٔ دستگیره‌ها روی document و رویداد-محورند؛ فقط یک‌بار ثبت
               می‌شوند تا پس از هر ناوبری SPA پنل دوباره ثبت نشوند (submit دوباره = دوبار POST).
               عناصر در لحظهٔ رخداد از DOM زنده گرفته می‌شوند — بدون ارجاع به قطعهٔ کهنه. */
            if (window.__nxAddrPageBound) return;
            window.__nxAddrPageBound = true;

            function toEnDigits(s) {
                return String(s || '').replace(/[۰-۹]/g, function (c) { return '۰۱۲۳۴۵۶۷۸۹'.indexOf(c); }).replace(/[٬,]/g, '');
            }

            /* ---------- پرکردن شهرها بر اساس استان (همان الگوی checkout) — با delegation تا روی کلون هم کار کند ---------- */
            document.addEventListener('change', function (e) {
                var prov = e.target.closest('.js-province');
                if (!prov) return;
                var scope = prov.closest('.js-addr-form') || document;
                var citySel = scope.querySelector('.js-city');
                if (!citySel) return;
                citySel.innerHTML = '<option value="">شهر مورد نظر خود را انتخاب کنید</option>';
                (window.NX_CITIES && window.NX_CITIES[prov.value] || []).forEach(function (c) {
                    var opt = document.createElement('option');
                    opt.value = c.id;
                    opt.textContent = c.name;
                    citySel.appendChild(opt);
                });
            });

            /* ---------- بازنشانی فرم کلون به حالت «ثبت» هنگام افزودن آدرس جدید (بعد از کلون nx-profile.js) ---------- */
            document.addEventListener('click', function (e) {
                if (!e.target.closest('[data-open-aw="aw-modal"]')) return;
                var ov = document.querySelector('.rv-ov[data-cloned]');
                if (!ov) return;
                var form = ov.querySelector('.js-addr-form');
                form.setAttribute('action', window.NX_ADDR_STORE_URL);
                form.dataset.mode = 'store';
                form.querySelectorAll('input:not([type=hidden]), textarea, select').forEach(function (f) { f.value = ''; });
                form.querySelector('.js-lat').value = '';
                form.querySelector('.js-lng').value = '';
            }, true); /* capture تا پیش از رفتار پیش‌فرض قالب اجرا شود */

            /* ---------- ویرایش آدرس: JSON از route('front.addresses.show') → پرکردن کلون + پرش به گام ۲ ---------- */
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-addr-edit]');
                if (!b) return;
                e.preventDefault();
                /* باز کردن همان مودال پنل، سپس پرکردن فیلدهای کلون */
                var opener = document.querySelector('[data-open-aw="aw-modal"]');
                if (!opener) return;
                opener.click();
                fetch(b.getAttribute('data-url'), { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' } })
                    .then(function (r) { return r.json(); })
                    .then(function (data) {
                        var a = data.address || data;
                        var ov = document.querySelector('.rv-ov[data-cloned]');
                        if (!ov) return;
                        var form = ov.querySelector('.js-addr-form');
                        form.setAttribute('action', b.getAttribute('data-update'));
                        form.dataset.mode = 'update';
                        var set = function (sel, val) { var el = ov.querySelector(sel); if (el) el.value = val == null ? '' : val; };
                        set('.js-address', a.address);
                        /* فاز ۵ — استان اول ست شود و change دیسپچ شود تا گزینه‌های شهر
                           از NX_CITIES پر شوند؛ سپس شهر مقدار‌دهی شود (وگرنه فیلد
                           required شهر خالی می‌ماند و سابمیت بلوکه می‌شود) */
                        var provEl = ov.querySelector('.js-province');
                        if (provEl) { provEl.value = a.province_id == null ? '' : a.province_id; provEl.dispatchEvent(new Event('change', { bubbles: true })); }
                        setTimeout(function () { set('.js-city', a.city_id); }, 60);
                        set('[name="buildingNumber"]', a.buildingNumber);
                        set('[name="unit"]', a.unit);
                        set('[name="postal_code"]', a.postal_code);
                        set('[name="fullname"]', a.fullname);
                        set('[name="mobile"]', a.mobile);
                        form.querySelector('.js-lat').value = a.lat || '';
                        form.querySelector('.js-lng').value = a.lng || '';
                        ov.querySelectorAll('[data-lat]').forEach(function (el) { el.textContent = a.lat || '۳۵٫۶۹۹۷۴'; });
                        ov.querySelectorAll('[data-lng]').forEach(function (el) { el.textContent = a.lng || '۵۱٫۳۳۸۰۹'; });
                        /* پرش به گام ۲ با همان دکمهٔ پنل */
                        var to2 = ov.querySelector('[data-aw-to2]');
                        if (to2) to2.click();
                    });
            });

            /* ---------- ذخیرهٔ آجاکسی فرم آدرس (store/update هر دو JSON برمی‌گردانند — مثل منطق قدیمی) ---------- */
            document.addEventListener('submit', function (e) {
                var form = e.target.closest('.js-addr-form');
                if (!form) return;
                e.preventDefault();
                e.stopPropagation();

                /* همگام‌سازی مختصات نقشه با فیلدهای پنهان */
                var scope = form.closest('.rv-ov') || document;
                var latEl = scope.querySelector('[data-lat]');
                var lngEl = scope.querySelector('[data-lng]');
                if (latEl) form.querySelector('.js-lat').value = toEnDigits(latEl.textContent);
                if (lngEl) form.querySelector('.js-lng').value = toEnDigits(lngEl.textContent);

                var fd = new FormData(form);
                if (form.dataset.mode === 'update') { fd.append('_method', 'PUT'); }

                var btn = form.querySelector('.js-addr-save');
                if (btn) { btn.disabled = true; }
                fetch(form.getAttribute('action'), {
                    method: 'POST',
                    body: fd,
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).then(function (r) {
                    if (r.ok) {
                        /* فاز ۵ — بدون رفرش: مودال بسته و فهرست آدرس‌ها با قطعهٔ تازهٔ پنل رندر می‌شود */
                        if (window.nxToast) { window.nxToast(form.dataset.mode === 'update' ? 'آدرس با موفقیت ویرایش شد' : 'آدرس جدید با موفقیت ثبت شد'); }
                        if (window.closeOverlays) { window.closeOverlays(); }
                        else { var c = document.querySelector('.rv-ov[data-cloned]'); if (c) c.remove(); document.documentElement.style.removeProperty('overflow'); }
                        if (window.nexusPanelRefresh) { window.nexusPanelRefresh(); } else { window.location.reload(); }
                        return null;
                    }
                    return r.json().catch(function () { return null; }).then(function (d) {
                        var msg = (d && d.message) ? d.message : 'ثبت آدرس ناموفق بود؛ فیلدهای ستاره‌دار را کامل کنید.';
                        if (d && d.errors) {
                            var first = Object.values(d.errors)[0];
                            if (first && first[0]) msg = first[0];
                        }
                        if (window.nxToast) { window.nxToast(msg); } else { alert(msg); }
                        if (btn) { btn.disabled = false; }
                    });
                }).catch(function () {
                    if (btn) { btn.disabled = false; }
                    if (window.nxToast) { window.nxToast('خطا در ارتباط با سرور'); }
                });
            }, true); /* capture — قبل از submit عادی */

            /* ---------- فعال‌سازی آدرس (endpoint JSON قدیمی) — بدون رفرش ---------- */
            document.addEventListener('click', function (e) {
                var b = e.target.closest('[data-addr-active]');
                if (!b) return;
                e.preventDefault();
                fetch(b.getAttribute('data-addr-active'), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function () {
                        if (window.nxToast) { window.nxToast('آدرس پیش‌فرض تغییر کرد'); }
                        if (window.nexusPanelRefresh) { window.nexusPanelRefresh(); } else { window.location.reload(); }
                    });
            });

            /* ---------- حذف آدرس — آجاکسی بدون رفرش (تأیید داخل هندلر) ---------- */
            document.addEventListener('submit', function (e) {
                var f = e.target.closest('form[data-addr-delete]');
                if (!f) return;
                e.preventDefault();
                e.stopPropagation();
                var q = f.getAttribute('data-confirm') || 'آیا مطمئن هستید؟';
                if (!window.confirm(q)) return;
                fetch(f.getAttribute('action'), {
                    method: 'POST',
                    body: new FormData(f),
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                }).then(function (r) {
                    if (!r.ok) { window.location.href = f.getAttribute('action'); return; }
                    if (window.nxToast) { window.nxToast('آدرس حذف شد'); }
                    if (window.nexusPanelRefresh) { window.nexusPanelRefresh(); } else { window.location.reload(); }
                }).catch(function () { window.location.href = f.getAttribute('action'); });
            }, true);
        })();
    </script>
@endpush
