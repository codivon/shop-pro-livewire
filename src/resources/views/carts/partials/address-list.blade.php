{{-- ============================================================
     انتخاب آدرس تحویل — مارک‌آپ قالب NEXSU (کارت‌های انتخابی nx-pay-opt در checkout.html)
     • دیتای واقعی آدرس‌های کاربر (پارشیال قدیمی address-list)
     • رادیوی واقعی name="address" داخل کارت‌ها (فرم ثبت سفارش حفظ شده)
     • لینک ویرایش → مودال آدرس چک‌اوت (data-url / data-UpdateUrl قدیمی)
     • دکمهٔ آدرس جدید → همان مودال (data-address-new)
     • فعال‌سازی آدرس و بروزرسانی قیمت‌ها با JS داخلی checkout
       (قراردادهای حفظ‌شده: data-co-addr / data-city / data-address-id /
        data-active-url / .edit-address-link / [data-address-new])
============================================================ --}}
@foreach($addresses as $address)
    <label class="nxc-addr {{ $address->active ? 'on' : '' }}"
        data-co-addr="{{ $address->province_name . '، ' . $address->city_name . '، ' . $address->address }}"
        data-city="{{ $address->city_id }}"
        data-address-id="{{ $address->id }}"
        data-active-url="{{ route('front.addresses.active', $address) }}">
        @if($address->active)
            <span class="nx-badge nx-badge--volt nxc-addr-current">فعلی</span>
        @endif
        <input type="radio" hidden name="address" value="{{ $address->id }}" {{ $address->active ? 'checked' : '' }}>
        <span class="nxc-addr-city"><svg width="16" height="16"><use href="#i-home"/></svg> {{ $address->province_name }} ، {{ $address->city_name }}</span>
        <span class="nxc-addr-text">{{ $address->address }}</span>
        <span class="nxc-addr-meta">
            <span><svg width="12" height="12"><use href="#i-user"/></svg> {{ $address->fullname }}</span>
            <span><svg width="12" height="12"><use href="#i-phone"/></svg> <span dir="ltr">{{ $address->mobile }}</span></span>
        </span>
        <span class="nxc-addr-acts">
            <button type="button" class="nxc-addr-edit edit-address-link"
                data-UpdateUrl="{{ route('front.addresses.update', $address->id) }}"
                data-url="{{ route('front.addresses.show', $address->id) }}">
                <svg width="12" height="12"><use href="#i-edit"/></svg> ویرایش
            </button>
        </span>
    </label>
@endforeach

<button type="button" class="nxc-addr-new" data-address-new>
    <svg width="20" height="20"><use href="#i-pin"/></svg>
    افزودن آدرس جدید
</button>
