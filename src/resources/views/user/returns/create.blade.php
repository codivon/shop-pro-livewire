@extends('front::user.layouts.master')

@section('pf-title', 'درخواست مرجوعی')

@section('panel')

    @php
        // محاسبه breakdown برای نمایش به کاربر — همان منطق قدیمی
        $tempReturn = new \App\Models\ReturnRequest([
            'order_id'      => $order->id,
            'order_item_id' => $orderItem->id,
        ]);
        $tempReturn->setRelation('order', $order);
        $tempReturn->setRelation('orderItem', $orderItem);
        $breakdown = $tempReturn->calculateRefundBreakdown();
        $paymentType = $breakdown['payment_type'];
        $walletRefund = $breakdown['wallet_refund_amount'];
        $creditRestore = $breakdown['credit_restore_amount'];
        $totalRefund = $breakdown['refund_amount'];

        $paymentTypeLabels = \App\Models\ReturnRequest::paymentTypeLabels();
        $ptInfo = $paymentTypeLabels[$paymentType] ?? ['label' => $paymentType, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'nx-badge--line'];
    @endphp

    {{-- ثبت درخواست مرجوعی — فرم واقعی قدیمی با زبان قالب NEXSU --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-plus"/></svg></span> درخواست مرجوعی</h1>
            <p class="nx-page-sub">ثبت درخواست مرجوعی برای سفارش {{ nexus_fa_num($order->id) }}</p>
        </div>
        <a href="{{ route('front.orders.show', $order) }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-chevr"/></svg> بازگشت به سفارش</a>
    </div>

    @if(session('error'))
        <div class="qa-box mb16" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span>{{ session('error') }}</span></div>
    @endif

    <div class="nx-detail-grid mt16">
        <div>

            <div class="nx-card nx-card-pad mb16">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-package"/></svg> محصول مرجوعی</div>
                <div class="nx-order-item" style="border:0;padding:10px 0">
                    @if($orderItem->product?->image)
                        <img src="{{ asset($orderItem->product->image) }}" alt="{{ $orderItem->title }}" loading="lazy" decoding="async">
                    @else
                        <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $orderItem->title }}">
                    @endif
                    <div style="flex:1;min-width:0">
                        <span style="font-size:12.5px;font-weight:800;display:block;line-height:1.7">{{ $orderItem->title }}</span>
                        <div class="flex aic g6" style="flex-wrap:wrap;margin-top:6px">
                            <span class="nx-badge nx-badge--line">سفارش {{ nexus_fa_num($order->id) }}</span>
                            <span class="nx-badge nx-badge--line">تعداد: {{ nexus_fa_num($orderItem->quantity) }}</span>
                            <span class="nx-badge nx-badge--line">مبلغ: {{ nexus_fa_num(number_format($orderItem->price * $orderItem->quantity)) }} تومان</span>
                        </div>
                    </div>
                </div>
                <div class="flex aic g8 mt10" style="flex-wrap:wrap">
                    <span class="nx-badge {{ $ptInfo['badge'] ?? 'nx-badge--line' }}"><svg width="11" height="11"><use href="#i-card"/></svg> نوع پرداخت سفارش: {{ $ptInfo['label'] }}</span>
                </div>
            </div>

            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-grid"/></svg> فرم درخواست مرجوعی</div>
                <form action="{{ route('front.returns.store', ['order' => $order, 'orderItem' => $orderItem]) }}" method="POST" enctype="multipart/form-data" id="return-form">
                    @csrf

                    <div class="nxu-field mt10">
                        <label for="return-reason">دلیل مرجوعی<span class="req">*</span></label>
                        <select name="return_reason_id" id="return-reason" class="nx-input" required>
                            <option value="">انتخاب کنید...</option>
                            @foreach($reasons as $reason)
                                <option value="{{ $reason->id }}" @if(old('return_reason_id') == $reason->id) selected @endif>{{ $reason->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="nxu-field mt10">
                        <label for="return-description">توضیحات<span class="req">*</span></label>
                        <textarea name="description" id="return-description" class="nx-input" rows="4" required placeholder="مشکل محصول را به‌طور کامل توضیح دهید...">{{ old('description') }}</textarea>
                    </div>

                    <div class="nxu-field mt10">
                        <label for="return-images">تصاویر محصول <span class="text-muted">(اختیاری — حداکثر ۵ تصویر)</span></label>
                        <label class="nt-up" for="return-images"><svg width="16" height="16"><use href="#i-download"/></svg> تصاویر را اینجا انتخاب کنید — jpg, png, gif — حداکثر ۵MB هر تصویر</label>
                        <input type="file" name="images[]" multiple accept="image/*" id="return-images" style="display:none">
                    </div>

                    <div class="nx-note mt10"><svg width="15" height="15"><use href="#i-help"/></svg> <span>با ثبت این درخواست، وضعیت محصول به «در حال بررسی مرجوعی» تغییر می‌کند. پس از تایید نهایی ادمین، مبالغ فوق به شما برگشت داده می‌شود. هزینه ارسال قابل بازگشت نیست.</span></div>

                    <div class="flex g8 mt16" style="flex-wrap:wrap">
                        <button type="submit" class="nx-btn nx-btn--primary"><svg width="16" height="16"><use href="#i-send"/></svg> ثبت درخواست مرجوعی</button>
                        <a href="{{ route('front.orders.show', $order) }}" class="nx-btn nx-btn--ghost"><svg width="16" height="16"><use href="#i-x"/></svg> انصراف</a>
                    </div>
                </form>
            </div>
        </div>

        <aside style="display:flex;flex-direction:column;gap:16px">
            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-wallet"/></svg> جزئیات مبلغ بازگشتی</div>
                <div class="nxu-sumrow"><span>مبلغ محصول (با تخفیف)</span><b class="nx-num">{{ nexus_fa_num(number_format($orderItem->price * $orderItem->quantity)) }} تومان</b></div>

                @if($paymentType === 'cash')
                    {{-- سفارش نقدی --}}
                    <div class="nxu-sumrow"><span>بازگشت به کیف پول</span><b class="nxu-green nx-num">{{ nexus_fa_num(number_format($walletRefund)) }} تومان</b></div>
                @elseif($paymentType === 'credit')
                    {{-- سفارش اعتباری --}}
                    <div class="nxu-sumrow"><span>بازگشت به کیف پول (پرداخت‌شده شما)</span><b class="nxu-green nx-num">{{ nexus_fa_num(number_format($walletRefund)) }} تومان</b></div>
                    <div class="nxu-sumrow"><span>بازگشت به اعتبار (مسترد شده)</span><b class="nx-num">{{ nexus_fa_num(number_format($creditRestore)) }} تومان</b></div>
                @elseif($paymentType === 'installment')
                    {{-- سفارش اقساطی --}}
                    <div class="nxu-sumrow"><span>بازگشت به کیف پول (پرداخت‌شده شما)</span><b class="nxu-green nx-num">{{ nexus_fa_num(number_format($walletRefund)) }} تومان</b></div>
                @endif

                <div class="nxu-sumrow"><span>هزینه ارسال</span><b class="text-muted">قابل بازگشت نیست</b></div>
                <div class="nxu-sumrow grand"><span style="font-weight:800">مبلغ کل قابل برگشت</span><b class="nx-num">{{ nexus_fa_num(number_format($totalRefund)) }} تومان</b></div>
            </div>

            @if($paymentType !== 'cash')
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-help"/></svg> نکته مهم درباره سفارشات {{ $ptInfo['label'] }}</div>
                    <ul class="nx-rules">
                        @if($paymentType === 'credit')
                            <li>مبلغ پرداخت‌شده شما (قسط اول + اقساط پرداخت‌شده) × سهم این آیتم به کیف پول شما برمی‌گردد.</li>
                            <li>اعتبار استفاده‌شده برای این آیتم به حساب اعتباری شما برمی‌گردد.</li>
                            <li>اقساط پرداخت‌نشده باقی می‌مانند و باید آن‌ها را پرداخت کنید.</li>
                        @elseif($paymentType === 'installment')
                            <li>مبلغ پرداخت‌شده شما (پیش‌پرداخت + اقساط پرداخت‌شده) × سهم این آیتم به کیف پول شما برمی‌گردد.</li>
                            <li>اقساط پرداخت‌نشده باقی می‌مانند و باید آن‌ها را پرداخت کنید.</li>
                        @endif
                        <li>هزینه ارسال هرگز قابل بازگشت نیست.</li>
                    </ul>
                </div>
            @endif
        </aside>
    </div>

@endsection
