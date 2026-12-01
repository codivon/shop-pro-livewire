{{-- ویجت پیشنهادهای ساعتی/شگفت‌انگیز (W-51 قالب ویترین — گرید با تایمر) --}}
@php
    $variables = get_widget($widget);
    $products = $variables['products'];
@endphp
@if(count($products))
    <section class="sec reveal">
      <div class="wrap">
        <div class="sec-head">
          <div class="row g10">
            <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-zap"/></svg></span>
            <div>
              <h2 class="sec-title">{{ $widget->option('title', 'پیشنهادهای ساعتی') }}</h2>
              <div class="sec-sub">هر ساعت یک قیمت جدید؛ سریع باش</div>
            </div>
          </div>
          @if($widget->option('link'))
            <a class="sec-more" href="{{ $widget->option('link') }}">{{ $widget->option('link_title', 'همه پیشنهادها') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
        <div class="grid gc4 pgrid">
          @foreach($products->take(8) as $product)
            @include('front::partials.product-card', ['product' => $product, 'withTimer' => true, 'extraBadge' => 'پیشنهاد ساعتی'])
          @endforeach
        </div>
      </div>
    </section>
@endif
