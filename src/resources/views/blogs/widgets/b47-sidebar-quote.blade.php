{{-- ============================================================
    VITRIN Theme — b47-sidebar-quote — کارت نقل‌قول (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — quotecard فشرده
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — فاصلهٔ بالا/پایین (رنگ کارت از card_color) */
    $vitSStyle = [];
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }

    $vitQuote = trim((string) vitrin_copt($widget, 'quote_text', 'خوب خرید کردن هنر نیست؛ اطلاعات است.'));
    $vitName = trim((string) vitrin_copt($widget, 'speaker_name', 'تحریریهٔ مجله'));
    $vitRole = trim((string) vitrin_copt($widget, 'speaker_role', ''));
    $vitAvatarColor = trim((string) vitrin_copt($widget, 'avatar_color', '#e62e4d'));
    $vitPad = (int) vitrin_copt($widget, 'pad', 10);
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="padding:{{ $vitPad }}px{{ count($vitSStyle) ? ';' . implode(';', $vitSStyle) : '' }}">
    <div class="quotecard">
        <svg class="ic ic28 qmark gold"><use href="#i-quote"/></svg>
        <div class="qtxt">{{ $vitQuote }}</div>
        <div class="qwho">
            <span class="avatar av-32" style="background:{{ $vitAvatarColor }}">{{ mb_substr($vitName, 0, 1) }}</span>
            <div>
                <div class="qn">{{ $vitName }}</div>
                @if($vitRole)<div class="qr">{{ $vitRole }}</div>@endif
            </div>
        </div>
    </div>
</div>
