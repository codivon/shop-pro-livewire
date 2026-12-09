{{-- ============================================================
    VITRIN Theme — B-34 آمار مجله (اعداد واقعی)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > grid gc4 > stat > num + lbl
    داده واقعی: تعداد مقاله، نویسندهٔ فعال، مجموع بازدید، تعداد نظر تأییدشده
    گزینه‌ها: stat_posts/authors/views/comments, lbl_*, mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitStats = collect();

    if ($widget->option('stat_posts', 'yes') === 'yes') {
        $vitStats->push(['num' => vitrin_fa_num(\App\Models\Post::published()->count()), 'lbl' => $widget->option('lbl_posts', 'مقاله منتشرشده'), 'color' => 'red']);
    }
    if ($widget->option('stat_authors', 'yes') === 'yes') {
        $vitAuthorsCnt = \App\Models\Admin::query()->whereHas('posts', fn ($q) => $q->published())->count();
        $vitStats->push(['num' => vitrin_fa_num($vitAuthorsCnt), 'lbl' => $widget->option('lbl_authors', 'نویسنده فعال'), 'color' => 'violet']);
    }
    if ($widget->option('stat_views', 'yes') === 'yes') {
        $vitViews = (int) \App\Models\Post::published()->sum('view');
        $vitViewsTxt = $vitViews >= 1000000
            ? rtrim(rtrim(number_format($vitViews / 1000000, 1, '.', ''), '0'), '.') . 'M'
            : ($vitViews >= 1000 ? rtrim(rtrim(number_format($vitViews / 1000, 1, '.', ''), '0'), '.') . 'k' : (string) $vitViews);
        $vitStats->push(['num' => vitrin_fa_num(str_replace('.', '٫', $vitViewsTxt)), 'lbl' => $widget->option('lbl_views', 'بازدید مقالات'), 'color' => 'green']);
    }
    if ($widget->option('stat_comments', 'yes') === 'yes') {
        $vitCommentsCnt = \App\Models\Comment::query()->where('status', 'accepted')->where('commentable_type', \App\Models\Post::class)->count();
        $vitStats->push(['num' => vitrin_fa_num($vitCommentsCnt), 'lbl' => $widget->option('lbl_comments', 'نظر ثبت‌شده'), 'color' => 'orange']);
    }
@endphp
@if($vitStats->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="grid gc{{ min(4, $vitStats->count()) }}" style="grid-template-columns:repeat({{ $vitStats->count() }},1fr)">
            @foreach($vitStats as $vitStat)
                <div class="stat"><div class="num {{ $vitStat['color'] }}">{{ $vitStat['num'] }}</div><div class="lbl">{{ $vitStat['lbl'] }}</div></div>
            @endforeach
        </div>
    </div>
</section>
@endif
