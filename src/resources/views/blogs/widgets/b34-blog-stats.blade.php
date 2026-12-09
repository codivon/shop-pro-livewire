{{-- ============================================================
    VITRIN Theme — B-34 آمار مجله (Blog Stats)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc4 > stat (num + lbl)
    داده:    vitrin_widget_blog_stats($widget)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    show_total_posts, show_total_authors, show_total_comments,
    show_total_categories, show_avg_views, grid_cols
    ============================================================ --}}
@php
    $vitStats = vitrin_widget_blog_stats($widget);
    $vitCols = (int) $widget->option('grid_cols', '4');
    $vitItems = [];
    if ($widget->option('show_total_posts', 'yes') === 'yes') $vitItems[] = ['num' => vitrin_fa_num($vitStats['posts'] ?? 0), 'lbl' => 'مقاله منتشرشده', 'color' => 'red'];
    if ($widget->option('show_total_authors', 'yes') === 'yes') $vitItems[] = ['num' => vitrin_fa_num($vitStats['authors'] ?? 0), 'lbl' => 'نویسنده فعال', 'color' => 'violet'];
    if ($widget->option('show_total_categories', 'yes') === 'yes') $vitItems[] = ['num' => vitrin_fa_num($vitStats['categories'] ?? 0), 'lbl' => 'دسته مجله', 'color' => 'green'];
    if ($widget->option('show_total_comments', 'yes') === 'yes') $vitItems[] = ['num' => vitrin_fa_num($vitStats['comments'] ?? 0), 'lbl' => 'نظر ثبت‌شده', 'color' => 'orange'];
    if ($widget->option('show_avg_views', 'no') === 'yes') $vitItems[] = ['num' => vitrin_fa_num($vitStats['avg_views'] ?? 0), 'lbl' => 'میانگین بازدید', 'color' => 'teal'];
    $vitCols = min($vitCols, max(2, count($vitItems)));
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
