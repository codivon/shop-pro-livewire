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
        /* NexusTheme — صفحهٔ دستهٔ والد:
           همان منطق قدیمی (توضیح دسته + کاشی خودِ دسته «همه محصولات» + کاشی زیردسته‌ها)
           با مارک‌آپ قالب NEXSU (nx-cat-tile / nx-seo-card) */
        $vitCrumbs = [['t' => 'محصولات', 'u' => route('front.products.index')]];
        foreach ($category->parents() as $vitParent) {
            $vitCrumbs[] = ['t' => $vitParent->title, 'u' => route('front.products.category', ['category' => $vitParent])];
        }
        $vitCrumbs[] = ['t' => $category->title, 'u' => null];
    @endphp
    @include('front::partials.nexus-breadcrumbs')

    <section class="nx-section" style="padding-block:26px 0" data-reveal>
        <div class="nx-container">

            {{-- توضیح سئوی دسته — همان {!! $category->description !!} قدیمی --}}
            @if ($category->description)
                <div class="nx-card nx-card-pad nx-seo-card nx-clamp" id="cat-seo-block" style="margin-bottom:22px">
                    <h2>{{ $category->title }}</h2>
                    {!! $category->description !!}
                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm mt8" data-moreless="#cat-seo-block">نمایش بیشتر</button>
                </div>
            @endif

            @if($category->getCategoriesCount())
                <div class="nx-sec-head">
                    <div>
                        <span class="nx-sec-tag">SUB CATEGORIES</span>
                        <h2 class="nx-sec-title" style="font-size:24px">{{ $category->title }}</h2>
                        <div class="nx-sec-sub">زیرشاخه‌های این دسته را ببینید یا همهٔ محصولاتش را مرور کنید</div>
                    </div>
                    <a class="nx-sec-link" href="{{ route('front.products.category-products', ['category' => $category]) }}">
                        همه محصولات <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                    </a>
                </div>

                {{-- کاشی اول = خودِ دسته («همه محصولات») + کاشی زیردسته‌ها — همان منطق قدیمی --}}
                <div class="nx-pgrid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr))">
                    <a class="nx-cat-tile" href="{{ route('front.products.category-products', ['category' => $category]) }}"
                       aria-label="همه محصولات {{ $category->title }}">
                        <span class="nx-cat-img">
                            @if($category->image)
                                <img src="{{ nexus_img($category->image, 300, 300) }}" alt="{{ $category->title }}"
                                     loading="lazy" decoding="async">
                            @else
                                <svg><use href="#i-basket"/></svg>
                            @endif
                        </span>
                        <span class="nx-cat-label">همه محصولات</span>
                    </a>

                    @foreach(front_category_children($category) as $cat)
                        <a class="nx-cat-tile" href="{{ route('front.products.category', ['category' => $cat]) }}"
                           aria-label="{{ $cat->title }}">
                            <span class="nx-cat-img">
                                @if($cat->image)
                                    <img src="{{ nexus_img($cat->image, 300, 300) }}" alt="{{ $cat->title }}"
                                         loading="lazy" decoding="async">
                                @else
                                    <svg><use href="#i-{{ nexus_cat_icon($cat->icon ?? '') }}"/></svg>
                                @endif
                            </span>
                            <span class="nx-cat-label">{{ $cat->title }}</span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="nx-empty">
                    <svg><use href="#i-box"/></svg>
                    <b>زیردسته‌ای برای نمایش وجود ندارد</b>
                    <p>
                        <a class="nx-t-volt" style="font-weight:800" href="{{ route('front.products.category-products', ['category' => $category]) }}">مشاهده همه محصولات این دسته</a>
                    </p>
                </div>
            @endif

        </div>
    </section>
@endsection

@push('scripts')
    <script>
        /* NexusTheme — نمایش بیشتر/کمتر بلوک سئو دسته (nx-clamp) */
        (function () {
            'use strict';
            document.querySelectorAll('[data-moreless]').forEach(function (btn) {
                if (btn.__nxMoreless) return; btn.__nxMoreless = true;
                btn.addEventListener('click', function () {
                    var target = document.querySelector(btn.getAttribute('data-moreless'));
                    if (!target) return;
                    var open = target.classList.toggle('is-open');
                    btn.textContent = open ? 'نمایش کمتر' : 'نمایش بیشتر';
                });
            });
        })();
    </script>
@endpush
