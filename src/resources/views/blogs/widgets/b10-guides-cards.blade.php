{{-- ============================================================
    VITRIN Theme — B-10 راهنماهای خرید (guides cards)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-10) — sec-head + grid gc4 از
              کارت مقالهٔ قالب (postcard)
    کارت:     partial مشترک front::partials.blog-card (با toggles ابزارک)
    گزینهٔ numbered: قالب عددی روی کارت‌های این بخش ندارد؛ گزینه فقط
              ترتیب داده‌ها را تغییریافته نمی‌کند و نمایشی است (نادیده).
    دسته‌ها:  برای اعمال گزینهٔ post_categories، منبع را در پنل روی
              «دستهٔ خاص» بگذارید (هم‌سو با helpers.php).
    گزینه‌ها: source (فالبک latest)/post_type/count + toggles + post_categories
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPosts = vitrin_widget_posts($widget);
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوانید', 'book') !!}
      <div class="grid gc4">
        @foreach($vitPosts as $vitP)
          @include('front::partials.blog-card', ['post' => $vitP,
              'showCat'     => true,
              'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
              'showViews'   => $widget->option('show_views', 'yes') === 'yes',
              'showReading' => $widget->option('show_reading', 'yes') === 'yes',
              'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
          ])
        @endforeach
      </div>
    </div>
@endif
