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
        $ptInfo = $paymentTypeLabels[$paymentType] ?? ['label' => $paymentType, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'b-soft-ink'];
    @endphp

    {{-- ثبت درخواست مرجوعی — فرم واقعی قدیمی با مارک‌آپ قالب ویترین --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-plus"/></svg></span>
        <div>
            <h2>درخواست مرجوعی</h2>
            <p>ثبت درخواست مرجوعی برای سفارش {{ vitrin_fa_num($order->id) }}</p>
        </div>
        <a href="{{ route('front.orders.show', $order) }}" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت به سفارش</a>
    </div>

    @if(session('error'))
        <div class="qa-box mb12" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span>{{ session('error') }}</span></div>
    @endif

    <div class="od-grid">
        <div class="od-main">
            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-package"/></svg> محصول مرجوعی</h3>
                <div class="od-prod" style="border:0;padding:10px 0">
                    @if($orderItem->product?->image)
                        <img src="{{ asset($orderItem->product->image) }}" alt="{{ $orderItem->title }}" loading="lazy" decoding="async">
                    @else
                        <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $orderItem->title }}">
                    @endif
                    <div class="od-pinfo">
                        <span class="od-pname">{{ $orderItem->title }}</span>
                        <div class="od-pmeta">
                            <span class="badge b-soft-ink">سفارش {{ vitrin_fa_num($order->id) }}</span>
                            <span class="badge b-soft-ink">تعداد: {{ vitrin_fa_num($orderItem->quantity) }}</span>
                            <span class="badge b-soft-ink">مبلغ: {{ vitrin_fa_num(number_format($orderItem->price * $orderItem->quantity)) }} تومان</span>
                        </div>
                    </div>
                </div>
                <div class="od-payway mt10">
                    <span class="badge {{ $ptInfo['badge'] ?? 'b-soft-ink' }}"><svg class="ic ic12"><use href="#i-card"/></svg> نوع پرداخت سفارش: {{ $ptInfo['label'] }}</span>
                </div>
            </div>

            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-list"/></svg> فرم درخواست مرجوعی</h3>
                <form action="{{ route('front.returns.store', ['order' => $order, 'orderItem' => $orderItem]) }}" method="POST" enctype="multipart/form-data" id="return-form">
                    @csrf

                    <div class="fcell mt10">
                        <div class="flabel">دلیل مرجوعی<span class="req" style="color:var(--red)">*</span></div>
                        <select name="return_reason_id" class="inp wfull" style="height:46px;border-radius:13px" required>
                            <option value="">انتخاب کنید...</option>
                            @foreach($reasons as $reason)
                                <option value="{{ $reason->id }}" @if(old('return_reason_id') == $reason->id) selected @endif>{{ $reason->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="fcell mt10">
                        <div class="flabel">توضیحات<span class="req" style="color:var(--red)">*</span></div>
                        <textarea name="description" class="inp wfull" rows="4" style="height:auto;min-height:110px;padding:12px 14px;resize:vertical" required placeholder="مشکل محصول را به‌طور کامل توضیح دهید...">{{ old('description') }}</textarea>
                    </div>

                    <div class="fcell mt10">
                        <div class="flabel">تصاویر محصول <span class="sub fw7">(اختیاری — حداکثر ۵ تصویر)</span></div>
                        <label class="nt-up" for="return-images"><svg class="ic"><use href="#i-download"/></svg> تصاویر را اینجا انتخاب کنید — jpg, png, gif — حداکثر ۵MB هر تصویر</label>
                        <input type="file" name="images[]" multiple accept="image/*" id="return-images" style="display:none">
                    </div>

                    <div class="wl-note mt10"><svg class="ic ic16"><use href="#i-info"/></svg> با ثبت این درخواست، وضعیت محصول به «در حال بررسی مرجوعی» تغییر می‌کند. پس از تایید نهایی ادمین، مبالغ فوق به شما برگشت داده می‌شود. هزینه ارسال قابل بازگشت نیست.</div>

                    <div class="row g10 mt16 wrap-f">
                        <button type="submit" class="btn btn-red"><svg class="ic ic16"><use href="#i-send"/></svg> ثبت درخواست مرجوعی</button>
                        <a href="{{ route('front.orders.show', $order) }}" class="btn btn-ghost"><svg class="ic ic16"><use href="#i-x"/></svg> انصراف</a>
                    </div>
                </form>
            </div>
        </div>

        <aside class="od-aside">
            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-coins"/></svg> جزئیات مبلغ بازگشتی</h3>
                <div class="od-sumrow"><span>مبلغ محصول (با تخفیف)</span><b>{{ vitrin_fa_num(number_format($orderItem->price * $orderItem->quantity)) }} تومان</b></div>

                @if($paymentType === 'cash')
                    {{-- سفارش نقدی --}}
                    <div class="od-sumrow"><span>بازگشت به کیف پول</span><b class="green">{{ vitrin_fa_num(number_format($walletRefund)) }} تومان</b></div>
                @elseif($paymentType === 'credit')
                    {{-- سفارش اعتباری --}}
                    <div class="od-sumrow"><span>بازگشت به کیف پول (پرداخت‌شده شما)</span><b class="green">{{ vitrin_fa_num(number_format($walletRefund)) }} تومان</b></div>
                    <div class="od-sumrow"><span>بازگشت به اعتبار (مسترد شده)</span><b>{{ vitrin_fa_num(number_format($creditRestore)) }} تومان</b></div>
                @elseif($paymentType === 'installment')
                    {{-- سفارش اقساطی --}}
                    <div class="od-sumrow"><span>بازگشت به کیف پول (پرداخت‌شده شما)</span><b class="green">{{ vitrin_fa_num(number_format($walletRefund)) }} تومان</b></div>
                @endif

                <div class="od-sumrow"><span>هزینه ارسال</span><b class="sub">قابل بازگشت نیست</b></div>
                <div class="od-sumrow total"><span>مبلغ کل قابل برگشت</span><b class="red">{{ vitrin_fa_num(number_format($totalRefund)) }} تومان</b></div>
            </div>

            @if($paymentType !== 'cash')
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-info"/></svg> نکته مهم درباره سفارشات {{ $ptInfo['label'] }}</h3>
                    <ul style="list-style:none;padding:0;margin:0;font-size:10.5px;font-weight:700;color:var(--sub);line-height:2.2">
                        @if($paymentType === 'credit')
                            <li>• مبلغ پرداخت‌شده شما (قسط اول + اقساط پرداخت‌شده) × سهم این آیتم به کیف پول شما برمی‌گردد.</li>
                            <li>• اعتبار استفاده‌شده برای این آیتم به حساب اعتباری شما برمی‌گردد.</li>
                            <li>• اقساط پرداخت‌نشده باقی می‌مانند و باید آن‌ها را پرداخت کنید.</li>
                        @elseif($paymentType === 'installment')
                            <li>• مبلغ پرداخت‌شده شما (پیش‌پرداخت + اقساط پرداخت‌شده) × سهم این آیتم به کیف پول شما برمی‌گردد.</li>
                            <li>• اقساط پرداخت‌نشده باقی می‌مانند و باید آن‌ها را پرداخت کنید.</li>
                        @endif
                        <li>• هزینه ارسال هرگز قابل بازگشت نیست.</li>
                    </ul>
                </div>
            @endif
        </aside>
    </div>

@endsection
