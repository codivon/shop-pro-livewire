{{-- ============================================================
    VITRIN Theme — B-10 راهنماهای خرید
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc4 > postcard
    داده: مقالات (به‌طور پیش‌فرض دستهٔ راهنمای خرید)
    گزینه‌ها: sec-head*, source, post_categories, count, grid_cols,
              show_* (toggleها), mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(2, (int) $widget->option('count', 4));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 4));

    $vitPosts = vitrin_widget_posts($widget, ['count' => $vitCount]);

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
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوانید', 'book') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitPosts as $vitPost)
                @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
            @endforeach
        </div>
    </div>
</section>
@endif
