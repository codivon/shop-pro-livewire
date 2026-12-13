{{-- =====================================================================
     VITRIN Theme — صفحهٔ مقایسهٔ محصول (بازنویسی بر پایهٔ کلاس‌های قالب ویترین)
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
     نکته: پارشیال compare-modal خودش سیم‌کشی کامل دارد (باز/بستن + سابمیت
     ایجکسی front.products.similar-compare با گارد data-vitWired)؛ دکمهٔ این
     صفحه با هوک‌های قدیمی data-bs-toggle/target مودال را باز می‌کند.
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => 'مقایسه محصول'])

@push('meta')
    <meta name="robots" content="noindex, nofollow" />
    <meta name="googlebot" content="noindex">
@endpush

@push('styles')
    <style>
        /* گرید مقایسه — ستون اول: جای «افزودن کالا» / برچسب ویژگی‌ها */
        .cmp-grid { display: grid; gap: 12px; align-items: stretch; margin-bottom: 6px; }
        .cmp-col { min-width: 0; }
        .cmp-product { border: 1.5px solid var(--line); border-radius: 18px; background: var(--card); padding: 14px; position: relative; display: flex; flex-direction: column; gap: 8px; }
        .cmp-product .cimg { display: block; aspect-ratio: 1; border-radius: 14px; background: var(--soft); overflow: hidden; }
        .cmp-product .cimg img { width: 100%; height: 100%; object-fit: contain; }
        .cmp-product .ctitle { font-size: 12.5px; font-weight: 800; color: var(--ink); line-height: 1.9; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .cmp-product .ccat { font-size: 11px; font-weight: 700; color: var(--sub); display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .cmp-remove { position: absolute; top: 10px; inset-inline-start: 10px; width: 30px; height: 30px; border-radius: 10px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; transition: all .2s; }
        .cmp-remove:hover { background: var(--red); color: #fff; }
        .cmp-add { border: 1.5px dashed var(--line); border-radius: 18px; background: var(--soft); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px; padding: 14px; text-align: center; }
        .cmp-add .cico { width: 52px; height: 52px; border-radius: 16px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; }
        .cmp-table th { width: 200px; }
        .cmp-table td { text-align: center; }
        .cmp-cta { display: grid; gap: 12px; margin-top: 16px; }
        .cmp-cta .clbl { display: flex; align-items: center; }
        .cmp-cta .clbl span { font-size: 12px; font-weight: 800; color: var(--sub); }
        @media (max-width: 860px) {
            .cmp-grid { grid-template-columns: 1fr !important; }
            .cmp-cta { grid-template-columns: 1fr !important; }
            .cmp-table { display: block; overflow-x: auto; }
        }
    </style>
@endpush

@section('content')
    @php
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'مقایسه محصول', 'u' => null],
        ];
        /* مثل جدول قدیمی: ستون اول (جای افزودن کالا) + ستون هر محصول */
        $vitCols = $products->count() + 1;
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">

            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
                    <div>
                        <h2 class="sec-title">مقایسه <span class="red">محصول</span></h2>
                        <div class="sec-sub">مشخصات فنی کالاهای انتخاب‌شده را کنار هم ببینید</div>
                    </div>
                </div>
                <a class="sec-more" href="{{ route('front.products.index') }}">
                    ادامه خرید <svg class="ic ic14"><use href="#i-chevl"/></svg>
                </a>
            </div>

            <div class="card r18 p20 js-product">

                {{-- ============ سربرگ کارت‌ها (جایگزین thead جدول قدیمی) ============ --}}
                <div class="cmp-grid" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
                    <div class="cmp-col">
                        @if ($products->count() < 3)
                            <div class="cmp-add">
                                <span class="cico"><svg class="ic ic22"><use href="#i-plus"/></svg></span>
                                <p class="fs12 sub fw7">برای افزودن محصول کلیک کنید</p>
                                <button type="button" class="btn btn-red btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#compareModal">افزودن کالا به مقایسه</button>
                            </div>
                        @endif
                    </div>
                    @foreach ($products as $product)
                        <div class="cmp-col">
                            <div class="cmp-product">
                                @if ($products->count() > 1)
                                    <a href="{{ remove_id_from_url($product->id) }}" class="cmp-remove"
                                       title="حذف از مقایسه" aria-label="حذف از مقایسه">
                                        <svg class="ic ic14"><use href="#i-x"/></svg>
                                    </a>
                                @endif
                                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="cimg">
                                    <img src="{{ $product->image ? vitrin_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                         loading="lazy" decoding="async" alt="{{ $product->title }}">
                                </a>
                                <a href="{{ route('front.products.show', ['product' => $product]) }}" class="ctitle">{{ $product->title }}</a>
                                <span class="ccat">{{ $product->category->title ?? '' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ============ ردیف دکمه‌های خرید (جایگزین tr آخر جدول قدیمی) ============ --}}
                <div class="cmp-cta" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
                    <div class="clbl"><span>خرید</span></div>
                    @foreach ($products as $product)
                        <a class="btn btn-red" href="{{ route('front.products.show', ['product' => $product]) }}">
                            <svg class="ic ic16"><use href="#i-cart"/></svg> مشاهده و خرید
                        </a>
                    @endforeach
                </div>

                {{-- ============ جدول مشخصات — همان حلقهٔ قدیمی ============ --}}
                @foreach ($groups as $group)
                    <div class="spec-group-title mt16"><svg class="ic ic16 red"><use href="#i-package"/></svg> {{ $group->name }}</div>

                    @php
                        $specifications = \DB::table('product_specification')
                            ->where('specification_group_id', $group->id)
                            ->whereIn('product_id', $products->pluck('id'))
                            ->orderBy('group_ordering')
                            ->get();
                    @endphp

                    <table class="spec-table cmp-table">
                        <tbody>
                            @foreach ($specifications->unique('specification_id') as $specification)
                                @php
                                    $spec = \DB::table('specifications')->find($specification->specification_id);
                                @endphp

                                <tr>
                                    <th>{{ $spec->name }}</th>

                                    @foreach ($products as $product)
                                        @php
                                            $specification_value = $specifications
                                                ->where('specification_id', $spec->id)
                                                ->where('product_id', $product->id)
                                                ->first();
                                        @endphp
                                        <td>{{ $specification_value ? $specification_value->value : '-' }}</td>
                                    @endforeach

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endforeach

            </div>

        </div>
    </section>

    {{-- ============ مودال افزودن محصول (پارشیال قدیمی دست‌نخورده) ============ --}}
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
