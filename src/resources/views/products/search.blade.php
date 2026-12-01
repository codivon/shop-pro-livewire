@extends('front::layouts.master', ['title' => 'جستجو برای ' . request('q')])

@section('content')
    @php
        /* VITRIN — نتایج جستجو: همان منطق کنترلر (محصول + دسته + برند + مقاله با آمار واقعی)
           با تب‌های data-tabs قالب و کارت‌های vitrin */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'جستجو برای «' . $q . '»', 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap">

            {{-- عنوان و آمار واقعی نتایج --}}
            <div class="row between wrap-f g12 mb16">
                <div class="row g12 wrap-f">
                    <h1 class="fs22">نتایج جستجو</h1>
                    <span class="fs13 sub fw7">«{{ $q }}»</span>
                </div>
                <div class="row g8 wrap-f">
                    @if($stats['products_count'])
                        <span class="badge b-soft-ink">{{ vitrin_fa_num($stats['products_count']) }} محصول</span>
                    @endif
                    @if($stats['categories_count'])
                        <span class="badge b-soft-violet">{{ vitrin_fa_num($stats['categories_count']) }} دسته</span>
                    @endif
                    @if($stats['brands_count'])
                        <span class="badge b-soft-green">{{ vitrin_fa_num($stats['brands_count']) }} برند</span>
                    @endif
                    @if($stats['posts_count'])
                        <span class="badge b-soft-gold">{{ vitrin_fa_num($stats['posts_count']) }} مقاله</span>
                    @endif
                </div>
            </div>

            {{-- ========== تب‌های جستجو — موتور تب قالب (data-tabs در theme.js) ========== --}}
            <div data-tabs>
                <div class="tabs-bar">
                    <button class="on" data-tab="products">
                        <svg class="ic ic14"><use href="#i-basket"/></svg> محصولات
                        @if($stats['products_count'] > 0)
                            <span class="fs12 sub">({{ vitrin_fa_num($stats['products_count']) }})</span>
                        @endif
                    </button>
                    @if($categories->count() > 0)
                        <button data-tab="categories">
                            <svg class="ic ic14"><use href="#i-tag"/></svg> دسته‌بندی‌ها
                            <span class="fs12 sub">({{ vitrin_fa_num($categories->count()) }})</span>
                        </button>
                    @endif
                    @if($brands->count() > 0)
                        <button data-tab="brands">
                            <svg class="ic ic14"><use href="#i-award"/></svg> برندها
                            <span class="fs12 sub">({{ vitrin_fa_num($brands->count()) }})</span>
                        </button>
                    @endif
                    @if($posts->count() > 0)
                        <button data-tab="posts">
                            <svg class="ic ic14"><use href="#i-news"/></svg> مقالات
                            <span class="fs12 sub">({{ vitrin_fa_num($posts->count()) }})</span>
                        </button>
                    @endif
                </div>

                {{-- تب محصولات --}}
                <div class="tab-panel on" data-panel="products">
                    @if($products->count() > 0)
                        <div class="grid gc4 pgrid mt16">
                            @foreach($products as $product)
                                @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                            @endforeach
                        </div>
                        @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
                    @else
                        <div class="empty-state" style="padding:40px 20px">
                            <div class="eico"><svg class="ic ic32"><use href="#i-search"/></svg></div>
                            <div class="fs14 fw8">محصولی برای «{{ $q }}» یافت نشد</div>
                            <p class="fs12 sub mt8">املای عبارت را بررسی کنید یا عبارت کوتاه‌تری بنویسید.</p>
                        </div>
                    @endif
                </div>

                {{-- تب دسته‌بندی‌ها --}}
                @if($categories->count() > 0)
                    <div class="tab-panel" data-panel="categories">
                        <div class="grid gc5 pgrid mt16">
                            @foreach($categories as $category)
                                <a class="catcircle" href="{{ route('front.products.category-products', $category->slug) }}"
                                   aria-label="{{ $category->title }}">
                                    <span class="cimg soft-violet">
                                        @if($category->image)
                                            <img src="{{ asset($category->image) }}" alt="{{ $category->title }}"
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
                    </div>
                @endif

                {{-- تب برندها --}}
                @if($brands->count() > 0)
                    <div class="tab-panel" data-panel="brands">
                        <div class="grid gc5 pgrid mt16">
                            @foreach($brands as $brand)
                                @php $vitBrandName = $brand->name; @endphp
                                <a class="brandcard" href="{{ route('front.brands.show', $brand->slug ?? $brand->id) }}"
                                   aria-label="{{ $vitBrandName }}">
                                    @if($brand->image)
                                        <img src="{{ asset($brand->image) }}" alt="{{ $vitBrandName }}" loading="lazy" decoding="async">
                                    @else
                                        <span class="avatar av-48" style="background:var(--soft);color:var(--red)">{{ mb_substr(trim($vitBrandName), 0, 1) }}</span>
                                    @endif
                                    <span class="bname">{{ $vitBrandName }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- تب مقالات — articles-list خودش گرید را رندر می‌کند (بدون حلقه تکراری) --}}
                @if($posts->count() > 0)
                    <div class="tab-panel" data-panel="posts">
                        @include('front::articles.partials.articles-list', ['posts' => $posts])
                    </div>
                @endif
            </div>

        </div>
    </section>
@endsection
