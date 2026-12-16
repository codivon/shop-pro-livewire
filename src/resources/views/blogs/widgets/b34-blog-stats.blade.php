{{-- ============================================================
    NexusTheme — b34-blog-stats — کارت‌های آماری مجله
    زبان طراحی NEXSU: nx-hstat قالب (index.html/blog.html) با اعداد
    nx-num. منطق قدیمی حفظ شده: nexus_widget_blog_stats + اسلات‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitStats = nexus_widget_blog_stats($widget);
    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitItems = [
        ['num' => $vitStats['posts'] ?? 0, 'lbl' => nexus_copt($widget, 'stat1_label', 'مقاله منتشرشده'), 'color' => 'red'],
        ['num' => $vitStats['authors'] ?? 0, 'lbl' => nexus_copt($widget, 'stat2_label', 'نویسنده فعال'), 'color' => 'violet'],
        ['num' => $vitStats['views'] ?? 0, 'lbl' => nexus_copt($widget, 'stat3_label', 'خواننده ماهانه'), 'color' => 'green'],
        ['num' => $vitStats['comments'] ?? 0, 'lbl' => nexus_copt($widget, 'stat4_label', 'نظر ثبت‌شده'), 'color' => 'orange'],
    ];

    /* نگاشت تُن رنگی قدیمی به کلاس nx */
    $vitToneMap = ['red' => 'nxb-hstat--magenta', 'violet' => 'nxb-hstat--magenta', 'green' => 'nxb-hstat--green', 'orange' => 'nxb-hstat--amber', 'gold' => 'nxb-hstat--amber'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($vitShowTitle && $vitTitle !== '')
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <h2>{{ $vitTitle }}</h2>
                </div>
            </div>
        @endif
        <div class="nxb-grid nxb-grid-4">
            @foreach($vitItems as $vitStat)
                <div class="nx-hstat {{ $vitToneMap[$vitStat['color']] ?? '' }}">
                    <b class="nx-num">{{ nexus_views_fmt((int) $vitStat['num']) }}</b>
                    <span>{{ $vitStat['lbl'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
