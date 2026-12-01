{{-- ============================================================
    VITRIN Theme — W-78 خرید خوب، کار خوب
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-78) — bbox grad-green با sec-ico سفید
              + btitle/bsub + دکمهٔ btn-white (کل جعبه لینک است).
    گزینه‌ها:  title/text/link/link_text + icon (فالبک leaf قالب).
              link_text روی دکمهٔ داخل جعبه می‌نشیند.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'خرید خوب، کار خوب';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'بیشتر بدانید';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'leaf';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitLink !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-green" href="{{ $vitLink ?: '#' }}">
          <div class="row g14" style="position:relative;z-index:2">
            <span class="sec-ico" style="background:rgba(255,255,255,.2);color:#fff"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
            <div>
              <div class="btitle">{{ $vitTitle }}</div>
              @if($vitText !== '')
                <div class="bsub">{{ $vitText }}</div>
              @endif
            </div>
          </div>
          <span class="btn btn-white btn-sm ms-auto">{{ $vitLinkText }}</span>
        </a>
      </div>
    </section>
@endif
