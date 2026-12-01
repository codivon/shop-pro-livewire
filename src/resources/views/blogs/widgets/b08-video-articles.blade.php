{{-- ============================================================
    VITRIN Theme — B-08 ویدیوهای مجله (video articles)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-08) — sec-head + grid gc3 از
              .videocard (تصویر + نشان پخش .play + عنوان .vt)
    مدت‌زمان: جدول مقالات ستون duration ندارد؛ اگر متای duration مقاله
              پر باشد .vdur رندر می‌شود، وگرنه حذف (بدون دادهٔ ساختگی).
    نوع:      ابزارک ویژهٔ ویدیو است — اگر گزینهٔ post_type «همه» بماند
              (کلید تکراری کانفیگ)، به video فالبک می‌شود.
    گزینه‌ها: source (فالبک mostviewed)/post_type/count + show_play_badge
              + sec-head (show_title/title/subtitle/icon/title_link)
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitType = (string) $widget->option('post_type', 'video');
    if (! in_array($vitType, ['text', 'video', 'podcast'], true)) {
        $vitType = 'video';
    }
    $vitPosts = vitrin_widget_posts($widget, ['post_type' => $vitType]);

    $vitPlayBadge = $widget->option('show_play_badge', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'ویدیوهای مجله', 'نقد و آموزش به زبان تصویر', 'video') !!}
      <div class="grid gc3">
        @foreach($vitPosts as $vitP)
          @php $vitDur = trim((string) ($vitP->duration ?? '')); @endphp
          <a href="{{ vitrin_article_url($vitP) }}" class="videocard">
            <img src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/video.jpg') }}"
                 alt="{{ $vitP->title }}" @if(! $loop->first) loading="lazy" decoding="async" @endif>
            @if($vitPlayBadge)
              <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span>
            @endif
            @if($vitDur !== '')
              <span class="vdur">{{ vitrin_fa_num($vitDur) }}</span>
            @endif
            <div class="vt">{{ $vitP->title }}</div>
          </a>
        @endforeach
      </div>
    </div>
@endif
