{{-- ============================================================
    VITRIN Theme — B-07 پرخواننده‌های هفته (sidebar trending)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-07) — .swidget + .trendrow
              (شمارهٔ رتبهٔ .tnum + عنوان .tt + متای .tm)
    گزینه‌ها: source (فالبک mostviewed)/post_type/count + numbered +
              show_views/show_reading
    داده:     vitrin_widget_posts($widget)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitPosts       = vitrin_widget_posts($widget);
    $vitNumbered    = $widget->option('numbered', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    /* فاز ۲۵۶ — فاصلهٔ اضافی بالا/پایین (px) روی عنصر بیرونی */
    $vitMt = (int) $widget->option('mt', 0);
    $vitMb = (int) $widget->option('mb', 0);
    $vitSpacing = ($vitMt > 0 || $vitMb > 0) ? 'margin-top:' . $vitMt . 'px;margin-bottom:' . $vitMb . 'px' : '';
@endphp
@if($vitPosts->count())
    <div class="swidget" @if($vitSpacing !== '') style="{{ $vitSpacing }}" @endif>
      <div class="stitle"><svg class="ic ic16 red"><use href="#i-trend"/></svg> پرخواننده‌های هفته</div>
      @foreach($vitPosts as $vitP)
        <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
          @if($vitNumbered)<span class="tnum">{{ vitrin_fa_num($loop->index + 1) }}</span> @endif
          <span><span class="tt">{{ $vitP->title }}</span>
          <span class="tm">
            @if($vitShowViews)<span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitP->view) }}</span> @endif
            @if($vitShowReading)<span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</span> @endif
          </span></span>
        </a>
      @endforeach
    </div>
@endif
