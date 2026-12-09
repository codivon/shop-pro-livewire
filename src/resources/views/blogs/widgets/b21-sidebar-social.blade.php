{{-- ============================================================
    VITRIN Theme — b21-sidebar-social — آیکون‌های شبکه اجتماعی فشرده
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
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'مجله را دنبال کنید'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'share'));
            $vitIg = trim((string) vitrin_copt($widget, 'instagram_url', '#'));
            $vitTg = trim((string) vitrin_copt($widget, 'telegram_url', '#'));
            $vitWa = trim((string) vitrin_copt($widget, 'whatsapp_url', '#'));
            $vitEm = trim((string) vitrin_copt($widget, 'email_url', '#'));
            $vitRss = trim((string) vitrin_copt($widget, 'rss_url', '#'));
        @endphp
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
        <div class="row g10 wrap-f">
            <div class="col g4 tc">
                <a class="sharebtn" href="{{ $vitIg }}" aria-label="اینستاگرام"><svg class="ic ic18"><use href="#i-instagram"/></svg></a>
                <span class="fs10 sub fw7">اینستاگرام</span>
            </div>
            <div class="col g4 tc">
                <a class="sharebtn tg" href="{{ $vitTg }}" aria-label="تلگرام"><svg class="ic ic18"><use href="#i-send"/></svg></a>
                <span class="fs10 sub fw7">تلگرام</span>
            </div>
            <div class="col g4 tc">
                <a class="sharebtn wa" href="{{ $vitWa }}" aria-label="واتساپ"><svg class="ic ic18"><use href="#i-message"/></svg></a>
                <span class="fs10 sub fw7">واتساپ</span>
            </div>
            <div class="col g4 tc">
                <a class="sharebtn" href="{{ $vitEm }}" aria-label="ایمیل"><svg class="ic ic18"><use href="#i-at"/></svg></a>
                <span class="fs10 sub fw7">ایمیل</span>
            </div>
            <div class="col g4 tc">
                <a class="sharebtn" href="{{ $vitRss }}" aria-label="RSS"><svg class="ic ic18"><use href="#i-rss"/></svg></a>
                <span class="fs10 sub fw7">فید</span>
            </div>
        </div>
</div>
