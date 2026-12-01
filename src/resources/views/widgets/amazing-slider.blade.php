{{-- ویجت شگفت‌انگیز (W-03 قالب ویترین)
     کارت‌های محور .amazing با تایمر data-countdown (قرارداد initCountdowns theme.js) --}}
@php
    $variables = get_widget($widget);
    $amazing_products = $variables['amazing_products'] ?? collect();

    $vitLeft = now()->diffInSeconds($amazing_products->isNotEmpty() && optional($amazing_products->first())->isSpecial() && optional($amazing_products->first())->special_end_date
        ? $amazing_products->first()->special_end_date : now()->endOfDay(), false);
@endphp
@if(count($amazing_products))
    <section class="sec reveal">
      <div class="wrap">
        <div class="amazing">
          <div class="amz-head">
            <div class="row g10">
              <span class="amz-logo"><svg class="ic ic24 gold"><use href="#i-flame"/></svg> {{ $widget->option('title', 'شگفت‌انگیز') }}</span>
              <span class="badge b-orange"><span class="live-dot" style="width:6px;height:6px;border-radius:50%;background:#fff;display:inline-block"></span> زنده</span>
            </div>
            @if($vitLeft > 0)
              <div class="timer" data-countdown="{{ $vitLeft }}" dir="ltr"><span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span></div>
            @endif
          </div>
          <div class="amz-track">
            @foreach($amazing_products as $product)
              @php
                  $vitNew = $product->getLowestPrice(true);
                  $vitOld = $product->getLowestDiscount(true);
                  $vitOff = $product->discount;
                  $vitStock = (int) ($product->lowestPrice->stock ?? 0);
                  /* فالبک قرارداد قدیمی: قیمت عددی نیست → رشتهٔ فرمت‌شدهٔ خود مدل */
                  $vitNewText = $vitNew !== null
                      ? vitrin_fa_num(number_format($vitNew))
                      : vitrin_fa_num($product->getLowestPrice());
              @endphp
              <a class="amz-item" href="{{ route('front.products.show', ['product' => $product]) }}">
                <img src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                     @if(!$loop->first) loading="lazy" decoding="async" @endif
                     alt="{{ $product->image_alt ?: $product->title }}">
                @if($vitOff && $vitOff > 0)
                  <span class="aoff">٪{{ vitrin_fa_num($vitOff) }}</span>
                @endif
                <div class="an">{{ $product->title }}</div>
                <div class="aprice">
                  @if($vitNew !== null && $vitOld && $vitOld > $vitNew)
                    <span class="aold">{{ vitrin_fa_num(number_format($vitOld)) }}</span>
                  @endif
                  <span class="anew">{{ $vitNewText }} <small>تومان</small></span>
                </div>
                <div class="aleft mt6">{{ $vitStock > 0 && $vitStock <= 5 ? 'فقط ' . vitrin_fa_num($vitStock) . ' عدد' : '' }}</div>
                <div class="stock" style="margin-top:6px;width:100%"><i style="width:{{ $vitStock > 0 ? min(85, max(30, 100 - $vitStock * 6)) : 100 }}%"></i></div>
              </a>
            @endforeach
          </div>
          <div class="amz-foot">
            <a class="amz-all" href="{{ route('front.products.specials') }}">مشاهده همه شگفت‌انگیزها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            <div class="dots"><i class="on"></i><i></i><i></i></div>
          </div>
        </div>
      </div>
    </section>
@endif
