{{-- ============================================================
    VITRIN Theme — W-69 راهنماهای خرید
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-69) — sec-head (book) + grid gc4 از
              کارت‌های postcard قالب. لینک «همهٔ راهنماها» فقط وقتی گزینهٔ
              title_link پر باشد (قرارداد sec-head تم).
    کارت:     partial مشترک front::partials.blog-card (showCat/showAuthor/
              showViews/showReading/showExcerpt با گزینه‌های ابزارک).
    داده:     vitrin_widget_posts($widget) — source/post_type/count/
              post_categories از گزینه‌ها.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $posts = vitrin_widget_posts($widget);
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوان', 'book') !!}
        <div class="grid gc4">
          @foreach($posts as $post)
            @include('front::partials.blog-card', [
                'post'        => $post,
                'showCat'     => true,
                'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
                'showViews'   => $widget->option('show_views', 'yes') === 'yes',
                'showReading' => $widget->option('show_reading', 'yes') === 'yes',
                'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
