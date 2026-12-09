{{-- ============================================================
    VITRIN Theme — B-01 مقاله شاخص (Featured Hero)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — feat-hero (feat-main + feat-side)
    داده:    vitrin_widget_posts($widget) بر اساس source/post_type/count
    تمام آپشن‌ها داینامیک: title, subtitle, bg_style, bg_custom,
    container, mt, mb, source, post_type, count, post_categories,
    hero_layout, show_excerpt, show_author, show_date, show_comments,
    show_cat_badge, show_reading, excerpt_length, image_ratio, title_link
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitPosts = vitrin_widget_posts($widget);
    $vitLayout = $widget->option('hero_layout', 'split');
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="feat-hero" data-layout="{{ $vitLayout }}">
            @php $vitMain = $vitPosts->first(); $vitSide = $vitPosts->skip(1); @endphp
            <a href="{{ route('front.articles.show', ['slug' => $vitMain->slug]) }}" class="feat-main">
                <img src="{{ $vitMain->image ? asset($vitMain->image) : theme_asset('img/blog/hero1.jpg') }}" alt="{{ $vitMain->title }}" loading="eager">
                <span class="shade"></span>
                <div class="fbody">
                    @if($vitShowCat && ($vitMain->category->title ?? $vitMain->categories->first()->title ?? null))
                        <div class="ftags">
                            <span class="ftag">{{ $vitMain->category->title ?? $vitMain->categories->first()->title }}</span>
                        </div>
                    @endif
                    <h2 class="ftitle">{{ $vitMain->title }}</h2>
                    <div class="fmeta">
                        @if($vitShowAuthor && ($vitMain->author->full_name ?? $vitMain->admin->name ?? null))
                            @php $vitAu = $vitMain->author ?? $vitMain->admin; @endphp
                            <span class="m"><span class="avatar av-24" style="background:{{ $vitPalette[($vitMain->id ?? 0) % 8] }}">{{ mb_substr($vitAu->full_name ?? $vitAu->name ?? '', 0, 1) }}</span> {{ $vitAu->full_name ?? $vitAu->name }}</span>
                        @endif
                        @if($vitShowReading)
                            <span class="m"><svg class="ic ic14"><use href="#i-clock"/></svg> {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags($vitMain->content ?? '')) / 200))) }} دقیقه</span>
                        @endif
                        @if($vitShowViews)
                            <span class="m"><svg class="ic ic14"><use href="#i-eye"/></svg> {{ vitrin_fa_num($vitMain->view ?? 0) }} بازدید</span>
                        @endif
                    </div>
                </div>
            </a>
            @if($vitSide->count() && in_array($vitLayout, ['split', 'carousel']))
                <div class="feat-side">
                    @foreach($vitSide as $vitPost)
                        <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="feat-mini">
                            <img src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/hero1.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy">
                            <span class="shade"></span>
                            <div class="ft">{{ $vitPost->title }}</div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endif
