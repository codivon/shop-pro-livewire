{{-- ============================================================
    VITRIN Theme — W-32 کاهش قیمت‌های اخیر
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-32) — sec-head + grid gc4 pgrid.
    کارت:     partial مشترک front::partials.product-card (تاگل‌های ابزارک).
    داده:     vitrin_widget_products($widget) — منبع پیش‌فرض discount.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);

    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'کاهش قیمت‌های اخیر', 'قیمت این کالاها از هفته پیش پایین‌تر آمده', 'trend') !!}
        <div class="grid gc4 pgrid">
          @foreach($products as $product)
            @include('front::partials.product-card', [
                'product'     => $product,
                'withTimer'   => $vitWithTimer,
                'showRating'  => $vitShowRating,
                'showOff'     => $widget->option('show_discount', 'yes') === 'yes',
                'showFav'     => $widget->option('show_fav', 'yes') === 'yes',
                'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
