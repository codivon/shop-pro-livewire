{{-- ============================================================
    NexusTheme — W-78 خرید خوب، کار خوب (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ CTA گرادیانی nx-wcta nx-wcta--green (کل جعبه لینک است)
              با حباب آیکون + عنوان/زیرعنوان + دکمهٔ سفید nx-wcta-btn.
    گزینه‌ها:  title/text/link/link_text + icon (فالبک heart).
              link_text روی دکمهٔ داخل جعبه می‌نشیند.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'خرید خوب، کار خوب';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'بیشتر بدانید';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'heart';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitLink !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wcta nx-wcta--grad nx-wcta--green" href="{{ $vitLink ?: '#' }}">
          <div class="nx-wcta-body">
            <span class="nx-wcta-ico"><svg width="21" height="21"><use href="#i-{{ $vitIco($vitIcon, 'heart') }}"/></svg></span>
            <div>
              <div class="nx-wcta-title">{{ $vitTitle }}</div>
              @if($vitText !== '')
                <div class="nx-wcta-sub">{{ $vitText }}</div>
              @endif
            </div>
          </div>
          <span class="nx-btn nx-btn--sm nx-wcta-btn">{{ $vitLinkText }}</span>
        </a>
      </div>
    </section>
@endif
