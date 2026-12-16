@extends('front::user.layouts.master')

@section('pf-title', 'باشگاه مشتریان')

@section('panel')

    {{-- ============================================================
        NexusTheme — باشگاه مشتریان / معرفی دوستان (صفحهٔ referrals قدیمی)
        ------------------------------------------------------------
        • منطق قدیمی ۱۰۰٪ حفظ: $refrrals / $directReferrals / $successfulReferrals
          / $settings / $referralCode + links('front::components.paginate')
        • کد و لینک معرف + id های JS قدیمی (referral-data / referralCodeText /
          referralLinkInput) + توابع copyReferralCode / copyReferralLink /
          shareTelegram / shareWhatsapp / shareTwitter / shareEmail /
          copyDiscountCode — اکنون اینلاین (فایل‌های قدیمی referrals-data.js و
          referrals.js از دارایی‌های تم حذف شده‌اند؛ رفتار عیناً بازنویسی شده)
        • مارک‌آپ: زبان profile.html + جدول‌های nx-table قالب NEXSU
    ============================================================== --}}

    {{-- داده‌های سراسری معرفی — همان #referral-data قدیمی (data-link/data-code) --}}
    <div id="referral-data" data-link="{{ url('/register?ref=') . ($referralCode ?? auth('web')->user()->referral_code) }}"
         data-code="{{ $referralCode ?? auth('web')->user()->referral_code }}"></div>

    {{-- سربرگ صفحه --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-gift"/></svg></span> باشگاه مشتریان</h1>
            <p class="nx-page-sub">کد معرف خود را با دوستان به اشتراک بگذارید و از جوایز خرید موفق بهره‌مند شوید</p>
        </div>
    </div>

    {{-- ================= خلاصه آماری — کارت‌های آمار قالب NEXSU ================= --}}
    <div class="nx-qstats">
        <div class="nx-card nx-qstat"><span class="nx-qstat-ico" style="background:var(--cyan-dim);color:var(--cyan)"><svg width="19" height="19"><use href="#i-user"/></svg></span><span class="nx-qstat-body"><span>کل زیرمجموعه‌ها</span><b>{{ nexus_fa_num($directReferrals->total() ?? 0) }}</b></span></div>
        <div class="nx-card nx-qstat"><span class="nx-qstat-ico" style="background:rgba(46,240,142,.13);color:var(--green)"><svg width="19" height="19"><use href="#i-check"/></svg></span><span class="nx-qstat-body"><span>خرید موفق</span><b>{{ nexus_fa_num($successfulReferrals ?? 0) }}</b></span></div>
        <div class="nx-card nx-qstat"><span class="nx-qstat-ico" style="background:var(--amber-dim);color:var(--amber)"><svg width="19" height="19"><use href="#i-gift"/></svg></span><span class="nx-qstat-body"><span>جوایز دریافت‌شده</span><b>{{ nexus_fa_num($refrrals->total() ?? 0) }}</b></span></div>
    </div>

    {{-- ================= بخش اول: کد معرف کاربر ================= --}}
    <div class="nx-card nx-card-pad mt16">
        <div class="nxu-invite-card">

            {{-- کد و لینک --}}
            <div>
                <div class="flex aic g6 text-muted mb16" style="font-size:11px;font-weight:800"><svg width="14" height="14" style="fill:var(--amber);color:var(--amber)"><use href="#i-award"/></svg> کد اختصاصی شما</div>
                <div class="flex g8" style="flex-wrap:wrap">
                    <span id="referralCodeText" class="nxu-code-pill">{{ $referralCode ?? auth('web')->user()->referral_code }}</span>
                    <button type="button" class="nx-btn nx-btn--primary nx-btn--sm" onclick="copyReferralCode(this)"
                            data-original-text='<svg width="14" height="14"><use href="#i-share"/></svg> کپی'>
                        <svg width="14" height="14"><use href="#i-share"/></svg> کپی
                    </button>
                </div>

                <div class="flex aic g6 text-muted mt16 mb16" style="font-size:11px;font-weight:800"><svg width="14" height="14" class="nxu-amber"><use href="#i-share"/></svg> لینک دعوت شما</div>
                <div class="flex g8">
                    <input type="text" id="referralLinkInput" class="nx-input" readonly
                           value="{{ url('/login?ref=') . ($referralCode ?? auth('web')->user()->referral_code) }}"
                           style="flex:1 1 0;min-width:0;font-size:11px" onclick="this.select()" aria-label="لینک دعوت">
                    <button type="button" class="nx-btn nx-btn--ghost nx-btn--sm" onclick="copyReferralLink(this)" title="کپی لینک"
                            data-original-text='<svg width="14" height="14"><use href="#i-share"/></svg> کپی'>
                        <svg width="14" height="14"><use href="#i-share"/></svg> کپی
                    </button>
                </div>

                {{-- دکمه‌های اشتراک‌گذاری — همان توابع قدیمی share* --}}
                <div class="flex aic g6 text-muted mt16 mb16" style="font-size:11px;font-weight:800"><svg width="14" height="14" class="nxu-cyan"><use href="#i-send"/></svg> اشتراک‌گذاری سریع</div>
                <div class="flex g8" style="flex-wrap:wrap">
                    <a href="#" class="nx-btn nx-btn--ghost nx-btn--sm" onclick="shareTelegram(event)" title="تلگرام"><svg width="16" height="16"><use href="#i-send"/></svg> تلگرام</a>
                    <a href="#" class="nx-btn nx-btn--ghost nx-btn--sm" onclick="shareWhatsapp(event)" title="واتساپ"><svg width="16" height="16"><use href="#i-message"/></svg> واتساپ</a>
                    <a href="#" class="nx-btn nx-btn--ghost nx-btn--sm" onclick="shareTwitter(event)" title="توییتر"><svg width="16" height="16"><use href="#i-at"/></svg> توییتر</a>
                    <a href="#" class="nx-btn nx-btn--ghost nx-btn--sm" onclick="shareEmail(event)" title="ایمیل"><svg width="16" height="16"><use href="#i-message"/></svg> ایمیل</a>
                </div>
            </div>

            {{-- توضیحات و قوانین — همان $settings قدیمی --}}
            <div>
                <div class="nx-card nx-card-pad" style="background:var(--surface-2)">
                    <p class="flex text-muted" style="gap:8px;font-size:11px;font-weight:700;line-height:2;margin:0">
                        <svg width="14" height="14" style="flex-shrink:0;margin-top:4px;color:var(--cyan)"><use href="#i-help"/></svg>
                        <span>این کد را برای دوستان خود ارسال کنید. به ازای هر نفری که با این کد در سایت ثبت‌نام کند و خرید موفق انجام دهد، جایزه‌ای برای شما و او در نظر گرفته می‌شود.</span>
                    </p>
                    <div class="nxu-grid2 mt16">
                        <div class="nxu-giftbox">
                            <div class="t"><svg width="15" height="15"><use href="#i-user"/></svg> پاداش شما (معرف)</div>
                            <div class="v">
                                @if(($settings['user_referrals_gift_discount_type'] ?? 'amount') == 'percent')
                                    <strong class="nxu-green">{{ nexus_fa_num($settings['owner_referrals_amount'] ?? 5) }}٪</strong> <small>تخفیف</small>
                                @else
                                    <strong class="nxu-green">{{ nexus_fa_num(number_format($settings['owner_referrals_amount'] ?? 5)) }} {{ currencyTitle() }}</strong> <small>تخفیف</small>
                                @endif
                            </div>
                        </div>
                        <div class="nxu-giftbox">
                            <div class="t"><svg width="15" height="15"><use href="#i-plus"/></svg> پاداش فرد معرفی‌شده</div>
                            <div class="v">
                                @if(($settings['user_referrals_gift_discount_type'] ?? 'amount') == 'percent')
                                    <strong class="nxu-green">{{ nexus_fa_num($settings['user_referrals_amount'] ?? 10) }}٪</strong> <small>تخفیف</small>
                                @else
                                    <strong class="nxu-green">{{ nexus_fa_num(number_format($settings['user_referrals_amount'] ?? 10)) }} {{ currencyTitle() }}</strong> <small>تخفیف</small>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="nx-chip mt16" style="cursor:default;white-space:normal;min-height:0">
                        <svg width="13" height="13" class="nxu-amber"><use href="#i-help"/></svg>
                        <span>شرط دریافت جایزه: حداقل خرید
                        <b>{{ nexus_fa_num(number_format($settings['minimum_amount_gift'] ?? 0)) }} {{ currencyTitle() }}</b>
                        و حداقل
                        <b>{{ nexus_fa_num($settings['minimum_product_gift'] ?? 1) }}</b> محصول.</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ================= بخش دوم: جوایز و تخفیف‌های دریافتی — جدول قالب ================= --}}
    <div class="nx-sec-mini mt24">
        <h2>جوایز و کد‌های تخفیفی که دریافت کرده‌اید</h2>
        <span class="nx-chip" style="cursor:default">{{ nexus_fa_num($refrrals->total() ?? 0) }} جایزه</span>
    </div>

    @if ($refrrals->count())
        <div class="nx-card nx-card-pad">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                <table class="nx-table" style="min-width:640px">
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
                            $badgeClass = $isWallet ? 'nx-badge--green' : 'nx-badge--amber';

                            // نام کاربر مرتبط
                            $relatedUser = $isOwner ? ($refrral->user ?? null) : ($refrral->owner ?? null);
                            $relatedName = $relatedUser ? ($relatedUser->fullname ?? $relatedUser->username) : '-';
                        @endphp

                        <tr>
                            <td>{{ nexus_fa_num($loop->iteration) }}</td>
                            <td>
                                <span class="nx-badge {{ $badgeClass }}">
                                    <svg width="11" height="11"><use href="#i-{{ $isWallet ? 'wallet' : 'gift' }}"/></svg>
                                    {{ $giftType }}
                                </span>
                            </td>
                            <td>
                                @if ($isWallet)
                                    <span class="nxu-green">{{ $code }}</span>
                                @else
                                    <span class="nx-badge nx-badge--line" style="cursor:pointer" onclick="copyDiscountCode(this)" title="برای کپی کلیک کنید">{{ $code }}</span>
                                @endif
                            </td>
                            <td class="nxu-green" style="font-weight:800">
                                {{ nexus_fa_num(number_format($amount)) }}{{ $discountType }}
                            </td>
                            <td>{{ $relatedName }}</td>
                            <td>{{ nexus_fa_num(jdate($refrral->created_at)->format('%d %B %Y')) }}</td>
                            <td>{{ $isWallet ? '-' : nexus_fa_num(jdate($discount->end_date)->format('%d %B %Y')) }}</td>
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
        <div class="nx-empty nx-card">
            <svg><use href="#i-gift"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">{{ trans('front::messages.profile.there-nothing-show') }}</h6>
            <p style="font-size:11.5px;margin-top:6px">با اشتراک‌گذاری کد معرف خود، جوایز بیشتری کسب کنید.</p>
        </div>
    @endif

    {{-- ================= بخش سوم: زیرمجموعه مستقیم — جدول قالب ================= --}}
    <div class="nx-sec-mini mt24">
        <h2>افراد معرفی شده</h2>
        <span class="nx-chip" style="cursor:default">{{ nexus_fa_num($directReferrals->total() ?? 0) }} نفر</span>
    </div>

    @if (isset($directReferrals) && $directReferrals->count())
        <div class="nx-card nx-card-pad">
            <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                <table class="nx-table" style="min-width:560px">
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
                            <td>{{ nexus_fa_num($loop->iteration) }}</td>
                            <td style="font-weight:700;color:var(--text)">{{ $referredUser->fullname ?? $referredUser->username}}</td>
                            <td dir="ltr">{{ $referredUser->username }}</td>
                            <td>{{ nexus_fa_num(jdate($referredUser->created_at)->format('%d %B %Y')) }}</td>
                            <td>
                                @if($referredUser->has_qualified_purchase ?? false)
                                    <span class="nx-badge nx-badge--green">
                                            <svg width="11" height="11"><use href="#i-check"/></svg> خرید موفق
                                        </span>
                                @else
                                    <span class="nx-badge nx-badge--amber">
                                            <svg width="11" height="11"><use href="#i-clock"/></svg> در انتظار خرید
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
        <div class="nx-empty nx-card">
            <svg><use href="#i-user"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">{{ trans('front::messages.profile.there-nothing-show') }}</h6>
            <p style="font-size:11.5px;margin-top:6px">هنوز کسی با کد معرف شما ثبت‌نام نکرده است.</p>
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

            /* توست پنل — جایگزین showReferralToast قدیمی */
            function vitRefToast(msg) {
                if (window.nxToast) { window.nxToast(msg); }
            }

            /* فلش دکمهٔ کپی — همان flashButton قدیمی با آیکون اسپرایت پنل */
            function flashButton(btn) {
                if (!btn) return;
                var original = btn.getAttribute('data-original-text') || btn.innerHTML;
                btn.innerHTML = '<svg width="14" height="14"><use href="#i-check"/></svg> کپی شد';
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
