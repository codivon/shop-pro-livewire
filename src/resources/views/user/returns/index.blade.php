@extends('front::user.layouts.master')

@section('pf-title', 'مرجوعی‌های من')

@section('panel')

    {{-- مرجوعی‌های من — مارک‌آپ پنل قالب ویترین + دیتای واقعی قدیمی --}}
    <div class="pf-head">
        <span class="tico"><svg class="ic ic20"><use href="#i-refresh"/></svg></span>
        <div>
            <h2>مرجوعی‌های من</h2>
            <p>پیگیری درخواست‌های مرجوعی و بازگشت مبالغ</p>
        </div>
    </div>

    @if(session('success'))
        <div class="qa-box a mb12"><svg class="ic"><use href="#i-checkc"/></svg><span><b>{{ session('success') }}</b></span></div>
    @endif

    @if($returns->count())
        @foreach($returns as $return)
            @php
                $statusInfo = \App\Models\ReturnRequest::statusLabels()[$return->status] ?? ['label' => $return->status, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-clock', 'badge' => 'b-soft-ink'];
                $ptInfo = \App\Models\ReturnRequest::paymentTypeLabels()[$return->payment_type] ?? ['label' => $return->payment_type, 'color' => '#6b7280', 'bg' => '#f3f4f6', 'icon' => 'i-card', 'badge' => 'b-soft-ink'];
            @endphp
            <div class="od-acard">
                <h3>
                    <svg class="ic ic16"><use href="#i-refresh"/></svg>
                    مرجوعی {{ vitrin_fa_num($return->id) }} — سفارش
                    <a href="{{ route('front.orders.show', $return->order_id) }}" style="color:var(--red)">{{ vitrin_fa_num($return->order_id) }}</a>
                    <span class="badge {{ $statusInfo['badge'] ?? 'b-soft-ink' }} ms-auto">{{ $statusInfo['label'] }}</span>
                </h3>
                <div class="row between g10 wrap-f">
                    <div class="fs11 fw7 sub">
                        @if($return->orderItem?->product)
                            <a href="{{ route('front.products.show', $return->orderItem->product) }}" style="color:var(--ink)">{{ \Illuminate\Support\Str::limit($return->orderItem->product->title, 40) }}</a>
                        @else
                            —
                        @endif
                        <span class="row g6 mt8 wrap-f">
                            <span class="badge {{ $ptInfo['badge'] ?? 'b-soft-ink' }}">{{ $ptInfo['label'] }}</span>
                            <span>دلیل: {{ $return->reason?->title ?? '—' }}</span>
                            <span>{{ vitrin_fa_num(jdate($return->created_at)->format('%d %B %Y')) }}</span>
                        </span>
                    </div>
                    <div style="text-align:end">
                        <div class="od-sumrow"><span>مبلغ کل</span><b>{{ vitrin_fa_num(number_format($return->refund_amount)) }} تومان</b></div>
                        <div class="od-sumrow"><span>بازگشت به کیف پول</span><b class="green">@if($return->wallet_refund_amount > 0){{ vitrin_fa_num(number_format($return->wallet_refund_amount)) }} تومان@else—@endif</b></div>
                        <div class="od-sumrow"><span>بازگشت اعتبار</span><b>@if($return->credit_restore_amount > 0){{ vitrin_fa_num(number_format($return->credit_restore_amount)) }} تومان@else—@endif</b></div>
                        <a href="{{ route('front.returns.show', $return) }}" class="btn btn-ghost btn-sm mt8">جزئیات <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                    </div>
                </div>
            </div>
        @endforeach

        @include('front::partials.vitrin-pagination', ['paginator' => $returns])
    @else
        <div class="ot-empty card r18">
            <svg class="ic"><use href="#i-refresh"/></svg>
            <h6 class="fs13 fw9" style="margin-top:10px">هیچ درخواست مرجوعی ثبت نشده است</h6>
            <p class="fs11 fw7" style="margin-top:6px">از صفحهٔ جزئیات هر سفارش می‌توانید برای کالای تحویل‌شده درخواست مرجوعی ثبت کنید.</p>
            <a href="{{ route('front.orders.index') }}" class="btn btn-red btn-sm mt10">سفارش‌های من</a>
        </div>
    @endif

@endsection
