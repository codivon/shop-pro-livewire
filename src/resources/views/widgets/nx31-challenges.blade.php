{{-- ============================================================
    NexusTheme — NX-31 چالش‌های هفتگی آرنا — فاز ۹ (از index-2.html)
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: کارت‌های nx-card با خط رنگی بالا،
    نشان چالش + امتیاز آرنا، توضیح، شمارش معکوس (data-countdown)،
    نوار پیشرفت ثبت‌نام + جایزه + دکمهٔ ورود (توست با data-ch-join).
    چالش‌ها نامحدود از «امکانات قالب ← چالش‌های هفتگی آرنا».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'چالش‌های هفتگی آرنا', 'WEEKLY QUESTS', 'ثبت‌نام رایگان برای اعضای تیم‌ها؛ امتیاز آرنا به‌علاوه جایزه هفته', '/blog', 'آرشیو چالش‌ها');

    /* فاز ۹ — چالش‌ها فقط از صفحهٔ امکانات قالب */
    $nxChallenges = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx31-challenges') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['badge'] ?? '')) === '') {
                continue;
            }
            $nxChallenges[] = [
                'badge'   => trim((string) $nxEntry['badge']),
                'points'  => trim((string) ($nxEntry['points'] ?? '')),
                'name'    => trim((string) ($nxEntry['name'] ?? '')),
                'prize'   => trim((string) ($nxEntry['prize'] ?? '')),
                'desc'    => trim((string) ($nxEntry['desc'] ?? '')),
                'ends'    => trim((string) ($nxEntry['ends_at'] ?? '')),
                'progress'=> max(0, min(100, (int) preg_replace('/[^0-9]/', '', (string) ($nxEntry['progress'] ?? '0')))),
                'people'  => trim((string) ($nxEntry['participants'] ?? '')),
                'btn'     => trim((string) ($nxEntry['btn_text'] ?? 'ورود به چالش')),
                'join'    => trim((string) ($nxEntry['join_message'] ?? '')),
                'color'   => in_array($nxEntry['color'] ?? 'volt', ['volt', 'cyan', 'magenta', 'amber', 'green'], true) ? $nxEntry['color'] : 'volt',
            ];
        }
    }
    $nxCount = (int) nexus_copt($widget, 'count', 0);
    if ($nxCount > 0) {
        $nxChallenges = array_slice($nxChallenges, 0, $nxCount);
    }
@endphp
@if(count($nxChallenges))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}{{ (string) nexus_copt($widget, 'bg_style', 'none') === 'none' ? '' : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="چالش‌های هفتگی آرنا">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px" data-reveal>
                @foreach($nxChallenges as $nxCh)
                    <article class="nx-card nx-card-pad" style="display:flex;flex-direction:column;gap:14px;border-top:3px solid var(--{{ $nxCh['color'] === 'green' ? 'green' : $nxCh['color'] }})">
                        <div class="flex aic jbc">
                            <span class="nx-badge nx-badge--{{ $nxCh['color'] }}"><svg width="11" height="11"><use href="#i-zap"/></svg> {{ $nxCh['badge'] }}</span>
                            @if($nxCh['points'] !== '')
                                <span class="nx-badge nx-badge--green">{{ $nxCh['points'] }}</span>
                            @endif
                        </div>
                        @if($nxCh['name'] !== '')
                            <b style="font-size:15px">{{ $nxCh['name'] }}</b>
                        @endif
                        @if($nxCh['desc'] !== '')
                            <p class="text-muted" style="font-size:12px;line-height:1.9">{{ $nxCh['desc'] }}</p>
                        @endif
                        @if($nxCh['ends'] !== '')
                            <div class="nx-countdown nx-countdown--{{ $nxCh['color'] }}" data-countdown="{{ $nxCh['ends'] }}" aria-label="زمان باقیمانده {{ $nxCh['badge'] }}">
                                <div class="nx-cd-cell"><b data-cd-d>۰۰</b><span>DAYS</span></div>
                                <div class="nx-cd-cell"><b data-cd-h>۰۰</b><span>HRS</span></div>
                                <div class="nx-cd-cell"><b data-cd-m>۰۰</b><span>MIN</span></div>
                                <div class="nx-cd-cell"><b data-cd-s>۰۰</b><span>SEC</span></div>
                            </div>
                        @endif
                        <div style="margin-top:auto">
                            <div class="nx-progress"><i style="width:{{ $nxCh['progress'] }}%"></i></div>
                            @if($nxCh['people'] !== '' || $nxCh['prize'] !== '')
                                <div class="flex aic jbc mt8" style="font-size:11px;color:var(--muted)">
                                    <span>{{ $nxCh['people'] }}</span>
                                    @if($nxCh['prize'] !== '')<span class="nx-badge nx-badge--{{ $nxCh['color'] }}">{{ $nxCh['prize'] }}</span>@endif
                                </div>
                            @endif
                            @if($nxCh['btn'] !== '')
                                <button type="button" class="nx-btn nx-btn--primary nx-btn--block mt12" data-ch-join="{{ $nxCh['join'] !== '' ? $nxCh['join'] : $nxCh['badge'] }}">{{ $nxCh['btn'] }}</button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
