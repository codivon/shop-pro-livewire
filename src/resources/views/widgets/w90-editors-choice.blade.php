{{-- ============================================================
    VITRIN Theme — W-90 انتخاب سردبیر
    ------------------------------------------------------------
    مارک‌آپ:  گرید محصول قالب (grid gc6 pgrid با کارت‌های pcard) + sec-head —
              بنا بر پیکربندی ابزارک در config/HomeWidgets.php (منبع/تعداد/
              toggles محصول) و طرح مأموریت؛ مارک‌آپ quotecard قالب فیلد دادهٔ
              پنل ندارد و جایگزین گرید محصولات ویژه شده است.
    گزینه‌ها:  head استاندارد + بلوک محصول (source پیش‌فرض «special»، count ۶،
              with_timer/show_*/product_categories).
    کارت:     partial مشترک front::partials.product-card (با پارامترهای
              toggles ابزارک؛ show_installment نشان «اقساطی» می‌گذارد).
    داده:     vitrin_widget_products($widget).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);

    $vitWithTimer    = $widget->option('with_timer', 'no') === 'yes';
    $vitInstallBadge = $widget->option('show_installment', 'no') === 'yes' ? 'اقساطی' : null;
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'انتخاب سردبیر', 'چرا این کالاها؟ این‌جا بخوانید', 'crown') !!}
        <div class="grid gc6 pgrid">
          @foreach($products as $product)
            @include('front::partials.product-card', [
                'product'     => $product,
                'withTimer'   => $vitWithTimer,
                'showRating'  => $widget->option('show_rating', 'yes') === 'yes',
                'showOff'     => $widget->option('show_discount', 'yes') === 'yes',
                'showFav'     => $widget->option('show_fav', 'yes') === 'yes',
                'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
                'extraBadge'  => $vitInstallBadge,
                'badgeClass'  => 'b-soft-ink',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
