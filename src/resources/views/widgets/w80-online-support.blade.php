{{-- ============================================================
    VITRIN Theme — W-80 پشتیبانی آنلاین
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-80) — iconline قالب (ico قرمز + t1 با
              نشان b-green «آنلاین» و نقطهٔ زنده + t2 + دکمهٔ btn-soft-green).
    گزینه‌ها:  title/text/link/link_text + phone (لینک tel: کنار متن) + icon
              (فالبک headset قالب).
    داده:     option-driven؛ link خالی = دکمهٔ سادهٔ «شروع گفتگو».
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'پشتیبانی آنلاین';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitPhone    = trim((string) $widget->option('phone', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'شروع گفتگو';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'headset';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitPhone !== '' || $vitLink !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="iconline">
          <span class="ico soft-red"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
          <div class="grow">
            <div class="row g8">
              <span class="t1">{{ $vitTitle }}</span>
              <span class="badge b-green"><span class="live-dot" style="width:6px;height:6px;border-radius:50%;background:#fff;display:inline-block"></span> آنلاین</span>
            </div>
            @if($vitText !== '' || $vitPhone !== '')
              <div class="t2">
                {{ $vitText }}
                @if($vitPhone !== '')
                  <a href="tel:{{ $vitPhone }}" dir="ltr" class="fw8 ink">{{ vitrin_fa_num($vitPhone) }}</a>
                @endif
              </div>
            @endif
          </div>
          @if($vitLink !== '')
            <a class="btn btn-soft-green btn-sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @else
            <button class="btn btn-soft-green btn-sm" type="button">{{ $vitLinkText }}</button>
          @endif
        </div>
      </div>
    </section>
@endif
