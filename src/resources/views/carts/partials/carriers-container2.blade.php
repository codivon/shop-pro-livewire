{{-- ============================================================
     شیوهٔ ارسال تک‌مرسوله‌ای (نسخهٔ ۲ پارشیال قدیمی — از قبل در هیچ ویویی
     include نمی‌شد؛ برای سازگاری به مارک‌آپ قالب ویترین برده شد)
     • رادیوی واقعی name="carrier_id" با کلاس carrier-select-btn
     • گارد canUseCarrier با city_id واقعی
============================================================ --}}
@php
    $carrier_found = false;
@endphp
<div id="checkout-carrier-container" class="mt16">

    <div class="co-ship">
        <div class="co-ship-head">
            <span class="simg"><svg class="ic ic20"><use href="#i-truck"/></svg></span>
            <div class="grow">
                <b>انتخاب نحوه ارسال</b>
                <div class="smeta">یک شیوهٔ ارسال برای کل سفارش انتخاب کنید</div>
            </div>
        </div>
        <div class="co-ship-body">
            <div class="co-pay-list">
                @foreach ($carriers as $carrier)
                    @if ($cart->canUseCarrier($carrier->id, $city_id)['status'])
                        <label class="co-paym {{ $cart->carrier_id == $carrier->id ? 'on' : '' }}" for="carrier-{{ $carrier->id }}">
                            <span class="co-radio"></span>
                            <input type="radio" hidden class="carrier-select-btn" name="carrier_id"
                                id="carrier-{{ $carrier->id }}" value="{{ $carrier->id }}"
                                {{ $cart->carrier_id == $carrier->id ? 'checked' : '' }}>
                            <span class="pico soft-red">
                                @if ($carrier->image)
                                    <img src="{{ asset($carrier->image) }}" alt="" style="max-width:24px;max-height:24px;object-fit:contain" loading="lazy" decoding="async">
                                @else
                                    <svg class="ic ic20"><use href="#i-truck"/></svg>
                                @endif
                            </span>
                            <span class="grow">
                                <b>{{ $carrier->title }}</b>
                                <span class="pdesc">{{ $carrier->description }}</span>
                            </span>
                        </label>
                        @php
                            $carrier_found = true;
                        @endphp
                    @endif
                @endforeach

                @if (!$carrier_found)
                    <div class="pay-failbox" style="margin-top:0" role="alert">
                        <svg class="ic ic16 shrink0"><use href="#i-info"/></svg>
                        <span>روش ارسالی برای این آدرس و سفارش یافت نشد</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>
