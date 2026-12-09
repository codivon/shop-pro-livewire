{{-- ============================================================
    VITRIN Theme — B-11 نقدهای امتیازدار (Scored Reviews)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — scorecard (score + postcard)
    داده:    vitrin_widget_posts($widget) با source=mostcommented
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, grid_cols, card_style,
    image_ratio, show_excerpt, show_author, show_date, show_comments,
    show_cat_badge, show_reading, show_score, min_score, excerpt_length,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitCols = (int) $widget->option('grid_cols', '3');
    $vitShowScore = $widget->option('show_score', 'yes') === 'yes';
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'نقد و بررسی‌های امتیازدار', 'تست عملی با امتیاز نهایی تیم تحریریه', 'star') !!}
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitPosts as $vitPost)
            @php $vitScore = $vitPost->score ?? $vitPost->rating ?? null; @endphp
            <div class="scorecard">
                @if($vitShowScore && $vitScore)
                    <span class="score"><svg class="ic ic14"><use href="#i-star"/></svg> {{ vitrin_fa_num(number_format($vitScore, 1)) }}</span>
                @endif
                @include('front::partials.blog-card', [
                    'post' => $vitPost,
                    'showCat' => $vitShowCat,
                    'showAuthor' => $vitShowAuthor,
                    'showViews' => $vitShowViews,
                    'showReading' => $vitShowReading,
                    'showExcerpt' => $vitShowExcerpt,
                ])
            </div>
        @endforeach
    </div>
</div>
@endif
