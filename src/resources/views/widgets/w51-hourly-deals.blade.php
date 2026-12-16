{{-- ============================================================
    NexusTheme — W-51 پیشنهادهای ساعتی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-4 با کارت‌های
              nx-pcard دارای نشان «پیشنهاد ساعتی» + نوار موجودی
              nx-stock-bar + تایمر nx-countdown--card.
    کارت:     مارک‌آپ کارتِ partial مشترک front::partials.product-card اینجا
              دستی بازسازی شده است؛ چون تایمر قالب باید روی «همهٔ» کارت‌ها
              باشد در حالی که تایمر partial فقط برای کالاهای special با
              special_end_date فعال می‌شود (منطق w03: پایان ویژهٔ هر کالا،
              وگرنه گزینهٔ timer_preset ساعت).
    داده:     nexus_widget_products($widget) — منبع پیش‌فرض special.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget);
    $head = nexus_head_data($widget, 'پیشنهادهای ساعتی', 'هر ساعت یک قیمت جدید؛ سریع باش', 'zap');

    $vitWithTimer  = $widget->option('with_timer', 'yes') === 'yes';
    /* فاز ۲۵۸ — timer_preset دیگر استفاده نمی‌شود (تایمر کارت فقط واقعی است) */
    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitShowOff    = $widget->option('show_discount', 'yes') === 'yes';
    $vitShowFav    = $widget->option('show_fav', 'yes') === 'yes';
    $vitShowView   = $widget->option('show_view_btn', 'yes') === 'yes';
    $vitShowStock  = $widget->option('show_stock_bar', 'yes') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-4" data-reveal>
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
            <article class="nx-pcard">
              <div class="nx-pcard-media">
                <div class="nx-pcard-badges">
                  @if($vitShowOff && $vitOff && $vitOff > 0)
                    <span class="nx-badge nx-badge--magenta">٪{{ nexus_fa_num($vitOff) }}</span>
                  @endif
                </div>
                <a href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="{{ $product->title }}">
                  <img loading="lazy" decoding="async" width="320" height="320"
                       src="{{ $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                       alt="{{ $product->image_alt ?: $product->title }}">
                </a>
                @if($vitShowFav)
                  @if (class_exists(\Livewire\Livewire::class))
                    <livewire:nexus-favorites-button :product="$product" :key="'nexus-favorites-'.$product->id" />
                  @else
                    <button type="button" class="nx-fav js-card-favorites"
                            data-product="{{ $product->id }}" data-action="{{ route('front.favorites.store') }}"
                            aria-label="علاقه‌مندی"><svg width="16" height="16"><use href="#i-heart"/></svg></button>
                  @endif
                @endif
                <span class="nx-badge nx-badge--amber" style="position:absolute;bottom:8px;inset-inline-start:8px">پیشنهاد ساعتی</span>
              </div>
              <div class="nx-pcard-body">
                <div class="nx-pcard-title"><a href="{{ route('front.products.show', ['product' => $product]) }}">{{ $product->title }}</a></div>
                @if($vitShowRating && $vitRating > 0)
                  <div class="nx-pcard-meta"><span class="nx-rating"><svg width="13" height="13" style="fill:currentColor"><use href="#i-star"/></svg>{{ nexus_fa_num(str_replace('.', '٫', number_format($vitRating, 1))) }}</span></div>
                @endif
                <div class="nx-pcard-foot">
                  <div class="nx-price">
                    @if($vitNew !== null)
                      @if($vitOld && $vitOld > $vitNew)
                        <s>{{ nexus_fa_num(number_format($vitOld)) }}</s>
                      @endif
                      <b>{{ nexus_fa_num(number_format($vitNew)) }}<small>تومان</small></b>
                    @else
                      <b style="font-size:13px">{{ nexus_fa_num($product->getLowestPrice()) }}</b>
                    @endif
                  </div>
                  @if($vitShowView)
                    <a class="nx-btn nx-btn--primary nx-btn--sm" href="{{ route('front.products.show', ['product' => $product]) }}" aria-label="مشاهده و خرید"><svg width="15" height="15"><use href="#i-cart"/></svg></a>
                  @endif
                </div>
                @if($vitShowStock && $vitStock > 0 && $vitStock <= 5)
                  <span style="font-size:10px;color:var(--muted);margin-top:8px">فقط {{ nexus_fa_num($vitStock) }} عدد در انبار</span>
                @endif
                @if($vitShowStock)
                  <div class="nx-stock-bar"><i style="width:{{ $vitStock > 0 ? min(85, max(30, 100 - $vitStock * 6)) : 100 }}%"></i></div>
                @endif
                @if($vitSeconds !== null)
                  {{-- قرارداد main.js: [data-countdown] با .cd-h/.cd-m/.cd-s --}}
                  <div class="nx-countdown nx-countdown--card mt8" data-countdown="{{ (int) $vitSeconds }}" dir="ltr">
                    <span class="nx-cd-cell"><b class="cd-h">۰۰</b><i>ساعت</i></span>
                    <span class="nx-cd-cell"><b class="cd-m">۰۰</b><i>دقیقه</i></span>
                    <span class="nx-cd-cell"><b class="cd-s">۰۰</b><i>ثانیه</i></span>
                  </div>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
@endif
