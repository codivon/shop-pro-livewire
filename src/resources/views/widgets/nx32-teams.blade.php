{{-- ============================================================
    NexusTheme — NX-32 تیم‌های فصل (اسکوادها) — فاز ۹ (index-2.html)
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: ریل nx-team-card (لوگو/نام/دپارتمان/
    نرخ برد و مپ + نشان رتبه)؛ کارت اول حاشیهٔ RGB (nx-rgb) دارد.
    تیم‌ها نامحدود از «امکانات قالب ← تیم‌های فصل».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'تیم‌های فصل', 'SEASON SQUADS', 'شش اسکواد برتر فصل ۷؛ امتیاز زنده و ریست هر جمعه ساعت ۲۲', '', '');
    $nxRailId = 'nxTeams' . ($widget->id ?? uniqid());

    /* فاز ۹ — تیم‌ها فقط از صفحهٔ امکانات قالب */
    $nxTeams = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx32-teams') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['name'] ?? '')) === '') {
                continue;
            }
            $nxTeams[] = [
                'name'  => trim((string) $nxEntry['name']),
                'division' => trim((string) ($nxEntry['division'] ?? '')),
                'win'   => trim((string) ($nxEntry['win'] ?? '')),
                'maps'  => trim((string) ($nxEntry['maps'] ?? '')),
                'rank'  => trim((string) ($nxEntry['rank_text'] ?? '')),
                'badge' => in_array($nxEntry['badge'] ?? 'line', ['volt', 'line', 'magenta'], true) ? $nxEntry['badge'] : 'line',
                'image' => trim((string) ($nxEntry['image'] ?? '')),
            ];
        }
    }
    $nxCount = (int) nexus_copt($widget, 'count', 0);
    if ($nxCount > 0) {
        $nxTeams = array_slice($nxTeams, 0, $nxCount);
    }
@endphp
@if(count($nxTeams))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="تیم‌های فصل">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxTeams as $nxTeam)
                    <div class="nx-team-card{{ $loop->first ? ' nx-rgb' : '' }}" style="width:240px">
                        <img src="{{ $nxTeam['image'] !== '' ? nexus_img($nxTeam['image'], 240, 240) : theme_asset('img/logo.png') }}" alt="لوگوی {{ $nxTeam['name'] }}" onerror="this.style.opacity=.7">
                        <b>{{ $nxTeam['name'] }}</b>@if($nxTeam['division'] !== '')<span>{{ $nxTeam['division'] }}</span>@endif
                        @if($nxTeam['win'] !== '' || $nxTeam['maps'] !== '')
                            <div class="nx-team-stats">
                                @if($nxTeam['win'] !== '')<div>win<b>{{ $nxTeam['win'] }}</b></div>@endif
                                @if($nxTeam['maps'] !== '')<div>map<b>{{ $nxTeam['maps'] }}</b></div>@endif
                            </div>
                        @endif
                        @if($nxTeam['rank'] !== '')
                            <span class="nx-badge nx-badge--{{ $nxTeam['badge'] }}" style="margin-top:10px">@if($nxTeam['badge'] === 'volt')<svg width="11" height="11"><use href="#i-trophy"/></svg> @endif{{ $nxTeam['rank'] }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
