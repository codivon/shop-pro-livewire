@extends('front::user.layouts.master')

@section('pf-title', 'سفارش‌های من')

@section('panel')

    {{-- سفارش‌های من — زبان profile-orders.html قالب NEXSU + منطق فیلتر وضعیت قدیمی
         قلاب .pf-tabs (nx-profile.css) عیناً حفظ شده --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-package"/></svg></span> سفارش‌های من</h1>
            <p class="nx-page-sub">همه سفارش‌های شما با تفکیک وضعیت — تکمیل‌شده، در انتظار پرداخت، مرجوع‌شده و لغوشده</p>
        </div>
        <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm"><svg width="14" height="14"><use href="#i-plus"/></svg> خرید جدید</a>
    </div>

    @php
        /* ---------- شمارنده‌های وضعیت — همان منطق قدیمی ---------- */
        $allCount = auth('web')->user()->orders()->count();
        $paidCount = auth('web')->user()->orders()->where('status', 'paid')->count();
        $unpaidCount = auth('web')->user()->orders()->where('status', 'unpaid')->count();
        $cancelledCount = auth('web')->user()->orders()->whereIn('status', ['cancelled', 'failed'])->count();
        $returnedCount = 0;
        if (class_exists(\App\Models\ReturnRequest::class)) {
            $returnedCount = \App\Models\ReturnRequest::where('user_id', auth('web')->id())
                ->whereNotIn('status', ['cancelled'])
                ->distinct('order_id')
                ->count('order_id');
        }

        /* ---------- کوئری فیلترشده — همان منطق قدیمی ---------- */
        $query = auth('web')->user()->orders()->latest();
        if (request('status') === 'paid') {
            $query->where('status', 'paid');
        } elseif (request('status') === 'unpaid') {
            $query->where('status', 'unpaid');
        } elseif (request('status') === 'cancelled') {
            $query->whereIn('status', ['cancelled', 'failed']);
        } elseif (request('status') === 'returned' && class_exists(\App\Models\ReturnRequest::class)) {
            $returnedOrderIds = \App\Models\ReturnRequest::where('user_id', auth('web')->id())
                ->whereNotIn('status', ['cancelled'])
                ->pluck('order_id')
                ->unique()
                ->toArray();
            $query->whereIn('id', $returnedOrderIds);
        }
        $orders = $query->paginate(10)->appends(request()->query());

        $vitStatusParam = request('status', 'all');
    @endphp

    {{-- تب‌های وضعیت — ناوبری واقعی با ?status= (قلاب pf-tabs قالب) --}}
    <div class="pf-tabs" role="tablist" aria-label="وضعیت سفارش‌ها">
        <button @if($vitStatusParam === 'all') class="on" @endif data-url="?status=all"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            همه @if($allCount > 0)<span class="tc">{{ nexus_fa_num($allCount) }}</span>@endif
        </button>
        <button @if($vitStatusParam === 'paid') class="on" @endif data-url="?status=paid"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            تکمیل شده @if($paidCount > 0)<span class="tc">{{ nexus_fa_num($paidCount) }}</span>@endif
        </button>
        <button @if($vitStatusParam === 'unpaid') class="on" @endif data-url="?status=unpaid"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            در انتظار پرداخت @if($unpaidCount > 0)<span class="tc">{{ nexus_fa_num($unpaidCount) }}</span>@endif
        </button>
        @if(class_exists(\App\Models\ReturnRequest::class))
            <button @if($vitStatusParam === 'returned') class="on" @endif data-url="?status=returned"
                    onclick="if(this.dataset.url)window.location.href=this.dataset.url">
                مرجوع شده @if($returnedCount > 0)<span class="tc">{{ nexus_fa_num($returnedCount) }}</span>@endif
            </button>
        @endif
        <button @if($vitStatusParam === 'cancelled') class="on" @endif data-url="?status=cancelled"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            لغو شده @if($cancelledCount > 0)<span class="tc">{{ nexus_fa_num($cancelledCount) }}</span>@endif
        </button>
    </div>

    @if($orders->count())
        @foreach ($orders as $order)

            @php
                // بررسی نوع پرداخت : پکیج ادغامی CreditPay (پرداخت قسطی و اعتباری) جایگزین پکیج قدیمی اقساطی شد
                $isInstallment = false;
                $isCredit = false;
                if (function_exists('module_is_active') && module_is_active('CreditPay')) {
                    $isInstallment = \Modules\CreditPay\Models\InstallmentPlan::where('order_id', $order->id)->exists();
                    $isCredit = \Modules\CreditPay\Models\CreditOrder::where('order_id', $order->id)->exists();
                }

                // بررسی مرجوعی
                $hasReturn = false;
                if (class_exists(\App\Models\ReturnRequest::class)) {
                    $hasReturn = \App\Models\ReturnRequest::where('order_id', $order->id)
                        ->whereNotIn('status', ['cancelled'])
                        ->exists();
                }

                $orderProducts = $order->items->take(4);
                $totalProducts = $order->items->count();
                $remainingProducts = max(0, $totalProducts - 4);
            @endphp

            <article class="nx-order-card mb16 @if($hasReturn) is-return @elseif($order->status != 'paid' && $order->status != 'unpaid') is-cancel @endif">
                <div class="nx-order-head">
                    <span class="nx-order-no" dir="ltr">سفارش {{ nexus_fa_num($order->id) }}</span>
                    <span class="text-muted" style="font-size:11px">{{ nexus_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</span>
                    <span class="text-muted" style="font-size:11.5px">مبلغ: <b class="nx-num nx-order-total">{{ nexus_fa_num(number_format($order->price)) }} تومان</b></span>
                    @if($order->totalDiscount() != 0)
                        <span class="text-muted" style="font-size:11.5px">تخفیف: <b class="nxu-green nx-num">{{ nexus_fa_num(number_format($order->totalDiscount())) }}</b> تومان</span>
                    @endif
                    @if($hasReturn)
                        <span class="nx-status nx-status--wait"><i></i> مرجوعی</span>
                    @elseif($order->status == 'paid')
                        <span class="nx-status nx-status--done"><i></i> پرداخت شده</span>
                    @elseif($order->status == 'unpaid')
                        <span class="nx-status nx-status--process"><i></i> پرداخت نشده</span>
                    @else
                        <span class="nx-status nx-status--cancel"><i></i> لغو شده</span>
                    @endif
                </div>
                <div class="nx-order-body">
                    <div class="flex aic jbc g8" style="flex-wrap:wrap">
                        <span style="font-size:12px;font-weight:800">{{ nexus_fa_num($totalProducts) }} کالا</span>
                        <span class="nx-status nx-status--wait chip-sm">
                            @if($isInstallment)
                                <svg width="13" height="13"><use href="#i-percent"/></svg> اقساطی
                            @elseif($isCredit)
                                <svg width="13" height="13"><use href="#i-card"/></svg> اعتباری
                            @elseif ($order->walletHistory)
                                <svg width="13" height="13"><use href="#i-wallet"/></svg> کیف پول
                            @else
                                <svg width="13" height="13"><use href="#i-card"/></svg> اینترنتی
                            @endif
                        </span>
                    </div>
                    <div class="nxu-order-progress">
                        <div class="nx-progress"><i style="width: @if($hasReturn)45% @elseif($order->status == 'paid')100% @else15% @endif"></i></div>
                    </div>
                    <div class="nxu-order-imgs">
                        @foreach($orderProducts as $item)
                            @if($item->product && $item->product->image)
                                <img src="{{ asset($item->product->image) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            @else
                                <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            @endif
                        @endforeach
                        @if($remainingProducts > 0)
                            <span class="more" title="و {{ nexus_fa_num($remainingProducts) }} کالای دیگر">+{{ nexus_fa_num($remainingProducts) }}</span>
                        @endif
                    </div>
                </div>
                <div class="nx-order-foot">
                    <span class="nxu-order-eta">
                        @if($order->status == 'unpaid')
                            وجه این سفارش پرداخت نشده است — همین حالا پرداخت کنید
                        @elseif($order->status == 'paid')
                            پرداخت با موفقیت انجام شد
                        @else
                            این سفارش لغو شده است
                        @endif
                    </span>
                    <span class="flex g8" style="flex-wrap:wrap;margin-inline-start:auto">
                        @if($order->status == 'unpaid')
                            <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.orders.pay', ['order' => $order]) }}"><svg width="14" height="14"><use href="#i-card"/></svg> پرداخت</a>
                        @endif
                        <a class="nx-btn nx-btn--outline nx-btn--sm" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg width="14" height="14"><use href="#i-eye"/></svg> جزئیات</a>
                    </span>
                </div>
            </article>
        @endforeach

        @include('front::partials.nexus-pagination', ['paginator' => $orders])
    @else
        <div class="nx-empty nx-card mt16">
            <svg><use href="#i-package"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هیچ سفارشی یافت نشد</h6>
            <p style="font-size:11.5px;margin-top:6px">شما هنوز سفارشی ثبت نکرده‌اید یا در این وضعیت سفارشی ندارید.</p>
            <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">شروع خرید</a>
        </div>
    @endif

@endsection
