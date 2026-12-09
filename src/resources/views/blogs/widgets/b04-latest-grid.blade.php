{{-- ============================================================
    VITRIN Theme — B-04 گرید تازه‌ترین مقالات (با صفحه‌بندی خودکار)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > postcard
    صفحه‌بندی ویجت نیست: وقتی تعداد مقالات از per_page بیشتر شد،
    صفحه‌بندی به‌صورت خودکار زیر گرید می‌آید (vitrin-pagination).
    گزینه‌ها: show_title/title/subtitle/icon/head_color/title_link*,
    source, post_categories, per_page, grid_cols, paginated,
    pagination_style, respect_filters, show_* (toggleها), mt, mb
    ============================================================ --}}
@php
    $attrs     = vitrin_section_attrs($widget);
    $vitCols   = max(2, (int) $widget->option('grid_cols', 3));
    $vitPaginated = $widget->option('paginated', 'yes') === 'yes';
    $vitPosts  = $vitPaginated
        ? vitrin_widget_posts_paginated($widget)
        : collect(vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('per_page', 6))]));

    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat'     => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $vitOpt('show_author', 'yes') === 'yes',
        'showDate'    => $vitOpt('show_date', 'no') === 'yes',
        'showViews'   => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
    ];
@endphp
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'تازه‌ترین مقالات', 'شش مطلب داغ این هفته', 'news') !!}
        @if($vitPosts->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitPosts as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
            @if($vitPaginated && method_exists($vitPosts, 'hasPages') && $vitPosts->hasPages())
                @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])
            @endif
        @else
            <div class="fs12 sub p24 tc">مقاله‌ای برای نمایش نیست.</div>
        @endif
    </div>
</section>
