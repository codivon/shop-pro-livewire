{{-- ============================================================
    VITRIN Theme — b36-articles-by-cat — گرید مقالات فیلترشده بر اساس دسته
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitABC = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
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
            $vitFallbackTitle = 'مقالات';
            if ($vitABC->isNotEmpty()) {
                $vitFirstCat = $vitABC->first()->categories->first();
                if ($vitFirstCat) { $vitFallbackTitle = $vitFirstCat->title; }
            }
        @endphp
        {!! vitrin_section_head($widget, $vitFallbackTitle, 'تست عملی، بدون تعارف', 'star', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitABC->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitABC as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
        @endif
    </div>
</section>
