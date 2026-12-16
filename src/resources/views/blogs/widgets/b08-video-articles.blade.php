{{-- ============================================================
    NexusTheme — b08-video-articles — کارت‌های ویدیو با دکمه پخش
    زبان طراحی NEXSU: کارت ویدیو با nx-video-play (partial مقاله) +
    مدت‌زمان nxb-vid-dur + عنوان. منطق قدیمی حفظ شده: مدت جعلی بر اساس id.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitVids = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 3))]);
    $vitCols = max(2, (int) $widget->option('grid_cols', 3));

    $head = nexus_head_data($widget, 'ویدیوهای مجله', 'تازه‌ترین تولیدات تصویری', 'video', route('front.articles.index'), 'نمایش همه');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'video' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitVids->count())
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitVids as $vitP)
                    <a href="{{ nexus_article_url($vitP) }}" class="nxb-vid">
                        <img src="{{ $vitP->image ? nexus_img($vitP->image, 320, 320) : theme_asset('img/blog-1.jpg') }}" alt="{{ $vitP->title }}" loading="lazy">
                        <span class="nx-video-play"><svg width="18" height="18"><use href="#i-play"/></svg></span>
                        <span class="nxb-vid-dur">{{ nexus_fa_num(nexus_reading_min($vitP)) }}:{{ nexus_fa_num(($vitP->id ?? 0) % 50 + 10) }}</span>
                        <div class="nxb-vid-t">{{ $vitP->title }}</div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
