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
     ایجکسی front.products.similar-compare با گارد data-vitWired)؛ از فاز ۲۸۷
     دکمه/کاشی این صفحه با هوک اختصاصی data-vit-open-modal مودال را باز می‌کنند
     — نه با data-bs-toggle="modal" — تا شیم بوت‌استرپِ مسترلیوت، backdrop
     تیرهٔ سراسری (z-index 9998) روی مودال نسازد (باگ «کاور تیره روی مودال»).
     ===================================================================== --}}
@extends('front::layouts.master', ['title' => 'مقایسه محصول'])

@push('meta')
    <meta name="robots" content="noindex, nofollow" />
    <meta name="googlebot" content="noindex">
@endpush

@push('styles')
    <style>
        /* =====================================================================
           فاز ۲۸۷ — بازطراحی مدرن صفحهٔ مقایسه
           ---------------------------------------------------------------------
           • گرید همیشه ۴ ستون (خانهٔ «افزودن کالا» + تا ۳ کالا) تا کارت‌ها
             کوچک بمانند و دست‌کم ۴ تای آن‌ها در یک ردیف جا شود — در خواست
             کاربر: «کارت‌های تصویر کوچک‌تر شود که حداقل ۴ تا در یک ردیف جا بگیرد».
           • کاشیِ «افزودن» خودش کلیک‌پذیر است (هوک data-vit-open-modal؛
             دکمهٔ داخلش فقط نمایشی است و کلیک به کاشی حباب می‌خورد).
           • ستون‌ها با minmax(0,1fr) — در موبایل هم ۴ ستون با کارت فشرده.
           ===================================================================== */
        .cmp-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; align-items: stretch; margin-bottom: 14px; }
        .cmp-col { min-width: 0; }
        .cmp-product {
            border: 1.5px solid var(--line); border-radius: 18px; background: var(--card); padding: 12px;
            position: relative; display: flex; flex-direction: column; gap: 8px;
            transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
        }
        .cmp-product:hover { transform: translateY(-3px); border-color: var(--red-soft); box-shadow: var(--shadow-card); }
        .cmp-product .cimg { display: block; aspect-ratio: 1; border-radius: 14px; background: var(--soft); overflow: hidden; }
        .cmp-product .cimg img { width: 100%; height: 100%; object-fit: contain; transition: transform .25s ease; }
        .cmp-product:hover .cimg img { transform: scale(1.05); }
        .cmp-product .ctitle { font-size: 12px; font-weight: 800; color: var(--ink); line-height: 1.8; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; transition: color .2s; }
        .cmp-product:hover .ctitle { color: var(--red); }
        .cmp-product .ccat { font-size: 10.5px; font-weight: 700; color: var(--sub); display: -webkit-box; -webkit-line-clamp: 1; -webkit-box-orient: vertical; overflow: hidden; }
        .cmp-remove { position: absolute; top: 8px; inset-inline-start: 8px; width: 26px; height: 26px; border-radius: 9px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; transition: all .2s; z-index: 2; }
        .cmp-remove:hover { background: var(--red); color: #fff; }
        .cmp-add {
            border: 1.5px dashed var(--line); border-radius: 18px; background: var(--soft); height: 100%;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;
            padding: 14px; text-align: center; cursor: pointer; transition: all .2s ease;
        }
        .cmp-add:hover { border-color: var(--red); background: var(--red-soft); }
        .cmp-add .cico { width: 52px; height: 52px; border-radius: 16px; background: var(--red-soft); color: var(--red); display: grid; place-items: center; transition: all .2s ease; }
        .cmp-add:hover .cico { background: var(--red); color: #fff; transform: scale(1.06); }
        .cmp-add .chbtn { pointer-events: none; }  /* کلیک روی دکمه به کاشیِ کلیک‌پذیر حباب می‌خورد */
        .cmp-cta { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-top: 2px; }
        .cmp-cta .clbl { display: flex; align-items: center; }
        .cmp-cta .clbl span { font-size: 12px; font-weight: 800; color: var(--sub); }
        .cmp-cta .btn { justify-content: center; }

        /* جدول مشخصات — هایلایت تفاوت‌ها (مقایسهٔ مدرن) */
        .cmp-table td.cmp-diff { color: var(--ink); font-weight: 800; background: rgba(230, 46, 77, .05); }
        .cmp-table td.cmp-same { color: #9b95a6; }

        @media (max-width: 860px) {
            /* موبایل: همان ۴ ستون — کارت فشرده تا حداقل ۴ تا در یک ردیف جا شود */
            .cmp-grid { gap: 8px; margin-bottom: 10px; }
            .cmp-product { padding: 8px; border-radius: 14px; gap: 6px; }
            .cmp-product .cimg { border-radius: 10px; }
            .cmp-product .ctitle { font-size: 9.5px; line-height: 1.7; }
            .cmp-product .ccat { display: none; }
            .cmp-remove { width: 22px; height: 22px; border-radius: 7px; }
            .cmp-remove .ic { width: 10px; height: 10px; }
            .cmp-add { border-radius: 14px; padding: 8px; gap: 8px; }
            .cmp-add .cico { width: 42px; height: 42px; border-radius: 13px; }
            .cmp-add .chint, .cmp-add .chbtn { display: none; }  /* کاشی خودش کلیک‌پذیر است */
            .cmp-cta { gap: 8px; }
            .cmp-cta .btn { padding-inline: 0; }
            .cmp-cta .ctatxt { display: none; }  /* دکمهٔ خرید فقط آیکونی */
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
        /* فاز ۲۸۷ — ستون‌بندی گرید دیگر به تعداد محصولات وابسته نیست؛
           همیشه ۴ ستون ثابت (کاشی افزودن + تا ۳ کالا) فقط با CSS کنترل می‌شود
           تا کارت‌ها کوچک بمانند و دست‌کم ۴ تا در یک ردیف جا شوند. */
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
                <div class="cmp-grid">
                    <div class="cmp-col">
                        @if ($products->count() < 3)
                            <div class="cmp-add" data-vit-open-modal="#compareModal" role="button" tabindex="0"
                                 aria-label="افزودن کالا به مقایسه">
                                <span class="cico"><svg class="ic ic22"><use href="#i-plus"/></svg></span>
                                <p class="fs12 sub fw7 chint">برای افزودن محصول کلیک کنید</p>
                                <button type="button" class="btn btn-red btn-sm chbtn"
                                        tabindex="-1">افزودن کالا به مقایسه</button>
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
                <div class="cmp-cta">
                    <div class="clbl"><span>خرید</span></div>
                    @foreach ($products as $product)
                        <a class="btn btn-red" href="{{ route('front.products.show', ['product' => $product]) }}">
                            <svg class="ic ic16"><use href="#i-cart"/></svg> <span class="ctatxt">مشاهده و خرید</span>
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
                                        <td class="{{ $cmpHasDiff ? 'cmp-diff' : ($cmpAllSame ? 'cmp-same' : '') }}"
                                            dir="auto">{{ $cmpVals[$product->id] }}</td>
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
