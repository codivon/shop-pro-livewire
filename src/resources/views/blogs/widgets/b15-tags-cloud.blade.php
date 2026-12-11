{{-- ============================================================
    VITRIN Theme — b15-tags-cloud — ابر برچسب‌های داغ
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ / فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTags = vitrin_widget_tags($widget, max(5, (int) $widget->option('count', 14)));
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'tag'));
        @endphp
        @if($vitTags->count())
            <div class="wfull">
                @if($vitShowTitle && $vitTitle !== '')
                    <div class="stitle"><svg class="ic ic16 violet"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
                @endif
                <div class="tagcloud">
                    @foreach($vitTags as $vitTag)
                        <a class="tg{{ ($loop->iteration % 5 === 0) ? ' big' : '' }}" href="{{ route('front.articles.index', ['tag' => $vitTag->slug ?? $vitTag->name]) }}">{{ $vitTag->name }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
