{{-- ============================================================
    NexusTheme — W-81 گردونه شانس (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ CTA گرادیانی nx-wcta nx-wcta--gold (کل جعبه لینک است)
              با حباب آیکون + عنوان/زیرعنوان + دکمهٔ سفید nx-wcta-btn.
    گزینه‌ها:  title/text/link/link_text + icon (فالبک gift). متن توضیح
              روی زیرعنوان می‌نشیند (فالبک: subtitle، بعد متن پیش‌فرض).
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $vitTitle    = trim((string) $widget->option('title', '')) ?: 'گردونه شانس اوپا';
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'بچرخان';
    $vitIcon     = trim((string) $widget->option('icon', '')) ?: 'gift';
    $vitText     = trim((string) $widget->option('text', ''));
    $vitSub      = $vitText !== ''
        ? $vitText
        : (trim((string) $widget->option('subtitle', '')) ?: 'هر روز یک چرخش رایگان؛ جایزه امروز: کد تخفیف ۲۰٪');
@endphp
@if($vitTitle !== '' || $vitText !== '' || $vitLink !== '')
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <a class="nx-wcta nx-wcta--grad nx-wcta--gold" href="{{ $vitLink ?: '#' }}">
          <div class="nx-wcta-body">
            <span class="nx-wcta-ico"><svg width="21" height="21"><use href="#i-{{ $vitIco($vitIcon, 'gift') }}"/></svg></span>
            <div>
              <div class="nx-wcta-title">{{ $vitTitle }}</div>
              <div class="nx-wcta-sub">{{ $vitSub }}</div>
            </div>
          </div>
          <span class="nx-btn nx-btn--sm nx-wcta-btn">{{ $vitLinkText }}</span>
        </a>
      </div>
    </section>
@endif
