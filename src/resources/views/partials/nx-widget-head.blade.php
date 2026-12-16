{{-- ============================================================
    NexusTheme — سربرگ استاندارد سکشن‌های ویجت (nx-sec-head قالب NEXSU)
    ------------------------------------------------------------
    ورودی: $head (خروجی nexus_nx_head یا false) + $navId (اختیاری —
    شناسهٔ ریل برای فلش‌های اسکرول وقتی سربرگ لینک ندارد)
    ============================================================ --}}
@php
    $nxHead = $head ?? false;
    $nxNavId = $navId ?? '';
    $nxTitleClass = 'nx-sec-title' . (($nxHead && $nxHead['glitch']) ? ' nx-glitch' : '');
@endphp
@if($nxHead)
    <div class="nx-sec-head" data-reveal>
        <div>
            @if($nxHead['tag'] !== '')
                <span class="nx-sec-tag">{{ $nxHead['tag'] }}</span>
            @endif
            <h2 class="{{ $nxTitleClass }}"@if($nxHead['glitch']) data-text="{{ $nxHead['title'] }}"@endif>{{ $nxHead['title'] }}</h2>
            @if($nxHead['subtitle'] !== '')
                <p class="nx-sec-sub">{{ $nxHead['subtitle'] }}</p>
            @endif
        </div>
        @if(trim((string) $nxHead['link']) !== '')
            <a href="{{ $nxHead['link'] }}" class="nx-btn nx-btn--ghost nx-btn--sm">{{ $nxHead['link_text'] }} <svg width="15" height="15"><use href="#i-arrow-left"/></svg></a>
        @elseif($nxHead['nav'] && $nxNavId !== '')
            <div class="nx-rail-nav">
                <button class="nx-icon-btn" data-rail-prev="{{ $nxNavId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                <button class="nx-icon-btn" data-rail-next="{{ $nxNavId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
        @endif
    </div>
@endif
