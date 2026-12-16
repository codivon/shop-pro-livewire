{{-- ============================================================
    NexusTheme — W-79 بسته‌بندی سبز (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  کارت افقی nx-card nx-card-pad + nx-wrow (حباب آیکون سبز
              nx-wico--green + عنوان/زیرعنوان + نشان nx-badge--green
              «دوستدار محیط زیست»).
    گزینه‌ها:  title/text + icon (فالبک package) + image (تصویر اختیاری —
              جای آیکون در حباب می‌نشیند).
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle = trim((string) $widget->option('title', '')) ?: 'بسته‌بندی سبز اوپا';
    $vitText  = trim((string) $widget->option('text', ''));
    $vitIcon  = trim((string) $widget->option('icon', '')) ?: 'leaf';
    $vitImage = trim((string) $widget->option('image', ''));
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-card nx-card-pad nx-wrow">
          <div class="nx-wcta-body">
            <span class="nx-wico nx-wico--green"@if($vitImage !== '') style="overflow:hidden" @endif>
              @if($vitImage !== '')
                <img src="{{ nexus_img($vitImage, 640, 640) }}" alt="{{ $vitTitle }}" loading="lazy" decoding="async"
                     style="width:26px;height:26px;object-fit:contain">
              @else
                <svg width="20" height="20"><use href="#i-{{ $vitIco($vitIcon, 'package') }}"/></svg>
              @endif
            </span>
            <div>
              <b class="nx-wrow-t">{{ $vitTitle }}</b>
              @if($vitText !== '')
                <span class="nx-wrow-s">{{ $vitText }}</span>
              @endif
            </div>
          </div>
          <span class="nx-badge nx-badge--green">دوستدار محیط زیست</span>
        </div>
      </div>
    </section>
@endif
