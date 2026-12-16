{{-- ============================================================
    NexusTheme — NB-05 جدیدترین مقالات (گرید اصلی با صفحه‌بندی)
    ------------------------------------------------------------
    مارک‌آپ عیناً: سربرگ + گرید nx-blog-grid از nx-post-card +
    صفحه‌بندی تم زیر گرید (وقتی paginated=yes).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'جدیدترین مقالات', 'FRESH DROP', 'تازه‌های تحریریه', route('front.articles.index'), 'همه مقالات');

    $nxPaginated = nexus_copt($widget, 'paginated', 'yes') === 'yes';
    $nxPosts = $nxPaginated
        ? nexus_widget_posts_paginated($widget)
        : collect(nexus_widget_posts($widget, ['count' => max(1, (int) nexus_copt($widget, 'per_page', 9) ?: 9)]));
    $nxCols = max(2, (int) nexus_copt($widget, 'grid_cols', 3) ?: 3);
    $nxOpt = fn ($k, $d = 'yes') => nexus_copt($widget, $k, $d);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="جدیدترین مقالات">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        @if(count($nxPosts))
            <div class="nx-blog-grid nx-blog-grid-{{ $nxCols }}">
                @foreach($nxPosts as $nxPost)
                    @include('front::partials.blog-card', [
                        'post' => $nxPost,
                        'showCat' => $nxOpt('show_cat_badge') === 'yes',
                        'showExcerpt' => $nxOpt('show_excerpt') === 'yes',
                        'showAuthor' => false,
                        'showDate' => 'no',
                        'showViews' => $nxOpt('show_views') === 'yes',
                        'showReading' => $nxOpt('show_reading') === 'yes',
                    ])
                @endforeach
            </div>
            @if($nxPaginated && method_exists($nxPosts, 'hasPages') && $nxPosts->hasPages())
                @include('front::partials.nexus-pagination', ['paginator' => $nxPosts])
            @endif
        @else
            <div class="nx-empty" style="padding:26px">
                <svg width="26" height="26"><use href="#i-news"/></svg>
                <span>مقاله‌ای برای نمایش نیست.</span>
            </div>
        @endif
    </div>
</section>
