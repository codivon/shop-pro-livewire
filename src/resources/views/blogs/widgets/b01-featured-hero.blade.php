{{-- ============================================================
    VITRIN Theme — B-01 مقالهٔ شاخص (featured hero)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-01) — .feat-hero > .feat-main + .feat-side/.feat-mini
    گزینه‌ها: source/post_type/count (فالبک editor_pick) + side_count +
              show_tags (چیپ‌های دسته روی تصویر) + show_meta/show_author/
              show_views/show_reading (ردیف متای کارت اصلی)
    داده:     vitrin_widget_posts($widget) — کارت اول کارت اصلی و بقیه کارت‌های کناری
    ناحیه:    top — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPosts  = vitrin_widget_posts($widget);
    $vitMain   = $vitPosts->first();
    $vitSideCount = max(0, (int) $widget->option('side_count', 2));
    $vitSide   = $vitPosts->slice(1, $vitSideCount)->values();

    $vitShowTags    = $widget->option('show_tags', 'yes') === 'yes';
    $vitShowMeta    = $widget->option('show_meta', 'yes') === 'yes';
    $vitShowAuthor  = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';

    /* چیپ‌های روی کارت اصلی: حداکثر ۲ دسته؛ اگر دسته‌ای نبود، سال شمسی انتشار */
    $vitFtags = $vitMain ? $vitMain->categories->take(2)->pluck('title')->filter() : collect();
@endphp
@if($vitMain)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="feat-hero">
          <a href="{{ vitrin_article_url($vitMain) }}" class="feat-main">
            <img src="{{ $vitMain->image ? asset($vitMain->image) : theme_asset('img/blog/hero1.jpg') }}"
                 alt="{{ $vitMain->title }}">
            <span class="shade"></span>
            <div class="fbody">
              @if($vitShowTags)
                <div class="ftags">
                    @foreach($vitFtags as $vitTag)
                        <span class="ftag">{{ $vitTag }}</span>
                    @endforeach
                    @if($vitFtags->count() < 2)
                        <span class="ftag">{{ jdate($vitMain->created_at)->format('Y') }}</span>
                    @endif
                </div>
              @endif
              <h2 class="ftitle">{{ $vitMain->title }}</h2>
              @if($vitShowMeta)
                <div class="fmeta">
                  @if($vitShowAuthor && ($vitMain->admin->fullname ?? '') !== '')
                    <span class="m"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitMain) }}">{{ mb_substr($vitMain->admin->fullname, 0, 1) }}</span> {{ $vitMain->admin->fullname }}</span>
                  @endif
                  @if($vitShowReading)
                    <span class="m"><svg class="ic ic14"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitMain)) }} دقیقه</span>
                  @endif
                  @if($vitShowViews)
                    <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitMain->view) }} بازدید</span>
                  @endif
                </div>
              @endif
            </div>
          </a>
          @if($vitSide->count())
            <div class="feat-side">
              @foreach($vitSide as $vitP)
                <a href="{{ vitrin_article_url($vitP) }}" class="feat-mini">
                  <img src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/review.jpg') }}"
                       alt="{{ $vitP->title }}" loading="lazy" decoding="async">
                  <span class="shade"></span>
                  <div class="ft">{{ $vitP->title }}</div>
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
