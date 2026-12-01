{{-- =====================================================================
    نتیجهٔ پرداخت — مارک‌آپ قالب ویترین (payment-success.html / payment-failed.html)
    لایهٔ مستقل چک‌اوت: carts/layout (فقط نوار لوگو + مراحل خرید، بدون هدر/فوتر سایت)
    وضعیت واقعی سفارش: paid / cancelled / ناموفق + پیام خطای درگاه
    منطق قدیمی عیناً حفظ شده (متغیرها/شرط‌ها/روت‌ها/سشن‌ها) — فقط مارک‌آپ VITRIN است.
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

    /* ---------- نگاشت وضعیت‌ها به برچسب فارسی (کلاس‌های badge قالب ویترین) ---------- */
    $shippingMap = [
        'w-pending' => ['در انتظار بررسی', 'b-soft-gold'],
        'pending'   => ['در حال بررسی', 'b-soft-ink'],
        'waiting'   => ['منتظر ارسال', 'b-soft-ink'],
        'sent'      => ['ارسال شده', 'b-soft-green'],
        'canceled'  => ['ارسال لغو شده', 'b-red'],
    ];

    $payStatusMap = [
        'paid'      => ['پرداخت شده', 'b-green'],
        'unpaid'    => ['پرداخت نشده', 'b-red'],
        'cancelled' => ['لغو شده', 'b-soft-gold'],
    ];

    [$shipLabel, $shipClass] = $shippingMap[$order->shipping_status] ?? ['در انتظار بررسی', 'b-soft-ink'];
    [$payLabel, $payClass] = $payStatusMap[$order->status] ?? ['در انتظار پرداخت', 'b-soft-ink'];

    $itemsCount = $order->items->sum('quantity');
    $orderDate = jdate($order->paid_at ?: $order->created_at)->format('d F Y');
@endphp

@section('content')
    <div class="wrap">
        <nav class="crumb" aria-label="مسیر صفحه">
            <a href="{{ route('front.index') }}">خانه</a><span class="sep">/</span>
            <a href="{{ route('front.cart') }}">سبد خرید</a><span class="sep">/</span>
            <span class="here">نتیجه پرداخت</span>
        </nav>
    </div>

    <section class="sec">
        <div class="wrap">
            <div class="pay-wrap">

                {{-- ===== کارت وضعیت پرداخت (payment-success / payment-failed قالب) ===== --}}
                <div class="pay-card {{ $state === 'success' ? 'ok' : 'fail' }}" role="status">
                    <div class="pay-mark"><span class="ring"></span><svg class="ic main-ic" style="width:44px;height:44px"><use href="#i-{{ $state === 'success' ? 'checkc' : 'x' }}"/></svg></div>
                    <h1 class="pay-title">{{ $stateTitle }}</h1>
                    <p class="pay-sub">{{ $stateDesc }}</p>

                    {{-- خطای درگاه / خطای سیستم / هشدار وضعیت ناموفق / دلیل لغو (منطق قدیمی) --}}
                    @if($txError)
                        <div class="pay-failbox"><svg class="ic ic16 shrink0"><use href="#i-info"/></svg><span><b>پیام درگاه پرداخت:</b> {{ $txError }}</span></div>
                    @elseif($sysError)
                        <div class="pay-failbox"><svg class="ic ic16 shrink0"><use href="#i-info"/></svg><span><b>خطا:</b> {{ $sysError }}</span></div>
                    @elseif($state === 'fail')
                        <div class="pay-failbox"><svg class="ic ic16 shrink0"><use href="#i-clock"/></svg><span>برای جلوگیری از لغو سیستمی سفارش، تا <b>{{ vitrin_fa_num(24) }} ساعت</b> آینده پرداخت را انجام دهید. چنانچه طی این فرایند مبلغی از حساب شما کسر شده است، طی <b>{{ vitrin_fa_num(72) }} ساعت</b> آینده به حساب شما بازخواهد گشت.</span></div>
                    @elseif($state === 'cancel' && $order->failed_reason)
                        <div class="pay-failbox"><svg class="ic ic16 shrink0"><use href="#i-info"/></svg><span><b>دلیل لغو:</b> {{ $order->failed_reason }}</span></div>
                    @endif

                    {{-- رسید سفارش (دیتای واقعی سفارش) --}}
                    <div class="pay-rows">
                        <div class="pay-row"><span class="k">شماره سفارش</span><span class="v"><svg class="ic ic16"><use href="#i-package"/></svg> {{ vitrin_fa_num($order->id) }}</span></div>
                        <div class="pay-row"><span class="k">نام تحویل‌گیرنده</span><span class="v">{{ $order->name }}</span></div>
                        <div class="pay-row"><span class="k">شماره تماس</span><span class="v ltr">{{ vitrin_fa_num($order->mobile) }}</span></div>
                        <div class="pay-row"><span class="k">تعداد اقلام</span><span class="v">{{ vitrin_fa_num($itemsCount) }} عدد</span></div>
                        <div class="pay-row"><span class="k">تاریخ سفارش</span><span class="v"><svg class="ic ic16"><use href="#i-calendar"/></svg> {{ vitrin_fa_num($orderDate) }}</span></div>
                        <div class="pay-row"><span class="k">وضعیت پرداخت</span>
                            <span class="v {{ $payClass === 'b-green' ? 'ok' : ($payClass === 'b-red' ? 'bad' : '') }}">
                                {{ $payLabel }}
                            </span>
                        </div>
                        @if(trim((string) $order->address) !== '')
                            <div class="pay-row"><span class="k">آدرس تحویل</span><span class="v" style="text-align:end">{{ $order->address }}</span></div>
                        @endif
                        <div class="pay-row"><span class="k">{{ $isSuccess ? 'مبلغ پرداخت‌شده' : 'مبلغ سفارش' }}</span>
                            <span class="v {{ $isSuccess ? 'ok' : '' }}">{{ vitrin_fa_num(number_format($order->price)) }} تومان</span>
                        </div>
                    </div>

                    {{-- دکمه‌های عملیات — روت‌های قدیمی سفارش‌ها --}}
                    <div class="pay-actions">
                        @if($state === 'fail')
                            {{-- مسیر رسمی تلاش مجدد پرداخت — مانند user/orders/show با پارامتر gateway
                                 (متد pay() مقدار gateway را required اعتبارسنجی می‌کند) --}}
                            <a href="{{ route('front.orders.pay', ['order' => $order]) }}?gateway={{ $order->gatewayRelation ? $order->gatewayRelation->key : 'wallet' }}" class="btn btn-red">
                                <svg class="ic ic16"><use href="#i-refresh"/></svg> تلاش مجدد برای پرداخت
                            </a>
                            <a href="{{ route('front.orders.show', $order) }}" class="btn btn-ghost">
                                <svg class="ic ic16"><use href="#i-eye"/></svg> مشاهده سفارش
                            </a>
                            <a href="{{ route('front.cart') }}" class="btn btn-ghost">بازگشت به سبد خرید</a>
                        @else
                            <a href="{{ route('front.orders.show', $order) }}" class="btn btn-red">
                                <svg class="ic ic16"><use href="#i-truck"/></svg> پیگیری سفارش
                            </a>
                            <a href="{{ route('front.index') }}" class="btn btn-ghost">بازگشت به فروشگاه</a>
                        @endif
                    </div>
                </div>

                {{-- ===== اقلام سفارش (دیتای واقعی) ===== --}}
                @if($order->items->count())
                    <div class="pay-card {{ $state === 'success' ? 'ok' : 'fail' }} mt16">
                        <div class="row g8 fs13 fw9 mb10"><svg class="ic ic16 red"><use href="#i-package"/></svg> اقلام سفارش</div>
                        <div class="pay-rows" style="margin-top:0">
                            @foreach($order->items as $item)
                                <div class="pay-row">
                                    <span class="k clamp1 grow">
                                        <svg class="ic ic14"><use href="#i-{{ ($item->product_type ?? 'physical') === 'download' ? 'download' : 'package' }}"/></svg>
                                        {{ $item->title }}
                                    </span>
                                    <span class="v">{{ vitrin_fa_num($item->quantity) }} عدد • {{ vitrin_fa_num(number_format($item->price * $item->quantity)) }} تومان</span>
                                </div>
                            @endforeach
                            <div class="pay-row">
                                <span class="k">وضعیت ارسال</span>
                                <span class="badge {{ $shipClass }}">{{ $shipLabel }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <p class="fs11 sub tc mt16 row g6" style="justify-content:center">
                    <svg class="ic ic14 green"><use href="#i-shield"/></svg>
                    وضعیت لحظه‌ای سفارش را می‌توانید در بخش «سفارش‌های من» دنبال کنید.
                </p>

            </div>
        </div>
    </section>
@endsection
