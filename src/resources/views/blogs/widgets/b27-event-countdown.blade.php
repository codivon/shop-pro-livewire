{{-- ============================================================
    VITRIN Theme — B-27 شمارش معکوس رویداد (Event Countdown)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — bbox grad-dark > timer[data-countdown]
    داده:    تاریخ رویداد از option event_date
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    event_date, event_desc, event_url, show_units
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitDate = trim($widget->option('event_date', ''));
    $vitDesc = trim($widget->option('event_desc', ''));
    $vitUrl = trim($widget->option('event_url', ''));
    $vitUnits = $widget->option('show_units', 'all');
    $vitTitle = trim($widget->option('title', '')) ?: 'رویداد پیش‌رو';
    $vitSubtitle = trim($widget->option('subtitle', ''));
    if (!$vitSubtitle) $vitSubtitle = $vitDesc ?: '';

    // Compute seconds remaining
    $vitSeconds = 0;
    if ($vitDate) {
        try { $vitTs = \Carbon\Carbon::parse($vitDate)->timestamp; $vitSeconds = max(0, $vitTs - time()); } catch (\Exception $e) {}
    }
@endphp
@if($vitDate)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="bbox grad-dark row between wrap-f g14">
            <div class="row g14">
                <span class="sec-ico" style="background:rgba(255,255,255,.12)"><svg class="ic ic20 white"><use href="#i-calendar"/></svg></span>
                <div>
                    <div class="btitle">{{ $vitTitle }}</div>
                    @if($vitSubtitle) <div class="bsub">{{ $vitSubtitle }}</div> @endif
                </div>
            </div>
            <div class="row g14">
                <div class="timer" data-countdown="{{ $vitSeconds }}" dir="ltr">
                    @if(in_array($vitUnits, ['all', 'dhm', 'dh'])) <span class="cd cd-d">۰</span><i>:</i> @endif
                    @if(in_array($vitUnits, ['all', 'dhm', 'hm'])) <span class="cd cd-h">۰۰</span><i>:</i> @endif
                    @if(in_array($vitUnits, ['all', 'dhm', 'hm'])) <span class="cd cd-m">۰۰</span> @endif
                    @if($vitUnits === 'all') <i>:</i><span class="cd cd-s">۰۰</span> @endif
                </div>
                @if($vitUrl) <a class="btn btn-white btn-sm" href="{{ $vitUrl }}">اطلاعات رویداد</a> @endif
            </div>
        </div>
    </div>
</section>
@endif
