@extends('front::layouts.master', ['title' => 'جستجو برای ' . request('q')])

@section('content')
    @php
        /* VITRIN — صفحهٔ نتایج جستجو با اسکلت category.html قالب:
           هدر (عنوان + آمار واقعی کنترلر) + نوار چیپ‌های چسبان (.sortbar)
           + گرید pcard محصولات + بخش‌های «دسته‌ها / برندها / مقالات» مرتبط
           با sec-head قالب + صفحه‌بندی vitrin-pagination.
           منطق قدیمی ۱۰۰٪ حفظ شده: متغیرهای $q / $products / $categories /
           $brands / $posts / $stats، روت‌ها، empty-state و
           $products->appends(request()->all()) برای حفظ q در صفحات بعدی.
           توجه: کوئری جستجو (ProductController::search) مرتب‌سازی سمت سرور
           ندارد؛ بنابراین چیپ‌های نوار چسبان، پرش به بخش‌های نتیجه‌اند
           (نه دکمه‌های مرتب‌سازی بی‌عملکرد مثل نسخهٔ دموی قالب). */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'جستجو برای «' . $q . '»', 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <section class="sec reveal">
        <div class="wrap wrap-shop">

            {{-- هدر نتایج: عنوان + آمار واقعی کنترلر --}}
            <div class="row between wrap-f g16 mb16">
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

            {{-- نوار چیپ‌های چسبان (.sortbar قالب — در موبایل sticky زیر هدر)
                 پرش نرم به بخش‌های نتیجه با data-res-jump --}}
            <div class="sortbar" role="navigation" aria-label="بخش‌های نتایج جستجو">
                <span class="sl">نتایج:</span>
                <button type="button" class="sopt on" data-res-jump="res-products">
                    <svg class="ic ic14"><use href="#i-basket"/></svg> محصولات
                    @if($stats['products_count'])
                        ({{ vitrin_fa_num($stats['products_count']) }})
                    @endif
                </button>
                @if($categories->count() > 0)
                    <button type="button" class="sopt" data-res-jump="res-categories">
                        <svg class="ic ic14"><use href="#i-layers"/></svg> دسته‌ها
                        ({{ vitrin_fa_num($categories->count()) }})
                    </button>
                @endif
                @if($brands->count() > 0)
                    <button type="button" class="sopt" data-res-jump="res-brands">
                        <svg class="ic ic14"><use href="#i-award"/></svg> برندها
                        ({{ vitrin_fa_num($brands->count()) }})
                    </button>
                @endif
                @if($posts->count() > 0)
                    <button type="button" class="sopt" data-res-jump="res-posts">
                        <svg class="ic ic14"><use href="#i-news"/></svg> مقالات
                        ({{ vitrin_fa_num($posts->count()) }})
                    </button>
                @endif
            </div>

            {{-- ================= بخش محصولات — گرید اصلی قالب ================= --}}
            <div id="res-products" class="mt16" style="scroll-margin-top:70px">
                @if($products->count() > 0)
                    <div class="grid gc4 pgrid">
                        @foreach($products as $product)
                            @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                        @endforeach
                    </div>

                    {{-- صفحه‌بندی — پارامترهای جستجو (q و…) در لینک صفحات حفظ می‌شود (منطق قدیمی) --}}
                    @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
                @else
                    <div class="empty-state" style="padding:40px 20px">
                        <div class="eico"><svg class="ic ic32"><use href="#i-search"/></svg></div>
                        <div class="fs14 fw8">محصولی برای «{{ $q }}» یافت نشد</div>
                        <p class="fs12 sub mt8">املای عبارت را بررسی کنید یا عبارت کوتاه‌تری بنویسید.</p>
                    </div>
                @endif
            </div>

            {{-- ================= بخش دسته‌بندی‌های مرتبط ================= --}}
            @if($categories->count() > 0)
                <div class="sec-head mt30" id="res-categories" style="scroll-margin-top:70px">
                    <div class="row g10">
                        <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
                        <div>
                            <h2 class="sec-title">دسته‌بندی‌های مرتبط</h2>
                            <div class="sec-sub">{{ vitrin_fa_num($categories->count()) }} دسته با عنوان مشابه «{{ $q }}»</div>
                        </div>
                    </div>
                    <a class="sec-more" href="{{ route('front.products.index') }}">
                        همه دسته‌ها <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                </div>
                <div class="grid gc5 pgrid mt16">
                    @foreach($categories as $category)
                        <a class="catcircle" href="{{ route('front.products.category-products', $category->slug) }}"
                           aria-label="{{ $category->title }}">
                            <span class="cimg soft-violet">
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
            @endif

            {{-- ================= بخش برندهای مرتبط ================= --}}
            @if($brands->count() > 0)
                <div class="sec-head mt30" id="res-brands" style="scroll-margin-top:70px">
                    <div class="row g10">
                        <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-award"/></svg></span>
                        <div>
                            <h2 class="sec-title">برندهای مرتبط</h2>
                            <div class="sec-sub">{{ vitrin_fa_num($brands->count()) }} برند با نام مشابه «{{ $q }}»</div>
                        </div>
                    </div>
                </div>
                <div class="grid gc5 pgrid mt16">
                    @foreach($brands as $brand)
                        @php $vitBrandName = $brand->name; @endphp
                        <a class="brandcard" href="{{ route('front.brands.show', $brand->slug ?? $brand->id) }}"
                           aria-label="{{ $vitBrandName }}">
                            @if($brand->image)
                                <img src="{{ vitrin_img($brand->image, 200, 200) }}" alt="{{ $vitBrandName }}" loading="lazy" decoding="async">
                            @else
                                <span class="avatar av-48" style="background:var(--soft);color:var(--red)">{{ mb_substr(trim($vitBrandName), 0, 1) }}</span>
                            @endif
                            <span class="bname">{{ $vitBrandName }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- ================= بخش مقالات مرتبط — گرید postcard قالب ================= --}}
            @if($posts->count() > 0)
                <div class="sec-head mt30" id="res-posts" style="scroll-margin-top:70px">
                    <div class="row g10">
                        <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                        <div>
                            <h2 class="sec-title">مقالات مرتبط</h2>
                            <div class="sec-sub">{{ vitrin_fa_num($posts->count()) }} مقاله با موضوع مشابه «{{ $q }}»</div>
                        </div>
                    </div>
                    <a class="sec-more" href="{{ route('front.articles.index') }}">
                        همه مقالات <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                </div>
                <div class="mt16">
                    {{-- articles-list خودش گرید کارت‌های مقاله را رندر می‌کند (همان include قدیمی) --}}
                    @include('front::articles.partials.articles-list', ['posts' => $posts])
                </div>
            @endif

        </div>
    </section>
@endsection

@push('scripts')
    <script>
    /* VITRIN — پرش نرم به بخش‌های نتیجه از نوار چیپ‌های چسبان (search) */
    (function () {
        'use strict';
        document.querySelectorAll('.sortbar [data-res-jump]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var target = document.getElementById(btn.getAttribute('data-res-jump'));
                if (!target) return;
                if (target.scrollIntoView) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                } else {
                    window.location.hash = btn.getAttribute('data-res-jump');
                }
            });
        });
    })();
    </script>
@endpush
