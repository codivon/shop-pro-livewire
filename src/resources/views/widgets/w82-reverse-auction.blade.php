{{-- ============================================================
    NexusTheme — W-82 حراج معکوس (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head + کارت
              nx-card nx-wauction با نشان nx-badge--magenta «حراج»؛
              گزینهٔ image به‌عنوان تصویر پس‌زمینهٔ کارت با لایهٔ تیرهٔ
              خوانایی (nx-wauction--img) می‌نشیند.
              کارت‌های نمونهٔ قدیمی (۳ حراج با قیمت/تایمر ثابت) فیلد دادهٔ
              پنل نداشتند — یک کارت معرفی از گزینه‌ها ساخته می‌شود
              (text/link/link_text/image).
    گزینه‌ها:  head استاندارد + text/link/link_text/image.
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitText     = trim((string) $widget->option('text', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'شرکت در حراج معکوس';
    $vitImage    = trim((string) $widget->option('image', ''));

    $head = nexus_head_data($widget, 'حراج معکوس اوپا', 'پیشنهاد بده، کمترین قیمت برنده‌است', 'clock');
@endphp
@if($vitText !== '' || $vitLink !== '' || $vitImage !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'clock') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-card nx-wauction{{ $vitImage !== '' ? ' nx-wauction--img' : '' }}"
             @if($vitImage !== '') style="background:url({{ nexus_img($vitImage, 1280, 1280) }}) center/cover no-repeat" @endif>
          <span class="nx-badge nx-badge--magenta nx-wauction-badge">حراج</span>
          @if($vitText !== '')
            <p class="nx-wauction-text">{{ $vitText }}</p>
          @endif
          @if($vitLink !== '')
            <a class="nx-btn nx-btn--danger nx-btn--sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
          @endif
        </div>
      </div>
    </section>
@endif
