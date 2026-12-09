{{-- ============================================================
    VITRIN Theme — b40-glossary — واژه‌نامه با اصطلاحات قابل تنظیم
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitRaw = trim((string) vitrin_copt($widget, 'glossary_terms', ''));
            $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
            $vitTerms = [];
            foreach ($vitLines as $vitLine) {
                $vitParts = explode('|', $vitLine, 2);
                if (count($vitParts) === 2) {
                    $vitTerms[] = ['term' => trim($vitParts[0]), 'def' => trim($vitParts[1])];
                }
            }
            if (vitrin_copt($widget, 'sort_order', 'as_entered') === 'alphabetical') {
                usort($vitTerms, fn($a, $b) => strcmp($a['term'], $b['term']));
            }
            $vitMaxLen = (int) $widget->option('max_def_length', 120);
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'واژه‌نامه'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'book'));
        @endphp
        @if($vitTerms)
            <div class="wfull">
                <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
                <div class="grid gc2">
                    @php $vitHalf = ceil(count($vitTerms) / 2); @endphp
                    <div class="col">
                        @foreach(array_slice($vitTerms, 0, $vitHalf) as $vitIdx => $vitT)
                            <div class="{{ $vitIdx < count(array_slice($vitTerms, 0, $vitHalf)) - 1 ? 'mb10' : '' }}">
                                <div class="fs12 fw8 red">{{ $vitT['term'] }}</div>
                                <div class="fs11 sub">{{ mb_substr($vitT['def'], 0, $vitMaxLen) }}{{ mb_strlen($vitT['def']) > $vitMaxLen ? '…' : '' }}</div>
                            </div>
                        @endforeach
                    </div>
                    <div class="col">
                        @foreach(array_slice($vitTerms, $vitHalf) as $vitIdx => $vitT)
                            <div class="{{ $vitIdx < count(array_slice($vitTerms, $vitHalf)) - 1 ? 'mb10' : '' }}">
                                <div class="fs12 fw8 red">{{ $vitT['term'] }}</div>
                                <div class="fs11 sub">{{ mb_substr($vitT['def'], 0, $vitMaxLen) }}{{ mb_strlen($vitT['def']) > $vitMaxLen ? '…' : '' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
