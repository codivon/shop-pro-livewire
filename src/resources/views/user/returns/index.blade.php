@extends('front::user.layouts.master')

@section('pf-title', 'مرجوعی‌های من')

@section('panel')

    {{-- مرجوعی‌های من — زبان کارت‌های پنل قالب NEXSU + دیتای واقعی قدیمی --}}
    <div class="nx-page-head">
        <div>
            <h1><span class="nxu-ico"><svg width="19" height="19"><use href="#i-refresh"/></svg></span> مرجوعی‌های من</h1>
            <p class="nx-page-sub">پیگیری درخواست‌های مرجوعی و بازگشت مبالغ</p>
        </div>
    </div>

    @if(session('success'))
        <div class="qa-box a mb16"><svg class="ic"><use href="#i-check"/></svg><span><b>{{ session('success') }}</b></span></div>
    @endif

    @if($returns->count())
        @foreach($returns as $return)
            @php
                $statusInfo = \App\Models\ReturnRequest::statusLabels()[$return->status] ?? ['label' => $return->status, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-clock', 'badge' => 'nx-badge--line'];
                $ptInfo = \App\Models\ReturnRequest::paymentTypeLabels()[$return->payment_type] ?? ['label' => $return->payment_type, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'nx-badge--line'];
            @endphp
            <div class="nx-card nx-card-pad mb16">
                <div class="nxu-cardtitle">
                    <svg width="16" height="16"><use href="#i-refresh"/></svg>
                    مرجوعی {{ nexus_fa_num($return->id) }} — سفارش
                    <a href="{{ route('front.orders.show', $return->order_id) }}" class="volt">{{ nexus_fa_num($return->order_id) }}</a>
                    <span class="nx-badge {{ $statusInfo['badge'] ?? 'nx-badge--line' }}" style="margin-inline-start:auto">{{ $statusInfo['label'] }}</span>
                </div>
                <div class="flex aic jbc g8" style="flex-wrap:wrap">
                    <div class="text-muted" style="font-size:11px;font-weight:700;min-width:0">
                        @if($return->orderItem?->product)
                            <a href="{{ route('front.products.show', $return->orderItem->product) }}" style="color:var(--text)">{{ \Illuminate\Support\Str::limit($return->orderItem->product->title, 40) }}</a>
                        @else
                            —
                        @endif
                        <span class="flex g6 mt8" style="flex-wrap:wrap">
                            <span class="nx-badge {{ $ptInfo['badge'] ?? 'nx-badge--line' }}">{{ $ptInfo['label'] }}</span>
                            <span>دلیل: {{ $return->reason?->title ?? '—' }}</span>
                            <span>{{ nexus_fa_num(jdate($return->created_at)->format('%d %B %Y')) }}</span>
                        </span>
                    </div>
                    <div style="text-align:end;min-width:220px">
                        <div class="nxu-sumrow"><span>مبلغ کل</span><b class="nx-num">{{ nexus_fa_num(number_format($return->refund_amount)) }} تومان</b></div>
                        <div class="nxu-sumrow"><span>بازگشت به کیف پول</span><b class="nxu-green">@if($return->wallet_refund_amount > 0){{ nexus_fa_num(number_format($return->wallet_refund_amount)) }} تومان@else—@endif</b></div>
                        <div class="nxu-sumrow"><span>بازگشت اعتبار</span><b>@if($return->credit_restore_amount > 0){{ nexus_fa_num(number_format($return->credit_restore_amount)) }} تومان@else—@endif</b></div>
                        <a href="{{ route('front.returns.show', $return) }}" class="nx-btn nx-btn--ghost nx-btn--sm mt8">جزئیات <svg width="14" height="14"><use href="#i-chevl"/></svg></a>
                    </div>
                </div>
            </div>
        @endforeach

        @include('front::partials.nexus-pagination', ['paginator' => $returns])
    @else
        <div class="nx-empty nx-card">
            <svg><use href="#i-refresh"/></svg>
            <h6 style="font-size:13px;font-weight:800;margin-top:10px">هیچ درخواست مرجوعی ثبت نشده است</h6>
            <p style="font-size:11.5px;margin-top:6px">از صفحهٔ جزئیات هر سفارش می‌توانید برای کالای تحویل‌شده درخواست مرجوعی ثبت کنید.</p>
            <a href="{{ route('front.orders.index') }}" class="nx-btn nx-btn--primary nx-btn--sm mt16">سفارش‌های من</a>
        </div>
    @endif

@endsection
