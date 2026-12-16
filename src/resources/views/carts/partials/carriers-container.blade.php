{{-- ============================================================
     مرسوله‌ها و شیوهٔ ارسال — مارک‌آپ قالب NEXSU (کارت‌های nx-card + nx-pay-opt در checkout.html)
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

        <section class="nx-card nxc-ship" data-group-id="{{ $groupId }}" data-carrier-group="{{ $groupId }}">
            <header class="nxc-ship-head">
                <span class="nxc-slogo">
                    <img src="{{ $sellerLogoUrl }}" alt="{{ $group['name'] }}" loading="lazy"
                        data-snr-fallback="{{ theme_asset('img/logo.png') }}">
                </span>
                <div class="nxc-ship-tt">
                    <b class="nxc-ship-title">
                        @if($group['is_store'])
                            ارسال توسط {{ $group['name'] }}
                        @else
                            ارسال توسط فروشنده: {{ $group['name'] }}
                        @endif
                    </b>
                    <div class="nxc-ship-meta">
                        <span class="nx-badge nx-badge--line">مرسوله {{ nexus_fa_num($group['number']) }}</span>
                        <span class="nx-badge nx-badge--line">{{ nexus_fa_num(count($group['products'])) }} کالا</span>
                        @if(!empty($group['delivery_info']))
                            <span class="nx-badge nx-badge--green" id="delivery-text-{{ $groupId }}" data-delivery-info>
                                <svg width="12" height="12"><use href="#i-truck"/></svg> {{ $group['delivery_info'] }}
                            </span>
                        @endif
                    </div>
                </div>
                <span class="nxc-ship-cost">
                    هزینه ارسال:
                    <b id="shipping-cost-{{ $groupId }}">
                        @if($group['shipping_cost'] > 0)
                            {{ nexus_fa_num(number_format($group['shipping_cost'])) }} تومان
                        @else
                            <span class="is-free">رایگان</span>
                        @endif
                    </b>
                </span>
            </header>

            <div class="nxc-ship-body">
                @foreach($group['products'] as $product)
                    <div class="nxc-line">
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" loading="lazy">
                        <div class="nxc-line-t">
                            <div class="nxc-line-title"><a href="{{ route('front.products.show', $product['slug']) }}">{{ $product['title'] }}</a></div>
                            <div class="nxc-line-tags">
                                <span class="nx-badge nx-badge--line">تعداد: {{ nexus_fa_num($product['quantity']) }}</span>
                                @foreach($product['variants'] as $variant)
                                    <span class="nx-badge nx-badge--line">
                                        @if($variant['type'] == 'color')
                                            <i class="nx-color-dot" style="background:{{ $variant['value'] }};"></i>
                                        @endif
                                        @if(str_contains($variant['name'], 'گارانتی'))
                                            <svg width="11" height="11" style="color:var(--volt)"><use href="#i-shield"/></svg>
                                        @endif
                                        {{ $variant['name'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="nxc-line-price">
                            <b class="nx-num">{{ nexus_fa_num(number_format($product['final_price'])) }} <small class="nxc-unit">تومان</small></b>
                            @if($product['discount'])
                                <span class="nxc-old">{{ nexus_fa_num(number_format($product['price'])) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="nxc-carriers">
                    <div class="nxc-opt-label"><svg width="15" height="15"><use href="#i-truck"/></svg> شیوه ارسال:</div>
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
                    <div class="co-pay-list nxc-opt-list">
                        @foreach($group['carriers'] as $carrierIndex => $carrier)
                            @if ($cart->canUseCarrier($carrier['id'], $cityId)['status'])
                                @php
                                    $vitCarrierChecked = ($vitRequestCarriers['carrier_id_' . $groupId] ?? $vitDefaultCarrierId) == $carrier['id'];
                                @endphp
                                <label class="nx-pay-opt {{ $vitCarrierChecked ? 'on' : '' }}" for="carrier-{{ $carrier['id'] }}">
                                    <span class="nx-radio"></span>
                                    <input type="radio" hidden class="carrier-select-btn" name="carrier_id_{{ $groupId }}"
                                        id="carrier-{{ $carrier['id'] }}" value="{{ $carrier['id'] }}"
                                        data-group-id="{{ $groupId }}" {{ $vitCarrierChecked ? 'checked' : '' }}>
                                    <span class="nxc-opt-ico">
                                        @if ($carrier['image'])
                                            <img src="{{ nexus_img($carrier['image'], 64, 64) }}" alt="{{ $carrier['title'] }}" loading="lazy">
                                        @else
                                            <svg><use href="#i-truck"/></svg>
                                        @endif
                                    </span>
                                    <span class="nxc-opt-t">
                                        <b>{{ $carrier['title'] }}</b>
                                        <small>{{ $carrier['description'] }}</small>
                                    </span>
                                    @if($carrier['shipping_cost'] > 0)
                                        <span class="nxc-opt-cost nx-badge nx-badge--line">{{ nexus_fa_num(number_format($carrier['shipping_cost'])) }} تومان</span>
                                    @else
                                        <span class="nxc-opt-cost nx-badge nx-badge--green">رایگان</span>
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
                    @if(! $vitShowSlots) hidden @endif>
                    @if($vitShowSlots)
                        @php
                            $vitGroupId = $groupId;
                            $vitDeliveryDates = $vitSelectedCarrier['delivery_dates'];
                        @endphp
                        @include('front::carts.partials.delivery-slots')
                    @endif
                </div>
            </div>
        </section>

    @endforeach


    {{-- نمایش محصولات دانلودی (بدون ارسال) --}}
    @if($downloadItems && count($downloadItems) > 0)
        <section class="nx-card nxc-ship">
            <header class="nxc-ship-head">
                <span class="nxc-slogo" style="color:var(--cyan)"><svg width="18" height="18"><use href="#i-download"/></svg></span>
                <div class="nxc-ship-tt">
                    <b class="nxc-ship-title">محصولات دانلودی</b>
                    <div class="nxc-ship-meta">
                        <span class="nx-badge nx-badge--line">{{ nexus_fa_num(count($downloadItems)) }} کالا</span>
                    </div>
                </div>
                <span class="nx-badge nx-badge--green nxc-card-tag">رایگان (دانلودی)</span>
            </header>
            <div class="nxc-ship-body">
                @foreach($downloadItems as $product)
                    <div class="nxc-line">
                        <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" loading="lazy">
                        <div class="nxc-line-t">
                            <div class="nxc-line-title"><a href="{{ route('front.products.show', $product['slug']) }}">{{ $product['title'] }}</a></div>
                            <div class="nxc-line-tags">
                                <span class="nx-badge nx-badge--line">تعداد: {{ nexus_fa_num($product['quantity']) }}</span>
                                @foreach($product['variants'] as $variant)
                                    <span class="nx-badge nx-badge--line">
                                        @if($variant['type'] == 'color')
                                            <i class="nx-color-dot" style="background:{{ $variant['value'] }};"></i>
                                        @endif
                                        @if(str_contains($variant['name'], 'گارانتی'))
                                            <svg width="11" height="11" style="color:var(--volt)"><use href="#i-shield"/></svg>
                                        @endif
                                        {{ $variant['name'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="nxc-line-price">
                            <b class="nx-num">{{ nexus_fa_num(number_format($product['final_price'])) }} <small class="nxc-unit">تومان</small></b>
                            @if($product['discount'])
                                <span class="nxc-old">{{ nexus_fa_num(number_format($product['price'])) }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
