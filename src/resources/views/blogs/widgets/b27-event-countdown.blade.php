{{-- ============================================================
    VITRIN Theme — B-27 شمارش معکوس رویداد (event countdown)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-27) — بخش تمام‌عرض > .wrap >
              .bbox.grad-dark.row.between (آیکون + عنوان/زیرعنوان + تایمر
              + دکمهٔ اطلاعات رویداد)
    تایمر:    قرارداد قالب — data-countdown="ثانیه" dir="ltr" با
              cd-h/cd-m/cd-s؛ theme.js (initCountdowns) تیک می‌زند.
              گزینهٔ end_at با Carbon پارس می‌شود؛ اگر خالی/نامعتبر/گذشته
              باشد کل تایمر مخفی می‌شود (نه مقدار پیش‌فرض).
    گزینه‌ها: title/subtitle/end_at/link/link_text
    ناحیه:    bottom — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle    = trim((string) $widget->option('title', ''));
    $vitSubtitle = trim((string) $widget->option('subtitle', ''));
    $vitLink     = trim((string) $widget->option('link', ''));
    $vitLinkText = trim((string) $widget->option('link_text', '')) ?: 'اطلاعات رویداد';

    /* ثانیهٔ باقی‌مانده تا رویداد — فقط اگر تاریخ آیندهٔ معتبر باشد */
    $vitSeconds = null;
    $vitEndAt = trim((string) $widget->option('end_at', ''));
    if ($vitEndAt !== '') {
        try {
            $vitEnd = \Illuminate\Support\Carbon::parse($vitEndAt);
            $vitDiff = (int) ceil(now()->diffInSeconds($vitEnd, false));
            if ($vitDiff > 0) {
                $vitSeconds = $vitDiff;
            }
        } catch (\Throwable $vitE) {
            $vitSeconds = null;
        }
    }
@endphp
@if($vitTitle !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="bbox grad-dark row between wrap-f g14">
          <div class="row g14">
            <span class="sec-ico" style="background:rgba(255,255,255,.12)"><svg class="ic ic20 white"><use href="#i-calendar"/></svg></span>
            <div>
              <div class="btitle">{{ $vitTitle }}</div>
              @if($vitSubtitle !== '')
                <div class="bsub">{{ $vitSubtitle }}</div>
              @endif
            </div>
          </div>
          <div class="row g14">
            @if($vitSeconds !== null)
              <div class="timer" data-countdown="{{ $vitSeconds }}" dir="ltr"><span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span></div>
            @endif
            <a class="btn btn-white btn-sm" href="{{ $vitLink ?: '#' }}">{{ $vitLinkText }}</a>
          </div>
        </div>
      </div>
    </section>
@endif
