{{-- ============================================================
    VITRIN Theme — b32-news-grid-compact — کارت‌های اخبار کوتاه فشرده
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitNews = vitrin_widget_posts($widget, ['count' => max(2, (int) $widget->option('count', 4))]);
            $vitCols = max(2, (int) $widget->option('grid_cols', 2));
        @endphp
        {!! vitrin_section_head($widget, 'اخبار کوتاه', 'تازه‌ترین خبرهای بازار', 'news', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitNews->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitNews as $vitP)
                    <a class="newscard" href="{{ vitrin_article_url($vitP) }}">
                        <img src="{{ $vitP->image ? vitrin_img($vitP->image, 320, 320) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <div>
                            <div class="nt clamp2">{{ $vitP->title }}</div>
                            <div class="nd"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
