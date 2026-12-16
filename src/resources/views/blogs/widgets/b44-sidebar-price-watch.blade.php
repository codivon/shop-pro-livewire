{{-- ============================================================
    NexusTheme — b44-sidebar-price-watch — شاخص قیمت بازار (سایدبار)
    زبان طراحی NEXSU: nx-side-card + nx-side-title + ردیف nxb-pricerow با
    نشان تغییر nx-badge (سبز/قرمز/خنثی). منطق قدیمی حفظ شده:
    nexus_price_index + فرمت عدد + علامت ±.
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitPI = nexus_price_index($widget, max(2, (int) $widget->option('count', 4)), (int) $widget->option('change_period', 7), true);
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'شاخص قیمت بازار'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'coins'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['coins' => 'wallet', 'wallet' => 'wallet', 'trend' => 'trend', 'percent' => 'percent', 'dollar' => 'wallet'];
@endphp
@if(!empty($vitPI))
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"{!! $vitStyleAttr !!}>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'wallet' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPI as $vitItem)
        <div class="nxb-pricerow">
            <span class="nxb-pricerow-l">{{ $vitItem['label'] }}</span>
            <span class="nxb-pricerow-p nx-num">{{ nexus_fa_num(number_format($vitItem['price'])) }}</span>
            @if($vitItem['change'] > 0)
                <span class="nx-badge nx-badge--green nx-num">{{ nexus_fa_num($vitItem['change']) }}٪+</span>
            @elseif($vitItem['change'] < 0)
                <span class="nx-badge nx-badge--red nx-num">{{ nexus_fa_num(abs($vitItem['change'])) }}٪−</span>
            @else
                <span class="nx-badge nx-badge--line">ثابت</span>
            @endif
        </div>
    @endforeach
</div>
@endif
