{{-- =====================================================================
     NexusTheme — پاسخ AJAX جستجوی زندهٔ هدر (front.products.ajax_search)
     ------------------------------------------------------------
     رندر سمت سرور (ProductController::ajax_search → {html: ...}).
     جستجوی زندهٔ اصلی تم با fetch از front.products.suggest
     انجام می‌شود (nx-app.js → #nxSuggestResults)؛ این ویو فال‌بک سرور
     همان endpoint قدیمی است و مارک‌آپش با زبان قالب NEXSU هماهنگ شده:
       • سکشن‌ها: .nx-search-sec + عنوان <b>
       • آیتم‌ها: a.nx-search-item (تک‌خطی با تصویر ۳۴px)
       • «مشاهده همه نتایج»: a.nx-search-item وسط‌چین با وزن ۸۰۰
       • حالت خالی: .nx-empty
     متغیرهای قدیمی کنترلر عیناً حفظ شده‌اند:
     $searchTerm, $products (id,title,slug,image,sell),
     $categories (id,title,slug), $brand (id,name,slug,image),
     $brand_categories (id/title/slug)
     ===================================================================== --}}
@php
    $searchTerm = $searchTerm ?? '';
@endphp

@if(isset($products) && $products->count())
    <div class="nx-search-sec">
        <b>محصولات</b>
        @foreach($products as $product)
            <a href="{{ route('front.products.show', ['product' => $product->id ?? $product]) }}" class="nx-search-item">
                <img src="{{ !empty($product->image) ? asset($product->image) : asset('/no-image-product.svg') }}"
                     alt="{{ $product->title ?? '' }}" loading="lazy" decoding="async"
                     style="width:34px;height:34px;object-fit:contain;border-radius:8px">
                <div style="flex:1"><b>{{ $product->title ?? '' }}</b></div>
                <svg width="14" height="14" style="color:var(--muted)"><use href="#i-chev-left"/></svg>
            </a>
        @endforeach
    </div>
@endif

@if(isset($categories) && $categories->count())
    <div class="nx-search-sec">
        <b>دسته‌بندی‌ها</b>
        <div class="nx-search-tags">
            @foreach($categories as $category)
                @if(is_object($category))
                    <a href="{{ route('front.products.category-products', $category->slug ?? ($category->id ?? '')) }}" class="nx-chip">
                        <svg width="12" height="12"><use href="#i-grid"/></svg>
                        {{ $category->title ?? '' }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
@endif

@if(isset($brand) && $brand && is_object($brand))
    <div class="nx-search-sec">
        <b>برند</b>
        <a href="{{ route('front.brands.show', $brand->slug ?? ($brand->id ?? '')) }}" class="nx-search-item">
            <svg width="15" height="15" style="color:var(--amber)"><use href="#i-tag"/></svg>
            <div style="flex:1"><b>همه کالاهای برند {{ $brand->name ?? '' }}</b></div>
            <svg width="14" height="14" style="color:var(--muted)"><use href="#i-chev-left"/></svg>
        </a>
    </div>
@endif

@php
    $brandCategories = (isset($brand_categories) && is_array($brand_categories)) ? $brand_categories : [];
@endphp
@if(count($brandCategories))
    <div class="nx-search-sec">
        <b>دسته‌های مرتبط با برند</b>
        <div class="nx-search-tags">
            @foreach($brandCategories as $brandCategory)
                @if(is_object($brandCategory))
                    <a href="{{ route('front.products.index') }}?q={{ urlencode($brandCategory->title ?? '') }}" class="nx-chip">
                        {{ $brandCategory->title ?? '' }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
@endif

@if(trim($searchTerm) !== '')
    <a href="{{ route('front.products.index') }}?q={{ urlencode($searchTerm) }}" class="nx-search-item" style="justify-content:center;color:var(--volt);font-weight:800">
        مشاهده همه نتایج «{{ $searchTerm }}»
        <svg width="14" height="14"><use href="#i-chev-left"/></svg>
    </a>
@else
    <div class="nx-empty">نتیجه‌ای یافت نشد</div>
@endif
