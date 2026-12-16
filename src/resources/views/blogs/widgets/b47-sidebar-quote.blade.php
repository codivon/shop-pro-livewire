{{-- ============================================================
    NexusTheme — b47-sidebar-quote — کارت نقل‌قول (سایدبار)
    زبان طراحی NEXSU: nx-side-card حاوی blockquote سبک قالب
    (nxb-quote فشرده). منطق قدیمی حفظ شده: pad/avatar_color/mt/mb.
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — فاصلهٔ بالا/پایین (رنگ کارت از card_color) */
    $vitSStyle = [];
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }

    $vitQuote = trim((string) nexus_copt($widget, 'quote_text', 'خوب خرید کردن هنر نیست؛ اطلاعات است.'));
    $vitName = trim((string) nexus_copt($widget, 'speaker_name', 'تحریریهٔ مجله'));
    $vitRole = trim((string) nexus_copt($widget, 'speaker_role', ''));
    $vitAvatarColor = trim((string) nexus_copt($widget, 'avatar_color', '#e62e4d'));
    $vitPad = (int) nexus_copt($widget, 'pad', 10);
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="padding:{{ $vitPad }}px{{ count($vitSStyle) ? ';' . implode(';', $vitSStyle) : '' }}">
    <blockquote class="nxb-quote nxb-quote--sm">
        <div class="nxb-quote-txt">{{ $vitQuote }}</div>
        <div class="nxb-quote-who">
            <span class="nxb-av nxb-av--sm" style="background:{{ $vitAvatarColor }}">{{ mb_substr($vitName, 0, 1) }}</span>
            <div>
                <div class="nxb-quote-n">{{ $vitName }}</div>
                @if($vitRole)<div class="nxb-quote-r">{{ $vitRole }}</div>@endif
            </div>
        </div>
    </blockquote>
</div>
