{{-- ============================================================
    VITRIN Theme — b43-sidebar-trending — پرخواننده‌های هفته (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — ردیف‌های trendrow شماره‌دار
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

    $vitPosts = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 5))]);
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'پرخواننده‌های هفته'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'trend'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitP)
        <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
            <span class="tnum">{{ vitrin_fa_num($loop->index + 1) }}</span>
            <span>
                <span class="tt">{{ $vitP->title }}</span>
                <span class="tm">
                    @if($vitShowViews)<span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int) ($vitP->view ?? 0)) }}</span>@endif
                    @if($vitShowReading)<span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</span>@endif
                </span>
            </span>
        </a>
    @endforeach
</div>
