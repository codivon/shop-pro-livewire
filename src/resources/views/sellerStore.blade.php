@extends('front::layouts.master', ['title' => $seller_info->business_name])

@push('meta')
    <meta property="og:title" content="{{ $seller_info->business_name ?: $seller_info->fullname }}" />
    <meta property="og:url" content="{{ route('front.showSellerStore', ['seller' => $seller]) }}" />
    <meta name="description" content="{{ $seller_info->bio ?: $seller_info->business_name}}">
    <meta name="keywords" content="{{ $seller_info->business_name }}">
    <link rel="canonical" href="{{ route('front.showSellerStore', ['seller' => $seller]) }}" />
@endpush

@section('content')
    @php
        /* VITRIN — فروشگاه فروشنده:
           هدر فروشنده (لوگو/نام/عملکرد واقعی) + .cat-layout با سایدبار .filters
           (فرم GET واقعی قدیمی: جستجو + فیلترهای فروشنده + بازهٔ قیمت) +
           نوار مرتب‌سازی واقعی + گرید کارت محصول + صفحه‌بندی.
           theme.js شیت فیلتر موبایل را از همین .cat-layout .filters کلون می‌کند. */
        $vitCrumbs = [
            ['t' => 'فروشگاه ' . ($seller_info->business_name ?: $seller_info->fullname), 'u' => null],
        ];

        /* فیلتر قیمت استاتیک در فیلترهای فروشنده هست یا نه —
           اگر نباشد، نوار بازهٔ قیمت مثل صفحهٔ قدیمی همیشه نمایش داده می‌شود */
        $vitHasPriceFilter = false;
        if ($has_filter) {
            foreach ($filterable as $vitF) {
                if ($vitF->filterable_type === 'App\Models\StaticFilter' && optional($vitF->filterable)->type === 'price') {
                    $vitHasPriceFilter = true;
                    break;
                }
            }
        }
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">

            {{-- ============ هدر فروشنده — دیتای واقعی $seller ============ --}}
            <div class="card r20 p16 mb16">
                <div class="row g14 wrap-f">
                    @if($seller->seller_info->logo)
                        <span class="avatar av-64" style="background:var(--soft)">
                            <img src="{{ vitrin_img($seller->seller_info->logo, 120, 120, true) }}" alt="{{ $seller->business_name }}"
                                 loading="eager" decoding="async"
                                 style="width:100%;height:100%;object-fit:contain">
                        </span>
                    @else
                        <span class="avatar av-64" style="background:var(--grad-red)">{{ mb_substr($seller->seller_info->business_name, 0, 1, 'UTF-8') }}</span>
                    @endif

                    <div>
                        <div class="row g8 wrap-f">
                            <h1 class="fs20 fw9">{{ $seller->business_name }}</h1>
                            <svg class="ic ic18" style="color:var(--red)"><use href="#i-checkc"/></svg>
                        </div>
                        <div class="fs12 sub fw7 mt4">
                            {{ $seller->created_at ? $seller->created_at->diffForHumans() : 'چند لحظه پیش' }}
                            · فروشنده در {{ option('info_site_title', 'اوپاشاپ') }}
                        </div>
                        <div class="row g8 wrap-f mt8">
                            <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-check"/></svg> عملکرد: عالی</span>
                            <span class="badge b-soft-ink">تعهد ارسال ٪۱۰۰</span>
                            <span class="badge b-soft-ink">بدون مرجوعی ٪۱۰۰</span>
                        </div>
                    </div>
                </div>

                @if($seller->seller_info and $seller->seller_info->bio)
                    <p class="fs12 sub mt12" style="line-height:2.2">
                        <span class="fw8 ink">بیوگرافی: </span>{{ $seller->seller_info->bio }}
                    </p>
                @endif
            </div>

            <div class="cat-layout">

                {{-- ============ سایدبار فیلترهای فروشنده (فرم GET واقعی قدیمی) ============ --}}
                <aside class="filters">
                    <div class="ftitle">
                        <span class="row g8"><svg class="ic ic16 red"><use href="#i-sliders"/></svg> فیلترها</span>
                        <button type="button" class="btn btn-ghost btn-sm" data-filter-reset>حذف فیلترها</button>
                    </div>

                    <form class="products-filter-form" id="products-filter-form"
                          method="get"
                          action="{{ route('front.showSellerStore', ['seller' => $seller]) }}">

                        {{-- جستجو در کالاهای فروشنده — پارامتر s واقعی --}}
                        <div class="fgroup">
                            <div class="ftitle">جستجو در این فروشگاه</div>
                            <input type="text" class="inp" name="s" value="{{ request('s') }}"
                                   placeholder="نام محصول مورد نظر را بنویسید...">
                        </div>

                        {{-- حلقهٔ فیلترهای واقعی فروشنده — همان منطق seller-filters قدیمی --}}
                        @if ($has_filter)
                            @foreach ($filterable as $filter)

                                @switch($filter->filterable_type)

                                    @case('App\Models\Specification')
                                        @php
                                            $vitSpecValues = \DB::table('product_specification')->whereIn('product_id', $products_id)->where('specification_id', $filter->filterable_id)->get()->unique('value')->pluck('value')->toArray();
                                            $vitSpecValues = get_separated_values($vitSpecValues, $filter->separator);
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
                                            $vitPrices = \DB::table('prices')->whereIn('product_id', $products_id)->pluck('id');
                                            $vitAttributes = \DB::table('attribute_price')->whereIn('price_id', $vitPrices)->pluck('attribute_id');
                                            $vitGroupValues = \App\Models\Attribute::where('attribute_group_id', $filter->filterable_id)->whereIn('id', $vitAttributes)->get();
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
                                        {{-- معادل static-seller-filters قدیمی با نام‌های واقعی فیلد --}}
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
                                                    $vitBrands = \App\Models\Brand::whereHas('products', function($vitQ) use ($products_id) {
                                                        $vitQ->whereIn('id', $products_id);
                                                    })->get();
                                                @endphp

                                                @if ($vitBrands->count())
                                                    <div class="fgroup">
                                                        <div class="ftitle">برند</div>
                                                        @foreach ($vitBrands as $vitBrand)
                                                            <label class="fitem">
                                                                <span class="checkbox">
                                                                    <input type="checkbox"
                                                                           name="filters[brands][{{ $vitBrand->id }}]"
                                                                           {{ request('filters.brands.' . $vitBrand->id) ? 'checked' : '' }}>
                                                                    <span class="box"><svg class="ic ic12 white"><use href="#i-check"/></svg></span>
                                                                </span>
                                                                <span>{{ $vitBrand->name }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @break

                                            @case('child_category')
                                                @if (count($categorise))
                                                    <div class="fgroup">
                                                        <div class="ftitle">دسته‌بندی</div>
                                                        @foreach ($categorise as $vitChildCategory)
                                                            <label class="fitem">
                                                                <span class="checkbox">
                                                                    <input type="checkbox"
                                                                           name="filters[categories][{{ $vitChildCategory->id }}]"
                                                                           {{ request('filters.categories.' . $vitChildCategory->id) ? 'checked' : '' }}>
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
                                                               value="{{ request('min_price') ?: $min_price }}"
                                                               placeholder="{{ vitrin_fa_num(number_format((int) $min_price)) }}"
                                                               inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                                        <span class="fs11 sub fw7">تا</span>
                                                        <input type="text" class="inp js-price-input" name="max_price"
                                                               value="{{ request('max_price') ?: $max_price }}"
                                                               placeholder="{{ vitrin_fa_num(number_format((int) $max_price)) }}"
                                                               inputmode="numeric" style="text-align:center" aria-label="تا قیمت">
                                                    </div>
                                                </div>
                                            @break

                                        @endswitch
                                    @break

                                @endswitch
                            @endforeach
                        @endif

                        {{-- نوار بازهٔ قیمت فروشنده — همیشه مثل صفحهٔ قدیمی (min/max واقعی کنترلر)؛
                             اگر فیلتر قیمت استاتیک در حلقهٔ بالا بود، تکرار نمی‌شود --}}
                        @if(!$vitHasPriceFilter)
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
                                           value="{{ request('min_price') ?: $min_price }}"
                                           placeholder="{{ vitrin_fa_num(number_format((int) $min_price)) }}"
                                           inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                    <span class="fs11 sub fw7">تا</span>
                                    <input type="text" class="inp js-price-input" name="max_price"
                                           value="{{ request('max_price') ?: $max_price }}"
                                           placeholder="{{ vitrin_fa_num(number_format((int) $max_price)) }}"
                                           inputmode="numeric" style="text-align:center" aria-label="تا قیمت">
                                </div>
                            </div>
                        @endif

                        <div class="mt12">
                            <button type="submit" class="btn btn-red btn-sm btn-block">اعمال فیلتر</button>
                        </div>
                    </form>
                </aside>

                {{-- ============ لیست محصولات فروشنده ============ --}}
                <div id="category-products-div" data-action="{{ route('front.showSellerStore', ['seller' => $seller]) }}">

                    {{-- نوار مرتب‌سازی واقعی (sort_type قدیمی) --}}
                    <div class="row between wrap-f g16 mb16">
                        <div class="row g12 wrap-f">
                            <h2 class="fs22">محصولات فروشگاه</h2>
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

                    @if($products->count())
                        <div class="grid gc4 pgrid">
                            @foreach($products as $product)
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                            @endforeach
                        </div>

                        @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
                    @else
                        <div class="empty-state" style="padding:40px 20px">
                            <div class="eico"><svg class="ic ic32"><use href="#i-store"/></svg></div>
                            <div class="fs14 fw8">چیزی برای نمایش وجود ندارد</div>
                            <p class="fs12 sub mt8">این فروشگاه هنوز کالایی با این فیلترها ندارد.</p>
                        </div>
                    @endif
                </div>

            </div>

        </div>
    </section>
@endsection

@push('scripts')
    {{-- مکانیزم واقعی قدیمی (category.js سانیار) با جاوااسکریپت خالص:
         ارسال خودکار فرم فیلتر، تیک موجودی با فیلتر ویژگی، تیک فیلتر قیمت با تایپ بازه،
         واکشی ایجکس #category-products-div + pushState + اسکرول نرم، صفحه‌بندی ایجکس --}}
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
            if (!window.fetch) { window.location.href = url; return; }
            box.style.opacity = '0.45';
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    var fresh = new DOMParser().parseFromString(html, 'text/html').getElementById('category-products-div');
                    if (fresh) box.innerHTML = fresh.innerHTML;
                    window.history.pushState({}, '', url);
                    var top = box.getBoundingClientRect().top + window.pageYOffset - 20;
                    window.scrollTo({ top: top, behavior: 'smooth' });
                })
                .catch(function () { window.location.href = url; })
                .finally(function () { box.style.opacity = ''; });
        }

        document.addEventListener('submit', function (e) {
            var f = e.target.closest && e.target.closest('.products-filter-form');
            if (!f) return;
            e.preventDefault();
            reloadProductsList(buildUrl(f));
        });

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

        var reset = document.querySelector('[data-filter-reset]');
        if (reset) {
            reset.addEventListener('click', function () {
                window.location.href = action + (currentSort && currentSort !== 'latest' ? '?sort_type=' + encodeURIComponent(currentSort) : '');
            });
        }

        window.addEventListener('popstate', function () { location.reload(); });
    })();
    </script>
@endpush
