{{-- ============================================================
    VITRIN Theme — B-04 شبکه مقالات اصلی (Latest Grid)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — sec-head + grid gc{N} + postcard
    داده:    vitrin_widget_posts_paginated($widget) — صفحه‌بندی خودکار
    صفحه‌بندی: به‌صورت خودکار زیر شبکه وقتی مقالات > per_page
             (سبک: numbers/load_more/infinite/prev_next)
             (موقعیت: top/bottom/both)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    paginated, per_page, respect_filters, source, post_type,
    post_categories, grid_cols, card_style, image_ratio,
    show_excerpt, show_author, show_date, show_comments,
    show_cat_badge, show_reading, show_views, show_badge,
    excerpt_length, pagination_style, pagination_position,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitPaginated = $widget->option('paginated', 'yes') === 'yes';
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitShowDate = $widget->option('show_date', 'yes') === 'yes';
    $vitShowComments = $widget->option('show_comments', 'yes') === 'yes';
    $vitPagStyle = $widget->option('pagination_style', 'numbers');
    $vitPagPos = $widget->option('pagination_position', 'bottom');

    if ($vitPaginated) {
        $vitPosts = vitrin_widget_posts_paginated($widget);
        $vitGridPosts = $vitPosts->items();
    } else {
        $vitGridPosts = vitrin_widget_posts($widget);
    }

    $vitPagTop = $vitPaginated && $vitPosts->hasPages() && in_array($vitPagPos, ['top', 'both']);
    $vitPagBottom = $vitPaginated && $vitPosts->hasPages() && in_array($vitPagPos, ['bottom', 'both']);
@endphp
@if(!empty($vitGridPosts))
<div>
    {!! vitrin_section_head($widget, 'تازه‌ترین مقالات', 'آخرین مطالب منتشرشده در مجله', 'news') !!}

    @if($vitPagTop)
        @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])
    @endif

    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitGridPosts as $vitPost)
            @include('front::partials.blog-card', [
                'post' => $vitPost,
                'showCat' => $vitShowCat,
                'showAuthor' => $vitShowAuthor,
                'showViews' => $vitShowViews,
                'showReading' => $vitShowReading,
                'showExcerpt' => $vitShowExcerpt,
            ])
        @endforeach
    </div>

    @if($vitPagBottom)
        @if($vitPagStyle === 'load_more')
            @if($vitPosts->hasMorePages())
                <div class="tc mt16">
                    <a class="btn btn-soft-red" href="{{ $vitPosts->nextPageUrl() }}" data-load-more>بارگذاری بیشتر</a>
                </div>
            @endif
        @elseif($vitPagStyle === 'infinite')
            @if($vitPosts->hasMorePages())
                <div class="tc mt16 sub fs11" data-infinite-scroll data-next="{{ $vitPosts->nextPageUrl() }}">در حال بارگذاری…</div>
            @endif
        @else
            @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])
        @endif
    @endif
</div>
@endif
