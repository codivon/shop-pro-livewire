{{-- ============================================================
    VITRIN Theme — B-07 پرخواننده‌های هفته (Trending Week)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > trendrow (tnum + tt + tm)
    داده:    vitrin_widget_posts($widget) با source=mostviewed
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, period, count,
    post_categories, post_type, show_rank, show_views, show_date,
    show_readtime, icon_color
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget, ['source' => 'mostviewed']);
    $vitShowRank = $widget->option('show_rank', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReadtime = $widget->option('show_readtime', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitTitle = trim($widget->option('title', '')) ?: 'پرخواننده‌های هفته';
@endphp
@if($vitPosts->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-trend"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitLoop => $vitPost)
        @php
            $vitViews = $vitPost->view ?? 0;
            $vitViewTxt = $vitViews >= 1000 ? rtrim(rtrim(number_format($vitViews / 1000, 1), '0'), '.') . 'k' : $vitViews;
            $vitReadMin = max(1, ceil(str_word_count(strip_tags($vitPost->content ?? '')) / 200));
        @endphp
        <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
            @if($vitShowRank) <span class="tnum">{{ vitrin_fa_num($vitLoop + 1) }}</span> @endif
            <span>
                <span class="tt">{{ $vitPost->title }}</span>
                <span class="tm">
                    @if($vitShowViews) <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', $vitViewTxt)) }}</span> @endif
                    @if($vitShowReadtime) <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitReadMin) }} دقیقه</span> @endif
                </span>
            </span>
        </a>
    @endforeach
</div>
@endif
