@extends('front::user.layouts.master')

@section('pf-title', 'پرداخت‌ها و کیف پول')

@section('panel')

    {{-- کیف پول — مارک‌آپ profile-wallet.html قالب ویترین + فرم‌های واقعی شارژ/برداشت --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-wallet"/></svg></span>
        <div>
            <h2>پرداخت‌ها و کیف پول</h2>
            <p>اعتبار، شارژ، برداشت و تاریخچه کامل تراکنش‌های شما</p>
        </div>
    </div>

    @if(session('message') == 'ok')
        <div class="qa-box a mb12"><svg class="ic"><use href="#i-checkc"/></svg><span><b>افزایش موجودی با موفقیت انجام شد.</b></span></div>
    @elseif(session('transaction-error'))
        <div class="qa-box mb12" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span><b>{{ session('transaction-error') }}</b></span></div>
    @endif

    <div class="pf-balance">
        <div class="bk">اعتبار فعلی کیف پول</div>
        <div class="bv">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} <small>تومان</small></div>
        <div class="bbtns">
            <button type="button" class="btn" data-open-wl="wl-charge"><svg class="ic ic16"><use href="#i-plus"/></svg> شارژ کیف پول</button>
            <button type="button" class="btn {{ $user->getWallet()->balance() > 0 ? '' : 'disabled' }}" data-open-wl="wl-withdraw"><svg class="ic ic16"><use href="#i-banknote"/></svg> برداشت به حساب</button>
        </div>
    </div>

    <div class="card r18 p16 mt16">
        <div class="row between mb12 wrap-f">
            <div class="fs13 fw9">تاریخچه تراکنش‌ها</div>
            {{-- فیلتر تراکنش‌ها — data-txf قالب (رفتار در profile.js) --}}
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
                        <span class="tico soft-violet"><svg class="ic ic18"><use href="#i-banknote"/></svg></span>
                    @elseif ($is_deposit)
                        <span class="tico soft-green"><svg class="ic ic18"><use href="#i-plus"/></svg></span>
                    @else
                        <span class="tico soft-red"><svg class="ic ic18"><use href="#i-cart"/></svg></span>
                    @endif
                    <div>
                        <b>
                            @if($history->withdraw)
                                برداشت وجه
                            @elseif ($is_deposit)
                                افزایش اعتبار
                            @else
                                کاهش اعتبار
                            @endif
                        </b>
                        <div class="tdate">{{ vitrin_fa_num(jdate($history->created_at)) }}</div>
                    </div>
                    <span class="tval {{ $is_deposit ? 'plus' : 'minus' }}">
                        {{ $is_deposit ? '+' : '−' }}{{ vitrin_fa_num(number_format($history->amount)) }} تومان
                    </span>
                    <a class="btn btn-ghost btn-sm" href="#" data-wallet-detail="{{ route('front.wallet.show', ['wallet' => $history]) }}" onclick="return false;">جزئیات</a>
                </div>
            @endforeach

            @include('front::partials.vitrin-pagination', ['paginator' => $histories])
        @else
            <div class="ot-empty">
                <svg class="ic"><use href="#i-wallet"/></svg>
                <h6 class="fs13 fw9" style="margin-top:10px">هنوز تراکنشی ثبت نشده است</h6>
                <p class="fs11 fw7" style="margin-top:6px">شما تا به حال تراکنشی در کیف پول خود نداشته‌اید.</p>
            </div>
        @endif
    </div>

@endsection

@push('styles')
    {{-- استایل تکمیلی فرم‌ها با مارک‌آپ مودال قالب --}}
    <style>
        .rv-ov .inp { height: 46px; border-radius: 13px; }
        .rv-ov .aw-form textarea.inp { height: auto; }
    </style>
@endpush

@push('scripts')
    {{-- ═══ مودال شارژ کیف پول (rv-ov قالب) با فرم واقعی route('front.wallet.store') ═══ --}}
    <div class="rv-ov" id="wl-charge" style="display:none" role="dialog" aria-modal="true" aria-label="شارژ کیف پول">
        <div class="rv-modal" style="width:min(520px,94vw)">
            <div class="rv-head">
                <span class="wl-ico soft-green"><svg class="ic ic20"><use href="#i-wallet"/></svg></span>
                <div class="rv-title">شارژ کیف پول</div>
                <div class="rv-step">اعتبار فعلی: <b class="green">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                <button type="button" class="rv-x" data-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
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
                        <input class="inp wfull" type="number" inputmode="numeric" name="amount" min="1000" max="500000000" placeholder="مبلغ دلخواه" required>
                        <span class="suffix">تومان</span>
                    </div>
                    <div class="rv-label mt10">انتخاب درگاه پرداخت<span class="req">*</span></div>
                    <select class="inp wfull" name="gateway" required>
                        <option value="">درگاه مورد نظر خود را انتخاب کنید</option>
                        @foreach ($gateways as $gateway)
                            <option value="{{ $gateway->key }}">{{ $gateway->name }}</option>
                        @endforeach
                    </select>
                    <div class="wl-summary mt10">
                        <div class="od-sumrow"><span>اعتبار فعلی</span><b>{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                        <div class="od-sumrow"><span>اعتبار پس از شارژ</span><b class="green">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} تومان + مبلغ شارژ</b></div>
                    </div>
                    <p class="rv-note">پرداخت امن توسط درگاه‌های معتبر شتاب؛ اعتبار بلافاصله پس از تأیید تراکنش به کیف پول اضافه می‌شود.</p>
                </div>
                <div class="rv-foot">
                    <button type="button" class="btn btn-ghost" data-close>انصراف</button>
                    <button type="submit" class="btn btn-red" style="flex:1.7">پرداخت و شارژ کیف پول</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ مودال برداشت از کیف پول (rv-ov قالب) با فرم واقعی route('front.wallet.withdraw') ═══ --}}
    <div class="rv-ov" id="wl-withdraw" style="display:none" role="dialog" aria-modal="true" aria-label="برداشت از کیف پول">
        <div class="rv-modal" style="width:min(520px,94vw)">
            <div class="rv-head">
                <span class="wl-ico soft-violet"><svg class="ic ic20"><use href="#i-banknote"/></svg></span>
                <div class="rv-title">برداشت از کیف پول</div>
                <div class="rv-step">اعتبار: <b class="green">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                <button type="button" class="rv-x" data-close aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button>
            </div>
            <form class="js-wallet-withdraw" action="{{ route('front.wallet.withdraw') }}" method="POST" style="display:contents" data-amount="{{ $user->getWallet()->balance() }}">
                @csrf
                <div class="rv-body">
                    <div class="wl-note"><svg class="ic ic16"><use href="#i-info"/></svg> حداقل مبلغ برداشت <b>۱۰٬۰۰۰ تومان</b> است؛ وجه حداکثر تا ۲۴ ساعت کاری به حساب شما واریز می‌شود.</div>
                    <div class="rv-label mt10">مبلغ برداشت<span class="req">*</span></div>
                    <div class="wl-inputwrap">
                        <button type="button" class="wl-max" data-fill-max="{{ $user->getWallet()->balance() }}">برداشت کل</button>
                        <input class="inp wfull" type="number" inputmode="numeric" name="amount" min="10000" max="50000000" placeholder="۰" required>
                        <span class="suffix">تومان</span>
                    </div>
                    <div class="wl-summary mt10">
                        <div class="od-sumrow"><span>موجودی کیف پول</span><b>{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }} تومان</b></div>
                        <div class="od-sumrow"><span>کارمزد انتقال</span><b class="green">رایگان</b></div>
                    </div>
                </div>
                <div class="rv-foot">
                    <button type="button" class="btn btn-ghost" data-close>انصراف</button>
                    <button type="submit" class="btn btn-red" style="flex:1.7">ثبت درخواست برداشت</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            'use strict';

            /* چیپ‌های مبلغ شارژ — اسکوپ روی همان مودالِ باز (کلون قالب) */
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
                            '<button type="button" class="rv-x" data-x aria-label="بستن"><svg class="ic ic16"><use href="#i-x"/></svg></button></div>' +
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
