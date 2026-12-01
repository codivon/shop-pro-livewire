{{-- ============================================================
    VITRIN Theme — W-57 واقعیت افزوده
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-57) — یک آیتم .iconline با ico بنفش +
              t1/t2 + دکمهٔ AR.
    گزینه‌ها: title/subtitle/text + image + title_link/title_link_text.
              آیتم CTA صرفاً گزینه‌محور است؛ اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود. تصویر → داخل .ico به‌جای آیکون. دکمهٔ AR فقط
              با title_link رندر می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));
    $vitLink  = trim((string) $widget->option('title_link', ''));

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '';
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-violet" @if($vitImage !== '') style="overflow:hidden" @endif>
            @if($vitImage !== '')
              <img src="{{ asset($vitImage) }}" loading="lazy" decoding="async"
                   alt="{{ $vitTitle ?: 'نمایش واقعیت افزوده' }}"
                   style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            @else
              <svg class="ic ic20"><use href="#i-image"/></svg>
            @endif
          </span>
          <div class="grow">
            @if($vitTitle !== '')
              <div class="t1">{{ $vitTitle }}</div>
            @endif
            @if($vitText !== '')
              <div class="t2">{{ $vitText }}</div>
            @elseif($vitSub !== '')
              <div class="t2">{{ $vitSub }}</div>
            @endif
          </div>
          @if($vitLink !== '')
            <a class="btn btn-ghost btn-sm" href="{{ $vitLink }}">{{ trim((string) $widget->option('title_link_text', '')) ?: 'AR' }}</a>
          @endif
        </div>
      </div>
    </section>
@endif
