@extends('front::user.layouts.master')

@section('pf-title', 'علاقه‌مندی‌های من')

@section('panel')

    {{-- لیست علاقه‌مندی‌ها — گرید کارت محصول زبان قالب NEXSU
         + منطق قدیمی: دکمهٔ حذف .favorite-remove-btn با data-action (route DELETE
         قدیمی) → مودال favorite-delete-modal (همان هوک favorites/index.js قدیمی) --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-heart"/></svg></span> علاقه‌مندی‌های من</h1>
            <p class="nx-page-sub">{{ nexus_fa_num($favorites->total()) }} کالای نشان‌شده — قیمت‌ها به‌روزرسانی شده‌اند</p>
        </div>
    </div>

    @if($favorites->count())
        {{-- فاز ۱۳ — کارت‌ها همه هم‌اندازه (سلول کشیده + کارت ارتفاع کامل)
             و حذف بدون رفرش صفحه --}}
        <div class="nx-fav-grid">
            @foreach ($favorites as $favorite)
                <div class="nx-fav-cell">
                    @include('front::partials.product-card', ['product' => $favorite->product])
                    {{-- حذف واقعی از علاقه‌مندی‌ها — همان data-action قدیمی (مودال پایین صفحه) --}}
                    <button type="button" class="favorite-remove-btn nxu-fav-del"
                            data-action="{{ route('front.favorites.destroy', ['favorite' => $favorite]) }}"
                            aria-label="حذف از علاقه‌مندی‌ها" title="حذف از علاقه‌مندی‌ها">
                        <svg width="14" height="14"><use href="#i-trash"/></svg>
                    </button>
                </div>
            @endforeach
        </div>

        @include('front::partials.nexus-pagination', ['paginator' => $favorites])

        {{-- مودال تأیید حذف — همان پارشال قدیمی با idهای قدیمی (#favorite-remove-form) --}}
        @include('front::user.partials.favorite-delete-modal')

        @push('scripts')
            {{-- فاز ۱۳ — حذف بدون رفرش: سابمیت فرم مودال آجاکسی می‌شود؛
                 کارت با انیمیشن از گرید حذف و شمارنده به‌روز می‌شود.
                 قلاب‌های قدیمی حفظ شده‌اند (#favorite-remove-form / .favorite-remove-btn) --}}
            <script>
                (function () {
                    'use strict';
                    var form = document.getElementById('favorite-remove-form');
                    if (!form) return;

                    function fa(n) { return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[+d]; }); }

                    form.addEventListener('submit', function (e) {
                        e.preventDefault();
                        var url = form.getAttribute('action');
                        if (!url || url === '#') return;
                        var btn = form.querySelector('[type=submit]');
                        if (btn) btn.disabled = true;
                        /* همان فرم قدیمی با فیلد مخفی متد حذف — _method و _token از فرم ارسال می‌شوند */
                        fetch(url, {
                            method: 'POST',
                            body: new FormData(form),
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        }).then(function (r) { return r.ok || r.status === 204 ? { ok: true } : r.json(); }).then(function (res) {
                            if (!res || res.ok === false) throw new Error('failed');
                            if (window.nxToast) window.nxToast('کالا از علاقه‌مندی‌ها حذف شد', 'ok');
                            /* بستن مودال — همان قلاب قدیمی */
                            var ov = document.getElementById('favorite-delete-modal');
                            if (ov) { ov.style.display = 'none'; document.documentElement.style.overflow = ''; }
                            /* حذف نرم کارت از گرید */
                            var cell = document.querySelector('.nx-fav-cell .favorite-remove-btn[data-action="' + url + '"]');
                            cell = cell ? cell.closest('.nx-fav-cell') : null;
                            if (cell) {
                                cell.style.transition = 'opacity .25s, transform .25s';
                                cell.style.opacity = '0';
                                cell.style.transform = 'scale(.94)';
                                setTimeout(function () { cell.remove(); }, 260);
                            }
                            /* شمارندهٔ سربرگ */
                            var sub = document.querySelector('.nx-page-sub');
                            var grid = document.querySelector('.nx-fav-grid');
                            if (sub && grid) {
                                var left = grid.querySelectorAll('.nx-fav-cell').length - (cell ? 1 : 0);
                                sub.textContent = fa(Math.max(0, left)) + ' کالای نشان‌شده — قیمت‌ها به‌روزرسانی شده‌اند';
                            }
                            /* اگر لیست خالی شد — ناوبری نرم پنل به همین صفحه برای رندر حالت خالی */
                            setTimeout(function () {
                                if (!document.querySelector('.nx-fav-cell')) {
                                    if (window.nexusPanelNavigate) window.nexusPanelNavigate(location.pathname + location.search);
                                    else window.location.reload();
                                }
                            }, 400);
                        }).catch(function () {
                            if (window.nxToast) window.nxToast('حذف ناموفق بود؛ دوباره تلاش کنید', 'error');
                        }).finally(function () { if (btn) btn.disabled = false; });
                    });
                })();
            </script>
        @endpush
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-heart"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">لیست علاقه‌مندی خالی است</h6>
            <p style="font-size:11.5px;margin-top:6px">با زدن آیکون قلب روی محصولات، آن‌ها را برای بررسی بعدی اینجا ذخیره کنید.</p>
            <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">مشاهده محصولات</a>
        </div>
    @endif

@endsection
