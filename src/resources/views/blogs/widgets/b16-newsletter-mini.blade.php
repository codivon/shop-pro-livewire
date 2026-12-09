{{-- ============================================================
    VITRIN Theme — b16-newsletter-mini — فرم خبرنامه کوچک سایدبار
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'خبرنامه مجله'));
            $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
            $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت'));
            $vitBtnColor = trim((string) vitrin_copt($widget, 'button_color', 'red'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'mail'));
        @endphp
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
        @if($vitSub)<div class="fs11 sub mb10">{{ $vitSub }}</div>@endif
        <form action="{{ route('front.newsletter.subscribe') }}" method="POST" class="col g8">
            @csrf
            <input class="inp" name="email" type="email" placeholder="ایمیل شما..." required>
            <button class="btn btn-{{ $vitBtnColor }} btn-sm btn-block" type="submit">{{ $vitBtn }}</button>
        </form>
</div>
