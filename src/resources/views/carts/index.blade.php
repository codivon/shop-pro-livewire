@extends('front::layouts.master')

@section('content')
    {{-- ============================================================
         سبد خرید — مارک‌آپ قالب ویترین (cart.html)
         ساختار: crumb → .steps → .cart-layout (کارت مرسوله‌ها + summary-box)
         منطق قدیمی حفظ شده: فرم PUT سبد (product-{pivotId})، حذف DELETE،
         کد تخفیف POST/DELETE و رندر مجدد AJAX ناحیهٔ سبد + سایدبار.
    ============================================================ --}}
    <main class="main-content" data-nomnav>
        {{-- data-nomnav: صفحهٔ سبد مطابق cart.html قالب، ناوبری موبایل را نمی‌گیرد (نوار چسبان سبد جای آن را می‌گیرد) --}}

        <div class="wrap-w">
            <nav class="crumb" aria-label="مسیر صفحه">
                <a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span>
                <span class="here">سبد خرید</span>
            </nav>
        </div>

        {{-- مراحل خرید --}}
        <section class="sec">
            <div class="wrap">
                <div class="steps">
                    <div class="stp cur"><span class="dot">۱</span><span class="sl">سبد خرید</span></div>
                    <span class="bar"></span>
                    <div class="stp"><span class="dot">۲</span><span class="sl">اطلاعات ارسال</span></div>
                    <span class="bar"></span>
                    <div class="stp"><span class="dot">۳</span><span class="sl">پرداخت</span></div>
                </div>
            </div>
        </section>

        {{-- ناحیهٔ اصلی سبد — یا آیتم‌ها یا حالت خالی (برای رندر مجدد AJAX) --}}
        <section class="sec">
            <div class="wrap">
                @if($cart && $cart->products()->count())
                    @include('front::carts.partials.cart-page-area', ['cart' => $cart])
                @else
                    @include('front::carts.partials.cart-empty-area')
                @endif
            </div>
        </section>
    </main>

    {{-- نوار خرید موبایل (sticky cart bar) — فقط وقتی سبد کالا دارد --}}
    @if($cart && $cart->products()->count())
        <div class="m-cartbar" data-cartbar>
            <div class="mc">
                <div class="k">مبلغ قابل پرداخت</div>
                <div class="v" data-cartbar-total>{{ vitrin_fa_num(number_format($finalPrice ?? $cart->finalPrice())) }} <small class="fs10 fw7 sub">تومان</small></div>
            </div>
            <a href="{{ route('front.checkout') }}" class="btn btn-red"><svg class="ic ic16"><use href="#i-check"/></svg> ادامه فرایند خرید</a>
        </div>
    @endif

    {{-- مودال تأیید حذف محصول از سبد — پوستهٔ مودال قالب (.rv-ov / .rv-modal) --}}
    <div class="rv-ov" id="delete-modal" hidden>
        <div class="rv-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
            <div class="rv-head">
                <b class="rv-title" id="delete-modal-title"><svg class="ic ic16 red"><use href="#i-trash"/></svg> حذف محصول</b>
                <button type="button" class="rv-x" data-cart-modal-close aria-label="بستن"><svg class="ic ic14"><use href="#i-x"/></svg></button>
            </div>
            <div class="rv-body">
                <p class="fs12 sub" style="line-height:2.1">آیا تمایل به حذف این محصول از سبدخرید دارید؟</p>
                <form id="delete-form" action="#" method="POST" class="row g8" data-cart-delete-form>
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-red grow">بله حذف شود</button>
                    <button type="button" class="btn btn-ghost grow" data-cart-modal-close>لغو</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- اسکریپت‌های صفحات قدیمی (pages/carts/cart.js و pages/cart.js) حذف شده‌اند؛
         همین منطق (PUT سبد / DELETE آیتم / رندر مجدد AJAX) اینجا با اسکریپت داخلی ادامه می‌یابد --}}
    <script>
/* VITRIN — منطق سبد خرید (جایگزین js/pages/carts/cart.js + js/pages/cart.js حذف‌شده)
   قراردادهای قدیمی حفظ شده:
   • PUT  {{ route('front.cart') }}  با فیلدهای product-{pivotId}
   • DELETE  route('front.cart.destroy', id)
   • پاسخ ای‌جکسی: {status, cart_count, area, sidebar, cart} — ناحیهٔ سبد + سایدبار رندر مجدد می‌شوند */
(function () {
    'use strict';

    var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    function toast(msg) {
        if (window.vitrinToast) window.vitrinToast(msg);
    }

    function fa(n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; }); }

    /* ---- به‌روزرسانی شمارندهٔ سبد در هدر / ناوبری موبایل ---- */
    function syncCounters(count) {
        document.querySelectorAll('.hcart .cnt').forEach(function (el) {
            el.textContent = fa(count);
            el.style.display = count > 0 ? '' : 'none';
        });
        document.querySelectorAll('.m-nav .m-fablink .cnt').forEach(function (el) {
            el.textContent = fa(count);
        });
        document.querySelectorAll('[data-cart-count]').forEach(function (el) {
            el.setAttribute('data-cart-count', count);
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
                el.innerHTML = fa(String(parseInt(payload.final_total, 10) || 0).replace(/\B(?=(\d{3})+(?!\d))/g, '٬')) + ' <small class="fs10 fw7 sub">تومان</small>';
            });
        }
        /* نوار موبایل: بعد از خالی شدن سبد حذف شود */
        var bar = document.querySelector('.m-cartbar');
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
        document.querySelectorAll('.cartline[data-pivot-id] .qty').forEach(function (q) {
            var line = q.closest('.cartline');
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
                lineTotal.innerHTML = fa(String(Math.round(unit * qty)).replace(/\B(?=(\d{3})+(?!\d))/g, '٬')) + ' <small class="fs10 sub fw7">تومان</small>';
            }

            q.querySelectorAll('[data-d]').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    /* اجرای واقعی بعد از هندلر نمایشی theme.js (setTimeout آخر اجرا می‌شود) */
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
        var rm = e.target.closest('.remove-card');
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
