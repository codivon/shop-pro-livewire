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
        /* NexusTheme — صفحهٔ برند: هدر برند (لوگو/نام واقعی) + گرید کارت محصولات + صفحه‌بندی */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'برند ' . $brandName, 'u' => null],
        ];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section">
        <div class="nx-container">

            {{-- هدر برند — لوگوی واقعی؛ اگر نبود نشان حرف اول برند --}}
            <div class="nx-card nx-card-pad" style="margin-bottom:20px">
                <div class="flex aic g14" style="flex-wrap:wrap">
                    @if ($brand->image)
                        <img src="{{ nexus_img($brand->image, 200, 200) }}" alt="{{ $brandName }}"
                             loading="eager" decoding="async"
                             style="height:56px;max-width:150px;object-fit:contain">
                    @else
                        <span class="nxb-av nxb-av--lg" style="background:var(--grad-volt);color:var(--volt-ink)">{{ mb_substr(trim($brandName), 0, 1) }}</span>
                    @endif
                    <div>
                        <h1 style="font-size:20px;font-weight:900;color:var(--text)">همه محصولات برند {{ $brandName }}</h1>
                        <div class="nxb-side-note" style="margin-top:4px">{{ nexus_fa_num($products->total()) }} کالا</div>
                    </div>
                </div>
            </div>

            @if($products->count())
                <div class="nx-pgrid">
                    @foreach($products as $product)
                        @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                    @endforeach
                </div>

                @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
            @else
                <div class="nx-empty" style="padding:44px 24px;flex-direction:column;gap:8px">
                    <svg width="32" height="32"><use href="#i-tag"/></svg>
                    <div class="nxb-empty-t">محصولی از این برند پیدا نشد</div>
                    <p class="nxb-empty-s">از دسته‌بندی‌ها یا جستجوی بالای صفحه استفاده کنید.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
