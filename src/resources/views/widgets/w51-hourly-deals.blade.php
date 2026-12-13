{{-- ============================================================
    VITRIN Theme — W-51 پیشنهادهای ساعتی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-51) — sec-head + grid gc4 pgrid با
              کارت‌های pcard دارای نشان «پیشنهاد ساعتی» + تایمر .timer.light.
    کارت:     مارک‌آپ کارتِ partial مشترک front::partials.product-card اینجا
              دستی بازسازی شده است؛ چون تایمر قالب باید روی «همهٔ» کارت‌ها
              باشد در حالی که تایمر partial فقط برای کالاهای special با
              special_end_date فعال می‌شود (منطق w03: پایان ویژهٔ هر کالا،
              وگرنه گزینهٔ timer_preset ساعت).
    داده:     vitrin_widget_products($widget) — منبع پیش‌فرض special.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);

    $vitWithTimer  = $widget->option('with_timer', 'yes') === 'yes';
    /* فاز ۲۵۸ — timer_preset دیگر استفاده نمی‌شود (تایمر کارت فقط واقعی است) */
    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitShowOff    = $widget->option('show_discount', 'yes') === 'yes';
    $vitShowFav    = $widget->option('show_fav', 'yes') === 'yes';
    $vitShowView   = $widget->option('show_view_btn', 'yes') === 'yes';
    $vitShowStock  = $widget->option('show_stock_bar', 'yes') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'پیشنهادهای ساعتی', 'هر ساعت یک قیمت جدید؛ سریع باش', 'zap') !!}
        <div class="grid gc4 pgrid">
          @foreach($products as $product)
            @php
                $vitNew    = $product->getLowestPrice(true);
                $vitOld    = $product->getLowestDiscount(true);
                $vitOff    = front_product_discount_percent($product);
                $vitStock  = (int) ($product->lowestPrice->stock ?? 0);
                $vitRating = (float) ($product->rating ?? 0);

                /* فاز ۲۵۸ — تایمر پایان ویژهٔ واقعیِ همین کالا؛ تایمر تقلبیِ
                   preset (برای کالاهای بدون پایان ویژه) حذف شد تا وعدهٔ گزینه
                   «تایمر پایان ویژه» صادق باشد: فقط کالاهای ویژهٔ زمان‌دار تایمر می‌گیرند */
                $vitSeconds = null;
                if ($vitWithTimer && $product->isSpecial() && $product->special_end_date && now()->lt($product->special_end_date)) {
                    $vitSeconds = now()->diffInSeconds($product->special_end_date);
                }
            @endphp
            <div class="pcard">
              <div class="pimg">
                <a class="pimg-link" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="{{ $product->title }}">
                  <img loading="lazy" decoding="async" width="320" height="320"
                       src="{{ $product->image ? vitrin_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                       alt="{{ $product->image_alt ?: $product->title }}">
                </a>
                @if($vitShowOff && $vitOff && $vitOff > 0)
                  <span class="poff">٪{{ vitrin_fa_num($vitOff) }}</span>
                @endif
                @if($vitShowFav)
                  @if (class_exists(\Livewire\Livewire::class))
                    <livewire:vitrin-favorites-button :product="$product" :key="'vitrin-favorites-'.$product->id" />
                  @else
                    <button type="button" class="pfav js-card-favorites"
                            data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                            aria-label="علاقه‌مندی"><svg class="ic ic16"><use href="#i-heart"/></svg></button>
                  @endif
                @endif
                <span class="badge b-orange" style="position:absolute;bottom:8px;inset-inline-start:8px">پیشنهاد ساعتی</span>
              </div>
              <a class="pname" href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a>
              @if($vitShowRating && $vitRating > 0)
                <div class="prate">
                  <svg class="ic ic14 gold" style="fill:var(--gold)"><use href="#i-star"/></svg>
                  {{ vitrin_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) }}
                </div>
              @endif
              <div class="pfoot">
                <div class="pprice">
                  @if($vitNew !== null)
                    @if($vitOld && $vitOld > $vitNew)
                      <span class="old">{{ vitrin_fa_num(number_format($vitOld)) }}</span>
                    @endif
                    <span class="new">{{ vitrin_fa_num(number_format($vitNew)) }} <small>تومان</small></span>
                  @else
                    <span class="new" style="font-size:13px">{{ vitrin_fa_num($product->getLowestPrice()) }}</span>
                  @endif
                </div>
                @if($vitShowView)
                  <a class="padd" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="مشاهده و خرید"><svg class="ic ic18"><use href="#i-cart"/></svg></a>
                @endif
              </div>
              @if($vitShowStock && $vitStock > 0 && $vitStock <= 5)
                <div class="fs11 sub fw6" style="margin-top:6px">فقط {{ vitrin_fa_num($vitStock) }} عدد در انبار</div>
              @endif
              @if($vitShowStock)
                <div class="stock" style="margin-top:6px;width:100%"><i style="width:{{ $vitStock > 0 ? min(85, max(30, 100 - $vitStock * 6)) : 100 }}%"></i></div>
              @endif
              @if($vitSeconds !== null)
                {{-- قرارداد theme.js: initCountdowns روی [data-countdown] با .cd-h/.cd-m/.cd-s --}}
                <div class="timer light mt8" data-countdown="{{ (int) $vitSeconds }}" dir="ltr">
                  <span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
