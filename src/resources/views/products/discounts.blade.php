@extends('front::layouts.master', ['title' => 'محصولات تخفیف دار'])

@section('content')
    @php
        /* NexusTheme — دیوار تخفیف: گرید محصولات تخفیف‌دار واقعی کنترلر
           با هدر nx-sec-head + کارت آمادهٔ nx-pcard + صفحه‌بندی nx */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'تخفیف‌دارها', 'u' => null],
        ];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-block:26px 0" data-reveal>
        <div class="nx-container">

            <div class="nx-sec-head">
                <div>
                    <span class="nx-sec-tag">DISCOUNT WALL</span>
                    <h2 class="nx-sec-title" style="font-size:24px">همه محصولات تخفیف‌دار</h2>
                    <div class="nx-sec-sub">{{ nexus_fa_num($products->total()) }} کالا با قیمت باورنکردنی</div>
                </div>
                <a class="nx-sec-link" href="{{ route('front.products.specials') }}">
                    شگفت‌انگیزها <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                </a>
            </div>

            @if($products->count())
                <div class="nx-pgrid nx-pgrid--wide">
                    @foreach($products as $product)
                        @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                    @endforeach
                </div>

                @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
            @else
                <div class="nx-empty">
                    <svg><use href="#i-percent"/></svg>
                    <b>فعلاً کالای تخفیف‌داری نداریم</b>
                    <p>به‌زودی جشنوارهٔ تخفیف بعدی شروع می‌شود؛ منتظر باشید.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
