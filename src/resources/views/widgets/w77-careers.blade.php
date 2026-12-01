{{-- ============================================================
    VITRIN Theme — W-77 فرصت‌های شغلی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-77) — iconline قالب (ico سبزآبی +
              t1/t2 + دکمهٔ btn-ghost btn-sm «مشاهده فرصت‌ها»).
    گزینه‌ها:  title/text/link/link_text + icon (آیکون خط؛ فالبک award قالب).
    داده:     option-driven؛ link خالی = دکمهٔ ساده.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'به تیم اوپا بپیوند';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'مشاهده فرصت‌ها';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'award';
@endphp
@if($vitTitle !== '' || $vitText !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-teal"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
          <div class="grow">
            <div class="t1">{{ $vitTitle }}</div>
            @if($vitText !== '')
              <div class="t2">{{ $vitText }}</div>
            @endif
          </div>
          @if($vitLink !== '')
            <a class="btn btn-ghost btn-sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @else
            <button class="btn btn-ghost btn-sm" type="button">{{ $vitLinkText }}</button>
          @endif
        </div>
      </div>
    </section>
@endif
