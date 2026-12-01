@extends('front::user.layouts.master')

@section('pf-title', 'سفارش‌های من')

@section('panel')

    {{-- سفارش‌های من — مارک‌آپ profile-orders.html قالب ویترین + منطق فیلتر وضعیت قدیمی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-package"/></svg></span>
        <div>
            <h2>سفارش‌های من</h2>
            <p>همه سفارش‌های شما با تفکیک وضعیت — تکمیل‌شده، در انتظار پرداخت، مرجوع‌شده و لغوشده</p>
        </div>
        <a href="{{ route('front.products.index') }}" class="btn btn-red btn-sm ms-auto"><svg class="ic ic14"><use href="#i-plus"/></svg> خرید جدید</a>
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

    {{-- تب‌های وضعیت — ناوبری واقعی با ?status= (کلاس‌های pf-tabs قالب) --}}
    <div class="pf-tabs" role="tablist" aria-label="وضعیت سفارش‌ها">
        <button @if($vitStatusParam === 'all') class="on" @endif data-url="?status=all"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            همه @if($allCount > 0)<span class="tc">{{ vitrin_fa_num($allCount) }}</span>@endif
        </button>
        <button @if($vitStatusParam === 'paid') class="on" @endif data-url="?status=paid"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            تکمیل شده @if($paidCount > 0)<span class="tc">{{ vitrin_fa_num($paidCount) }}</span>@endif
        </button>
        <button @if($vitStatusParam === 'unpaid') class="on" @endif data-url="?status=unpaid"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            در انتظار پرداخت @if($unpaidCount > 0)<span class="tc">{{ vitrin_fa_num($unpaidCount) }}</span>@endif
        </button>
        @if(class_exists(\App\Models\ReturnRequest::class))
            <button @if($vitStatusParam === 'returned') class="on" @endif data-url="?status=returned"
                    onclick="if(this.dataset.url)window.location.href=this.dataset.url">
                مرجوع شده @if($returnedCount > 0)<span class="tc">{{ vitrin_fa_num($returnedCount) }}</span>@endif
            </button>
        @endif
        <button @if($vitStatusParam === 'cancelled') class="on" @endif data-url="?status=cancelled"
                onclick="if(this.dataset.url)window.location.href=this.dataset.url">
            لغو شده @if($cancelledCount > 0)<span class="tc">{{ vitrin_fa_num($cancelledCount) }}</span>@endif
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

            <article class="ord-card @if($hasReturn) is-return @elseif($order->status != 'paid' && $order->status != 'unpaid') is-cancel @endif">
                <header class="ord-head">
                    <span class="ord-kebab"><svg class="ic" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="12" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="19" cy="12" r="1.7"/></svg></span>
                    <div class="ord-hmain">
                        <div class="ord-title">
                            @if($hasReturn)
                                مرجوعی ثبت شده
                            @elseif($order->status == 'paid')
                                تحویل شده / پرداخت شده
                            @elseif($order->status == 'unpaid')
                                در انتظار پرداخت
                            @else
                                سفارش لغو شد
                            @endif
                        </div>
                        <div class="ord-meta">
                            <span>{{ vitrin_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</span><i></i>
                            <span>کد سفارش: <b>{{ vitrin_fa_num($order->id) }}</b></span><i></i>
                            <span>مبلغ: <b>{{ vitrin_fa_num(number_format($order->price)) }}</b> تومان</span>
                            @if($order->totalDiscount() != 0)
                                <i></i><span>تخفیف: <b>{{ vitrin_fa_num(number_format($order->totalDiscount())) }}</b> تومان</span>
                            @endif
                        </div>
                    </div>
                    <a class="ord-go" href="{{ route('front.orders.show', ['order' => $order]) }}" aria-label="جزئیات سفارش {{ $order->id }}"><svg class="ic ic16"><use href="#i-chevl"/></svg></a>
                </header>
                <div class="ord-body">
                    <div class="ord-shiprow">
                        <span class="ord-parcel">{{ vitrin_fa_num($totalProducts) }} کالا</span>
                        <span class="ord-shiptype">
                            @if($isInstallment)
                                <svg class="ic ic16"><use href="#i-coins"/></svg> اقساطی
                            @elseif($isCredit)
                                <svg class="ic ic16"><use href="#i-card"/></svg> اعتباری
                            @elseif ($order->walletHistory)
                                <svg class="ic ic16"><use href="#i-wallet"/></svg> کیف پول
                            @else
                                <svg class="ic ic16"><use href="#i-card"/></svg> اینترنتی
                            @endif
                        </span>
                        <span class="ord-state">
                            <span class="s1">
                                @if($hasReturn)
                                    <svg class="ic ic16"><use href="#i-refresh"/></svg> در حال بازگشت
                                @elseif($order->status == 'paid')
                                    <svg class="ic ic16"><use href="#i-checkc"/></svg> پرداخت شده
                                @elseif($order->status == 'unpaid')
                                    <svg class="ic ic16"><use href="#i-clock"/></svg> پرداخت نشده
                                @else
                                    <svg class="ic ic16"><use href="#i-x"/></svg> لغو شده
                                @endif
                            </span>
                            <span class="s2">
                                @if($hasReturn)
                                    برای پیگیری به جزئیات سفارش مراجعه کنید
                                @elseif($order->status == 'unpaid')
                                    تا ۱ ساعت پس از ثبت، پرداخت انجام شود
                                @else
                                    ثبت‌شده در {{ vitrin_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}
                                @endif
                            </span>
                        </span>
                    </div>
                    <div class="ord-progress"><i style="width: @if($hasReturn)45% @elseif($order->status == 'paid')100% @else15% @endif"></i></div>
                    <div class="ord-imgs">
                        @foreach($orderProducts as $item)
                            @if($item->product && $item->product->image)
                                <img src="{{ asset($item->product->image) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            @else
                                <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            @endif
                        @endforeach
                        @if($remainingProducts > 0)
                            <img src="{{ asset('/no-image-product.svg') }}" alt="و {{ vitrin_fa_num($remainingProducts) }} کالای دیگر" style="display:grid;place-items:center;color:var(--sub);font-weight:900" title="و {{ vitrin_fa_num($remainingProducts) }} کالای دیگر">
                        @endif
                    </div>
                    <div class="ord-footrow">
                        <span class="ord-eta">
                            @if($order->status == 'unpaid')
                                وجه این سفارش پرداخت نشده است — همین حالا پرداخت کنید
                            @elseif($order->status == 'paid')
                                پرداخت با موفقیت انجام شد
                            @else
                                این سفارش لغو شده است
                            @endif
                        </span>
                        <span class="ord-actions">
                            @if($order->status == 'unpaid')
                                <a class="btn btn-red btn-sm" href="{{ route('front.orders.pay', ['order' => $order]) }}"><svg class="ic ic14"><use href="#i-card"/></svg> پرداخت</a>
                            @endif
                            <a class="btn btn-ghost btn-sm" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg class="ic ic14"><use href="#i-eye"/></svg> جزئیات</a>
                        </span>
                    </div>
                </div>
            </article>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $orders])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-package"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هیچ سفارشی یافت نشد</h6>
            <p class="fs11 fw7" style="margin-top:6px">شما هنوز سفارشی ثبت نکرده‌اید یا در این وضعیت سفارشی ندارید.</p>
            <a href="{{ route('front.products.index') }}" class="btn btn-red btn-sm mt10">شروع خرید</a>
        </div>
    @endif

@endsection
