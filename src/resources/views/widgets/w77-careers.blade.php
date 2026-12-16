{{-- ============================================================
    NexusTheme — W-77 فرصت‌های شغلی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  کارت افقی nx-card nx-card-pad + nx-wrow (حباب آیکون
              nx-wico--cyan + عنوان/زیرعنوان + دکمهٔ nx-btn--ghost
              nx-btn--sm «مشاهده فرصت‌ها»).
    گزینه‌ها:  title/text/link/link_text + icon (آیکون خط؛ فالبک award).
    داده:     option-driven؛ link خالی = دکمهٔ ساده.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'به تیم اوپا بپیوند';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'مشاهده فرصت‌ها';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'award';
@endphp
@if($vitTitle !== '' || $vitText !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-card nx-card-pad nx-wrow">
          <div class="nx-wcta-body">
            <span class="nx-wico nx-wico--cyan"><svg width="20" height="20"><use href="#i-{{ $vitIco($vitIcon, 'award') }}"/></svg></span>
            <div>
              <b class="nx-wrow-t">{{ $vitTitle }}</b>
              @if($vitText !== '')
                <span class="nx-wrow-s">{{ $vitText }}</span>
              @endif
            </div>
          </div>
          @if($vitLink !== '')
            <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @else
            <button class="nx-btn nx-btn--ghost nx-btn--sm" type="button">{{ $vitLinkText }}</button>
          @endif
        </div>
      </div>
    </section>
@endif
