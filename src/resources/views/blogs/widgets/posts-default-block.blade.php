{{-- گرید مطالب وبلاگ (gird-post-blog) — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: B-04 «گرید مقالات» قالب → .grid.gc4 + کارت مقالهٔ یکدست
     (front::partials.blog-card — POSTCARD قالب) --}}
@php
    $variables = get_widget($widget);
    $posts     = $variables['posts'];
@endphp

@if ($posts->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'آخرین مطالب') }} <span class="red">وبلاگ</span></h2>
                        <div class="sec-sub">تازه‌ترین مطالب منتشرشدهٔ مجله</div>
                    </div>
                </div>
                @if ($widget->option('link_title') and $widget->option('link'))
                    <a class="sec-more" href="{{ $widget->option('link') }}">
                        {{ $widget->option('link_title') }} <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            <div class="grid gc4">
                @foreach ($posts as $post)
                    @include('front::partials.blog-card', ['post' => $post])
                @endforeach
            </div>
        </div>
    </section>
@endif
