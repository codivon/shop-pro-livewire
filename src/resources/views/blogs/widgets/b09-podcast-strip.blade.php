{{-- ============================================================
    NexusTheme — b09-podcast-strip — ردیف‌های پادکست با دکمه پخش
    زبان طراحی NEXSU: ردیف کارت nx-card با حباب آیکون nx-wico (تناوب
    cyan/violet) + دکمهٔ پخش nx-pod-play قالب (blog-2.html).
    منطق قدیمی حفظ شده: تناوب آیکون قسمت فرد/زوج.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitPods = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 2))]);

    $head = nexus_head_data($widget, 'پادکست', 'شنیدن‌های هر هفته', 'headset', route('front.articles.index'), 'نمایش همه');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'headset' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitPods->count())
            <div class="nxb-grid nxb-grid-2">
                @foreach($vitPods as $vitP)
                    <div class="nx-card nx-card-pad nxb-pod">
                        <span class="nx-wico {{ $loop->iteration % 2 ? 'nx-wico--cyan' : 'nx-wico--magenta' }}">
                            <svg width="18" height="18"><use href="#i-{{ $loop->iteration % 2 ? 'headset' : 'video' }}"/></svg>
                        </span>
                        <div class="nxb-pod-body">
                            <div class="nxb-pod-t">{{ $vitP->title }}</div>
                            <div class="nxb-pod-m">قسمت {{ nexus_fa_num($loop->iteration) }} · {{ nexus_fa_num(nexus_reading_min($vitP)) }} دقیقه</div>
                        </div>
                        <a href="{{ nexus_article_url($vitP) }}" class="nx-pod-play" aria-label="پخش"><svg width="20" height="20"><use href="#i-play"/></svg></a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
