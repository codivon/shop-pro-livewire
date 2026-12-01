{{-- ============================================================
    VITRIN Theme — W-55 خرید بر اساس بودجه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-55) — sec-head داخل .wfull با
              data-rail-scope + چیپ‌های .budget + rail pw-6 کارت‌های pcard.
    گزینه‌ها: range1..4 (برچسب) + range1_max..4 (سقف ریالی) — هر چیپ به
              مسیر محصولات با min_price/max_price لینک می‌شود (سقف صفر =
              بدون محدودیت سقف؛ کف = سقف بازهٔ قبلی). فیلتر قیمت در
              scopeFrontFilter پیاده شده است و روی صفحه‌های دسته‌بندی اثر
              دارد؛ صفحهٔ آرشیو /search این پارامترها را فقط با جستجو
              می‌پذیرد.
    داده:     vitrin_widget_products($widget) — منبع پیش‌فرض cheapest.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'خرید بر اساس بودجه', 'محدوده انتخاب کن، فقط کالاهای هم‌قیمتت را ببین', 'banknote');

    /* چیپ‌های بودجه از گزینه‌ها */
    $vitRanges = [];
    $vitPrevMax = 0;
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        $vitLabel = trim((string) $widget->option('range' . $vitI, ''));
        if ($vitLabel === '') {
            continue;
        }
        $vitMax = (int) $widget->option('range' . $vitI . '_max', 0);
        $vitMin = $vitPrevMax;
        $vitPrevMax = $vitMax;

        $vitParams = [];
        if ($vitMin > 0) {
            $vitParams['min_price'] = $vitMin;
        }
        if ($vitMax > 0) {
            $vitParams['max_price'] = $vitMax;
        }
        $vitRanges[] = [
            'label' => $vitLabel,
            'url'   => count($vitParams) ? route('front.products.index', $vitParams) : route('front.products.index'),
        ];
    }

    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
@endphp
@if(count($vitRanges) || count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull" data-rail-scope>
          @if($head)
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
          </div>
          @endif
          @if(count($vitRanges))
            <div class="row g8 wrap-f">
              @foreach($vitRanges as $vitRange)
                <a class="budget" href="{{ $vitRange['url'] }}">{{ $vitRange['label'] }}</a>
              @endforeach
            </div>
          @endif
          @if(count($products))
            <div class="rail pw-6 mt16" data-rail>
              <div class="rail-track">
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
          @endif
        </div>
      </div>
    </section>
@endif
