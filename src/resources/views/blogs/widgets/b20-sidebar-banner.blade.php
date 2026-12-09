{{-- ============================================================
    VITRIN Theme — b20-sidebar-banner — بنر CTA سایدبار با گرادینت
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    $vitGrad = trim((string) vitrin_copt($widget, 'gradient', 'grad-deep'));
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'باشگاه اوپا'));
    $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
    $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت رایگان'));
    $vitLink = trim((string) vitrin_copt($widget, 'link', '#'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'crown'));
@endphp
<a class="swidget {{ $vitGrad }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" href="{{ $vitLink }}" style="color:#fff;border:0">
    <div class="row g8"><svg class="ic ic18 gold"><use href="#i-{{ $vitIcon }}"/></svg><span class="fs14 fw9">{{ $vitTitle }}</span></div>
    @if($vitSub)<div class="fs11 fw6 mt6" style="color:rgba(255,255,255,.75)">{{ $vitSub }}</div>@endif
    <span class="btn btn-white btn-sm mt12" style="width:fit-content">{{ $vitBtn }}</span>
</a>
