{{-- ============================================================
     بازه‌های تاریخ ارسال (روش‌های user_select) — نسخهٔ کامل پارشال قدیمی
     (با مارک‌آپ قالب NEXSU: .nxc-slot-grid / .nx-slot در checkout.html؛
      دیتای AllDeliveryDates از MainController::getPrices حفظ شده)
     • کلیدهای carrier_id_store / carrier_id_seller_{id} عیناً حفظ شده‌اند
     • دکمه‌های بازه با data-date / data-jalali / data-group-id
       (قرارداد JS قدیمی syncWhen/انتخاب بازه)
============================================================ --}}
@php
    $carrierKey = $group['is_store'] ? 'carrier_id_store' : 'carrier_id_seller_' . ($group['seller_id'] ?? '');

    // پیدا کردن روش ارسال انتخابی و بررسی type آن
    $selectedCarrierType = null;
    foreach($group['carriers'] as $carrier) {
        if($carrier['id'] == ($group['selected_carrier_id'] ?? null)) {
            $selectedCarrierType = $carrier['delivery_type'];
            break;
        }
    }

    // نمایش تاریخ‌ها فقط اگر روش انتخابی از نوع user_select باشد و دیتا وجود داشته باشد
    $showDeliveryDates = ($selectedCarrierType == 'user_select' && isset($AllDeliveryDates[$carrierKey]) && count($AllDeliveryDates[$carrierKey]) > 0);
@endphp
@if($showDeliveryDates)
    <div data-carrier-dates="{{ $groupId }}">
        <div class="nxc-slot-label">
            <b><svg width="15" height="15"><use href="#i-clock"/></svg> تاریخ تحویل را انتخاب کنید</b>
            <span>بازهٔ دلخواه برای این مرسوله</span>
        </div>
        <div class="nxc-slot-grid">
            @foreach($AllDeliveryDates[$carrierKey] as $DeliveryDate)
                <button type="button"
                    class="nx-slot {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}"
                    data-date="{{ $DeliveryDate['date'] }}"
                    data-jalali="{{ $DeliveryDate['jalali'] }}"
                    data-group-id="{{ $groupId }}"
                    {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}
                    @if(!$DeliveryDate['is_selectable']) style="opacity:.45;cursor:not-allowed" @endif>
                    <b>{{ $DeliveryDate['displayDate'] }}</b>
                    <span>{{ $DeliveryDate['day_name'] }}</span>
                    <span class="nxc-slot-jd">{{ $DeliveryDate['jalali'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
@endif
