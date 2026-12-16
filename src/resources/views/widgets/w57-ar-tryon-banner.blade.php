{{-- ============================================================
    NexusTheme — W-57 واقعیت افزوده (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  کارت خطی nx-wline با آیکون‌باکس nx-wico + عنوان/توضیح +
              دکمهٔ nx-btn--ghost.
    گزینه‌ها: title/subtitle/text + image + title_link/title_link_text.
              آیتم CTA صرفاً گزینه‌محور است؛ اگر همهٔ گزینه‌ها خالی بود
              رندر نمی‌شود. تصویر → داخل آیکون‌باکس به‌جای آیکون. دکمهٔ AR
              فقط با title_link رندر می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));
    $vitSub   = trim((string) $widget->option('subtitle', ''));
    $vitText  = trim((string) $widget->option('text', ''));
    $vitImage = trim((string) $widget->option('image', ''));
    $vitLink  = trim((string) $widget->option('title_link', ''));

    /* گارد خالی — هیچ محتوایی از گزینه‌ها نیامده */
    $vitEmpty = $vitTitle === '' && $vitSub === '' && $vitText === '' && $vitImage === '';
@endphp
@if(!$vitEmpty)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wline" data-reveal>
          <span class="nx-wico nx-wico--cyan">
            @if($vitImage !== '')
              <img src="{{ asset($vitImage) }}" loading="lazy" decoding="async"
                   alt="{{ $vitTitle ?: 'نمایش واقعیت افزوده' }}">
            @else
              <svg width="20" height="20"><use href="#i-cam"/></svg>
            @endif
          </span>
          <div style="flex:1;min-width:0">
            @if($vitTitle !== '')
              <div style="font-size:13.5px;font-weight:800;line-height:1.7">{{ $vitTitle }}</div>
            @endif
            @if($vitText !== '')
              <div style="font-size:12px;color:var(--text-2);line-height:1.9;margin-top:4px">{{ $vitText }}</div>
            @elseif($vitSub !== '')
              <div style="font-size:12px;color:var(--text-2);line-height:1.9;margin-top:4px">{{ $vitSub }}</div>
            @endif
          </div>
          @if($vitLink !== '')
            <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ $vitLink }}">{{ trim((string) $widget->option('title_link_text', '')) ?: 'AR' }}</a>
          @endif
        </div>
      </div>
    </section>
@endif
