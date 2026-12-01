{{-- ============================================================
    VITRIN Theme — W-42 بازدیدهای اخیر شما
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-42) — sec-head با data-rail-scope و
              دات‌ها/فلش‌ها + rail pw-6 با کارت‌های pcard.
    کارت:     partial مشترک front::partials.product-card (تاگل‌های ابزارک).
    داده:     vitrin_widget_products($widget) — منبع پیش‌فرض recent
              (کوکی vit_recent_products مرورگر از theme.js).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'بازدیدهای اخیر شما', 'همان‌هایی که دنبالشان می‌گشتی، اینجاست', 'rotate');

    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($head)
        <div class="sec-head" data-rail-scope>
          <div class="row g10">
            <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
            <div>
              <h2 class="sec-title">{{ $head['title'] }}</h2>
              @if(trim((string) $head['subtitle']) !== '')
                <div class="sec-sub">{{ $head['subtitle'] }}</div>
              @endif
            </div>
          </div>
          <div class="row g8">
            <div class="dots" data-dots></div>
            <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
            <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
          </div>
        </div>
        @endif
        <div class="rail pw-6" data-rail>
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
      </div>
    </section>
@endif
