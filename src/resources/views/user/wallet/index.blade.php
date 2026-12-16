@extends('front::user.layouts.master')

@section('pf-title', 'پرداخت‌ها و کیف پول')

@section('panel')

    {{-- کیف پول — زبان profile-wallet.html قالب NEXSU + فرم‌های واقعی شارژ/برداشت
         قلاب‌های عیناً: data-open-wl / rv-ov(id wl-charge / wl-withdraw) / .wl-amt / data-v /
         data-fill-max / .js-wallet-charge / .js-wallet-withdraw / data-amount /
         data-wallet-detail / data-txf / .tx-chip / .pf-tx --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-wallet"/></svg></span> پرداخت‌ها و کیف پول</h1>
            <p class="nx-page-sub">اعتبار، شارژ، برداشت و تاریخچه کامل تراکنش‌های شما</p>
        </div>
    </div>

    @if(session('message') == 'ok')
        <div class="qa-box a mb16"><svg class="ic"><use href="#i-check"/></svg><span><b>افزایش موجودی با موفقیت انجام شد.</b></span></div>
    @elseif(session('transaction-error'))
        <div class="qa-box mb16" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span><b>{{ session('transaction-error') }}</b></span></div>
    @endif

    <div class="nx-wallet-card">
        <span style="font-size:12px;color:var(--text-2);font-weight:700;position:relative;z-index:1">اعتبار فعلی کیف پول</span>
        <b class="nx-num" style="position:relative;z-index:1;margin-top:10px">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} <small>تومان</small></b>
        <div class="flex g8 mt16" style="flex-wrap:wrap;position:relative;z-index:1">
            <button type="button" class="nx-btn nx-btn--primary" data-open-wl="wl-charge" aria-label="شارژ کیف پول"><svg width="16" height="16"><use href="#i-plus"/></svg> شارژ کیف پول</button>
            <button type="button" class="nx-btn nx-btn--outline {{ $user->getWallet()->balance() > 0 ? '' : 'disabled' }}" data-open-wl="wl-withdraw" aria-label="برداشت به حساب"><svg width="16" height="16"><use href="#i-wallet"/></svg> برداشت به حساب</button>
        </div>
    </div>

    <div class="nx-card nx-card-pad mt16">
        <div class="flex aic jbc mb16" style="flex-wrap:wrap">
            <div style="font-size:13px;font-weight:800">تاریخچه تراکنش‌ها</div>
            {{-- فیلتر تراکنش‌ها — قلاب data-txf/.tx-chip/.pf-tx (رفتار در nx-profile.js) --}}
            <div class="tx-filters">
                <button type="button" class="tx-chip on" data-txf="all">همه</button>
                <button type="button" class="tx-chip" data-txf="deposit">واریز</button>
                <button type="button" class="tx-chip" data-txf="withdraw">برداشت</button>
                <button type="button" class="tx-chip" data-txf="minus">کاهش اعتبار</button>
            </div>
        </div>

        @if($histories->count())
            @foreach ($histories as $history)
                @php
                    $is_deposit = $history->type == 'deposit';
                    $vitKind = $history->withdraw ? 'withdraw' : ($is_deposit ? 'deposit' : 'minus');
                @endphp
                <div class="pf-tx" data-kind="{{ $vitKind }}">
                    @if($history->withdraw)
                        <span class="tico soft-violet"><svg width="16" height="16"><use href="#i-download"/></svg></span>
                    @elseif ($is_deposit)
                        <span class="tico soft-green"><svg width="16" height="16"><use href="#i-plus"/></svg></span>
                    @else
                        <span class="tico soft-red"><svg width="16" height="16"><use href="#i-cart"/></svg></span>
                    @endif
                    <div>
                        <b style="font-size:12.5px;color:var(--text)">
                            @if($history->withdraw)
                                برداشت وجه
                            @elseif ($is_deposit)
                                افزایش اعتبار
                            @else
                                کاهش اعتبار
                            @endif
                        </b>
                        <div class="tdate">{{ nexus_fa_num(jdate($history->created_at)) }}</div>
                    </div>
                    <span class="tval {{ $is_deposit ? 'plus' : 'minus' }}">
                        {{ $is_deposit ? '+' : '−' }}{{ nexus_fa_num(number_format($history->amount)) }} تومان
                    </span>
                    <a class="nx-btn nx-btn--ghost nx-btn--sm" href="#" data-wallet-detail="{{ route('front.wallet.show', ['wallet' => $history]) }}" onclick="return false;">جزئیات</a>
                </div>
            @endforeach

            @include('front::partials.nexus-pagination', ['paginator' => $histories])
        @else
            <div class="nx-empty">
                <svg><use href="#i-wallet"/></svg>
                <h6 style="font-size:13px;font-weight:800;margin-top:10px">هنوز تراکنشی ثبت نشده است</h6>
                <p style="font-size:11.5px;margin-top:6px">شما تا به حال تراکنشی در کیف پول خود نداشته‌اید.</p>
            </div>
        @endif
    </div>

@endsection

@push('styles')
    {{-- استایل تکمیلی فرم‌ها با پوستهٔ مودال پنل --}}
    <style>
        .rv-ov .nx-input { height: 46px; border-radius: 13px; }
        .rv-ov .aw-form textarea.nx-input { height: auto; }
    </style>
@endpush

@push('scripts')
    {{-- ═══ مودال شارژ کیف پول (rv-ov قلاب پنل) با فرم واقعی route('front.wallet.store') ═══ --}}
    <div class="rv-ov" id="wl-charge" style="display:none" role="dialog" aria-modal="true" aria-label="شارژ کیف پول">
        <div class="rv-modal" style="width:min(520px,94vw)">
            <div class="rv-head">
                <span class="nxu-ico" style="width:38px;height:38px"><svg width="17" height="17"><use href="#i-wallet"/></svg></span>
                <div class="rv-title">شارژ کیف پول</div>
                <div class="rv-step">اعتبار فعلی: <b class="nxu-green">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                <button type="button" class="rv-x" data-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            {{-- فرم دورِ body و foot (display:contents) تا سابمیت روی همان کلون مودال انجام شود --}}
            <form class="js-wallet-charge" action="{{ route('front.wallet.store') }}" method="POST" style="display:contents">
                @csrf
                <div class="rv-body">
                    <div class="rv-label">مبلغ شارژ<span class="req">*</span></div>
                    <div class="wl-amts">
                        <button type="button" class="wl-amt" data-v="100000">۱۰۰٬۰۰۰</button>
                        <button type="button" class="wl-amt" data-v="250000">۲۵۰٬۰۰۰</button>
                        <button type="button" class="wl-amt" data-v="500000">۵۰۰٬۰۰۰</button>
                        <button type="button" class="wl-amt" data-v="1000000">۱٬۰۰۰٬۰۰۰</button>
                        <button type="button" class="wl-amt" data-v="2000000">۲٬۰۰۰٬۰۰۰</button>
                        <button type="button" class="wl-amt" data-v="5000000">۵٬۰۰۰٬۰۰۰</button>
                    </div>
                    <div class="wl-inputwrap">
                        <input class="nx-input" type="number" inputmode="numeric" name="amount" min="1000" max="500000000" placeholder="مبلغ دلخواه" required>
                        <span class="suffix">تومان</span>
                    </div>
                    <div class="rv-label mt10">انتخاب درگاه پرداخت<span class="req">*</span></div>
                    <select class="nx-input" name="gateway" required>
                        <option value="">درگاه مورد نظر خود را انتخاب کنید</option>
                        @foreach ($gateways as $gateway)
                            <option value="{{ $gateway->key }}">{{ $gateway->name }}</option>
                        @endforeach
                    </select>
                    <div class="wl-summary mt10">
                        <div class="nxu-sumrow"><span>اعتبار فعلی</span><b class="nx-num">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                        <div class="nxu-sumrow"><span>اعتبار پس از شارژ</span><b class="nxu-green">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} تومان + مبلغ شارژ</b></div>
                    </div>
                    <p class="rv-note">پرداخت امن توسط درگاه‌های معتبر شتاب؛ اعتبار بلافاصله پس از تأیید تراکنش به کیف پول اضافه می‌شود.</p>
                </div>
                <div class="rv-foot">
                    <button type="button" class="nx-btn nx-btn--ghost" data-close>انصراف</button>
                    <button type="submit" class="nx-btn nx-btn--primary" style="flex:1.7">پرداخت و شارژ کیف پول</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ مودال برداشت از کیف پول (rv-ov قلاب پنل) با فرم واقعی route('front.wallet.withdraw') ═══ --}}
    <div class="rv-ov" id="wl-withdraw" style="display:none" role="dialog" aria-modal="true" aria-label="برداشت از کیف پول">
        <div class="rv-modal" style="width:min(520px,94vw)">
            <div class="rv-head">
                <span class="nxu-ico" style="width:38px;height:38px;background:var(--magenta-dim);color:var(--magenta)"><svg width="17" height="17"><use href="#i-download"/></svg></span>
                <div class="rv-title">برداشت از کیف پول</div>
                <div class="rv-step">اعتبار: <b class="nxu-green">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                <button type="button" class="rv-x" data-close aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button>
            </div>
            <form class="js-wallet-withdraw" action="{{ route('front.wallet.withdraw') }}" method="POST" style="display:contents" data-amount="{{ $user->getWallet()->balance() }}">
                @csrf
                <div class="rv-body">
                    <div class="wl-note"><svg width="15" height="15"><use href="#i-help"/></svg> حداقل مبلغ برداشت <b>۱۰٬۰۰۰ تومان</b> است؛ وجه حداکثر تا ۲۴ ساعت کاری به حساب شما واریز می‌شود.</div>
                    <div class="rv-label mt10">مبلغ برداشت<span class="req">*</span></div>
                    <div class="wl-inputwrap wl-inputwrap--max">
                        <button type="button" class="wl-max" data-fill-max="{{ $user->getWallet()->balance() }}">برداشت کل</button>
                        <input class="nx-input" type="number" inputmode="numeric" name="amount" min="10000" max="50000000" placeholder="۰" required>
                        <span class="suffix">تومان</span>
                    </div>
                    <div class="wl-summary mt10">
                        <div class="nxu-sumrow"><span>موجودی کیف پول</span><b class="nx-num">{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                        <div class="nxu-sumrow"><span>کارمزد انتقال</span><b class="nxu-green">رایگان</b></div>
                    </div>
                </div>
                <div class="rv-foot">
                    <button type="button" class="nx-btn nx-btn--ghost" data-close>انصراف</button>
                    <button type="submit" class="nx-btn nx-btn--primary" style="flex:1.7">ثبت درخواست برداشت</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            /* چیپ‌های مبلغ شارژ — اسکوپ روی همان مودالِ باز (کلون پنل) */
            document.addEventListener('click', function (e) {
                var chip = e.target.closest('.wl-amt');
                if (!chip) return;
                var scope = chip.closest('.rv-ov') || document;
                var inp = scope.querySelector('input[name="amount"]');
                if (inp) { inp.value = chip.getAttribute('data-v'); }
            });

            /* دکمهٔ «برداشت کل» — همان مقدار data-amount فرم قدیمی */
            document.addEventListener('click', function (e) {
                var maxBtn = e.target.closest('[data-fill-max]');
                if (!maxBtn) return;
                var scope = maxBtn.closest('.rv-ov') || document;
                var inp = scope.querySelector('input[name="amount"]');
                if (inp) { inp.value = maxBtn.getAttribute('data-fill-max'); }
            });

            /* جزئیات تراکنش — همان endpoint قدیمی route('front.wallet.show') که HTML برمی‌گرداند */
            document.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-wallet-detail]');
                if (!btn) return;
                e.preventDefault();
                fetch(btn.getAttribute('data-wallet-detail'), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var ov = document.createElement('div');
                        ov.className = 'rv-ov on';
                        ov.innerHTML = '<div class="rv-modal" style="width:min(560px,94vw)">' +
                            '<div class="rv-head"><b class="rv-title">جزئیات تراکنش</b>' +
                            '<button type="button" class="rv-x" data-x aria-label="بستن"><svg width="16" height="16"><use href="#i-x"/></svg></button></div>' +
                            '<div class="rv-body">' + html + '</div></div>';
                        document.body.appendChild(ov);
                        document.documentElement.style.overflow = 'hidden';
                        function close() { ov.remove(); document.documentElement.style.overflow = ''; }
                        ov.addEventListener('click', function (ev) { if (ev.target === ov) close(); });
                        ov.querySelector('[data-x]').addEventListener('click', close);
                    });
            });
        })();
    </script>
@endpush
