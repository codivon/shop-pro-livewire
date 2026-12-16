{{-- ============================================================
    NexusTheme — W-80 پشتیبانی آنلاین (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  کارت افقی nx-card nx-card-pad + nx-wrow (حباب آیکون قرمز
              nx-wico--red + عنوان با نشان nx-badge--green «آنلاین» و
              نقطهٔ زنده + زیرعنوان/لینک tel + دکمهٔ nx-btn--primary).
    گزینه‌ها:  title/text/link/link_text + phone (لینک tel: کنار متن) + icon
              (فالبک headset).
    داده:     option-driven؛ link خالی = دکمهٔ سادهٔ «شروع گفتگو».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'پشتیبانی آنلاین';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitPhone    = trim((string) $widget->option('phone', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'شروع گفتگو';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'headset';
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitPhone !== '' || $vitLink !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-card nx-card-pad nx-wrow">
          <div class="nx-wcta-body">
            <span class="nx-wico nx-wico--red"><svg width="20" height="20"><use href="#i-{{ $vitIco($vitIcon, 'headset') }}"/></svg></span>
            <div>
              <div class="nx-wrow-title">
                <b class="nx-wrow-t">{{ $vitTitle }}</b>
                <span class="nx-badge nx-badge--green"><span class="nx-wlive"></span> آنلاین</span>
              </div>
              @if($vitText !== '' || $vitPhone !== '')
                <span class="nx-wrow-s">
                  {{ $vitText }}
                  @if($vitPhone !== '')
                    <a href="tel:{{ $vitPhone }}" dir="ltr" class="nx-wrow-phone">{{ nexus_fa_num($vitPhone) }}</a>
                  @endif
                </span>
              @endif
            </div>
          </div>
          @if($vitLink !== '')
            <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @else
            <button class="nx-btn nx-btn--primary nx-btn--sm" type="button">{{ $vitLinkText }}</button>
          @endif
        </div>
      </div>
    </section>
@endif
