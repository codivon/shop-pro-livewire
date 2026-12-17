{{-- ============================================================
    NexusTheme — NX-33 جدول امتیازات آرنا — فاز ۹ (index-2.html)
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: جدول nx-table (رتبه/گیمر/تیم/FPS/امتیاز)
    با ردیف طلایی رتبه ۱ (پس‌زمینهٔ ولت) + نوار پایین (یادداشت ریست +
    نشان جوایز فصلی). گیمرها نامحدود از «امکانات قالب ← جدول امتیازات»؛
    رتبه از ترتیب آیتم‌ها ساخته می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'جدول امتیازات آرنا', 'SEASON LEADERBOARD', 'پنج گیمر برتر فصل ۷؛ امتیاز از چالش‌ها، بنچمارک و خریدها', '', '');

    /* فاز ۹ — گیمرها فقط از صفحهٔ امکانات قالب */
    $nxRows = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx33-leaderboard') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['name'] ?? '')) === '') {
                continue;
            }
            $nxRows[] = [
                'name'  => trim((string) $nxEntry['name']),
                'tag'   => trim((string) ($nxEntry['tagline'] ?? '')),
                'team'  => trim((string) ($nxEntry['team'] ?? '')),
                'fps'   => trim((string) ($nxEntry['fps'] ?? '')),
                'score' => trim((string) ($nxEntry['score'] ?? '')),
            ];
        }
    }
    $nxCount = (int) nexus_copt($widget, 'count', 0);
    if ($nxCount > 0) {
        $nxRows = array_slice($nxRows, 0, $nxCount);
    }
@endphp
@if(count($nxRows))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="جدول امتیازات آرنا">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-card" data-reveal style="overflow:hidden">
                <div style="overflow-x:auto">
                    <table class="nx-table">
                        <thead>
                            <tr><th>رتبه</th><th>گیمر</th><th>تیم</th><th>میانگین FPS</th><th>امتیاز</th></tr>
                        </thead>
                        <tbody>
                            @foreach($nxRows as $nxI => $nxRow)
                                @php $nxFirst = $nxI === 0; @endphp
                                <tr{{ $nxFirst ? ' style="background:var(--volt-dim)"' : '' }}>
                                    <td><span class="nx-badge nx-badge--{{ $nxFirst ? 'volt' : 'line' }}">@if($nxFirst)<svg width="11" height="11"><use href="#i-trophy"/></svg> @endif{{ nexus_fa_num($nxI + 1) }}</span></td>
                                    <td>
                                        <b style="color:var(--text)">{{ $nxRow['name'] }}</b>
                                        @if($nxRow['tag'] !== '')<br><span class="text-muted" style="font-size:11px">{{ $nxRow['tag'] }}</span>@endif
                                    </td>
                                    <td>{{ $nxRow['team'] }}</td>
                                    <td class="nx-num{{ $nxFirst ? ' volt' : '' }}">{{ $nxRow['fps'] }}</td>
                                    <td class="nx-num" style="color:var(--text)">{{ $nxRow['score'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if(trim((string) nexus_copt($widget, 'reset_note', '')) !== '' || trim((string) nexus_copt($widget, 'prize_badge', '')) !== '')
                    <div class="flex aic jbc" style="padding:14px 16px;border-top:1px dashed var(--line);font-size:11px;color:var(--muted)">
                        @if(trim((string) nexus_copt($widget, 'reset_note', '')) !== '')
                            <span><svg width="13" height="13" style="vertical-align:-3px;color:var(--volt)"><use href="#i-clock"/></svg> {{ nexus_copt($widget, 'reset_note') }}</span>
                        @else
                            <span></span>
                        @endif
                        @if(trim((string) nexus_copt($widget, 'prize_badge', '')) !== '')
                            <span class="nx-badge nx-badge--green">{{ nexus_copt($widget, 'prize_badge') }}</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
