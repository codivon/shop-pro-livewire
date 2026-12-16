{{-- جزئیات تراکنش کیف پول — بارگذاری آجاکسی در مودال (rv-body قلاب پنل) — زبان کارت‌های قالب NEXSU --}}
<div class="nx-card nx-card-pad" style="border:0">
    <div class="nxu-sumrow"><span>آیدی</span><b>{{ nexus_fa_num($history->id) }}</b></div>
    <div class="nxu-sumrow"><span>مبلغ</span><b class="nx-num">{{ nexus_fa_num(number_format($history->amount)) }} تومان</b></div>
    <div class="nxu-sumrow">
        <span>نوع تراکنش</span>
        <b>
            @if($history->withdraw)
                برداشت وجه <span class="nx-badge nx-badge--red">برداشت</span>
            @elseif ($history->type == 'deposit')
                افزایش اعتبار <span class="nx-badge nx-badge--green">واریز</span>
            @else
                کاهش اعتبار <span class="nx-badge nx-badge--line">کسر</span>
            @endif
        </b>
    </div>
    <div class="nxu-sumrow"><span>تاریخ تراکنش</span><b>{{ nexus_fa_num(jdate($history->created_at)) }}</b></div>
    <div class="nxu-sumrow">
        <span>وضعیت</span>
        <b>
            @if($history->status == 'success')
                <span class="nx-badge nx-badge--green">موفق</span>
                @if($history->withdraw)
                    @if($history->status_pay=="waiting")
                        <span class="nx-badge nx-badge--amber">در انتظار پرداخت</span>
                    @elseif($history->status_pay=="pay")
                        <span class="nx-badge nx-badge--green">پرداخت شده</span>
                    @elseif($history->status_pay=="unpay")
                        <span class="nx-badge nx-badge--red">پرداخت نشده</span>
                    @endif
                @endif
            @else
                <span class="nx-badge nx-badge--red">ناموفق</span>
            @endif
        </b>
    </div>

    @if($history->status_pay=="pay" and $history->trackingId!=null)
        <div class="nxu-sumrow"><span>شماره پیگیری (تراکنش)</span><b class="nx-num">{{ nexus_fa_num($history->trackingId) }}</b></div>
    @endif

    @if ($history->transaction)
        <div class="nxu-sumrow"><span>شماره تراکنش</span><b class="nx-num">{{ nexus_fa_num($history->transaction->transId) }}</b></div>
        <div class="nxu-sumrow"><span>شماره پیگیری</span><b class="nx-num">{{ nexus_fa_num($history->transaction->traceNumber) }}</b></div>
    @endif

    @if ($history->order)
        <div class="nxu-sumrow"><span>شماره سفارش</span><b><a target="_blank" href="{{ route('front.orders.show', ['order' => $history->order]) }}" class="volt">{{ nexus_fa_num($history->order->id) }}</a></b></div>
    @endif

    <div class="nxu-sumrow"><span>توضیحات</span><b style="text-align:end">{!! $history->description !!}</b></div>
</div>
