{{-- ============================================================
    VITRIN Theme — W-15 پیش‌نمایش مجله
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-15) — sec-head استاندارد (با sec-more)
              + grid gc4 از کارت‌های .postcard (partial مشترک blog-card).
              چیدمان featured: کارت اول دو ستون کش می‌آید (۱ بزرگ + کوچک‌ها).
    گزینه‌ها:  head + post_block (source/post_type/count/post_categories) +
              show_excerpt/show_author/show_views/show_reading + layout
    داده:     vitrin_widget_posts($widget) — لینک مقاله از partial
              (front.articles.show با slug)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $posts = vitrin_widget_posts($widget);

    $vitFeatured = $widget->option('layout', 'featured') === 'featured';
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
        {!! vitrin_section_head($widget, 'مجله اوپاشاپ', 'جدیدترین‌های دنیای تکنولوژی و سبک زندگی', 'news') !!}
        <div class="grid gc4">
          @foreach($posts as $post)
            @if($vitFeatured && $loop->first)
              <div style="grid-column:span 2">
                @include('front::partials.blog-card', ['post' => $post] + $vitCardOpts)
              </div>
            @else
              @include('front::partials.blog-card', ['post' => $post] + $vitCardOpts)
            @endif
          @endforeach
        </div>
      </div>
    </section>
@endif
