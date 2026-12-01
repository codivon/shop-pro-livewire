@extends('front::user.layouts.master')

@section('pf-title', 'جزئیات مرجوعی')

@section('panel')

    {{-- جزئیات مرجوعی — مارک‌آپ پنل قالب ویترین + همهٔ دیتای قدیمی (روند بررسی/تفکیک مبالغ/تصاویر/لغو) --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-eye"/></svg></span>
        <div>
            <h2>جزئیات مرجوعی {{ vitrin_fa_num($returnRequest->id) }}</h2>
            <p>روند بررسی و جزئیات مبلغ بازگشتی این درخواست</p>
        </div>
        <a href="{{ route('front.returns.index') }}" class="btn btn-ghost btn-sm ms-auto"><svg class="ic ic14"><use href="#i-arrowr"/></svg> بازگشت به مرجوعی‌ها</a>
    </div>

    @if(session('success'))
        <div class="qa-box a mb12"><svg class="ic"><use href="#i-checkc"/></svg><span>{{ session('success') }}</span></div>
    @endif

    @php
        $statusInfo = \App\Models\ReturnRequest::statusLabels()[$returnRequest->status] ?? ['label' => $returnRequest->status, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-clock', 'badge' => 'b-soft-ink'];
        $item = $returnRequest->orderItem;
        $ptInfo = \App\Models\ReturnRequest::paymentTypeLabels()[$returnRequest->payment_type] ?? ['label' => $returnRequest->payment_type, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'b-soft-ink'];
    @endphp

    <div class="od-grid">
        <div class="od-main">

            <div class="od-acard">
                <h3>
                    <svg class="ic ic16"><use href="#i-refresh"/></svg> مرجوعی {{ vitrin_fa_num($returnRequest->id) }}
                    <span class="badge {{ $statusInfo['badge'] ?? 'b-soft-ink' }} ms-auto">{{ $statusInfo['label'] }}</span>
                </h3>

                {{-- Product Info --}}
                <div class="od-prod" style="border:0;padding:10px 0">
                    @if($item?->product?->image)
                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                    @else
                        <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item?->title ?? '' }}">
                    @endif
                    <div class="od-pinfo">
                        <span class="od-pname">{{ $item?->title ?? '—' }}</span>
                        <div class="od-pmeta">
                            <span class="badge b-soft-ink">سفارش {{ vitrin_fa_num($returnRequest->order_id) }}</span>
                            <span class="badge b-soft-ink">تعداد: {{ vitrin_fa_num($item?->quantity ?? 0) }}</span>
                            <span class="badge {{ $ptInfo['badge'] ?? 'b-soft-ink' }}">{{ $ptInfo['label'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Info Grid --}}
                <div class="od-sumrow"><span>دلیل مرجوعی</span><b>{{ $returnRequest->reason?->title ?? '—' }}</b></div>
                <div class="od-sumrow"><span>مبلغ محصول</span><b>{{ vitrin_fa_num(number_format($returnRequest->total_item_amount)) }} تومان</b></div>
                <div class="od-sumrow"><span>تاریخ درخواست</span><b>{{ vitrin_fa_num(jdate($returnRequest->created_at)->format('%d %B %Y H:i')) }}</b></div>
            </div>

            {{-- Description --}}
            @if($returnRequest->description)
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-chat"/></svg> توضیحات شما</h3>
                    <p class="cbody">{{ $returnRequest->description }}</p>
                </div>
            @endif

            {{-- Images --}}
            @if($returnRequest->images->count())
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-image"/></svg> تصاویر ارسالی ({{ vitrin_fa_num($returnRequest->images->count()) }})</h3>
                    <div class="row g8 wrap-f mt8">
                        @foreach($returnRequest->images as $image)
                            <a href="{{ Storage::url($image->path) }}" target="_blank" style="display:inline-block">
                                <img src="{{ Storage::url($image->path) }}" alt="" style="width:84px;height:84px;object-fit:cover;border-radius:14px;border:1px solid var(--line)" loading="lazy" decoding="async">
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Admin Notes --}}
            @if($returnRequest->admin_notes)
                <div class="qa-box q"><svg class="ic"><use href="#i-shield"/></svg><span><b>یادداشت مدیریت:</b> {{ $returnRequest->admin_notes }}</span></div>
            @endif

            {{-- Rejection --}}
            @if($returnRequest->rejection_reason)
                <div class="qa-box" style="background:var(--red-soft);color:var(--red)"><svg class="ic"><use href="#i-x"/></svg><span><b>دلیل رد:</b> {{ $returnRequest->rejection_reason }}</span></div>
            @endif
        </div>

        <aside class="od-aside">
            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-coins"/></svg> جزئیات مبلغ بازگشتی</h3>
                <div class="od-sumrow"><span>مبلغ محصول (با تخفیف)</span><b>{{ vitrin_fa_num(number_format($returnRequest->total_item_amount)) }} تومان</b></div>

                @if($returnRequest->wallet_refund_amount > 0)
                    <div class="od-sumrow"><span>بازگشت به کیف پول</span><b class="green">{{ vitrin_fa_num(number_format($returnRequest->wallet_refund_amount)) }} تومان</b></div>
                @endif

                @if($returnRequest->credit_restore_amount > 0)
                    <div class="od-sumrow"><span>بازگشت به اعتبار</span><b>{{ vitrin_fa_num(number_format($returnRequest->credit_restore_amount)) }} تومان</b></div>
                @endif

                <div class="od-sumrow"><span>هزینه ارسال</span><b class="sub">قابل بازگشت نیست</b></div>
                <div class="od-sumrow total"><span>مبلغ کل قابل برگشت</span><b class="red">{{ vitrin_fa_num(number_format($returnRequest->refund_amount)) }} تومان</b></div>
            </div>

            @if($returnRequest->payment_type !== 'cash')
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-info"/></svg> سفارش {{ $ptInfo['label'] }}</h3>
                    <ul style="list-style:none;padding:0;margin:0;font-size:10.5px;font-weight:700;color:var(--sub);line-height:2.2">
                        @if($returnRequest->payment_type === 'credit')
                            <li>• مبلغ پرداخت‌شده شما (قسط اول + اقساط پرداخت‌شده) به کیف پول برمی‌گردد.</li>
                            <li>• اعتبار استفاده‌شده برای این آیتم به حساب اعتباری شما برمی‌گردد.</li>
                        @elseif($returnRequest->payment_type === 'installment')
                            <li>• مبلغ پرداخت‌شده شما (پیش‌پرداخت + اقساط پرداخت‌شده) به کیف پول برمی‌گردد.</li>
                        @endif
                        <li>• هزینه ارسال قابل بازگشت نیست.</li>
                    </ul>
                </div>
            @endif

            {{-- Timeline — روند بررسی — همان دیتای قدیمی با مارک‌آپ tk-tl قالب --}}
            <div class="od-acard">
                <h3><svg class="ic ic16"><use href="#i-clock"/></svg> روند بررسی</h3>
                @php
                    $timeline = [];
                    $timeline[] = ['label' => 'ثبت درخواست', 'date' => $returnRequest->created_at];
                    if ($returnRequest->approved_at) $timeline[] = ['label' => 'تایید اولیه', 'date' => $returnRequest->approved_at];
                    if ($returnRequest->received_at) $timeline[] = ['label' => 'محصول دریافت شد', 'date' => $returnRequest->received_at];
                    if ($returnRequest->completed_at) $timeline[] = ['label' => 'تایید نهایی و بازگشت وجه', 'date' => $returnRequest->completed_at];
                    if ($returnRequest->rejected_at) $timeline[] = ['label' => 'رد درخواست', 'date' => $returnRequest->rejected_at, 'rejected' => true];
                    if ($returnRequest->cancelled_at) $timeline[] = ['label' => 'لغو توسط کاربر', 'date' => $returnRequest->cancelled_at, 'rejected' => true];

                    $lastIndex = count($timeline) - 1;
                @endphp
                <div class="tk-tl">
                    @foreach($timeline as $index => $step)
                        <div class="tk-tl-item {{ $index === $lastIndex ? ($step['rejected'] ?? false ? 'now' : 'done') : 'done' }}">
                            <span class="tk-tl-dot"><svg class="ic"><use href="#i-{{ ($step['rejected'] ?? false) ? 'x' : 'check' }}"/></svg></span>
                            <span><b>{{ $step['label'] }}</b><small>{{ vitrin_fa_num(jdate($step['date'])->format('%d %B %Y H:i')) }}</small></span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Actions — ثبت ارسال محصول (mark-shipped) + لغو درخواست — همان فرم‌های قدیمی --}}
            @if($returnRequest->isApproved())
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-truck"/></svg> محصول را ارسال کردم</h3>
                    <p class="fs10 fw7 sub" style="line-height:2.2;margin:6px 0 0">پس از تایید اولیه، محصول را با پست/باربری برای انبار اوپا ارسال کنید و کد رهگیری را ثبت کنید.</p>
                    <form action="{{ route('front.returns.mark_shipped', $returnRequest) }}" method="POST" onsubmit="return confirm('آیا محصول را برای انبار ارسال کرده‌اید؟')">
                        @csrf
                        <div class="fcell mt10">
                            <div class="flabel">کد رهگیری مرسوله <span class="sub fw7">(اختیاری)</span></div>
                            <input type="text" name="tracking_code" class="inp wfull" style="height:46px;border-radius:13px" inputmode="numeric" maxlength="50" placeholder="مثلاً کد رهگیری پست یا باربری">
                        </div>
                        <div class="fcell mt10">
                            <div class="flabel">توضیحات <span class="sub fw7">(اختیاری)</span></div>
                            <textarea name="description" class="inp wfull" rows="3" maxlength="500" placeholder="اگر نکته‌ای دربارهٔ ارسال محصول دارید بنویسید..." style="height:auto;min-height:90px;padding:12px 14px;resize:vertical"></textarea>
                        </div>
                        <button type="submit" class="btn btn-red btn-block mt10"><svg class="ic ic16"><use href="#i-truck"/></svg> ثبت ارسال محصول</button>
                    </form>
                </div>
            @endif

            @if($returnRequest->canBeCancelled())
                <div class="od-acard">
                    <h3><svg class="ic ic16"><use href="#i-x"/></svg> اقدامات</h3>
                    <form action="{{ route('front.returns.cancel', $returnRequest) }}" method="POST" onsubmit="return confirm('آیا از لغو درخواست مرجوعی مطمئن هستید؟')">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-block" style="color:var(--red)"><svg class="ic ic16"><use href="#i-x"/></svg> لغو درخواست</button>
                    </form>
                </div>
            @endif
        </aside>
    </div>

@endsection
