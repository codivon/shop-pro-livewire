{{-- ============================================================
     بازهٔ تاریخ ارسال برای یک مرسوله (روش‌های user_select) — پاسخ ای‌جکسی
     front.checkout.prices (deliveryDateForOne) — مارک‌آپ قالب: .co-slot-grid / .co-slot
     • رادیوهای واقعی name="carrier_date_{groupId}" با کلاس delivery-Date
       و data-date / data-jalali / data-group-id (فرم ثبت سفارش حفظ شده)
     • ریشهٔ #send-period-container-{groupId} توسط JS چک‌اوت جایگزین می‌شود
============================================================ --}}

@if($deliveryDateForOne and count($deliveryDateForOne['deliveryDateForOne']))
    @php
        $groupId=$deliveryDateForOne['groupId'];
        $carrier_id=$deliveryDateForOne['carrier_id'];
    @endphp
    <div id="send-period-container-{{ $groupId }}" data-carrier-dates="{{ $groupId }}">
        <div class="fs12 fw8 mb8"><svg class="ic ic14 red"><use href="#i-calendar"/></svg> تاریخ تحویل:</div>
        <div class="co-slot-grid">
            @foreach($deliveryDateForOne['deliveryDateForOne'] as $key=> $DeliveryDate)
                <label class="co-slot {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}"
                    for="date-{{ $groupId . '-' . $key }}"
                    {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}
                    @if(!$DeliveryDate['is_selectable']) style="opacity:.45;cursor:not-allowed" @endif>
                    <input type="radio" hidden class="delivery-Date" name="carrier_date_{{ $groupId }}"
                        value="{{ $DeliveryDate['date'] }}" id="date-{{ $groupId . '-' . $key }}"
                        data-date="{{ $DeliveryDate['date'] }}"
                        data-jalali="{{ $DeliveryDate['jalali'] }}"
                        data-group-id="{{ $groupId }}"
                        {{ !$DeliveryDate['is_selectable'] ? 'disabled' : '' }}>
                    <span class="sd">{{ $DeliveryDate['day_name'] }}</span>
                    <span class="st">{{ $DeliveryDate['displayDate'] }}</span>
                    <span class="sp">{{ $DeliveryDate['jalali'] }}</span>
                </label>
            @endforeach
        </div>
    </div>
@endif
