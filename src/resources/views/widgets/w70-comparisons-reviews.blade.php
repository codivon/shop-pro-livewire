{{-- ============================================================
    VITRIN Theme — W-70 مقایسه‌ها و نقدها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-70) — sec-head (sliders) + grid gc3 از
              کارت‌های postcard قالب. لینک «همهٔ مقایسه‌ها» فقط وقتی گزینهٔ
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
        {!! vitrin_section_head($widget, 'مقایسه‌ها و نقدها', 'قبل از انتخاب، دو راستی را با هم بسنجید', 'sliders') !!}
        <div class="grid gc3">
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
