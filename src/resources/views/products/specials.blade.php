@extends('front::layouts.master', ['title' => 'محصولات ویژه'])

@section('content')
    @php
        /* NexusTheme — صفحهٔ شگفت‌انگیز (amazing.html قالب NEXSU):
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
    @include('front::partials.nexus-breadcrumbs')

    <div class="nx-container">

        {{-- هدر شگفت‌انگیز + شمارش معکوس واقعی (پایان ویژهٔ اولین کالا) --}}
        <section class="nx-amz-hero" style="margin-top:16px" data-reveal>
            <span class="nx-amz-flame-lg"><svg><use href="#i-flame"/></svg></span>
            <div>
                <div class="nx-amz-t">پیشنهادهای شگفت‌انگیز</div>
                <div class="nx-amz-s">تخفیف‌های واقعی و محدود؛ هر ساعت تازه می‌شود و موجودی با سرعت تمام می‌شود</div>
            </div>
            @if($vitLeft > 0)
                <div class="nx-amz-timer">
                    <span class="lbl">زمان باقی‌مانده:</span>
                    <div class="nx-countdown nx-countdown--volt" data-countdown="{{ $vitLeft }}" dir="ltr">
                        <span class="nx-cd-cell"><b class="cd-h">۰۰</b><span>ساعت</span></span>
                        <span class="nx-cd-cell"><b class="cd-m">۰۰</b><span>دقیقه</span></span>
                        <span class="nx-cd-cell"><b class="cd-s">۰۰</b><span>ثانیه</span></span>
                    </div>
                </div>
            @endif
        </section>

        <div class="nx-amz-note" style="margin-top:14px" data-reveal>
            <svg><use href="#i-help"/></svg>
            <span>هر پیشنهاد فقط تا پایان شمارش معکوس یا اتمام موجودی معتبر است؛ قیمت‌ها همان لحظه به‌روز هستند.</span>
        </div>

        @if($products->count())
            {{-- شبکه پیشنهادهای شگفت‌انگیز — کارت آمادهٔ قالب با تایمر هر کالا --}}
            <section class="mt24" data-reveal>
                <div class="nx-pgrid nx-pgrid--wide">
                    @foreach($products as $product)
                        @include('front::partials.product-card', ['product' => $product, 'withTimer' => true])
                    @endforeach
                </div>
            </section>

            @include('front::partials.nexus-pagination', ['paginator' => $products->appends(request()->all())])
        @else
            <section class="mt24">
                <div class="nx-empty">
                    <svg><use href="#i-flame"/></svg>
                    <b>فعلاً پیشنهاد شگفت‌انگیزی نداریم!</b>
                    <p>سر بزنید؛ هر ساعت پیشنهادهای تازه اضافه می‌شود.</p>
                </div>
            </section>
        @endif

    </div>
@endsection
