{{-- ============================================================
     انتخاب شیوهٔ پرداخت — مارک‌آپ قالب ویترین (کارت‌های .co-paym در checkout.html)
     • درگاه‌های واقعی (Gateway::active) با رادیو name="gateway"
     • کیف پول واقعی (موجودی کاربر) — کلاس/شناسه‌های قدیمی wallet-select و
       wallet-balance و has-balance / increase-balance حفظ شده‌اند
     • هوک‌های پکیج‌های CreditPay و DigiPay (شرط‌های قدیمی) حفظ شده‌اند
     • کد تخفیف واقعی (POST front.discount.store / DELETE front.discount.destroy)
       با همان شناسه‌های قدیمی discount-inline-*
       (داخل فرم چک‌اوت هستیم؛ فرم تو در تو مجاز نیست → ثبت/حذف ای‌جکسی)
============================================================ --}}
<div class="card r20">
    <div class="row g10 p16" style="border-bottom:1px solid var(--line)">
        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-card"/></svg></span>
        <div class="grow">
            <div class="fs14 fw9">روش پرداخت</div>
            <div class="fs11 sub mt4">انتخاب شده: <b class="ink" data-co-pay-label>{{ $gateways->first()->name ?? 'پرداخت اینترنتی' }}</b></div>
        </div>
        <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-shield"/></svg> درگاه امن شاپرک</span>
    </div>

    <div class="p16 co-pay-list">

        {{-- پرداخت اقساطی/اعتباری (پکیج CreditPay): طبق درخواست صریح کاربر
             حتماً باید در «بالای» انتخاب شیوه پرداخت باشد؛ درست زیر تیتر اصلی و
             پیش از درگاه‌های آنلاین و کیف پول رندر می‌شود.
             فاز ۲۳۸ — ظاهر مدرن (vit-inst-hub) + پل Bootstrap در checkout-bridge.css:
             مودال پکیج‌ها با کلیک روی سوییچ اقساط باز می‌شود. --}}
        @if(module_is_ready('CreditPay', ['installment_excluded_products'])
            || module_is_ready('CreditPay', ['credit_product_markups']))
            <div class="vit-inst-hub">
                <div class="vi-head">
                    <span class="vi-ico"><svg class="ic ic20"><use href="#i-calendar"/></svg></span>
                    <div class="grow">
                        <div class="fs13 fw9">پرداخت اقساطی و اعتباری</div>
                        <div class="fs11 sub mt4">خرید در قالب اقساط یا طرح‌های اعتباری؛ برای تنظیم اقساط، سوییچ را روشن کنید</div>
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
        <div class="row g8 fs13 fw9 mb8"><svg class="ic ic16"><use href="#i-card"/></svg> پرداخت اینترنتی</div>
        <div class="fs11 sub mb10">آنلاین با کلیه کارت‌های عضو شتاب</div>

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
            <label class="co-paym {{ $loop->first ? 'on' : '' }}" for="{{ $gateway->key }}">
                <span class="co-radio"></span>
                <input type="radio" hidden name="gateway" id="{{ $gateway->key }}"
                    value="{{ $gateway->key }}" {{ $loop->first ? 'checked' : '' }} autocomplete="off">
                <span class="pico soft-red">
                    @if($gwUrl)
                        <img src="{{ $gwUrl }}" alt="{{ $gateway->name }}" style="max-width:26px;max-height:26px;object-fit:contain" loading="lazy">
                    @else
                        <svg class="ic ic20"><use href="#i-card"/></svg>
                    @endif
                </span>
                <span class="grow">
                    <b>{{ $gateway->name }}</b>
                    <span class="pdesc">درگاه پرداخت اینترنتی</span>
                </span>
                @if($loop->first)
                    <span class="ptag badge b-red">پیشنهاد فروشگاه</span>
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
            <div class="row g8 fs13 fw9 mt14 mb8"><svg class="ic ic16 green"><use href="#i-wallet"/></svg> کیف پول</div>
            <div class="wallet-select">
                <label class="co-paym" for="wallet">
                    <span class="co-radio"></span>
                    <input type="radio" hidden name="gateway" id="wallet" value="wallet" autocomplete="off">
                    <span class="pico soft-green"><svg class="ic ic20"><use href="#i-wallet"/></svg></span>
                    <span class="grow">
                        <b>پرداخت با کیف پول</b>
                        <span class="pdesc">
                            موجودی:
                            <strong id="wallet-balance" data-value="{{ $wallet->balance }}">{{ vitrin_fa_num(number_format($wallet->balance)) }}</strong>
                            تومان
                        </span>
                    </span>
                    <span class="ptag col g4" style="text-align:end">
                        <span class="has-balance badge b-soft-green">موجودی کافی است</span>
                        <a href="{{ route('front.wallet.index') }}" class="increase-balance fs10 fw8 red">موجودی کافی نیست؛ افزایش موجودی</a>
                    </span>
                </label>
            </div>
        @endif

        {{-- کد تخفیف: زیر شیوه‌های پرداخت و جدا با hr
             نکته: داخل فرم چک‌اوت هستیم؛ فرم تو در تو مجاز نیست، پس ثبت/حذف کد
             با ایجکسی و از طریق دکمه انجام می‌شود (اسکریپت داخلی چک‌اوت) --}}
        <hr class="divider mt14 mb14">

        <div id="discount-inline-box"
            data-store-url="{{ route('front.discount.store') }}"
            @if($cart->discount) data-remove-url="{{ route('front.discount.destroy') }}" @endif>

            <div class="card r20 ov-h">
                <div class="co-disc">
                    <span class="dico"><svg class="ic ic20"><use href="#i-percent"/></svg></span>
                    <div class="grow">
                        <b>کد تخفیف یا گیفت‌کارت</b>
                        <p>اگر کد تخفیف دارید، برای اعمال تخفیف وارد کنید</p>
                    </div>
                    @if($cart->discount)
                        <button type="button" id="discount-inline-remove" class="btn btn-ghost btn-sm">
                            <svg class="ic ic14"><use href="#i-trash"/></svg> حذف کد تخفیف
                        </button>
                    @else
                        <div class="co-disc-form">
                            <input type="text" id="discount-inline-code" class="inp"
                                placeholder="مثلاً OPASHOP14" autocomplete="off">
                            <button type="button" id="discount-inline-submit" class="btn btn-red btn-sm">اعمال کد</button>
                        </div>
                    @endif
                </div>
                @if($cart->discount)
                    <div class="co-disc-msg" style="border-top:1px solid var(--line)">
                        <svg class="ic ic16"><use href="#i-checkc"/></svg>
                        <span>کد تخفیف ثبت‌شده: <b>{{ $cart->discount->code }}</b></span>
                    </div>
                @endif
                <div id="discount-inline-msg" class="co-disc-msg" hidden>
                    <svg class="ic ic16"><use href="#i-info"/></svg>
                    <span></span>
                </div>
            </div>
        </div>

    </div>
</div>
