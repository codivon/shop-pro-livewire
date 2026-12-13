{{-- ============================================================
    VITRIN Theme — W-06 نوار برندها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-06) — sec-head (با data-rail-scope و
              دات/فلش‌ها) + .rail.pw-6[data-rail] با کارت‌های .brandcard.
    موتور ریل: theme.js → initRails. (گزینهٔ autoplay روی موتور ریل JS
              اثری ندارد — نوار با درگ/فلش جابه‌جا می‌شود.)
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link) + count + show_name
    داده:     vitrin_widget_brands($widget) — name/image/slug
              لینک برند: front.brands.show (slug)
    فال‌بک:   بدون برند در دیتابیس → چیپ‌های متنی برندهای نمونهٔ قالب (W-06)
              با همان مارک‌آپ .brandcard/.bname (بدون تصویر).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $brands = vitrin_widget_brands($widget);
    $head = vitrin_head_data($widget, 'برندهای محبوب', 'با گارانتی رسمی نمایندگی در اوپاشاپ', 'store');

    $vitShowName = $widget->option('show_name', 'no') === 'yes';

    /* فال‌بک محتوایی — بدون برند، چیپ‌های متنی نمونهٔ قالب (W-06) */
    $vitFallback = $brands->isEmpty();
    $vitFallbackBrands = ['اپل', 'سامسونگ', 'شیائومی', 'هوآوی', 'رنسو', 'انرژیزر', 'جی‌بی‌ال', 'انکر'];
    $vitSoft = [
        'flame' => 'orange', 'sparkles' => 'red', 'percent' => 'red', 'target' => 'red',
        'gift' => 'red', 'news' => 'red', 'trend' => 'green', 'basket' => 'green',
        'leaf' => 'green', 'truck' => 'green', 'medal' => 'gold', 'star' => 'gold',
        'send' => 'gold', 'eye' => 'violet', 'book' => 'violet', 'instagram' => 'pink',
        'store' => 'ink', 'award' => 'ink', 'grid' => 'ink', 'search' => 'ink', 'zap' => 'orange',
    ];
@endphp
@if(count($brands) || $vitFallback)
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
            <div class="dots" data-dots></div>
            <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
            <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
          </div>
        </div>
        <div class="rail pw-6" data-rail>
          <div class="rail-track">
            @if(count($brands))
              @foreach($brands as $brand)
                <a class="brandcard" href="{{ route('front.brands.show', ['brand' => $brand]) }}">
                  @if($brand->image)
                    <img src="{{ vitrin_img($brand->image, 200, 200) }}" alt="{{ $brand->name }}" loading="lazy" decoding="async">
                  @endif
                  @if($vitShowName || !$brand->image)
                    <span class="bname">{{ $brand->name }}</span>
                  @endif
                </a>
              @endforeach
            @else
              @foreach($vitFallbackBrands as $vitBrand)
                <a class="brandcard" href="#">
                  <span class="bname">{{ $vitBrand }}</span>
                </a>
              @endforeach
            @endif
          </div>
        </div>
      </div>
    </section>
@endif
