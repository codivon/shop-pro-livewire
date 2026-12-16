{{-- ============================================================
    NexusTheme — W-PRODUCTS اسلایدر/گرید محصولات (زبان NEXSU)
    ------------------------------------------------------------
    همهٔ اسلایدرها/گریدهای محصولِ هم‌شکل قالب در یک ابزارک:

      layout   : rail-4 / rail-5 / rail-6 (اسلایدر افقی nx-rail با
                 فلش‌های data-rail-prev/next) یا grid-4 / grid-6
                 (گرید nx-wgrid-4/6)
      source   : newest/special/discount/preorder/mostviewed/mostsale/
                 cheapest/expensive/rating/recent  (منبع داده)
      wide     : yes → بخش تمام‌عرض (nx-container--full)

    مارک‌آپ:  سربرگ nx-wsec-head + ریل nx-rail--wide یا گرید
              nx-wgrid؛ کارت‌ها از پارشیال مشترک
              front::partials.product-card (nx-pcard).
    سازگاری:  ویوهای قدیمی (w10 و …) به همین ویو delegate می‌کنند تا
              ابزارک‌های قبلیِ ذخیره‌شده در DB بدون تغییر رندر شوند.
    داده:     nexus_widget_products($widget) + nexus_head_data()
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

    $attrs    = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget, $vitOverrides);

    $vitLayout = (string) ($vitOpt('layout') ?: 'rail-5');
    $vitIsRail = str_starts_with($vitLayout, 'rail');
    $vitPerView = $vitIsRail ? (int) substr($vitLayout, 5) : 0;
    $vitCols    = !$vitIsRail ? (int) substr($vitLayout, 5) : 0;
    $vitWide    = $vitOpt('wide') === 'yes';

    $vitShowRating = $vitOpt('show_rating') === 'yes';
    $vitWithTimer  = $vitOpt('with_timer') === 'yes';
    $vitExtraBadge = trim($vitOpt('extra_badge'));
    $vitBadgeClass = $vitOpt('badge_class') ?: 'b-orange';

    /* سربرگ ویجت — قرارداد nexus_head_data + مارک‌آپ nx-wsec-head */
    $vitHead = nexus_head_data($widget, $vitPresets['title'] ?: 'اسلایدر محصولات', $vitPresets['subtitle'], $vitPresets['icon']);

    /* کلاس کانتینر: full یا wide → تمام‌عرض */
    $vitWrapClass = (!$attrs['wrap'] || $vitWide) ? 'nx-container nx-container--full' : 'nx-container';

    $vitRailId = 'nxRailW' . ($widget->id ?? uniqid());
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $vitWrapClass }}">
        @if($vitIsRail)
            {{-- ---------- حالت اسلایدر افقی (nx-rail) ---------- --}}
            @if($vitHead)
              <div class="nx-wsec-head">
                <div class="nx-wsec-head-title"@if($vitHead['color'] !== '') data-hue="{{ $vitHead['color'] }}"@endif>
                  <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $vitHead['icon'] }}"></use></svg>
                  <div>
                    <h2>{{ $vitHead['title'] }}</h2>
                    @if($vitHead['subtitle'] !== '')<span class="nx-wsec-sub">{{ $vitHead['subtitle'] }}</span>@endif
                  </div>
                </div>
                <div class="nx-rail-nav">
                  @if($vitHead['link'] !== '')
                    <a class="nx-wsec-more" href="{{ $vitHead['link'] }}">{{ $vitHead['link_text'] }}</a>
                  @endif
                  <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                  <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                </div>
              </div>
            @endif
            <div class="nx-rail nx-rail--wide" id="{{ $vitRailId }}">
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
        @else
            {{-- ---------- حالت گرید (nx-wgrid) ---------- --}}
            @if($vitHead)
              <div class="nx-wsec-head">
                <div class="nx-wsec-head-title"@if($vitHead['color'] !== '') data-hue="{{ $vitHead['color'] }}"@endif>
                  <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $vitHead['icon'] }}"></use></svg>
                  <div>
                    <h2>{{ $vitHead['title'] }}</h2>
                    @if($vitHead['subtitle'] !== '')<span class="nx-wsec-sub">{{ $vitHead['subtitle'] }}</span>@endif
                  </div>
                </div>
                @if($vitHead['link'] !== '')
                  <a class="nx-wsec-more" href="{{ $vitHead['link'] }}">{{ $vitHead['link_text'] }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
                @endif
              </div>
            @endif
            <div class="nx-wgrid nx-wgrid-{{ max(3, min(6, $vitCols ?: 4)) }}">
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
        @endif
      </div>
    </section>
@endif
