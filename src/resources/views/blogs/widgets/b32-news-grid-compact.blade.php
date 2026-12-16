{{-- ============================================================
    NexusTheme — b32-news-grid-compact — کارت‌های اخبار کوتاه فشرده
    زبان طراحی NEXSU: کارت افقی nxb-newscard با تصویر مربعی + عنوان +
    زمان (jdate ago عیناً حفظ شده).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitNews = nexus_widget_posts($widget, ['count' => max(2, (int) $widget->option('count', 4))]);
    $vitCols = max(2, (int) $widget->option('grid_cols', 2));

    $head = nexus_head_data($widget, 'اخبار کوتاه', 'تازه‌ترین خبرهای بازار', 'news', route('front.articles.index'), 'نمایش همه');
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
        @if($vitNews->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitNews as $vitP)
                    <a class="nx-card nx-card-pad nxb-newscard" href="{{ nexus_article_url($vitP) }}">
                        <img src="{{ $vitP->image ? nexus_img($vitP->image, 320, 320) : theme_asset('img/blog-2.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <div class="nxb-newscard-body">
                            <div class="nxb-newscard-t">{{ $vitP->title }}</div>
                            <div class="nxb-newscard-d"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
