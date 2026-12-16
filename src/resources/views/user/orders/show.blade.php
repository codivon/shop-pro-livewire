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
            'pending'   => ['label' => 'در حال بررسی مرجوعی', 'color' => '#f59e0b', 'bg' => '#fffbeb', 'icon' => 'i-clock', 'badge' => 'nx-badge--amber'],
            'approved'  => ['label' => 'تایید اولیه مرجوعی', 'color' => '#3b82f6', 'bg' => '#dbeafe', 'icon' => 'i-check', 'badge' => 'nx-badge--cyan'],
            'received'  => ['label' => 'محصول دریافت شد', 'color' => '#8b5cf6', 'bg' => '#ede9fe', 'icon' => 'i-package', 'badge' => 'nx-badge--magenta'],
            'completed' => ['label' => 'مرجوع شد', 'color' => '#10b981', 'bg' => '#d1fae5', 'icon' => 'i-check', 'badge' => 'nx-badge--green'],
            'rejected'  => ['label' => 'مرجوعی رد شد', 'color' => '#ef4444', 'bg' => '#fee2e2', 'icon' => 'i-x', 'badge' => 'nx-badge--red'],
            'cancelled' => ['label' => 'مرجوعی لغو شد', 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-x', 'badge' => 'nx-badge--line'],
        ];

        /* نگاشت وضعیت مرسوله به nx-status قالب */
        $statusSteps = [
            'w-pending' => ['label' => 'در انتظار بررسی', 'step' => 1, 'odstat' => 'wait', 'icon' => 'i-clock'],
            'pending' => ['label' => 'در حال بررسی', 'step' => 2, 'odstat' => 'process', 'icon' => 'i-clock'],
            'processing' => ['label' => 'در حال پردازش', 'step' => 3, 'odstat' => 'process', 'icon' => 'i-zap'],
            'waiting' => ['label' => 'منتظر ارسال', 'step' => 4, 'odstat' => 'wait', 'icon' => 'i-package'],
            'sent' => ['label' => 'ارسال شد', 'step' => 5, 'odstat' => 'send', 'icon' => 'i-truck'],
            'post-sent' => ['label' => 'تحویل به پست', 'step' => 6, 'odstat' => 'send', 'icon' => 'i-package'],
            'delivered' => ['label' => 'تحویل داده شد', 'step' => 7, 'odstat' => 'done', 'icon' => 'i-check'],
            'canceled' => ['label' => 'لغو شد', 'step' => 0, 'odstat' => 'cancel', 'icon' => 'i-x']
        ];
    @endphp

    {{-- هدر سفارش — زبان profile-order-detail.html قالب NEXSU --}}
    <article class="nx-card nx-card-pad" aria-label="اطلاعات کلی سفارش">
        <div class="flex aic jbc g8" style="flex-wrap:wrap">
            <div class="flex aic g8">
                <span style="width:42px;height:42px;border-radius:13px;background:var(--cyan-dim);color:var(--cyan);display:grid;place-items:center;flex-shrink:0">
                    @if($order->status == 'paid')<svg width="19" height="19"><use href="#i-truck"/></svg>
                    @elseif($order->status == 'unpaid')<svg width="19" height="19"><use href="#i-clock"/></svg>
                    @else<svg width="19" height="19"><use href="#i-x"/></svg>@endif
                </span>
                <div>
                    <b style="font-size:14px;display:block">
                        @if($order->status == 'paid')
                            سفارش شما پرداخت و در حال آماده‌سازی است
                        @elseif($order->status == 'unpaid')
                            این سفارش هنوز پرداخت نشده است
                        @else
                            این سفارش لغو شده است
                        @endif
                    </b>
                    <span class="text-muted" style="font-size:11px">
                        ثبت: {{ nexus_fa_num(jdate($order->created_at)->format('%d %B %Y')) }}
                        • وضعیت: @if($order->status == 'paid') پرداخت شده @elseif($order->status == 'unpaid') در انتظار پرداخت @else لغو شده @endif
                    </span>
                </div>
            </div>
            <span class="flex g8" style="flex-wrap:wrap">
                <span class="nx-chip"><svg width="13" height="13"><use href="#i-package"/></svg> کد: {{ nexus_fa_num($order->id) }}</span>
                <span class="nx-chip"><svg width="13" height="13"><use href="#i-wallet"/></svg> مبلغ: <b class="nx-num">{{ nexus_fa_num(number_format($order->price)) }} تومان</b></span>
            </span>
        </div>
    </article>

    {{-- پیام‌های سرور — همان session های قدیمی --}}
    @if(session('message') == 'ok')
        <div class="qa-box a mt14"><svg class="ic"><use href="#i-check"/></svg><span>سفارش شما با شماره سفارش <b>{{ nexus_fa_num($order->id) }}</b> با موفقیت در سیستم ثبت شد.</span></div>
    @elseif(session('transaction-error'))
        <div class="qa-box q mt14"><svg class="ic"><use href="#i-help"/></svg><span>
            <b>سفارش با شماره {{ nexus_fa_num($order->id) }} ثبت شد اما پرداخت ناموفق بود.</b>
            برای جلوگیری از لغو سیستمی سفارش، تا ۱ ساعت پس از ثبت سفارش پرداخت را انجام دهید.
            چنانچه طی این فرایند مبلغی از حساب شما کسر شده است، طی ۷۲ ساعت آینده به حساب شما باز خواهد گشت.
            @if($order->status == 'unpaid')
                <a href="{{ route('front.orders.pay', ['order' => $order]) . '?gateway=' . ($order->gatewayRelation ? $order->gatewayRelation->key : 'wallet') }}" class="nx-btn nx-btn--primary nx-btn--sm mt8">پرداخت سفارش</a>
            @endif
        </span></div>
    @elseif(session('error'))
        <div class="qa-box mt14" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span><b>{{ session('error') }}</b></span></div>
    @endif

    @if(session('success'))
        <div class="qa-box a mt14"><svg class="ic"><use href="#i-check"/></svg><span><b>{{ session('success') }}</b></span></div>
    @endif

    <div class="nx-detail-grid mt16">

        {{-- ستون اصلی: مرسوله‌ها --}}
        <div>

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

                <section class="nx-card nx-card-pad mb16" aria-label="مرسوله">
                    <div class="flex aic jbc g8 mb16" style="flex-wrap:wrap">
                        <span style="font-size:12.5px;font-weight:800">مرسوله {{ nexus_fa_num($loop->iteration) }} از {{ nexus_fa_num(count($sellerGroups)) }}</span>
                        <span class="nx-status nx-status--send"><svg width="13" height="13"><use href="#i-truck"/></svg> {{ $group['carrier_name'] ?: 'ارسال فروشگاه' }}</span>
                        @if($order->status == 'paid' && $vitOdst && !$isCanceled)
                            <span class="nx-badge @if($isCanceled) nx-badge--line @else nx-badge--amber @endif" style="margin-inline-start:auto">{{ $vitOdst['label'] }}</span>
                        @elseif($isCanceled)
                            <span class="nx-badge nx-badge--red" style="margin-inline-start:auto">لغو شد</span>
                        @endif
                    </div>

                    <div class="flex aic g8" style="flex-wrap:wrap;font-size:12px;color:var(--text-2)">
                        <span class="nxu-seller-logo">
                            @if($group['seller_logo'])
                                <img src="{{ $group['seller_logo'] }}" alt="{{ $group['seller_name'] }}" style="width:100%;height:100%;object-fit:cover;border-radius:inherit" loading="lazy" decoding="async">
                            @else
                                <svg width="15" height="15" style="display:grid;place-items:center;margin:6px"><use href="#i-store"/></svg>
                            @endif
                        </span>
                        فروشنده: <b style="color:var(--text)">{{ $group['seller_name'] }}</b>
                        @if($group['tracking_code'])
                            <span class="nx-chip" style="min-height:30px">کد رهگیری: <b class="nx-num">{{ nexus_fa_num($group['tracking_code']) }}</b> <button type="button" data-copy-code="{{ $group['tracking_code'] }}" aria-label="کپی کد رهگیری" style="display:grid;place-items:center"><svg width="13" height="13"><use href="#i-share"/></svg></button></span>
                        @endif
                    </div>

                    {{-- اطلاعات ارسال مرسوله — همان فیلدهای قدیمی --}}
                    <div class="nxu-shipnote">
                        <span>هزینه ارسال: <b>@if($group['shipping_cost'] > 0){{ nexus_fa_num(number_format($group['shipping_cost'])) }} تومان@elseرایگان@endif</b></span>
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
                            <span><svg width="13" height="13" style="vertical-align:-2px"><use href="#i-clock"/></svg> تحویل: {{ nexus_fa_num($deliveryDate) }}</span>
                        @endif
                        <span>جمع مرسوله: <b>{{ nexus_fa_num(number_format($group['total'] + $group['shipping_cost'] - $group['discount'])) }} تومان</b></span>
                    </div>

                    @if($group['discount'] > 0)
                        <div class="nxu-shipnote"><span class="nxu-green">تخفیف این مرسوله: −{{ nexus_fa_num(number_format($group['discount'])) }} تومان</span></div>
                    @endif

                    @if($group['cancel_reason'])
                        <div class="qa-box mt10" style="background:var(--gold-soft)"><svg class="ic"><use href="#i-help"/></svg><span><b>دلیل لغو:</b> {{ $group['cancel_reason'] }}</span></div>
                    @endif

                    @if($group['refunded'])
                        <div class="qa-box a mt10"><svg class="ic"><use href="#i-check"/></svg><span>وجه این سفارش به کیف پول شما برگشت داده شده است.</span></div>
                    @endif

                    {{-- لیست محصولات مرسوله — همان حلقهٔ آیتم‌های قدیمی --}}
                    <div class="mt16">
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

                        <div class="nx-order-item" style="@if($itemReturnInfo) background:{{ $itemReturnInfo['bg'] }};border-radius:14px;border:1px solid var(--line);@endif">
                            @if($item->product)
                                <a href="{{ route('front.products.show', $item->product) }}" aria-label="{{ $item->title }}">
                                    <img src="{{ $item->product->image ? asset($item->product->image) : '/no-image-product.svg' }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                                </a>
                            @else
                                <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item->title }}">
                            @endif
                            <div style="flex:1;min-width:0">
                                <a href="{{ $item->product ? route('front.products.show', $item->product) : '#' }}" style="font-size:12.5px;font-weight:800;display:block;line-height:1.7">{{ $item->title }}
                                    @if($item->product && $item->product->isPreOrder())
                                        {{-- نشان پیش‌فروش در سفارش مشتری --}}
                                        <span class="nx-badge nx-badge--cyan">{{ option('dt_pre_order_badge_text', 'پیش‌فروش') }}</span>
                                    @endif
                                </a>
                                <div class="flex aic g6" style="flex-wrap:wrap;margin-top:6px">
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
                                                    <span class="nx-badge nx-badge--line"><span style="display:inline-block;width:12px;height:12px;border-radius:50%;background-color:{{ $attribute['value'] }};"></span> {{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @elseif($groupName == 'گارانتی')
                                                    <span class="nx-badge nx-badge--green">{{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @else
                                                    <span class="nx-badge nx-badge--line">{{ $groupName }}: {{ $attribute['name'] }}</span>
                                                @endif
                                            @endforeach
                                        @endforeach
                                    @endif
                                    <span class="text-muted" style="font-size:10.5px;font-weight:800">{{ nexus_fa_num($item->quantity) }} عدد</span>
                                </div>
                            </div>
                            <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0">
                                <span class="nx-num" style="font-size:12.5px">{{ nexus_fa_num(number_format($item->price * $item->quantity)) }} <small style="color:var(--muted)">تومان</small>@if($item->discount > 0) <s style="color:var(--muted);font-size:10.5px">{{ nexus_fa_num(number_format($item->real_price)) }}</s>@endif</span>
                                @if($item->discount > 0)
                                    <span class="nxu-green" style="font-size:10.5px;font-weight:800">تخفیف {{ nexus_fa_num($item->discount) }}٪</span>
                                @endif
                                @if($vitOdst && !$isDownloadGroup)
                                    <span class="nx-status nx-status--{{ $vitOdst['odstat'] }} chip-sm"><svg width="12" height="12"><use href="#i-{{ $vitOdst['icon'] }}"/></svg> {{ $vitOdst['label'] }}</span>
                                @endif
                            </div>

                            {{-- ===== کارت مرجوعی (مشابه دیجی‌کالا) — همان منطق قدیمی ===== --}}
                            @if(class_exists(\App\Models\ReturnRequest::class))
                                <div style="flex:1 1 100%">
                                    @if($itemReturnStatus === 'none' && $canRequestReturn)
                                        {{-- محصول قابل مرجوعی است --}}
                                        <div class="nxu-returnbox nxu-returnbox--green">
                                            <span class="flex aic g8" style="flex-wrap:wrap">
                                                <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> قابل بازگشت توسط مشتری</span>
                                                <span class="sub">مهلت مرجوعی: {{ nexus_fa_num(option('return_days_limit',7)) }} روز پس از تحویل</span>
                                            </span>
                                            <a href="{{ route('front.returns.create', ['order' => $order, 'orderItem' => $item]) }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-refresh"/></svg> درخواست مرجوعی</a>
                                        </div>
                                        <div class="flex g6 mt8 text-muted" style="font-size:10.5px;font-weight:700"><svg width="12" height="12"><use href="#i-help"/></svg> برای آگاهی از شرایط مرجوعی، قوانین بازگشت کالا را مطالعه کنید.</div>
                                    @elseif($itemReturnStatus === 'none' && !$canRequestReturn)
                                        {{-- مهلت مرجوعی تمام شده --}}
                                        <div class="nxu-returnbox">
                                            <span class="flex aic g8" style="flex-wrap:wrap">
                                                <span class="nx-badge nx-badge--line"><svg width="11" height="11"><use href="#i-clock"/></svg> مهلت مرجوعی به پایان رسیده است</span>
                                                <span class="sub">در صورت وجود مشکل با پشتیبانی تماس بگیرید.</span>
                                            </span>
                                        </div>
                                    @elseif($itemReturnStatus !== 'none')
                                        {{-- درخواست مرجوعی ثبت شده --}}
                                        <div class="nxu-returnbox @if($itemReturnStatus === 'rejected') nxu-returnbox--red @elseif($itemReturnStatus === 'completed') nxu-returnbox--green @endif" style="@if(!in_array($itemReturnStatus, ['rejected','completed']))border-color:{{ $itemReturnInfo['color'] }}33;@endif">
                                            <span class="flex aic g8" style="flex-wrap:wrap">
                                                <span class="nx-badge {{ $itemReturnInfo['badge'] }}"><svg width="11" height="11"><use href="#i-{{ str_replace('i-','',$itemReturnInfo['icon']) }}"/></svg> {{ $itemReturnInfo['label'] }}</span>
                                                @if($item->returnRequest?->reason)
                                                    <span class="sub">دلیل: {{ $item->returnRequest->reason->title }}</span>
                                                @endif
                                            </span>
                                            @if($item->returnRequest)
                                                <a href="{{ route('front.returns.show', $item->returnRequest) }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-eye"/></svg> مشاهده جزئیات</a>
                                            @endif
                                        </div>
                                        @if($itemReturnStatus === 'completed' && $item->returnRequest?->refund_to_wallet)
                                            <div class="nxu-green mt8 flex g6" style="font-size:10.5px;font-weight:700"><svg width="12" height="12"><use href="#i-wallet"/></svg> مبلغ {{ nexus_fa_num(number_format($item->returnRequest->refund_amount)) }} تومان به کیف پول شما برگشت داده شد.</div>
                                        @endif
                                        @if($itemReturnStatus === 'rejected' && $item->returnRequest?->rejection_reason)
                                            <div class="nxu-red mt8 flex g6" style="font-size:10.5px;font-weight:700"><svg width="12" height="12"><use href="#i-help"/></svg> دلیل رد: {{ $item->returnRequest->rejection_reason }}</div>
                                        @endif
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- دانلود محصول — همان شرط قدیمی --}}
                        @if ($item->product && $item->product->isDownload() && $item->get_price && $item->get_price->isDownloadable())
                            <div class="mt10">
                                <a href="{{ $item->get_price->downloadLink() }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-download"/></svg> دانلود محصول</a>
                            </div>
                        @endif
                    @endforeach
                    </div>

                    {{-- وضعیت ارسال مرسوله — فقط محصولات فیزیکی و سفارش پرداخت‌شده (همان شرط قدیمی) --}}
                    @if(!($isDownloadGroup ?? false) and $order->status == 'paid' and !$isCanceled)
                        <div class="mt16">
                            <div class="nx-progress"><i style="width:{{ round($progressPercent) }}%"></i></div>
                            <span class="flex aic g6 mt8 text-muted" style="font-size:10.5px;font-weight:700"><svg width="13" height="13"><use href="#i-clock"/></svg> پیشرفت مرسوله: {{ nexus_fa_num(round($progressPercent)) }}٪ — {{ $vitOdst['label'] ?? '' }}</span>
                        </div>
                    @elseif($isCanceled and !$isDownloadGroup and $order->status == 'paid')
                        <div class="mt16">
                            <span class="flex aic g6 nxu-red" style="font-size:10.5px;font-weight:700"><svg width="13" height="13"><use href="#i-x"/></svg> این مرسوله لغو شده است</span>
                        </div>
                    @endif
                </section>
            @endforeach

            {{-- تاریخچه تراکنش‌ها — همان دیتای قدیمی --}}
            @if ($order->transactions->count())
                <section class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-history"/></svg> تاریخچه تراکنش‌ها <span class="nx-badge nx-badge--line" style="margin-inline-start:auto">{{ nexus_fa_num($order->transactions->count()) }} تراکنش</span></div>
                    @foreach($order->transactions()->latest()->get() as $transaction)
                        <div class="nxu-sumrow" style="flex-wrap:wrap">
                            @if($transaction->status)
                                <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> پرداخت موفق</span>
                            @else
                                <span class="nx-badge nx-badge--red"><svg width="11" height="11"><use href="#i-x"/></svg> پرداخت ناموفق</span>
                            @endif
                            <span class="text-muted" style="font-size:11px">{{ nexus_fa_num(jdate($transaction->created_at)->format('%d %B %Y H:i:s')) }}</span>
                            <span class="text-muted" style="font-size:11px">درگاه: {{ \App\Models\Gateway::find($transaction->gateway_id)->name ?? '-' }}</span>
                            <span class="text-muted" style="font-size:11px">پیگیری: {{ nexus_fa_num($transaction->id) }}</span>
                            <span>مبلغ: <b class="nx-num">{{ nexus_fa_num(number_format($transaction->amount)) }} تومان</b></span>
                        </div>
                    @endforeach
                </section>
            @endif
        </div>

        {{-- ستون کناری --}}
        <aside style="display:flex;flex-direction:column;gap:16px">

            @if(count($NoDownload))
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-pin"/></svg> آدرس تحویل</div>
                    <p style="font-size:12px;color:var(--text-2);line-height:2">
                        <b style="color:var(--text)">{{ $order->name }}</b> • {{ nexus_fa_num($order->mobile) }}<br>
                        {{ $order->address }}
                    </p>
                </div>
            @endif

            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-clock"/></svg> زمان‌بندی مرسوله‌ها</div>
                @foreach($sellerGroups as $vitGroupIndex => $vitGroup)
                    @php
                        $vitGroupDate = null;
                        if ($vitGroup['delivery_date']) {
                            try { $vitGroupDate = jdate($vitGroup['delivery_date'])->format('%d %B %Y'); }
                            catch (Exception $e) { $vitGroupDate = $vitGroup['delivery_date']; }
                        }
                    @endphp
                    <div class="nxu-sumrow"><span>مرسوله {{ nexus_fa_num($loop->iteration) }} — {{ $vitGroup['carrier_name'] ?: 'ارسال فروشگاه' }}</span><b>{{ $vitGroupDate ? nexus_fa_num($vitGroupDate) : 'در حال بررسی' }}</b></div>
                @endforeach
            </div>

            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-wallet"/></svg> خلاصه فاکتور</div>
                <div class="nxu-sumrow"><span>مبلغ کل کالاها</span><b class="nx-num">{{ nexus_fa_num(number_format($totalPrice)) }} تومان</b></div>
                <div class="nxu-sumrow"><span>تخفیف</span><b class="nxu-green nx-num">@if($totalDiscount)− {{ nexus_fa_num(number_format($totalDiscount)) }} تومان@else—@endif</b></div>
                <div class="nxu-sumrow"><span>هزینه ارسال</span><b>@if($totalShippingCost > 0){{ nexus_fa_num(number_format($totalShippingCost)) }} تومان@elseif($order->carrier && $order->carrier->carrige_forward)پس کرایه@elseرایگان@endif</b></div>
                <div class="nxu-sumrow"><span>نوع پرداخت</span><b>@if($isInstallment)اقساطی@elseif($order->walletHistory)کیف پول@elseپرداخت اینترنتی@endif</b></div>
                <div class="nxu-sumrow grand"><span style="font-weight:800">@if($isInstallment)مبلغ پیش‌پرداخت (الان پرداخت می‌شود)@elseمبلغ قابل پرداخت@endif</span><b class="nx-num">{{ nexus_fa_num(number_format($displayPayable)) }} تومان</b></div>
                @if($isInstallment)
                    <div class="text-muted mt8" style="font-size:10.5px;font-weight:700">از مجموع {{ nexus_fa_num(number_format($installmentPlan->total_payable)) }} تومان</div>
                @endif

                {{-- وضعیت پرداخت — همان شرط‌های قدیمی --}}
                <div class="flex aic g8 mt10" style="flex-wrap:wrap">
                    @if($order->status == 'paid')
                        <span class="nx-badge nx-badge--green"><svg width="11" height="11"><use href="#i-check"/></svg> پرداخت شده</span>
                        @if($isInstallment && $installmentPlan->isActive())
                            <span class="text-muted" style="font-size:10.5px;font-weight:700">پیش‌پرداخت انجام شد — طرح اقساطی فعال</span>
                        @endif
                    @elseif($order->status == 'unpaid')
                        @if($isInstallment)
                            <span class="nx-badge nx-badge--amber"><svg width="11" height="11"><use href="#i-clock"/></svg> در انتظار پیش‌پرداخت</span>
                            <span class="text-muted" style="font-size:10.5px;font-weight:700">مهلت پرداخت: تا ۱ ساعت (در غیر این صورت سفارش لغو می‌شود)</span>
                        @else
                            <span class="nx-badge nx-badge--red"><svg width="11" height="11"><use href="#i-x"/></svg> پرداخت نشده</span>
                        @endif
                    @else
                        <span class="nx-badge nx-badge--line">لغو شده</span>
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
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-card"/></svg> پرداخت پیش‌پرداخت</div>
                    <form action="{{ route('front.orders.pay', ['order' => $order]) }}" method="GET">
                        <select class="nx-input mt8" name="gateway" required>
                            <option value="">انتخاب روش پرداخت پیش‌پرداخت</option>
                            @if ($wallet->balance >= $order->price)
                                <option value="wallet">پرداخت با کیف پول (موجودی: {{ nexus_fa_num(number_format($wallet->balance)) }} ت)</option>
                            @elseif ($wallet->balance)
                                <option value="wallet">شارژ و پرداخت با کیف پول</option>
                            @endif
                            @foreach ($gateways as $gateway)
                                <option value="{{ $gateway->key }}">پرداخت با {{ $gateway->name }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="nx-btn nx-btn--primary nx-btn--block mt10"><svg width="16" height="16"><use href="#i-card"/></svg> پرداخت پیش‌پرداخت</button>
                    </form>
                </div>
            @elseif($order->status == 'unpaid')
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-card"/></svg> پرداخت سفارش</div>
                    <form action="{{ route('front.orders.pay', ['order' => $order]) }}" method="GET">
                        <select class="nx-input mt8" name="gateway" required>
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
                        <button type="submit" class="nx-btn nx-btn--primary nx-btn--block mt10"><svg width="16" height="16"><use href="#i-card"/></svg> پرداخت سفارش</button>
                    </form>
                </div>
            @endif

            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-headset"/></svg> اقدامات سفارش</div>
                <a class="nx-btn nx-btn--primary nx-btn--block" href="{{ route('front.orders.print', $order->id) }}" target="_blank"><svg width="16" height="16"><use href="#i-print"/></svg> مشاهده و چاپ فاکتور</a>
                <a class="nx-btn nx-btn--ghost nx-btn--block mt8" href="{{ route('front.orders.index') }}"><svg width="16" height="16"><use href="#i-package"/></svg> بازگشت به سفارش‌ها</a>
                <span class="flex aic g6 mt10 text-muted" style="font-size:10.5px;font-weight:700"><svg width="13" height="13" class="nxu-green"><use href="#i-shield"/></svg> سفارش شما تحت ضمانت فروشگاه است</span>
            </div>
        </aside>
    </div>

@endsection
