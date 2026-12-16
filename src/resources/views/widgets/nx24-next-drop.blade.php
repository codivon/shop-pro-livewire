{{-- ============================================================
    NexusTheme — NX-24 دراپ بعدی (شمارش معکوس فلپی)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-drop با چیپ ظرفیت، خانه‌های
    nx-flip (روز/ساعت/دقیقه/ثانیه) و دو دکمه. هدف شمارش از گزینهٔ
    countdown_target (یا ۹ روز بعد) — nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $nxTarget = trim((string) nexus_copt($widget, 'countdown_target', ''));
    if ($nxTarget === '') {
        $nxTarget = now()->addDays(9)->addHours(14)->format('Y-m-d\TH:i:s');
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="دراپ بعدی">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-drop" data-drop data-drop-target="{{ $nxTarget }}" data-reveal>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
                <div>
                    @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                        <span class="nx-sec-tag" style="color:var(--magenta)">{{ nexus_copt($widget, 'head_tag') }}</span>
                    @endif
                    <h2 class="nx-sec-title" style="font-size:20px">{{ nexus_copt($widget, 'title') }}</h2>
                    @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                        <p class="nx-sec-sub">{{ nexus_copt($widget, 'subtitle') }}</p>
                    @endif
                </div>
                @if(trim((string) nexus_copt($widget, 'capacity_text', '')) !== '')
                    <span class="nx-chip is-on" style="pointer-events:none">{{ nexus_copt($widget, 'capacity_text') }}</span>
                @endif
            </div>
            <div class="nx-drop-flips">
                <div class="nx-flip" data-flip="d"><b>۰۰</b><span>روز</span></div>
                <div class="nx-flip" data-flip="h"><b>۰۰</b><span>ساعت</span></div>
                <div class="nx-flip" data-flip="m"><b>۰۰</b><span>دقیقه</span></div>
                <div class="nx-flip" data-flip="s"><b>۰۰</b><span>ثانیه</span></div>
            </div>
            <div style="display:flex;gap:10px;margin-top:16px;flex-wrap:wrap">
                @if(trim((string) nexus_copt($widget, 'btn1_text', '')) !== '')
                    <a href="{{ nexus_copt($widget, 'btn1_link', '/products') }}" class="nx-btn nx-btn--primary nx-btn--sm"><svg width="15" height="15"><use href="#i-rocket"/></svg> {{ nexus_copt($widget, 'btn1_text') }}</a>
                @endif
                @if(trim((string) nexus_copt($widget, 'btn2_text', '')) !== '')
                    <a href="{{ nexus_copt($widget, 'btn2_link', '/blog') }}" class="nx-btn nx-btn--ghost nx-btn--sm">{{ nexus_copt($widget, 'btn2_text') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
