{{-- ============================================================
    VITRIN Theme — B-15 ابر برچسب‌ها (Tags Cloud)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > tagcloud > tg (big if popular)
    داده:    vitrin_widget_tags($widget, $count)
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, count, sort_by,
    min_usage, varied_size, icon_color
    ============================================================ --}}
@php
    $vitTags = vitrin_widget_tags($widget, (int) $widget->option('count', 20));
    $vitVaried = $widget->option('varied_size', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'violet');
    $vitTitle = trim($widget->option('title', '')) ?: 'برچسب‌های داغ';
    $vitMaxUsage = $vitTags->max('posts_count') ?? 1;
@endphp
@if($vitTags->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-tag"/></svg> {{ $vitTitle }}</div>
    <div class="tagcloud">
        @foreach($vitTags as $vitTag)
            @php $vitBig = $vitVaried && ($vitTag->posts_count / max(1, $vitMaxUsage)) > 0.5; @endphp
            <a class="tg {{ $vitBig ? 'big' : '' }}" href="{{ route('front.blog.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
        @endforeach
    </div>
</div>
@endif
