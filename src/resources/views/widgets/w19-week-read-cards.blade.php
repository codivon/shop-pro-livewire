{{-- ============================================================
    VITRIN Theme — W-19 کارت‌های خواندنی هفته
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-19) — sec-head استاندارد (با sec-more)
              + grid gc4 از کارت‌های .postcard (partial مشترک blog-card).
    گزینه‌ها:  head + post_block (source=mostviewed/post_type/count/
              post_categories) + show_excerpt/show_author/show_views/show_reading
    داده:     vitrin_widget_posts($widget)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $posts = vitrin_widget_posts($widget);

    $vitCardOpts = [
        'showCat'     => true,
        'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
        'showViews'   => $widget->option('show_views', 'yes') === 'yes',
        'showReading' => $widget->option('show_reading', 'yes') === 'yes',
    ];
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'خواندنی‌های این هفته', 'پرخواننده‌ترین مطالب هفت روز گذشته', 'book') !!}
        <div class="grid gc4">
          @foreach($posts as $post)
            @include('front::partials.blog-card', ['post' => $post] + $vitCardOpts)
          @endforeach
        </div>
      </div>
    </section>
@endif
