{{-- ============================================================
    NexusTheme — b43-sidebar-trending — پرخواننده‌های هفته (سایدبار)
    زبان طراحی NEXSU: nx-side-card + nx-side-title + ردیف‌های شماره‌دار
    nxb-poprow (هم‌خانوادهٔ nx-pop-row قالب blog.html).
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

    $vitPosts = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 5))]);
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'پرخواننده‌های هفته'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'trend'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['trend' => 'trend', 'flame' => 'flame', 'fire' => 'flame', 'chart' => 'trend', 'zap' => 'zap'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'trend' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitP)
        <a class="nxb-poprow" href="{{ nexus_article_url($vitP) }}">
            <span class="nxb-pop-n">{{ nexus_fa_num($loop->index + 1) }}</span>
            <span class="nxb-pop-body">
                <span class="nxb-pop-t">{{ $vitP->title }}</span>
                <span class="nxb-pop-m">
                    @if($vitShowViews)<span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ nexus_views_fmt((int) ($vitP->view ?? 0)) }}</span>@endif
                    @if($vitShowReading)<span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(nexus_reading_min($vitP)) }} دقیقه</span>@endif
                </span>
            </span>
        </a>
    @endforeach
</div>
