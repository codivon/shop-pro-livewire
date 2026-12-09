{{-- ============================================================
    VITRIN Theme — b02-news-ticker — نوار خبر فوری متحرک
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTickerPosts = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
            $vitLabel = trim((string) vitrin_copt($widget, 'label', 'داغ‌ترین‌ها'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'zap'));
        @endphp
        @if($vitTickerPosts->count())
            <div class="ticker">
                <div class="tlabel"><svg class="ic ic14"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitLabel }}</div>
                <div class="marquee-wrap grow">
                    <div class="marquee-track">
                        @foreach($vitTickerPosts as $vitP)
                            <a href="{{ vitrin_article_url($vitP) }}">{{ $vitP->title }}</a>
                        @endforeach
                        @foreach($vitTickerPosts as $vitP)
                            <a href="{{ vitrin_article_url($vitP) }}">{{ $vitP->title }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
