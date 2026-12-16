{{-- ============================================================
    NexusTheme — NB-04 دسته‌بندی مقالات (چیپ‌ها)
    ------------------------------------------------------------
    مارک‌آپ عیناً: ردیف اسکرولی چیپ‌های nx-chip با لینک فیلتر دسته +
    چیپ ویژهٔ پایین (لینک خبرنامه/مجله) با حاشیهٔ ولت.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxSource = (string) nexus_copt($widget, 'source', 'db');

    $nxChips = [];
    if ($nxSource === 'db') {
        $nxCount = max(1, (int) nexus_copt($widget, 'count', 7) ?: 7);
        foreach (nexus_widget_blog_categories($widget, $nxCount) as $nxCat) {
            $nxChips[] = [
                'text' => $nxCat->title,
                'link' => route('front.articles.index', ['cat' => $nxCat->slug]),
            ];
        }
    }
    if (empty($nxChips)) {
        $nxLines = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'chips_text', '')) as $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine !== '') {
                $nxLines[] = $nxLine;
            }
        }
        foreach ($nxLines as $nxI => $nxText) {
            $nxChips[] = [
                'text' => $nxText,
                'link' => $nxText === 'همه' ? '#latest' : route('front.articles.index', ['cat' => $nxText]),
            ];
        }
    }
    $nxExtraText = trim((string) nexus_copt($widget, 'extra_chip_text', ''));
    $nxExtraLink = trim((string) nexus_copt($widget, 'extra_chip_link', ''));
@endphp
@if(count($nxChips))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="دسته‌بندی مقالات">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="flex g8" style="overflow-x:auto;padding-bottom:4px;scrollbar-width:none" data-reveal>
                @foreach($nxChips as $nxI => $nxChip)
                    <a href="{{ $nxChip['link'] }}" class="nx-chip{{ $nxI === 0 ? ' is-on' : '' }}"{!! $nxI === 0 ? ' id="latest"' : '' !!}>{{ $nxChip['text'] }}</a>
                @endforeach
                @if($nxExtraText !== '')
                    <a href="{{ $nxExtraLink ?: '#' }}" class="nx-chip" style="border-color:var(--volt);color:var(--volt)"><svg width="13" height="13"><use href="#i-sparkles"/></svg> {{ $nxExtraText }}</a>
                @endif
            </div>
        </div>
    </section>
@endif
