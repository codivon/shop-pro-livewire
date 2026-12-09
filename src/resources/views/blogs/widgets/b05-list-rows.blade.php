{{-- ============================================================
    VITRIN Theme — B-05 ردیفی مقالات ویژه
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + col g14 > postrow
    داده: مقالات (نشان دسته اختیاری روی عکس)
    گزینه‌ها: sec-head*, source, post_categories, count, show_badge,
              show_* (toggleها), mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(1, (int) $widget->option('count', 4));
    $vitShowBadge = $widget->option('show_badge', 'no') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitExcerptLen = (int) $widget->option('excerpt_length', 90);
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    $vitPosts = vitrin_widget_posts($widget, ['count' => $vitCount]);
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'مقالات ویژه', 'روایت‌های مفصل هفته', 'list') !!}
        <div class="col g14">
            @foreach($vitPosts as $vitPost)
                @php
                    $vitAuthor = $vitPost->admin;
                    $vitCat = $vitPost->category->title ?? ($vitPost->categories->first()->title ?? null);
                @endphp
                <article class="postrow">
                    <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="pimg">
                        <img src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/guide.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy" decoding="async">
                        @if($vitShowBadge && $vitCat)
                            <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">{{ $vitCat }}</span>
                        @endif
                    </a>
                    <div class="pbody">
                        <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="ptitle">{{ $vitPost->title }}</a>
                        @if($vitShowExcerpt)
                            <p class="fs11 sub clamp2 fw5">{{ mb_substr(trim(strip_tags((string) ($vitPost->summary ?? $vitPost->content ?? ''))), 0, $vitExcerptLen) }}</p>
                        @endif
                        <div class="row between mt8 wrap-f g10">
                            @if($vitShowAuthor && $vitAuthor)
                                <div class="row g8"><span class="avatar av-24" style="background:{{ $vitPalette[$vitPost->id % 8] }}">{{ mb_substr(trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')), 0, 1) }}</span><span class="fs11 fw8">{{ trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')) }}</span></div>
                            @endif
                            <div class="row g12 fs10 sub fw6">
                                @if($vitShowReading) <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))) }} دقیقه</span> @endif
                                @if($vitShowViews) <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num($vitPost->view ?? 0) }}</span> @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
