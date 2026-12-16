{{-- ============================================================
    NexusTheme — b19-sidebar-categories — فهرست دسته‌های سایدبار با تعداد
    زبان طراحی NEXSU: nx-side-card + nx-side-title + ردیف nxb-fitem با
    شمارش nx-num. منطق قدیمی حفظ شده: لینک ?cat=slug + رنگ‌گردشی آیکون.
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

    $vitCats = nexus_widget_blog_categories($widget, max(3, (int) $widget->option('count', 7)));
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'دسته‌های مجله'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'grid'));

    /* تناوب تُن آیکون‌ها با کلاس‌های nx */
    $vitColorMap = ['nxm', 'nxb-ton--amber', 'nxm', 'nxb-ton--magenta', 'nxb-ton--cyan', 'nxb-ton--green', 'nxb-ton--amber'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>

        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'grid' }}"/></svg> {{ $vitTitle }}</div>
        @foreach($vitCats as $vitCat)
            <a class="nxb-fitem" href="{{ route('front.articles.index', ['cat' => $vitCat->slug]) }}">
                <svg class="{{ $vitColorMap[$loop->iteration % 7] }}" width="14" height="14"><use href="#i-news"/></svg>
                <span class="nxb-fitem-t">{{ $vitCat->title }}</span>
                <span class="nxb-fitem-cnt nx-num">{{ nexus_fa_num($vitCat->post_count ?? 0) }}</span>
            </a>
        @endforeach
</div>
