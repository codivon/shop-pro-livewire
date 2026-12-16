@extends('front::layouts.master', ['title' => 'محصولات'])

@push('meta')
    <meta name="description" content="{{ option('info_short_description') }}">
    <meta name="keywords" content="{{ option('info_tags') }}">
    <link rel="canonical" href="{{ route('front.products.index') }}" />
@endpush

@section('content')
    @php
        /* NexusTheme — صفحهٔ آرشیو محصولات (/search بدون q):
           همان منطق قدیمی ProductController::index (فقط دسته‌های ریشهٔ productcat)
           با مارک‌آپ قالب NEXSU (کاشی‌های دسته‌بندی nx-cat-tile) */
    @endphp

    @php $vitCrumbs = [['t' => 'محصولات', 'u' => null]]; @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-block:26px 0" data-reveal>
        <div class="nx-container">

            <div class="nx-sec-head">
                <div>
                    <span class="nx-sec-tag">STORE CATEGORIES</span>
                    <h2 class="nx-sec-title" style="font-size:24px">دسته‌بندی‌های فروشگاه</h2>
                    <div class="nx-sec-sub">از اینجا به هر شاخهٔ کالایی که می‌خواهید بروید</div>
                </div>
            </div>

            @if($categories->count())
                {{-- کاشی‌های دسته‌بندی — تصویر واقعی دسته؛ اگر تصویر نبود آیکون قالب --}}
                <div class="nx-pgrid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr))">
                    @foreach($categories as $category)
                        <a class="nx-cat-tile" href="{{ route('front.products.category', ['category' => $category]) }}"
                           aria-label="{{ $category->title }}">
                            <span class="nx-cat-img">
                                @if($category->image)
                                    <img src="{{ nexus_img($category->image, 300, 300) }}" alt="{{ $category->title }}"
                                         loading="lazy" decoding="async">
                                @else
                                    <svg><use href="#i-{{ nexus_cat_icon($category->icon ?? '') }}"/></svg>
                                @endif
                            </span>
                            <span class="nx-cat-label">{{ $category->title }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="nx-empty">
                    <svg><use href="#i-basket"/></svg>
                    <b>دسته‌بندی‌ای برای نمایش وجود ندارد</b>
                    <p>هنوز دسته‌بندی‌ای ثبت نشده است؛ به‌زودی برمی‌گردیم.</p>
                </div>
            @endif

        </div>
    </section>
@endsection
