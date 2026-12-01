{{-- =====================================================================
    VITRIN Theme — پاسخ AJAX جستجوی زندهٔ هدر (front.products.ajax_search)
    ------------------------------------------------------------
    رندر سمت سرور (ProductController::ajax_search → {html: ...}).
    جستجوی زندهٔ اصلی تم ویترین با fetch از front.products.suggest
    انجام می‌شود و JS اورلی (theme.js → .srch-ov → سکشن
    [data-srch-results] → [data-srch-resbody]) چیپ‌ها را خودش می‌سازد؛
    این ویو فال‌بک سرور همان endpoint قدیمی است و مارک‌آپش عیناً با
    ساختار نتایج اورلی قالب هماهنگ شده:
      • سکشن‌ها: .srch-sec + هدر .sst (آیکون + عنوان)
      • آیتم‌ها: a.schip (تک‌خطی با آیکون/تصویر ۳۴px + فلش #i-chevl)
      • «مشاهده همه نتایج»: a.schip وسط‌چین با وزن ۸۰۰
      • حالت خالی: .srch-empty
    متغیرهای قدیمی کنترلر عیناً حفظ شده‌اند:
    $searchTerm, $products (id,title,slug,image,sell),
    $categories (id,title,slug), $brand (id,name,slug,image),
    $brand_categories (id/title/slug)
    ===================================================================== --}}
@php
    $searchTerm = $searchTerm ?? '';
@endphp

@if(isset($products) && $products->count())
    <section class="srch-sec">
        <header><span class="sst"><svg class="ic ic15"><use href="#i-basket"/></svg> محصولات</span></header>
        <div class="srch-pop" style="display:flex;flex-direction:column;gap:6px;align-items:stretch">
            @foreach($products as $product)
                <a href="{{ route('front.products.show', ['product' => $product->id ?? $product]) }}" class="schip" style="justify-content:flex-start">
                    <img src="{{ !empty($product->image) ? asset($product->image) : asset('/no-image-product.svg') }}"
                         alt="{{ $product->title ?? '' }}" loading="lazy" decoding="async"
                         style="width:34px;height:34px;object-fit:contain;border-radius:8px">
                    <span style="flex:1;text-align:right">{{ $product->title ?? '' }}</span>
                    <svg class="ic ic13"><use href="#i-chevl"/></svg>
                </a>
            @endforeach
        </div>
    </section>
@endif

@if(isset($categories) && $categories->count())
    <section class="srch-sec">
        <header><span class="sst"><svg class="ic ic15"><use href="#i-grid"/></svg> دسته‌بندی‌ها</span></header>
        <div class="srch-pop" style="display:flex;flex-direction:column;gap:6px;align-items:stretch">
            @foreach($categories as $category)
                @if(is_object($category))
                    <a href="{{ route('front.products.category-products', $category->slug ?? ($category->id ?? '')) }}"
                       class="schip" style="justify-content:flex-start">
                        <svg class="ic ic14 red"><use href="#i-grid"/></svg>
                        <span style="flex:1;text-align:right">{{ $category->title ?? '' }}</span>
                        <svg class="ic ic13"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            @endforeach
        </div>
    </section>
@endif

@if(isset($brand) && $brand && is_object($brand))
    <section class="srch-sec">
        <header><span class="sst"><svg class="ic ic15"><use href="#i-award"/></svg> برند</span></header>
        <div class="srch-pop" style="display:flex;flex-direction:column;gap:6px;align-items:stretch">
            <a href="{{ route('front.brands.show', $brand->slug ?? ($brand->id ?? '')) }}" class="schip" style="justify-content:flex-start">
                <svg class="ic ic14 gold"><use href="#i-tag"/></svg>
                <span style="flex:1;text-align:right">همه کالاهای برند {{ $brand->name ?? '' }}</span>
                <svg class="ic ic13"><use href="#i-chevl"/></svg>
            </a>
        </div>
    </section>
@endif

@php
    $brandCategories = (isset($brand_categories) && is_array($brand_categories)) ? $brand_categories : [];
@endphp
@if(count($brandCategories))
    <section class="srch-sec">
        <header><span class="sst"><svg class="ic ic15"><use href="#i-search"/></svg> دسته‌های مرتبط با برند</span></header>
        <div class="srch-pop" style="display:flex;flex-direction:column;gap:6px;align-items:stretch">
            @foreach($brandCategories as $brandCategory)
                @if(is_object($brandCategory))
                    <a href="{{ route('front.products.index') }}?q={{ urlencode($brandCategory->title ?? '') }}"
                       class="schip" style="justify-content:flex-start">
                        <svg class="ic ic14 red"><use href="#i-search"/></svg>
                        <span style="flex:1;text-align:right">{{ $brandCategory->title ?? '' }}</span>
                        <svg class="ic ic13"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            @endforeach
        </div>
    </section>
@endif

@if(trim($searchTerm) !== '')
    <a href="{{ route('front.products.index') }}?q={{ urlencode($searchTerm) }}" class="schip" style="justify-content:center;font-weight:800">
        مشاهده همه نتایج «{{ $searchTerm }}»
        <svg class="ic ic13"><use href="#i-chevl"/></svg>
    </a>
@else
    <div class="srch-empty">نتیجه‌ای یافت نشد</div>
@endif
