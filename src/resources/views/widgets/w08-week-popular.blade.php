{{-- ============================================================
    VITRIN Theme — W-08 محبوب‌ترین‌های این هفته (نمونهٔ الگو برای گرید محصول gc4)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-08) — sec-head + grid gc4 pgrid + کارت‌های
              pcard قالب. لینک «مشاهده همه» فقط وقتی گزینهٔ title_link پر باشد.
    کارت:     partial مشترک front::partials.product-card (با پارامترهای
              withTimer/extraBadge/badgeClass و toggles ابزارک).
    داده:     vitrin_widget_products($widget) — منبع/تعداد/دسته از گزینه‌ها.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'محبوب‌ترین‌های این هفته', 'بر اساس انتخاب واقعی خریداران', 'flame');

    $vitShowRating = $widget->option('show_rating', 'yes') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'محبوب‌ترین‌های این هفته', 'بر اساس انتخاب واقعی خریداران', 'flame') !!}
        <div class="grid gc4 pgrid">
          @foreach($products as $product)
            @include('front::partials.product-card', [
                'product'    => $product,
                'withTimer'  => $vitWithTimer,
                'showRating' => $vitShowRating,
                'showOff'    => $widget->option('show_discount', 'yes') === 'yes',
                'showFav'    => $widget->option('show_fav', 'yes') === 'yes',
                'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
