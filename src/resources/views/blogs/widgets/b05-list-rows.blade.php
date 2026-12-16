{{-- ============================================================
    NexusTheme — b05-list-rows — لیست عمودی مقالات با تصویر کناری
    زبان طراحی NEXSU: ردیف کارتی nxb-postrow (media + body) با نشان
    nx-badge روی تصویر. منطق قدیمی حفظ شده: toggles کارت + فالبک تصویر.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitListPosts = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 4))]);
    $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
    $vitCardOpts = [
        'showCat' => false, 'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
        'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
        'showViews' => $vitOpt('show_views', 'yes') === 'yes',
        'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
        'showDate' => $vitOpt('show_date', 'no') === 'yes',
    ];

    $head = nexus_head_data($widget, 'مقالات ویژه', 'روایت‌های مفصل هفته', 'news', route('front.articles.index'), 'نمایش همه');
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
        @if($vitListPosts->count())
            <div class="nxb-list">
                @foreach($vitListPosts as $vitPost)
                    <article class="nxb-postrow">
                        <a href="{{ nexus_article_url($vitPost) }}" class="nxb-postrow-media">
                            <img src="{{ $vitPost->image ? nexus_img($vitPost->image, 320, 320) : theme_asset('img/blog-2.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy">
                            @if($vitPost->categories->first())
                                <span class="nx-badge nx-badge--magenta nx-media-badge">{{ $vitPost->categories->first()->title }}</span>
                            @endif
                        </a>
                        <div class="nxb-postrow-body">
                            <a href="{{ nexus_article_url($vitPost) }}" class="nxb-postrow-title">{{ $vitPost->title }}</a>
                            @if($vitCardOpts['showExcerpt'])
                                <p class="nxb-postrow-ex">{{ nexus_excerpt($vitPost, 30) }}</p>
                            @endif
                            <div class="flex aic jbc g8" style="flex-wrap:wrap;margin-top:8px">
                                @php $vitAuthor = $vitPost->author ?? $vitPost->admin; @endphp
                                @if($vitCardOpts['showAuthor'] && $vitAuthor)
                                    <div class="flex aic g8"><span class="nxb-av nxb-av--sm" style="background:{{ nexus_avatar_color($vitPost) }}">{{ mb_substr($vitAuthor->full_name ?? '?', 0, 1) }}</span><span class="nxb-postrow-a">{{ $vitAuthor->full_name ?? '' }}</span></div>
                                @endif
                                <div class="nxb-postrow-meta">
                                    @if($vitCardOpts['showReading'])<span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(nexus_reading_min($vitPost)) }} دقیقه</span>@endif
                                    @if($vitCardOpts['showViews'])<span><svg width="12" height="12"><use href="#i-eye"/></svg> {{ nexus_views_fmt((int)($vitPost->view ?? 0)) }}</span>@endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
