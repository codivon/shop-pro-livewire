{{-- ============================================================
    NexusTheme — W-55 خرید بر اساس بودجه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + چیپ‌های بودجه nx-chip + ریل
              nx-rail کارت‌های محصول (partial مشترک nx-pcard).
    گزینه‌ها: range1..4 (برچسب) + range1_max..4 (سقف ریالی) — هر چیپ به
              مسیر محصولات با min_price/max_price لینک می‌شود (سقف صفر =
              بدون محدودیت سقف؛ کف = سقف بازهٔ قبلی). فیلتر قیمت در
              scopeFrontFilter پیاده شده است و روی صفحه‌های دسته‌بندی اثر
              دارد؛ صفحهٔ آرشیو /search این پارامترها را فقط با جستجو
              می‌پذیرد.
    داده:     nexus_widget_products($widget) — منبع پیش‌فرض cheapest.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget);
    $head = nexus_head_data($widget, 'خرید بر اساس بودجه', 'محدوده انتخاب کن، فقط کالاهای هم‌قیمتت را ببین', 'wallet');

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

    $nxRailId = 'nx-rail-w' . ($widget->id ?? uniqid('w'));
@endphp
@if(count($vitRanges) || count($products))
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
        @if(count($vitRanges))
          <div class="flex g8" style="flex-wrap:wrap;margin-top:14px" data-reveal>
            @foreach($vitRanges as $vitRange)
              <a class="nx-chip" href="{{ $vitRange['url'] }}">{{ $vitRange['label'] }}</a>
            @endforeach
          </div>
        @endif
        @if(count($products))
          <div class="nx-rail nx-rail--wide" id="{{ $nxRailId }}" style="margin-top:14px" data-reveal>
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
        @endif
      </div>
    </section>
@endif
