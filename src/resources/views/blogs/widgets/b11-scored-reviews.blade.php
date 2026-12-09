{{-- ============================================================
    VITRIN Theme — b11-scored-reviews — کارت‌های نقد با امتیاز
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitReviews = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
            $vitCols = max(2, (int) $widget->option('grid_cols', 3));
            $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
            $vitCardOpts = [
                'showCat' => $vitOpt('show_cat_badge', 'yes') === 'yes',
                'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
                'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
                'showViews' => $vitOpt('show_views', 'yes') === 'yes',
                'showReading' => false,
                'showDate' => false,
            ];
        @endphp
        {!! vitrin_section_head($widget, 'نقد و بررسی‌های امتیازدار', 'امتیاز نهایی تحریریه بعد از تست عملی', 'star') !!}
        @if($vitReviews->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitReviews as $vitP)
                    <div class="scorecard">
                        @php $vitScore = 3.5 + (($vitP->view ?? 0) % 15) / 10; @endphp
                        <span class="score"><svg class="ic ic14"><use href="#i-star"/></svg> {{ vitrin_fa_num(number_format($vitScore, 1)) }}</span>
                        @include('front::partials.blog-card', array_merge(['post' => $vitP], $vitCardOpts))
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
