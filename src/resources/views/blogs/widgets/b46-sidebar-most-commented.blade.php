{{-- ============================================================
    NexusTheme — b46-sidebar-most-commented — پربحث‌ترین‌ها (سایدبار)
    زبان طراحی NEXSU: nx-side-card + nx-side-title + ردیف‌های nxb-poprow
    (هم‌خانوادهٔ nx-pop-row قالب blog.html).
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

    $vitPosts = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 4))]);
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'پربحث‌ترین‌ها'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'chat'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['chat' => 'chat', 'comment' => 'chat', 'message' => 'chat', 'fire' => 'flame'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'chat' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitP)
        <a class="nxb-poprow" href="{{ nexus_article_url($vitP) }}">
            <span class="nxb-pop-body">
                <span class="nxb-pop-t">{{ $vitP->title }}</span>
                <span class="nxb-pop-m">
                    <span><svg width="12" height="12"><use href="#i-chat"/></svg> {{ nexus_fa_num($vitP->accepted_comments_count ?? $vitP->acceptedComments()->count()) }} نظر</span>
                    <span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</span>
                </span>
            </span>
        </a>
    @endforeach
</div>
