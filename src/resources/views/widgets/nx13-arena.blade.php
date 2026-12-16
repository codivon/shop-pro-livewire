{{-- ============================================================
    NexusTheme — NX-13 میدان نکسو (ای‌اسپورت)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: بنر خبر nx-post-hero + دو کارت تیم
    nx-team-card (لوگو/نام/بخش/آمار) + دراکت nx-bracket سه‌ستونه.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'میدان جنگ', 'NEXSU ARENA', 'حامی تیم‌های محلی در صحنه‌ی جهانی', '/blog', 'آرشیو رویدادها');
    /* فاز ۳ — تصویر میدان از گروه بنرهای فروشگاه (اولویت با بنر واقعی) */
    $nxArenaBanner = null;
    $nxArenaGroup = trim((string) nexus_copt($widget, 'banner_group', ''));
    if ($nxArenaGroup !== '') {
        $nxArenaBanner = nexus_widget_banners($widget, $nxArenaGroup, 1)->first();
    }
    $nxHeroImg = ($nxArenaBanner && trim((string) $nxArenaBanner->image) !== '')
        ? nexus_img($nxArenaBanner->image, 1100, 620)
        : nexus_widget_file($widget, 'hero_image', 'esports.jpg');

    $nxTeams = [];
    for ($nxI = 1; $nxI <= 2; $nxI++) {
        $nxName = trim((string) nexus_copt($widget, 'team' . $nxI . '_name', ''));
        if ($nxName === '') {
            continue;
        }
        $nxStatsRaw = explode('|', (string) nexus_copt($widget, 'team' . $nxI . '_stats', ''));
        $nxTeams[] = [
            'logo' => nexus_widget_file($widget, 'team' . $nxI . '_logo', 'logo.png'),
            'name' => $nxName,
            'div'  => trim((string) nexus_copt($widget, 'team' . $nxI . '_div', '')),
            'win'  => trim($nxStatsRaw[0] ?? ''),
            'maps' => trim($nxStatsRaw[1] ?? ''),
        ];
    }

    /* دراکت: هر بازی «تیم‌الف|امتیاز|تیم‌ب» */
    $nxMatches = [];
    for ($nxI = 1; $nxI <= 2; $nxI++) {
        $nxRaw = (string) nexus_copt($widget, 'match' . $nxI, '');
        if ($nxRaw === '') {
            continue;
        }
        $nxP = array_map('trim', explode('|', $nxRaw));
        if (count($nxP) >= 3) {
            $nxMatches[] = ['a' => $nxP[0], 'sa' => $nxP[1], 'b' => $nxP[2], 'win' => null];
        }
    }
    $nxRawFinal = (string) nexus_copt($widget, 'match3', '');
    $nxChampion = trim((string) nexus_copt($widget, 'champion', ''));
    if ($nxRawFinal !== '') {
        $nxP = array_map('trim', explode('|', $nxRawFinal));
        if (count($nxP) >= 3) {
            $nxMatches[] = ['a' => $nxP[0], 'sa' => $nxP[1], 'b' => $nxP[2], 'win' => $nxChampion !== '' ? $nxChampion : $nxP[0]];
        }
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="رویدادها">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div style="display:grid;grid-template-columns:1.2fr .8fr;gap:18px">
            <a href="{{ nexus_copt($widget, 'hero_link', '/blog') }}" class="nx-post-hero" data-reveal="right" style="min-height:300px">
                <img src="{{ $nxHeroImg }}" alt="{{ nexus_copt($widget, 'hero_title') }}" loading="lazy">
                <div>
                    @if(trim((string) nexus_copt($widget, 'hero_badge', '')) !== '')
                        <span class="nx-badge nx-badge--volt" style="width:max-content"><svg width="11" height="11"><use href="#i-trophy"/></svg> {{ nexus_copt($widget, 'hero_badge') }}</span>
                    @endif
                    <h3 style="font-size:22px;font-weight:900;margin-top:10px">{{ nexus_copt($widget, 'hero_title') }}</h3>
                    @if(trim((string) nexus_copt($widget, 'hero_desc', '')) !== '')
                        <p style="color:var(--text-2);font-size:12.5px;margin-top:6px">{{ nexus_copt($widget, 'hero_desc') }}</p>
                    @endif
                </div>
            </a>
            @if(count($nxTeams))
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px" data-reveal="left">
                    @foreach($nxTeams as $nxTeam)
                        <div class="nx-team-card">
                            <img src="{{ $nxTeam['logo'] }}" alt="{{ $nxTeam['name'] }}" onerror="this.style.opacity=.7">
                            <b>{{ $nxTeam['name'] }}</b><span>{{ $nxTeam['div'] }}</span>
                            <div class="nx-team-stats"><div>win<b>{{ $nxTeam['win'] }}</b></div><div>map<b>{{ $nxTeam['maps'] }}</b></div></div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        @if(count($nxMatches))
            <div class="nx-bracket mt24" data-reveal>
                <div class="nx-bracket-col">
                    @foreach(array_slice($nxMatches, 0, 2) as $nxMatch)
                        <div class="nx-bracket-match"><div>{{ $nxMatch['a'] }} <span>{{ $nxMatch['sa'] }}</span></div><div>{{ $nxMatch['b'] }}</div></div>
                    @endforeach
                </div>
                <div class="nx-bracket-col">
                    @if(isset($nxMatches[2]))
                        <div class="nx-bracket-match">
                            <div class="{{ $nxMatches[2]['win'] === $nxMatches[2]['a'] ? 'win' : '' }}">{{ $nxMatches[2]['a'] }} <span>{{ $nxMatches[2]['sa'] }}</span></div>
                            <div class="{{ $nxMatches[2]['win'] === $nxMatches[2]['b'] ? 'win' : '' }}">{{ $nxMatches[2]['b'] }}</div>
                        </div>
                    @endif
                </div>
                <div class="nx-bracket-col" style="justify-content:center">
                    @if($nxChampion !== '')
                        <div class="nx-bracket-match" style="border-color:var(--volt)"><div class="win">{{ $nxChampion }} <span>CHAMPION</span></div></div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</section>
