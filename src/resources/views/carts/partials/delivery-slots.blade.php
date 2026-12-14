{{-- ============================================================
     شبکهٔ بازه‌های زمانی تحویل — پارشال مشترک فاز ۲۸۸ (VitrinTheme)
     هم در رندر سروری اولیهٔ carriers-container استفاده می‌شود و هم در
     پاسخ ای‌جکسی deliveryDateForOne — تا ظاهر هر دو مسیر یکسان بماند.
     • رادیوهای واقعی name="carrier_date_{groupId}" با کلاس delivery-Date
       و data-date / data-jalali / data-group-id (فرم ثبت سفارش حفظ شده)
     • دیتای getDeliveryDates: date/jalali/day_name/displayDate/is_selectable
============================================================ --}}
<div class="co-slot-label">
    <b><svg class="ic ic16 red"><use href="#i-calendar"/></svg> یک بازهٔ زمانی برای تحویل انتخاب کنید</b>
    <span class="fs11 sub">هزینهٔ ارسال بر اساس انتخاب شما بروز می‌شود</span>
</div>
<div class="co-slot-grid">
    @foreach($vitDeliveryDates as $vitKey => $vitDate)
        <label class="co-slot {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}"
            for="date-{{ $vitGroupId . '-' . $vitKey }}"
            {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}
            @if(!$vitDate['is_selectable']) style="opacity:.45;cursor:not-allowed" @endif>
            <input type="radio" hidden class="delivery-Date" name="carrier_date_{{ $vitGroupId }}"
                value="{{ $vitDate['date'] }}" id="date-{{ $vitGroupId . '-' . $vitKey }}"
                data-date="{{ $vitDate['date'] }}"
                data-jalali="{{ $vitDate['jalali'] }}"
                data-group-id="{{ $vitGroupId }}"
                {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}>
            <span class="sd">{{ $vitDate['day_name'] }}</span>
            <span class="st">{{ $vitDate['displayDate'] }}</span>
            <span class="sp">{{ $vitDate['jalali'] }}</span>
        </label>
    @endforeach
</div>
