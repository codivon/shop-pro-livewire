{{-- ============================================================
    VITRIN Theme — گرید آخرین مطالب وبلاگ (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: B-04 (sec-head + grid gc3 از POSTCARD)
    کارت مقاله: front::partials.blog-card (کارت مشترک قالب ویترین)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['blog_grid_posts'] + option('title'/'link'/'link_title')
    ============================================================ --}}
@php
    $variables     = get_widget($widget);
    $blogGridPosts = $variables['blog_grid_posts'] ?? collect();
    $blogGridLink  = $widget->option('link') ?: route('front.articles.index');
@endphp

@if(count($blogGridPosts))
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'آخرین مطالب وبلاگ') }}</h2>
                        <div class="sec-sub">تازه‌ترین مطالب منتشرشده در مجله</div>
                    </div>
                </div>
                @if($widget->option('link_title'))
                    <a class="sec-more" href="{{ $blogGridLink }}">
                        {{ $widget->option('link_title') }}
                        <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            <div class="grid gc3">
                @foreach($blogGridPosts as $post)
                    @include('front::partials.blog-card', ['post' => $post])
                @endforeach
            </div>
        </div>
    </section>
@endif
