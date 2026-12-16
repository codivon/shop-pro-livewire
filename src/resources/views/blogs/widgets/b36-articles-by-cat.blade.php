{{-- ============================================================
    NexusTheme — b36-articles-by-cat — گرید مقالات فیلترشده بر اساس دسته
    زبان طراحی NEXSU: سربرگ nx-wsec-head + گرید nxb-grid از کارت‌های مقاله
    (partial مشترک front::partials.blog-card). toggles عیناً حفظ شده.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitABC = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
    $vitCols = max(2, (int) $widget->option('grid_cols', 3));
    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat' => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
        'showViews' => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => false,
        'showDate' => false,
    ];
    $vitFallbackTitle = 'مقالات';
    if ($vitABC->isNotEmpty()) {
        $vitFirstCat = $vitABC->first()->categories->first();
        if ($vitFirstCat) { $vitFallbackTitle = $vitFirstCat->title; }
    }

    $head = nexus_head_data($widget, $vitFallbackTitle, 'تست عملی، بدون تعارف', 'star', route('front.articles.index'), 'نمایش همه');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'star' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitABC->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitABC as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
        @endif
    </div>
</section>
