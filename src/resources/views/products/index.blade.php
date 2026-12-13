@extends('front::layouts.master', ['title' => 'محصولات'])

@push('meta')
    <meta name="description" content="{{ option('info_short_description') }}">
    <meta name="keywords" content="{{ option('info_tags') }}">
    <link rel="canonical" href="{{ route('front.products.index') }}" />
@endpush

@section('content')
    @php
        /* VITRIN — صفحهٔ آرشیو محصولات (/search بدون q):
           همان منطق قدیمی ProductController::index (فقط دسته‌های ریشهٔ productcat)
           با مارک‌آپ قالب ویترین (W-13 category-tiles: گرید catcircle) */
        $vitSofts = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
    @endphp

    @php $vitCrumbs = [['t' => 'محصولات', 'u' => null]]; @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap wrap-shop">

            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-grid"/></svg></span>
                    <div>
                        <h2 class="sec-title">دسته‌بندی‌های فروشگاه</h2>
                        <div class="sec-sub">از اینجا به هر شاخهٔ کالایی که می‌خواهید بروید</div>
                    </div>
                </div>
            </div>

            @if($categories->count())
                {{-- کاشی‌های دسته‌بندی — تصویر واقعی دسته؛ اگر تصویر نبود آیکون قالب --}}
                <div class="grid gc6 pgrid">
                    @foreach($categories as $category)
                        <a class="catcircle" href="{{ route('front.products.category', ['category' => $category]) }}"
                           aria-label="{{ $category->title }}">
                            <span class="cimg {{ $vitSofts[$loop->index % count($vitSofts)] }}">
                                @if($category->image)
                                    <img src="{{ vitrin_img($category->image, 300, 300) }}" alt="{{ $category->title }}"
                                         loading="lazy" decoding="async"
                                         style="width:100%;height:100%;object-fit:contain">
                                @else
                                    <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($category->icon ?? '') }}"/></svg>
                                @endif
                            </span>
                            <span class="clabel">{{ $category->title }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="eico"><svg class="ic ic32"><use href="#i-basket"/></svg></div>
                    <div class="fs14 fw8">دسته‌بندی‌ای برای نمایش وجود ندارد</div>
                    <p class="fs12 sub mt8">هنوز دسته‌بندی‌ای ثبت نشده است؛ به‌زودی برمی‌گردیم.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
