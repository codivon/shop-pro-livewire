{{-- ============================================================
    VITRIN Theme — B-26 کارت مصاحبه (Interview Card)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — postrow با pimg grad-dark + avatar av-64
    داده:    vitrin_widget_posts($widget) با source=category
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, image_ratio,
    show_excerpt, show_author, show_date, show_comments, show_cat_badge,
    show_reading, excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitPosts->count())
<div>
    @php $vitPost = $vitPosts->first(); @endphp
    @php
        $vitAu = $vitPost->author ?? $vitPost->admin;
        $vitAuName = $vitAu->full_name ?? $vitAu->name ?? '';
        $vitReadMin = max(1, ceil(str_word_count(strip_tags($vitPost->content ?? '')) / 200));
        $vitViews = $vitPost->view ?? 0;
        $vitViewTxt = $vitViews >= 1000 ? rtrim(rtrim(number_format($vitViews / 1000, 1), '0'), '.') . 'k' : $vitViews;
    @endphp
    <article class="postrow">
        <div class="pimg grad-dark" style="display:grid;place-items:center">
            <span class="avatar av-64" style="background:rgba(255,255,255,.14)">{{ mb_substr($vitAuName, 0, 1) }}</span>
        </div>
        <div class="pbody">
            <span class="badge b-soft-red" style="width:fit-content">{{ trim($widget->option('title', '')) ?: 'گفت‌وگو' }}</span>
            <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="ptitle">{{ $vitPost->title }}</a>
            @if($vitShowExcerpt)
                <p class="fs11 sub clamp2 fw5">{{ trim(strip_tags($vitPost->description ?? $vitPost->short_description ?? '')) }}</p>
            @endif
            <div class="row between mt8 wrap-f g10">
                <div class="row g8">
                    @if($vitShowAuthor && $vitAuName)
                        <span class="avatar av-24" style="background:{{ $vitPalette[($vitPost->id ?? 0) % 8] }}">{{ mb_substr($vitAuName, 0, 1) }}</span>
                        <span class="fs11 fw8">{{ $vitAuName }}</span>
                    @endif
                </div>
                <div class="row g12 fs10 sub fw6">
                    @if($vitShowReading) <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitReadMin) }} دقیقه</span> @endif
                    @if($vitShowViews) <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', $vitViewTxt)) }}</span> @endif
                </div>
            </div>
        </div>
    </article>
</div>
@endif
