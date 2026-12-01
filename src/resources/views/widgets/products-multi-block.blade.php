{{-- ویجت گرید محصولات (قالب ویترین — gc4) --}}
@php
    $variables = get_widget($widget);
    $products = $variables['products'];
@endphp
@if(count($products))
    <section class="sec reveal">
      <div class="wrap">
        <div class="sec-head">
          <div class="row g10">
            <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-layers"/></svg></span>
            <div><h2 class="sec-title">{{ $widget->option('title', 'محبوب‌ترین‌ها') }}</h2></div>
          </div>
          @if($widget->option('link'))
            <a class="sec-more" href="{{ $widget->option('link') }}">{{ $widget->option('link_title', 'مشاهده همه') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
        <div class="grid gc4 pgrid">
          @foreach($products->take(8) as $product)
            @include('front::partials.product-card', ['product' => $product])
          @endforeach
        </div>
      </div>
    </section>
@endif
