{{-- ============================================================
    VITRIN Theme — W-37 نقد ویدیویی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-37) — sec-head + grid gc3 با کارت‌های
              .videocard (تصویر + نشان پخش + مدت + عنوان).
    داده:     vitrin_widget_posts($widget) — post_type پیش‌فرض video.
              duration واقعی روی مقاله وجود ندارد؛ چیپ .vdur از زمان مطالعه
              (vitrin_reading_min) با گزینهٔ show_reading پر می‌شود.
              show_play_badge=yes → نشان .play روی تصویر.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $posts = vitrin_widget_posts($widget);

    $vitPlay    = $widget->option('show_play_badge', 'yes') === 'yes';
    $vitReading = $widget->option('show_reading', 'yes') === 'yes';
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'نقد ویدیویی اوپا', 'قبل از خرید، با چشم خودت ببین و تماشا کن', 'video') !!}
        <div class="grid gc3">
          @foreach($posts as $post)
            <a class="videocard" href="{{ vitrin_article_url($post) }}">
              <img src="{{ $post->image ? asset($post->image) : asset('/no-image-product.svg') }}"
                   @if(!$loop->first) loading="lazy" decoding="async" @endif
                   alt="{{ $post->title }}">
              @if($vitPlay)
                <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span>
              @endif
              @if($vitReading)
                <span class="vdur">{{ vitrin_fa_num(vitrin_reading_min($post)) }} دقیقه</span>
              @endif
              <span class="vt">{{ $post->title }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
