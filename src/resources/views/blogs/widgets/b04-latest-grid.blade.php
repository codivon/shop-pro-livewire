{{-- ============================================================
    VITRIN Theme — B-04 گرید مقالات (لیست اصلی مجله) — نمونهٔ الگوی ویجت‌های مقاله
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-04) — sec-head + grid gc3 + postcard.
    داده:     vitrin_widget_posts_paginated($widget) — لیست اصلی با صفحه‌بندی
              (اگر paginated=yes باشد و respect_filters فعال باشد، ?cat/?sort
              صفحه اعمال می‌شود). در غیر این‌صورت vitrin_widget_posts($widget).
    کارت:     partial مشترک front::partials.blog-card + پارامترهای toggles.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitPaginated = $widget->option('paginated', 'yes') === 'yes';

    if ($vitPaginated) {
        $vitPosts = vitrin_widget_posts_paginated($widget);
        $vitGridPosts = $vitPosts->items();
    } else {
        $vitGridPosts = vitrin_widget_posts($widget);
    }

    $vitShowCat     = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor  = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
@endphp
@if(count($vitGridPosts))
    <div>
      {!! vitrin_section_head($widget, 'تازه‌ترین مقالات', 'آخرین مطالب منتشرشده در مجله', 'news') !!}
      <div class="grid gc3" @if($widget->option('grid_cols', '3') === '2') style="grid-template-columns:repeat(2,1fr)" @endif>
        @foreach($vitGridPosts as $post)
          @include('front::partials.blog-card', [
              'post'        => $post,
              'showCat'     => $vitShowCat,
              'showAuthor'  => $vitShowAuthor,
              'showViews'   => $vitShowViews,
              'showReading' => $vitShowReading,
          ])
        @endforeach
      </div>
      @if($vitPaginated && $vitPosts->hasPages())
        @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])
      @endif
    </div>
@endif
