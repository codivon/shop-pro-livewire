{{-- ============================================================
    NexusTheme — NX-14 مجلهٔ فروشگاه (ریل مقاله + تیکر اصطلاحات)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: سربرگ + nx-rail از nx-post-card (پارشیال
    مشترک blog-card) + نوار marquee اصطلاحات «لاتین|فارسی».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'مجله‌ی فروشگاه', 'NEXSU MAG', 'راهنمای خرید، بررسی واقعی و ترفندها', route('front.articles.index'), 'همه مقالات');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxPosts = nexus_widget_posts($widget, ['count' => $nxCount]);
    $nxRailId = 'nxMag' . ($widget->id ?? uniqid());

    /* فاز ۳ — منبع تیکر: تگ‌های واقعی مقالات (پرباران‌ترین) یا خطوط دستی */
    $nxTerms = [];
    if ((string) nexus_copt($widget, 'ticker_source', 'tags') === 'tags') {
        foreach (nexus_widget_tags($widget, 8) as $nxTagRow) {
            $nxLabel = trim((string) ($nxTagRow->name ?? $nxTagRow->title ?? ''));
            if ($nxLabel !== '') {
                $nxTerms[] = ['en' => mb_strtoupper($nxLabel), 'fa' => $nxLabel];
            }
        }
    }
    if (empty($nxTerms)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'ticker_terms', '')) as $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxTerms[] = ['en' => $nxLine[0], 'fa' => $nxLine[1] ?? ''];
        }
    }
    $nxShowTicker = nexus_copt($widget, 'show_ticker', 'yes') === 'yes' && count($nxTerms) > 0;
    $nxTickerSpeed = max(10, (int) nexus_copt($widget, 'ticker_speed', 36) ?: 36);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مجله">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        @if(count($nxPosts))
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxPosts as $nxPost)
                    @include('front::partials.blog-card', ['post' => $nxPost])
                @endforeach
            </div>
        @endif
        @if($nxShowTicker)
            <div class="mt24" style="border-block:1px solid var(--line);overflow:hidden">
                <div class="nx-marquee-track" style="display:flex;gap:44px;padding-block:13px;white-space:nowrap;animation:tick {{ $nxTickerSpeed }}s linear infinite;font-size:12px;color:var(--muted)">
                    @foreach($nxTerms as $nxTerm)
                        <span><b class="volt nx-mono">{{ $nxTerm['en'] }}</b> {{ $nxTerm['fa'] }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
