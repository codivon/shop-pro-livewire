{{-- ============================================================
    VITRIN Theme — b19-sidebar-categories — فهرست دسته‌های سایدبار با تعداد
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
            $vitCats = vitrin_widget_blog_categories($widget, max(3, (int) $widget->option('count', 7)));
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'دسته‌های مجله'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'grid'));
            $vitColorMap = ['red', 'gold', 'orange', 'violet', 'teal', 'green', 'pink'];
        @endphp
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
        @foreach($vitCats as $vitCat)
            <a class="fitem" href="{{ route('front.articles.index', ['cat' => $vitCat->slug]) }}">
                <svg class="ic ic14 {{ $vitColorMap[$loop->iteration % 7] }}"><use href="#i-book"/></svg>
                {{ $vitCat->title }}
                <span class="cnt">{{ vitrin_fa_num($vitCat->post_count ?? 0) }}</span>
            </a>
        @endforeach
</div>
