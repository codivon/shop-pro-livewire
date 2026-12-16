{{-- ============================================================
    NexusTheme — b21-sidebar-social — آیکون‌های شبکه اجتماعی فشرده
    زبان طراحی NEXSU: nx-side-card + nx-social قالب (blog.html [NB-022]).
    منطق قدیمی حفظ شده: گزینه‌های آدرس شبکه‌ها (instagram/telegram/...).
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }

    $vitTitle = trim((string) nexus_copt($widget, 'title', 'مجله را دنبال کنید'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'share'));
    $vitIg = trim((string) nexus_copt($widget, 'instagram_url', '#'));
    $vitTg = trim((string) nexus_copt($widget, 'telegram_url', '#'));
    $vitWa = trim((string) nexus_copt($widget, 'whatsapp_url', '#'));
    $vitEm = trim((string) nexus_copt($widget, 'email_url', '#'));
    $vitRss = trim((string) nexus_copt($widget, 'rss_url', '#'));
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>

        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'share' }}"/></svg> {{ $vitTitle }}</div>
        <div class="nx-social" style="margin-bottom:14px;flex-wrap:wrap">
            <a href="{{ $vitIg }}" aria-label="اینستاگرام" title="اینستاگرام"><svg width="17" height="17"><use href="#i-instagram"/></svg></a>
            <a href="{{ $vitTg }}" aria-label="تلگرام" title="تلگرام"><svg width="17" height="17"><use href="#i-send"/></svg></a>
            <a href="{{ $vitWa }}" aria-label="واتساپ" title="واتساپ"><svg width="17" height="17"><use href="#i-message"/></svg></a>
            <a href="{{ $vitEm }}" aria-label="ایمیل" title="ایمیل"><svg width="17" height="17"><use href="#i-at"/></svg></a>
            <a href="{{ $vitRss }}" aria-label="RSS" title="فید"><svg width="17" height="17"><use href="#i-globe"/></svg></a>
        </div>
        <div class="nxb-soc-row"><span>اینستاگرام</span><b class="nx-num">دنبال کنید</b></div>
        <div class="nxb-soc-row"><span>تلگرام</span><b class="nx-num">عضویت</b></div>
        <div class="nxb-soc-row"><span>واتساپ</span><b class="nx-num">پیام</b></div>
</div>
