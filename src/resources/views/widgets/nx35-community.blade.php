{{-- ============================================================
    NexusTheme — NX-35 جامعهٔ آرنا (دیسکورد/توییچ/مسابقات) — فاز ۹
    ------------------------------------------------------------
    مارک‌آپ عیناً index-2.html: گرید سه‌تایی ar-band-card با آیکون
    رنگی، عنوان، توضیح + عدد شاخص رنگی و فلش گوشه. کارت‌ها نامحدود
    از «امکانات قالب ← جامعهٔ آرنا».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'میدان، تیم، جامعه', 'JOIN THE ARENA', 'راه‌های پیوستن به میدان؛ هر سه در دو دقیقه', '', '');

    /* نقشهٔ رنگ v1..v5 به توکن‌های قالب */
    $nxColorTokens = ['v1' => 'volt', 'v2' => 'magenta', 'v3' => 'cyan', 'v4' => 'amber', 'v5' => 'red'];

    /* فاز ۹ — کارت‌ها فقط از صفحهٔ امکانات قالب */
    $nxCards = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx35-community') : null;
    if ($nxPageDef !== null) {
        foreach (theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']) as $nxEntry) {
            if (trim((string) ($nxEntry['title'] ?? '')) === '') {
                continue;
            }
            $nxColor = isset($nxColorTokens[$nxEntry['color'] ?? 'v1']) ? $nxEntry['color'] : 'v1';
            $nxCards[] = [
                'title' => trim((string) $nxEntry['title']),
                'desc'  => trim((string) ($nxEntry['desc'] ?? '')),
                'count' => trim((string) ($nxEntry['count'] ?? '')),
                'countLabel' => trim((string) ($nxEntry['count_label'] ?? '')),
                'icon'  => trim((string) ($nxEntry['icon'] ?? 'gamepad')),
                'color' => $nxColor,
                'token' => $nxColorTokens[$nxColor],
                'link'  => trim((string) ($nxEntry['link'] ?? '')),
            ];
        }
    }
@endphp
@if(count($nxCards))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="جامعهٔ آرنا">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="ar-band" data-reveal>
                @foreach($nxCards as $nxCard)
                    <a href="{{ $nxCard['link'] !== '' ? $nxCard['link'] : '#' }}" class="ar-band-card ar-band--{{ $nxCard['color'] }}">
                        <span class="ar-band-go"><svg width="17" height="17"><use href="#i-arrow-left"/></svg></span>
                        <span class="nx-f-ico" style="width:48px;height:48px;border-radius:16px;background:var(--{{ $nxCard['token'] }}-dim);color:var(--{{ $nxCard['token'] }});display:grid;place-items:center"><svg width="24" height="24"><use href="#i-{{ $nxCard['icon'] }}"/></svg></span>
                        <b>{{ $nxCard['title'] }}</b>
                        <p>
                            {{ $nxCard['desc'] }}
                            @if($nxCard['count'] !== '')
                                <b class="nx-num" style="color:var(--{{ $nxCard['token'] }})">{{ $nxCard['count'] }}</b>
                                @if($nxCard['countLabel'] !== '') {{ $nxCard['countLabel'] }}@endif
                            @endif
                        </p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
