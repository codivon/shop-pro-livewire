{{-- ============================================================
    NexusTheme — NB-07 ترندهای جستجو (تیکر داغ)
    ------------------------------------------------------------
    مارک‌آپ عیناً: nx-ticker با آیکون شعله و #ترندها؛ انیمیشن tick
    (main.js محتوا را دوبار می‌کند) و لینک جستجوی فروشگاه.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSpeed = max(8, (int) nexus_copt($widget, 'speed', 28) ?: 28);
    $nxLinkMode = (string) nexus_copt($widget, 'terms_link', 'search');

    /* فاز ۳ — منبع ترندها: مقالات پربازدید واقعی مجله یا خطوط دستی */
    $nxTerms = [];
    if ((string) nexus_copt($widget, 'source', 'posts') === 'posts') {
        $nxTrendPosts = nexus_widget_posts($widget, [
            'source' => 'mostviewed',
            'count'  => max(1, (int) nexus_copt($widget, 'count', 10) ?: 10),
        ]);
        foreach ($nxTrendPosts as $nxTrendPost) {
            $nxTitle = trim((string) $nxTrendPost->title);
            if ($nxTitle === '') {
                continue;
            }
            $nxTerms[] = [
                'text' => '#' . $nxTitle,
                'link' => nexus_article_url($nxTrendPost),
            ];
        }
    }
    if (empty($nxTerms)) {
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'terms_text', '')) as $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine === '') {
                continue;
            }
            if ($nxLine[0] !== '#') {
                $nxLine = '#' . $nxLine;
            }
            $nxLink = $nxLinkMode === 'search'
                ? route('front.products.index', ['q' => ltrim($nxLine, '#')])
                : null;
            $nxTerms[] = ['text' => $nxLine, 'link' => $nxLink];
        }
    }
@endphp
@if(count($nxTerms))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="ترندهای جستجو">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}" style="max-width:none;padding-inline:0">
            <div class="nx-ticker" role="marquee">
                <div class="nx-ticker-track" style="animation-duration:{{ $nxSpeed }}s">
                    @foreach($nxTerms as $nxTerm)
                        @if($nxTerm['link'])
                            <span><a href="{{ $nxTerm['link'] }}" style="color:inherit;text-decoration:none"><svg width="13" height="13"><use href="#i-flame"/></svg> {{ $nxTerm['text'] }}</a></span>
                        @else
                            <span><svg width="13" height="13"><use href="#i-flame"/></svg> {{ $nxTerm['text'] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
