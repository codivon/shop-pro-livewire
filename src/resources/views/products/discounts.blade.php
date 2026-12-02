@extends('front::layouts.master', ['title' => 'محصولات تخفیف دار'])

@section('content')
    @php
        /* VITRIN — دیوار تخفیف: گرید محصولات تخفیف‌دار واقعی کنترلر
           با هدر sec-head قالب + کارت آمادهٔ pcard (نشان poff خودکار) + صفحه‌بندی */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'تخفیف‌دارها', 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap wrap-shop">

            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-percent"/></svg></span>
                    <div>
                        <h2 class="sec-title">همه محصولات تخفیف‌دار</h2>
                        <div class="sec-sub">{{ vitrin_fa_num($products->total()) }} کالا با قیمت باورنکردنی</div>
                    </div>
                </div>
                <a class="sec-more" href="{{ route('front.products.specials') }}">
                    شگفت‌انگیزها <svg class="ic ic14"><use href="#i-chevl"/></svg>
                </a>
            </div>

            @if($products->count())
                <div class="grid gc4 pgrid">
                    @foreach($products as $product)
                        @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                    @endforeach
                </div>

                @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
            @else
                <div class="empty-state">
                    <div class="eico"><svg class="ic ic32"><use href="#i-percent"/></svg></div>
                    <div class="fs14 fw8">فعلاً کالای تخفیف‌داری نداریم</div>
                    <p class="fs12 sub mt8">به‌زودی جشنوارهٔ تخفیف بعدی شروع می‌شود؛ منتظر باشید.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
