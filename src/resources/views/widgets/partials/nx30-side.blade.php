{{-- ============================================================
    NexusTheme — NX-30 کارت یک طرف نبرد — فاز ۱۰
    ------------------------------------------------------------
    پارامترها: side (آرایهٔ طرف), key ('a'|'b'), battle (نبرد جاری)
    طرف اول هر جفت رنگ ولت (zap) و طرف دوم ماژنتا (flame) است.
    ============================================================ --}}
@php
    $nxVals = $key === 'a' ? array_column($battle['games'], 'a') : array_column($battle['games'], 'b');
    $nxColor = $key === 'a' ? 'volt' : 'magenta';
    $nxIcon = $key === 'a' ? 'zap' : 'flame';
@endphp
<article class="nx-pcard ar-duel-card" data-bench-side="{{ $nxColor }}">
    <div class="nx-pcard-media">
        <span class="nx-badge nx-badge--{{ $nxColor }}" style="position:absolute;top:12px;inset-inline-start:12px;z-index:2"><svg width="11" height="11"><use href="#i-{{ $nxIcon }}"/></svg> {{ $side['badge'] }}</span>
        <a href="{{ $side['link'] ?: '#' }}" aria-label="{{ $side['title'] }}"><img src="{{ $side['img'] }}" alt="{{ $side['title'] }}" loading="lazy" draggable="false"></a>
    </div>
    <div class="nx-pcard-body">
        <div class="nx-pcard-title">
            @if($side['link'] !== '')
                <a href="{{ $side['link'] }}">{{ $side['title'] }}</a>
            @else
                <span>{{ $side['title'] }}</span>
            @endif
        </div>
        @foreach($battle['games'] as $nxGi => $nxGame)
            @php $nxVal = (float) ($nxVals[$nxGi] ?? 0); @endphp
            <div class="ar-game" style="{{ $nxGi === 0 ? 'margin-top:14px' : '' }}">
                <div class="ar-bar-row"><span>{{ $nxGame['t'] }}</span><b data-bench-val>{{ nexus_fa_num($nxVal) }}</b></div>
                <div class="ar-bar" data-reveal><i style="--w:{{ min(100, (int) round($nxVal / $battle['max'] * 100)) }}%"></i></div>
            </div>
        @endforeach
        <div class="nx-pcard-foot" style="margin-top:16px">
            @if($side['price'] !== null)
                <div class="nx-price{{ $side['old'] && $side['old'] > $side['price'] ? ' nx-price--special' : '' }}">
                    @if($side['old'] && $side['old'] > $side['price'])<del>{{ nexus_fa_num(number_format($side['old'])) }}</del>@endif
                    <b>{{ nexus_fa_num(number_format($side['price'])) }}<small>تومان</small></b>
                </div>
                <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ $side['link'] }}" aria-label="مشاهده و خرید {{ $side['title'] }}"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
            @endif
        </div>
    </div>
</article>
