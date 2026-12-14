@extends('front::user.layouts.master')

@section('pf-title', 'جزئیات سفارش')

@section('panel')

    @php
        // گروه‌بندی آیتم‌های سفارش بر اساس فروشنده — همان منطق قدیمی
        $sellerGroups = [];
        $totalPrice = 0;
        $totalShippingCost = 0;
        $totalDiscount = 0;
        $downloadGroup = [];
        foreach ($order->items as $item) {

             if ($item->product && $item->product->isDownload()) {
            $downloadGroup[] = $item;
            continue;
            }

            $sellerId = $item->seller_id;
            $groupId = $sellerId ? 'seller_' . $sellerId : 'store';

            if (!isset($sellerGroups[$groupId])) {
                $seller = $sellerId ? \App\Models\Seller::find($sellerId) : null;
                $sellerGroups[$groupId] = [
                    'seller_id' => $sellerId,
                    'seller_name' => $seller ? ($seller->seller_info->business_name ?? $seller->name) : 'فروشگاه',
                    /* فاز ۲۹۲ — فالبک لوگو: اگر فروشنده لوگو نداشت null برمی‌گردد
                       تا آیکون پیش‌فرض (#i-store) رندر شود؛ قبلاً asset('') روی
                       فروشندهٔ بی‌لوگو آدرس سایت را می‌داد و تصویر شکسته می‌افتاد */
                    'seller_logo' => ($seller && $seller->seller_info && filled($seller->seller_info->logo)) ? asset($seller->seller_info->logo) : null,
                    'items' => [],
                    'subtotal' => 0,
                    'shipping_cost' => 0,
                    'discount' => 0,
                    'total' => 0,
                    'shipping_status' => $item->shipping_status,
                    'tracking_code' => $item->tracking_code ?? null,
                    'carrier_name' => $item->carrier ? $item->carrier->title : null,
                    'delivery_date' => $item->delivery_date ?? null,
                    'cancel_reason' => $item->cancel_reason ?? null,
                    'refunded' => $item->refunded ?? false
                ];
            }

            $itemTotalPrice = $item->real_price * $item->quantity;
            $itemDiscount = ($item->real_price - $item->price) * $item->quantity;

            $sellerGroups[$groupId]['items'][] = $item;
            $sellerGroups[$groupId]['subtotal'] += $itemTotalPrice;
            $sellerGroups[$groupId]['discount'] += $itemDiscount;
            $sellerGroups[$groupId]['total'] += $itemTotalPrice;
            $sellerGroups[$groupId]['shipping_cost'] = $item->shipping_cost ?? 0;

            $totalPrice += $itemTotalPrice;
            $totalDiscount += $itemDiscount;
            $totalShippingCost += $item->shipping_cost ?? 0;
        }

         // اگر محصولات دانلودی وجود دارند، آنها را به عنوان یک گروه جداگانه اضافه کن
        if (!empty($downloadGroup)) {
            $sellerGroups['download'] = [
                'seller_id' => null,
                'seller_name' => 'محصولات دانلودی',
                'seller_logo' => null,
                'items' => $downloadGroup,
                'subtotal' => 0,
                'shipping_cost' => 0,
                'discount' => 0,
                'total' => 0,
                'shipping_status' => 'delivered',
                'tracking_code' => null,
                'carrier_name' => 'دانلودی',
                'delivery_date' => null,
                'cancel_reason' => null,
                'refunded' => false,
                'is_download_group' => true
            ];

            foreach ($downloadGroup as $item) {
                $itemTotalPrice = $item->real_price * $item->quantity;
                $itemDiscount = ($item->real_price - $item->price) * $item->quantity;

                $sellerGroups['download']['subtotal'] += $itemTotalPrice;
                $sellerGroups['download']['discount'] += $itemDiscount;
                $sellerGroups['download']['total'] += $itemTotalPrice;

                $totalPrice += $itemTotalPrice;
                $totalDiscount += $itemDiscount;
            }
        }

        $finalPayable = $totalPrice - $totalDiscount + $totalShippingCost;
        $hasPhysicalProduct = $order->hasPhysicalProduct();
        $NoDownload = [];
        foreach ($order->items as $item) {
            if ($item->product && $item->product->isDownload() && $item->get_price && $item->get_price->isDownloadable()) {
                // قابل دانلود است
            } else {
                $NoDownload[] = $item->id;
            }
        }

        // ========== بررسی اقساطی : پکیج ادغامی CreditPay (پرداخت قسطی و اعتباری) جایگزین پکیج قدیمی اقساطی شد ==========
        $installmentPlan = null;
        if (function_exists('module_is_active') && module_is_active('CreditPay')) {
            $installmentPlan = \Modules\CreditPay\Models\InstallmentPlan::where('order_id', $order->id)->first();
        }
        $isInstallment = (bool) $installmentPlan;
        $displayPayable = $isInstallment ? $installmentPlan->down_payment : $finalPayable;

        // ========== برچسب‌های وضعیت مرجوعی ==========
        $returnStatusLabels = [
            'pending'   => ['label' => 'در حال بررسی مرجوعی', 'color' => '#f59e0b', 'bg' => '#fffbeb', 'icon' => 'i-clock', 'badge' => 'b-soft-gold'],
            'approved'  => ['label' => 'تایید اولیه مرجوعی', 'color' => '#3b82f6', 'bg' => '#dbeafe', 'icon' => 'i-checkc', 'badge' => 'b-soft-teal'],
            'received'  => ['label' => 'محصول دریافت شد', 'color' => '#8b5cf6', 'bg' => '#ede9fe', 'icon' => 'i-package', 'badge' => 'b-soft-violet'],
            'completed' => ['label' => 'مرجوع شد', 'color' => '#10b981', 'bg' => '#d1fae5', 'icon' => 'i-checkc', 'badge' => 'b-soft-green'],
            'rejected'  => ['label' => 'مرجوعی رد شد', 'color' => '#ef4444', 'bg' => '#fee2e2', 'icon' => 'i-x', 'badge' => 'b-soft-red'],
            'cancelled' => ['label' => 'مرجوعی لغو شد', 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-minus', 'badge' => 'b-soft-ink'],
        ];

        /* نگاشت وضعیت مرسوله به کلاس‌های odstat قالب */
        $statusSteps = [
            'w-pending' => ['label' => 'در انتظار بررسی', 'step' => 1, 'odstat' => 'proc', 'icon' => 'i-clock'],
            'pending' => ['label' => 'در حال بررسی', 'step' => 2, 'odstat' => 'proc', 'icon' => 'i-clock'],
            'processing' => ['label' => 'در حال پردازش', 'step' => 3, 'odstat' => 'proc', 'icon' => 'i-zap'],
            'waiting' => ['label' => 'منتظر ارسال', 'step' => 4, 'odstat' => 'packed', 'icon' => 'i-package'],
            'sent' => ['label' => 'ارسال شد', 'step' => 5, 'odstat' => 'transit', 'icon' => 'i-truck'],
            'post-sent' => ['label' => 'تحویل به پست', 'step' => 6, 'odstat' => 'posted', 'icon' => 'i-package'],
            'delivered' => ['label' => 'تحویل داده شد', 'step' => 7, 'odstat' => 'ok', 'icon' => 'i-checkc'],
            'canceled' => ['label' => 'لغو شد', 'step' => 0, 'odstat' => '', 'icon' => 'i-x']
        ];
    @endphp

    {{-- هدر سفارش — od-hero قالب profile-order-detail.html --}}
    <div class="od-hero">
        <div class="od-hero-top">
            <span class="od-hero-ic">
                @if($order->status == 'paid')<svg class="ic ic20"><use href="#i-truck"/></svg>
                @elseif($order->status == 'unpaid')<svg class="ic ic20"><use href="#i-clock"/></svg>
                @else<svg class="ic ic20"><use href="#i-x"/></svg>@endif
            </span>
            <div class="od-hero-t">
                <h2>
                    @if($order->status == 'paid')
                        سفارش شما پرداخت و در حال آماده‌سازی است
                    @elseif($order->status == 'unpaid')
                        این سفارش هنوز پرداخت نشده است
                    @else
                        این سفارش لغو شده است
                    @endif
                </h2>
                <p>
                    <span>ثبت: {{ vitrin_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}</span>
                    <span>
                        وضعیت:
                        @if($order->status == 'paid') پرداخت شده @elseif($order->status == 'unpaid') در انتظار پرداخت @else لغو شده @endif
                    </span>
                </p>
            </div>
            <div class="od-hero-chips">
                <span class="od-chip"><svg class="ic ic16"><use href="#i-package"/></svg> کد: {{ vitrin_fa_num($order->id) }}</span>
                <span class="od-chip"><svg class="ic ic16"><use href="#i-coins"/></svg> مبلغ: {{ vitrin_fa_num(number_format($order->price)) }} تومان</span>
            </div>
        </div>
    </div>

    {{-- پیام‌های سرور — همان session های قدیمی --}}
    @if(session('message') == 'ok')
        <div class="qa-box a mt14"><svg class="ic"><use href="#i-checkc"/></svg><span>سفارش شما با شماره سفارش <b>{{ vitrin_fa_num($order->id) }}</b> با موفقیت در سیستم ثبت شد.</span></div>
    @elseif(session('transaction-error'))
        <div class="qa-box q mt14"><svg class="ic"><use href="#i-info"/></svg><span>
            <b>سفارش با شماره {{ vitrin_fa_num($order->id) }} ثبت شد اما پرداخت ناموفق بود.</b>
            برای جلوگیری از لغو سیستمی سفارش، تا ۱ ساعت پس از ثبت سفارش پرداخت را انجام دهید.
            چنانچه طی این فرایند مبلغی از حساب شما کسر شده است، طی ۷۲ ساعت آینده به حساب شما باز خواهد گشت.
            @if($order->status == 'unpaid')
                <a href="{{ route('front.orders.pay', ['order' => $order]) . '?gateway=' . ($order->gatewayRelation ? $order->gatewayRelation->key : 'wallet') }}" class="btn btn-red btn-sm mt8">پرداخت سفارش</a>
            @endif
        </span></div>
    @elseif(session('error'))
        <div class="qa-box mt14" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span><b>{{ session('error') }}</b></span></div>
    @endif

    @if(session('success'))
        <div class="qa-box a mt14"><svg class="ic"><use href="#i-checkc"/></svg><span><b>{{ session('success') }}</b></span></div>
    @endif

    <div class="od-grid">
        <div class="od-main">

            {{-- ========== مرسوله‌ها به تفکیک فروشنده — همان حلقهٔ قدیمی ========== --}}
            @foreach($sellerGroups as $groupId => $group)

                @php
                    $isDownloadGroup = $group['is_download_group'] ?? false;
                    $currentStatus = $group['shipping_status'];
                    $currentStep = $statusSteps[$currentStatus]['step'] ?? 1;
                    $maxStep = 7;
                    $progressPercent = ($currentStep / $maxStep) * 100;
                    $isCanceled = ($currentStatus == 'canceled');
                    $vitOdst = $statusSteps[$currentStatus] ?? null;
                @endphp

                <section class="od-ship">
                    <header class="od-ship-head">
                        <span class="od-parcel">مرسوله {{ vitrin_fa_num($loop->iteration) }} از {{ vitrin_fa_num(count($sellerGroups)) }}</span>
                        <span class="od-shiptag @if($isDownloadGroup) express @else normal @endif">
                            <svg class="ic ic16"><use href="#i-truck"/></svg> {{ $group['carrier_name'] ?: 'ارسال فروشگاه' }}
                        </span>
                        @if($order->status == 'paid' && $vitOdst && !$isCanceled)
                            <span class="badge ms-auto @if($isCanceled) b-soft-ink @else b-soft-orange @endif">{{ $vitOdst['label'] }}</span>
                        @elseif($isCanceled)
                            <span class="badge b-soft-red ms-auto">لغو شد</span>
                        @endif
                    </header>

                    <div class="od-store">
                        <span class="sico">
                            @if($group['seller_logo'])
                                <img src="{{ $group['seller_logo'] }}" alt="{{ $group['seller_name'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:inherit" loading="lazy" decoding="async">
                            @else
                                <svg class="ic ic16"><use href="#i-store"/></svg>
                            @endif
                        </span>
                        فروشنده: <b>{{ $group['seller_name'] }}</b>
                        @if($group['tracking_code'])
                            <span class="od-track">کد رهگیری: {{ vitrin_fa_num($group['tracking_code']) }} <button type="button" data-copy-code="{{ $group['tracking_code'] }}" aria-label="کپی کد رهگیری"><svg class="ic ic14"><use href="#i-link"/></svg></button></span>
                        @endif
                    </div>

                    {{-- اطلاعات ارسال مرسوله — همان فیلدهای قدیمی --}}
                    <div class="row g10 mt10 wrap-f fs11 fw7 sub">
                        <span class="od-track">هزینه ارسال: <b style="color:var(--ink)">@if($group['shipping_cost'] > 0){{ vitrin_fa_num(number_format($group['shipping_cost'])) }} تومان@elseرایگان@endif</b></span>
                        @if($group['delivery_date'])
                            @php
                                $deliveryDate = null;
                                if($group['delivery_date']) {
                                    try {
                                        $deliveryDate = jdate($group['delivery_date'])->format('%d %B %Y');
                                    } catch(Exception $e) {
                                        $deliveryDate = $group['delivery_date'];
                                    }
                                }
                            @endphp
                            <span class="od-track"><svg class="ic ic14"><use href="#i-calendar"/></svg> تحویل: {{ vitrin_fa_num($deliveryDate) }}</span>
                        @endif
                        <span class="od-track">جمع مرسوله: <b style="color:var(--ink)">{{ vitrin_fa_num(number_format($group['total'] + $group['shipping_cost'] - $group['discount'])) }} تومان</b></span>
                    </div>

                    @if($group['discount'] > 0)
                        <div class="row g10 mt8 fs11 fw7"><span class="green">تخفیف این مرسوله: −{{ vitrin_fa_num(number_format($group['discount'])) }} تومان</span></div>
                    @endif

                    @if($group['cancel_reason'])
                        <div class="qa-box mt10" style="background:var(--gold-soft)"><svg class="ic"><use href="#i-info"/></svg><span><b>دلیل لغو:</b> {{ $group['cancel_reason'] }}</span></div>
                    @endif

                    @if($group['refunded'])
                        <div class="qa-box a mt10"><svg class="ic"><use href="#i-checkc"/></svg><span>وجه این سفارش به کیف پول شما برگشت داده شده است.</span></div>
                    @endif

                    {{-- لیست محصولات مرسوله — همان حلقهٔ آیتم‌های قدیمی --}}
                    @foreach($group['items'] as $item)

                        @php
                            $itemReturnStatus = $item->return_status ?? 'none';
                            $itemReturnInfo = $returnStatusLabels[$itemReturnStatus] ?? null;
                            $canRequestReturn = ($order->status == 'paid'
                                && $item->shipping_status == 'delivered'
                                && $itemReturnStatus === 'none'
                                && class_exists(\App\Models\ReturnRequest::class)
                                && \App\Models\ReturnRequest::isWithinReturnPeriod($item->id));
                        @endphp

                        <div class="od-prod" style="@if($itemReturnInfo) background:{{ $itemReturnInfo['bg'] }};border-radius:14px;padding:13px 12px;@endif">
                            @if($item->product)
                                <a href="{{ route('front.products.show', $item->product) }}" aria-label="{{ $item->title }}">
                                    <img src="{{ $item->product->image ? asset($item->product->image) : '/no-image-product.svg' }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                                </a>
                            @else
                                <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item->title }}">
                            @endif
                            <div class="od-pinfo">
                                <a class="od-pname" href="{{ $item->product ? route('front.products.show', $item->product) : '#' }}">{{ $item->title }}
                                    @if($item->product && $item->product->isPreOrder())
                                        {{-- نشان پیش‌فروش در سفارش مشتری --}}
                                        <span class="badge b-soft-teal">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                    @endif
                                </a>
                                <div class="od-pmeta">
                                    @if($item->attributes)
                                        @php
                                            $attributes = json_decode($item->attributes, true);

                                            // استخراج رنگ از آرایه — همان منطق قدیمی
                                            $colorAttributes = [];
                                            $otherAttributes = [];

                                            foreach ($attributes as $groupName => $groupAttributes) {
                                                if ($groupName == 'رنگ') {
                                                    $colorAttributes = [$groupName => $groupAttributes];
                                                } else {
                                                    $otherAttributes[$groupName] = $groupAttributes;
                                                }
                                            }

                                            // ترکیب نهایی: رنگ اول، سپس بقیه
                                            $sortedAttributes = array_merge($colorAttributes, $otherAttributes);
                                        @endphp

                                        @foreach($sortedAttributes as $groupName => $groupAttributes)
                                            @foreach($groupAttributes as $attribute)
                                                @if($groupName == 'رنگ')
                                                    <span class="badge b-soft-ink"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background-color:{{ $attribute['value'] }};"></span> {{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @elseif($groupName == 'گارانتی')
                                                    <span class="badge b-soft-green">{{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @elseif($groupName == 'سایز')
                                                    <span class="badge b-soft-ink">{{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @else
                                                    <span class="badge b-soft-ink">{{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    @endif
                                    <span class="fs10 fw8 sub">{{ vitrin_fa_num($item->quantity) }} عدد</span>
                                </div>
                            </div>
                            <div class="od-pside">
                                <span class="od-pprice">{{ vitrin_fa_num(number_format($item->price * $item->quantity)) }} <small>تومان</small>@if($item->discount > 0)<s>{{ vitrin_fa_num(number_format($item->real_price)) }}</s>@endif</span>
                                @if($item->discount > 0)
                                    <span class="fs10 fw8 green">تخفیف {{ vitrin_fa_num($item->discount) }}٪</span>
                                @endif
                                @if($vitOdst && !$isDownloadGroup)
                                    <span class="odstat @if($isCanceled) @else {{ $vitOdst['odstat'] }} @endif"><svg class="ic ic16"><use href="#i-{{ $vitOdst['icon'] }}"/></svg> {{ $vitOdst['label'] }}</span>
                                @endif
                            </div>

                            {{-- ===== کارت مرجوعی (مشابه دیجی‌کالا) — همان منطق قدیمی ===== --}}
                            @if(class_exists(\App\Models\ReturnRequest::class))
                                <div style="flex:1 1 100%">
                                    @if($itemReturnStatus === 'none' && $canRequestReturn)
                                        {{-- محصول قابل مرجوعی است --}}
                                        <div class="row between g10 wrap-f" style="border:1px solid var(--green-soft);border-radius:14px;padding:10px 14px;margin-top:10px">
                                            <span class="row g8 fs11 fw8">
                                                <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-check"/></svg> قابل بازگشت توسط مشتری</span>
                                                <span class="sub">مهلت مرجوعی: {{ vitrin_fa_num(option('return_days_limit',7)) }} روز پس از تحویل</span>
                                            </span>
                                            <a href="{{ route('front.returns.create', ['order' => $order, 'orderItem' => $item]) }}" class="btn btn-ghost btn-sm"><svg class="ic ic14"><use href="#i-refresh"/></svg> درخواست مرجوعی</a>
                                        </div>
                                        <div class="fs10 fw7 sub mt8 row g6"><svg class="ic ic12"><use href="#i-info"/></svg> برای آگاهی از شرایط مرجوعی، قوانین بازگشت کالا را مطالعه کنید.</div>
                                    @elseif($itemReturnStatus === 'none' && !$canRequestReturn)
                                        {{-- مهلت مرجوعی تمام شده --}}
                                        <div class="row g8 fs11 fw8 mt10" style="border:1px solid var(--line);border-radius:14px;padding:10px 14px">
                                            <span class="badge b-soft-ink"><svg class="ic ic12"><use href="#i-clock"/></svg> مهلت مرجوعی به پایان رسیده است</span>
                                            <span class="sub">در صورت وجود مشکل با پشتیبانی تماس بگیرید.</span>
                                        </div>
                                    @elseif($itemReturnStatus !== 'none')
                                        {{-- درخواست مرجوعی ثبت شده --}}
                                        <div class="row between g10 wrap-f mt10" style="border:1px solid {{ $itemReturnInfo['color'] }}33;background:{{ $itemReturnInfo['bg'] }};border-radius:14px;padding:10px 14px">
                                            <span class="row g8 fs11 fw8">
                                                <span class="badge {{ $itemReturnInfo['badge'] }}"><svg class="ic ic12"><use href="#i-{{ str_replace('i-','',$itemReturnInfo['icon']) }}"/></svg> {{ $itemReturnInfo['label'] }}</span>
                                                @if($item->returnRequest?->reason)
                                                    <span class="sub">دلیل: {{ $item->returnRequest->reason->title }}</span>
                                                @endif
                                            </span>
                                            @if($item->returnRequest)
                                                <a href="{{ route('front.returns.show', $item->returnRequest) }}" class="btn btn-ghost btn-sm"><svg class="ic ic14"><use href="#i-eye"/></svg> مشاهده جزئیات</a>
                                            @endif
                                        </div>
                                        @if($itemReturnStatus === 'completed' && $item->returnRequest?->refund_to_wallet)
                                            <div class="fs10 fw7 green mt8 row g6"><svg class="ic ic12"><use href="#i-wallet"/></svg> مبلغ {{ vitrin_fa_num(number_format($item->returnRequest->refund_amount)) }} تومان به کیف پول شما برگشت داده شد.</div>
                                        @endif
                                        @if($itemReturnStatus === 'rejected' && $item->returnRequest?->rejection_reason)
                                            <div class="fs10 fw7 mt8 row g6" style="color:#ef4444"><svg class="ic ic12"><use href="#i-info"/></svg> دلیل رد: {{ $item->returnRequest->rejection_reason }}</div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- دانلود محصول — همان شرط قدیمی --}}
                        @if ($item->product && $item->product->isDownload() && $item->get_price && $item->get_price->isDownloadable())
                            <div class="mt10">
                                <a href="{{ $item->get_price->downloadLink() }}" class="btn btn-ghost btn-sm"><svg class="ic ic14"><use href="#i-download"/></svg> دانلود محصول</a>
                            </div>
                        @endif
                    @endforeach

                    {{-- وضعیت ارسال مرسوله — فقط محصولات فیزیکی و سفارش پرداخت‌شده (همان شرط قدیمی) --}}
                    @if(!($isDownloadGroup ?? false) and $order->status == 'paid' and !$isCanceled)
                        <footer class="od-ship-foot">
                            <div class="ord-progress"><i style="width:{{ round($progressPercent) }}%"></i></div>
                            <span class="oeta"><svg class="ic ic16"><use href="#i-calendar"/></svg> پیشرفت مرسوله: {{ vitrin_fa_num(round($progressPercent)) }}٪ — {{ $vitOdst['label'] ?? '' }}</span>
                        </footer>
                    @elseif($isCanceled and !$isDownloadGroup and $order->status == 'paid')
                        <footer class="od-ship-foot">
                            <span class="oeta" style="color:var(--red)"><svg class="ic ic16"><use href="#i-x"/></svg> این مرسوله لغو شده است</span>
                        </footer>
                    @endif
                </section>
            @endforeach

            {{-- تاریخچه تراکنش‌ها — همان دیتای قدیمی --}}
            @if ($order->transactions->count())
                <section class="od-ship">
                    <header class="od-ship-head">
                        <span class="od-parcel">تاریخچه تراکنش‌ها</span>
                        <span class="badge b-soft-ink ms-auto">{{ vitrin_fa_num($order->transactions->count()) }} تراکنش</span>
                    </header>
                    @foreach($order->transactions()->latest()->get() as $transaction)
                        <div class="od-store" style="border-bottom:1px dashed var(--line);padding:9px 0">
                            @if($transaction->status)
                                <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-check"/></svg> پرداخت موفق</span>
                            @else
                                <span class="badge b-soft-red"><svg class="ic ic12"><use href="#i-x"/></svg> پرداخت ناموفق</span>
                            @endif
                            <span class="sub">{{ vitrin_fa_num(jdate($transaction->created_at)->format('%d %B %Y H:i:s')) }}</span>
                            <span class="od-track">درگاه: {{ \App\Models\Gateway::find($transaction->gateway_id)->name ?? '-' }}</span>
                            <span class="od-track">پیگیری: {{ vitrin_fa_num($transaction->id) }}</span>
                            <span class="od-track">مبلغ: <b style="color:var(--ink)">{{ vitrin_fa_num(number_format($transaction->amount)) }} تومان</b></span>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        <aside class="od-aside">

            @if(count($NoDownload))
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-pin"/></svg> آدرس تحویل</h3>
                    <p class="od-addrl">
                        <b>{{ $order->name }}</b> • {{ vitrin_fa_num($order->mobile) }}<br>
                        {{ $order->address }}
                    </p>
                </div>
            @endif

            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-calendar"/></svg> زمان‌بندی مرسوله‌ها</h3>
                @foreach($sellerGroups as $vitGroupIndex => $vitGroup)
                    @php
                        $vitGroupDate = null;
                        if ($vitGroup['delivery_date']) {
                            try { $vitGroupDate = jdate($vitGroup['delivery_date'])->format('%d %B %Y'); }
                            catch (Exception $e) { $vitGroupDate = $vitGroup['delivery_date']; }
                        }
                    @endphp
                    <div class="od-sumrow"><span>مرسوله {{ vitrin_fa_num($loop->iteration) }} — {{ $vitGroup['carrier_name'] ?: 'ارسال فروشگاه' }}</span><b>{{ $vitGroupDate ? vitrin_fa_num($vitGroupDate) : 'در حال بررسی' }}</b></div>
                @endforeach
            </div>

            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-coins"/></svg> خلاصه فاکتور</h3>
                <div class="od-sumrow"><span>مبلغ کل کالاها</span><b>{{ vitrin_fa_num(number_format($totalPrice)) }} تومان</b></div>
                <div class="od-sumrow"><span>تخفیف</span><b class="green">@if($totalDiscount)− {{ vitrin_fa_num(number_format($totalDiscount)) }} تومان@else—@endif</b></div>
                <div class="od-sumrow"><span>هزینه ارسال</span><b>@if($totalShippingCost > 0){{ vitrin_fa_num(number_format($totalShippingCost)) }} تومان@elseif($order->carrier && $order->carrier->carrige_forward)پس کرایه@elseرایگان@endif</b></div>
                <div class="od-sumrow"><span>نوع پرداخت</span><b>@if($isInstallment)اقساطی@elseif($order->walletHistory)کیف پول@elseپرداخت اینترنتی@endif</b></div>
                <div class="od-sumrow total"><span>@if($isInstallment)مبلغ پیش‌پرداخت (الان پرداخت می‌شود)@elseمبلغ قابل پرداخت@endif</span><b class="red">{{ vitrin_fa_num(number_format($displayPayable)) }} تومان</b></div>
                @if($isInstallment)
                    <div class="fs10 fw7 sub mt8">از مجموع {{ vitrin_fa_num(number_format($installmentPlan->total_payable)) }} تومان</div>
                @endif

                {{-- وضعیت پرداخت — همان شرط‌های قدیمی --}}
                <div class="od-payway mt10">
                    @if($order->status == 'paid')
                        <span class="badge b-soft-green"><svg class="ic ic12"><use href="#i-checkc"/></svg> پرداخت شده</span>
                        @if($isInstallment && $installmentPlan->isActive())
                            <span class="fs10 fw7 sub">پیش‌پرداخت انجام شد — طرح اقساطی فعال</span>
                        @endif
                    @elseif($order->status == 'unpaid')
                        @if($isInstallment)
                            <span class="badge b-soft-gold"><svg class="ic ic12"><use href="#i-clock"/></svg> در انتظار پیش‌پرداخت</span>
                            <span class="fs10 fw7 sub">مهلت پرداخت: تا ۱ ساعت (در غیر این صورت سفارش لغو می‌شود)</span>
                        @else
                            <span class="badge b-soft-red"><svg class="ic ic12"><use href="#i-x"/></svg> پرداخت نشده</span>
                        @endif
                    @else
                        <span class="badge b-soft-ink">لغو شده</span>
                    @endif
                </div>
            </div>

            {{-- ========== نمایش اطلاعات طرح اقساطی — همان اینکلود قدیمی ========== --}}
            @if($isInstallment)
                @include('credit-pay::front.order_installment_info', ['order' => $order])
            @endif
            @if(function_exists('module_is_active') && module_is_active('CreditPay'))
                @include('credit-pay::front.order_credit_info', ['order' => $order])
            @endif

            {{-- دکمه پرداخت سفارش — همان فرم‌های GET قدیمی --}}
            @if($order->status == 'unpaid' && $isInstallment)
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-card"/></svg> پرداخت پیش‌پرداخت</h3>
                    <form action="{{ route('front.orders.pay', ['order' => $order]) }}" method="GET">
                        <select class="inp wfull mt8" name="gateway" required style="height:46px;border-radius:13px">
                            <option value="">انتخاب روش پرداخت پیش‌پرداخت</option>
                            @if ($wallet->balance >= $order->price)
                                <option value="wallet">پرداخت با کیف پول (موجودی: {{ vitrin_fa_num(number_format($wallet->balance)) }} ت)</option>
                            @elseif ($wallet->balance)
                                <option value="wallet">شارژ و پرداخت با کیف پول</option>
                            @endif
                            @foreach ($gateways as $gateway)
                                <option value="{{ $gateway->key }}">پرداخت با {{ $gateway->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-red btn-block mt10" style="width:100%"><svg class="ic ic16"><use href="#i-card"/></svg> پرداخت پیش‌پرداخت</button>
                    </form>
                </div>
            @elseif($order->status == 'unpaid')
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-card"/></svg> پرداخت سفارش</h3>
                    <form action="{{ route('front.orders.pay', ['order' => $order]) }}" method="GET">
                        <select class="inp wfull mt8" name="gateway" required style="height:46px;border-radius:13px">
                            <option value="">انتخاب درگاه پرداخت</option>
                            @if ($wallet->balance >= $order->price)
                                <option value="wallet">پرداخت با کیف پول</option>
                            @elseif ($wallet->balance)
                                <option value="wallet">شارژ و پرداخت با کیف پول</option>
                            @endif
                            @foreach ($gateways as $gateway)
                                <option value="{{ $gateway->key }}">{{ $gateway->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-red btn-block mt10" style="width:100%"><svg class="ic ic16"><use href="#i-card"/></svg> پرداخت سفارش</button>
                    </form>
                </div>
            @endif

            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-headset"/></svg> اقدامات سفارش</h3>
                <a class="btn btn-red btn-block" href="{{ route('front.orders.print', $order->id) }}" target="_blank"><svg class="ic ic16"><use href="#i-printer"/></svg> مشاهده و چاپ فاکتور</a>
                <a class="btn btn-ghost btn-block" href="{{ route('front.orders.index') }}"><svg class="ic ic16"><use href="#i-package"/></svg> بازگشت به سفارش‌ها</a>
                <span class="fs10 fw7 sub mt10" style="display:flex;gap:6px;align-items:center"><svg class="ic ic14 green"><use href="#i-shield"/></svg> سفارش شما تحت ضمانت فروشگاه است</span>
            </div>
        </aside>
    </div>

@endsection
