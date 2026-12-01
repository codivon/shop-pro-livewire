{{-- گرید محصولات شماره‌دار (products-row) — ویجت‌ساز وبلاگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: کارت شماره‌دار با کلاس‌های عمومی قالب (.card + .row + شمارهٔ مونواسپیس
     به سبک .trendrow) — حفظ منطق قدیمی: شمارهٔ ردیف + تصویر + عنوان + لینک محصول --}}
@php
    $variables = get_widget($widget);
    $products  = $variables['products'];
@endphp

@if ($products->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-zap"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'پیشنهاد شگفت انگیز') }}</h2>
                        <div class="sec-sub">منتخبِ این هفتهٔ مجله</div>
                    </div>
                </div>
                @if ($widget->option('link'))
                    <a class="sec-more" href="{{ $widget->option('link') }}">
                        {{ $widget->option('link_title', 'مشاهده همه') }} <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            <div class="grid gc4">
                @foreach ($products as $product)
                    <a class="card p12" href="{{ route('front.products.show', ['product' => $product]) }}"
                       style="display:flex;align-items:center;gap:12px" aria-label="{{ $product->title }}">
                        {{-- شمارهٔ ردیف (منطق قدیمی $loop->iteration) با ارقام فارسی --}}
                        <span style="font-size:18px;font-weight:900;color:var(--red);font-family:ui-monospace,monospace;flex-shrink:0;min-width:24px;text-align:center">
                            {{ vitrin_fa_num($loop->iteration) }}
                        </span>
                        <img src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                             alt="{{ $product->image_alt ?: $product->title }}" loading="lazy" decoding="async"
                             style="width:64px;height:64px;object-fit:contain;flex-shrink:0">
                        <span class="fs12 fw8 clamp2 grow" style="line-height:1.9">{{ $product->title }}</span>
                        <svg class="ic ic16 sub" style="flex-shrink:0"><use href="#i-chevl"/></svg>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
