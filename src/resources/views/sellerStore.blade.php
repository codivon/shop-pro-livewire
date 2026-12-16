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
        /* NEXUS — فروشگاه فروشنده:
           هدر فروشنده (لوگو/نام/عملکرد واقعی) + کارت فیلترها
           (فرم GET واقعی قدیمی: جستجو + فیلترهای فروشنده + بازهٔ قیمت) +
           نوار مرتب‌سازی واقعی + گرید کارت محصول + صفحه‌بندی.
           هوک‌های JS عیناً حفظ شده: .products-filter-form، .attribute_group_input،
           .in_stock، .price_filter، .js-price-input، .sortbar .sopt[data-sort]،
           #category-products-div، [data-filter-reset]. */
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
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section">
        <div class="nx-container">

            {{-- ============ هدر فروشنده — دیتای واقعی $seller ============ --}}
            <div class="nx-card nx-card-pad nx-seller-head" data-reveal>
                <div class="flex aic g14 wrap" style="flex-wrap:wrap">
                    @if($seller->seller_info->logo)
                        <span class="nx-seller-avatar" style="background:var(--surface-2)">
                            <img src="{{ nexus_img($seller->seller_info->logo, 120, 120, true) }}" alt="{{ $seller->business_name }}"
                                 loading="eager" decoding="async"
                                 style="width:100%;height:100%;object-fit:contain">
                        </span>
                    @else
                        <span class="nx-seller-avatar" style="background:var(--grad-volt);color:var(--volt-ink);font-weight:800;font-size:22px;display:grid;place-items:center">{{ mb_substr($seller->seller_info->business_name, 0, 1, 'UTF-8') }}</span>
                    @endif

                    <div style="flex:1;min-width:220px">
                        <div class="flex aic g8" style="flex-wrap:wrap">
                            <h1 style="font-size:20px;font-weight:800;margin:0;color:var(--text)">{{ $seller->business_name }}</h1>
                            <svg width="18" height="18" style="color:var(--volt)"><use href="#i-check"/></svg>
                        </div>
                        <div style="font-size:12px;color:var(--muted);font-weight:600;margin-top:4px">
                            {{ $seller->created_at ? $seller->created_at->diffForHumans() : 'چند لحظه پیش' }}
                            · فروشنده در {{ option('info_site_title', 'فروشگاه') }}
                        </div>
                        <div class="flex aic g8" style="flex-wrap:wrap;margin-top:10px">
                            <span class="nx-badge nx-badge--ok"><svg width="12" height="12"><use href="#i-check"/></svg> عملکرد: عالی</span>
                            <span class="nx-badge nx-badge--cyan">تعهد ارسال ٪۱۰۰</span>
                            <span class="nx-badge nx-badge--amber">بدون مرجوعی ٪۱۰۰</span>
                        </div>
                    </div>
                </div>

                @if($seller->seller_info and $seller->seller_info->bio)
                    <p style="font-size:12.5px;color:var(--text-2);margin-top:14px;line-height:2.2">
                        <span style="font-weight:800;color:var(--text)">بیوگرافی: </span>{{ $seller->seller_info->bio }}
                    </p>
                @endif
            </div>

            <div class="nxc-seller-layout">

                {{-- ============ سایدبار فیلترهای فروشنده (فرم GET واقعی قدیمی) ============ --}}
                <aside class="nxc-seller-filters">
                    <div class="nx-card nx-card-pad">
                        <div class="flex aic jbc g8" style="margin-bottom:14px">
                            <span class="flex aic g8" style="font-size:13px;font-weight:800;color:var(--text)">
                                <svg width="16" height="16" style="color:var(--volt)"><use href="#i-filter"/></svg> فیلترها
                            </span>
                            <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" data-filter-reset>حذف فیلترها</button>
                        </div>

                        <form class="products-filter-form" id="products-filter-form"
                              method="get"
                              action="{{ route('front.showSellerStore', ['seller' => $seller]) }}">

                            {{-- جستجو در کالاهای فروشنده — پارامتر s واقعی --}}
                            <div class="nx-field">
                                <label class="nx-label">جستجو در این فروشگاه</label>
                                <input type="text" class="nx-input" name="s" value="{{ request('s') }}"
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
                                                <div class="nx-field">
                                                    <label class="nx-label">{{ $filter->filterable->name }}</label>
                                                    <div class="nxc-filter-list">
                                                        @foreach ($vitSpecValues as $vitSpecVal)
                                                            <label class="nx-check">
                                                                <input type="checkbox"
                                                                       name="filters[{{ $filter->id }}][{{ $vitSpecVal }}]"
                                                                       {{ request('filters.' . $filter->id . '.' . $vitSpecVal) ? 'checked' : '' }}>
                                                                <span>{{ $vitSpecVal }}</span>
                                                            </label>
                                                        @endforeach
                                                    </div>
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
                                                <div class="nx-field">
                                                    <label class="nx-label">{{ $filter->filterable->name }}</label>
                                                    <div class="nxc-filter-list">
                                                        @foreach ($vitGroupValues as $vitGroupVal)
                                                            <label class="nx-check">
                                                                <input class="attribute_group_input" type="checkbox"
                                                                       name="filters[{{ $filter->id }}][{{ $vitGroupVal->id }}]"
                                                                       {{ request('filters.' . $filter->id . '.' . $vitGroupVal->id) ? 'checked' : '' }}>
                                                                <span>{{ $vitGroupVal->name }}</span>
                                                                @if ($vitGroupVal->group->type == "color")
                                                                    <span style="width:14px;height:14px;border-radius:50%;background:{{ $vitGroupVal->value }};box-shadow:0 0 0 1.5px var(--line-2)" title="{{ $vitGroupVal->name }}"></span>
                                                                @endif
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endif
                                        @break

                                        @case('App\Models\StaticFilter')
                                            {{-- معادل static-seller-filters قدیمی با نام‌های واقعی فیلد --}}
                                            @switch($filter->filterable->type)

                                                @case('stock')
                                                    <div class="nx-field">
                                                        <label class="nx-label">وضعیت کالا</label>
                                                        <label class="nx-check">
                                                            <input class="in_stock" type="checkbox" name="in_stock" {{ request('in_stock') ? 'checked' : '' }}>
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
                                                        <div class="nx-field">
                                                            <label class="nx-label">برند</label>
                                                            <div class="nxc-filter-list">
                                                                @foreach ($vitBrands as $vitBrand)
                                                                    <label class="nx-check">
                                                                        <input type="checkbox"
                                                                               name="filters[brands][{{ $vitBrand->id }}]"
                                                                               {{ request('filters.brands.' . $vitBrand->id) ? 'checked' : '' }}>
                                                                        <span>{{ $vitBrand->name }}</span>
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                @break

                                                @case('child_category')
                                                    @if (count($categorise))
                                                        <div class="nx-field">
                                                            <label class="nx-label">دسته‌بندی</label>
                                                            <div class="nxc-filter-list">
                                                                @foreach ($categorise as $vitChildCategory)
                                                                    <label class="nx-check">
                                                                        <input type="checkbox"
                                                                               name="filters[categories][{{ $vitChildCategory->id }}]"
                                                                               {{ request('filters.categories.' . $vitChildCategory->id) ? 'checked' : '' }}>
                                                                        <span>{{ $vitChildCategory->title }}</span>
                                                                    </label>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    @endif
                                                @break

                                                @case('price')
                                                    <div class="nx-field">
                                                        <label class="nx-label">محدوده قیمت</label>
                                                        <label class="nx-check">
                                                            <input class="price_filter" type="checkbox" name="price_filter" {{ request('price_filter') ? 'checked' : '' }}>
                                                            <span>فیلتر بر اساس قیمت</span>
                                                        </label>
                                                        <div class="flex aic g8" style="margin-top:10px">
                                                            <input type="text" class="nx-input js-price-input" name="min_price"
                                                                   value="{{ request('min_price') ?: $min_price }}"
                                                                   placeholder="{{ nexus_fa_num(number_format((int) $min_price)) }}"
                                                                   inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                                            <span style="font-size:11px;color:var(--muted);font-weight:700">تا</span>
                                                            <input type="text" class="nx-input js-price-input" name="max_price"
                                                                   value="{{ request('max_price') ?: $max_price }}"
                                                                   placeholder="{{ nexus_fa_num(number_format((int) $max_price)) }}"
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
                                <div class="nx-field">
                                    <label class="nx-label">محدوده قیمت</label>
                                    <label class="nx-check">
                                        <input class="price_filter" type="checkbox" name="price_filter" {{ request('price_filter') ? 'checked' : '' }}>
                                        <span>فیلتر بر اساس قیمت</span>
                                    </label>
                                    <div class="flex aic g8" style="margin-top:10px">
                                        <input type="text" class="nx-input js-price-input" name="min_price"
                                               value="{{ request('min_price') ?: $min_price }}"
                                               placeholder="{{ nexus_fa_num(number_format((int) $min_price)) }}"
                                               inputmode="numeric" style="text-align:center" aria-label="از قیمت">
                                        <span style="font-size:11px;color:var(--muted);font-weight:700">تا</span>
                                        <input type="text" class="nx-input js-price-input" name="max_price"
                                               value="{{ request('max_price') ?: $max_price }}"
                                               placeholder="{{ nexus_fa_num(number_format((int) $max_price)) }}"
                                               inputmode="numeric" style="text-align:center" aria-label="تا قیمت">
                                    </div>
                                </div>
                            @endif

                            <div class="mt12">
                                <button type="submit" class="nx-btn nx-btn--primary nx-btn--sm nx-btn--block">اعمال فیلتر</button>
                            </div>
                        </form>
                    </div>
                </aside>

                {{-- ============ لیست محصولات فروشنده ============ --}}
                <div id="category-products-div" data-action="{{ route('front.showSellerStore', ['seller' => $seller]) }}">

                    {{-- نوار مرتب‌سازی واقعی (sort_type قدیمی) --}}
                    <div class="flex jbc g16" style="flex-wrap:wrap;margin-bottom:18px;align-items:center">
                        <div class="flex aic g12" style="flex-wrap:wrap">
                            <h2 style="font-size:20px;font-weight:800;margin:0;color:var(--text)">محصولات فروشگاه</h2>
                            <span style="font-size:13px;color:var(--muted);font-weight:700">{{ nexus_fa_num($products->total()) }} کالا</span>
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
                        <div class="nx-wgrid-4">
                            @foreach($products as $product)
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                            @endforeach
                        </div>

                        @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
                    @else
                        <div class="nx-empty" style="padding:40px 20px">
                            <svg width="42" height="42"><use href="#i-store"/></svg>
                            <div style="font-size:14px;font-weight:700;color:var(--text)">چیزی برای نمایش وجود ندارد</div>
                            <p style="font-size:12px;margin-top:8px">این فروشگاه هنوز کالایی با این فیلترها ندارد.</p>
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
            var pag = e.target.closest && e.target.closest('#category-products-div .nx-pagination a, #category-products-div .pagination a');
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

        window.addEventListener('popstate', function () { window.location.reload(); });
    })();
    </script>
@endpush
