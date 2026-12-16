{{-- ============================================================
    NexusTheme — W-24 ایده‌های کادویی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + nx-wbanner-row--2 بنرهای کناری
              (nx-wbanner) + ریل nx-rail--wide با کارت‌های nx-pcard.
    گزینه‌ها:  head + product_block (source=mostsale/count/show_*) +
              show_side_banner + side_banner_group
    داده:     nexus_widget_products($widget) + partial مشترک product-card
              + nexus_widget_banners($widget, گروهِ بنر کناری, ۲)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget);
    $head = nexus_head_data($widget, 'ایده‌های کادویی', 'برای هر سلیقه و هر بودجه', 'gift');

    $vitSideBanners = collect();
    if ($widget->option('show_side_banner', 'yes') === 'yes') {
        $vitSideBanners = nexus_widget_banners($widget, (string) $widget->option('side_banner_group', ''), 2)
            ->filter(fn ($b) => (string) $b->image !== '')->values();
    }

    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
    $vitRailId = 'nxGiftW' . ($widget->id ?? uniqid());
@endphp
@if(count($products) || count($vitSideBanners))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
              <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
              </div>
            </div>
            <div class="nx-rail-nav">
              @if($head['link'] !== '')
                <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }}</a>
              @endif
              @if(count($products))
                <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
              @endif
            </div>
          </div>
        @endif
        @if(count($vitSideBanners))
          <div class="nx-wbanner-row nx-wbanner-row--2" style="margin-bottom:16px">
            @foreach($vitSideBanners as $vitBanner)
              @php
                  $vitStyle = 'border-radius:' . (int) $widget->option('banner_radius', 16) . 'px;';
                  if ((int) $widget->option('banner_height', 0) > 0) {
                      $vitStyle .= 'height:' . (int) $widget->option('banner_height', 0) . 'px;';
                  }
                  $vitFit = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
                  $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
              @endphp
              <a class="nx-wbanner" href="{{ $vitBanner->link ?: '#' }}"{!! $vitTarget !!}
                 style="{{ $vitStyle }}" aria-label="{{ $vitBanner->title ?: 'بنر' }}">
                <img src="{{ nexus_img($vitBanner->image, 1280, 1280) }}"
                     @if($loop->first) loading="lazy" @endif decoding="async"
                     alt="{{ $vitBanner->image_alt ?: ($vitBanner->title ?: 'بنر') }}"
                     style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
              </a>
            @endforeach
          </div>
        @endif
        @if(count($products))
          <div class="nx-rail nx-rail--wide" id="{{ $vitRailId }}">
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
