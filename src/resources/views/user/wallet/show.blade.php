{{-- جزئیات تراکنش کیف پول — بارگذاری آجاکسی در مودال (rv-body) — مارک‌آپ قالب ویترین --}}
<div class="od-acard" style="border:0">
    <div class="od-sumrow"><span>آیدی</span><b>{{ vitrin_fa_num($history->id) }}</b></div>
    <div class="od-sumrow"><span>مبلغ</span><b>{{ vitrin_fa_num(number_format($history->amount)) }} تومان</b></div>
    <div class="od-sumrow">
        <span>نوع تراکنش</span>
        <b>
            @if($history->withdraw)
                برداشت وجه <span class="badge b-soft-red">برداشت</span>
            @elseif ($history->type == 'deposit')
                افزایش اعتبار <span class="badge b-soft-green">واریز</span>
            @else
                کاهش اعتبار <span class="badge b-soft-ink">کسر</span>
            @endif
        </b>
    </div>
    <div class="od-sumrow"><span>تاریخ تراکنش</span><b>{{ vitrin_fa_num(jdate($history->created_at)) }}</b></div>
    <div class="od-sumrow">
        <span>وضعیت</span>
        <b>
            @if($history->status == 'success')
                <span class="badge b-soft-green">موفق</span>
                @if($history->withdraw)
                    @if($history->status_pay=="waiting")
                        <span class="badge b-soft-gold">در انتظار پرداخت</span>
                    @elseif($history->status_pay=="pay")
                        <span class="badge b-soft-green">پرداخت شده</span>
                    @elseif($history->status_pay=="unpay")
                        <span class="badge b-soft-red">پرداخت نشده</span>
                    @endif
                @endif
            @else
                <span class="badge b-soft-red">ناموفق</span>
            @endif
        </b>
    </div>

    @if($history->status_pay=="pay" and $history->trackingId!=null)
        <div class="od-sumrow"><span>شماره پیگیری (تراکنش)</span><b>{{ vitrin_fa_num($history->trackingId) }}</b></div>
    @endif

    @if ($history->transaction)
        <div class="od-sumrow"><span>شماره تراکنش</span><b>{{ vitrin_fa_num($history->transaction->transId) }}</b></div>
        <div class="od-sumrow"><span>شماره پیگیری</span><b>{{ vitrin_fa_num($history->transaction->traceNumber) }}</b></div>
    @endif

    @if ($history->order)
        <div class="od-sumrow"><span>شماره سفارش</span><b><a target="_blank" href="{{ route('front.orders.show', ['order' => $history->order]) }}" style="color:var(--red)">{{ vitrin_fa_num($history->order->id) }}</a></b></div>
    @endif

    <div class="od-sumrow"><span>توضیحات</span><b style="text-align:end">{!! $history->description !!}</b></div>
</div>
