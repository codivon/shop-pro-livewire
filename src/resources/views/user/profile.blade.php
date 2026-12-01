@extends('front::user.layouts.master')

@section('pf-mode', 'data-pf-hub')

@section('panel')

    {{-- داشبورد پروفایل — مارک‌آپ profile.html قالب ویترین --}}
    <div class="pf-stats">
        <a href="{{ route('front.orders.index') }}" class="pf-stat" style="text-decoration:none;color:inherit">
            <span class="ico soft-violet"><svg class="ic ic22"><use href="#i-package"/></svg></span>
            <div><div class="v">{{ vitrin_fa_num($user->orders()->count()) }}</div><div class="k">سفارش ثبت‌شده</div></div>
        </a>
        <a href="{{ route('front.wallet.index') }}" class="pf-stat" style="text-decoration:none;color:inherit">
            <span class="ico soft-green"><svg class="ic ic22"><use href="#i-wallet"/></svg></span>
            <div><div class="v">{{ vitrin_fa_num(number_format($user->getWallet()->balance())) }}</div><div class="k">اعتبار کیف پول (تومان)</div></div>
        </a>
        <a href="{{ route('front.favorites.index') }}" class="pf-stat" style="text-decoration:none;color:inherit">
            <span class="ico soft-red"><svg class="ic ic22"><use href="#i-heart"/></svg></span>
            <div><div class="v">{{ vitrin_fa_num($user->favorites()->count()) }}</div><div class="k">علاقه‌مندی</div></div>
        </a>
        <a href="{{ route('front.comments.index') }}" class="pf-stat" style="text-decoration:none;color:inherit">
            <span class="ico soft-gold"><svg class="ic ic22"><use href="#i-chat"/></svg></span>
            <div><div class="v">{{ vitrin_fa_num($user->reviews()->count()) }}</div><div class="k">دیدگاه ثبت‌شده</div></div>
        </a>
    </div>

    {{-- دسترسی سریع --}}
    <b class="fs14 fw9 mb10" style="display:block">دسترسی سریع</b>
    <div class="pf-shortcuts mb16">
        <a href="{{ route('front.orders.index') }}"><span class="sic soft-red"><svg class="ic ic20"><use href="#i-package"/></svg></span> سفارش‌های من</a>
        <a href="{{ route('front.wallet.index') }}"><span class="sic soft-green"><svg class="ic ic20"><use href="#i-wallet"/></svg></span> کیف پول</a>
        <a href="{{ route('front.addresses.index') }}"><span class="sic soft-violet"><svg class="ic ic20"><use href="#i-pin"/></svg></span> آدرس‌های من</a>
        <a href="{{ route('front.favorites.index') }}"><span class="sic soft-pink"><svg class="ic ic20"><use href="#i-heart"/></svg></span> علاقه‌مندی‌ها</a>
        <a href="{{ route('front.comments.index') }}"><span class="sic soft-gold"><svg class="ic ic20"><use href="#i-chat"/></svg></span> دیدگاه‌ها و پرسش‌ها</a>
        <a href="{{ route('front.tickets.index') }}"><span class="sic soft-teal"><svg class="ic ic20"><use href="#i-headset"/></svg></span> تیکت‌ها</a>
        <a href="{{ route('front.user.profile.edit') }}"><span class="sic soft-ink"><svg class="ic ic20"><use href="#i-user"/></svg></span> اطلاعات حساب</a>
        <a href="{{ route('front.messages.index') }}"><span class="sic soft-orange"><svg class="ic ic20"><use href="#i-bell"/></svg></span> پیام‌ها و اطلاعیه‌ها</a>
    </div>

    {{-- آخرین سفارش‌ها — همان دیتای قدیمی ($last_orders) --}}
    <div class="row between mb12">
        <b class="fs14 fw9">آخرین سفارش‌ها</b>
        @if(count($last_orders))
            <a class="btn btn-ghost btn-sm" href="{{ route('front.orders.index') }}">مشاهده همه <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
        @endif
    </div>

    @if(count($last_orders))
        @foreach ($last_orders as $order)
            @php
                $vitLastHasReturn = false;
                if (class_exists(\App\Models\ReturnRequest::class)) {
                    $vitLastHasReturn = \App\Models\ReturnRequest::where('order_id', $order->id)
                        ->whereNotIn('status', ['cancelled'])->exists();
                }
                $vitLastCount = $order->items->count();
            @endphp
            <div class="pf-order">
                <div class="pf-order-head">
                    <span class="oid">سفارش {{ vitrin_fa_num($order->id) }}</span>
                    <span class="odate"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ vitrin_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</span>
                    <span class="pf-ostatus @if($order->status == 'paid') ok @elseif($order->status == 'unpaid') transit @else proc @endif">
                        @if($vitLastHasReturn)
                            <svg class="ic ic12"><use href="#i-refresh"/></svg> مرجوعی
                        @elseif($order->status == 'paid')
                            <svg class="ic ic12"><use href="#i-checkc"/></svg> پرداخت شده
                        @elseif($order->status == 'unpaid')
                            <svg class="ic ic12"><use href="#i-clock"/></svg> پرداخت نشده
                        @else
                            <svg class="ic ic12"><use href="#i-x"/></svg> لغو شده
                        @endif
                    </span>
                </div>
                <div class="pf-order-body">
                    <div class="pf-oimgs">
                        @foreach($order->items->take(4) as $vitItem)
                            @if($vitItem->product)
                                <img src="{{ $vitItem->product->image ? asset($vitItem->product->image) : asset('/no-image-product.svg') }}" alt="{{ $vitItem->title }}" loading="lazy" decoding="async">
                            @endif
                        @endforeach
                    </div>
                    <div class="pf-oinfo">
                        <b>{{ vitrin_fa_num($vitLastCount) }} کالا</b> • مبلغ: {{ vitrin_fa_num(number_format($order->price)) }} تومان
                        @if($order->totalDiscount() != 0)
                            <br>تخفیف: <b class="green">{{ vitrin_fa_num(number_format($order->totalDiscount())) }} تومان</b>
                        @endif
                    </div>
                    <div class="pf-oactions">
                        @if($order->status == 'unpaid')
                            <a class="btn btn-ghost btn-sm" href="{{ route('front.orders.pay', ['order' => $order]) }}"><svg class="ic ic14"><use href="#i-card"/></svg> پرداخت</a>
                        @endif
                        <a class="btn btn-red btn-sm" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg class="ic ic14"><use href="#i-eye"/></svg> مشاهده سفارش</a>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-package"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هنوز سفارشی ثبت نکرده‌اید</h6>
            <p class="fs11 fw7" style="margin-top:6px">با اولین خرید شما، سفارش‌هایتان اینجا نمایش داده می‌شوند.</p>
            <a href="{{ route('front.products.index') }}" class="btn btn-red btn-sm mt10">شروع خرید</a>
        </div>
    @endif

    {{-- لیست علاقه‌مندی‌ها — همان دیتای قدیمی --}}
    <div class="row between mb12 mt16">
        <b class="fs14 fw9">لیست علاقه‌مندی‌ها</b>
        @if ($user->favorites()->count())
            <a class="btn btn-ghost btn-sm" href="{{ route('front.favorites.index') }}">مشاهده و ویرایش <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
        @endif
    </div>
    @if ($user->favorites()->count())
        <div class="pf-fav-grid">
            @foreach ($user->favorites()->latest()->take(3)->get() as $vitFavorite)
                @include('front::partials.product-card', ['product' => $vitFavorite->product])
            @endforeach
        </div>
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-heart"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">لیست علاقه‌مندی خالی است</h6>
            <p class="fs11 fw7" style="margin-top:6px">با زدن آیکون قلب روی محصولات، آن‌ها را اینجا ذخیره کنید.</p>
        </div>
    @endif

@endsection

@section('panel-bottom')
    {{-- بنرهای چهارتایی + محصولات ویژه — همان بخش پایینی قدیمی داشبورد --}}
    <div class="wrap mt16">
        @if($widgets)
            @include('front::widgets.middle-banners-4',['widget'=>$widgets])
        @endif

        @if($special_products->count())
            <div class="row between mb12 mt16">
                <b class="fs14 fw9">محصولات ویژه</b>
            </div>
            <div class="grid gc5 pgrid">
                @foreach ($special_products as $vitSpecialProduct)
                    @include('front::partials.product-card', ['product' => $vitSpecialProduct])
                @endforeach
            </div>
        @endif
    </div>
@endsection
