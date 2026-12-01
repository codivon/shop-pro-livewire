{{-- ============================================================
    VITRIN Theme — W-81 گردونه شانس
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-81) — bbox grad-gold ink با sec-ico
              تیره‌روی طلایی + btitle/bsub + دکمهٔ btn-ink (کل جعبه لینک است).
    گزینه‌ها:  title/text/link/link_text + icon (فالبک gift قالب). متن توضیح
              روی bsub می‌نشیند (فالبک: subtitle، بعد متن قالب).
    داده:     option-driven؛ بدون داده رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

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
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <a class="bbox grad-gold ink" href="{{ $vitLink ?: '#' }}">
          <div class="row g14" style="position:relative;z-index:2">
            <span class="sec-ico" style="background:rgba(23,20,28,.1)"><svg class="ic ic20"><use href="#i-{{ $vitIcon }}"/></svg></span>
            <div>
              <div class="btitle">{{ $vitTitle }}</div>
              <div class="bsub" style="color:rgba(23,20,28,.75)">{{ $vitSub }}</div>
            </div>
          </div>
          <span class="btn btn-ink btn-sm ms-auto">{{ $vitLinkText }}</span>
        </a>
      </div>
    </section>
@endif
