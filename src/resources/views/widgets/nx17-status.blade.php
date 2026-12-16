{{-- ============================================================
    NexusTheme — NX-17 وضعیت سیستم (ترمینال + کارت پوشش راداری)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-terminal با خطوط رنگی (OK/VOLT/CMD)
    و nx-card با nx-radar و نقاط شهرها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxShowTerminal = nexus_copt($widget, 'show_terminal', 'yes') === 'yes';
    $nxShowRadar = nexus_copt($widget, 'show_radar', 'yes') === 'yes';

    /* فاز ۳ — منبع ترمینال: رویدادهای واقعی فروشگاه (سفارش‌ها/کالاها) یا دستی */
    $nxLines = [];
    if ((string) nexus_copt($widget, 'source', 'db') === 'db') {
        $nxCounts = nexus_shop_counts($widget);
        $nxLines[] = ['kind' => 'CMD', 'text' => 'shop status --live'];
        if (($nxCounts['products'] ?? 0) > 0) {
            $nxLines[] = ['kind' => 'OK', 'text' => nexus_fa_num($nxCounts['products']) . ' کالا منتشر شد — انبار همگام'];
        }
        if (($nxCounts['brands'] ?? 0) > 0) {
            $nxLines[] = ['kind' => 'OK', 'text' => nexus_fa_num($nxCounts['brands']) . ' برند رسمی متصل'];
        }
        foreach (nexus_widget_orders_feed($widget, 3) as $nxOrder) {
            try {
                $nxStatusLabel = $nxOrder->statusText();
            } catch (\Throwable $e) {
                $nxStatusLabel = (string) $nxOrder->status;
            }
            $nxLines[] = ['kind' => 'VOLT', 'text' => 'سفارش #' . nexus_fa_num($nxOrder->id) . ' — ' . $nxStatusLabel . ($nxOrder->user ? ' — ' . trim(($nxOrder->user->first_name ?? '') . ' ' . ($nxOrder->user->last_name ?? '')) : '')];
        }
        $nxLines = array_slice($nxLines, 0, 8);
    }
    if (empty($nxLines)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'terminal_lines', '')) as $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxLines[] = ['kind' => strtoupper($nxLine[0]), 'text' => $nxLine[1] ?? ''];
        }
    }

    $nxDots = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'radar_dots', '')) as $nxLine) {
        if (empty($nxLine[0])) {
            continue;
        }
        $nxDots[] = [
            'city'  => $nxLine[0],
            'top'   => (int) ($nxLine[1] ?? 40),
            'start' => (int) ($nxLine[2] ?? 40),
        ];
    }
@endphp
@if($nxShowTerminal || $nxShowRadar)
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="وضعیت سیستم">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}" style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
            @if($nxShowTerminal)
                <div class="nx-terminal" data-reveal>
                    <div class="nx-terminal-bar"><i></i><i></i><i></i><span style="font-size:10.5px;color:var(--muted);margin-inline-start:8px">{{ nexus_copt($widget, 'terminal_title', 'shop@status') }}</span></div>
                    <div class="nx-terminal-body">
                        @foreach($nxLines as $nxI => $nxLine)
                            @if($nxLine['kind'] === 'CMD')
                                <span class="t-cmd">$ {{ $nxLine['text'] }}</span><br>
                            @elseif($nxLine['kind'] === 'VOLT')
                                <span class="t-volt">[{{ $nxLine['kind'] }}]</span> {{ $nxLine['text'] }}<br>
                            @else
                                <span class="t-ok">[OK]</span> {{ $nxLine['text'] }}<br>
                            @endif
                        @endforeach
                        <span class="t-cmd">$ <span class="nx-terminal-cursor"></span></span>
                    </div>
                </div>
            @endif
            @if($nxShowRadar)
                <div class="nx-card nx-card-pad" data-reveal style="display:flex;gap:20px;align-items:center;flex-wrap:wrap">
                    <div class="nx-radar" style="max-width:220px;flex-shrink:0">
                        <div class="nx-radar-sweep"></div>
                        @foreach($nxDots as $nxDot)
                            <span class="nx-radar-dot" style="top:{{ $nxDot['top'] }}%;inset-inline-start:{{ $nxDot['start'] }}%"><small>{{ $nxDot['city'] }}</small></span>
                        @endforeach
                    </div>
                    <div>
                        @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                            <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                        @endif
                        <b style="font-size:16px;display:block">{{ nexus_copt($widget, 'coverage_title') }}</b>
                        @if(trim((string) nexus_copt($widget, 'coverage_text', '')) !== '')
                            <p class="text-muted" style="font-size:12.5px;margin-top:8px;line-height:2">{{ nexus_copt($widget, 'coverage_text') }}</p>
                        @endif
                        @if(trim((string) nexus_copt($widget, 'coverage_btn', '')) !== '')
                            <a href="{{ nexus_copt($widget, 'coverage_link', '/contact-us') }}" class="nx-btn nx-btn--outline nx-btn--sm mt16">{{ nexus_copt($widget, 'coverage_btn') }}</a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
