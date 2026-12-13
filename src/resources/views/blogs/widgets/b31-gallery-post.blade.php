{{-- ============================================================
    VITRIN Theme — b31-gallery-post — گرید گالری تصاویر کاربران
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitGallery = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
            $vitCols = max(2, (int) $widget->option('grid_cols', 3));
            $vitFooter = trim((string) vitrin_copt($widget, 'footer_text', ''));
        @endphp
        {!! vitrin_section_head($widget, 'گالری خوانندگان', 'عکس‌های واقعی محصولات از دست خریداران', 'image') !!}
        @if($vitGallery->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitGallery as $vitP)
                    <a class="ugc" href="{{ vitrin_article_url($vitP) }}">
                        <img src="{{ $vitP->image ? vitrin_img($vitP->image, 320, 320) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg> {{ vitrin_views_fmt((int)($vitP->view ?? 0)) }}</span>
                    </a>
                @endforeach
            </div>
            @if($vitFooter)
                <div class="fs11 sub tc mt12">{!! $vitFooter !!}</div>
            @endif
        @endif
    </div>
</section>
