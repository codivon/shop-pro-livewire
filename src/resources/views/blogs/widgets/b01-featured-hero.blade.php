{{-- ============================================================
    VITRIN Theme — B-01 قهرمان صفحه (Hero)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > feat-hero > feat-main + feat-side
    داده: مقالهٔ اول = feat-main، دو مقالهٔ بعدی = feat-mini
    گزینه‌ها: source, post_categories, show_tags, show_meta, show_views, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitPosts = vitrin_widget_posts($widget, ['count' => 3]);
    $vitShowTags = $widget->option('show_tags', 'yes') === 'yes';
    $vitShowMeta = $widget->option('show_meta', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="feat-hero">
            @php $vitMain = $vitPosts->first(); @endphp
            <a href="{{ route('front.articles.show', ['slug' => $vitMain->slug]) }}" class="feat-main">
                <img src="{{ $vitMain->image ? asset($vitMain->image) : theme_asset('img/blog/review.jpg') }}" alt="{{ $vitMain->title }}">
                <span class="shade"></span>
                <div class="fbody">
                    @if($vitShowTags)
                        <div class="ftags">
                            @php $vitTag = $vitMain->category->title ?? ($vitMain->categories->first()->title ?? null); @endphp
                            @if($vitTag) <span class="ftag">{{ $vitTag }}</span> @endif
                        </div>
                    @endif
                    <h2 class="ftitle">{{ $vitMain->title }}</h2>
                    @if($vitShowMeta)
                        <div class="fmeta">
                            @php $vitAuthor = $vitMain->admin; @endphp
                            @if($vitAuthor)
                                <span class="m"><span class="avatar av-24" style="background:{{ $vitPalette[$vitMain->id % 8] }}">{{ mb_substr(trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')), 0, 1) }}</span> {{ trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')) }}</span>
                            @endif
                            <span class="m"><svg class="ic ic14"><use href="#i-clock"/></svg> {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags((string) ($vitMain->content ?? ''))) / 200))) }} دقیقه</span>
                            @if($vitShowViews)
                                <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ vitrin_fa_num($vitMain->view ?? 0) }} بازدید</span>
                            @endif
                        </div>
                    @endif
                </div>
            </a>
            @php $vitSide = $vitPosts->slice(1)->take(2); @endphp
            @if($vitSide->count())
                <div class="feat-side">
                    @foreach($vitSide as $vitMini)
                        <a href="{{ route('front.articles.show', ['slug' => $vitMini->slug]) }}" class="feat-mini">
                            <img src="{{ $vitMini->image ? asset($vitMini->image) : theme_asset('img/blog/gaming.jpg') }}" alt="{{ $vitMini->title }}">
                            <span class="shade"></span>
                            <div class="ft">{{ $vitMini->title }}</div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endif
