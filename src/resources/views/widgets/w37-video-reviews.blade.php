{{-- ============================================================
    NexusTheme — W-37 نقد ویدیویی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-3 با کارت‌های
              nx-wvid (رسان ۱۶:۹ + نشان پخش nx-video-play + چیپ
              مدت + عنوان زیر کارت).
    داده:     nexus_widget_posts($widget) — post_type پیش‌فرض video.
              duration واقعی روی مقاله وجود ندارد؛ چیپ مدت از زمان مطالعه
              (nexus_reading_min) با گزینهٔ show_reading پر می‌شود.
              show_play_badge=yes → نشان پخش روی تصویر.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $posts = nexus_widget_posts($widget);
    $head = nexus_head_data($widget, 'نقد ویدیویی', 'قبل از خرید، با چشم خودت ببین و تماشا کن', 'video');

    $vitPlay    = $widget->option('show_play_badge', 'yes') === 'yes';
    $vitReading = $widget->option('show_reading', 'yes') === 'yes';
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-3" data-reveal>
          @foreach($posts as $post)
            <article class="nx-wvid">
              <a class="nx-wvid-link" href="{{ nexus_article_url($post) }}" aria-label="{{ $post->title }}">
                <span class="nx-wvid-media">
                  <img src="{{ $post->image ? asset($post->image) : asset('/no-image-product.svg') }}"
                       @if(!$loop->first) loading="lazy" decoding="async" @endif
                       alt="{{ $post->title }}">
                  @if($vitPlay)
                    <span class="nx-video-play"><svg width="16" height="16"><use href="#i-play"/></svg></span>
                  @endif
                  @if($vitReading)
                    <span class="nx-wvid-dur">{{ nexus_fa_num(nexus_reading_min($post)) }} دقیقه</span>
                  @endif
                </span>
                <span class="nx-wvid-title">{{ $post->title }}</span>
              </a>
            </article>
          @endforeach
        </div>
      </div>
    </section>
@endif
