@php
    $brandName = $brand->name_fa ? $brand->name_fa : $brand->name;
@endphp
@extends('front::layouts.master', ['title' => $brandName])

@push('meta')
    <meta property="og:title" content="{{ $brand->name }}" />
    <link rel="canonical" href="{{ route('front.brands.show', ['brand' => $brand]) }}" />
@endpush

@section('content')
    @php
        /* VITRIN — صفحهٔ برند: هدر برند (لوگو/نام واقعی) + گرید کارت محصولات + صفحه‌بندی */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'برند ' . $brandName, 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">

            {{-- هدر برند — لوگوی واقعی؛ اگر نبود نشان حرف اول برند --}}
            <div class="card r20 p16 mb16">
                <div class="row g14 wrap-f">
                    @if ($brand->image)
                        <img src="{{ vitrin_img($brand->image, 200, 200) }}" alt="{{ $brandName }}"
                             loading="eager" decoding="async"
                             style="height:56px;max-width:150px;object-fit:contain">
                    @else
                        <span class="avatar av-64" style="background:var(--grad-red)">{{ mb_substr(trim($brandName), 0, 1) }}</span>
                    @endif
                    <div>
                        <h1 class="fs20 fw9">همه محصولات برند {{ $brandName }}</h1>
                        <div class="fs12 sub fw7 mt4">{{ vitrin_fa_num($products->total()) }} کالا</div>
                    </div>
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
                <div class="empty-state">
                    <div class="eico"><svg class="ic ic32"><use href="#i-tag"/></svg></div>
                    <div class="fs14 fw8">محصولی از این برند پیدا نشد</div>
                    <p class="fs12 sub mt8">از دسته‌بندی‌ها یا جستجوی بالای صفحه استفاده کنید.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
