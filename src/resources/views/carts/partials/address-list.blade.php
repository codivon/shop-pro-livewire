{{-- ============================================================
     انتخاب آدرس تحویل — مارک‌آپ قالب ویترین (کارت‌های .co-addr در checkout.html)
     • دیتای واقعی آدرس‌های کاربر (پارشیال قدیمی address-list)
     • رادیوی واقعی name="address" داخل کارت‌ها (فرم ثبت سفارش حفظ شده)
     • لینک ویرایش → مودال آدرس چک‌اوت (data-url / data-UpdateUrl قدیمی)
     • دکمهٔ آدرس جدید → همان مودال (data-address-new)
     • فعال‌سازی آدرس و بروزرسانی قیمت‌ها با JS داخلی checkout
       (قراردادهای حفظ‌شده: data-co-addr / data-city / data-address-id /
        data-active-url / .edit-address-link / [data-address-new])
============================================================ --}}
@foreach($addresses as $address)
    <label class="co-addr {{ $address->active ? 'on' : '' }}"
        data-co-addr="{{ $address->province_name . '، ' . $address->city_name . '، ' . $address->address }}"
        data-city="{{ $address->city_id }}"
        data-address-id="{{ $address->id }}"
        data-active-url="{{ route('front.addresses.active', $address) }}">
        <span class="badge b-green">فعلی</span>
        <input type="radio" hidden name="address" value="{{ $address->id }}" {{ $address->active ? 'checked' : '' }}>
        <span class="ah"><svg class="ic ic16"><use href="#i-home"/></svg> {{ $address->province_name }} ، {{ $address->city_name }}</span>
        <span class="ab">{{ $address->address }}</span>
        <span class="ab row g10 wrap-f">
            <span class="row g6"><svg class="ic ic12"><use href="#i-user"/></svg> {{ $address->fullname }}</span>
            <span class="row g6"><svg class="ic ic12"><use href="#i-phone"/></svg> <span dir="ltr">{{ $address->mobile }}</span></span>
        </span>
        <span class="row g6 jc-end">
            <button type="button" class="fs11 fw8 red edit-address-link openMap"
                data-UpdateUrl="{{ route('front.addresses.update', $address->id) }}"
                data-url="{{ route('front.addresses.show', $address->id) }}">
                <svg class="ic ic12"><use href="#i-sliders"/></svg> ویرایش
            </button>
        </span>
    </label>
@endforeach

<button type="button" class="co-addr-new" data-address-new>
    <svg class="ic ic22" style="width:22px;height:22px"><use href="#i-pin"/></svg>
    افزودن آدرس جدید
</button>
