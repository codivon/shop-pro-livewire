{{-- ============================================================
    VITRIN Theme — B-02 تیکر داغ‌ترین‌ها (news ticker)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-02) — .ticker > .tlabel + .marquee-wrap/.marquee-track
    موتور:    CSS خالص (keyframes ticker در base.css) — بدون JS؛
              گزینهٔ speed فقط animation-duration را inline تنظیم می‌کند.
    نکتهٔ قالب: برای حلقهٔ بی‌درز، عنوان‌ها دو بار پشت سر هم رندر می‌شوند.
    گزینه‌ها: label/count/source/speed
    داده:     vitrin_widget_posts($widget) — source پیش‌فرض mostviewed
    ناحیه:    top — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPosts = vitrin_widget_posts($widget);
    $vitLabel = trim((string) ($widget->option('label', 'داغ‌ترین‌ها') ?: 'داغ‌ترین‌ها'));
    $vitSpeed = max(5, (int) $widget->option('speed', 30) ?: 30);

    /* دو برابر کردن فهرست برای حرکت بی‌درز مارکی (مطابق قالب ثابت) */
    $vitLoop = $vitPosts->concat($vitPosts)->values();
@endphp
@if($vitPosts->count())
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="ticker">
          <div class="tlabel"><svg class="ic ic14"><use href="#i-zap"/></svg> {{ $vitLabel }}</div>
          <div class="marquee-wrap grow">
            <div class="marquee-track" style="animation-duration:{{ $vitSpeed }}s">
              @foreach($vitLoop as $vitP)
                <a href="{{ vitrin_article_url($vitP) }}">{{ $vitP->title }}</a>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>
@endif
