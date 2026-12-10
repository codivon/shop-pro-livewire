{{-- ============================================================
    VITRIN Theme — b46-sidebar-most-commented — پربحث‌ترین‌ها (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — trendrow با تعداد نظر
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

    $vitPosts = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 4))]);
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'پربحث‌ترین‌ها'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'chat'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 teal"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitP)
        <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
            <span>
                <span class="tt">{{ $vitP->title }}</span>
                <span class="tm">
                    <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num($vitP->accepted_comments_count ?? $vitP->acceptedComments()->count()) }} نظر</span>
                    <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</span>
                </span>
            </span>
        </a>
    @endforeach
</div>
