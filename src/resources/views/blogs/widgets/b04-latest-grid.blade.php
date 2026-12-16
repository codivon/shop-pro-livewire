{{-- ============================================================
    NexusTheme — b04-latest-grid — گرید مقالات با صفحه‌بندی خودکار
    زبان طراحی NEXSU: سربرگ nx-wsec-head (قرارداد nexus_head_data) +
    گرید nxb-grid از کارت‌های مقاله (partial مشترک front::partials.blog-card).
    منطق قدیمی حفظ شده: paginated/per_page/grid_cols و toggles کارت.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitCols      = max(2, (int) $widget->option('grid_cols', 3));
    $vitPaginated = $widget->option('paginated', 'yes') === 'yes';
    $vitPosts     = $vitPaginated
        ? nexus_widget_posts_paginated($widget)
        : collect(nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('per_page', 6))]));
    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat'     => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $vitOpt('show_author', 'yes') === 'yes',
        'showDate'    => $vitOpt('show_date', 'no') === 'yes',
        'showViews'   => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
    ];

    $head = nexus_head_data($widget, 'تازه‌ترین مقالات', 'شش مطلب داغ این هفته', 'news', route('front.articles.index'), 'نمایش همه');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'news' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitPosts->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitPosts as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
            @if($vitPaginated && method_exists($vitPosts, 'hasPages') && $vitPosts->hasPages())
                @include('front::partials.nexus-pagination', ['paginator' => $vitPosts])
            @endif
        @else
            <div class="nx-empty" style="padding:26px">
                <svg width="26" height="26"><use href="#i-news"/></svg>
                <span>مقاله‌ای برای نمایش نیست.</span>
            </div>
        @endif
    </div>
</section>
