{{-- ============================================================
    VITRIN Theme — B-15 ابر برچسب‌ها (فول‌عرض)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > stitle + tagcloud > tg
    داده: برچسب‌های واقعی مقالات (Tag + تعداد استفاده)
    گزینه‌ها: show_title/title, stitle_icon/color, count, big_threshold, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(4, (int) $widget->option('count', 14));
    $vitBig   = $widget->option('big_threshold', 'yes') === 'yes';
    $vitTags  = vitrin_widget_tags($widget, $vitCount);
    $vitMaxUsage = $vitTags->max('posts_count') ?? 1;
@endphp
@if($vitTags->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            {!! vitrin_wfull_head($widget, 'برچسب‌های داغ', 'tag', 'violet') !!}
            <div class="tagcloud">
                @foreach($vitTags as $vitTag)
                    <a class="tg {{ $vitBig && ($vitTag->posts_count / max(1, $vitMaxUsage)) > 0.5 ? 'big' : '' }}"
                       href="{{ route('front.blog.index', ['tag' => $vitTag->slug ?? $vitTag->id]) }}">{{ $vitTag->name ?? $vitTag->title }}</a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
