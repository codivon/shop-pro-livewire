{{-- ============================================================
    VITRIN Theme — b08-video-articles — کارت‌های ویدیو با دکمه پخش
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitVids = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
            $vitCols = max(2, (int) $widget->option('grid_cols', 3));
        @endphp
        {!! vitrin_section_head($widget, 'ویدیوهای مجله', 'تازه‌ترین تولیدات تصویری', 'video', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitVids->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitVids as $vitP)
                    <a href="{{ vitrin_article_url($vitP) }}" class="videocard">
                        <img src="{{ $vitP->image ? vitrin_img($vitP->image, 320, 320) : theme_asset('img/blog/video.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <span class="play"><svg class="ic ic20"><use href="#i-play"/></svg></span>
                        <span class="vdur">{{ vitrin_fa_num(vitrin_reading_min($vitP)) }}:{{ vitrin_fa_num(($vitP->id ?? 0) % 50 + 10) }}</span>
                        <div class="vt">{{ $vitP->title }}</div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
