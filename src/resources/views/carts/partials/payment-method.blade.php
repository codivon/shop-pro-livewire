{{-- ============================================================
     انتخاب شیوهٔ پرداخت — مارک‌آپ قالب NEXSU (کارت‌های nx-pay-row در checkout.html)
     • درگاه‌های واقعی (Gateway::active) با رادیو name="gateway"
     • کیف پول واقعی (موجودی کاربر) — کلاس/شناسه‌های قدیمی wallet-select و
       wallet-balance و has-balance / increase-balance حفظ شده‌اند
     • هوک‌های پکیج‌های CreditPay و DigiPay (شرط‌های قدیمی) حفظ شده‌اند
       (کلاس vit-inst-hub و co-pay-list به‌عنوان هوک JS لایه/پکیج‌ها حفظ شده است)
     • کد تخفیف واقعی (POST front.discount.store / DELETE front.discount.destroy)
       با همان شناسه‌های قدیمی discount-inline-*
       (داخل فرم چک‌اوت هستیم؛ فرم تو در تو مجاز نیست → ثبت/حذف ای‌جکسی)
============================================================ --}}
<div class="nx-card nxc-paycard">
    <header class="nxc-card-head">
        <span class="nxc-card-ico"><svg width="18" height="18"><use href="#i-card"/></svg></span>
        <div class="nxc-card-tt">
            <div class="nxc-card-title">روش پرداخت</div>
            <div class="nxc-card-sub">انتخاب شده: <b data-co-pay-label>{{ $gateways->first()->name ?? 'پرداخت اینترنتی' }}</b></div>
        </div>
        <span class="nx-badge nx-badge--green nxc-card-tag"><svg width="12" height="12"><use href="#i-shield"/></svg> درگاه امن شاپرک</span>
    </header>

    <div class="co-pay-list nxc-opt-list" style="padding:16px 18px">

        {{-- پرداخت اقساطی/اعتباری (پکیج CreditPay): طبق درخواست صریح کاربر
             حتماً باید در «بالای» انتخاب شیوه پرداخت باشد؛ درست زیر تیتر اصلی و
             پیش از درگاه‌های آنلاین و کیف پول رندر می‌شود.
             هوک JS لایه (vit-inst-hub) برای شیم مودال بوت‌استرپ حفظ شده است. --}}
        @if(module_is_ready('CreditPay', ['installment_excluded_products'])
            || module_is_ready('CreditPay', ['credit_product_markups']))
            <div class="nxc-inst-hub vit-inst-hub">
                <div class="nxc-inst-head">
                    <span class="nxc-inst-ico"><svg width="20" height="20"><use href="#i-clock"/></svg></span>
                    <div>
                        <b>پرداخت اقساطی و اعتباری</b>
                        <small>خرید در قالب اقساط یا طرح‌های اعتباری؛ برای تنظیم اقساط، سوییچ را روشن کنید</small>
                    </div>
                </div>

                @if(module_is_ready('CreditPay', ['installment_excluded_products']))
                    <div>
                        @include('credit-pay::front.installment_checkout_hook', ['cart' => $cart])
                    </div>
                @endif

                @if(module_is_ready('CreditPay', ['credit_product_markups']))
                    <div>
                        @include('credit-pay::front.checkout_hook', ['cart' => $cart])
                    </div>
                @endif
            </div>
        @endif

        {{-- درگاه‌های پرداخت آنلاین به‌صورت کارت‌های رادیویی
             (با تصویر درگاه اگر موجود بود، در غیر این صورت آیکون پیش‌فرض) --}}
        <div class="nxc-opt-label"><svg width="16" height="16"><use href="#i-card"/></svg> پرداخت اینترنتی</div>
        <p class="nxc-opt-sub">آنلاین با کلیه کارت‌های عضو شتاب</p>

        @foreach ($gateways as $gateway)
            @php
                /* تصویر درگاه: اگر مدل Gateway ستون تصویر داشت و فایل
                   واقعاً روی دیسک (یا لینک کامل) بود نمایش داده می‌شود؛ وگرنه
                   آیکون پیش‌فرض کارت بانکی. بدون خطای SQL حتی اگر ستون نبود. */
                $gwImage = trim((string) ($gateway->image ?? $gateway->logo ?? ''));
                $gwUrl = '';
                if ($gwImage !== '') {
                    if (\Illuminate\Support\Str::startsWith($gwImage, ['http://', 'https://'])) {
                        $gwUrl = $gwImage;
                    } else {
                        $gwAbs = public_path('uploads/' . ltrim($gwImage, '/'));
                        if (is_file($gwAbs)) {
                            $gwUrl = asset('uploads/' . ltrim($gwImage, '/'));
                        }
                    }
                }
            @endphp
            <label class="nx-pay-opt {{ $loop->first ? 'on' : '' }}" for="{{ $gateway->key }}">
                <span class="nx-radio"></span>
                <input type="radio" hidden name="gateway" id="{{ $gateway->key }}"
                    value="{{ $gateway->key }}" {{ $loop->first ? 'checked' : '' }} autocomplete="off">
                <span class="nxc-opt-ico">
                    @if($gwUrl)
                        <img src="{{ $gwUrl }}" alt="{{ $gateway->name }}" loading="lazy">
                    @else
                        <svg><use href="#i-card"/></svg>
                    @endif
                </span>
                <span class="nxc-opt-t">
                    <b>{{ $gateway->name }}</b>
                    <small>درگاه پرداخت اینترنتی</small>
                </span>
                @if($loop->first)
                    <span class="nx-badge nx-badge--volt nxc-card-tag">پیشنهاد فروشگاه</span>
                @endif
            </label>
        @endforeach

        @if(function_exists('module_is_active') && module_is_active('DigiPay'))
            <div>
                @include('digipay::front.checkout_hook', ['cart' => $cart])
            </div>
        @endif

        {{-- کیف پول: کارت رادیویی واقعی با موجودی کاربر.
             نکتهٔ JS: کلاس wallet-select و شناسهٔ wallet-balance و کلاس‌های
             has-balance / increase-balance توسط اسکریپت داخلی چک‌اوت استفاده می‌شوند. --}}
        @if ($wallet->balance)
            <div class="nxc-opt-label" style="margin-top:14px"><svg width="16" height="16" style="color:var(--green)"><use href="#i-wallet"/></svg> کیف پول</div>
            <div class="wallet-select">
                <label class="nx-pay-opt" for="wallet">
                    <span class="nx-radio"></span>
                    <input type="radio" hidden name="gateway" id="wallet" value="wallet" autocomplete="off">
                    <span class="nxc-opt-ico" style="color:var(--green)"><svg width="20" height="20"><use href="#i-wallet"/></svg></span>
                    <span class="nxc-opt-t">
                        <b>پرداخت با کیف پول</b>
                        <small>
                            موجودی:
                            <strong id="wallet-balance" data-value="{{ $wallet->balance }}">{{ nexus_fa_num(number_format($wallet->balance)) }}</strong>
                            تومان
                        </small>
                    </span>
                    <span class="nxc-opt-cost">
                        <span class="has-balance nx-badge nx-badge--green">موجودی کافی است</span>
                        <a href="{{ route('front.wallet.index') }}" class="increase-balance">موجودی کافی نیست؛ افزایش موجودی</a>
                    </span>
                </label>
            </div>
        @endif

        {{-- کد تخفیف: زیر شیوه‌های پرداخت و جدا با جداکننده
             نکته: داخل فرم چک‌اوت هستیم؛ فرم تو در تو مجاز نیست، پس ثبت/حذف کد
             با ایجکسی و از طریق دکمه انجام می‌شود (اسکریپت داخلی چک‌اوت) --}}
        <div class="nxc-sep" role="separator"></div>

        <div id="discount-inline-box"
            data-store-url="{{ route('front.discount.store') }}"
            @if($cart->discount) data-remove-url="{{ route('front.discount.destroy') }}" @endif>

            <div class="nx-card nxc-disc-card">
                <div class="nxc-disc">
                    <span class="nxc-disc-ico"><svg width="20" height="20"><use href="#i-percent"/></svg></span>
                    <div class="nxc-disc-t">
                        <b>کد تخفیف یا گیفت‌کارت</b>
                        <p>اگر کد تخفیف دارید، برای اعمال تخفیف وارد کنید</p>
                    </div>
                    @if($cart->discount)
                        <button type="button" id="discount-inline-remove" class="nx-btn nx-btn--ghost nx-btn--sm">
                            <svg width="14" height="14"><use href="#i-trash"/></svg> حذف کد تخفیف
                        </button>
                    @else
                        <div class="nxc-disc-row">
                            <input type="text" id="discount-inline-code" class="nx-input"
                                placeholder="مثلاً OPASHOP14" autocomplete="off">
                            <button type="button" id="discount-inline-submit" class="nx-btn nx-btn--dark">اعمال کد</button>
                        </div>
                    @endif
                </div>
                @if($cart->discount)
                    <div class="nxc-disc-msg">
                        <svg width="16" height="16"><use href="#i-check"/></svg>
                        <span>کد تخفیف ثبت‌شده: <b>{{ $cart->discount->code }}</b></span>
                    </div>
                @endif
                <div id="discount-inline-msg" class="nxc-disc-msg" hidden>
                    <svg width="16" height="16"><use href="#i-help"/></svg>
                    <span></span>
                </div>
            </div>
        </div>

    </div>
</div>
