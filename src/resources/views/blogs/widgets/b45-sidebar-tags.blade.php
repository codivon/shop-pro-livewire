{{-- ============================================================
    VITRIN Theme — b45-sidebar-tags — برچسب‌های داغ (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — ابر برچسب tagcloud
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

    $vitTags = vitrin_widget_tags($widget, max(4, (int) $widget->option('count', 12)));
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'برچسب‌های داغ'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'tag'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 violet"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @if($vitTags->count())
        <div class="tagcloud">
            @foreach($vitTags as $vitTag)
                <a class="tg{{ ($loop->iteration % 5 === 1) ? ' big' : '' }}" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
            @endforeach
        </div>
    @endif
</div>
