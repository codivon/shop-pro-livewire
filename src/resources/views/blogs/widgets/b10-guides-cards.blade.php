{{-- ============================================================
    VITRIN Theme — B-10 کارت‌های راهنما (Guides Cards)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc4 > postcard
    داده:    vitrin_widget_posts($widget)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, card_style,
    image_ratio, show_excerpt, show_author, show_date, show_comments,
    show_cat_badge, show_reading, excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '4');
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوانید', 'book') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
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
</div>
@endif
