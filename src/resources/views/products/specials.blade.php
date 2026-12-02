@extends('front::layouts.master', ['title' => 'محصولات ویژه'])

@section('content')
    @php
        /* VITRIN — صفحهٔ شگفت‌انگیز (amazing.html قالب):
           تایمر بزرگ hero + گرید محصولات ویژهٔ واقعی کنترلر (special)
           با کارت آمادهٔ قالب (withTimer) + صفحه‌بندی */
        $vitLeft = 0;
        if ($products->count()) {
            $vitFirst = $products->first();
            if ($vitFirst->isSpecial() && $vitFirst->special_end_date) {
                $vitLeft = now()->diffInSeconds($vitFirst->special_end_date, false);
            }
        }
        $vitCrumbs = [
            ['t' => 'محصولات', 'u' => route('front.products.index')],
            ['t' => 'شگفت‌انگیز', 'u' => null],
        ];
    @endphp
    @include('front::partials.vitrin-breadcrumbs')

    <div class="wrap wrap-shop">

        {{-- هدر شگفت‌انگیز + شمارش معکوس واقعی (پایان ویژهٔ اولین کالا) --}}
        <section class="amz-hero reveal" style="margin-top:16px">
            <div class="ah-row">
                <span class="ah-flame"><svg class="ic ic26" style="width:26px;height:26px;color:var(--gold)"><use href="#i-flame"/></svg></span>
                <div>
                    <div class="ah-t">پیشنهادهای شگفت‌انگیز</div>
                    <div class="ah-s">تخفیف‌های واقعی و محدود؛ هر ساعت تازه می‌شود و موجودی با سرعت تمام می‌شود</div>
                </div>
                @if($vitLeft > 0)
                    <div class="ah-timer">
                        <span class="lbl">زمان باقی‌مانده:</span>
                        <div class="cd" data-countdown="{{ $vitLeft }}">
                            <span class="cd-h">۰۰</span><span class="cd-m">۰۰</span><span class="cd-s">۰۰</span>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <div class="amz-note reveal" style="margin-top:14px">
            <svg class="ic ic18"><use href="#i-info"/></svg>
            <span>هر پیشنهاد فقط تا پایان شمارش معکوس یا اتمام موجودی معتبر است؛ قیمت‌ها همان لحظه به‌روز هستند.</span>
        </div>

        @if($products->count())
            {{-- شبکه پیشنهادهای شگفت‌انگیز — کارت آمادهٔ قالب با تایمر هر کالا --}}
            <section class="amz-grid reveal" style="margin-top:16px">
                @foreach($products as $product)
                    @include('front::partials.product-card', ['product' => $product, 'withTimer' => true])
                @endforeach
            </section>

            @include('front::partials.vitrin-pagination', ['paginator' => $products->appends(request()->all())])
        @else
            <section class="sec reveal">
                <div class="empty-state">
                    <div class="eico"><svg class="ic ic32"><use href="#i-flame"/></svg></div>
                    <div class="fs14 fw8">فعلاً پیشنهاد شگفت‌انگیزی نداریم!</div>
                    <p class="fs12 sub mt8">سر بزنید؛ هر ساعت پیشنهادهای تازه اضافه می‌شود.</p>
                </div>
            </section>
        @endif

    </div>
@endsection
