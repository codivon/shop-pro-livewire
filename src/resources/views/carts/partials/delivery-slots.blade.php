{{-- ============================================================
     شبکهٔ بازه‌های زمانی تحویل — پارشال مشترک فاز ۲۸۸ (NexusTheme)
     هم در رندر سروری اولیهٔ carriers-container استفاده می‌شود و هم در
     پاسخ ای‌جکسی deliveryDateForOne — تا ظاهر هر دو مسیر یکسان بماند.
     • رادیوهای واقعی name="carrier_date_{groupId}" با کلاس delivery-Date
       و data-date / data-jalali / data-group-id (فرم ثبت سفارش حفظ شده)
     • دیتای getDeliveryDates: date/jalali/day_name/displayDate/is_selectable
     مارک‌آپ: nx-slot قالب NEXSU (checkout.html) داخل شبکهٔ nxc-slot-grid
============================================================ --}}
<div class="nxc-slot-label">
    <b><svg width="15" height="15"><use href="#i-clock"/></svg> یک بازهٔ زمانی برای تحویل انتخاب کنید</b>
    <span>هزینهٔ ارسال بر اساس انتخاب شما بروز می‌شود</span>
</div>
<div class="nxc-slot-grid">
    @foreach($vitDeliveryDates as $vitKey => $vitDate)
        <label class="nx-slot {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}"
            for="date-{{ $vitGroupId . '-' . $vitKey }}"
            {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}
            @if(!$vitDate['is_selectable']) style="opacity:.45;cursor:not-allowed" @endif>
            <input type="radio" hidden class="delivery-Date" name="carrier_date_{{ $vitGroupId }}"
                value="{{ $vitDate['date'] }}" id="date-{{ $vitGroupId . '-' . $vitKey }}"
                data-date="{{ $vitDate['date'] }}"
                data-jalali="{{ $vitDate['jalali'] }}"
                data-group-id="{{ $vitGroupId }}"
                {{ !$vitDate['is_selectable'] ? 'disabled' : '' }}>
            <b>{{ $vitDate['displayDate'] }}</b>
            <span>{{ $vitDate['day_name'] }}</span>
            <span class="nxc-slot-jd">{{ $vitDate['jalali'] }}</span>
        </label>
    @endforeach
</div>
