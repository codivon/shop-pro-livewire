{{-- ============================================================
    VITRIN Theme — W-03 شگفت‌انگیز اوپا (نمونهٔ الگو برای ویجت‌های ریل محصول)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-03) — .amazing > amz-head/amz-track/amz-foot
    موتور ریل: theme.js → initRails روی .amz-track (فلش‌ها داخل sec-head با
               data-rail-prev/next و دات‌ها data-dots)
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link/title_link_text)
              + product_block (source/count/only_*/with_timer/show_stock_bar/...)
              + bg_style/container
    داده:     vitrin_widget_products($widget) — لایهٔ helpers.php
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'شگفت‌انگیز اوپا', 'تخفیف‌های باورنکردنی امروز', 'flame');

    /* تایمر سراسری: پایان ویژهٔ اولین محصول، وگرنه گزینهٔ timer_preset ساعت */
    $vitPresetHours = max(1, (int) $widget->option('timer_preset', 24) ?: 24);
    $vitTimer = null;
    if ($widget->option('with_timer', 'yes') === 'yes') {
        $first = $products->first();
        if ($first && $first->isSpecial() && $first->special_end_date && now()->lt($first->special_end_date)) {
            $vitTimer = now()->diffInSeconds($first->special_end_date);
        } else {
            $vitTimer = $vitPresetHours * 3600;
        }
    }

    /* فاز ۲۵۸ — گزینهٔ «تایمر پایان ویژه» (with_timer) روی کارت هر محصول هم
       اعمال می‌شود: شمارش معکوس واقعی تا special_end_date همان کالا؛
       فقط کالاهایی که واقعاً ویژهٔ زمان‌دار هستند تایمر می‌گیرند */
    $vitCardTimer = $widget->option('with_timer', 'yes') === 'yes';

    $vitShowOff    = $widget->option('show_discount', 'yes') === 'yes';
    $vitShowStock  = $widget->option('show_stock_bar', 'yes') === 'yes';
    $vitLink       = trim((string) $widget->option('title_link', '')) ?: route('front.products.specials');
    $vitLinkText   = trim((string) $widget->option('title_link_text', '')) ?: 'مشاهده همهٔ شگفت‌انگیزها';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="amazing" data-rail-scope>
          <div class="amz-head">
            <div class="row g10">
              <span class="amz-logo"><svg class="ic ic24 gold"><use href="#i-flame"/></svg> {{ $head['title'] }}</span>
              <span class="badge b-orange"><span class="live-dot" style="width:6px;height:6px;border-radius:50%;background:#fff;display:inline-block"></span> زنده</span>
            </div>
            @if($vitTimer !== null && $vitTimer > 0)
              <div class="timer" data-countdown="{{ (int) $vitTimer }}" dir="ltr">
                <span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span>
              </div>
            @endif
          </div>
          <div class="amz-track">
            @foreach($products as $product)
              @php
                  $vitNew = $product->getLowestPrice(true);
                  $vitOld = $product->getLowestDiscount(true);
                  $vitOff = front_product_discount_percent($product);
                  $vitStock = (int) ($product->lowestPrice->stock ?? 0);
                  $vitNewText = $vitNew !== null
                      ? vitrin_fa_num(number_format($vitNew))
                      : vitrin_fa_num($product->getLowestPrice());

                  /* فاز ۲۵۸ — تایمر واقعیِ پایان ویژهٔ همین کالا (روی کارت) */
                  $vitCardSeconds = null;
                  if ($vitCardTimer && $product->isSpecial() && $product->special_end_date && now()->lt($product->special_end_date)) {
                      $vitCardSeconds = now()->diffInSeconds($product->special_end_date);
                  }
              @endphp
              <a class="amz-item" href="{{ route('front.products.show', ['product' => $product]) }}">
                <img src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                     @if(!$loop->first) loading="lazy" decoding="async" @endif
                     alt="{{ $product->image_alt ?: $product->title }}">
                @if($vitShowOff && $vitOff && $vitOff > 0)
                  <span class="aoff">٪{{ vitrin_fa_num($vitOff) }}</span>
                @endif
                <div class="an">{{ $product->title }}</div>
                <div class="aprice">
                  @if($vitNew !== null && $vitOld && $vitOld > $vitNew)
                    <span class="aold">{{ vitrin_fa_num(number_format($vitOld)) }}</span>
                  @endif
                  <span class="anew">{{ $vitNewText }} <small>تومان</small></span>
                </div>
                @if($vitShowStock)
                  <div class="aleft mt6">{{ $vitStock > 0 && $vitStock <= 5 ? 'فقط ' . vitrin_fa_num($vitStock) . ' عدد' : '' }}</div>
                  <div class="stock" style="margin-top:6px;width:100%"><i style="width:{{ $vitStock > 0 ? min(85, max(30, 100 - $vitStock * 6)) : 100 }}%"></i></div>
                @endif
                @if($vitCardSeconds !== null)
                  {{-- قرارداد theme.js: initCountdowns روی [data-countdown] با .cd-h/.cd-m/.cd-s --}}
                  <div class="timer light mt6" data-countdown="{{ (int) $vitCardSeconds }}" dir="ltr">
                    <span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span>
                  </div>
                @endif
              </a>
            @endforeach
          </div>
          <div class="amz-foot">
            <a class="amz-all" href="{{ $vitLink }}">{{ $vitLinkText }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            <div class="dots" data-dots></div>
          </div>
        </div>
      </div>
    </section>
@endif
