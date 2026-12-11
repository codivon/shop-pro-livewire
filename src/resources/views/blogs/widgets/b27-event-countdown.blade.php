{{-- ============================================================
    VITRIN Theme — b27-event-countdown — بنر رویداد با تایمر شمارش معکوس
    فاز ۲۶۸ — تاریخ و زمان جداگانه + شخصی‌سازی بیشتر
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
            $vitEventDate = trim((string) vitrin_copt($widget, 'event_date', ''));
            $vitEventTime = trim((string) vitrin_copt($widget, 'event_time', ''));
            $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'اطلاعات رویداد'));
            $vitLink = trim((string) vitrin_copt($widget, 'link', '#'));
            $vitGrad = trim((string) vitrin_copt($widget, 'gradient', 'grad-dark'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'calendar'));

            $vitDateTime = trim($vitEventDate . ' ' . $vitEventTime);
            $vitSeconds = 0;
            if ($vitDateTime !== '') {
                try {
                    $vitSeconds = max(0, \Carbon\Carbon::parse($vitDateTime)->diffInSeconds(now()));
                } catch (\Throwable $vitE) {
                    $vitSeconds = 0;
                }
            }
        @endphp
        <div class="bbox {{ $vitGrad }} row between wrap-f g14">
            <div class="row g14">
                <span class="sec-ico" style="background:rgba(255,255,255,.12)"><svg class="ic ic20 white"><use href="#i-{{ $vitIcon }}"/></svg></span>
                <div>
                    @if($vitShowTitle && $vitTitle !== '')
                        <div class="btitle">{{ $vitTitle }}</div>
                    @endif
                    @if($vitSub)<div class="bsub">{{ $vitSub }}</div>@endif
                </div>
            </div>
            <div class="row g14">
                @if($vitSeconds > 0)
                    <div class="timer" data-countdown="{{ $vitSeconds }}" dir="ltr">
                        <span class="cd cd-h">{{ vitrin_fa_num(intdiv($vitSeconds, 3600)) }}</span><i>:</i>
                        <span class="cd cd-m">{{ vitrin_fa_num(intdiv($vitSeconds % 3600, 60)) }}</span><i>:</i>
                        <span class="cd cd-s">{{ vitrin_fa_num($vitSeconds % 60) }}</span>
                    </div>
                @endif
                @if($vitBtn)
                    <a class="btn btn-white btn-sm" href="{{ $vitLink }}">{{ $vitBtn }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
