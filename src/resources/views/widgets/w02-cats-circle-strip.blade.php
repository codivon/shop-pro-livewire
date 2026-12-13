{{-- ============================================================
    VITRIN Theme — W-02 نوار دسته‌بندی‌های دایره‌ای
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-02) — .rail.pw-6[data-rail] با
              .catcircle (.cimg + .clabel). سربرگ ندارد (طبق قالب).
    موتور ریل: theme.js → initRails روی .rail-track.
    گزینه‌ها:  product_categories/count (لایهٔ helpers) + show_icons
              + circle_size_pct (اندازهٔ دایره ٪) + circle_radius_pct (گردی ٪)
    داده:     vitrin_widget_product_categories($widget) — title/image/icon/slug
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $cats = vitrin_widget_product_categories($widget);

    $vitIcons = $widget->option('show_icons', 'yes') === 'yes';

    /* فاز ۲۴۱ — اندازهٔ دایره برحسب درصد (۰ تا ۱۰۰) از تنظیمات ابزارک.
       نگاشت: ۰٪ = ۴۰px … ۶۰٪ = ۸۸px (اندازهٔ پیش‌فرض قالب) … ۱۰۰٪ = ۱۲۰px */
    $vitRaw  = $widget->option('circle_size_pct', 60);
    $vitPct  = ($vitRaw === null || $vitRaw === '') ? 60 : max(0, min(100, (int) $vitRaw));
    $vitSize = 40 + (int) round($vitPct * 0.8);

    /* فاز ۲۴۲ — گردی گوشه‌ها (border-radius) برحسب درصد از تنظیمات ابزارک.
       ۰٪ = مربع کامل … ۱۰۰٪ = دایرهٔ کامل.
       نگاشت نهایی روی CSS: radius% = pct ÷ ۲  (چون برای مربع، border-radius:50%
       یعنی دایرهٔ کامل؛ مقدار بالاتر بی‌اثر است) — پیش‌فرض ۱۰۰٪ = دایره. */
    $vitRadRaw = $widget->option('circle_radius_pct', 100);
    $vitRadPct = ($vitRadRaw === null || $vitRadRaw === '') ? 100 : max(0, min(100, (int) $vitRadRaw));
    $vitRadius = (int) round($vitRadPct / 2);

    /* فاز ۲۴۱ — دایره‌ها به هم نزدیک‌تر شوند: عرض هر اسلات ریل به‌جای ۱۹۴px
       ثابت، متناسب با اندازهٔ دایره است (اندازهٔ دایره + ۲۸px نفس برای برچسب)
       تا فاصلهٔ بصری بین دایره‌ها فقط ~۴۲px باشد (قبلاً ~۱۲۰px). */
    $vitSlotPx = max(110, $vitSize + 28);

    $vitDisplay = $widget->option('display', 'rail') === 'grid' ? 'grid' : 'rail';
    $vitCols    = (int) $widget->option('cols', 6) ?: 6;
    $vitSoft  = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp
@if(count($cats))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($vitDisplay === 'grid')
        {{-- فاز ۲۲۶ — حالت گرید چندردیفه (مثل «دسته‌بندی‌های پرطرفدار» نسخهٔ ۲ صفحهٔ اصلی قالب) --}}
        <div class="grid gc{{ max(3, min(8, $vitCols)) }}">
        @else
        <div class="rail pw-6" data-rail style="--pw: {{ $vitSlotPx }}px">
          <div class="rail-track">
        @endif
            @foreach($cats as $cat)
              <a class="catcircle" href="{{ route('front.products.category', ['category' => $cat]) }}">
                @if($vitIcons)
                  <span class="cimg {{ $vitSoft[$loop->index % count($vitSoft)] }}" style="width:{{ $vitSize }}px;height:{{ $vitSize }}px;border-radius:{{ $vitRadius }}%">
                    @if($cat->image)
                      {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۲۲۰×۲۲۰ cover (دایرهٔ ≈۹۸px + رتینا؛
                           object-fit:cover قبلاً همین برش را در مرورگر می‌زد) --}}
                      <img src="{{ vitrin_img($cat->image, 220, 220, true) }}" width="220" height="220" alt="{{ $cat->title }}"
                           loading="lazy" decoding="async"
                           style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                    @else
                      <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($cat->icon) }}"/></svg>
                    @endif
                  </span>
                @endif
                <span class="clabel">{{ $cat->title }}</span>
              </a>
            @endforeach
        @if($vitDisplay !== 'grid')
          </div>
        @endif
        </div>
      </div>
    </section>
@endif
