{{-- ============================================================
    VITRIN Theme — B-34 آمار مجله (Blog Stats)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc4 > stat (num + lbl)
    داده:    vitrin_widget_blog_stats($widget)
             کلیدها: posts | authors | views | comments
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    show_total_posts, show_total_authors, show_total_comments,
    show_total_categories, show_avg_views, grid_cols
    ============================================================ --}}
@php
    $vitStats = vitrin_widget_blog_stats($widget);
    $vitColsOpt = (int) $widget->option('grid_cols', '4');
    $vitItems = [];
    if ($widget->option('show_total_posts', 'yes') === 'yes' && ($vitStats['posts'] ?? null) !== null)
        $vitItems[] = ['num' => vitrin_fa_num($vitStats['posts']), 'lbl' => 'مقاله منتشرشده', 'color' => 'red'];
    if ($widget->option('show_total_authors', 'yes') === 'yes' && ($vitStats['authors'] ?? null) !== null)
        $vitItems[] = ['num' => vitrin_fa_num($vitStats['authors']), 'lbl' => 'نویسنده فعال', 'color' => 'violet'];
    if ($widget->option('show_avg_views', 'yes') === 'yes' && ($vitStats['views'] ?? null) !== null)
        $vitItems[] = ['num' => vitrin_fa_num(number_format($vitStats['views'])), 'lbl' => 'بازدید مقالات', 'color' => 'teal'];
    if ($widget->option('show_total_comments', 'yes') === 'yes' && ($vitStats['comments'] ?? null) !== null)
        $vitItems[] = ['num' => vitrin_fa_num($vitStats['comments']), 'lbl' => 'نظر ثبت‌شده', 'color' => 'orange'];
    $vitCols = min($vitColsOpt, max(2, count($vitItems)));
@endphp
@if(!empty($vitItems))
<div>
    <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
        @foreach($vitItems as $vitStat)
            <div class="stat">
                <div class="num {{ $vitStat['color'] }}">{{ $vitStat['num'] }}</div>
                <div class="lbl">{{ $vitStat['lbl'] }}</div>
            </div>
        @endforeach
    </div>
</div>
@endif
