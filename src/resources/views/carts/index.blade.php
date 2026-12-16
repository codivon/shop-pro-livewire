@extends('front::layouts.master')

@section('content')
    {{-- ============================================================
         سبد خرید — مارک‌آپ قالب NEXSU (cart.html)
         ساختار: nx-crumbs → nx-co-steps → .nx-cart-grid (کارت مرسوله‌ها + خلاصهٔ سفارش)
         منطق قدیمی حفظ شده: فرم PUT سبد (product-{pivotId})، حذف DELETE،
         رندر مجدد AJAX ناحیهٔ سبد + سایدبار، نوار خرید موبایل و مودال حذف.
    ============================================================ --}}
    <div class="nxc-cartpage" data-nomnav>
        {{-- data-nomnav: صفحهٔ سبد مطابق cart.html قالب، ناوبری موبایل را نمی‌گیرد (نوار چسبان سبد جای آن را می‌گیرد) --}}

        @php $vitCrumbs = [['t' => 'سبد خرید', 'u' => null]]; @endphp
        @include('front::partials.nexus-breadcrumbs')

        <section class="nx-section" style="padding-top:10px;padding-bottom:34px">
            <div class="nx-container">

                {{-- مراحل خرید (زبان nx قالب) --}}
                <div class="nx-co-steps" aria-label="مراحل خرید">
                    <div class="nx-step is-active">
                        <span class="nx-step-dot nx-num">{{ nexus_fa_num(1) }}</span>
                        <b>سبد خرید</b>
                    </div>
                    <span class="nx-step-line"></span>
                    <div class="nx-step">
                        <span class="nx-step-dot nx-num">{{ nexus_fa_num(2) }}</span>
                        <b>اطلاعات ارسال</b>
                    </div>
                    <span class="nx-step-line"></span>
                    <div class="nx-step">
                        <span class="nx-step-dot nx-num">{{ nexus_fa_num(3) }}</span>
                        <b>پرداخت</b>
                    </div>
                </div>

                {{-- ناحیهٔ اصلی سبد — یا آیتم‌ها یا حالت خالی (برای رندر مجدد AJAX) --}}
                @if($cart && $cart->products()->count())
                    @include('front::carts.partials.cart-page-area', ['cart' => $cart])
                @else
                    @include('front::carts.partials.cart-empty-area')
                @endif

            </div>
        </section>
    </div>

    {{-- نوار خرید موبایل (sticky cart bar) — فقط وقتی سبد کالا دارد --}}
    @if($cart && $cart->products()->count())
        <div class="nxc-mbar" data-cartbar>
            <div class="nxc-mbar-sum">
                <span class="nxc-mbar-label">مبلغ قابل پرداخت</span>
                <span class="nxc-mbar-total" data-cartbar-total>{{ nexus_fa_num(number_format($finalPrice ?? $cart->finalPrice())) }} <small class="nxc-unit">تومان</small></span>
            </div>
            <a href="{{ route('front.checkout') }}" class="nx-btn nx-btn--primary"><svg width="16" height="16"><use href="#i-check"/></svg> ادامه فرایند خرید</a>
        </div>
    @endif

    {{-- مودال تأیید حذف محصول از سبد — پوستهٔ مودال nx (کنترل با اتریبیوت hidden طبق اسکریپت) --}}
    <div class="nxc-modal" id="delete-modal" hidden>
        <div class="nxc-modal-panel" style="width:min(420px,100%)" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
            <div class="nxc-modal-head">
                <b class="nxc-modal-title" id="delete-modal-title"><svg width="15" height="15" style="color:var(--red)"><use href="#i-trash"/></svg> حذف محصول</b>
                <button type="button" class="nxc-modal-x" data-cart-modal-close aria-label="بستن"><svg width="14" height="14"><use href="#i-x"/></svg></button>
            </div>
            <div class="nxc-modal-body">
                <p style="font-size:12.5px;color:var(--text-2);line-height:2.1;margin-bottom:14px">آیا تمایل به حذف این محصول از سبدخرید دارید؟</p>
                <form id="delete-form" action="#" method="POST" class="nxc-modal-actions" data-cart-delete-form>
                    @csrf
                    @method('delete')
                    <button type="submit" class="nx-btn nx-btn--danger">بله حذف شود</button>
                    <button type="button" class="nx-btn nx-btn--ghost" data-cart-modal-close>لغو</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- اسکریپت‌های صفحات قدیمی (pages/carts/cart.js و pages/cart.js) حذف شده‌اند؛
         همین منطق (PUT سبد / DELETE آیتم / رندر مجدد AJAX) اینجا با اسکریپت داخلی ادامه می‌یابد.
         سلکتورهای ظاهری با مارک‌آپ nx هماهنگ شده‌اند (.nxc-cartline/.nx-qty/.nxc-mbar/...) --}}
    <script>
/* NEXUS — منطق سبد خرید (جایگزین js/pages/carts/cart.js + js/pages/cart.js حذف‌شده)
   قراردادهای قدیمی حفظ شده:
   • PUT  {{ route('front.cart') }}  با فیلدهای product-{pivotId}
   • DELETE  route('front.cart.destroy', id)
   • پاسخ ای‌جکسی: {status, cart_count, area, sidebar, cart} — ناحیهٔ سبد + سایدبار رندر مجدد می‌شوند */
(function () {
    'use strict';

    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function toast(msg) {
        if (window.nxToast) window.nxToast(msg);
    }

    function fa(n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; }); }

    /* ---- به‌روزرسانی شمارندهٔ سبد در هدر (بج nx هدر قالب) ---- */
    function syncCounters(count) {
        document.querySelectorAll('[data-cart-count]').forEach(function (el) {
            el.setAttribute('data-cart-count', count);
        });
        document.querySelectorAll('.nx-dot-badge[data-cart-count]').forEach(function (el) {
            el.textContent = fa(count);
            el.style.display = count > 0 ? '' : 'none';
        });
    }

    /* ---- اعمال پاسخ مشترک ای‌جکسی سبد (area / sidebar / cart_count / final_total) ---- */
    function applyPayload(payload) {
        if (typeof payload.cart_count !== 'undefined') syncCounters(parseInt(payload.cart_count, 10) || 0);
        if (payload.area) {
            var area = document.getElementById('cart-main-area');
            if (area) { area.outerHTML = payload.area; bindSteppers(); }
        }
        if (payload.sidebar) {
            var sb = document.getElementById('checkout-sidebar');
            if (sb) sb.outerHTML = payload.sidebar;
        }
        /* فاز ۲۳۵ — مبلغ نهایی نوار خرید موبایل هم لحظه‌ای به‌روز می‌شود */
        if (typeof payload.final_total !== 'undefined') {
            document.querySelectorAll('[data-cartbar-total]').forEach(function (el) {
                el.innerHTML = fa(String(parseInt(payload.final_total, 10) || 0).replace(/\B(?=(\d{3})+(?!\d))/g, '٬')) + ' <small class="nxc-unit">تومان</small>';
            });
        }
        /* نوار موبایل: بعد از خالی شدن سبد حذف شود */
        var bar = document.querySelector('.nxc-mbar[data-cartbar]');
        if (bar && (!payload.cart_count || parseInt(payload.cart_count, 10) === 0)) bar.remove();
    }

    function request(method, url, body, onDone) {
        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': CSRF,
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: body ? JSON.stringify(body) : undefined
        }).then(function (r) {
            return r.json().catch(function () { return { status: 'error' }; }).then(function (j) { return { ok: r.ok, data: j }; });
        }).then(function (res) {
            if (!res.ok) {
                var errs = (res.data && (res.data.errors || (res.data.errors && res.data.errors.length) ? res.data.errors : null)) || (res.data && res.data.message) || 'خطایی رخ داد؛ دوباره تلاش کنید.';
                toast(Array.isArray(errs) ? errs.join(' ') : String(errs));
                if (res.data) applyPayload(res.data);
                return;
            }
            if (res.data) {
                applyPayload(res.data);
                /* فاز ۲۳۹ — سرور برای clamp موجودی (مثلاً درخواست بیشتر از انبار)
                   پاسخ success با errors می‌فرستد؛ بدون این، پیام هرگز دیده نمی‌شد */
                var okErrs = res.data.errors;
                if (okErrs) {
                    var okMsg = Array.isArray(okErrs) ? okErrs.join(' ') : String(okErrs);
                    if (okMsg.trim()) toast(okMsg);
                }
            }
            if (onDone) onDone(res.data);
        }).catch(function () {
            toast('ارتباط با سرور برقرار نشد؛ اتصال اینترنت را بررسی کنید.');
        });
    }

    /* ---- رندر مجدد کامل سبد (PUT) با فیلدهای واقعی product-{pivotId} ---- */
    function updateCart(extraQty) {
        var form = document.getElementById('cart-update-form');
        if (!form) return;
        var fd = new FormData(form);
        var body = {};
        fd.forEach(function (v, k) { body[k] = v; });
        if (extraQty) Object.assign(body, extraQty);
        request('PUT', form.getAttribute('action') || '{{ route('front.cart') }}', body);
    }

    /* ---- استپر واقعی تعداد: مین/ماکس واقعی قیمت + PUT خودکار با تاخیر ----
       فاز ۲۳۵ — تغییرات لحظه‌ای: قیمت خط و جمع کل «همان لحظه» به‌صورت
       optimistic به‌روز می‌شود و درخواست واقعی با تاخیر کوتاه می‌رود. */
    var qtyTimer = null;
    function bindSteppers() {
        document.querySelectorAll('.nxc-cartline[data-pivot-id] .nx-qty').forEach(function (q) {
            var line = q.closest('.nxc-cartline');
            var input = line.querySelector('input[name^="product-"]');
            if (!input) return;
            var min = parseInt(input.getAttribute('min') || '1', 10) || 1;
            var max = parseInt(input.getAttribute('max') || '99', 10) || 99;
            var v = q.querySelector('.qv');
            var lineTotal = line.querySelector('[data-line-total]');

            function render() {
                if (v) v.textContent = fa(parseInt(input.value, 10) || min);
            }

            /* به‌روزرسانی optimistic قیمت خط — قبل از رسیدن پاسخ سرور */
            function optimistic() {
                if (!lineTotal) return;
                var unit = parseFloat(lineTotal.getAttribute('data-unit')) || 0;
                var qty = parseInt(input.value, 10) || min;
                lineTotal.innerHTML = fa(String(Math.round(unit * qty)).replace(/\B(?=(\d{3})+(?!\d))/g, '٬')) + ' <small class="nxc-unit">تومان</small>';
            }

            q.querySelectorAll('[data-d]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    setTimeout(function () {
                        var cur = parseInt(input.value, 10) || min;
                        var delta = parseInt(btn.getAttribute('data-d'), 10) || 0;
                        var next = Math.min(max, Math.max(min, cur + delta));
                        if (next === cur) {
                            render();
                            /* فاز ۲۳۹ — clamp بدون پیام = «دکمه کار نمی‌کند»؛
                               الان کاربر می‌فهمد چرا تعداد عوض نشد */
                            if (delta > 0) {
                                toast('موجودی این کالا تنها ' + fa(String(max)) + ' عدد است؛ بیشتر از این نمی‌توانید سفارش دهید.');
                            } else {
                                toast('کمترین تعداد سفارش ' + fa(String(min)) + ' عدد است؛ برای حذف کالا از دکمهٔ «حذف» استفاده کنید.');
                            }
                            return;
                        }
                        input.value = next;
                        render();
                        optimistic();
                        clearTimeout(qtyTimer);
                        qtyTimer = setTimeout(function () { updateCart(); }, 400);
                    }, 0);
                });
            });
            render();
        });
    }

    /* ---- مودال حذف + DELETE واقعی آیتم (route قدیمی front.cart.destroy) ---- */
    var deleteModal = document.getElementById('delete-modal');
    var deleteForm = document.getElementById('delete-form');

    function openDelete(actionUrl) {
        if (!deleteModal || !deleteForm) return;
        deleteForm.setAttribute('action', actionUrl);
        deleteModal.hidden = false;
        document.body.style.overflow = 'hidden';
    }
    function closeDelete() {
        if (!deleteModal) return;
        deleteModal.hidden = true;
        document.body.style.overflow = '';
    }

    document.addEventListener('click', function (e) {
        var rm = e.target.closest('.nxc-remove');
        if (rm) { e.preventDefault(); openDelete(rm.getAttribute('data-action')); return; }
        if (e.target.closest('[data-cart-modal-close]')) { e.preventDefault(); closeDelete(); return; }
        if (deleteModal && e.target === deleteModal) { closeDelete(); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeDelete();
    });

    if (deleteForm) {
        deleteForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var action = deleteForm.getAttribute('action');
            closeDelete();
            /* DELETE با هدر CSRF — پاسخ همان payload مشترک سبد است */
            fetch(action, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).then(function (r) { return r.json(); }).then(function (data) {
                applyPayload(data);
                toast('محصول از سبد خرید حذف شد.');
            }).catch(function () {
                window.location.href = '{{ route('front.cart') }}';
            });
        });
    }

    /* ---- دکمهٔ «بروزرسانی سبد خرید» (رفتار قدیمی #update-cart) — delegation تا بعد از رندر مجدد هم زنده بماند ---- */
    document.addEventListener('click', function (e) {
        if (e.target.closest('#update-cart')) {
            e.preventDefault();
            updateCart();
        }
    });

    /* ---- فاز ۲۳۵ — کد تخفیف از صفحهٔ سبد حذف شد؛ فرم و هندلر آن لازم نیست ---- */

    bindSteppers();
})();
    </script>
@endpush
