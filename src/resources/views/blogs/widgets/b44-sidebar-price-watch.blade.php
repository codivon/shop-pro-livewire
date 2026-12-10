{{-- ============================================================
    VITRIN Theme — b44-sidebar-price-watch — شاخص قیمت بازار (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — ردیف‌های priceidx
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitPI = vitrin_price_index($widget, max(2, (int) $widget->option('count', 4)), (int) $widget->option('change_period', 7), true);
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'شاخص قیمت بازار'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'coins'));
@endphp
@if(!empty($vitPI))
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"{!! $vitStyleAttr !!}>
    <div class="stitle"><svg class="ic ic16 gold"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitPI as $vitItem)
        <div class="priceidx">
            <span class="fs12 fw7">{{ $vitItem['label'] }}</span>
            <span class="p-cur">{{ vitrin_fa_num(number_format($vitItem['price'])) }}</span>
            @if($vitItem['change'] > 0)
                <span class="chg up">{{ vitrin_fa_num($vitItem['change']) }}٪+</span>
            @elseif($vitItem['change'] < 0)
                <span class="chg down">{{ vitrin_fa_num(abs($vitItem['change'])) }}٪−</span>
            @else
                <span class="chg" style="background:var(--soft);color:var(--sub)">ثابت</span>
            @endif
        </div>
    @endforeach
</div>
@endif
