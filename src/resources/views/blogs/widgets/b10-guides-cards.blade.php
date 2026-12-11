{{-- ============================================================
    VITRIN Theme — b10-guides-cards — گرید کارت‌های راهنمای خرید / سبک زندگی / آموزش
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitGuides = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 4))]);
            $vitCols = max(2, (int) $widget->option('grid_cols', 4));
            $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
            $vitCardOpts = [
                'showCat' => $vitOpt('show_cat_badge', 'yes') === 'yes',
                'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
                'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
                'showViews' => $vitOpt('show_views', 'no') === 'yes',
                'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
                'showDate' => $vitOpt('show_date', 'no') === 'yes',
            ];
        @endphp
        {!! vitrin_section_head($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوانید', 'book', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitGuides->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitGuides as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
        @endif
    </div>
</section>
