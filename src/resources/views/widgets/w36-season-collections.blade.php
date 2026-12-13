{{-- ============================================================
    VITRIN Theme — W-36 کالکشن‌های فصل
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-36) — sec-head با data-rail-scope و
              دات‌ها/فلش‌ها + rail pw-3 با جعبه‌های .bbox متنی + تصویر .bimg.
    داده:     vitrin_widget_banners($widget) — عنوان/توضیح/لینک/تصویر هر
              کالکشن؛ گرادیان‌های قالب (violet/dark/orange) چرخشی.
              ارتفاع از گزینهٔ banner_height (فال‌بک ۱۸۰px مارک‌آپ قالب).
    فال‌بک:   گروه بنر خالی → ۳ جعبهٔ متنی/گرادیانی نمونهٔ قالب (W-36) با
              همان مارک‌آپ (بدون تصویر).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);
    $head = vitrin_head_data($widget, 'کالکشن‌های فصل', 'چیدمان‌های منتخب برای حال‌وهوای این روزها', 'layers');

    $vitMinHeight = (int) $widget->option('banner_height', 0) > 0
        ? (int) $widget->option('banner_height', 180)
        : 180;
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* گرادیان‌های قالب W-36 به ترتیب */
    $vitGrads = ['grad-violet', 'grad-dark', 'grad-orange'];

    /* فال‌بک محتوایی — گروه بنر خالی → ۳ کالکشن نمونهٔ قالب (W-36)؛
       آبجکت‌های ثابت با همان فیلدهای Banner تا حلقه دست‌نخورده بماند */
    if ($vitBanners->isEmpty()) {
        $vitBanners = collect([
            (object) ['title' => 'کالکشن پاییزی', 'description' => 'ساعت و اکسسوری با رنگ‌های گرم امسال', 'image' => null, 'link' => ''],
            (object) ['title' => 'کالکشن گیمرها', 'description' => 'هر آنچه یک ست‌آپ واقعی لازم دارد', 'image' => null, 'link' => ''],
            (object) ['title' => 'کالکشن آشپزخانه', 'description' => 'برقی‌هایی که آشپزی را دلپذیر می‌کنند', 'image' => null, 'link' => ''],
        ]);
    }
@endphp
@if(count($vitBanners))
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
        <div class="rail pw-3" data-rail>
          <div class="rail-track">
            @foreach($vitBanners as $banner)
              <a class="bbox {{ $vitGrads[$loop->index % count($vitGrads)] }}"
                 href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                 style="min-height:{{ $vitMinHeight }}px"
                 aria-label="{{ $banner->title ?: 'کالکشن' }}">
                <div style="position:relative;z-index:2">
                  @if(trim((string) $banner->title) !== '')
                    <div class="btitle">{{ $banner->title }}</div>
                  @endif
                  @if(trim((string) $banner->description) !== '')
                    <div class="bsub">{{ $banner->description }}</div>
                  @endif
                </div>
                @if($banner->image)
                  <img class="bimg" src="{{ vitrin_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'کالکشن' }}">
                @endif
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
