{{-- ============================================================
     مرسوله‌ها و شیوهٔ ارسال — مارک‌آپ قالب ویترین (کارت‌های .co-ship در checkout.html)
     • دیتای واقعی sellerGroups (گروه‌بندی بر اساس فروشنده — MainController::checkout)
       و در پاسخ ای‌جکسی getPrices با متغیرهای request_carrier / AllDeliveryDates
     • رادیوهای واقعی name="carrier_id_{groupId}" با کلاس carrier-select-btn
     • placeholder تاریخی #send-period-container-{groupId} برای بازهٔ ارسال
       (پاسخ ای‌جکسی checkout.prices → deliveryDateForOne جای آن می‌نشیند)
     • محصولات دانلودی (بدون ارسال) — منطق قدیمی downloadItems
     ریشهٔ #checkout-carrier-container با هر AJAX replaceWith می‌شود
     (js/pages/checkout.js قدیمی حذف شده؛ منطقش در اسکریپت داخلی checkout ادامه دارد)
============================================================ --}}
<div id="checkout-carrier-container">
    @foreach($sellerGroups as $groupId => $group)
        @php
            /* لوگوی فروشنده: اگر فروشنده تصویر نداشت یا لینکش خراب بود،
               تصویر پیش‌فالت تم (logo) نمایش داده می‌شود؛ جایگزینی لینک‌های
               خراب با data-snr-fallback و شنوندهٔ error در JS داخلی چک‌اوت انجام می‌شود. */
            $sellerLogo = trim((string) @$group['logo']);
            $sellerLogoUrl = $sellerLogo !== '' ? $sellerLogo : theme_asset('img/logo.png');
        @endphp

        <div class="co-ship mt16" data-group-id="{{ $groupId }}" data-carrier-group="{{ $groupId }}">
            <div class="co-ship-head">
                <span class="simg">
                    <img src="{{ $sellerLogoUrl }}" alt="{{ $group['name'] }}" loading="lazy"
                        data-snr-fallback="{{ theme_asset('img/logo.png') }}">
                </span>
                <div class="grow">
                    <b>
                        @if($group['is_store'])
                            ارسال توسط {{ $group['name'] }}
                        @else
                            ارسال توسط فروشنده: {{ $group['name'] }}
                        @endif
                    </b>
                    <div class="smeta">
                        <span class="badge b-soft-ink">مرسوله {{ vitrin_fa_num($group['number']) }}</span>
                        <span class="badge b-soft-ink">{{ vitrin_fa_num(count($group['products'])) }} کالا</span>
                        @if(!empty($group['delivery_info']))
                            <span class="badge b-soft-green" id="delivery-text-{{ $groupId }}" data-delivery-info>
                                <svg class="ic ic12"><use href="#i-truck"/></svg> {{ $group['delivery_info'] }}
                            </span>
                        @endif
                    </div>
                </div>
                <span class="row g6 shrink0 fs11 fw8 sub">
                    هزینه ارسال:
                    <b class="ink" id="shipping-cost-{{ $groupId }}">
                        @if($group['shipping_cost'] > 0)
                            {{ vitrin_fa_num(number_format($group['shipping_cost'])) }} تومان
                        @else
                            <span class="green">رایگان</span>
                        @endif
                    </b>
                </span>
            </div>

            <div class="co-ship-body">
                @foreach($group['products'] as $product)
                    <div class="co-prodline">
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" loading="lazy">
                        <div class="grow">
                            <div class="pn"><a href="{{ route('front.products.show', $product['slug']) }}" class="ink">{{ $product['title'] }}</a></div>
                            <div class="pq">
                                <span class="badge b-soft-ink">تعداد: {{ vitrin_fa_num($product['quantity']) }}</span>
                                @foreach($product['variants'] as $variant)
                                    <span class="badge b-soft-ink">
                                        @if($variant['type'] == 'color')
                                            <i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $variant['value'] }};"></i>
                                        @endif
                                        @if(str_contains($variant['name'], 'گارانتی'))
                                            <svg class="ic ic12"><use href="#i-shield"/></svg>
                                        @endif
                                        {{ $variant['name'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="col g4 shrink0" style="text-align:end">
                            <span class="fs13 fw9">{{ vitrin_fa_num(number_format($product['final_price'])) }} <small class="fs10 sub fw7">تومان</small></span>
                            @if($product['discount'])
                                <span class="fs11 sub lt">{{ vitrin_fa_num(number_format($product['price'])) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="col g10">
                    <div class="fs12 fw8">شیوه ارسال:</div>
                    @php
                        /* فاز ۲۹۱ — شناسهٔ روش ارسالِ مؤثر هر گروه:
                           درخواست ای‌جکسی → selected_carrier_id → شیء selected_carrier
                           → اولین روشی که واقعاً رادیو دارد (canUseCarrier).
                           ریشهٔ باگ: در checkout() متغیر $selectedCarriers تعریف نشده
                           و selected_carrier_id همیشه null می‌ماند؛ همین شناسه هم
                           چک‌شدنِ رادیو و هم رندرِ سروری بازه‌های user_select را تعیین می‌کند. */
                        $vitRequestCarriers = $request_carrier ?? [];
                        $vitDefaultCarrierId = $vitRequestCarriers['carrier_id_' . $groupId]
                            ?? ($group['selected_carrier_id'] ?? null)
                            ?? ($group['selected_carrier']['id'] ?? null);
                        if (empty($vitDefaultCarrierId)) {
                            foreach (($group['carriers'] ?? []) as $vitCarrierProbe) {
                                if ((bool) ($cart->canUseCarrier($vitCarrierProbe['id'], $cityId)['status'] ?? false)) {
                                    $vitDefaultCarrierId = $vitCarrierProbe['id'];

                                    break;
                                }
                            }
                        }
                    @endphp
                    <div class="co-pay-list">
                        @foreach($group['carriers'] as $carrierIndex => $carrier)
                            @if ($cart->canUseCarrier($carrier['id'], $cityId)['status'])
                                @php
                                    $vitCarrierChecked = ($vitRequestCarriers['carrier_id_' . $groupId] ?? $vitDefaultCarrierId) == $carrier['id'];
                                @endphp
                                <label class="co-paym {{ $vitCarrierChecked ? 'on' : '' }}" for="carrier-{{ $carrier['id'] }}">
                                    <span class="co-radio"></span>
                                    <input type="radio" hidden class="carrier-select-btn" name="carrier_id_{{ $groupId }}"
                                        id="carrier-{{ $carrier['id'] }}" value="{{ $carrier['id'] }}"
                                        data-group-id="{{ $groupId }}" {{ $vitCarrierChecked ? 'checked' : '' }}>
                                    <span class="pico soft-red">
                                        @if ($carrier['image'])
                                            <img src="{{ vitrin_img($carrier['image'], 64, 64) }}" alt="{{ $carrier['title'] }}" style="max-width:24px;max-height:24px;object-fit:contain">
                                        @else
                                            <svg class="ic ic20"><use href="#i-truck"/></svg>
                                        @endif
                                    </span>
                                    <span class="grow">
                                        <b>{{ $carrier['title'] }}</b>
                                        <span class="pdesc">{{ $carrier['description'] }}</span>
                                    </span>
                                    @if($carrier['shipping_cost'] > 0)
                                        <span class="ptag badge b-soft-ink">{{ vitrin_fa_num(number_format($carrier['shipping_cost'])) }} تومان</span>
                                    @else
                                        <span class="ptag badge b-soft-green">رایگان</span>
                                    @endif
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>

                {{-- بازه‌های زمانی تحویل — فاز ۲۸۸: رندر سروری برای روشِ انتخاب‌شدهٔ
                     هر گروه (carrier_id درخواست یا selected_carrier_id سرور)؛
                     قبل از این فاز اینجا فقط یک placeholder خالی بود و بازه‌ها فقط
                     پس از کلیکِ تغییر روش ارسال از طریق AJAX می‌آمدند ⇒ در لود
                     اولیهٔ چک‌اوت زمان‌های ارسال هرگز نمایش داده نمی‌شد.
                     پس از تعویض روش، پاسخ carriers_container با همین منطق دوباره
                     بازه‌های روشِ جدید را همین‌جا رندر می‌کند. --}}
                @php
                    /* $request_carrier فقط در پاسخ ای‌جکسی getPrices پاس داده می‌شود؛
                       در رندر اولیهٔ checkout() موجود نیست ⇒ با ?? [] گارد می‌شود.
                       فاز ۲۹۱ — $vitDefaultCarrierId بالا (زنجیرهٔ فالبک کامل با
                       اولین روش قابل استفاده) هم برای رادیو و هم برای بازه‌ها
                       یکسان است؛ دیگر selected_carrier_id تهی، بازه‌ها را مخفی نمی‌کند. */
                    $vitSelectedCarrierId = $vitRequestCarriers['carrier_id_' . $groupId] ?? $vitDefaultCarrierId;
                    $vitSelectedCarrier = null;
                    foreach (($group['carriers'] ?? []) as $vitCarrierRow) {
                        if ((int) $vitCarrierRow['id'] === (int) $vitSelectedCarrierId) {
                            $vitSelectedCarrier = $vitCarrierRow;

                            break;
                        }
                    }
                    $vitShowSlots = $vitSelectedCarrier
                        && ($vitSelectedCarrier['delivery_type'] ?? null) === 'user_select'
                        && ! empty($vitSelectedCarrier['delivery_dates']);
                @endphp
                <div id="send-period-container-{{ $groupId }}"
                    data-carrier-dates="{{ $groupId }}"
                    @if(! $vitShowSlots) style="display:none" @endif>
                    @if($vitShowSlots)
                        @php
                            $vitGroupId = $groupId;
                            $vitDeliveryDates = $vitSelectedCarrier['delivery_dates'];
                        @endphp
                        @include('front::carts.partials.delivery-slots')
                    @endif
                </div>
            </div>
        </div>

    @endforeach


    {{-- نمایش محصولات دانلودی (بدون ارسال) --}}
    @if($downloadItems && count($downloadItems) > 0)
        <div class="co-ship mt16">
            <div class="co-ship-head">
                <span class="simg"><svg class="ic ic20 teal"><use href="#i-download"/></svg></span>
                <div class="grow">
                    <b>محصولات دانلودی</b>
                    <div class="smeta">
                        <span class="badge b-soft-ink">{{ vitrin_fa_num(count($downloadItems)) }} کالا</span>
                    </div>
                </div>
                <span class="badge b-soft-green shrink0">رایگان (دانلودی)</span>
            </div>
            <div class="co-ship-body">
                @foreach($downloadItems as $product)
                    <div class="co-prodline">
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" loading="lazy">
                        <div class="grow">
                            <div class="pn"><a href="{{ route('front.products.show', $product['slug']) }}" class="ink">{{ $product['title'] }}</a></div>
                            <div class="pq">
                                <span class="badge b-soft-ink">تعداد: {{ vitrin_fa_num($product['quantity']) }}</span>
                                @foreach($product['variants'] as $variant)
                                    <span class="badge b-soft-ink">
                                        @if($variant['type'] == 'color')
                                            <i style="display:inline-block;width:10px;height:10px;border-radius:50%;background:{{ $variant['value'] }};"></i>
                                        @endif
                                        @if(str_contains($variant['name'], 'گارانتی'))
                                            <svg class="ic ic12"><use href="#i-shield"/></svg>
                                        @endif
                                        {{ $variant['name'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="col g4 shrink0" style="text-align:end">
                            <span class="fs13 fw9">{{ vitrin_fa_num(number_format($product['final_price'])) }} <small class="fs10 sub fw7">تومان</small></span>
                            @if($product['discount'])
                                <span class="fs11 sub lt">{{ vitrin_fa_num(number_format($product['price'])) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
