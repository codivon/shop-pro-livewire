@extends('front::user.layouts.master')

@section('pf-title', 'باشگاه مشتریان')

@section('panel')

    {{-- ============================================================
        VITRIN Theme — باشگاه مشتریان / معرفی دوستان (صفحهٔ referrals قدیمی)
        ------------------------------------------------------------
        • منطق قدیمی ۱۰۰٪ حفظ: $refrrals / $directReferrals / $successfulReferrals
          / $settings / $referralCode + links('front::components.paginate')
        • کد و لینک معرف + id های JS قدیمی (referral-data / referralCodeText /
          referralLinkInput) + توابع copyReferralCode / copyReferralLink /
          shareTelegram / shareWhatsapp / shareTwitter / shareEmail /
          copyDiscountCode — اکنون اینلاین (فایل‌های قدیمی referrals-data.js و
          referrals.js از دارایی‌های تم حذف شده‌اند؛ رفتار عیناً بازنویسی شده)
        • مارک‌آپ: کارت‌های آمار + فرم/کارت‌های قالب + جدول‌های spec-table قالب
    ============================================================== --}}

    {{-- داده‌های سراسری معرفی — همان #referral-data قدیمی (data-link/data-code) --}}
    <div id="referral-data" data-link="{{ url('/register?ref=') . ($referralCode ?? auth('web')->user()->referral_code) }}"
         data-code="{{ $referralCode ?? auth('web')->user()->referral_code }}"></div>

    {{-- سربرگ صفحه — pf-head قالب (profile-info.html) --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-userplus"/></svg></span>
        <div>
            <h2>باشگاه مشتریان</h2>
            <p>کد معرف خود را با دوستان به اشتراک بگذارید و از جوایز خرید موفق بهره‌مند شوید</p>
        </div>
    </div>

    {{-- ================= خلاصه آماری — کارت‌های آمار قالب (profile.html) ================= --}}
    <div class="pf-stats">
        <div class="pf-stat"><span class="ico soft-violet"><svg class="ic ic22"><use href="#i-users"/></svg></span><div><div class="v">{{ vitrin_fa_num($directReferrals->total() ?? 0) }}</div><div class="k">کل زیرمجموعه‌ها</div></div></div>
        <div class="pf-stat"><span class="ico soft-green"><svg class="ic ic22"><use href="#i-checkc"/></svg></span><div><div class="v">{{ vitrin_fa_num($successfulReferrals ?? 0) }}</div><div class="k">خرید موفق</div></div></div>
        <div class="pf-stat"><span class="ico soft-gold"><svg class="ic ic22"><use href="#i-gift"/></svg></span><div><div class="v">{{ vitrin_fa_num($refrrals->total() ?? 0) }}</div><div class="k">جوایز دریافت‌شده</div></div></div>
    </div>

    {{-- ================= بخش اول: کد معرف کاربر — کارت قالب ================= --}}
    <div class="card r18 p20 mt16">
        <div class="row-s g20 wrap-f">

            {{-- کد و لینک --}}
            <div style="flex:1 1 300px;min-width:0">
                <div class="fs11 fw8 sub mb8" style="display:flex;gap:6px;align-items:center"><svg class="ic ic14 gold"><use href="#i-award"/></svg> کد اختصاصی شما</div>
                <div class="row g8 wrap-f">
                    <span id="referralCodeText" class="chip" dir="ltr"
                          style="font-size:15px;font-weight:900;letter-spacing:1.5px;cursor:default;padding:10px 18px">{{ $referralCode ?? auth('web')->user()->referral_code }}</span>
                    <button type="button" class="btn btn-red btn-sm" onclick="copyReferralCode(this)"
                            data-original-text='<svg class="ic ic14"><use href="#i-link"/></svg> کپی'>
                        <svg class="ic ic14"><use href="#i-link"/></svg> کپی
                    </button>
                </div>

                <div class="fs11 fw8 sub mb8 mt16" style="display:flex;gap:6px;align-items:center"><svg class="ic ic14 orange"><use href="#i-share"/></svg> لینک دعوت شما</div>
                <div class="row g8">
                    <input type="text" id="referralLinkInput" class="inp" readonly
                           value="{{ url('/login?ref=') . ($referralCode ?? auth('web')->user()->referral_code) }}"
                           style="flex:1 1 0;min-width:0;font-size:11px" onclick="this.select()">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="copyReferralLink(this)" title="کپی لینک"
                            data-original-text='<svg class="ic ic14"><use href="#i-link"/></svg> کپی'>
                        <svg class="ic ic14"><use href="#i-link"/></svg> کپی
                    </button>
                </div>

                {{-- دکمه‌های اشتراک‌گذاری — همان توابع قدیمی share* --}}
                <div class="fs11 fw8 sub mb8 mt16" style="display:flex;gap:6px;align-items:center"><svg class="ic ic14 teal"><use href="#i-send"/></svg> اشتراک‌گذاری سریع</div>
                <div class="row g8 wrap-f">
                    <a href="#" class="btn btn-ghost btn-sm" onclick="shareTelegram(event)" title="تلگرام"><svg class="ic ic16"><use href="#i-send"/></svg> تلگرام</a>
                    <a href="#" class="btn btn-ghost btn-sm" onclick="shareWhatsapp(event)" title="واتساپ"><svg class="ic ic16"><use href="#i-message"/></svg> واتساپ</a>
                    <a href="#" class="btn btn-ghost btn-sm" onclick="shareTwitter(event)" title="توییتر"><svg class="ic ic16"><use href="#i-at"/></svg> توییتر</a>
                    <a href="#" class="btn btn-ghost btn-sm" onclick="shareEmail(event)" title="ایمیل"><svg class="ic ic16"><use href="#i-mail"/></svg> ایمیل</a>
                </div>
            </div>

            {{-- توضیحات و قوانین — همان $settings قدیمی --}}
            <div style="flex:1 1 300px;min-width:0">
                <div class="card p16" style="background:var(--soft)">
                    <p class="fs11 fw7 sub" style="line-height:2">
                        <svg class="ic ic14 teal"><use href="#i-info"/></svg>
                        این کد را برای دوستان خود ارسال کنید. به ازای هر نفری که با این کد در سایت ثبت‌نام کند
                        و خرید موفق انجام دهد، جایزه‌ای برای شما و او در نظر گرفته می‌شود.
                    </p>
                    <div class="grid gc2 mt12">
                        <div class="card p16">
                            <div class="row g8"><span class="ico soft-green" style="width:38px;height:38px;border-radius:12px;display:grid;place-items:center"><svg class="ic ic18"><use href="#i-user"/></svg></span><b class="fs12 fw9">پاداش شما (معرف)</b></div>
                            <div class="fs14 fw9 mt8">
                                @if(($settings['user_referrals_gift_discount_type'] ?? 'amount') == 'percent')
                                    <strong class="green">{{ vitrin_fa_num($settings['owner_referrals_amount'] ?? 5) }}٪</strong> <span class="fs11 fw7 sub">تخفیف</span>
                                @else
                                    <strong class="green">{{ vitrin_fa_num(number_format($settings['owner_referrals_amount'] ?? 5)) }} {{ currencyTitle() }}</strong> <span class="fs11 fw7 sub">تخفیف</span>
                                @endif
                            </div>
                        </div>
                        <div class="card p16">
                            <div class="row g8"><span class="ico soft-red" style="width:38px;height:38px;border-radius:12px;display:grid;place-items:center"><svg class="ic ic18"><use href="#i-userplus"/></svg></span><b class="fs12 fw9">پاداش فرد معرفی‌شده</b></div>
                            <div class="fs14 fw9 mt8">
                                @if(($settings['user_referrals_gift_discount_type'] ?? 'amount') == 'percent')
                                    <strong class="green">{{ vitrin_fa_num($settings['user_referrals_amount'] ?? 10) }}٪</strong> <span class="fs11 fw7 sub">تخفیف</span>
                                @else
                                    <strong class="green">{{ vitrin_fa_num(number_format($settings['user_referrals_amount'] ?? 10)) }} {{ currencyTitle() }}</strong> <span class="fs11 fw7 sub">تخفیف</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="chip mt12" style="cursor:default">
                        <svg class="ic ic12 orange"><use href="#i-info"/></svg>
                        شرط دریافت جایزه: حداقل خرید
                        <b>{{ vitrin_fa_num(number_format($settings['minimum_amount_gift'] ?? 0)) }} {{ currencyTitle() }}</b>
                        و حداقل
                        <b>{{ vitrin_fa_num($settings['minimum_product_gift'] ?? 1) }}</b> محصول.
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ================= بخش دوم: جوایز و تخفیف‌های دریافتی — جدول قالب ================= --}}
    <div class="row between mb12 mt20">
        <b class="fs14 fw9">جوایز و کد‌های تخفیفی که دریافت کرده‌اید</b>
        <span class="chip" style="cursor:default">{{ vitrin_fa_num($refrrals->total() ?? 0) }} جایزه</span>
    </div>

    @if ($refrrals->count())
        <div class="card r18 p20">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                <table class="spec-table" style="min-width:640px">
                    <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>نوع جایزه</th>
                        <th>کد تخفیف / مبلغ</th>
                        <th>مقدار جایزه</th>
                        <th>مربوط به معرفی</th>
                        <th>تاریخ دریافت</th>
                        <th>تاریخ اعتبار</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($refrrals as $refrral)
                        @php
                            $isOwner = $refrral->owner_id == auth('web')->id();

                            // تعیین نوع جایزه
                            $isWallet = false;
                            $discount = null;
                            $walletHistory = null;

                            if ($isOwner) {
                                // جایزه برای معرف (owner)
                                if ($refrral->owner_wallet_history_id) {
                                    $isWallet = true;
                                    $walletHistory = $refrral->ownerWalletHistory;
                                    $amount = $walletHistory->amount ?? 0;
                                    $code = 'واریز به کیف پول';
                                } else {
                                    $discount = $refrral->referralDiscount;
                                    $amount = $discount->amount ?? 0;
                                    $code = $discount->code ?? '-';
                                }
                            } else {
                                // جایزه برای معرفی‌شونده (user)
                                if ($refrral->user_wallet_history_id) {
                                    $isWallet = true;
                                    $walletHistory = $refrral->userWalletHistory;
                                    $amount = $walletHistory->amount ?? 0;
                                    $code = 'واریز به کیف پول';
                                } else {
                                    $discount = $refrral->userDiscount;
                                    $amount = $discount->amount ?? 0;
                                    $code = $discount->code ?? '-';
                                }
                            }

                            $discountType = ($discount && $discount->type == 'percent') ? '٪' : ' ' . currencyTitle();
                            $giftType = $isWallet ? 'کیف پول' : 'کد تخفیف';
                            $badgeClass = $isWallet ? 'b-soft-green' : 'b-soft-gold';

                            // نام کاربر مرتبط
                            $relatedUser = $isOwner ? ($refrral->user ?? null) : ($refrral->owner ?? null);
                            $relatedName = $relatedUser ? ($relatedUser->fullname ?? $relatedUser->username) : '-';
                        @endphp

                        <tr>
                            <td>{{ vitrin_fa_num($loop->iteration) }}</td>
                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    <svg class="ic ic12"><use href="#i-{{ $isWallet ? 'wallet' : 'gift' }}"/></svg>
                                    {{ $giftType }}
                                </span>
                            </td>
                            <td>
                                @if ($isWallet)
                                    <span class="green">{{ $code }}</span>
                                @else
                                    <span class="badge b-soft-ink" style="cursor:pointer" onclick="copyDiscountCode(this)" title="برای کپی کلیک کنید">{{ $code }}</span>
                                @endif
                            </td>
                            <td class="green fw9">
                                {{ vitrin_fa_num(number_format($amount)) }}{{ $discountType }}
                            </td>
                            <td>{{ $relatedName }}</td>
                            <td>{{ vitrin_fa_num(jdate($refrral->created_at)->format('%d %B %Y')) }}</td>
                            <td>{{ $isWallet ? '-' : vitrin_fa_num(jdate($discount->end_date)->format('%d %B %Y')) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt16">
                {{ $refrrals->links('front::components.paginate') }}
            </div>
        </div>
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-gift"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">{{ trans('front::messages.profile.there-nothing-show') }}</h6>
            <p class="fs11 fw7" style="margin-top:6px">با اشتراک‌گذاری کد معرف خود، جوایز بیشتری کسب کنید.</p>
        </div>
    @endif

    {{-- ================= بخش سوم: زیرمجموعه مستقیم — جدول قالب ================= --}}
    <div class="row between mb12 mt20">
        <b class="fs14 fw9">افراد معرفی شده</b>
        <span class="chip" style="cursor:default">{{ vitrin_fa_num($directReferrals->total() ?? 0) }} نفر</span>
    </div>

    @if (isset($directReferrals) && $directReferrals->count())
        <div class="card r18 p20">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                <table class="spec-table" style="min-width:560px">
                    <thead>
                    <tr>
                        <th>ردیف</th>
                        <th>نام و نام خانوادگی</th>
                        <th>شماره تلفن</th>
                        <th>تاریخ ثبت‌نام</th>
                        <th>وضعیت</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($directReferrals as $referredUser)
                        <tr>
                            <td>{{ vitrin_fa_num($loop->iteration) }}</td>
                            <td class="fw8 ink">{{ $referredUser->fullname ?? $referredUser->username}}</td>
                            <td dir="ltr">{{ $referredUser->username }}</td>
                            <td>{{ vitrin_fa_num(jdate($referredUser->created_at)->format('%d %B %Y')) }}</td>
                            <td>
                                @if($referredUser->has_qualified_purchase ?? false)
                                    <span class="badge b-soft-green">
                                            <svg class="ic ic12"><use href="#i-checkc"/></svg> خرید موفق
                                        </span>
                                @else
                                    <span class="badge b-soft-gold">
                                            <svg class="ic ic12"><use href="#i-clock"/></svg> در انتظار خرید
                                        </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt16">
                {{ $directReferrals->links('front::components.paginate') }}
            </div>
        </div>
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-users"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">{{ trans('front::messages.profile.there-nothing-show') }}</h6>
            <p class="fs11 fw7" style="margin-top:6px">هنوز کسی با کد معرف شما ثبت‌نام نکرده است.</p>
        </div>
    @endif

@endsection

@push('scripts')
    <script>
        (function () {
            'use strict';

            /* متغیرهای سراسری معرفی — معادل referrals-data.js قدیمی (خواندن از #referral-data) */
            var vitData = document.getElementById('referral-data');
            window.referralLink = vitData ? (vitData.getAttribute('data-link') || '') : '';
            window.referralCode = vitData ? (vitData.getAttribute('data-code') || '') : '';

            /* توست قالب — جایگزین showReferralToast قدیمی */
            function vitRefToast(msg) {
                if (window.vitrinToast) { window.vitrinToast(msg); }
            }

            /* فلش دکمهٔ کپی — همان flashButton قدیمی با آیکون اسپرایت قالب */
            function flashButton(btn) {
                if (!btn) return;
                var original = btn.getAttribute('data-original-text') || btn.innerHTML;
                btn.innerHTML = '<svg class="ic ic14"><use href="#i-check"/></svg> کپی شد';
                btn.classList.add('btn-copied');
                setTimeout(function () {
                    btn.innerHTML = original;
                    btn.classList.remove('btn-copied');
                }, 1800);
            }

            /* همان توابع قدیمی — id ها و نام‌ها عیناً حفظ شده */
            window.copyReferralCode = function (btn) {
                var text = document.getElementById('referralCodeText').innerText;
                navigator.clipboard.writeText(text).then(function () {
                    vitRefToast('کد معرف کپی شد');
                    flashButton(btn);
                }).catch(function () {
                    vitRefToast('خطا در کپی کردن');
                });
            };

            window.copyReferralLink = function (btn) {
                var input = document.getElementById('referralLinkInput');
                input.select();
                input.setSelectionRange(0, 99999);
                navigator.clipboard.writeText(input.value).then(function () {
                    vitRefToast('لینک دعوت کپی شد');
                    flashButton(btn);
                }).catch(function () {
                    vitRefToast('خطا در کپی کردن');
                });
            };

            window.copyDiscountCode = function (btn) {
                var text = btn.textContent;
                navigator.clipboard.writeText(text).then(function () {
                    vitRefToast('کد معرف کپی شد');
                    flashButton(btn);
                }).catch(function () {
                    vitRefToast('خطا در کپی کردن');
                });
            };

            window.shareTelegram = function (e) {
                e.preventDefault();
                var url = 'https://t.me/share/url?url=' + encodeURIComponent(referralLink) + '&text=' + encodeURIComponent('با این لینک ثبت‌نام کن و تخفیف بگیر!');
                window.open(url, '_blank');
            };
            window.shareWhatsapp = function (e) {
                e.preventDefault();
                var url = 'https://wa.me/?text=' + encodeURIComponent('با این لینک ثبت‌نام کن و تخفیف بگیر! ' + referralLink);
                window.open(url, '_blank');
            };
            window.shareTwitter = function (e) {
                e.preventDefault();
                var url = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent('با این لینک ثبت‌نام کن و تخفیف بگیر!') + '&url=' + encodeURIComponent(referralLink);
                window.open(url, '_blank');
            };
            window.shareEmail = function (e) {
                e.preventDefault();
                var url = 'mailto:?subject=' + encodeURIComponent('دعوت به عضویت') + '&body=' + encodeURIComponent('با این لینک ثبت‌نام کن و تخفیف بگیر! ' + referralLink);
                window.location.href = url;
            };
        })();
    </script>
@endpush
