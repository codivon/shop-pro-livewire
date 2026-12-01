@extends('front::layouts.master', ['title' => $category->title])

@push('meta')
    <link rel="canonical" href="{{ url()->current() }}" />
@endpush

@section('content')
@php
    /* ============================================================
       صفحهٔ دستهٔ مقالات — بازنویسی بر پایهٔ گرید قالب ویترین
       منطق قدیمی حفظ شده: $category + $posts صفحه‌بندی‌شده از کنترلر
       ============================================================ */
    $vitCatTotal = method_exists($posts, 'total') ? $posts->total() : $posts->count();
@endphp

<div class="wrap">
    {{-- مسیر راهنما — همان مسیر قدیمی (خانه / وبلاگ / دسته) --}}
    @php
        $vitCrumbs = [
            ['t' => 'مجله ' . option('info_site_title', 'اوپاشاپ'), 'u' => route('front.blog.index')],
            ['t' => $category->title, 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')
</div>

{{-- cat-layout : سایدبار + ستون فهرست --}}
<section class="sec reveal">
    <div class="wrap">
        <div class="cat-layout">

            @include('front::articles.partials.sidebar')

            <div class="col g16">

                {{-- سربرگ دسته --}}
                <div>
                    <div class="sec-head">
                        <div class="row g10">
                            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-book"/></svg></span>
                            <div>
                                <h2 class="sec-title">{{ $category->title }}</h2>
                                <div class="sec-sub">{{ vitrin_fa_num($vitCatTotal) }} مقاله در این دسته</div>
                            </div>
                        </div>
                        <a class="sec-more" href="{{ route('front.articles.index', ['cat' => $category->slug]) }}">آرشیو مقالات <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>
                </div>

                {{-- گرید مقالات — کارت‌های POSTCARD قالب (فالبک «دسته بندی نشده» در کارت حفظ شده) --}}
                @if($posts->count())
                    <div class="grid gc3">
                        @foreach ($posts as $post)
                            @include('front::partials.blog-card', ['post' => $post])
                        @endforeach
                    </div>
                @else
                    <div class="card p24 tc">
                        <svg class="ic ic28 sub"><use href="#i-news"/></svg>
                        <div class="fs13 fw8 mt8">چیزی برای نمایش وجود ندارد</div>
                        <div class="fs11 sub mt4">به‌زودی مقالات این دسته منتشر می‌شود.</div>
                    </div>
                @endif

                {{-- صفحه‌بندی قالب ویترین --}}
                @include('front::partials.vitrin-pagination', ['paginator' => $posts])

            </div>

        </div>
    </div>
</section>
@endsection
