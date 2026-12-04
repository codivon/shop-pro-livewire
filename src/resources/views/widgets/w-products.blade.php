{{-- ============================================================
    VITRIN Theme — W-PRODUCTS اسلایدر/گرید محصولات (ابزارک واحد)
    ------------------------------------------------------------
    فاز ۲۲۶ — همهٔ اسلایدرها/گریدهای محصولِ هم‌شکل قالب در یک ابزارک
    ادغام شدند (w10/w11/w21/w22/w23/w30/w32/w33/w42/w08/w12/w90 در
    نسخهٔ قبل، هر کدام ویو و config جداگانه و دقیقاً هم‌شکل داشتند).
    اکنون «یک ابزارک» با شخصی‌سازی کامل از فرم ابزارک:

      layout   : rail-4 / rail-5 / rail-6 (اسلایدر افقی) یا grid-4 / grid-6 (گرید)
      source   : newest/special/discount/preorder/mostviewed/mostsale/
                 cheapest/expensive/rating/recent  (منبع داده)
                 — مثلاً «بر اساس بازدیدهای شما» = recent،
                   «پرفروش‌ترین‌ها» = mostsale، «تازه‌های سوپرمارکت» =
                   newest + فیلتر دسته‌ها (product_categories).
      wide     : yes → سربرگ و گرید داخل .wfull (حالت دیوار تخفیف)

    مارک‌آپ:  عیناً قالب — rail: sec-head (data-rail-scope + دات/فلش) +
              .rail.pw-N[data-rail]؛ grid: sec-head + .grid.gcN.pgrid.
              کارت‌ها از پارشیال مشترک front::partials.product-card.
    سازگاری:  ویوهای قدیمی (w10 و …) به همین ویو delegate می‌کنند تا
              ابزارک‌های قبلیِ ذخیره‌شده در DB بدون تغییر رندر شوند.
    داده:     vitrin_widget_products($widget) + vitrin_head_data()
    ============================================================ --}}
@php
    /* presetها از ویوهای قدیمی (alias) یا مقدار پیش‌فرض ابزارک می‌آید */
    $vitPresets = array_merge([
        'layout'       => 'rail-5',
        'wide'         => 'no',
        'extra_badge'  => '',
        'badge_class'  => 'b-orange',
        'count'        => '10',
        'source'       => 'newest',
        'only_available' => 'yes',
        'only_special'   => 'no',
        'only_discount'  => 'no',
        'show_title'   => 'yes',
        'title'        => '',
        'subtitle'     => '',
        'icon'         => 'star',
        'title_link'   => '',
        'title_link_text' => '',
        'show_rating'  => 'no',
        'with_timer'   => 'no',
        'show_discount' => 'yes',
        'show_fav'     => 'yes',
        'show_view_btn' => 'yes',
    ], (array) ($presets ?? []));

    $vitOpt = fn (string $k, string $d = '') => (string) $widget->option($k, $vitPresets[$k] ?? $d);

    /* منبع داده — فقط وقتی ابزارک مقدار ذخیره‌شده برای کلید را ندارد،
       preset (مثلاً source=recent برای ابزارک قدیمی w42) اعمال می‌شود؛
       تا مقدارِ ذخیره‌شدهٔ مدیر همیشه بر preset اولویت داشته باشد. */
    $vitDataKeys  = ['source', 'count', 'only_available', 'only_special', 'only_discount'];
    $vitOverrides = [];
    foreach ($vitDataKeys as $vitK) {
        if ($widget->option($vitK) === null && isset($vitPresets[$vitK])) {
            $vitOverrides[$vitK] = $vitPresets[$vitK];
        }
    }

    $attrs    = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget, $vitOverrides);

    $vitLayout = (string) ($vitOpt('layout') ?: 'rail-5');
    $vitIsRail = str_starts_with($vitLayout, 'rail');
    $vitPerView = $vitIsRail ? (int) substr($vitLayout, 5) : 0;      // rail-5 → 5 (در خروجی حداقل ۶ اعمال می‌شود)
    $vitCols    = !$vitIsRail ? (int) substr($vitLayout, 5) : 0;     // grid-4 → 4
    $vitWide    = $vitOpt('wide') === 'yes';

    $vitShowRating = $vitOpt('show_rating') === 'yes';
    $vitWithTimer  = $vitOpt('with_timer') === 'yes';
    $vitExtraBadge = trim($vitOpt('extra_badge'));
    $vitBadgeClass = $vitOpt('badge_class') ?: 'b-orange';

    /* سربرگ — برای ریل باید دات‌ها/فلش‌ها داخل سربرگ باشند (data-rail-scope) */
    $vitHead = vitrin_head_data($widget, $vitPresets['title'] ?: 'اسلایدر محصولات', $vitPresets['subtitle'], $vitPresets['icon']);

    $vitSoft = [
        'flame' => 'orange', 'sparkles' => 'red', 'percent' => 'red', 'target' => 'red',
        'gift' => 'red', 'news' => 'red', 'trend' => 'green', 'basket' => 'green',
        'leaf' => 'green', 'truck' => 'green', 'medal' => 'gold', 'star' => 'gold',
        'send' => 'gold', 'eye' => 'violet', 'book' => 'violet', 'instagram' => 'pink',
        'store' => 'ink', 'award' => 'ink', 'grid' => 'ink', 'search' => 'ink', 'zap' => 'orange',
    ];
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($vitIsRail)
            {{-- ---------- حالت اسلایدر افقی (عیناً W-10/W-11/W-21/W-22/W-30/W-33/W-42) ---------- --}}
            <div class="sec-head" data-rail-scope>
              @if($vitHead)
                <div class="row g10">
                  <span class="sec-ico soft-{{ $vitSoft[$vitHead['icon']] ?? 'ink' }}"><svg class="ic ic18"><use href="#i-{{ $vitHead['icon'] }}"/></svg></span>
                  <div>
                    <h2 class="sec-title">{{ $vitHead['title'] }}</h2>
                    @if($vitHead['subtitle'] !== '')
                      <div class="sec-sub">{{ $vitHead['subtitle'] }}</div>
                    @endif
                  </div>
                </div>
              @endif
              <div class="row g8">
                @if($vitHead && $vitHead['link'] !== '')
                  <a class="sec-more" href="{{ $vitHead['link'] }}">{{ $vitHead['link_text'] }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                @endif
                <div class="dots" data-dots></div>
                <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
              </div>
            </div>
            {{-- فاز ۲۴۱ — حداقل ۶ کارت در دید دسکتاپ (درخواست کاربر) --}}
            <div class="rail pw-{{ max(6, min(8, $vitPerView ?: 6)) }}" data-rail>
              <div class="rail-track">
                @foreach($products as $product)
                  @include('front::partials.product-card', [
                      'product'     => $product,
                      'withTimer'   => $vitWithTimer,
                      'showRating'  => $vitShowRating,
                      'showOff'     => $vitOpt('show_discount') !== 'no',
                      'showFav'     => $vitOpt('show_fav') !== 'no',
                      'showViewBtn' => $vitOpt('show_view_btn') !== 'no',
                  ])
                @endforeach
              </div>
            </div>
        @else
            {{-- ---------- حالت گرید (عیناً W-08/W-12/W-23/W-32/W-90) ---------- --}}
            @if($vitWide)<div class="wfull">@endif
            {!! vitrin_section_head($widget, $vitPresets['title'] ?: 'محصولات فروشگاه', $vitPresets['subtitle'], $vitPresets['icon']) !!}
            <div class="grid gc{{ max(3, min(8, $vitCols ?: 4)) }} pgrid">
              @foreach($products as $product)
                @include('front::partials.product-card', [
                    'product'     => $product,
                    'withTimer'   => $vitWithTimer,
                    'extraBadge'  => $vitExtraBadge !== '' ? $vitExtraBadge : null,
                    'badgeClass'  => $vitBadgeClass,
                    'showRating'  => $vitShowRating,
                    'showOff'     => $vitOpt('show_discount') !== 'no',
                    'showFav'     => $vitOpt('show_fav') !== 'no',
                    'showViewBtn' => $vitOpt('show_view_btn') !== 'no',
                ])
              @endforeach
            </div>
            @if($vitWide)</div>@endif
        @endif
      </div>
    </section>
@endif
