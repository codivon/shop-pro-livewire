{{-- ============================================================
     بازهٔ تاریخ ارسال برای یک مرسوله (روش‌های user_select) — پاسخ ای‌جکسی
     front.checkout.prices (deliveryDateForOne) — مارک‌آپ قالب ویترین:
     .co-slot-grid / .co-slot در checkout.html
     • رادیوهای واقعی name="carrier_date_{groupId}" با کلاس delivery-Date
       و data-date / data-jalali / data-group-id (فرم ثبت سفارش حفظ شده)
     • ریشهٔ #send-period-container-{groupId} توسط JS چک‌اوت جایگزین می‌شود
       (holder.outerHTML = پاسخ deliveryDateForOne) — پس id باید داخل
       HTML پاسخ هم باشد
     • فاز ۲۸۸ — مارک‌آپ اسلات‌ها به پارشال مشترک delivery-slots منتقل شد
       تا با رندر سروری اولیهٔ carriers-container یکسان بماند
============================================================ --}}

@if($deliveryDateForOne and count($deliveryDateForOne['deliveryDateForOne']))
    @php
        $groupId=$deliveryDateForOne['groupId'];
        $carrier_id=$deliveryDateForOne['carrier_id'];
        $vitGroupId = $groupId;
        $vitDeliveryDates = $deliveryDateForOne['deliveryDateForOne'];
    @endphp
    <div id="send-period-container-{{ $groupId }}" data-carrier-dates="{{ $groupId }}">
        @include('front::carts.partials.delivery-slots')
    </div>
@endif
