{{-- ============================================================
    NexusTheme — W-02 نوار دسته‌بندی‌های دایره‌ای (زبان NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  ریل افقی nx-rail از دایره‌های nx-catcircle
              (.nx-catcircle-img + .nx-catcircle-label). سربرگ
              ندارد (طبق قالب).
    موتور ریل: درگ‌پذیر خودکار main.js (.nx-rail) + فلش‌های
              data-rail-prev/next با شناسهٔ یکتا.
    گزینه‌ها:  product_categories/count (لایهٔ helpers) + show_icons
              + circle_size_pct (اندازهٔ دایره ٪) + circle_radius_pct (گردی ٪)
              + display (rail/grid) + cols
    داده:     nexus_widget_product_categories($widget) — title/image/icon/slug
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $cats = nexus_widget_product_categories($widget);

    $vitIcons = $widget->option('show_icons', 'yes') === 'yes';

    /* اندازهٔ دایره برحسب درصد (۰ تا ۱۰۰) از تنظیمات ابزارک.
       نگاشت: ۰٪ = ۴۰px … ۶۰٪ = ۸۸px (اندازهٔ پیش‌فرض) … ۱۰۰٪ = ۱۲۰px */
    $vitRaw  = $widget->option('circle_size_pct', 60);
    $vitPct  = ($vitRaw === null || $vitRaw === '') ? 60 : max(0, min(100, (int) $vitRaw));
    $vitSize = 40 + (int) round($vitPct * 0.8);

    /* گردی گوشه‌ها (border-radius) برحسب درصد از تنظیمات ابزارک.
       ۰٪ = مربع کامل … ۱۰۰٪ = دایرهٔ کامل (radius% = pct ÷ ۲). */
    $vitRadRaw = $widget->option('circle_radius_pct', 100);
    $vitRadPct = ($vitRadRaw === null || $vitRadRaw === '') ? 100 : max(0, min(100, (int) $vitRadRaw));
    $vitRadius = (int) round($vitRadPct / 2);

    /* دایره‌ها به هم نزدیک‌تر: عرض هر اسلات ریل متناسب با اندازهٔ دایره است */
    $vitSlotPx = max(110, $vitSize + 28);

    $vitDisplay = $widget->option('display', 'rail') === 'grid' ? 'grid' : 'rail';
    $vitCols    = (int) $widget->option('cols', 6) ?: 6;

    $vitRailId = 'nxCatsW' . ($widget->id ?? uniqid());
@endphp
@if(count($cats))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($vitDisplay === 'grid')
        {{-- حالت گرید چندردیفه --}}
        <div class="nx-catgrid nx-catgrid-{{ max(3, min(6, $vitCols)) }}">
        @else
        <div class="nx-rail" id="{{ $vitRailId }}">
        @endif
            @foreach($cats as $cat)
              <a class="nx-catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}"
                 @if($vitDisplay !== 'grid') style="width:{{ $vitSlotPx }}px"@endif>
                @if($vitIcons)
                  <span class="nx-catcircle-img" data-hue="{{ ($loop->index % 5) }}"
                        style="width:{{ $vitSize }}px;height:{{ $vitSize }}px;border-radius:{{ $vitRadius }}%">
                    @if($cat->image)
                      {{-- نسخهٔ پاسخگو ۲۲۰×۲۲۰ cover (دایرهٔ ≈۹۸px + رتینا) --}}
                      <img src="{{ nexus_img($cat->image, 220, 220, true) }}" width="220" height="220" alt="{{ $cat->title }}"
                           loading="lazy" decoding="async">
                    @else
                      <svg width="22" height="22"><use href="#i-{{ nexus_cat_icon($cat->icon) }}"/></svg>
                    @endif
                  </span>
                @endif
                <span class="nx-catcircle-label">{{ $cat->title }}</span>
              </a>
            @endforeach
        @if($vitDisplay === 'grid')
        </div>
        @else
        </div>
        @endif
      </div>
    </section>
@endif
