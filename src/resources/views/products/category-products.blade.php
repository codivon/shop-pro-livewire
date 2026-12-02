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
        /* VITRIN — صفحهٔ لیست محصولات دسته (برگ یا والد با گرید) — اسکلت category.html قالب:
           .cat-layout + سایدبار .filters (فرم GET واقعی قدیمی) + ستون اصلی
           (h1 + تعداد کالا + sortbar واقعی + چیپ‌های زیردسته + گرید pcard + صفحه‌بندی).
           theme.js شیت فیلتر موبایل را از همین .cat-layout .filters کلون می‌کند؛
           این دو کلاس باید عیناً حفظ شوند. */
        $vitHasFilter = $category->getFilter();
        $vitStaticCtx = front_filter_static_context($category);
        $vitCrumbs = [['t' => 'محصولات', 'u' => route('front.products.index')]];
        foreach ($category->parents() as $vitParent) {
            $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
        }
        $vitCrumbs[] = ['t' => $category->title, 'u' => null];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap wrap-shop">
            <div class="cat-layout">

                {{-- ================= سایدبار فیلترها (فرم GET واقعی قدیمی) ================= --}}
                @if ($vitHasFilter)
                    <aside class="filters">
                        <div class="ftitle">
                            <span class="row g8"><svg class="ic ic16 red"><use href="#i-sliders"/></svg> فیلترها</span>
                            <button type="button" class="btn btn-ghost btn-sm" data-filter-reset>حذف فیلترها</button>
                        </div>

                        <form class="products-filter-form" id="products-filter-form"
                              method="get"
                              action="{{ route('front.products.category-products', ['category' => $category]) }}">

                            {{-- جستجو در نتایج — پارامتر s واقعی (frontFilter قدیمی) --}}
                            <div class="fgroup">
                                <div class="ftitle">جستجو در این دسته</div>
                                <input type="text" class="inp" name="s" value="{{ request('s') }}"
                                       placeholder="نام محصول مورد نظر را بنویسید...">
                            </div>

                            {{-- حلقهٔ فیلترهای واقعی دسته — همان منطق category-filters-body قدیمی --}}
                            @foreach ($category->getFilter()->related()->orderBy('ordering')->get() as $filter)

                                @switch($filter->filterable_type)

                                    @case('App\Models\Specification')
                                        @php
                                            $vitSpecValues = front_filter_spec_values($category, $filter);
                                        @endphp

                                        @if (count($vitSpecValues))
                                            <div class="fgroup">
                                                <div class="ftitle">{{ $filter->filterable->name }}</div>
                                                @foreach ($vitSpecValues as $vitSpecVal)
                                                    <label class="fitem">
                                                        <span class="checkbox">
                                                            <input type="checkbox"
                                                                   name="filters[{{ $filter->id }}][{{ $vitSpecVal }}]"
                                                                   {{ request('filters.' . $filter->id . '.' . $vitSpecVal) ? 'checked' : '' }}>
                                                            <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                        </span>
                                                        <span>{{ $vitSpecVal }}</span>
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    @break

                                    @case('App\Models\AttributeGroup')
                                        @php
                                            $vitGroupValues = front_filter_attribute_values($category, $filter);
                                        @endphp

                                        @if ($vitGroupValues->count())
                                            <div class="fgroup">
                                                <div class="ftitle">{{ $filter->filterable->name }}</div>
                                                @foreach ($vitGroupValues as $vitGroupVal)
                                                    <label class="fitem">
                                                        <span class="checkbox">
                                                            <input class="attribute_group_input" type="checkbox"
                                                                   name="filters[{{ $filter->id }}][{{ $vitGroupVal->id }}]"
                                                                   {{ request('filters.' . $filter->id . '.' . $vitGroupVal->id) ? 'checked' : '' }}>
                                                            <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                        </span>
                                                        <span>{{ $vitGroupVal->name }}</span>
                                                        @if ($vitGroupVal->group->type == "color")
                                                            <span class="c" style="background:{{ $vitGroupVal->value }};box-shadow:0 0 0 1.5px var(--line)" title="{{ $vitGroupVal->name }}"></span>
                                                        @endif
                                                    </label>
                                                @endforeach
                                            </div>
                                        @endif
                                    @break

                                    @case('App\Models\StaticFilter')
                                        {{-- فیلترهای استاتیک واقعی (موجودی/برند/زیردسته/قیمت) — معادل static-filters قدیمی --}}
                                        @switch($filter->filterable->type)

                                            @case('stock')
                                                <div class="fgroup">
                                                    <div class="ftitle">وضعیت کالا</div>
                                                    <label class="fitem">
                                                        <span class="checkbox">
                                                            <input class="in_stock" type="checkbox" name="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
                                                            <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                        </span>
                                                        <span>فقط کالاهای موجود</span>
                                                    </label>
                                                </div>
                                            @break

                                            @case('brand')
                                                @php
                                                    $vitBrands = \App\Models\Brand::whereHas('products', function($vitQ) use ($vitStaticCtx) {
                                                        $vitQ->whereIn('id', $vitStaticCtx['products_id']);
                                                    })->get();
                                                @endphp

                                                @if ($vitBrands->count())
                                                    <div class="fgroup">
                                                        <div class="ftitle">برند</div>
                                                        @foreach ($vitBrands as $vitBrand)
                                                            <label class="fitem">
                                                                <span class="checkbox">
                                                                    <input type="checkbox"
                                                                           name="filters[{{ $filter->id }}][{{ $vitBrand->id }}]"
                                                                           {{ request('filters.' . $filter->id . '.' . $vitBrand->id) ? 'checked' : '' }}>
                                                                    <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                                </span>
                                                                <span>{{ $vitBrand->name }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @break

                                            @case('child_category')
                                                @if ($category->childrenCategories->count())
                                                    <div class="fgroup">
                                                        <div class="ftitle">دسته‌بندی</div>
                                                        @foreach ($category->childrenCategories as $vitChildCategory)
                                                            <label class="fitem">
                                                                <span class="checkbox">
                                                                    <input type="checkbox"
                                                                           name="filters[{{ $filter->id }}][{{ $vitChildCategory->id }}]"
                                                                           {{ request('filters.' . $filter->id . '.' . $vitChildCategory->id) ? 'checked' : '' }}>
                                                                    <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                                </span>
                                                                <span>{{ $vitChildCategory->title }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @break

                                            @case('price')
                                                <div class="fgroup">
                                                    <div class="ftitle">محدوده قیمت</div>
                                                    <label class="fitem">
                                                        <span class="checkbox">
                                                            <input class="price_filter" type="checkbox" name="price_filter" {{ request('price_filter') ? 'checked' : '' }}>
                                                            <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                        </span>
                                                        <span>فیلتر بر اساس قیمت</span>
                                                    </label>
                                                    <div class="price-range" aria-hidden="true">
                                                        <span class="sel"></span>
                                                        <span class="knob" style="inset-inline-start:12%"></span>
                                                        <span class="knob k2" style="inset-inline-end:30%"></span>
                                                    </div>
                                                    <div class="row g8 mt8">
                                                        <input type="text" class="inp js-price-input" name="min_price"
                                                               value="{{ request('min_price') }}"
                                                               placeholder="{{ vitrin_fa_num(number_format((int) $vitStaticCtx['min_price'])) }}"
                                                               inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                                        <span class="fs11 sub fw7">تا</span>
                                                        <input type="text" class="inp js-price-input" name="max_price"
                                                               value="{{ request('max_price') }}"
                                                               placeholder="{{ vitrin_fa_num(number_format((int) $vitStaticCtx['max_price'])) }}"
                                                               inputmode="numeric" style="text-align:center" aria-label="تا قیمت">
                                                    </div>
                                                </div>
                                            @break

                                        @endswitch
                                    @break

                                @endswitch
                            @endforeach

                            <div class="mt12">
                                <button type="submit" class="btn btn-red btn-sm btn-block">اعمال فیلتر</button>
                            </div>
                        </form>
                    </aside>
                @endif

                {{-- ================= ستون اصلی ================= --}}
                <div id="category-products-div"
                     data-action="{{ route('front.products.category-products', ['category' => $category]) }}">

                    {{-- هدر: عنوان + تعداد کالا + نوار مرتب‌سازی واقعی (sort_type قدیمی) --}}
                    <div class="row between wrap-f g16 mb16">
                        <div class="row g12 wrap-f">
                            <h1 class="fs22">{{ $category->title }}</h1>
                            <span class="fs13 sub fw7">{{ vitrin_fa_num($products->total()) }} کالا</span>
                        </div>
                        <div class="sortbar">
                            <span class="sl">مرتب‌سازی:</span>
                            <button type="button" class="sopt {{ request('sort_type') == 'latest' || !request('sort_type') ? 'on' : '' }}" data-sort="latest">جدیدترین</button>
                            <button type="button" class="sopt {{ request('sort_type') == 'view' ? 'on' : '' }}" data-sort="view">پربازدیدترین</button>
                            <button type="button" class="sopt {{ request('sort_type') == 'sale' ? 'on' : '' }}" data-sort="sale">پرفروش‌ترین</button>
                            <button type="button" class="sopt {{ request('sort_type') == 'cheapest' ? 'on' : '' }}" data-sort="cheapest">ارزان‌ترین</button>
                            <button type="button" class="sopt {{ request('sort_type') == 'expensivest' ? 'on' : '' }}" data-sort="expensivest">گران‌ترین</button>
                        </div>
                    </div>

                    {{-- فاز ۲۲۳ — نوار چیپ‌های زیردسته در صفحهٔ دستهٔ والد؛
                         بیرون از شبکهٔ محصولات ولی داخل ناحیهٔ ایجکس محتوا می‌ماند --}}
                    @if (!empty($taxonomy) && !empty($subcategories) && count($subcategories))
                        <div class="row g8 wrap-f subcat-chips mb16" role="navigation" aria-label="زیردسته‌های {{ $category->title }}">
                            <a class="chip on" href="{{ route('front.products.category-products', ['category' => $category]) }}">
                                <svg class="ic ic14"><use href="#i-basket"/></svg> همه محصولات
                            </a>
                            @foreach ($subcategories as $cat)
                                <a class="chip" href="{{ route('front.products.category', ['category' => $cat]) }}">{{ $cat->title }}</a>
                            @endforeach
                        </div>
                    @endif

                    @if($products->count())
                        {{-- فاز ۲۳۰ — با سایدبار فیلتر: ۴تایی؛ بدون سایدبار: ۵تایی --}}
                        <div class="grid {{ $vitHasFilter ? 'gc4' : 'gc5' }} pgrid mt16">
                            @foreach($products as $product)
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                            @endforeach
                        </div>

                        @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
                    @else
                        <div class="empty-state" style="padding:40px 20px">
                            <div class="eico"><svg class="ic ic32"><use href="#i-basket"/></svg></div>
                            <div class="fs14 fw8">محصولی با این فیلترها پیدا نشد</div>
                            <p class="fs12 sub mt8">فیلترها را تغییر دهید یا عبارت دیگری جستجو کنید.</p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- توضیح سئوی دسته — همان {!! $category->description !!} قدیمی با قالب seo-block --}}
            @if ($category->description)
                <div class="seo-block vit-clamp vit-clamped mt30" id="cat-seo-block">
                    <h2>راهنمای خرید {{ $category->title }}</h2>
                    {!! $category->description !!}
                    <button class="btn btn-ghost btn-sm mt8" data-moreless="#cat-seo-block">نمایش بیشتر</button>
                </div>
            @endif

        </div>
    </section>
@endsection

@push('scripts')
    {{-- مکانیزم واقعی قدیمی (category.js سانیار) با جاوااسکریپت خالص:
         ۱) هر تغییر ورودی فرم فیلتر → ارسال فرم
         ۲) تیک‌خوردن فیلتر ویژگی → تیک «موجودی» (رفتار attribute_group_input قدیمی)
         ۳) تایپ بازهٔ قیمت → تیک «فیلتر قیمت» (رفتار noUiSlider قدیمی)
         ۴) واکشی ایجکس #category-products-div + pushState + اسکرول نرم
         ۵) صفحه‌بندی داخل ناحیه هم ایجکس می‌شود --}}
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

        /* ارسال فرم فیلتر — دسکتاپ (دکمهٔ اعمال) و شیت موبایل کلون‌شده */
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
            var sopt = e.target.closest && e.target.closest('.sortbar .sopt[data-sort]');
            if (sopt) {
                currentSort = sopt.getAttribute('data-sort');
                document.querySelectorAll('.sortbar .sopt[data-sort]').forEach(function (b) {
                    b.classList.toggle('on', b === sopt);
                });
                reloadProductsList(buildUrl());
                return;
            }
            var pag = e.target.closest && e.target.closest('#category-products-div .pagination a');
            if (pag) {
                e.preventDefault();
                reloadProductsList(pag.getAttribute('href'));
            }
        });

        /* حذف فیلترها — بازگشت به URL بدون پارامتر */
        var reset = document.querySelector('[data-filter-reset]');
        if (reset) {
            reset.addEventListener('click', function () {
                window.location.href = action + (currentSort && currentSort !== 'latest' ? '?sort_type=' + encodeURIComponent(currentSort) : '');
            });
        }

        /* رفتار popstate قدیمی */
        window.addEventListener('popstate', function () { location.reload(); });
    })();
    </script>
@endpush
