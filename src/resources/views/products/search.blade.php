@extends('front::layouts.master', ['title' => 'جستجو برای ' . request('q')])

@section('content')
    @php
        /* NexusTheme — صفحهٔ نتایج جستجو با اسکلت آرشیو NEXSU:
           هدر (عنوان + آمار واقعی کنترلر) + نوار چیپ‌های چسبان (nx-tabs)
           + گرید nx-pcard محصولات + بخش‌های «دسته‌ها / برندها / مقالات» مرتبط
           با nx-sec-head + صفحه‌بندی nexus-pagination.
           منطق قدیمی ۱۰۰٪ حفظ شده: متغیرهای $q / $products / $categories /
           $brands / $posts / $stats، روت‌ها، nx-empty و
           $products->appends(request()->all()) برای حفظ q در صفحات بعدی.
           توجه: کوئری جستجو (ProductController::search) مرتب‌سازی سمت سرور
           ندارد؛ بنابراین چیپ‌های نوار چسبان، پرش به بخش‌های نتیجه‌اند
           (نه دکمه‌های مرتب‌سازی بی‌عملکرد مثل نسخهٔ دموی قالب). */
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'جستجو برای «' . $q . '»', 'u' => null],
        ];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-block:26px 0" data-reveal>
        <div class="nx-container">

            {{-- هدر نتایج: عنوان + آمار واقعی کنترلر --}}
            <div class="flex aic jbc wrap-f g16" style="margin-bottom:16px">
                <div class="flex aic g12 wrap-f">
                    <h1 style="font-size:24px;font-weight:900;margin:0">نتایج جستجو</h1>
                    <span class="nx-note">«{{ $q }}»</span>
                </div>
                <div class="flex g8 wrap-f">
                    @if($stats['products_count'])
                        <span class="nx-badge nx-badge--line">{{ nexus_fa_num($stats['products_count']) }} محصول</span>
                    @endif
                    @if($stats['categories_count'])
                        <span class="nx-badge nx-badge--cyan">{{ nexus_fa_num($stats['categories_count']) }} دسته</span>
                    @endif
                    @if($stats['brands_count'])
                        <span class="nx-badge nx-badge--green">{{ nexus_fa_num($stats['brands_count']) }} برند</span>
                    @endif
                    @if($stats['posts_count'])
                        <span class="nx-badge nx-badge--amber">{{ nexus_fa_num($stats['posts_count']) }} مقاله</span>
                    @endif
                </div>
            </div>

            {{-- نوار چیپ‌های چسبان — پرش نرم به بخش‌های نتیجه با data-res-jump --}}
            <div class="nx-tabs" role="navigation" aria-label="بخش‌های نتایج جستجو" style="margin-bottom:18px">
                <button type="button" class="is-on" data-res-jump="res-products">
                    <svg width="14" height="14"><use href="#i-basket"/></svg> محصولات
                    @if($stats['products_count'])
                        ({{ nexus_fa_num($stats['products_count']) }})
                    @endif
                </button>
                @if($categories->count() > 0)
                    <button type="button" data-res-jump="res-categories">
                        <svg width="14" height="14"><use href="#i-box"/></svg> دسته‌ها
                        ({{ nexus_fa_num($categories->count()) }})
                    </button>
                @endif
                @if($brands->count() > 0)
                    <button type="button" data-res-jump="res-brands">
                        <svg width="14" height="14"><use href="#i-award"/></svg> برندها
                        ({{ nexus_fa_num($brands->count()) }})
                    </button>
                @endif
                @if($posts->count() > 0)
                    <button type="button" data-res-jump="res-posts">
                        <svg width="14" height="14"><use href="#i-news"/></svg> مقالات
                        ({{ nexus_fa_num($posts->count()) }})
                    </button>
                @endif
            </div>

            {{-- ================= بخش محصولات — گرید اصلی قالب ================= --}}
            <div id="res-products" class="mt16" style="scroll-margin-top:80px">
                @if($products->count() > 0)
                    <div class="nx-pgrid nx-pgrid--wide">
                        @foreach($products as $product)
                            @include('front::partials.product-card', ['product' => $product, 'withTimer' => false])
                        @endforeach
                    </div>

                    {{-- صفحه‌بندی — پارامترهای جستجو (q و…) در لینک صفحات حفظ می‌شود (منطق قدیمی) --}}
                    @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
                @else
                    <div class="nx-empty" style="padding:40px 20px">
                        <svg><use href="#i-search"/></svg>
                        <b>محصولی برای «{{ $q }}» یافت نشد</b>
                        <p>املای عبارت را بررسی کنید یا عبارت کوتاه‌تری بنویسید.</p>
                    </div>
                @endif
            </div>

            {{-- ================= بخش دسته‌بندی‌های مرتبط ================= --}}
            @if($categories->count() > 0)
                <div class="nx-sec-head mt32" id="res-categories" style="scroll-margin-top:80px">
                    <div>
                        <span class="nx-sec-tag">MATCHING CATEGORIES</span>
                        <h2 class="nx-sec-title" style="font-size:22px">دسته‌بندی‌های مرتبط</h2>
                        <div class="nx-sec-sub">{{ nexus_fa_num($categories->count()) }} دسته با عنوان مشابه «{{ $q }}»</div>
                    </div>
                    <a class="nx-sec-link" href="{{ route('front.products.index') }}">
                        همه دسته‌ها <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                    </a>
                </div>
                <div class="nx-pgrid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr))">
                    @foreach($categories as $category)
                        <a class="nx-cat-tile" href="{{ route('front.products.category-products', $category->slug) }}"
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
            @endif

            {{-- ================= بخش برندهای مرتبط ================= --}}
            @if($brands->count() > 0)
                <div class="nx-sec-head mt32" id="res-brands" style="scroll-margin-top:80px">
                    <div>
                        <span class="nx-sec-tag">MATCHING BRANDS</span>
                        <h2 class="nx-sec-title" style="font-size:22px">برندهای مرتبط</h2>
                        <div class="nx-sec-sub">{{ nexus_fa_num($brands->count()) }} برند با نام مشابه «{{ $q }}»</div>
                    </div>
                </div>
                <div class="nx-pgrid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr))">
                    @foreach($brands as $brand)
                        @php $vitBrandName = $brand->name; @endphp
                        <a class="nx-brand-tile" href="{{ route('front.brands.show', $brand->slug ?? $brand->id) }}"
                           aria-label="{{ $vitBrandName }}">
                            @if($brand->image)
                                <img src="{{ nexus_img($brand->image, 200, 200) }}" alt="{{ $vitBrandName }}" loading="lazy" decoding="async">
                            @else
                                <span class="nx-avatar nx-avatar--lg">{{ mb_substr(trim($vitBrandName), 0, 1) }}</span>
                            @endif
                            <span class="nx-brand-name">{{ $vitBrandName }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- ================= بخش مقالات مرتبط ================= --}}
            @if($posts->count() > 0)
                <div class="nx-sec-head mt32" id="res-posts" style="scroll-margin-top:80px">
                    <div>
                        <span class="nx-sec-tag">MATCHING ARTICLES</span>
                        <h2 class="nx-sec-title" style="font-size:22px">مقالات مرتبط</h2>
                        <div class="nx-sec-sub">{{ nexus_fa_num($posts->count()) }} مقاله با موضوع مشابه «{{ $q }}»</div>
                    </div>
                    <a class="nx-sec-link" href="{{ route('front.articles.index') }}">
                        همه مقالات <svg width="14" height="14"><use href="#i-chev-left"/></svg>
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
    /* NexusTheme — پرش نرم به بخش‌های نتیجه از نوار چیپ‌های چسبان (search) */
    (function () {
        'use strict';
        document.querySelectorAll('[data-res-jump]').forEach(function (btn) {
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
