@extends('front::user.layouts.master')

@section('pf-mode', 'data-pf-hub')

@section('panel')

    {{-- داشبورد پروفایل — زبان profile.html قالب NEXSU --}}
    <div class="nx-qstats">
        <a href="{{ route('front.orders.index') }}" class="nx-card nx-card--hover nx-qstat">
            <span class="nx-qstat-ico" style="background:var(--cyan-dim);color:var(--cyan)"><svg width="19" height="19"><use href="#i-package"/></svg></span>
            <span class="nx-qstat-body"><span>سفارش ثبت‌شده</span><b>{{ nexus_fa_num($user->orders()->count()) }}</b></span>
            <svg class="nx-qstat-arrow" width="15" height="15"><use href="#i-arrowl"/></svg>
        </a>
        <a href="{{ route('front.wallet.index') }}" class="nx-card nx-card--hover nx-qstat">
            <span class="nx-qstat-ico" style="background:var(--volt-dim);color:var(--volt)"><svg width="19" height="19"><use href="#i-wallet"/></svg></span>
            <span class="nx-qstat-body"><span>اعتبار کیف پول</span><b>{{ nexus_fa_num(number_format($user->getWallet()->balance())) }} <small>تومان</small></b></span>
            <svg class="nx-qstat-arrow" width="15" height="15"><use href="#i-arrowl"/></svg>
        </a>
        <a href="{{ route('front.favorites.index') }}" class="nx-card nx-card--hover nx-qstat">
            <span class="nx-qstat-ico" style="background:var(--magenta-dim);color:var(--magenta)"><svg width="19" height="19"><use href="#i-heart"/></svg></span>
            <span class="nx-qstat-body"><span>علاقه‌مندی</span><b>{{ nexus_fa_num($user->favorites()->count()) }}</b></span>
            <svg class="nx-qstat-arrow" width="15" height="15"><use href="#i-arrowl"/></svg>
        </a>
        <a href="{{ route('front.comments.index') }}" class="nx-card nx-card--hover nx-qstat">
            <span class="nx-qstat-ico" style="background:var(--amber-dim);color:var(--amber)"><svg width="19" height="19"><use href="#i-chat"/></svg></span>
            <span class="nx-qstat-body"><span>دیدگاه ثبت‌شده</span><b>{{ nexus_fa_num($user->reviews()->count()) }}</b></span>
            <svg class="nx-qstat-arrow" width="15" height="15"><use href="#i-arrowl"/></svg>
        </a>
    </div>

    {{-- دسترسی سریع --}}
    <h2 class="nx-dash-h">دسترسی سریع</h2>
    <div class="nx-shortcuts">
        <a href="{{ route('front.orders.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--cyan-dim);color:var(--cyan)"><svg width="18" height="18"><use href="#i-package"/></svg></span>
            <span class="nx-shortcut-txt"><b>سفارش‌های من</b><span>پیگیری خریدها</span></span>
        </a>
        <a href="{{ route('front.wallet.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--volt-dim);color:var(--volt)"><svg width="18" height="18"><use href="#i-wallet"/></svg></span>
            <span class="nx-shortcut-txt"><b>کیف پول</b><span>شارژ و برداشت</span></span>
        </a>
        <a href="{{ route('front.addresses.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--magenta-dim);color:var(--magenta)"><svg width="18" height="18"><use href="#i-pin"/></svg></span>
            <span class="nx-shortcut-txt"><b>آدرس‌های من</b><span>نشانی‌های ارسال</span></span>
        </a>
        <a href="{{ route('front.favorites.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--magenta-dim);color:var(--magenta)"><svg width="18" height="18"><use href="#i-heart"/></svg></span>
            <span class="nx-shortcut-txt"><b>علاقه‌مندی‌ها</b><span>لیست نشان‌شده‌ها</span></span>
        </a>
        <a href="{{ route('front.comments.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--amber-dim);color:var(--amber)"><svg width="18" height="18"><use href="#i-chat"/></svg></span>
            <span class="nx-shortcut-txt"><b>دیدگاه‌ها و پرسش‌ها</b><span>نظرات ثبت‌شده</span></span>
        </a>
        <a href="{{ route('front.tickets.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--cyan-dim);color:var(--cyan)"><svg width="18" height="18"><use href="#i-headset"/></svg></span>
            <span class="nx-shortcut-txt"><b>تیکت‌ها</b><span>پشتیبانی</span></span>
        </a>
        <a href="{{ route('front.user.profile.edit') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--volt-dim);color:var(--volt)"><svg width="18" height="18"><use href="#i-user"/></svg></span>
            <span class="nx-shortcut-txt"><b>اطلاعات حساب</b><span>مشخصات شخصی</span></span>
        </a>
        <a href="{{ route('front.messages.index') }}" class="nx-card nx-card--hover nx-shortcut">
            <span class="nx-shortcut-ico" style="background:var(--amber-dim);color:var(--amber)"><svg width="18" height="18"><use href="#i-bell"/></svg></span>
            <span class="nx-shortcut-txt"><b>پیام‌ها و اطلاعیه‌ها</b><span>اعلان‌های فروشگاه</span></span>
        </a>
    </div>

    {{-- آخرین سفارش‌ها — همان دیتای قدیمی ($last_orders) --}}
    <div class="nx-sec-mini mt24">
        <h2>آخرین سفارش‌ها</h2>
        @if(count($last_orders))
            <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.orders.index') }}">مشاهده همه <svg width="14" height="14"><use href="#i-chevl"/></svg></a>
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
            <div class="nxu-order">
                <div class="nxu-order-head">
                    <span class="oid">سفارش {{ nexus_fa_num($order->id) }}</span>
                    <span class="odate"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ nexus_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</span>
                    @if($vitLastHasReturn)
                        <span class="nx-status nx-status--wait" style="margin-inline-start:auto"><i></i> مرجوعی</span>
                    @elseif($order->status == 'paid')
                        <span class="nx-status nx-status--done" style="margin-inline-start:auto"><i></i> پرداخت شده</span>
                    @elseif($order->status == 'unpaid')
                        <span class="nx-status nx-status--process" style="margin-inline-start:auto"><i></i> پرداخت نشده</span>
                    @else
                        <span class="nx-status nx-status--cancel" style="margin-inline-start:auto"><i></i> لغو شده</span>
                    @endif
                </div>
                <div class="nxu-order-body">
                    <div class="oimgs">
                        @foreach($order->items->take(4) as $vitItem)
                            @if($vitItem->product)
                                <img src="{{ $vitItem->product->image ? asset($vitItem->product->image) : asset('/no-image-product.svg') }}" alt="{{ $vitItem->title }}" loading="lazy" decoding="async">
                            @endif
                        @endforeach
                    </div>
                    <div class="oinfo">
                        <b>{{ nexus_fa_num($vitLastCount) }} کالا</b> • مبلغ: <b class="nx-num">{{ nexus_fa_num(number_format($order->price)) }} تومان</b>
                        @if($order->totalDiscount() != 0)
                            <br>تخفیف: <b class="nxu-green">{{ nexus_fa_num(number_format($order->totalDiscount())) }} تومان</b>
                        @endif
                    </div>
                    <div class="nxu-order-actions">
                        @if($order->status == 'unpaid')
                            <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.orders.pay', ['order' => $order]) }}"><svg width="14" height="14"><use href="#i-card"/></svg> پرداخت</a>
                        @endif
                        <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.orders.show', ['order' => $order]) }}"><svg width="14" height="14"><use href="#i-eye"/></svg> مشاهده سفارش</a>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-package"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هنوز سفارشی ثبت نکرده‌اید</h6>
            <p style="font-size:11.5px;margin-top:6px">با اولین خرید شما، سفارش‌هایتان اینجا نمایش داده می‌شوند.</p>
            <a href="{{ route('front.products.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">شروع خرید</a>
        </div>
    @endif

    {{-- لیست علاقه‌مندی‌ها — همان دیتای قدیمی --}}
    <div class="nx-sec-mini mt24">
        <h2>لیست علاقه‌مندی‌ها</h2>
        @if ($user->favorites()->count())
            <a class="nx-btn nx-btn--ghost nx-btn--sm" href="{{ route('front.favorites.index') }}">مشاهده و ویرایش <svg width="14" height="14"><use href="#i-chevl"/></svg></a>
        @endif
    </div>
    @if ($user->favorites()->count())
        <div class="nx-fav-grid">
            @foreach ($user->favorites()->latest()->take(3)->get() as $vitFavorite)
                @include('front::partials.product-card', ['product' => $vitFavorite->product])
            @endforeach
        </div>
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-heart"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">لیست علاقه‌مندی خالی است</h6>
            <p style="font-size:11.5px;margin-top:6px">با زدن آیکون قلب روی محصولات، آن‌ها را اینجا ذخیره کنید.</p>
        </div>
    @endif

@endsection

@section('panel-bottom')
    {{-- بنرهای چهارتایی + محصولات ویژه — همان بخش پایینی قدیمی داشبورد --}}
    <div class="nx-container mt24">
        @if($widgets)
            @include('front::widgets.w04-two-banners',['widget'=>$widgets])
        @endif

        @if($special_products->count())
            <div class="nx-sec-mini mt24">
                <h2>محصولات ویژه</h2>
            </div>
            <div class="nxu-grid5">
                @foreach ($special_products as $vitSpecialProduct)
                    @include('front::partials.product-card', ['product' => $vitSpecialProduct])
                @endforeach
            </div>
        @endif
    </div>
@endsection
