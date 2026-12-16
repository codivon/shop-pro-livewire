{{-- ============================================================
    NexusTheme — b27-event-countdown — بنر رویداد با تایمر شمارش معکوس
    زبان طراحی NEXSU: بنر گرادیانی nx-wsec-bg/nx-grad-* + شمارش معکوس
    nx-countdown قالب با خانه‌های nx-cd-cell و data-countdown (قرارداد
    main.js). منطق قدیمی حفظ شده: event_date/event_time + Carbon parse.
    فاز ۲۶۸ — تاریخ و زمان جداگانه + شخصی‌سازی بیشتر
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitSub = trim((string) nexus_copt($widget, 'subtitle', ''));
    $vitEventDate = trim((string) nexus_copt($widget, 'event_date', ''));
    $vitEventTime = trim((string) nexus_copt($widget, 'event_time', ''));
    $vitBtn = trim((string) nexus_copt($widget, 'button_text', 'اطلاعات رویداد'));
    $vitLink = trim((string) nexus_copt($widget, 'link', '#'));
    $vitGrad = trim((string) nexus_copt($widget, 'gradient', 'grad-dark'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'calendar'));

    $vitDateTime = trim($vitEventDate . ' ' . $vitEventTime);
    $vitSeconds = 0;
    if ($vitDateTime !== '') {
        try {
            $vitSeconds = max(0, \Carbon\Carbon::parse($vitDateTime)->diffInSeconds(now()));
        } catch (\Throwable $vitE) {
            $vitSeconds = 0;
        }
    }

    /* نگاشت گرادیان و آیکون قدیمی به nx */
    $vitGradMap = ['grad-dark' => 'nx-grad-dark', 'grad-red' => 'nx-grad-red', 'grad-gold' => 'nx-grad-gold', 'grad-green' => 'nx-grad-green'];
    $vitIconMap = ['calendar' => 'clock', 'clock' => 'clock', 'event' => 'clock', 'flag' => 'flag', 'rocket' => 'rocket', 'zap' => 'zap', 'gamepad' => 'gamepad', 'trophy' => 'trophy'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        <div class="nxb-event {{ $vitGradMap[$vitGrad] ?? 'nx-grad-dark' }}">
            <div class="flex aic g14">
                <span class="nxb-event-ico"><svg width="18" height="18"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'clock' }}"/></svg></span>
                <div>
                    @if($vitShowTitle && $vitTitle !== '')
                        <div class="nxb-event-t">{{ $vitTitle }}</div>
                    @endif
                    @if($vitSub)<div class="nxb-event-s">{{ $vitSub }}</div>@endif
                </div>
            </div>
            <div class="flex aic g14" style="flex-wrap:wrap">
                @if($vitSeconds > 0)
                    <div class="nx-countdown" data-countdown="{{ $vitSeconds }}" dir="ltr">
                        <span class="nx-cd-cell"><b class="cd-h">{{ nexus_fa_num(intdiv($vitSeconds, 3600)) }}</b>ساعت</span>
                        <span class="nx-cd-cell"><b class="cd-m">{{ nexus_fa_num(intdiv($vitSeconds % 3600, 60)) }}</b>دقیقه</span>
                        <span class="nx-cd-cell"><b class="cd-s">{{ nexus_fa_num($vitSeconds % 60) }}</b>ثانیه</span>
                    </div>
                @endif
                @if($vitBtn)
                    <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ $vitLink }}">{{ $vitBtn }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
