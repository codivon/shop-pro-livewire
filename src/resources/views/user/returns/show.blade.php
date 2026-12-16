@extends('front::user.layouts.master')

@section('pf-title', 'جزئیات مرجوعی')

@section('panel')

    {{-- جزئیات مرجوعی — زبان کارت‌های پنل قالب NEXSU + همهٔ دیتای قدیمی (روند بررسی/تفکیک مبالغ/تصاویر/لغو)
         قلاب tk-tl (تایم‌لاین) عیناً حفظ شده --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-eye"/></svg></span> جزئیات مرجوعی {{ nexus_fa_num($returnRequest->id) }}</h1>
            <p class="nx-page-sub">روند بررسی و جزئیات مبلغ بازگشتی این درخواست</p>
        </div>
        <a href="{{ route('front.returns.index') }}" class="nx-btn nx-btn--ghost nx-btn--sm"><svg width="14" height="14"><use href="#i-chevr"/></svg> بازگشت به مرجوعی‌ها</a>
    </div>

    @if(session('success'))
        <div class="qa-box a mb16"><svg class="ic"><use href="#i-check"/></svg><span>{{ session('success') }}</span></div>
    @endif

    @php
        $statusInfo = \App\Models\ReturnRequest::statusLabels()[$returnRequest->status] ?? ['label' => $returnRequest->status, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-clock', 'badge' => 'nx-badge--line'];
        $item = $returnRequest->orderItem;
        $ptInfo = \App\Models\ReturnRequest::paymentTypeLabels()[$returnRequest->payment_type] ?? ['label' => $returnRequest->payment_type, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'nx-badge--line'];
    @endphp

    <div class="nx-detail-grid mt16">
        <div>

            <div class="nx-card nx-card-pad mb16">
                <div class="nxu-cardtitle">
                    <svg width="16" height="16"><use href="#i-refresh"/></svg> مرجوعی {{ nexus_fa_num($returnRequest->id) }}
                    <span class="nx-badge {{ $statusInfo['badge'] ?? 'nx-badge--line' }}" style="margin-inline-start:auto">{{ $statusInfo['label'] }}</span>
                </div>

                {{-- Product Info --}}
                <div class="nx-order-item" style="border:0;padding:10px 0">
                    @if($item?->product?->image)
                        <img src="{{ asset($item->product->image) }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                    @else
                        <img src="{{ asset('/no-image-product.svg') }}" alt="{{ $item?->title ?? '' }}">
                    @endif
                    <div style="flex:1;min-width:0">
                        <span style="font-size:12.5px;font-weight:800;display:block;line-height:1.7">{{ $item?->title ?? '—' }}</span>
                        <div class="flex aic g6" style="flex-wrap:wrap;margin-top:6px">
                            <span class="nx-badge nx-badge--line">سفارش {{ nexus_fa_num($returnRequest->order_id) }}</span>
                            <span class="nx-badge nx-badge--line">تعداد: {{ nexus_fa_num($item?->quantity ?? 0) }}</span>
                            <span class="nx-badge {{ $ptInfo['badge'] ?? 'nx-badge--line' }}">{{ $ptInfo['label'] }}</span>
                        </div>
                    </div>
                </div>

                {{-- Info Grid --}}
                <div class="nxu-sumrow"><span>دلیل مرجوعی</span><b>{{ $returnRequest->reason?->title ?? '—' }}</b></div>
                <div class="nxu-sumrow"><span>مبلغ محصول</span><b class="nx-num">{{ nexus_fa_num(number_format($returnRequest->total_item_amount)) }} تومان</b></div>
                <div class="nxu-sumrow"><span>تاریخ درخواست</span><b>{{ nexus_fa_num(jdate($returnRequest->created_at)->format('%d %B %Y H:i')) }}</b></div>
            </div>

            {{-- Description --}}
            @if($returnRequest->description)
                <div class="nx-card nx-card-pad mb16">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-chat"/></svg> توضیحات شما</div>
                    <p style="font-size:12.5px;color:var(--text-2);line-height:2.1;margin:0">{{ $returnRequest->description }}</p>
                </div>
            @endif

            {{-- Images --}}
            @if($returnRequest->images->count())
                <div class="nx-card nx-card-pad mb16">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-cam"/></svg> تصاویر ارسالی ({{ nexus_fa_num($returnRequest->images->count()) }})</div>
                    <div class="flex g8 mt8" style="flex-wrap:wrap">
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

        <aside style="display:flex;flex-direction:column;gap:16px">
            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-wallet"/></svg> جزئیات مبلغ بازگشتی</div>
                <div class="nxu-sumrow"><span>مبلغ محصول (با تخفیف)</span><b class="nx-num">{{ nexus_fa_num(number_format($returnRequest->total_item_amount)) }} تومان</b></div>

                @if($returnRequest->wallet_refund_amount > 0)
                    <div class="nxu-sumrow"><span>بازگشت به کیف پول</span><b class="nxu-green nx-num">{{ nexus_fa_num(number_format($returnRequest->wallet_refund_amount)) }} تومان</b></div>
                @endif

                @if($returnRequest->credit_restore_amount > 0)
                    <div class="nxu-sumrow"><span>بازگشت به اعتبار</span><b class="nx-num">{{ nexus_fa_num(number_format($returnRequest->credit_restore_amount)) }} تومان</b></div>
                @endif

                <div class="nxu-sumrow"><span>هزینه ارسال</span><b class="text-muted">قابل بازگشت نیست</b></div>
                <div class="nxu-sumrow grand"><span style="font-weight:800">مبلغ کل قابل برگشت</span><b class="nx-num">{{ nexus_fa_num(number_format($returnRequest->refund_amount)) }} تومان</b></div>
            </div>

            @if($returnRequest->payment_type !== 'cash')
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-help"/></svg> سفارش {{ $ptInfo['label'] }}</div>
                    <ul class="nx-rules">
                        @if($returnRequest->payment_type === 'credit')
                            <li>مبلغ پرداخت‌شده شما (قسط اول + اقساط پرداخت‌شده) به کیف پول برمی‌گردد.</li>
                            <li>اعتبار استفاده‌شده برای این آیتم به حساب اعتباری شما برمی‌گردد.</li>
                        @elseif($returnRequest->payment_type === 'installment')
                            <li>مبلغ پرداخت‌شده شما (پیش‌پرداخت + اقساط پرداخت‌شده) به کیف پول برمی‌گردد.</li>
                        @endif
                        <li>هزینه ارسال قابل بازگشت نیست.</li>
                    </ul>
                </div>
            @endif

            {{-- Timeline — روند بررسی — همان دیتای قدیمی با قلاب tk-tl پنل --}}
            <div class="nx-card nx-card-pad">
                <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-clock"/></svg> روند بررسی</div>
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
                            <span><b>{{ $step['label'] }}</b><small>{{ nexus_fa_num(jdate($step['date'])->format('%d %B %Y H:i')) }}</small></span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Actions — ثبت ارسال محصول (mark-shipped) + لغو درخواست — همان فرم‌های قدیمی --}}
            @if($returnRequest->isApproved())
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-truck"/></svg> محصول را ارسال کردم</div>
                    <p class="text-muted" style="font-size:10.5px;font-weight:700;line-height:2.2;margin:6px 0 0">پس از تایید اولیه، محصول را با پست/باربری برای انبار اوپا ارسال کنید و کد رهگیری را ثبت کنید.</p>
                    <form action="{{ route('front.returns.mark_shipped', $returnRequest) }}" method="POST" onsubmit="return confirm('آیا محصول را برای انبار ارسال کرده‌اید؟')">
                        @csrf
                        <div class="nxu-field mt10">
                            <label for="return-tracking">کد رهگیری مرسوله <span class="text-muted">(اختیاری)</span></label>
                            <input type="text" name="tracking_code" id="return-tracking" class="nx-input" inputmode="numeric" maxlength="50" placeholder="مثلاً کد رهگیری پست یا باربری">
                        </div>
                        <div class="nxu-field mt10">
                            <label for="return-desc2">توضیحات <span class="text-muted">(اختیاری)</span></label>
                            <textarea name="description" id="return-desc2" class="nx-input" rows="3" maxlength="500" placeholder="اگر نکته‌ای دربارهٔ ارسال محصول دارید بنویسید..."></textarea>
                        </div>
                        <button type="submit" class="nx-btn nx-btn--primary nx-btn--block mt10"><svg width="16" height="16"><use href="#i-truck"/></svg> ثبت ارسال محصول</button>
                    </form>
                </div>
            @endif

            @if($returnRequest->canBeCancelled())
                <div class="nx-card nx-card-pad">
                    <div class="nxu-cardtitle"><svg width="16" height="16"><use href="#i-x"/></svg> اقدامات</div>
                    <form action="{{ route('front.returns.cancel', $returnRequest) }}" method="POST" onsubmit="return confirm('آیا از لغو درخواست مرجوعی مطمئن هستید؟')">
                        @csrf
                        <button type="submit" class="nx-btn nx-btn--ghost nx-btn--block" style="color:var(--red)"><svg width="16" height="16"><use href="#i-x"/></svg> لغو درخواست</button>
                    </form>
                </div>
            @endif
        </aside>
    </div>

@endsection
