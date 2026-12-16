{{-- =====================================================================
     NexusTheme — صفحهٔ مقایسهٔ محصول — زبان طراحی قالب NEXSU (اسکلت nx-cmp-*)
     ---------------------------------------------------------------------------
     منطق قدیمی (ProductController::compare) عیناً حفظ شده:
       • متغیرها: $groups (SpecificationGroup) و $products (۲/۳ محصول)
       • حلقهٔ مشخصات: \DB::table('product_specification') per group +
         unique('specification_id') + مقدار هر محصول یا «-»
       • حذف از مقایسه: remove_id_from_url($product->id)
       • افزودن کالا: مودال #compareModal (front::products.partials.compare-modal)
         با فرم #compare-products-form → POST route('front.products.similar-compare')
         (پاسخ HTML با .products-row جایگزین می‌شود — همان رفتار compare.js قدیمی)
       • شرط $products->count() < 3 برای نمایش دکمهٔ افزودن + include مودال
       • دیتای مودال: $similar_products (همان کوئری قدیمی) + current_url
       • هایلایت تفاوت/برابری مقادیر هر ردیف (فاز ۲۸۷) عیناً حفظ شده
     نکته: کاشی/دکمهٔ افزودن با هوک اختصاصی data-vit-open-modal="#compareModal"
     مودال را باز می‌کنند (پارشیال compare-modal خودش سیم‌کشی کامل دارد؛
     عمداً از data-bs-toggle استفاده نمی‌شود تا شیم بوت‌استرپ مسترلیوت
     backdrop نسازد). استایل‌های nx-cmp-* در extra-products.css تعریف شده‌اند.
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => 'مقایسه محصول'])

@push('meta')
    <meta name="robots" content="noindex, nofollow" />
    <meta name="googlebot" content="noindex">
@endpush

@section('content')
    @php
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'مقایسه محصول', 'u' => null],
        ];
        /* فاز ۲۸۷ — ستون‌بندی گرید دیگر به تعداد محصولات وابسته نیست؛
           همیشه ۴ ستون ثابت (کاشی افزودن + تا ۳ کالا) فقط با CSS کنترل می‌شود
           تا کارت‌ها کوچک بمانند و دست‌کم ۴ تا در یک ردیف جا شوند. */
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-top:16px" data-reveal>
        <div class="nx-container">

            <div class="nx-sec-head">
                <div>
                    <span class="nx-sec-tag">HEAD TO HEAD</span>
                    <h2 class="nx-sec-title" style="font-size:24px">مقایسه محصول</h2>
                    <div class="nx-sec-sub">مشخصات فنی کالاهای انتخاب‌شده را کنار هم ببینید؛ تفاوت‌ها هایلایت می‌شوند</div>
                </div>
                <a class="nx-sec-link" href="{{ route('front.products.index') }}">
                    ادامه خرید <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                </a>
            </div>

            <div class="nx-card nx-card-pad js-product mt24">

                {{-- ============ سربرگ کارت‌ها (جایگزین thead جدول قدیمی) ============ --}}
                <div class="nx-cmp-grid">
                    <div class="nx-cmp-col">
                        @if ($products->count() < 3)
                            <div class="nx-cmp-add" data-vit-open-modal="#compareModal" role="button" tabindex="0"
                                 aria-label="افزودن کالا به مقایسه">
                                <span class="nx-cmp-ico"><svg width="22" height="22"><use href="#i-plus"/></svg></span>
                                <p class="nx-note chint">برای افزودن محصول کلیک کنید</p>
                                <button type="button" class="nx-btn nx-btn--primary nx-btn--sm chbtn"
                                        tabindex="-1">افزودن کالا به مقایسه</button>
                            </div>
                        @endif
                    </div>
                    @foreach ($products as $product)
                        <div class="nx-cmp-col">
                            <div class="nx-cmp-product">
                                @if ($products->count() > 1)
                                    <a href="{{ remove_id_from_url($product->id) }}" class="nx-cmp-remove"
                                       title="حذف از مقایسه" aria-label="حذف از مقایسه">
                                        <svg width="12" height="12"><use href="#i-x"/></svg>
                                    </a>
                                @endif
                                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="nx-cmp-img">
                                    <img src="{{ $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                         loading="lazy" decoding="async" alt="{{ $product->title }}">
                                </a>
                                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="nx-cmp-title">{{ $product->title }}</a>
                                <span class="nx-cmp-cat">{{ $product->category->title ?? '' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ============ ردیف دکمه‌های خرید (جایگزین tr آخر جدول قدیمی) ============ --}}
                <div class="nx-cmp-cta">
                    <div class="nx-cmp-lbl"><span>خرید</span></div>
                    @foreach ($products as $product)
                        <a class="nx-btn nx-btn--primary" href="{{ route('front.products.show', ['product' => $product]) }}">
                            <svg width="16" height="16"><use href="#i-cart"/></svg> <span class="ctatxt">مشاهده و خرید</span>
                        </a>
                    @endforeach
                </div>

                {{-- ============ جدول مشخصات — همان حلقهٔ قدیمی ============ --}}
                @foreach ($groups as $group)
                    <div class="nx-spec-group"><svg><use href="#i-package"/></svg> {{ $group->name }}</div>

                    @php
                        $specifications = \DB::table('product_specification')
                            ->where('specification_group_id', $group->id)
                            ->whereIn('product_id', $products->pluck('id'))
                            ->orderBy('group_ordering')
                            ->get();
                    @endphp

                    <div class="nx-spec-table-wrap">
                        <table class="nx-table nx-cmp-table">
                            <tbody>
                                @foreach ($specifications->unique('specification_id') as $specification)
                                    @php
                                        $spec = \DB::table('specifications')->find($specification->specification_id);
                                        /* فاز ۲۸۷ — مقدار هر محصول یک‌بار محاسبه می‌شود؛
                                           تفاوت مقادیر هایلایت و برابری‌شان کم‌رنگ می‌شود */
                                        $cmpVals = [];
                                        foreach ($products as $cmpP) {
                                            $cv = $specifications
                                                ->where('specification_id', $spec->id)
                                                ->where('product_id', $cmpP->id)
                                                ->first();
                                            $cmpVals[$cmpP->id] = $cv ? trim((string) $cv->value) : '-';
                                        }
                                        $cmpPresent = array_values(array_filter($cmpVals, function ($x) {
                                            return $x !== '' && $x !== '-';
                                        }));
                                        $cmpHasDiff = $products->count() > 1
                                            && count($cmpPresent) > 1
                                            && count(array_unique($cmpPresent)) > 1;
                                        $cmpAllSame = $products->count() > 1 && ! $cmpHasDiff && count($cmpPresent) > 1;
                                    @endphp

                                    <tr>
                                        <th>{{ $spec->name }}</th>

                                        @foreach ($products as $product)
                                            <td class="{{ $cmpHasDiff ? 'nx-cmp-diff' : ($cmpAllSame ? 'nx-cmp-same' : '') }}"
                                                dir="auto">{{ $cmpVals[$product->id] }}</td>
                                        @endforeach

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

            </div>

        </div>
    </section>

    {{-- ============ مودال افزودن محصول (پارشیال nx، خودش سیم‌کشی کامل دارد) ============ --}}
    @if ($products->count() < 3)
        @php
            $similar_products = \App\Models\Product::whereNotIn('id', $products->pluck('id'))
                ->where('spec_type_id', $products->first()->spec_type_id)
                ->orderByStock()
                ->take(12)
                ->get();
        @endphp

        @include('front::products.partials.compare-modal', [
            'similar_products' => $similar_products,
            'current_url' => url()->current(),
        ])
    @endif
@endsection
