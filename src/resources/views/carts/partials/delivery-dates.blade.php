{{-- ============================================================
     بازه‌های تاریخ ارسال (روش‌های user_select) — نسخهٔ کامل پارشیال قدیمی
     (با مارک‌آپ قالب ویترین: .co-slot-grid / .co-slot در checkout.html؛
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
        <div class="co-slot-label">
            <b><svg class="ic ic16 red"><use href="#i-calendar"/></svg> تاریخ تحویل را انتخاب کنید</b>
            <span class="fs11 sub">بازهٔ دلخواه برای این مرسوله</span>
        </div>
        <div class="co-slot-grid">
            @foreach($AllDeliveryDates[$carrierKey] as $DeliveryDate)
                <button type="button"
                    class="co-slot {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}"
                    data-date="{{ $DeliveryDate['date'] }}"
                    data-jalali="{{ $DeliveryDate['jalali'] }}"
                    data-group-id="{{ $groupId }}"
                    {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}
                    @if(!$DeliveryDate['is_selectable']) style="opacity:.45;cursor:not-allowed" @endif>
                    <span class="sd">{{ $DeliveryDate['day_name'] }}</span>
                    <span class="st">{{ $DeliveryDate['displayDate'] }}</span>
                    <span class="sp">{{ $DeliveryDate['jalali'] }}</span>
                </button>
            @endforeach
        </div>
    </div>
@endif
