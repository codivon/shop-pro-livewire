{{-- ============================================================
    VITRIN Theme — b04-latest-grid — گرید مقالات با صفحه‌بندی خودکار
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitCols      = max(2, (int) $widget->option('grid_cols', 3));
            $vitPaginated = $widget->option('paginated', 'yes') === 'yes';
            $vitPosts     = $vitPaginated
                ? vitrin_widget_posts_paginated($widget)
                : collect(vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('per_page', 6))]));
            $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
            $vitCardOpts = [
                'showCat'     => $vitOpt('show_cat_badge', 'yes') === 'yes',
                'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
                'showAuthor'  => $vitOpt('show_author', 'yes') === 'yes',
                'showDate'    => $vitOpt('show_date', 'no') === 'yes',
                'showViews'   => $vitOpt('show_views', 'yes') === 'yes',
                'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
            ];
        @endphp
        {!! vitrin_section_head($widget, 'تازه‌ترین مقالات', 'شش مطلب داغ این هفته', 'news', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitPosts->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitPosts as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
            @if($vitPaginated && method_exists($vitPosts, 'hasPages') && $vitPosts->hasPages())
                @include('front::partials.vitrin-pagination', ['paginator' => $vitPosts])
            @endif
        @else
            <div class="fs12 sub p24 tc">مقاله‌ای برای نمایش نیست.</div>
        @endif
    </div>
</section>
