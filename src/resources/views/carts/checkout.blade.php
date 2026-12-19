{{-- ============================================================
     چک‌اوت — مارک‌آپ قالب NEXSU (checkout.html) روی لایهٔ مستقل
     layouts/checkout (بدون هدر/فوتر سایت — فقط نوار لوگو + مراحل خرید)
     ------------------------------------------------------------
     • فرم واقعی ثبت سفارش: POST front.orders.store با @csrf
     • ایجکسی‌های حفظ‌شده: GET front.checkout.prices (carriers[] +
       idGroupSelect + city_id → checkout_sidebar / carriers_container /
       deliveryDateForOne) + فعال‌سازی آدرس + POST/DELETE کد تخفیف
     • همهٔ id/data-attributeهای وابسته به JS عیناً حفظ شده‌اند
     • checkout-sidebar داخلش include می‌شود (ریشهٔ #checkout-sidebar)
     ============================================================ --}}
@extends('front::layouts.checkout')

@section('content')
    <main data-checkout>

        <div class="nx-container">

            {{-- سربرگ صفحه --}}
            <div class="nxc-co-head">
                <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.cart') }}"><svg width="14" height="14"><use href="#i-chev-right"/></svg> بازگشت به سبد خرید</a>
                <div class="nxc-co-hero">
                    <span class="nxc-co-hero-ico"><svg width="24" height="24"><use href="#i-truck"/></svg></span>
                    <div>
                        <h1>آدرس و زمان ارسال</h1>
                        <p>سفارش خود را در ۳ گام ساده تکمیل کنید؛ انتخاب آدرس، روش ارسال و پرداخت</p>
                    </div>
                </div>
            </div>

            <div class="nx-co-grid">

                {{-- ======================= ستون اصلی ======================= --}}
                <div class="nxc-co-main">

                    <form id="checkout-form" data-price-action="{{ route('front.checkout.prices') }}"
                        action="{{ route('front.orders.store') }}" method="POST" class="nxc-co-form">
                        @csrf

                        @php
                            /* ضد پیغام تکراری: وقتی کنترلر هم session('error')
                               را ست می‌کند و هم $errors را برمی‌گرداند، همان پیغام دو
                               کادر پشت سر هم رندر می‌شد (مشکل گزارش‌شده). حالا اگر متن
                               session('error') از قبل بین خطاهای $errors باشد، فقط
                               کادر $errors نمایش داده می‌شود. */
                            $sessionError = session('error');
                            $sessionErrorDuplicated = $sessionError && $errors->any()
                                && in_array($sessionError, $errors->all());
                        @endphp

                        @if($sessionError && !$sessionErrorDuplicated)
                            <div class="nxc-alert" role="alert">
                                <svg width="16" height="16"><use href="#i-help"/></svg>
                                <span>{{ $sessionError }}</span>
                            </div>
                        @endif

                        @if ($errors->any())
                            <div class="nxc-alert" role="alert">
                                <svg width="16" height="16"><use href="#i-help"/></svg>
                                <span style="display:flex;flex-direction:column;gap:4px">
                                    @foreach ($errors->all() as $error)
                                        <span>{{ $error }}</span>
                                    @endforeach
                                </span>
                            </div>
                        @endif

                        @if(!$discount_status['status'])
                            <div class="nxc-alert" role="alert">
                                <svg width="16" height="16"><use href="#i-percent"/></svg>
                                <span>کد تخفیف وارد شده معتبر نیست. {{ $discount_status['message'] }}</span>
                            </div>
                        @endif

                        @php
                            $hasPhysical = isset($sellerGroups) && count($sellerGroups) > 0;

                            /* آدرس فعال برای نوار «ارسال به آدرس انتخاب‌شده» */
                            $vitDefaultAddress = $addresses->firstWhere('active', 1);

                            /* ---- نقشهٔ استان → شهرهای واقعی برای مودال آدرس ----
                               (روابط cities مدل Province — دیتای واقعی، بدون endpoint جدید) */
                            try {
                                $provinces->load('cities');
                            } catch (\Throwable $vitCitiesError) { /* در دسترس نبود رابطه */ }
                            $vitCityMap = [];
                            foreach ($provinces as $vitProvince) {
                                $vitCityMap[$vitProvince->id] = $vitProvince->cities
                                    ->map(fn ($vitCity) => ['id' => $vitCity->id, 'name' => $vitCity->name])
                                    ->values()->all();
                            }
                        @endphp

                        @if($hasPhysical)
                            {{-- کارت انتخاب آدرس --}}
                            <section class="nx-card nxc-step-card">
                                <header class="nxc-card-head">
                                    <span class="nxc-card-ico"><svg width="18" height="18"><use href="#i-pin"/></svg></span>
                                    <div class="nxc-card-tt">
                                        <div class="nxc-card-title">آدرس تحویل سفارش</div>
                                        <div class="nxc-card-sub">ارسال به آدرس انتخاب‌شده در ادامه ثبت می‌شود</div>
                                    </div>
                                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm nxc-card-tag" data-co-addr-toggle><svg width="14" height="14"><use href="#i-pin"/></svg> تغییر آدرس</button>
                                </header>

                                <div style="padding:16px 18px">
                                    {{-- نوار آدرس انتخابی --}}
                                    <div class="nxc-addrbar">
                                        <span class="nxc-addrbar-ico"><svg width="20" height="20"><use href="#i-pin"/></svg></span>
                                        <div class="nxc-addrbar-tt">
                                            <div class="nxc-addrbar-label"><svg width="12" height="12"><use href="#i-check"/></svg> ارسال به آدرس انتخاب‌شده</div>
                                            <div class="nxc-addrbar-text" data-co-addr-text>
                                                @if($vitDefaultAddress)
                                                    {{ $vitDefaultAddress->province_name }}، {{ $vitDefaultAddress->city_name }}، {{ $vitDefaultAddress->address }}
                                                @else
                                                    برای ادامه، آدرس تحویل سفارش را انتخاب نمایید
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- کارت‌های آدرس (دیتای واقعی) --}}
                                    <div class="nxc-addr-picker" style="margin-top:14px" data-co-addr-picker hidden>
                                        @include('front::carts.partials.address-list', ['addresses' => $addresses])
                                    </div>
                                </div>
                            </section>
                        @else
                            {{-- پیام برای محصولات دانلودی --}}
                            <div class="nxc-alert nxc-alert--info" role="status">
                                <svg width="20" height="20"><use href="#i-download"/></svg>
                                <span>
                                    <b>محصولات شما دانلودی هستند</b>
                                    <span style="display:block;margin-top:4px">نیازی به ثبت آدرس و انتخاب شیوهٔ ارسال ندارید؛ پس از پرداخت، لینک دانلود در اختیار شما قرار می‌گیرد.</span>
                                </span>
                            </div>
                        @endif

                        {{-- نکته: id="checkout-carrier-container" روی ریشه‌ی خود پارشال است؛
                             چون بعد از هر AJAX کل آن replaceWith می‌شود و
                             برای اینکه id بعد از جایگزینی هم باقی بماند باید داخل HTML پاسخ باشد. --}}
                        @include('front::carts.partials.carriers-container', ['cart' => $cart, 'sellerGroups' => $sellerGroups])

                        @include('front::carts.partials.payment-method', ['cart' => $cart])
                    </form>

                    {{-- ردیف اعتماد (مطابق checkout.html قالب) --}}
                    <div class="nxc-trust">
                        <div class="nx-trust-item"><svg width="18" height="18" style="color:var(--green)"><use href="#i-shield"/></svg> ضمانت اصالت کالا</div>
                        <div class="nx-trust-item"><svg width="18" height="18" style="color:var(--volt)"><use href="#i-truck"/></svg> ارسال سریع</div>
                        <div class="nx-trust-item"><svg width="18" height="18" style="color:var(--cyan)"><use href="#i-lock"/></svg> پرداخت امن بانکی</div>
                        <div class="nx-trust-item"><svg width="18" height="18" style="color:var(--magenta)"><use href="#i-headset"/></svg> پشتیبانی ۲۴/۷</div>
                        <div class="nx-trust-item"><svg width="18" height="18" style="color:var(--amber)"><use href="#i-refresh"/></svg> ۷ روز بازگشت</div>
                    </div>

                </div>

                {{-- ======================= سایدبار ======================= --}}
                <aside class="nx-co-side">
                    @include('front::carts.partials.checkout-sidebar')
                </aside>

            </div>
        </div>

        {{-- نوار ثبت سفارش موبایل --}}
        <div class="nxc-mbar">
            <div class="nxc-mbar-sum">
                <span class="nxc-mbar-label">مبلغ قابل پرداخت</span>
                <span class="nxc-mbar-total">{{ nexus_fa_num(number_format($finalPrice ?? $cart->finalPrice())) }} <small class="nxc-unit">تومان</small></span>
            </div>
            <button type="submit" form="checkout-form" class="nx-btn nx-btn--primary nxc-submit">
                <span class="when-state">انتخاب روش ارسال</span>
                <span class="ready-state"><svg width="15" height="15"><use href="#i-check"/></svg> ثبت سفارش</span>
            </button>
        </div>

        {{-- ============================================================
             مودال ثبت / ویرایش آدرس + نقشه — پوستهٔ مودال nx
             data-store-url: مسیر ذخیرهٔ آدرس برای بازنشانی اکشن فرم
             هنگام بستن مودال (رفع خطای ۴۰۵ پس از خالی‌شدن اکشن)
        ============================================================ --}}
        <div class="nxc-modal" id="add-edit-address-modal" hidden
            data-store-url="{{ route('front.addresses.store') }}">
            <div class="nxc-modal-panel" style="width:min(640px,94vw)" role="dialog" aria-modal="true" aria-labelledby="address-modal-title">

                {{-- مرحلهٔ ۱: نقشه --}}
                <div id="showMap">
                    <div class="nxc-modal-head">
                        <div>
                            <b class="nxc-modal-title" id="address-modal-title"><svg width="15" height="15" style="color:var(--volt)"><use href="#i-pin"/></svg> آدرس جدید</b>
                            <div class="nxc-modal-sub">موقعیت مکانی آدرس را مشخص کنید.</div>
                        </div>
                        <button type="button" class="nxc-modal-x" data-addr-modal-close aria-label="بستن"><svg width="14" height="14"><use href="#i-x"/></svg></button>
                    </div>
                    <div class="nxc-modal-body">
                        @include('front::carts.partials.map')
                    </div>
                    <div class="nxc-modal-foot">
                        <span class="nxc-modal-foot-hint">مرسوله‌های شما به این موقعیت ارسال خواهد شد.</span>
                        <button type="button" id="next-add-address-btn" class="nx-btn nx-btn--primary nx-btn--sm">
                            <svg width="14" height="14"><use href="#i-check"/></svg> تایید و ادامه
                        </button>
                    </div>
                </div>

                {{-- مرحلهٔ ۲: فرم واقعی آدرس --}}
                <div id="more-information" hidden>
                    <div class="nxc-modal-head">
                        <button type="button" id="back-to-map" class="nx-btn nx-btn--ghost nx-btn--sm">
                            <svg width="14" height="14"><use href="#i-chev-right"/></svg> بازگشت
                        </button>
                        <b class="nxc-modal-title" id="address-modal-title-edit">جزییات آدرس</b>
                        <button type="button" class="nxc-modal-x" data-addr-modal-close aria-label="بستن"><svg width="14" height="14"><use href="#i-x"/></svg></button>
                    </div>
                    <div class="nxc-modal-body">
                        <form id="add-update-address-form" action="{{ route('front.addresses.store') }}"
                            method="POST" class="nxc-form">
                            @csrf

                            <div class="nx-field wide">
                                <label class="nx-label" for="address">نشانی پستی <span class="req">*</span></label>
                                <textarea id="address" name="address" class="nx-input" rows="3"
                                    placeholder="آدرس خود را وارد نمایید"></textarea>
                                <input type="hidden" id="lat" name="lat">
                                <input type="hidden" id="lng" name="lng">
                                <p class="nxc-form-hint">آدرس بالا بر اساس موقعیت انتخابی شما وارد شده است.</p>
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="province">استان <span class="req">*</span></label>
                                <select class="nx-input nx-select" name="province_id" id="province">
                                    <option value="" selected="selected">استان مورد نظر خود را انتخاب کنید</option>
                                    @foreach($provinces as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="city">شهر <span class="req">*</span></label>
                                <select class="nx-input nx-select" name="city_id" id="city">
                                    <option value="" selected="selected">شهر مورد نظر خود را انتخاب کنید</option>
                                    {{-- شهرها بر اساس استان انتخابی با JS از دیتای واقعی پر می‌شوند --}}
                                </select>
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="buildingNumber">پلاک <span class="req">*</span></label>
                                <input type="number" name="buildingNumber" id="buildingNumber"
                                    class="nx-input" placeholder="پلاک">
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="unit">واحد</label>
                                <input type="text" name="unit" id="unit" class="nx-input" placeholder="واحد">
                            </div>

                            <div class="nx-field wide">
                                <label class="nx-label" for="postalCode">کد پستی <span class="req">*</span></label>
                                <input type="text" name="postal_code" id="postalCode" class="nx-input"
                                    placeholder="کد‌پستی باید ۱۰ رقم و بدون خط تیره باشد.">
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="name">نام و نام خانوادگی تحویل گیرنده <span class="req">*</span></label>
                                <input type="text" id="name" name="fullname" class="nx-input"
                                    placeholder="نام تحویل گیرنده را وارد نمایید">
                            </div>

                            <div class="nx-field">
                                <label class="nx-label" for="phone-number">شماره موبایل <span class="req">*</span></label>
                                <input type="text" id="phone-number" name="mobile" class="nx-input"
                                    placeholder="09xxxxxxxxx" style="direction:ltr;text-align:end">
                            </div>

                            <div class="nxc-form-actions">
                                <button type="submit" class="nx-btn nx-btn--primary">
                                    <svg width="14" height="14"><use href="#i-check"/></svg> ثبت آدرس
                                </button>
                                <button type="button" class="nx-btn nx-btn--ghost cancel-edit-address" data-addr-modal-close>انصراف و بازگشت</button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

        <input name="map_api" type="hidden" value="{{ option('map_api') }}">

    </main>

    {{-- نقشهٔ استان → شهرها برای مودال آدرس (دیتای واقعی) --}}
    <script>window.NX_CITIES = @js($vitCityMap);</script>
    <script>window.NESHAN_WEB_KEY = @js(option('neshan_web_api', ''));</script>
    <script>window.NESHAN_SERVICE_KEY = @js(option('neshan_service_api', ''));</script>

    {{-- ============================================================
         منطق چک‌اوت — جایگزین اسکریپت‌های حذف‌شدهٔ قدیمی
         (js/pages/carts/checkout.js + js/pages/checkout.js + js/pages/addresses/*)
         قراردادهای قدیمی حفظ شده:
         • GET  {{ route('front.checkout.prices') }} با carriers[carrier_id_{group}]=id
           و idGroupSelect و city_id → پاسخ: {checkout_sidebar, carriers_container, deliveryDateForOne}
         • GET  {{ route('front.addresses.active', ':id') }} برای فعال‌سازی آدرس
         • POST {{ route('front.discount.store') }} / DELETE front.discount.destroy
         • GET  front.addresses.show → {address} برای ویرایش / POST-PUT store/update
         • فرم ثبت سفارش: POST {{ route('front.orders.store') }} (address + gateway +
           carrier_id_{group} + carrier_date_{group} + @csrf)
    ============================================================ --}}
    @push('scripts')

        <script>
(function () {
    'use strict';

    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    var root = document.querySelector('[data-checkout]');
    if (!root) return;
    var form = document.getElementById('checkout-form');
    var priceAction = form ? form.getAttribute('data-price-action') : null;

    function toast(msg) {
        if (window.nxToast) window.nxToast(msg);
    }

    /* ---------- بارگزاری اولیه: روش‌های ارسال انتخاب‌شده (اولین گزینهٔ هر گروه) ---------- */
    (function initDefaultCarriers() {
        document.querySelectorAll('[data-carrier-group]').forEach(function (g) {
            if (!g.querySelector('.carrier-select-btn:checked')) {
                var first = g.querySelector('.carrier-select-btn');
                if (first) first.checked = true;
            }
            g.querySelectorAll('.carrier-select-btn').forEach(function (r) {
                r.closest('label').classList.toggle('on', r.checked);
            });
        });
        document.querySelectorAll('input[name="gateway"]').forEach(function (r) {
            r.closest('label').classList.toggle('on', r.checked);
        });
        syncReady();
    })();

    /* ---------- وضعیت دکمهٔ ثبت (nxc-ready) + برچسب زمان ارسال ---------- */
    function syncReady() {
        var ok = true;
        document.querySelectorAll('[data-carrier-group]').forEach(function (g) {
            if (!g.querySelector('.carrier-select-btn:checked')) ok = false;
        });
        var addrRadios = document.querySelectorAll('input[name="address"]');
        if (addrRadios.length && !document.querySelector('input[name="address"]:checked')) ok = false;
        root.classList.toggle('nxc-ready', ok);
        syncWhen();
    }

    function syncWhen() {
        var labels = [];
        document.querySelectorAll('[data-carrier-group]').forEach(function (g) {
            var sel = g.querySelector('.delivery-Date:checked');
            if (sel) { labels.push(sel.getAttribute('data-jalali') || sel.getAttribute('data-date')); return; }
            var info = g.querySelector('[data-delivery-info]');
            if (info && info.textContent.trim()) labels.push(info.textContent.trim());
        });
        var txt = labels.filter(Boolean).join(' • ');
        document.querySelectorAll('[data-co-when-label]').forEach(function (el) {
            el.textContent = txt || 'انتخاب نشده';
        });
    }

    /* ---------- AJAX prices (endpoint قدیمی front.checkout.prices) ---------- */
    function refreshPrices(idGroup, cityId) {
        if (!priceAction) return;
        var params = new URLSearchParams();
        document.querySelectorAll('.carrier-select-btn:checked').forEach(function (r) {
            params.append('carriers[' + r.name + ']', r.value);
        });
        if (cityId) params.append('city_id', cityId);
        if (idGroup) params.append('idGroupSelect', idGroup);

        fetch(priceAction + '?' + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
        }).then(function (r) { return r.json(); }).then(function (d) {
            if (d.checkout_sidebar) {
                var sb = document.getElementById('checkout-sidebar');
                if (sb) sb.outerHTML = d.checkout_sidebar;
                var fp = document.getElementById('final-price');
                var mv = document.querySelector('.nxc-mbar .nxc-mbar-total');
                if (fp && mv) mv.innerHTML = fp.innerHTML;
            }
            if (d.carriers_container) {
                var cc = document.getElementById('checkout-carrier-container');
                if (cc) cc.outerHTML = d.carriers_container;
            }
            if (d.deliveryDateForOne) {
                /* فاز ۲۸۸ — deliveryDateForOne فقط مرسولهٔ تغییر‌یافته را برمی‌گرداند.
                   قبلاً placeholder قبل از AJAX حذف می‌شد و اگر پاسخ carriers_container
                   هم به هر دلیل جایش را نمی‌ساخت، holder ناموجود می‌شد و بازه‌های
                   ارسال هرگز درج نمی‌شدند (ریشهٔ «زمان ارسال نمایش داده نمی‌شود»).
                   حالا: پاسخ سروری carriers_container خودش بازه‌های روشِ انتخابی را
                   رندر می‌کند؛ اینجا فقط اگر پاسخ for-one محتوا داشت و holder به هر
                   دلیل نبود، دوباره ساخته و درج می‌شود. */
                var groupId = idGroup;

                if (groupId && String(d.deliveryDateForOne).indexOf('send-period-container-') !== -1) {
                    var holder = document.getElementById('send-period-container-' + groupId);

                    if (!holder) {
                        var shipBody = document.querySelector('[data-carrier-group="' + groupId + '"] .nxc-ship-body');

                        if (shipBody) {
                            holder = document.createElement('div');
                            holder.id = 'send-period-container-' + groupId;
                            holder.setAttribute('data-carrier-dates', groupId);
                            shipBody.appendChild(holder);
                        }
                    }

                    if (holder) {
                        holder.outerHTML = d.deliveryDateForOne;
                    }
                }
            }
            syncReady();
        }).catch(function () {
            toast('بروزرسانی قیمت‌ها ناموفق بود؛ دوباره تلاش کنید.');
        });
    }

    /* ---------- تغییر آدرس: فعال‌سازی واقعی + بروزرسانی قیمت ارسال ---------- */
    function onAddressChange(radio) {
        var card = radio.closest('[data-address-id]');
        var cityId = card ? card.getAttribute('data-city') : null;
        /* متن نوار آدرس انتخابی هم به‌روز شود (رفتار قدیمی روی کارت) */
        var bar = root.querySelector('[data-co-addr-text]');
        if (bar && card) {
            var t = card.getAttribute('data-co-addr');
            if (t) bar.textContent = t;
        }
        if (card && card.getAttribute('data-active-url')) {
            /* فعال‌سازی واقعی آدرس (GET front.addresses.active) سپس بروزرسانی قیمت ارسال */
            fetch(card.getAttribute('data-active-url'), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
            }).then(function (r) { return r.json(); }).then(function () {
                refreshPrices(null, cityId);
            }).catch(function () {
                refreshPrices(null, cityId);
            });
        } else {
            refreshPrices(null, cityId);
        }
    }

    /* ---------- رویدادهای تغییر رادیوها (delegation — بعد از replaceWith هم زنده است) ---------- */
    document.addEventListener('change', function (e) {
        var r = e.target;
        if (!r || r.type !== 'radio') return;

        if (r.classList.contains('carrier-select-btn')) {
            document.querySelectorAll('input[name="' + r.name + '"]').forEach(function (x) {
                var lb = x.closest('label');
                if (lb) lb.classList.toggle('on', x.checked);
            });
            /* فاز ۲۸۸ — placeholder قبلی حذف نمی‌شود؛ پاسخ carriers_container خودش
               بازه‌های روشِ تازه را رندر می‌کند و حذفِ دستی، holder را برای درجِ
               deliveryDateForOne ناپدید می‌کرد. */
            refreshPrices(r.getAttribute('data-group-id'), null);
            return;
        }

        if (r.classList.contains('delivery-Date')) {
            document.querySelectorAll('input[name="' + r.name + '"]').forEach(function (x) {
                var lb = x.closest('label');
                if (lb) lb.classList.toggle('on', x.checked);
            });
            syncWhen();
            return;
        }

        if (r.name === 'address') {
            onAddressChange(r);
            return;
        }

        if (r.name === 'gateway') {
            document.querySelectorAll('input[name="gateway"]').forEach(function (x) {
                var lb = x.closest('label');
                if (lb) lb.classList.toggle('on', x.checked);
            });
            var lbl = root.querySelector('[data-co-pay-label]');
            var name = (r.id === 'wallet') ? 'کیف پول' : (r.closest('label') ? (r.closest('label').querySelector('b') || {}).textContent : '');
            if (lbl && name) lbl.textContent = name.trim();
        }
    });

    /* ---------- fallback تصویر فروشنده (رفتار قدیمی data-snr-fallback) ---------- */
    document.addEventListener('error', function (e) {
        var img = e.target;
        if (img && img.tagName === 'IMG' && img.hasAttribute('data-snr-fallback')) {
            img.src = img.getAttribute('data-snr-fallback');
            img.removeAttribute('data-snr-fallback');
        }
    }, true);

    /* ---------- کد تخفیف (POST/DELETE واقعی front.discount) ---------- */
    var dBox = document.getElementById('discount-inline-box');
    if (dBox) {
        var dInput = document.getElementById('discount-inline-code');
        var dMsg = document.getElementById('discount-inline-msg');

        function showMsg(text, isErr) {
            if (!dMsg) return;
            dMsg.hidden = false;
            dMsg.classList.toggle('err', !!isErr);
            var sp = dMsg.querySelector('span');
            if (sp) sp.textContent = text;
        }

        var dSubmit = document.getElementById('discount-inline-submit');
        if (dSubmit) {
            dSubmit.addEventListener('click', function () {
                var code = dInput ? dInput.value.trim() : '';
                if (!code) { showMsg('کد تخفیف را وارد کنید.', true); return; }
                dSubmit.disabled = true;
                fetch(dBox.getAttribute('data-store-url'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ code: code })
                }).then(function (r) {
                    return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, data: j }; });
                }).then(function (res) {
                    if (res.ok) {
                        window.location.reload();
                        return;
                    }
                    var msg = (res.data && res.data.errors && res.data.errors.code) ? res.data.errors.code[0] : 'کد تخفیف معتبر نیست.';
                    showMsg(msg, true);
                    dSubmit.disabled = false;
                }).catch(function () {
                    showMsg('ارتباط با سرور برقرار نشد.', true);
                    dSubmit.disabled = false;
                });
            });
            if (dInput) dInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); dSubmit.click(); }
            });
        }

        var dRemove = document.getElementById('discount-inline-remove');
        if (dRemove) {
            dRemove.addEventListener('click', function () {
                var url = dBox.getAttribute('data-remove-url');
                if (!url) return;
                dRemove.disabled = true;
                fetch(url, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                }).then(function () {
                    window.location.reload();
                }).catch(function () {
                    window.location.reload();
                });
            });
        }
    }

    /* ---------- نمایش/پنهان‌سازی فهرست آدرس‌ها (رفتار قدیمی data-co-addr-toggle در theme.js) ---------- */
    document.addEventListener('click', function (e) {
        if (e.target.closest('[data-co-addr-toggle]')) {
            e.preventDefault();
            var picker = root.querySelector('[data-co-addr-picker]');
            if (picker) picker.hidden = !picker.hidden;
        }
    });

    /* ---------- مودال ثبت / ویرایش آدرس ---------- */
    /* فاز ۱۷ — تطبیق نام فارسی استان/شهرِ برگشتی از reverse geocoding نشان
       با optionهای selectهای فرم آدرس (ریشهٔ «با انتخاب لوکیشن، استان و شهر
       خودکار انتخاب نمی‌شود»). نرمال‌سازی: نیم‌فاصله، ي/ی، ك/ک، حذف واژهٔ «استان». */
    function nxNormFa(str) {
        if (!str) return '';
        return String(str)
            .replace(/\u200c/g, ' ')
            .replace(/ي/g, 'ی')
            .replace(/ك/g, 'ک')
            .replace(/استان\s*/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }
    function nxMatchSelectByText(select, name) {
        if (!select || !name) return false;
        var norm = nxNormFa(name);
        if (!norm) return false;
        var opts = Array.prototype.slice.call(select.options).filter(function (o) { return o.value !== ''; });
        var i, t;
        /* تطابق دقیق */
        for (i = 0; i < opts.length; i++) {
            if (nxNormFa(opts[i].textContent) === norm) { select.value = opts[i].value; return true; }
        }
        /* تطابق حاوی (دوطرفه) */
        for (i = 0; i < opts.length; i++) {
            t = nxNormFa(opts[i].textContent);
            if (t && (t.indexOf(norm) > -1 || norm.indexOf(t) > -1)) { select.value = opts[i].value; return true; }
        }
        return false;
    }
    /* فال‌بک: اگر استان برگشتی با هیچ استانی تطابق نداشت ولی شهر شناخته شد،
       از نگاشت استان→شهرهای واقعی (NX_CITIES) استانِ همان شهر را پیدا و انتخاب می‌کند */
    function nxMatchCityAnywhere(cityName) {
        var map = window.NX_CITIES || {};
        var norm = nxNormFa(cityName);
        if (!norm) return false;
        for (var pid in map) {
            if (!Object.prototype.hasOwnProperty.call(map, pid)) continue;
            var list = map[pid] || [];
            for (var i = 0; i < list.length; i++) {
                var cn = nxNormFa(list[i].name);
                if (cn && (cn === norm || cn.indexOf(norm) > -1 || norm.indexOf(cn) > -1)) {
                    var provSel = document.getElementById('province');
                    if (!provSel) return false;
                    provSel.value = pid;
                    provSel.dispatchEvent(new Event('change', { bubbles: true }));
                    var citySel = document.getElementById('city');
                    if (citySel) citySel.value = list[i].id;
                    return true;
                }
            }
        }
        return false;
    }

    var addrModal = document.getElementById('add-edit-address-modal');
    if (addrModal) {
        var paneMap = document.getElementById('showMap');
        var paneForm = document.getElementById('more-information');
        var addrForm = document.getElementById('add-update-address-form');
        var storeUrl = addrModal.getAttribute('data-store-url');

        function openAddrModal() {
            addrModal.hidden = false;
            document.body.style.overflow = 'hidden';
            initCheckoutNeshan();
            initCheckoutSearch();
        }
        function closeAddrModal() {
            addrModal.hidden = true;
            document.body.style.overflow = '';
            /* بازنشانی اکشن فرم به store (رفع خطای ۴۰۵ — رفتار قدیمی data-store-url) */
            if (addrForm) addrForm.setAttribute('action', storeUrl);
        }
        function showPane(map) {
            if (paneMap) paneMap.hidden = !map;
            if (paneForm) paneForm.hidden = map;
        }

        /* فاز ۲۷۰ — Neshan map برای checkout */
        var vitCheckoutMap = null;
        var vitCheckoutMarker = null;
        var vitPush = null; /* فاز ۱۷ — push در اِسکوپ onload تعریف می‌شود؛ برای استفاده در جستجو hoisted شد */
        function initCheckoutNeshan() {
            if (vitCheckoutMap) { setTimeout(function(){ vitCheckoutMap.invalidateSize(); }, 100); return; }
            var key = window.NESHAN_WEB_KEY || '';
            if (!key || key.indexOf('YOUR_API') > -1) return;
            var canvas = document.getElementById('map-element');
            if (!canvas) return;
            if (!document.getElementById('neshan-leaflet-css')) {
                var css = document.createElement('link');
                css.id = 'neshan-leaflet-css'; css.rel = 'stylesheet';
                css.href = 'https://static.neshan.org/sdk/leaflet/1.4.0/leaflet.css';
                document.head.appendChild(css);
            }
            var s = document.createElement('script');
            s.src = 'https://static.neshan.org/sdk/leaflet/1.4.0/leaflet.js';
            s.onload = function () {
                try {
                    vitCheckoutMap = new L.Map(canvas, {
                        key: key,
                        maptype: 'dreamy',
                        poi: true,
                        traffic: false,
                        center: [35.6997, 51.338], zoom: 15
                    });
                    setTimeout(function () {
                        vitCheckoutMarker = L.marker([35.6997, 51.338], { draggable: true }).addTo(vitCheckoutMap);
                        /* userPick: فقط با انتخاب واقعی کاربر (کلیک/درگ/نتیجهٔ جستجو)
                           استان/شهر خودکار پر می‌شود؛ موقعیت مرکزیِ پیش‌فرض لود نقشه
                           هرگز مقدار استان/شهر را بازنویسی نمی‌کند */
                        function push(lat, lng, userPick) {
                            var latEl = document.getElementById('map-coords-lat');
                            var lngEl = document.getElementById('map-coords-lng');
                            if (latEl) latEl.textContent = lat.toFixed(5);
                            if (lngEl) lngEl.textContent = lng.toFixed(5);
                            var latInput = document.getElementById('lat');
                            var lngInput = document.getElementById('lng');
                            if (latInput) latInput.value = lat;
                            if (lngInput) lngInput.value = lng;
                            var sKey = window.NESHAN_SERVICE_KEY || '';
                            if (!sKey) return;
                            fetch('https://api.neshan.org/v5/reverse?lat=' + lat + '&lng=' + lng, { headers: { 'Api-Key': sKey } })
                                .then(function (r) { return r.json(); })
                                .then(function (d) {
                                    if (!d) return;
                                    if (d.formatted_address) {
                                        var addr = document.getElementById('address');
                                        if (addr && (userPick || !addr.value || addr.value.trim() === '')) {
                                            addr.value = d.formatted_address;
                                        }
                                    }
                                    /* فاز ۱۷ — انتخاب خودکار استان و شهر بر اساس لوکیشن انتخابی */
                                    if (!userPick) return;
                                    var provSel = document.getElementById('province');
                                    var provName = d.province || d.state || '';
                                    var cityName = d.city || d.town || '';
                                    if (provSel && provName && nxMatchSelectByText(provSel, provName)) {
                                        /* تغییر استان، شهرها را با رویداد change (fillCities) پر می‌کند */
                                        if (cityName) {
                                            setTimeout(function () {
                                                var citySel = document.getElementById('city');
                                                if (citySel && !nxMatchSelectByText(citySel, cityName)) {
                                                    /* شهر برگشتی با لیست شهرهای استان مطابق نبود — فال‌بک نگاشت کامل */
                                                    nxMatchCityAnywhere(cityName);
                                                }
                                            }, 80);
                                        }
                                    } else if (cityName) {
                                        nxMatchCityAnywhere(cityName);
                                    }
                                }).catch(function () {});
                        }
                        push(35.6997, 51.338, false);
                        vitCheckoutMarker.on('dragend', function () { var p = vitCheckoutMarker.getLatLng(); push(p.lat, p.lng, true); });
                        vitCheckoutMap.on('click', function (e) { vitCheckoutMarker.setLatLng(e.latlng); push(e.latlng.lat, e.latlng.lng, true); });
                        vitPush = push;
                    }, 350);
                } catch (e) { /* fallback */ }
            };
            if (!window.L || !window.L.Map) { document.head.appendChild(s); }
            else { s.onload(); }
        }

        /* فاز ۱۷ — جستجوی آدرس روی نقشهٔ چک‌اوت (جعبهٔ جستجوی مارک‌آپ نقشه که
           بعد از بازنویسی اسکریپت بی‌واسطه مانده بود) — API v1 نشان */
        var searchTimer = null;
        function initCheckoutSearch() {
            var input = document.getElementById('search');
            var box = document.querySelector('#showMap .search-results');
            if (!input || !box || input.__nxBound) return;
            input.__nxBound = true;

            function renderResults(items) {
                box.innerHTML = '';
                if (!items.length) { box.hidden = true; return; }
                items.slice(0, 5).forEach(function (item) {
                    var loc = (item.location || {});
                    var div = document.createElement('button');
                    div.type = 'button';
                    div.className = 'nx-search-item';
                    div.innerHTML = '<b>' + (item.title || '') + '</b>' +
                        ((item.address || '') ? '<span>' + item.address + '</span>' : '');
                    div.addEventListener('click', function () {
                        var lat = parseFloat(loc.y), lng = parseFloat(loc.x);
                        if (isNaN(lat) || isNaN(lng)) return;
                        if (vitCheckoutMap && vitCheckoutMarker) {
                            vitCheckoutMap.setView([lat, lng], 16);
                            vitCheckoutMarker.setLatLng([lat, lng]);
                        }
                        if (vitPush) {
                            vitPush(lat, lng, true);
                        } else {
                            /* نقشه هنوز آماده نیست — مختصات حداقل در فرم ثبت شود */
                            var li = document.getElementById('lat'); var gi = document.getElementById('lng');
                            if (li) li.value = lat; if (gi) gi.value = lng;
                        }
                        box.hidden = true;
                    });
                    box.appendChild(div);
                });
                box.hidden = false;
            }

            input.addEventListener('input', function () {
                clearTimeout(searchTimer);
                var term = input.value.trim();
                if (term.length < 3) { box.hidden = true; return; }
                searchTimer = setTimeout(function () {
                    var sKey = window.NESHAN_SERVICE_KEY || '';
                    if (!sKey) return;
                    var c = vitCheckoutMap ? vitCheckoutMap.getCenter() : null;
                    var lat = c ? c.lat : 35.6997, lng = c ? c.lng : 51.338;
                    fetch('https://api.neshan.org/v1/search?term=' + encodeURIComponent(term) + '&lat=' + lat + '&lng=' + lng,
                        { headers: { 'Api-Key': sKey } })
                        .then(function (r) { return r.json(); })
                        .then(function (d) { renderResults((d && d.items) || []); })
                        .catch(function () { box.hidden = true; });
                }, 550);
            });

            var clearBtn = document.getElementById('search-clear');
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    box.hidden = true;
                    input.focus();
                });
            }
        }

        function fillCities(provinceId, selectedId) {
            var citySel = document.getElementById('city');
            if (!citySel) return;
            citySel.innerHTML = '<option value="" selected="selected">شهر مورد نظر خود را انتخاب کنید</option>';
            var list = (window.NX_CITIES || {})[provinceId] || [];
            list.forEach(function (c) {
                var opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.name;
                if (selectedId && String(c.id) === String(selectedId)) opt.selected = true;
                citySel.appendChild(opt);
            });
        }

        var provinceSel = document.getElementById('province');
        if (provinceSel) {
            provinceSel.addEventListener('change', function () { fillCities(provinceSel.value, null); });
        }

        /* باز کردن مودال: آدرس جدید */
        document.addEventListener('click', function (e) {
            var newBtn = e.target.closest('[data-address-new]');
            if (newBtn) {
                if (addrForm) addrForm.reset();
                if (provinceSel) { provinceSel.value = ''; fillCities('', null); }
                showPane(true);
                openAddrModal();
                return;
            }
            /* ویرایش آدرس — واکشی واقعی از front.addresses.show */
            var editBtn = e.target.closest('.edit-address-link');
            if (editBtn) {
                var url = editBtn.getAttribute('data-url');
                if (!url) return;
                fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF }
                }).then(function (r) { return r.json(); }).then(function (d) {
                    var a = d.address || {};
                    var set = function (id, val) { var el = document.getElementById(id); if (el) el.value = val == null ? '' : val; };
                    set('address', a.address); set('lat', a.lat); set('lng', a.lng);
                    set('buildingNumber', a.buildingNumber); set('unit', a.unit);
                    set('postalCode', a.postal_code); set('name', a.fullname); set('phone-number', a.mobile);
                    if (provinceSel) { provinceSel.value = a.province_id || ''; fillCities(a.province_id, a.city_id); }
                    if (addrForm && editBtn.getAttribute('data-UpdateUrl')) addrForm.setAttribute('action', editBtn.getAttribute('data-UpdateUrl'));
                    showPane(false);
                    openAddrModal();
                }).catch(function () {
                    toast('دریافت اطلاعات آدرس ناموفق بود.');
                });
                return;
            }
            /* رفت‌وبرگشت مراحل مودال */
            if (e.target.closest('#next-add-address-btn')) { showPane(false); return; }
            if (e.target.closest('#back-to-map')) { showPane(true); return; }
            if (e.target.closest('[data-addr-modal-close]')) { closeAddrModal(); return; }
            if (e.target === addrModal) closeAddrModal();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !addrModal.hidden) closeAddrModal();
        });

        /* ثبت آدرس (store/update واقعی) — پاسخ {action:'store'|'update'} */
        if (addrForm) {
            addrForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var fd = new FormData(addrForm);
                fetch(addrForm.getAttribute('action'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd
                }).then(function (r) {
                    return r.json().catch(function () { return {}; }).then(function (j) { return { ok: r.ok, data: j }; });
                }).then(function (res) {
                    if (res.ok) {
                        toast('آدرس با موفقیت ثبت شد.');
                        window.location.reload();
                        return;
                    }
                    var msg = (res.data && res.data.errors) ? Object.values(res.data.errors)[0][0] : 'ثبت آدرس ناموفق بود؛ فیلدهای ستاره‌دار را کامل کنید.';
                    toast(msg);
                }).catch(function () {
                    toast('ارتباط با سرور برقرار نشد.');
                });
            });
        }
    }
})();
        </script>
    @endpush

    @push('styles')
        {{-- فاز ۲۳۸ — پل Bootstrap برای مودال‌ها و فرم‌های پکیج‌های اقساطی/اعتباری.
             این فایل بعد از CSS خود پکیج‌ها (@push داخل هوک‌ها) در استک می‌نشیند
             تا در صورت تداخل، نسخهٔ تم برنده شود. --}}
        <link rel="stylesheet" href="{{ theme_asset('css/checkout-bridge.min.css') }}?v={{ config('front.version') }}">
    @endpush
@endsection
