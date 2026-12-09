{{-- ============================================================
    VITRIN Theme — B-27 شمارش معکوس رویداد
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > bbox grad-dark > timer[data-countdown]
    داده: تاریخ رویداد از گزینهٔ ویجت (شمارش واقعی با JS قالب)
    گزینه‌ها: event_title, event_subtitle, event_date, event_link,
              event_link_text, show_button, bg_style, bg_custom, mt, mb
    ============================================================ --}}
@php
    $attrs      = vitrin_section_attrs($widget);
    $vitTitle   = trim(vitrin_copt($widget, 'event_title', '')) ?: 'رویداد بعدی مجله';
    $vitSub     = trim(vitrin_copt($widget, 'event_subtitle', ''));
    $vitLink    = trim(vitrin_copt($widget, 'event_link', ''));
    $vitLinkText = trim(vitrin_copt($widget, 'event_link_text', '')) ?: 'اطلاعات رویداد';
    $vitShowBtn = $widget->option('show_button', 'yes') === 'yes';
    $vitDateRaw = trim((string) vitrin_copt($widget, 'event_date', ''));

    /* ثانیهٔ باقی‌مانده تا رویداد — از دیروز/گذشته = مخفی شدن تایمر */
    $vitSeconds = 0;
    $vitHasTimer = false;
    if ($vitDateRaw !== '') {
        try { $vitTs = \Carbon\Carbon::parse($vitDateRaw)->timestamp; $vitSeconds = max(0, $vitTs - time()); $vitHasTimer = true; } catch (\Exception $e) {}
    }
    $vitH = intdiv($vitSeconds, 3600); $vitM = intdiv($vitSeconds % 3600, 60); $vitS = $vitSeconds % 60;
@endphp
@if($vitTitle !== '')
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="bbox grad-dark row between wrap-f g14">
            <div class="row g14">
                <span class="sec-ico" style="background:rgba(255,255,255,.12)"><svg class="ic ic20 white"><use href="#i-calendar"/></svg></span>
                <div><div class="btitle">{{ $vitTitle }}</div>@if($vitSub) <div class="bsub">{{ $vitSub }}</div> @endif</div>
            </div>
            <div class="row g14">
                @if($vitHasTimer)
                    <div class="timer" data-countdown="{{ $vitSeconds }}" dir="ltr"><span class="cd cd-h">{{ vitrin_fa_num($vitH) }}</span><i>:</i><span class="cd cd-m">{{ vitrin_fa_num($vitM) }}</span><i>:</i><span class="cd cd-s">{{ vitrin_fa_num($vitS) }}</span></div>
                @endif
                @if($vitShowBtn && $vitLink)
                    <a class="btn btn-white btn-sm" href="{{ $vitLink }}">{{ $vitLinkText }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
