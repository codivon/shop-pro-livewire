@extends('front::layouts.master', ['title' => $category->title])

@push('meta')
    <meta property="og:title" content="{{ $category->meta_title ?: $category->title }}" />
    <meta property="og:url" content="{{ route('front.products.category', ['category' => $category]) }}" />
    <meta name="description" content="{{ $category->meta_description ?: $category->description }}">
    <meta name="keywords" content="{{ $category->getTags }}">
    <link rel="canonical" href="{{ route('front.products.category', ['category' => $category]) }}" />
@endpush

@section('content')
    @php
        /* VITRIN — صفحهٔ دستهٔ والد:
           همان منطق قدیمی (توضیح دسته + کاشی خودِ دسته «همه محصولات» + کاشی زیردسته‌ها)
           با مارک‌آپ قالب ویترین (category.html: subcat-chips / seo-block / catcircle) */
        $vitSofts = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
        $vitCrumbs = [['t' => 'محصولات', 'u' => route('front.products.index')]];
        foreach ($category->parents() as $vitParent) {
            $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
        }
        $vitCrumbs[] = ['t' => $category->title, 'u' => null];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap wrap-shop">

            {{-- توضیح سئوی دسته — همان {!! $category->description !!} قدیمی با قالب seo-block --}}
            @if ($category->description)
                <div class="seo-block vit-clamp vit-clamped" id="cat-seo-block">
                    <h2>{{ $category->title }}</h2>
                    {!! $category->description !!}
                    <button class="btn btn-ghost btn-sm mt8" data-moreless="#cat-seo-block">نمایش بیشتر</button>
                </div>
            @endif

            @if($category->getCategoriesCount())
                <div class="sec-head mt16">
                    <div class="row g10">
                        <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $category->title }}</h2>
                            <div class="sec-sub">زیرشاخه‌های این دسته را ببینید یا همهٔ محصولاتش را مرور کنید</div>
                        </div>
                    </div>
                    <a class="sec-more" href="{{ route('front.products.category-products', ['category' => $category]) }}">
                        همه محصولات <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                </div>

                {{-- کاشی اول = خودِ دسته («همه محصولات») + کاشی زیردسته‌ها — همان منطق قدیمی --}}
                <div class="grid gc5 pgrid mt16">
                    <a class="catcircle" href="{{ route('front.products.category-products', ['category' => $category]) }}"
                       aria-label="همه محصولات {{ $category->title }}">
                        <span class="cimg soft-ink">
                            @if($category->image)
                                <img src="{{ vitrin_img($category->image, 300, 300) }}" alt="{{ $category->title }}"
                                     loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:contain">
                            @else
                                <svg class="ic ic20"><use href="#i-basket"/></svg>
                            @endif
                        </span>
                        <span class="clabel">همه محصولات</span>
                    </a>

                    @foreach(front_category_children($category) as $cat)
                        <a class="catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}"
                           aria-label="{{ $cat->title }}">
                            <span class="cimg {{ $vitSofts[($loop->index + 1) % count($vitSofts)] }}">
                                @if($cat->image)
                                    <img src="{{ vitrin_img($cat->image, 300, 300) }}" alt="{{ $cat->title }}"
                                         loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:contain">
                                @else
                                    <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($cat->icon ?? '') }}"/></svg>
                                @endif
                            </span>
                            <span class="clabel">{{ $cat->title }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="eico"><svg class="ic ic32"><use href="#i-layers"/></svg></div>
                    <div class="fs14 fw8">زیردسته‌ای برای نمایش وجود ندارد</div>
                    <p class="fs12 sub mt8">
                        <a class="red fw8" href="{{ route('front.products.category-products', ['category' => $category]) }}">مشاهده همه محصولات این دسته</a>
                    </p>
                </div>
            @endif

        </div>
    </section>
@endsection
