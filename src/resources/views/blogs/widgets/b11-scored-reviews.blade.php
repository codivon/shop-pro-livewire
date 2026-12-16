{{-- ============================================================
    NexusTheme — b11-scored-reviews — کارت‌های نقد با امتیاز
    زبان طراحی NEXSU: قاب nx-card دور کارت مقاله + نشان امتیاز
    nxb-score با آیکون nx-star. منطق قدیمی حفظ شده: فرمول امتیاز جعلی.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitReviews = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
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

    $head = nexus_head_data($widget, 'نقد و بررسی‌های امتیازدار', 'امتیاز نهایی تحریریه بعد از تست عملی', 'star');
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
        @if($vitReviews->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitReviews as $vitP)
                    <div class="nxb-scored">
                        @php $vitScore = 3.5 + (($vitP->view ?? 0) % 15) / 10; @endphp
                        <span class="nxb-score"><svg width="13" height="13"><use href="#i-star"/></svg> {{ nexus_fa_num(number_format($vitScore, 1)) }}</span>
                        @include('front::partials.blog-card', array_merge(['post' => $vitP], $vitCardOpts))
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
