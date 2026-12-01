{{-- ویجت ریل محصولات (قالب ویترین — rail با PCARD) --}}
@php
    $variables = get_widget($widget);
    $products = $variables['products'];
@endphp
@if(count($products))
    <section class="sec reveal">
      <div class="wrap">
        <div class="sec-head" data-rail-scope>
          <div class="row g10">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-target"/></svg></span>
            <div><h2 class="sec-title">{{ $widget->option('title', 'پیشنهاد ویژه') }}</h2></div>
            <div class="row g8 ms-auto">
              <div class="dots" data-dots></div>
              <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
              <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
            </div>
          </div>
          @if($widget->option('link'))
            <a class="sec-more" href="{{ $widget->option('link') }}">{{ $widget->option('link_title', 'مشاهده همه') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
        <div class="rail pw-5" data-rail>
          <div class="rail-track">
            @foreach($products as $product)
              @include('front::partials.product-card', ['product' => $product])
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
