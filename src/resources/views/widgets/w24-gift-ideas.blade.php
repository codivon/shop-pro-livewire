{{-- ============================================================
    VITRIN Theme — W-24 ایده‌های کادویی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-24) — sec-head (با data-rail-scope و
              دات/فلش‌ها) + .b2grid بنرهای کناری (.bbox) + .rail.pw-6.mt14
              با کارت‌های .pcard.
    گزینه‌ها:  head + product_block (source=mostsale/count/show_*) +
              show_side_banner + side_banner_group
    داده:     vitrin_widget_products($widget) + partial مشترک product-card
              + vitrin_widget_banners($widget, گروهِ بنر کناری, ۲)
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'ایده‌های کادویی', 'برای هر سلیقه و هر بودجه', 'gift');

    $vitSideBanners = collect();
    if ($widget->option('show_side_banner', 'yes') === 'yes') {
        $vitSideBanners = vitrin_widget_banners($widget, (string) $widget->option('side_banner_group', ''), 2)
            ->filter(fn ($b) => (string) $b->image !== '')->values();
    }

    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
    $vitSoft = [
        'flame' => 'orange', 'sparkles' => 'red', 'percent' => 'red', 'target' => 'red',
        'gift' => 'red', 'news' => 'red', 'trend' => 'green', 'basket' => 'green',
        'leaf' => 'green', 'truck' => 'green', 'medal' => 'gold', 'star' => 'gold',
        'send' => 'gold', 'eye' => 'violet', 'book' => 'violet', 'instagram' => 'pink',
        'store' => 'ink', 'award' => 'ink', 'grid' => 'ink', 'search' => 'ink', 'zap' => 'orange',
    ];
@endphp
@if(count($products) || count($vitSideBanners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="sec-head" data-rail-scope>
          @if($head)
            <div class="row g10">
              <span class="sec-ico soft-{{ $vitSoft[$head['icon']] ?? 'ink' }}"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
          @endif
          <div class="row g8">
            @if($head && $head['link'] !== '')
              <a class="sec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
            @endif
            @if(count($products))
              <div class="dots" data-dots></div>
              <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
              <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
            @endif
          </div>
        </div>
        @if(count($vitSideBanners))
          <div class="b2grid">
            @foreach($vitSideBanners as $vitBanner)
              {!! vitrin_widget_banner_box($widget, $vitBanner, $loop->index + 1) !!}
            @endforeach
          </div>
        @endif
        @if(count($products))
          <div class="rail pw-6 mt14" data-rail>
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
    </section>
@endif
