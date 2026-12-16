{{-- =====================================================================
    نتیجهٔ پرداخت — مارک‌آپ قالب NEXSU (payment-success.html / payment-failed.html)
    لایهٔ مستقل چک‌اوت: carts/layout (فقط نوار لوگو + مراحل خرید، بدون هدر/فوتر سایت)
    وضعیت واقعی سفارش: paid / cancelled / ناموفق + پیام خطای درگاه
    منطق قدیمی عیناً حفظ شده (متغیرها/شرط‌ها/روت‌ها/سشن‌ها) — فقط مارک‌آپ NEXSU است.
====================================================================== --}}
@extends('front::carts.layout')

@section('ch-step', '3')

@php
    /* ---------- تشخیص وضعیت نهایی (منطق قدیمی) ---------- */
    $isSuccess = ($order->status == 'paid') || session('message') == 'ok';
    $isCancelled = ($order->status == 'cancelled');
    $txError = session('transaction-error');
    $sysError = session('error');

    if ($isSuccess) {
        $state = 'success';
        $stateTitle = 'پرداخت با موفقیت انجام شد!';
        $stateDesc = 'سفارش شما ثبت شد و در حال آماده‌سازی است. جزئیات با پیامک برایتان ارسال می‌شود.';
    } elseif ($isCancelled) {
        $state = 'cancel';
        $stateTitle = 'این سفارش لغو شده است';
        $stateDesc = 'سفارش شما به دلیل عدم پرداخت یا اتمام موجودی لغو شد.';
    } else {
        $state = 'fail';
        $stateTitle = 'پرداخت ناموفق بود';
        $stateDesc = $txError
            ? 'تراکنش تکمیل نشد: سفارش ثبت شده اما پرداخت آن انجام نشد.'
            : 'سفارش شما در سیستم ثبت شد اما پرداخت آن تکمیل نشد.';
    }

    /* ---------- نگاشت وضعیت‌ها به برچسب فارسی (کلاس‌های nx-badge قالب) ---------- */
    $shippingMap = [
        'w-pending' => ['در انتظار بررسی', 'nx-badge--amber'],
        'pending'   => ['در حال بررسی', 'nx-badge--line'],
        'waiting'   => ['منتظر ارسال', 'nx-badge--line'],
        'sent'      => ['ارسال شده', 'nx-badge--green'],
        'canceled'  => ['ارسال لغو شده', 'nx-badge--red'],
    ];

    $payStatusMap = [
        'paid'      => ['پرداخت شده', 'nx-badge--green'],
        'unpaid'    => ['پرداخت نشده', 'nx-badge--red'],
        'cancelled' => ['لغو شده', 'nx-badge--amber'],
    ];

    [$shipLabel, $shipClass] = $shippingMap[$order->shipping_status] ?? ['در انتظار بررسی', 'nx-badge--line'];
    [$payLabel, $payClass] = $payStatusMap[$order->status] ?? ['در انتظار پرداخت', 'nx-badge--line'];

    $itemsCount = $order->items->sum('quantity');
    $orderDate = jdate($order->paid_at ?: $order->created_at)->format('d F Y');
@endphp

@section('content')
    <main class="nx-pay-hero">

        {{-- پس‌زمینهٔ شبکه + هاله‌های نورانی (payment-success / payment-failed قالب) --}}
        <div class="nx-grid-bg" aria-hidden="true"></div>
        @if($state === 'success')
            <div class="nx-glow-orb nx-glow-orb--volt" style="width:520px;height:520px;top:-170px;inset-inline-start:-160px" aria-hidden="true"></div>
            <div class="nx-glow-orb nx-glow-orb--cyan" style="width:420px;height:420px;bottom:-150px;inset-inline-end:-130px" aria-hidden="true"></div>
            <div class="nx-glow-orb nx-glow-orb--magenta" style="width:300px;height:300px;top:20%;inset-inline-end:14%" aria-hidden="true"></div>
            <div class="nx-confetti" aria-hidden="true">
                <i style="top:0;inset-inline-start:8%;background:var(--volt);animation-delay:0s"></i>
                <i style="top:0;inset-inline-start:18%;background:var(--cyan);animation-delay:.7s;border-radius:50%"></i>
                <i style="top:0;inset-inline-start:30%;background:var(--magenta);animation-delay:1.4s"></i>
                <i style="top:0;inset-inline-start:44%;background:var(--volt);animation-delay:.3s;border-radius:50%"></i>
                <i style="top:0;inset-inline-start:55%;background:var(--cyan);animation-delay:2s"></i>
                <i style="top:0;inset-inline-start:66%;background:var(--magenta);animation-delay:1s;border-radius:50%"></i>
                <i style="top:0;inset-inline-start:78%;background:var(--volt);animation-delay:2.4s"></i>
                <i style="top:0;inset-inline-start:88%;background:var(--cyan);animation-delay:1.8s;border-radius:50%"></i>
                <i style="top:0;inset-inline-start:95%;background:var(--magenta);animation-delay:.5s"></i>
            </div>
        @else
            <div class="nx-glow-orb" style="width:520px;height:520px;top:-170px;inset-inline-start:-160px;background:color-mix(in srgb,var(--red) 15%,transparent)" aria-hidden="true"></div>
            <div class="nx-glow-orb" style="width:420px;height:420px;bottom:-150px;inset-inline-end:-130px;background:color-mix(in srgb,var(--magenta) 14%,transparent)" aria-hidden="true"></div>
            <div class="nx-glow-orb" style="width:260px;height:260px;top:24%;inset-inline-end:16%;background:color-mix(in srgb,var(--amber) 10%,transparent)" aria-hidden="true"></div>
        @endif

        <nav class="nx-crumbs" aria-label="مسیر صفحه" style="position:absolute;top:16px;inset-inline-start:20px;z-index:4">
            <a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span>
            <a href="{{ route('front.cart') }}">سبد خرید</a><span class="sep">/</span>
            <span>نتیجه پرداخت</span>
        </nav>

        {{-- ===== کارت وضعیت پرداخت (payment-success / payment-failed قالب) ===== --}}
        <div class="nx-auth-card nx-pay-card" role="status">
            <div class="nx-pay-ico {{ $state === 'success' ? '' : 'nx-pay-ico--bad' }}" aria-hidden="true">
                <span class="nx-pay-halo"></span>
                <svg viewBox="0 0 96 96" fill="none">
                    @if($state === 'success')
                        <circle class="ring" cx="48" cy="48" r="45" stroke="var(--green)" stroke-width="3"/>
                        <path class="mark" d="M31 50l12 12 23-25" stroke="var(--green)" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                    @else
                        <circle class="ring" cx="48" cy="48" r="45" stroke="var(--red)" stroke-width="3"/>
                        <path class="mark" d="M36 36 60 60M60 36 36 60" stroke="var(--red)" stroke-width="5.5" stroke-linecap="round"/>
                    @endif
                </svg>
            </div>

            <h1 class="nx-pay-title">{{ $stateTitle }}</h1>
            <p class="nx-pay-sub">{{ $stateDesc }}</p>

            {{-- خطای درگاه / خطای سیستم / هشدار وضعیت ناموفق / دلیل لغو (منطق قدیمی) --}}
            @if($txError)
                <div class="nx-pay-reason">
                    <i><svg width="17" height="17"><use href="#i-x"/></svg></i>
                    <div>
                        <b>پیام درگاه پرداخت</b>
                        <span>{{ $txError }}</span>
                    </div>
                </div>
            @elseif($sysError)
                <div class="nx-pay-reason">
                    <i><svg width="17" height="17"><use href="#i-x"/></svg></i>
                    <div>
                        <b>خطا</b>
                        <span>{{ $sysError }}</span>
                    </div>
                </div>
            @elseif($state === 'fail')
                <div class="nx-pay-reason">
                    <i><svg width="17" height="17"><use href="#i-clock"/></svg></i>
                    <div>
                        <b>مهلت پرداخت سفارش</b>
                        <span>برای جلوگیری از لغو سیستمی سفارش، تا {{ nexus_fa_num(24) }} ساعت آینده پرداخت را انجام دهید. چنانچه طی این فرایند مبلغی از حساب شما کسر شده است، طی {{ nexus_fa_num(72) }} ساعت آینده به حساب شما بازخواهد گشت.</span>
                    </div>
                </div>
            @elseif($state === 'cancel' && $order->failed_reason)
                <div class="nx-pay-reason">
                    <i><svg width="17" height="17"><use href="#i-help"/></svg></i>
                    <div>
                        <b>دلیل لغو</b>
                        <span>{{ $order->failed_reason }}</span>
                    </div>
                </div>
            @endif

            {{-- مبلغ سفارش/پرداخت --}}
            @if($state === 'success')
                <div class="nx-pay-amount">
                    <b class="nx-num">{{ nexus_fa_num(number_format($order->price)) }}</b>
                    <small>تومان</small>
                </div>
            @else
                <div class="nx-pay-amount-row">
                    <span>مبلغ سفارش</span>
                    <b class="nx-num">{{ nexus_fa_num(number_format($order->price)) }}</b>
                    <small>تومان</small>
                </div>
            @endif

            {{-- کد سفارش --}}
            <div class="nx-pay-order">
                <svg width="15" height="15"><use href="#i-package"/></svg>
                کد سفارش: <b class="nx-num">{{ nexus_fa_num($order->id) }}</b>
            </div>

            {{-- رسید سفارش (دیتای واقعی سفارش) --}}
            <div class="nx-facts">
                <div class="nx-fact">
                    <span><svg width="14" height="14"><use href="#i-user"/></svg> نام تحویل‌گیرنده</span>
                    <b>{{ $order->name }}</b>
                </div>
                <div class="nx-fact">
                    <span><svg width="14" height="14"><use href="#i-phone"/></svg> شماره تماس</span>
                    <b dir="ltr">{{ nexus_fa_num($order->mobile) }}</b>
                </div>
                <div class="nx-fact">
                    <span><svg width="14" height="14"><use href="#i-basket"/></svg> تعداد اقلام</span>
                    <b class="nx-num">{{ nexus_fa_num($itemsCount) }} عدد</b>
                </div>
                <div class="nx-fact">
                    <span><svg width="14" height="14"><use href="#i-clock"/></svg> تاریخ سفارش</span>
                    <b class="nx-num">{{ nexus_fa_num($orderDate) }}</b>
                </div>
                <div class="nx-fact">
                    <span><svg width="14" height="14"><use href="#i-wallet"/></svg> وضعیت پرداخت</span>
                    <b class="{{ $payClass === 'nx-badge--green' ? 'is-ok' : ($payClass === 'nx-badge--red' ? 'is-bad' : '') }}">{{ $payLabel }}</b>
                </div>
                @if(trim((string) $order->address) !== '')
                    <div class="nx-fact" style="grid-column:1/-1">
                        <span><svg width="14" height="14"><use href="#i-pin"/></svg> آدرس تحویل</span>
                        <b style="text-align:end">{{ $order->address }}</b>
                    </div>
                @endif
            </div>

            {{-- دکمه‌های عملیات — روت‌های قدیمی سفارش‌ها --}}
            <div class="nx-pay-actions">
                @if($state === 'fail')
                    {{-- مسیر رسمی تلاش مجدد پرداخت — مانند user/orders/show با پارامتر gateway
                         (متد pay() مقدار gateway را required اعتبارسنجی می‌کند) --}}
                    <a href="{{ route('front.orders.pay', ['order' => $order]) }}?gateway={{ $order->gatewayRelation ? $order->gatewayRelation->key : 'wallet' }}" class="nx-btn nx-btn--bad">
                        <svg width="16" height="16"><use href="#i-refresh"/></svg> تلاش مجدد برای پرداخت
                    </a>
                    <a href="{{ route('front.orders.show', $order) }}" class="nx-btn nx-btn--outline">
                        <svg width="16" height="16"><use href="#i-eye"/></svg> مشاهده سفارش
                    </a>
                    <a href="{{ route('front.cart') }}" class="nx-btn nx-btn--ghost">بازگشت به سبد خرید</a>
                @else
                    <a href="{{ route('front.orders.show', $order) }}" class="nx-btn nx-btn--primary nx-btn--glow">
                        <svg width="16" height="16"><use href="#i-truck"/></svg> پیگیری سفارش
                    </a>
                    <a href="{{ route('front.index') }}" class="nx-btn nx-btn--ghost">بازگشت به فروشگاه</a>
                @endif
            </div>

            <p class="nx-pay-note"><svg width="14" height="14"><use href="#i-lock"/></svg> وضعیت لحظه‌ای سفارش را می‌توانید در بخش «سفارش‌های من» دنبال کنید.</p>
        </div>

        {{-- ===== اقلام سفارش (دیتای واقعی) ===== --}}
        @if($order->items->count())
            <div class="nx-card nx-card-pad nxc-items-card">
                <b class="nxc-items-title"><svg width="16" height="16"><use href="#i-package"/></svg> اقلام سفارش</b>
                <div style="margin-top:8px">
                    @foreach($order->items as $item)
                        <div class="nxc-item-row">
                            <span>
                                <svg width="14" height="14"><use href="#i-{{ ($item->product_type ?? 'physical') === 'download' ? 'download' : 'package' }}"/></svg>
                                {{ $item->title }}
                            </span>
                            <span class="nx-num">{{ nexus_fa_num($item->quantity) }} عدد • {{ nexus_fa_num(number_format($item->price * $item->quantity)) }} تومان</span>
                        </div>
                    @endforeach
                    <div class="nxc-item-row">
                        <span>وضعیت ارسال</span>
                        <span class="nx-badge {{ $shipClass }}">{{ $shipLabel }}</span>
                    </div>
                </div>
            </div>
        @endif

    </main>
@endsection
