{{-- ============================================================
    VITRIN Theme — b34-blog-stats — کارت‌های آماری مجله
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitStats = vitrin_widget_blog_stats($widget);
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitItems = [
                ['num' => $vitStats['posts'] ?? 0, 'lbl' => vitrin_copt($widget, 'stat1_label', 'مقاله منتشرشده'), 'color' => 'red'],
                ['num' => $vitStats['authors'] ?? 0, 'lbl' => vitrin_copt($widget, 'stat2_label', 'نویسنده فعال'), 'color' => 'violet'],
                ['num' => $vitStats['views'] ?? 0, 'lbl' => vitrin_copt($widget, 'stat3_label', 'خواننده ماهانه'), 'color' => 'green'],
                ['num' => $vitStats['comments'] ?? 0, 'lbl' => vitrin_copt($widget, 'stat4_label', 'نظر ثبت‌شده'), 'color' => 'orange'],
            ];
        @endphp
        @if($vitShowTitle && $vitTitle !== '')
            <div class="sec-head"><h2 class="sec-title">{{ $vitTitle }}</h2></div>
        @endif
        <div class="grid gc4">
            @foreach($vitItems as $vitStat)
                <div class="stat">
                    <div class="num {{ $vitStat['color'] }}">{{ vitrin_views_fmt((int) $vitStat['num']) }}</div>
                    <div class="lbl">{{ $vitStat['lbl'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
