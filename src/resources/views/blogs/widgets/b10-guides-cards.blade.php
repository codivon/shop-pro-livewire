{{-- ============================================================
    NexusTheme — b10-guides-cards — گرید کارت‌های راهنمای خرید / سبک زندگی / آموزش
    زبان طراحی NEXSU: سربرگ nx-wsec-head + گرید nxb-grid از کارت‌های مقاله
    (partial مشترک front::partials.blog-card). toggles عیناً حفظ شده.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitGuides = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 4))]);
    $vitCols = max(2, (int) $widget->option('grid_cols', 4));
    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat' => $vitOpt('show_cat_badge', 'yes') === 'yes',
        'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
        'showViews' => $vitOpt('show_views', 'no') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
        'showDate' => $vitOpt('show_date', 'no') === 'yes',
    ];

    $head = nexus_head_data($widget, 'راهنماهای خرید', 'قبل از پرداخت، این‌ها را بخوانید', 'news', route('front.articles.index'), 'نمایش همه');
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
        @if($vitGuides->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitGuides as $vitPost)
                    @include('front::partials.blog-card', array_merge(['post' => $vitPost], $vitCardOpts))
                @endforeach
            </div>
        @endif
    </div>
</section>
