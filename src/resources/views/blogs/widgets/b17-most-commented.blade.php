{{-- ============================================================
    VITRIN Theme — B-17 پربحث‌ترین‌ها (Most Commented)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > trendrow (tt + tm chat+clock)
    داده:    vitrin_widget_posts($widget) با source=mostcommented
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, count, period,
    post_categories, show_comments, show_date, show_comment_count, icon_color
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget, ['source' => 'mostcommented']);
    $vitShowComments = $widget->option('show_comments', 'yes') === 'yes';
    $vitShowDate = $widget->option('show_date', 'yes') === 'yes';
    $vitIconColor = $widget->option('icon_color', 'teal');
    $vitTitle = trim($widget->option('title', '')) ?: 'پربحث‌ترین‌ها';
@endphp
@if($vitPosts->count())
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-chat"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPosts as $vitPost)
        @php $vitCnt = $vitPost->accepted_comments_count ?? $vitPost->acceptedComments()->count(); @endphp
        <a class="trendrow" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
            <span>
                <span class="tt">{{ $vitPost->title }}</span>
                <span class="tm">
                    @if($vitShowComments) <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num($vitCnt) }} نظر</span> @endif
                    @if($vitShowDate) <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitPost->created_at)->ago() }}</span> @endif
                </span>
            </span>
        </a>
    @endforeach
</div>
@endif
