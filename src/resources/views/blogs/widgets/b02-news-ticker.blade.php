{{-- ============================================================
    NexusTheme — b02-news-ticker — نوار خبر فوری متحرک
    زبان طراحی NEXSU: nx-ticker قالب (index.html [NX-005]) با برچسب
    سفارشی (nxb-ticker-label). رفتار قدیمی حفظ شده: دو بار رندر آیتم‌ها
    برای حلقهٔ بی‌وقفهٔ مارکی (همان الگوی marquee-track قدیمی).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @php
            $vitTickerPosts = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
            $vitLabel = trim((string) nexus_copt($widget, 'label', 'داغ‌ترین‌ها'));
            $vitIcon = trim((string) nexus_copt($widget, 'icon', 'zap'));
            /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
            $vitIconMap = ['zap' => 'zap', 'flame' => 'flame', 'news' => 'news', 'trend' => 'trend', 'bolt' => 'zap', 'fire' => 'flame'];
        @endphp
        @if($vitTickerPosts->count())
            <div class="nx-ticker nxb-ticker" role="marquee" aria-label="{{ $vitLabel }}">
                <span class="nxb-ticker-label"><svg width="14" height="14"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'zap' }}"/></svg> {{ $vitLabel }}</span>
                <div class="nx-ticker-track">
                    @foreach($vitTickerPosts as $vitP)
                        <a href="{{ nexus_article_url($vitP) }}">{{ $vitP->title }}</a>
                    @endforeach
                    @foreach($vitTickerPosts as $vitP)
                        <a href="{{ nexus_article_url($vitP) }}">{{ $vitP->title }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
