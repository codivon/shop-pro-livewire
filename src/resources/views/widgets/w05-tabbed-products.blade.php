{{-- ============================================================
    NexusTheme — W-05 اسلایدر محصول با تب (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + تب‌های nx-tabs (قرارداد main.js:
              ظرف [data-tabs="گروه"]، دکمه‌های button[data-tab="شناسه"].is-on
              و پنل‌های [data-pane="گروه"] > * با id) + ریل nx-rail--wide
              و کارت‌های nx-pcard.
    گزینه‌ها:  head (show_title/title/subtitle/icon) + تب ۱: tab1_title با
              source/count/only_* مشترک؛ تب‌های ۲..۴: tabN_title/tabN_source/
              tabN_categories + toggles کارت (show_discount/show_fav/...)
    داده:     nexus_widget_products($widget, overrides) برای هر تب —
              فیلتر دسته از طریق category_ids (شامل زیرشاخه‌ها)
    فال‌بک:   بدون ردیف گزینه (نصب تازه)، عنوان/منبع هر تب به پیش‌فرضِ
              کانفیگ برمی‌گردد تا بخش همیشه رندر شود؛ تب خالی از محصول
              همچنان حذف می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head  = nexus_head_data($widget, 'پیشنهاد ویژه اوپا', 'منتخب پیشنهادهای امروز', 'percent');

    /* تب‌ها: عنوان خالی یا بدون محصول → تب حذف می‌شود
       (پیش‌فرض‌های ویو = پیش‌فرض کانفیگ؛ در نصب تازه بدون ردیف گزینه،
       تب‌ها مثل قالب رندر می‌شوند) */
    $vitCfgs = [
        1 => ['title' => $widget->option('tab1_title', 'پیشنهاد ویژه'), 'source' => $widget->option('source', 'special'), 'catkey' => 'tab1_categories'],
        2 => ['title' => $widget->option('tab2_title', 'پرطرفدارها'), 'source' => $widget->option('tab2_source', 'mostsale'), 'catkey' => 'tab2_categories'],
        3 => ['title' => $widget->option('tab3_title', 'جدیدترین‌ها'), 'source' => $widget->option('tab3_source', 'newest'), 'catkey' => 'tab3_categories'],
        4 => ['title' => $widget->option('tab4_title', ''), 'source' => $widget->option('tab4_source', 'discount'), 'catkey' => 'tab4_categories'],
    ];

    $vitTabGroup = 'wtab' . ($widget->id ?? uniqid());

    $vitTabs = [];
    foreach ($vitCfgs as $vitI => $vitCfg) {
        if ((string) $vitCfg['title'] === '' || (string) $vitCfg['source'] === '') {
            continue;
        }
        $vitTabProducts = nexus_widget_products($widget, [
            'source'       => $vitCfg['source'],
            'category_ids' => nexus_widget_category_ids($widget, $vitCfg['catkey'], true),
        ]);
        if (count($vitTabProducts)) {
            $vitTabs[] = ['id' => $vitTabGroup . '-t' . $vitI, 'title' => $vitCfg['title'], 'products' => $vitTabProducts];
        }
    }

    $vitShowRating = $widget->option('show_rating', 'no') === 'yes';
    $vitWithTimer  = $widget->option('with_timer', 'no') === 'yes';
@endphp
@if(count($vitTabs))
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
            @if($head['link'] !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
            @endif
          </div>
        @endif

        <div data-tabs="{{ $vitTabGroup }}">
          @if(count($vitTabs) > 1)
            <div class="nx-tabs" style="margin-bottom:18px">
              @foreach($vitTabs as $vitTab)
                <button type="button" data-tab="{{ $vitTab['id'] }}"@if($loop->first) class="is-on"@endif>{{ $vitTab['title'] }}</button>
              @endforeach
            </div>
          @endif

          <div class="nx-wpanes" data-pane="{{ $vitTabGroup }}">
            @foreach($vitTabs as $vitTab)
              @php $vitPaneRailId = $vitTab['id'] . '-rail'; @endphp
              <div id="{{ $vitTab['id'] }}"@if(!$loop->first) style="display:none"@endif>
                <div class="flex aic g8" style="justify-content:flex-end;margin-bottom:12px">
                  <div class="nx-rail-nav">
                    <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitPaneRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                    <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitPaneRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                  </div>
                </div>
                <div class="nx-rail nx-rail--wide" id="{{ $vitPaneRailId }}">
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
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
