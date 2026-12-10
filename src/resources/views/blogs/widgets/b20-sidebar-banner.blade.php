{{-- ============================================================
    VITRIN Theme — b20-sidebar-banner — بنر CTA سایدبار با گرادینت
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ / سخت‌سازی فاز ۲۶۵ اصلاحهٔ ۱ —
    پایپ‌لاین کامل استایل + display:block روی <a> تا swidget تمام‌عرض رندر شود
    (گرادینت از select اختصاصی؛ mt/mb و کلاس سفارشی اعمال می‌شوند)
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    $vitGrad = trim((string) vitrin_copt($widget, 'gradient', 'grad-deep'));
    /* فاصلهٔ اضافی بالا/پایین — مثل بقیهٔ ویجت‌های سایدبار */
    $vitSStyle = ['display:block'];
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }

    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'باشگاه اوپا'));
    $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت رایگان'));
    $vitLink = trim((string) vitrin_copt($widget, 'link', '#'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'crown'));
@endphp
<a class="swidget {{ $vitGrad }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"
   href="{{ $vitLink }}"
   style="color:#fff;border:0;{{ implode(';', $vitSStyle) }}">
    <div class="row g8"><svg class="ic ic18 gold"><use href="#i-{{ $vitIcon }}"/></svg><span class="fs14 fw9">{{ $vitTitle }}</span></div>
    @if($vitSub)
        <div class="fs11 fw6 mt6" style="color:rgba(255,255,255,.75)">{{ $vitSub }}</div>
    @endif
    @if($vitBtn)
        <span class="btn btn-white btn-sm mt12" style="width:fit-content">{{ $vitBtn }}</span>
    @endif
</a>
