{{-- ============================================================
    NexusTheme — b45-sidebar-tags — برچسب‌های داغ (سایدبار)
    زبان طراحی NEXSU: nx-side-card + nx-side-title + چیپ‌های nx-chip
    (قرارداد blog.html [NB-021] برچسب‌های داغ).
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

    $vitTags = nexus_widget_tags($widget, max(4, (int) $widget->option('count', 12)));
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'برچسب‌های داغ'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'tag'));
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'tag' }}"/></svg> {{ $vitTitle }}</div>
    @if($vitTags->count())
        <div class="flex g8" style="flex-wrap:wrap">
            @foreach($vitTags as $vitTag)
                <a class="nx-chip nxb-chip-sm{{ ($loop->iteration % 5 === 1) ? ' nxb-chip-big' : '' }}" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
            @endforeach
        </div>
    @endif
</div>
