{{-- ============================================================
    VITRIN Theme — B-12 تیزر مقایسه (ردیفی)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > postrow (تک‌مقاله با نشان)
    داده: یک مقالهٔ مشخص (منبع + دسته)
    گزینه‌ها: source, post_categories, badge_text, excerpt_length,
              show_author, show_reading, show_views, mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBadgeText = trim($widget->option('badge_text', ''));
    $vitExcerptLen = (int) $widget->option('excerpt_length', 120);
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    $vitPost = vitrin_widget_posts($widget, ['count' => 1])->first();
@endphp
@if($vitPost)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <article class="postrow">
            <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="pimg">
                <img src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/laptop.jpg') }}" alt="{{ $vitPost->title }}">
                @php $vitBadge = $vitBadgeText !== '' ? $vitBadgeText : ($vitPost->category->title ?? ($vitPost->categories->first()->title ?? null)); @endphp
                @if($vitBadge)
                    <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">{{ $vitBadge }}</span>
                @endif
            </a>
            <div class="pbody">
                <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="ptitle">{{ $vitPost->title }}</a>
                <p class="fs11 sub clamp2 fw5">{{ mb_substr(trim(strip_tags((string) ($vitPost->summary ?? $vitPost->content ?? ''))), 0, $vitExcerptLen) }}</p>
                <div class="row between mt8 wrap-f g10">
                    @if($vitShowAuthor && $vitPost->admin)
                        @php $vitAuthor = $vitPost->admin; $vitAuthorName = trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')); @endphp
                        <div class="row g8"><span class="avatar av-24" style="background:{{ $vitPalette[$vitPost->id % 8] }}">{{ mb_substr($vitAuthorName, 0, 1) }}</span><span class="fs11 fw8">{{ $vitAuthorName }}</span></div>
                    @endif
                    <div class="row g12 fs10 sub fw6">
                        @if($vitShowReading) <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))) }} دقیقه</span> @endif
                        @if($vitShowViews) <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num($vitPost->view ?? 0) }}</span> @endif
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>
@endif
