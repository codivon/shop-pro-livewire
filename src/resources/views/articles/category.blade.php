@extends('front::layouts.master', ['title' => $category->title])

@push('meta')
    <link rel="canonical" href="{{ url()->current() }}" />
@endpush

@section('content')
@php
    /* ============================================================
       صفحهٔ دستهٔ مقالات — زبان طراحی NEXSU
       منطق قدیمی حفظ شده: $category + $posts صفحه‌بندی‌شده از کنترلر
       ============================================================ */
    $vitCatTotal = method_exists($posts, 'total') ? $posts->total() : $posts->count();
@endphp

{{-- مسیر راهنما — همان مسیر قدیمی (خانه / وبلاگ / دسته) --}}
@php
    $vitCrumbs = [
        ['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.blog.index')],
        ['t' => $category->title, 'u' => null],
    ];
@endphp
@include('front::partials.nexus-breadcrumbs')

{{-- nx-blog-layout : ستون فهرست در راست (فرزند اول RTL) + سایدبار ۳۲۰px در چپ — مثل blog.html قالب (فاز ۲۳) --}}
<section class="nx-section">
    <div class="nx-container">
        <div class="nx-blog-layout">

            <div class="nx-blog-main">

                {{-- سربرگ دسته — nx-sec-head قالب --}}
                <div class="nx-sec-head">
                    <div>
                        <span class="nx-sec-tag">{{ nexus_fa_num($vitCatTotal) }} ARTICLE</span>
                        <h2 class="nx-sec-title">{{ $category->title }}</h2>
                        <p class="nx-sec-sub">{{ nexus_fa_num($vitCatTotal) }} مقاله در این دسته</p>
                    </div>
                    <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.articles.index', ['cat' => $category->slug]) }}">آرشیو مقالات <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
                </div>

                {{-- گرید مقالات — کارت‌های nx-post-card (فالبک «دسته بندی نشده» در کارت حفظ شده) --}}
                @if($posts->count())
                    <div class="nxb-grid nxb-grid-3">
                        @foreach ($posts as $post)
                            @include('front::partials.blog-card', ['post' => $post])
                        @endforeach
                    </div>
                @else
                    <div class="nx-empty" style="padding:34px;flex-direction:column">
                        <svg width="28" height="28"><use href="#i-news"/></svg>
                        <div class="nxb-empty-t">چیزی برای نمایش وجود ندارد</div>
                        <div class="nxb-empty-s">به‌زودی مقالات این دسته منتشر می‌شود.</div>
                    </div>
                @endif

                {{-- صفحه‌بندی قالب --}}
                @include('front::partials.nexus-pagination', ['paginator' => $posts])

            </div>

            @include('front::articles.partials.sidebar')
        </div>
    </div>
</section>
@endsection
