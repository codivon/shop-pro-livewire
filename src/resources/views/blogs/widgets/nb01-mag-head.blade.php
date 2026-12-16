{{-- ============================================================
    NexusTheme — NB-01 سرصفحهٔ مجله (سکشن «سرصفحه مجله» blog.html)
    ------------------------------------------------------------
    مارک‌آپ عیناً: عنوان بزرگ nx-glitch + توضیح + سه آمار nx-hstat.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxTag = trim((string) nexus_copt($widget, 'head_tag', 'NEXSU MAG'));
    $nxTitle = trim((string) nexus_copt($widget, 'title', 'مجلهٔ فروشگاه'));
    $nxGlitch = (string) nexus_copt($widget, 'head_glitch', 'yes') === 'yes';

    /* فاز ۳ — منبع آمار: واقعی (مقاله/نویسنده/بازدید/دیدگاه مجله) یا دستی */
    $nxStats = [];
    if ((string) nexus_copt($widget, 'stats_source', 'db') === 'db') {
        $nxBlogStats = nexus_widget_blog_stats($widget);
        if (($nxBlogStats['posts'] ?? 0) > 0) {
            $nxStats[] = ['value' => $nxBlogStats['posts'], 'label' => 'مقالهٔ تخصصی'];
        }
        if (($nxBlogStats['views'] ?? 0) > 0) {
            $nxStats[] = ['value' => $nxBlogStats['views'], 'label' => 'مطالعهٔ تخصصی'];
        }
        if (($nxBlogStats['authors'] ?? 0) > 0) {
            $nxStats[] = ['value' => $nxBlogStats['authors'], 'label' => 'نویسندهٔ سرویس تحریریه'];
        }
    }
    if (count($nxStats) < 2) {
        $nxStats = [];
        for ($nxI = 1; $nxI <= 3; $nxI++) {
            $nxVal = trim((string) nexus_copt($widget, 'stat' . $nxI . '_value', ''));
            $nxLbl = trim((string) nexus_copt($widget, 'stat' . $nxI . '_label', ''));
            if ($nxVal !== '' && $nxLbl !== '') {
                $nxStats[] = ['value' => $nxVal, 'label' => $nxLbl];
            }
        }
    }
@endphp
<section class="nx-wsec{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سرصفحه مجله">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="display:grid;grid-template-columns:1fr auto;gap:18px;align-items:end;flex-wrap:wrap" data-reveal>
            <div>
                @if($nxTag !== '')<span class="nx-sec-tag">{{ $nxTag }}</span>@endif
                <h1 class="nx-sec-title{{ $nxGlitch ? ' nx-glitch' : '' }}"@if($nxGlitch) data-text="{{ $nxTitle }}"@endif>{{ $nxTitle }}</h1>
                @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                    <p class="nx-sec-sub" style="max-width:640px">{{ nexus_copt($widget, 'subtitle') }}</p>
                @endif
            </div>
            @if(count($nxStats))
                <div class="flex g16" style="padding-bottom:6px">
                    @foreach($nxStats as $nxStat)
                        <div class="nx-hstat"><b data-count="{{ $nxStat['value'] }}">۰</b><span>{{ $nxStat['label'] }}</span></div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
