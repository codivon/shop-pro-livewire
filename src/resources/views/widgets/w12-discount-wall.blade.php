{{-- ============================================================
    VITRIN Theme — W-12 دیوار تخفیف
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-12) — .wfull با sec-head +
              grid gc6 pgrid از .pcard + ردیف پایانی دکمهٔ btn-ghost.
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link/title_link_text)
              + product_block (source=discount/count/with_timer/show_*)
    داده:     vitrin_widget_products($widget) + partial مشترک product-card
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);

    $vitWithTimer  = $widget->option('with_timer', 'yes') === 'yes';
    $vitMoreLink   = trim((string) $widget->option('title_link', '')) ?: route('front.products.discount');
    $vitMoreText   = trim((string) $widget->option('title_link_text', '')) ?: 'مشاهده دیوار کامل تخفیف‌ها';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          {!! vitrin_section_head($widget, 'دیوار تخفیف اوپا', 'کالاهای تخفیف‌دار با قیمت‌های ریزش‌کرده', 'target') !!}
          <div class="grid gc6 pgrid">
            @foreach($products as $product)
              @include('front::partials.product-card', [
                  'product'     => $product,
                  'withTimer'   => $vitWithTimer,
                  'showRating'  => $widget->option('show_rating', 'no') === 'yes',
                  'showOff'     => $widget->option('show_discount', 'yes') === 'yes',
                  'showFav'     => $widget->option('show_fav', 'yes') === 'yes',
                  'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
              ])
            @endforeach
          </div>
          <div class="row jc-center mt16">
            <a class="btn btn-ghost" href="{{ $vitMoreLink }}">{{ $vitMoreText }} <svg class="ic ic16"><use href="#i-chevl"/></svg></a>
          </div>
        </div>
      </div>
    </section>
@endif
