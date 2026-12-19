@extends('front::layouts.master', ['title' => $category->title])

@php
    /* فاز ۲۲۳ — دستهٔ والد (taxonomy) هم با همین ویو رندر می‌شود؛
       canonical/og:url باید به خودِ دسته (route category) اشاره کند
       نه به category-products */
    $snr_cat_view_route = ! empty($taxonomy) ? 'front.products.category' : 'front.products.category-products';
@endphp

@push('meta')
    <meta property="og:title" content="{{ $category->meta_title ?: $category->title }}" />
    <meta property="og:url" content="{{ route($snr_cat_view_route, ['category' => $category]) }}" />
    <meta name="description" content="{{ $category->meta_description ?: $category->description }}">
    <meta name="keywords" content="{{ $category->getTags }}">
    <link rel="canonical" href="{{ route($snr_cat_view_route, ['category' => $category]) }}" />
@endpush

@section('content')
    @php
        /* NexusTheme — صفحهٔ لیست محصولات دسته (برگ یا والد با گرید) — اسکلت category.html قالب NEXSU:
           .cat-layout + سایدبار .cat-side (فرم GET واقعی قدیمی) + ستون اصلی
           (h1 + تعداد کالا + نوار مرتب‌سازی واقعی + چیپ‌های زیردسته + گرید nx-pgrid + صفحه‌بندی nx).
           دکمهٔ فیلتر موبایل (.cat-filter-btn) با data-modal-open مودال nx-modal را باز می‌کند؛
           اسکریپت انتهای صفحه، فرم فیلتر را داخل مودال کلون می‌کند (همان رفتار شیت قدیمی theme.js).
           هوک‌های JS عیناً حفظ شده‌اند: #category-products-div / #products-filter-form /
           .attribute_group_input / .in_stock / .price_filter / .js-price-input / [data-filter-reset] */
        $vitHasFilter = $category->getFilter();
        $vitStaticCtx = front_filter_static_context($category);
        $vitCrumbs = [['t' => 'محصولات', 'u' => route('front.products.index')]];
        foreach ($category->parents() as $vitParent) {
            $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
        }
        $vitCrumbs[] = ['t' => $category->title, 'u' => null];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-top:16px" data-reveal>
        {{-- فاز ۱۴ — cat-layout--full: دستهٔ بدون فیلتر ستون اصلی را تمام‌عرض می‌کند --}}
        <div class="nx-container cat-layout {{ $vitHasFilter ? '' : 'cat-layout--full' }}">

            {{-- ================= سایدبار فیلترها (فرم GET واقعی قدیمی) ================= --}}
            @if ($vitHasFilter)
                <aside class="cat-side" aria-label="فیلتر محصولات">
                    {{-- فاز ۱۸ — سایدبار «نسبت به مانیتور»: ارتفاع پنل با ارتفاع ویوپورت
                         هم‌تراز است (چند پیکسل از پایین فاصله دارد)؛ هدر ثابت است
                         (عنوان + دکمهٔ حذف فیلترها)، مقادیر فیلتر در بدنهٔ میانی
                         اسکرول داخلی می‌گیرند و دکمهٔ «اعمال فیلتر» پایین به‌صورت
                         ثابت می‌ماند. CSS: .cat-side / .cat-side-card در extra-products.css --}}
                    <div class="cat-side-card">
                        <div class="cat-side-head">
                            <b style="font-size:14.5px;display:flex;align-items:center;gap:8px">
                                <svg width="16" height="16" style="color:var(--volt)"><use href="#i-filter"/></svg> فیلترها
                            </b>
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-filter-reset>
                                <svg width="14" height="14"><use href="#i-refresh"/></svg> حذف فیلترها
                            </button>
                        </div>

                        <form class="products-filter-form" id="products-filter-form"
                              method="get"
                              action="{{ route('front.products.category-products', ['category' => $category]) }}">

                            {{-- بدنهٔ اسکرولی — جستجو + همهٔ گروه‌های فیلتر --}}
                            <div class="cat-side-scroll">

                            {{-- جستجو در نتایج — پارامتر s واقعی (frontFilter قدیمی) --}}
                            <div class="nx-field">
                                <label class="nx-label" for="filter-search-input">جستجو در این دسته</label>
                                <div class="nx-input-wrap">
                                    <svg class="nx-input-icon" width="18" height="18"><use href="#i-search"/></svg>
                                    <input type="text" class="nx-input" name="s" id="filter-search-input" value="{{ request('s') }}"
                                           placeholder="نام محصول مورد نظر را بنویسید...">
                                </div>
                            </div>

                            {{-- حلقهٔ فیلترهای واقعی دسته — همان منطق category-filters-body قدیمی.
                                 فاز ۱۷ — هر فیلتر داخل «منوی آکاردئونی» (details/summary) است:
                                 پیش‌فرض بسته، گروهِ دارای انتخاب فعال خودکار باز می‌شود و بدنهٔ
                                 هر گروه در گزینه‌های زیاد اسکرول داخلی می‌گیرد (CSS: .cat-fgroup).
                                 (اسکریپت پایین همین فرم را برای مودال موبایل کلون می‌کند؛
                                  details/summary در کلون هم بدون JS کار می‌کند) --}}
                            @foreach ($category->getFilter()->related()->orderBy('ordering')->get() as $filter)

                                @switch($filter->filterable_type)

                                    @case('App\Models\Specification')
                                        @php
                                            $vitSpecValues = front_filter_spec_values($category, $filter);
                                            $vitFgroupOpen = (bool) request('filters.' . $filter->id);
                                        @endphp

                                        @if (count($vitSpecValues))
                                            <details class="cat-fgroup" {{ $vitFgroupOpen ? 'open' : '' }}>
                                                <summary>
                                                    <span class="cat-fgroup-t">{{ $filter->filterable->name }}</span>
                                                    <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                </summary>
                                                <div class="cat-fgroup-body">
                                                    @foreach ($vitSpecValues as $vitSpecVal)
                                                        <label class="nx-check">
                                                            <input type="checkbox"
                                                                   name="filters[{{ $filter->id }}][{{ $vitSpecVal }}]"
                                                                   {{ request('filters.' . $filter->id . '.' . $vitSpecVal) ? 'checked' : '' }}>
                                                            <span>{{ $vitSpecVal }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endif
                                    @break

                                    @case('App\Models\AttributeGroup')
                                        @php
                                            $vitGroupValues = front_filter_attribute_values($category, $filter);
                                            $vitFgroupOpen = (bool) request('filters.' . $filter->id);
                                        @endphp

                                        @if ($vitGroupValues->count())
                                            <details class="cat-fgroup" {{ $vitFgroupOpen ? 'open' : '' }}>
                                                <summary>
                                                    <span class="cat-fgroup-t">{{ $filter->filterable->name }}</span>
                                                    <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                </summary>
                                                <div class="cat-fgroup-body">
                                                    @foreach ($vitGroupValues as $vitGroupVal)
                                                        <label class="nx-check">
                                                            <input class="attribute_group_input" type="checkbox"
                                                                   name="filters[{{ $filter->id }}][{{ $vitGroupVal->id }}]"
                                                                   {{ request('filters.' . $filter->id . '.' . $vitGroupVal->id) ? 'checked' : '' }}>
                                                            <span style="display:inline-flex;align-items:center;gap:6px">
                                                                {{ $vitGroupVal->name }}
                                                                @if ($vitGroupVal->group->type == "color")
                                                                    <i class="nx-cdot" style="background:{{ $vitGroupVal->value }}" title="{{ $vitGroupVal->name }}"></i>
                                                                @endif
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endif
                                    @break

                                    @case('App\Models\StaticFilter')
                                        {{-- فیلترهای استاتیک واقعی (موجودی/برند/زیردسته/قیمت) — معادل static-filters قدیمی --}}
                                        @switch($filter->filterable->type)

                                            @case('stock')
                                                <details class="cat-fgroup" {{ request('in_stock') ? 'open' : '' }}>
                                                    <summary>
                                                        <span class="cat-fgroup-t">وضعیت کالا</span>
                                                        <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                    </summary>
                                                    <div class="cat-fgroup-body">
                                                        <label class="nx-check">
                                                            <input class="in_stock" type="checkbox" name="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                                                            <span>فقط کالاهای موجود</span>
                                                        </label>
                                                    </div>
                                                </details>
                                            @break

                                            @case('brand')
                                                @php
                                                    $vitBrands = \App\Models\Brand::whereHas('products', function($vitQ) use ($vitStaticCtx) {
                                                        $vitQ->whereIn('id', $vitStaticCtx['products_id']);
                                                    })->get();
                                                    $vitFgroupOpen = (bool) request('filters.' . $filter->id);
                                                @endphp

                                                @if ($vitBrands->count())
                                                    <details class="cat-fgroup" {{ $vitFgroupOpen ? 'open' : '' }}>
                                                        <summary>
                                                            <span class="cat-fgroup-t">برند</span>
                                                            <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                        </summary>
                                                        <div class="cat-fgroup-body">
                                                            @foreach ($vitBrands as $vitBrand)
                                                                <label class="nx-check">
                                                                    <input type="checkbox"
                                                                           name="filters[{{ $filter->id }}][{{ $vitBrand->id }}]"
                                                                           {{ request('filters.' . $filter->id . '.' . $vitBrand->id) ? 'checked' : '' }}>
                                                                    <span>{{ $vitBrand->name }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </details>
                                                @endif
                                            @break

                                            @case('child_category')
                                                @if ($category->childrenCategories->count())
                                                    <details class="cat-fgroup" {{ request('filters.' . $filter->id) ? 'open' : '' }}>
                                                        <summary>
                                                            <span class="cat-fgroup-t">دسته‌بندی</span>
                                                            <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                        </summary>
                                                        <div class="cat-fgroup-body">
                                                            @foreach ($category->childrenCategories as $vitChildCategory)
                                                                <label class="nx-check">
                                                                    <input type="checkbox"
                                                                           name="filters[{{ $filter->id }}][{{ $vitChildCategory->id }}]"
                                                                           {{ request('filters.' . $filter->id . '.' . $vitChildCategory->id) ? 'checked' : '' }}>
                                                                    <span>{{ $vitChildCategory->title }}</span>
                                                                </label>
                                                            @endforeach
                                                        </div>
                                                    </details>
                                                @endif
                                            @break

                                            @case('price')
                                                @php
                                                    $vitFgroupOpen = (bool) (request('price_filter') || request('min_price') || request('max_price'));
                                                @endphp
                                                <details class="cat-fgroup" {{ $vitFgroupOpen ? 'open' : '' }}>
                                                    <summary>
                                                        <span class="cat-fgroup-t">محدوده قیمت</span>
                                                        <svg class="chev" width="14" height="14"><use href="#i-chev-down"/></svg>
                                                    </summary>
                                                    <div class="cat-fgroup-body">
                                                        <label class="nx-check">
                                                            <input class="price_filter" type="checkbox" name="price_filter" {{ request('price_filter') ? 'checked' : '' }}>
                                                            <span>فیلتر بر اساس قیمت</span>
                                                        </label>
                                                        <div class="nx-prange" aria-hidden="true">
                                                            <i class="knob" style="inset-inline-start:12%"></i>
                                                            <i class="knob k2" style="inset-inline-end:30%"></i>
                                                        </div>
                                                        <div class="flex aic g8 mt8">
                                                            <input type="text" class="nx-input js-price-input" name="min_price"
                                                                   value="{{ request('min_price') }}"
                                                                   placeholder="{{ nexus_fa_num(number_format((int) $vitStaticCtx['min_price'])) }}"
                                                                   inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                                            <span class="nx-note">تا</span>
                                                            <input type="text" class="nx-input js-price-input" name="max_price"
                                                                   value="{{ request('max_price') }}"
                                                                   placeholder="{{ nexus_fa_num(number_format((int) $vitStaticCtx['max_price'])) }}"
                                                                   inputmode="numeric" style="text-align:center" aria-label="تا قیمت">
                                                        </div>
                                                    </div>
                                                </details>
                                            @break

                                        @endswitch
                                    @break

                                @endswitch
                            @endforeach

                            </div><!-- /.cat-side-scroll -->

                            {{-- دکمهٔ اعمال — پایین سایدبار، ثابت (خارج از بدنهٔ اسکرولی) --}}
                            <div class="cat-side-foot">
                                <button type="submit" class="nx-btn nx-btn--primary nx-btn--block">
                                    <svg width="15" height="15"><use href="#i-filter"/></svg> اعمال فیلتر
                                </button>
                            </div>
                        </form>
                    </div>
                </aside>
            @endif

            {{-- ================= ستون اصلی ================= --}}
            <div>
                {{-- هدر: عنوان + نوار مرتب‌سازی واقعی (sort_type قدیمی) + دکمهٔ فیلتر موبایل --}}
                <div class="cat-toolbar">
                    <h1 style="font-size:22px;font-weight:900;margin:0">{{ $category->title }}</h1>
                    <div class="flex aic g8">
                        <div class="nx-tabs" role="tablist" aria-label="مرتب‌سازی محصولات">
                            <button type="button" class="{{ request('sort_type') == 'latest' || !request('sort_type') ? 'is-on' : '' }}" data-sort="latest">جدیدترین</button>
                            <button type="button" class="{{ request('sort_type') == 'view' ? 'is-on' : '' }}" data-sort="view">پربازدیدترین</button>
                            <button type="button" class="{{ request('sort_type') == 'sale' ? 'is-on' : '' }}" data-sort="sale">پرفروش‌ترین</button>
                            <button type="button" class="{{ request('sort_type') == 'cheapest' ? 'is-on' : '' }}" data-sort="cheapest">ارزان‌ترین</button>
                            <button type="button" class="{{ request('sort_type') == 'expensivest' ? 'is-on' : '' }}" data-sort="expensivest">گران‌ترین</button>
                        </div>
                        @if ($vitHasFilter)
                            <button type="button" class="nx-btn nx-btn--outline nx-btn--sm cat-filter-btn"
                                    data-modal-open="cat-filter-modal" aria-label="باز کردن فیلترها">
                                <svg width="15" height="15"><use href="#i-filter"/></svg> فیلترها
                            </button>
                        @endif
                    </div>
                </div>

                {{-- فاز ۲۲۳ — نوار چیپ‌های زیردسته در صفحهٔ دستهٔ والد؛
                     بیرون از شبکهٔ محصولات ولی داخل ناحیهٔ ایجکس محتوا می‌ماند --}}
                @if (!empty($taxonomy) && !empty($subcategories) && count($subcategories))
                    <div class="flex g8 wrap-f" role="navigation" aria-label="زیردسته‌های {{ $category->title }}" style="margin-bottom:16px">
                        <a class="nx-chip is-on" href="{{ route('front.products.category-products', ['category' => $category]) }}">
                            <svg width="13" height="13"><use href="#i-basket"/></svg> همه محصولات
                        </a>
                        @foreach ($subcategories as $cat)
                            <a class="nx-chip" href="{{ route('front.products.category', ['category' => $cat]) }}">{{ $cat->title }}</a>
                        @endforeach
                    </div>
                @endif

                <div id="category-products-div"
                     data-action="{{ route('front.products.category-products', ['category' => $category]) }}">

                    {{-- تعداد کالاها — داخل ناحیهٔ ایجکس تا پس از هر فیلتر به‌روز شود --}}
                    <div class="cat-count" style="margin-bottom:12px">
                        <svg width="13" height="13" style="vertical-align:-2px;color:var(--volt)"><use href="#i-box"/></svg>
                        {{ nexus_fa_num($products->total()) }} کالا
                    </div>

                    @if($products->count())
                        {{-- فاز ۲۳۰ — گرید کارت‌های nx-pcard؛ با سایدبار فیلتر عرض کمتر --}}
                        <div class="nx-pgrid {{ $vitHasFilter ? '' : 'nx-pgrid--wide' }}">
                            @foreach($products as $product)
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                            @endforeach
                        </div>

                        @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
                    @else
                        <div class="nx-empty" style="padding:40px 20px">
                            <svg><use href="#i-basket"/></svg>
                            <b>محصولی با این فیلترها پیدا نشد</b>
                            <p>فیلترها را تغییر دهید یا عبارت دیگری جستجو کنید.</p>
                        </div>
                    @endif
                </div>

                {{-- توضیح سئوی دسته — همان {!! $category->description !!} قدیمی با nx-seo-card --}}
                @if ($category->description)
                    <div class="nx-card nx-card-pad nx-seo-card nx-clamp mt32" id="cat-seo-block">
                        <h2>راهنمای خرید {{ $category->title }}</h2>
                        {!! $category->description !!}
                        <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt8" data-moreless="#cat-seo-block">نمایش بیشتر</button>
                    </div>
                @endif

            </div>

        </div>
    </section>

    {{-- ================= مودال فیلتر موبایل (nx-modal) ================= --}}
    {{-- فرم واقعی از سایدبار کلون می‌شود (اسکریپت پایین) تا یک منبع واحد بماند --}}
    @if ($vitHasFilter)
        <div class="nx-modal" id="cat-filter-modal" role="dialog" aria-modal="true" aria-label="فیلتر محصولات">
            <div class="nx-modal-panel">
                <div class="nx-modal-head">
                    <span style="width:34px;height:34px;border-radius:11px;background:var(--volt-dim);color:var(--volt);display:grid;place-items:center;flex-shrink:0"><svg width="17" height="17"><use href="#i-filter"/></svg></span>
                    فیلتر محصولات
                    <button type="button" class="nx-icon-btn" style="width:38px;height:38px;margin-inline-start:auto" data-overlay-close aria-label="بستن">
                        <svg width="16" height="16"><use href="#i-x"/></svg>
                    </button>
                </div>
                <div class="nx-modal-body" id="cat-filter-clone"></div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    {{-- مکانیزم واقعی قدیمی (category.js سانیار) با جاوااسکریپت خالص:
         ۱) هر تغییر ورودی فرم فیلتر → ارسال فرم
         ۲) تیک‌خوردن فیلتر ویژگی → تیک «موجودی» (رفتار attribute_group_input قدیمی)
         ۳) تایپ بازهٔ قیمت → تیک «فیلتر قیمت» (رفتار noUiSlider قدیمی)
         ۴) واکشی ایجکس #category-products-div + pushState + اسکرول نرم
         ۵) صفحه‌بندی داخل ناحیه هم ایجکس می‌شود
         ۶) کلون فرم فیلتر داخل مودال موبایل (nx-modal با data-modal-open) --}}
    <script>
    (function () {
        'use strict';
        var box = document.getElementById('category-products-div');
        if (!box) return;
        var action = box.getAttribute('data-action');
        var currentSort = @js(request('sort_type', 'latest'));

        function buildUrl(srcForm) {
            var f = srcForm || document.getElementById('products-filter-form');
            var params = new URLSearchParams();
            if (f) new FormData(f).forEach(function (v, k) {
                if (v !== '' && v !== null) params.append(k, v);
            });
            params.set('sort_type', currentSort);
            params.delete('page'); /* با تغییر فیلتر به صفحهٔ اول برمی‌گردیم */
            return action + '?' + params.toString();
        }

        function reloadProductsList(url) {
            var q = url.indexOf('?') === -1 ? '?sort_type=' + encodeURIComponent(currentSort) : url;
            if (!window.fetch) { window.location.href = q; return; }
            box.style.opacity = '0.45';
            fetch(q, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    var fresh = new DOMParser().parseFromString(html, 'text/html').getElementById('category-products-div');
                    if (fresh) box.innerHTML = fresh.innerHTML;
                    window.history.pushState({}, '', q);
                    var top = box.getBoundingClientRect().top + window.pageYOffset - 20;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                })
                .catch(function () { window.location.href = q; })
                .finally(function () { box.style.opacity = ''; });
        }

        /* کلون فرم فیلتر داخل مودال موبایل — یک‌بار در لود صفحه
           (شنونده‌های submit/change سطح document برای کلون هم کار می‌کنند) */
        var cloneBox = document.getElementById('cat-filter-clone');
        var srcForm = document.getElementById('products-filter-form');
        if (cloneBox && srcForm && !cloneBox.firstChild) {
            cloneBox.appendChild(srcForm.cloneNode(true));
        }

        /* ارسال فرم فیلتر — دسکتاپ (دکمهٔ اعمال) و مودال موبایل کلون‌شده */
        document.addEventListener('submit', function (e) {
            var f = e.target.closest && e.target.closest('.products-filter-form');
            if (!f) return;
            e.preventDefault();
            reloadProductsList(buildUrl(f));
        });

        /* تغییر ورودی‌های فرم فیلتر — ارسال خودکار (رفتار قدیمی) */
        document.addEventListener('change', function (e) {
            var t = e.target;
            var f = t.closest && t.closest('.products-filter-form');
            if (!f) return;
            if (t.classList.contains('attribute_group_input') && t.checked) {
                f.querySelectorAll('.in_stock').forEach(function (c) { c.checked = true; });
            }
            if (t.classList.contains('js-price-input') && t.value !== '') {
                f.querySelectorAll('.price_filter').forEach(function (c) { c.checked = true; });
            }
            reloadProductsList(buildUrl(f));
        });

        /* دکمه‌های مرتب‌سازی + صفحه‌بندی ایجکس داخل ناحیه */
        document.addEventListener('click', function (e) {
            var sopt = e.target.closest && e.target.closest('.cat-toolbar .nx-tabs button[data-sort]');
            if (sopt) {
                currentSort = sopt.getAttribute('data-sort');
                document.querySelectorAll('.cat-toolbar .nx-tabs button[data-sort]').forEach(function (b) {
                    b.classList.toggle('is-on', b === sopt);
                });
                reloadProductsList(buildUrl());
                return;
            }
            var pag = e.target.closest && e.target.closest('#category-products-div .nx-pagination a');
            if (pag) {
                e.preventDefault();
                reloadProductsList(pag.getAttribute('href'));
            }
        });

        /* حذف فیلترها — بازگشت به URL بدون پارامتر (سایدبار و مودال کلون) */
        document.querySelectorAll('[data-filter-reset]').forEach(function (reset) {
            reset.addEventListener('click', function () {
                window.location.href = action + (currentSort && currentSort !== 'latest' ? '?sort_type=' + encodeURIComponent(currentSort) : '');
            });
        });

        /* رفتار popstate قدیمی */
        window.addEventListener('popstate', function () { location.reload(); });
    })();
    </script>

    <script>
        /* NexusTheme — نمایش بیشتر/کمتر بلوک سئو دسته (nx-clamp) */
        (function () {
            'use strict';
            document.querySelectorAll('[data-moreless]').forEach(function (btn) {
                if (btn.__nxMoreless) return; btn.__nxMoreless = true;
                btn.addEventListener('click', function () {
                    var target = document.querySelector(btn.getAttribute('data-moreless'));
                    if (!target) return;
                    var open = target.classList.toggle('is-open');
                    btn.textContent = open ? 'نمایش کمتر' : 'نمایش بیشتر';
                });
            });
        })();
    </script>
@endpush
