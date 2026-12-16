{{-- ============================================================
    NexusTheme — b25-quote-card — کارت نقل‌قول برجسته
    زبان طراحی NEXSU: blockquote سبک قالب (nx-article-body) به‌صورت
    کارت مستقل nxb-quote با نشانگر نقل‌قول تایپوگرافیک و آواتار nxb-av.
    منطق قدیمی حفظ شده: quote_text/speaker_name/speaker_role/card_color.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitQuote = trim((string) nexus_copt($widget, 'quote_text', ''));
    $vitName = trim((string) nexus_copt($widget, 'speaker_name', ''));
    $vitRole = trim((string) nexus_copt($widget, 'speaker_role', ''));
    $vitCardColor = trim((string) nexus_copt($widget, 'card_color', 'none'));

    /* تُن پس‌زمینهٔ کارت بر اساس گزینهٔ قدیمی (soft-*) → توکن nx */
    $vitToneMap = ['soft-red' => 'var(--magenta-dim)', 'soft-gold' => 'var(--amber-dim)', 'soft-green' => 'var(--green-soft)', 'soft-violet' => 'var(--violet-soft)', 'soft-teal' => 'var(--teal-soft)', 'soft-orange' => 'var(--orange-soft)', 'soft-pink' => 'var(--magenta-dim)'];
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
        <blockquote class="nxb-quote"{{ $vitCardColor !== 'none' ? ' style="background:' . ($vitToneMap[$vitCardColor] ?? 'var(--surface-2)') . '"' : '' }}>
            <div class="nxb-quote-txt">{{ $vitQuote }}</div>
            <div class="nxb-quote-who">
                <span class="nxb-av" style="background:var(--grad-volt);color:var(--volt-ink)">{{ mb_substr($vitName, 0, 1) }}</span>
                <div>
                    <div class="nxb-quote-n">{{ $vitName }}</div>
                    <div class="nxb-quote-r">{{ $vitRole }}</div>
                </div>
            </div>
        </blockquote>
    </div>
</section>
