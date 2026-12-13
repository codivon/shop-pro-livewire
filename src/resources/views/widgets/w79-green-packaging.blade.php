{{-- ============================================================
    VITRIN Theme — W-79 بسته‌بندی سبز
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-79) — iconline قالب (ico سبز + t1/t2 +
              نشان b-soft-green «دوستدار محیط زیست»).
    گزینه‌ها:  title/text + icon (فالبک leaf قالب) + image (تصویر اختیاری —
              جای آیکون در ico می‌نشیند).
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', '')) ?: 'بسته‌بندی سبز اوپا';
    $vitText  = trim((string) $widget->option('text', ''));
    $vitIcon  = trim((string) $widget->option('icon', '')) ?: 'leaf';
    $vitImage = trim((string) $widget->option('image', ''));
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-green"@if($vitImage !== '') style="overflow:hidden" @endif>
            @if($vitImage !== '')
              <img src="{{ vitrin_img($vitImage, 640, 640) }}" alt="{{ $vitTitle }}" loading="lazy" decoding="async"
                   style="width:26px;height:26px;object-fit:contain">
            @else
              <svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg>
            @endif
          </span>
          <div class="grow">
            <div class="t1">{{ $vitTitle }}</div>
            @if($vitText !== '')
              <div class="t2">{{ $vitText }}</div>
            @endif
          </div>
          <span class="badge b-soft-green">دوستدار محیط زیست</span>
        </div>
      </div>
    </section>
@endif
