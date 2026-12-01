{{-- ============================================================
    VITRIN Theme — W-23 فریش امروز
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-23) — sec-head استاندارد (با sec-more)
              + grid gc4 pgrid از .pcard با نشان «ارسال امروز» کف تصویر
              (extraBadge پارشیال مشترک).
    گزینه‌ها:  head + product_block (source/count/only_*/show_*)
    داده:     vitrin_widget_products($widget) + partial مشترک product-card
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);

    $vitWithTimer = $widget->option('with_timer', 'no') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'فریش امروز', 'سبد تازه‌های هر روز صبح', 'leaf') !!}
        <div class="grid gc4 pgrid">
          @foreach($products as $product)
            @include('front::partials.product-card', [
                'product'     => $product,
                'withTimer'   => $vitWithTimer,
                'extraBadge'  => 'ارسال امروز',
                'badgeClass'  => 'b-orange',
                'showRating'  => $widget->option('show_rating', 'no') === 'yes',
                'showOff'     => $widget->option('show_discount', 'yes') === 'yes',
                'showFav'     => $widget->option('show_fav', 'yes') === 'yes',
                'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
