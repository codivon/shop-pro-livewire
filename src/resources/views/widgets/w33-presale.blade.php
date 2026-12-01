{{-- ============================================================
    VITRIN Theme — W-33 پیش‌فروش‌ها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-33) — sec-head با data-rail-scope و
              دات‌ها/فلش‌ها + rail pw-4 با کارت‌های pcard.
    کارت:     partial مشترک front::partials.product-card؛ نشان «پیش‌فروش» را
              خودِ کارت برای کالاهای pre_order می‌سازد (b-ink قالب؛ رنگ قالب
              HTML نمونه b-violet بود — برچسب رسمی از گزینهٔ dt_pre_order_badge_text).
    داده:     vitrin_widget_products($widget) — منبع پیش‌فرض preorder.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'پیش‌فروش‌ها', 'زودتر از همه صاحب تازه‌های بازار شو', 'clock');

    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
    $vitShowRating = $widget->option('show_rating', 'yes') === 'yes';
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($head)
        <div class="sec-head" data-rail-scope>
          <div class="row g10">
            <span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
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
        <div class="rail pw-4" data-rail>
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
