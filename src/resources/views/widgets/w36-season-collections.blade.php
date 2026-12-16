{{-- ============================================================
    NexusTheme — W-36 کالکشن‌های فصل (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + فلش‌های nx-rail-nav (قرارداد
              data-rail-prev/next با شناسهٔ ریل) + ریل nx-rail با
              جعبه‌های کالکشن nx-wcol (گرادیان توکن‌محور + تصویر).
    داده:     nexus_widget_banners($widget) — عنوان/توضیح/لینک/تصویر هر
              کالکشن؛ گرادیان‌های نکسو (violet/dark/fire) چرخشی.
              ارتفاع از گزینهٔ banner_height (فال‌بک ۱۸۰px مارک‌آپ قالب).
    فال‌بک:   گروه بنر خالی → ۳ کالکشن نمونهٔ قالب با همان مارک‌آپ
              (بدون تصویر).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);
    $head = nexus_head_data($widget, 'کالکشن‌های فصل', 'چیدمان‌های منتخب برای حال‌وهوای این روزها', 'grid');

    $vitMinHeight = (int) $widget->option('banner_height', 0) > 0
        ? (int) $widget->option('banner_height', 180)
        : 180;
    $vitTarget = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* گرادیان‌های کالکشن به ترتیب (توکن‌های نکسو) */
    $vitGrads = ['nx-wcol--violet', 'nx-wcol--dark', 'nx-wcol--fire'];

    /* فال‌بک محتوایی — گروه بنر خالی → ۳ کالکشن نمونه؛
       آبجکت‌های ثابت با همان فیلدهای Banner تا حلقه دست‌نخورده بماند */
    if ($vitBanners->isEmpty()) {
        $vitBanners = collect([
            (object) ['title' => 'کالکشن پاییزی', 'description' => 'ساعت و اکسسوری با رنگ‌های گرم امسال', 'image' => null, 'link' => ''],
            (object) ['title' => 'کالکشن گیمرها', 'description' => 'هر آنچه یک ست‌آپ واقعی لازم دارد', 'image' => null, 'link' => ''],
            (object) ['title' => 'کالکشن آشپزخانه', 'description' => 'برقی‌هایی که آشپزی را دلپذیر می‌کنند', 'image' => null, 'link' => ''],
        ]);
    }

    $nxRailId = 'nx-rail-w' . ($widget->id ?? uniqid('w'));
@endphp
@if(count($vitBanners))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            <div class="nx-rail-nav">
              <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
          </div>
        @endif
        <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
          @foreach($vitBanners as $banner)
            <a class="nx-wcol {{ $vitGrads[$loop->index % count($vitGrads)] }}"
               href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
               style="min-height:{{ $vitMinHeight }}px"
               aria-label="{{ $banner->title ?: 'کالکشن' }}">
              <div style="position:relative;z-index:2">
                @if(trim((string) $banner->title) !== '')
                  <span class="nx-wcol-title">{{ $banner->title }}</span>
                @endif
                @if(trim((string) $banner->description) !== '')
                  <span class="nx-wcol-sub">{{ $banner->description }}</span>
                @endif
              </div>
              @if($banner->image)
                <img class="nx-wcol-img" src="{{ nexus_img($banner->image, 640, 640) }}" loading="lazy" decoding="async"
                     alt="{{ $banner->title ?: 'کالکشن' }}">
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
