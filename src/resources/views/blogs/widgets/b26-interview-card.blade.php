{{-- ============================================================
    VITRIN Theme — B-26 کارت گفت‌وگو
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > postrow با pimg گرادیان تیره + آواتار
    داده: یک مقالهٔ مشخص (منبع + دسته)؛ آواتار = حرف اول نویسنده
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

    $vitPost = vitrin_widget_posts($widget, ['count' => 1])->first();
    $vitAuthor = $vitPost->admin ?? null;
    $vitAuthorName = $vitAuthor ? trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')) : '';
@endphp
@if($vitPost)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <article class="postrow">
            <div class="pimg grad-dark" style="display:grid;place-items:center">
                <span class="avatar av-64" style="background:rgba(255,255,255,.14)">{{ mb_substr($vitAuthorName ?: $vitPost->title, 0, 1) }}</span>
            </div>
            <div class="pbody">
                @if($vitBadgeText)
                    <span class="badge b-soft-red" style="width:fit-content">{{ $vitBadgeText }}</span>
                @endif
                <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="ptitle">{{ $vitPost->title }}</a>
                <p class="fs11 sub clamp2 fw5">{{ mb_substr(trim(strip_tags((string) ($vitPost->summary ?? $vitPost->content ?? ''))), 0, $vitExcerptLen) }}</p>
                <div class="row between mt8 wrap-f g10">
                    @if($vitShowAuthor && $vitAuthorName)
                        <div class="row g8"><span class="avatar av-24" style="background:#8b5cf6">{{ mb_substr($vitAuthorName, 0, 1) }}</span><span class="fs11 fw8">{{ $vitAuthorName }}</span></div>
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
