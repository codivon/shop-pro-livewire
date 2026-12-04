{{-- ============================================================
    VITRIN Theme — W-05 اسلایدر محصول با تب
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-05) — sec-head (با .minitabs و
              دات/فلش‌های ریل) + .rail.pw-6[data-rail] و کارت‌های .pcard.
              تب‌ها با قرارداد theme.js → initTabs: جعبهٔ [data-tabs]،
              دکمه‌های [data-tab] و پنل‌های [data-panel] (اولین پنل .on).
              پنل‌های پنهان با position:absolute عرضشان حفظ می‌شود تا
              setupTrack در همان لود اندازه‌گیری درستی داشته باشد.
    گزینه‌ها:  head (show_title/title/subtitle/icon) + تب ۱: tab1_title با
              source/count/only_* مشترک؛ تب‌های ۲..۴: tabN_title/tabN_source/
              tabN_categories + toggles کارت (show_discount/show_fav/...)
    داده:     vitrin_widget_products($widget, overrides) برای هر تب —
              فیلتر دسته از طریق category_ids (شامل زیرشاخه‌ها)
    فال‌بک:   بدون ردیف گزینه (نصب تازه)، عنوان/منبع هر تب به پیش‌فرضِ
              کانفیگ برمی‌گردد تا بخش همیشه رندر شود؛ تب خالی از محصول
              همچنان حذف می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head  = vitrin_head_data($widget, 'پیشنهاد ویژه اوپا', 'منتخب پیشنهادهای امروز', 'percent');

    /* رنگ پس‌زمینهٔ sec-ico بر اساس کلید آیکون (مطابق پالت قالب) */
    $vitSoft = [
        'flame' => 'orange', 'sparkles' => 'red', 'percent' => 'red', 'target' => 'red',
        'gift' => 'red', 'news' => 'red', 'trend' => 'green', 'basket' => 'green',
        'leaf' => 'green', 'truck' => 'green', 'medal' => 'gold', 'star' => 'gold',
        'send' => 'gold', 'eye' => 'violet', 'book' => 'violet', 'instagram' => 'pink',
        'store' => 'ink', 'award' => 'ink', 'grid' => 'ink', 'search' => 'ink', 'zap' => 'orange',
    ];

    /* تب‌ها: عنوان خالی یا بدون محصول → تب حذف می‌شود
       (پیش‌فرض‌های ویو = پیش‌فرض کانفیگ؛ در نصب تازه بدون ردیف گزینه،
       تب‌ها مثل قالب رندر می‌شوند) */
    $vitCfgs = [
        1 => ['title' => $widget->option('tab1_title', 'پیشنهاد ویژه'), 'source' => $widget->option('source', 'special'), 'catkey' => 'tab1_categories'],
        2 => ['title' => $widget->option('tab2_title', 'پرطرفدارها'), 'source' => $widget->option('tab2_source', 'mostsale'), 'catkey' => 'tab2_categories'],
        3 => ['title' => $widget->option('tab3_title', 'جدیدترین‌ها'), 'source' => $widget->option('tab3_source', 'newest'), 'catkey' => 'tab3_categories'],
        4 => ['title' => $widget->option('tab4_title', ''), 'source' => $widget->option('tab4_source', 'discount'), 'catkey' => 'tab4_categories'],
    ];

    $vitTabs = [];
    foreach ($vitCfgs as $vitI => $vitCfg) {
        if ((string) $vitCfg['title'] === '' || (string) $vitCfg['source'] === '') {
            continue;
        }
        $vitTabProducts = vitrin_widget_products($widget, [
            'source'       => $vitCfg['source'],
            'category_ids' => vitrin_widget_category_ids($widget, $vitCfg['catkey'], true),
        ]);
        if (count($vitTabProducts)) {
            $vitTabs[] = ['id' => 't' . $vitI, 'title' => $vitCfg['title'], 'products' => $vitTabProducts];
        }
    }

    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
@endphp
@if(count($vitTabs))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div data-tabs>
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
            <div class="row g12">
              @if(count($vitTabs) > 1)
                <div class="minitabs">
                  @foreach($vitTabs as $vitTab)
                    <button type="button" data-tab="{{ $vitTab['id'] }}"@if($loop->first) class="on"@endif>{{ $vitTab['title'] }}</button>
                  @endforeach
                </div>
              @endif
              <div class="row g8 ms-auto">
                <div class="dots" data-dots></div>
                <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
              </div>
            </div>
          </div>
          <div class="vit-tabpanels">
            @foreach($vitTabs as $vitTab)
              <div data-panel="{{ $vitTab['id'] }}"@if($loop->first) class="on"@endif>
                <div class="rail pw-6" data-rail>{{-- فاز ۲۴۱ — حداقل ۶ کارت در دید --}}
                  <div class="rail-track">
                    @foreach($vitTab['products'] as $product)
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
            @endforeach
          </div>
        </div>
      </div>
    </section>
    @once
      {{-- پنل‌های تب: پنهان با حفظ عرض (برای اندازه‌گیری درست rail) --}}
      <style>
        .vit-tabpanels { position: relative; }
        .vit-tabpanels > [data-panel] { position: absolute; inset-inline: 0; top: 0; visibility: hidden; pointer-events: none; }
        .vit-tabpanels > [data-panel].on { position: static; visibility: visible; pointer-events: auto; }
      </style>
    @endonce
@endif
