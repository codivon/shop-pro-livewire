{{-- ============================================================
    NexusTheme — MAIN-SLIDER اسلایدر اصلی و محصولات شگفت‌انگیز
    (زبان طراحی NEXSU)
    ------------------------------------------------------------
    این ابزارک «هرگز» تمام‌صفحه نمی‌شود؛ همیشه دوستونه است:
      • ستون اسلایدر: صحنهٔ فقط‌تصویر nx-ms-hero با دات/فلش/
        سوایپ/اتوپلی (موتور درون‌خطی data-nx-scene).
      • ستون کناری «محصولات شگفت‌انگیز»: پنل nx-ms-special با
        تایمر nx-countdown--volt، بج درصد تخفیف، تصویر بزرگ،
        امتیاز، عنوان فارسی/انگلیسی، قیمت + قیمت قدیم، دکمهٔ
        «خرید محصول» و دات‌های چرخشی بین محصولات ویژه.
      • ستون کناری «بنرها»: تصاویر بنر گروه انتخابی (nx-ms-banner).
      • اگر هر دو خاموش باشد → دو بنر نمونه در ستون کناری رندر
        می‌شود تا چیدمان دوستونه حفظ بماند.
      • جایگاه ستون کناری: راست/چپ (banner_position).
    گزینه‌ها:  number/show_moment/moment_number/show_banners/
              banner_number/banner_position/ordering +
              slider_group + banner_group + bg/container/mt
    داده:     nexus_widget_sliders + nexus_widget_products +
              nexus_widget_banners
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    $vitNumber  = max(1, (int) $widget->option('number', 5) ?: 5);
    $vitOrder   = $widget->option('ordering', 'asc') === 'desc' ? 'desc' : 'asc';

    /* اسلایدها — فقط تصویر + لینک (بدون متن) */
    $vitGroup   = (string) ($widget->option('slider_group', 'main_sliders') ?: 'main_sliders');
    $vitSliders = nexus_widget_sliders($widget, $vitGroup, $vitNumber);

    $vitShowMoment = $widget->option('show_moment', 'yes') !== 'no';
    $vitMomentNum  = max(1, (int) $widget->option('moment_number', 6) ?: 6);

    /* ستون شگفت‌انگیز — محصولات ویژهٔ فعال با تایمر پایان ویژگی */
    $vitMoment = collect();
    $vitTimer  = 0;
    if ($vitShowMoment) {
        $vitMoment = nexus_widget_products($widget, ['source' => 'special', 'count' => $vitMomentNum, 'only_available' => 'yes', 'only_discount' => 'no', 'only_special' => 'no']);
        $vitMoment = $vitMoment->filter(fn ($p) => $p->isSpecial() && $p->special_end_date && now()->lt($p->special_end_date))->values();
        $vitFirst  = $vitMoment->first();
        if ($vitFirst && $vitFirst->special_end_date) {
            $vitTimer = now()->diffInSeconds($vitFirst->special_end_date);
        }
    }

    /* بنرهای کناری — از گروه بنر انتخابی */
    $vitShowBanners = $widget->option('show_banners', 'no') === 'yes';
    $vitBannerNum   = max(1, (int) $widget->option('banner_number', 2) ?: 2);
    $vitBannerGroup = (string) ($widget->option('banner_group', 'main_slider_banners') ?: 'main_slider_banners');
    $vitBanners     = $vitShowBanners ? nexus_widget_banners($widget, $vitBannerGroup, $vitBannerNum) : collect();

    $vitSide  = $widget->option('banner_position', 'right') !== 'left' ? 'right' : 'left';

    /* فال‌بک ستون کناری: وقتی نه شگفت‌انگیز هست و نه بنر،
       دو بنر نمونه رندر می‌شود تا چیدمان دوستونه حفظ بماند. */
    $vitFallbackBanners = [];
    if (! ($vitShowMoment && count($vitMoment)) && ! count($vitBanners)) {
        $vitFallbackBanners = [
            ['img' => 'themes/NexusTheme/img/screen.jpg',  't' => 'فروش ویژهٔ اوپا',   'href' => route('front.products.specials')],
            ['img' => 'themes/NexusTheme/img/laptop.jpg', 't' => 'تخفیف‌های پایان فصل', 'href' => route('front.products.discount')],
        ];
    }

    $vitHasSide = ($vitShowMoment && count($vitMoment)) || count($vitBanners) || count($vitFallbackBanners);

    /* فال‌بک تصویری اسلایدر — بدون اسلاید، یک اسلاید نمونه تا صحنه زنده بماند */
    $vitFallback = $vitSliders->isEmpty();

    $vitSceneId  = 'nxMsW' . ($widget->id ?? uniqid());
    $vitSpSceneId = 'nxMsSpW' . ($widget->id ?? uniqid());
    $vitSpeed    = max(2500, (int) $widget->option('autoplay_speed', 5200) ?: 5200);
@endphp
@if(count($vitSliders) || $vitFallback || $vitHasSide)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-ms{{ $vitSide === 'left' ? ' nx-ms--side-left' : '' }}">
          {{-- ===== ستون اسلایدر (صحنهٔ فقط‌تصویر) ===== --}}
          <div class="nx-ms-hero" data-nx-scene data-nx-interval="{{ $vitSpeed }}" id="{{ $vitSceneId }}"
               role="region" aria-roledescription="carousel" aria-label="اسلایدر اصلی">
            @foreach($vitSliders as $slider)
              <div class="nx-ms-slide{{ $loop->first ? ' is-on' : '' }}" data-nx-slide>
                <a href="{{ $slider->link ?: '#' }}" aria-label="{{ $slider->title ?: 'اسلایدر اصلی' }}">
                  <img src="{{ nexus_media_url($slider->image) }}"
                       @if(!$loop->first) loading="lazy" @endif decoding="async"
                       alt="{{ $slider->title ?: 'اسلایدر اصلی' }}">
                </a>
              </div>
            @endforeach
            @if($vitFallback)
              <div class="nx-ms-slide is-on" data-nx-slide>
                <a href="/products" aria-label="فروش ویژهٔ اوپا">
                  <img src="{{ asset('themes/NexusTheme/img/hero-rig.jpg') }}"
                       decoding="async" alt="فروش ویژهٔ اوپا">
                </a>
              </div>
            @endif
            <div class="nx-scene-dots">
              @if(count($vitSliders))
                @foreach($vitSliders as $slider)
                  <button type="button" class="nx-scene-dot{{ $loop->first ? ' is-on' : '' }}" data-nx-dot aria-label="اسلاید {{ nexus_fa_num($loop->iteration) }}"></button>
                @endforeach
              @else
                <button type="button" class="nx-scene-dot is-on" data-nx-dot aria-label="اسلاید ۱"></button>
              @endif
            </div>
            <div class="nx-scene-arrows">
              <button type="button" class="nx-icon-btn" data-nx-prev aria-label="اسلاید قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button type="button" class="nx-icon-btn" data-nx-next aria-label="اسلاید بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
          </div>

          @if($vitHasSide)
            {{-- ===== ستون کناری ===== --}}
            <div class="nx-ms-side">
              @if($vitShowMoment && count($vitMoment))
                {{-- پنل شگفت‌انگیز با تایمر و صحنهٔ چرخش محصولات --}}
                <div class="nx-ms-special" data-nx-scene data-nx-interval="{{ $vitSpeed }}" id="{{ $vitSpSceneId }}">
                  <div class="nx-ms-sp-head">
                    <span class="nx-ms-sp-logo"><svg width="18" height="18"><use href="#i-flame"/></svg> شگفت‌انگیز اوپا</span>
                    <span class="nx-ms-live"><i></i> زنده</span>
                  </div>

                  {{-- تایمر چهارخانه: روز/ساعت/دقیقه/ثانیه --}}
                  @if($vitTimer > 0)
                    <div class="nx-countdown nx-countdown--volt nx-ms-cd" data-countdown="{{ (int) $vitTimer }}" dir="ltr" aria-label="زمان باقی‌ماندهٔ پیشنهاد ویژه">
                      <div class="nx-cd-cell"><b class="cd-d">۰۰</b><span>روز</span></div>
                      <div class="nx-cd-cell"><b class="cd-h">۰۰</b><span>ساعت</span></div>
                      <div class="nx-cd-cell"><b class="cd-m">۰۰</b><span>دقیقه</span></div>
                      <div class="nx-cd-cell"><b class="cd-s">۰۰</b><span>ثانیه</span></div>
                    </div>
                  @endif

                  {{-- صحنهٔ چرخش محصولات — اسلایدها داخل .nx-ms-stage؛
                       ریشهٔ data-nx-scene روی کل پنل است تا دات‌های بیرون صحنه هم سینک شوند --}}
                  <div class="nx-ms-stage">
                    @foreach($vitMoment as $product)
                      @php
                          $vitOld = $product->getLowestDiscount(true);
                          $vitNew = $product->getLowestPrice(true);
                          $vitOff = ($vitOld && $vitNew && $vitOld > $vitNew) ? (int) round((($vitOld - $vitNew) / $vitOld) * 100) : 0;
                          $vitRate = (float) ($product->rating ?? 0);
                          $vitRateCnt = (int) ($product->reviews_count ?? 0);
                      @endphp
                      <a class="nx-ms-sp-slide{{ $loop->first ? ' is-on' : '' }}" data-nx-slide
                         href="{{ route('front.products.show', ['product' => $product]) }}">
                        @if($vitOff > 0)
                          <span class="nx-ms-sp-off">٪{{ nexus_fa_num($vitOff) }} <small>تخفیف</small></span>
                        @endif
                        <img class="nx-ms-sp-img"
                             src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                             @if(!$loop->first) loading="lazy" decoding="async" @endif
                             alt="{{ $product->image_alt ?: $product->title }}">
                        @if($vitRate > 0)
                          <span class="nx-ms-sp-rate">
                            <svg><use href="#i-star"/></svg>
                            {{ nexus_fa_num(str_replace('.', '٫', (string) round($vitRate, 1))) }}
                            @if($vitRateCnt > 0)<small>({{ nexus_fa_num($vitRateCnt) }} نفر)</small>@endif
                          </span>
                        @endif
                        <span class="nx-ms-sp-name">{{ $product->title }}</span>
                        @if(trim((string) $product->title_en) !== '')
                          <span class="nx-ms-sp-en" dir="ltr">{{ $product->title_en }}</span>
                        @endif
                        <span class="nx-ms-sp-price">
                          <b>{{ nexus_fa_num(number_format($vitNew ?: $product->getLowestPrice())) }} <small>تومان</small></b>
                          @if($vitOld && $vitNew && $vitOld > $vitNew)
                            <s>{{ nexus_fa_num(number_format($vitOld)) }}</s>
                          @endif
                        </span>
                        <span class="nx-btn nx-btn--primary nx-btn--sm"><svg width="14" height="14"><use href="#i-cart"/></svg> خرید محصول</span>
                      </a>
                    @endforeach
                  </div>
                  <div class="nx-scene-dots nx-ms-dots">
                    @foreach($vitMoment as $product)
                      <button type="button" class="nx-scene-dot{{ $loop->first ? ' is-on' : '' }}" data-nx-dot aria-label="محصول {{ nexus_fa_num($loop->iteration) }}"></button>
                    @endforeach
                  </div>

                  <a class="nx-btn nx-btn--ghost nx-btn--sm" href="/products?sort_field=special">
                    مشاهده همهٔ شگفت‌انگیزها <svg width="14" height="14"><use href="#i-chev-left"/></svg>
                  </a>
                </div>
              @endif
              @if(count($vitBanners))
                @foreach($vitBanners as $banner)
                  <a class="nx-ms-banner" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر کنار اسلایدر' }}">
                    <img src="{{ nexus_media_url($banner->image) }}"
                         loading="lazy" decoding="async" alt="{{ $banner->title ?: 'بنر کنار اسلایدر' }}">
                  </a>
                @endforeach
              @elseif(count($vitFallbackBanners))
                {{-- فال‌بک — ستون کناری هرگز خالی نمی‌ماند تا اسلایدر تمام‌صفحه نشود --}}
                @foreach($vitFallbackBanners as $vitFb)
                  <a class="nx-ms-banner" href="{{ $vitFb['href'] }}" aria-label="{{ $vitFb['t'] }}">
                    <img src="{{ asset($vitFb['img']) }}" loading="lazy" decoding="async" alt="{{ $vitFb['t'] }}">
                  </a>
                @endforeach
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
    @once
      <script>
        /* موتور صحنهٔ اسلاید nx — دات/فلش/سوایپ/اتوپلی (درون‌خطی) */
        (function () {
          'use strict';
          function initScene(root) {
            if (root.__nxSceneBound) return;
            root.__nxSceneBound = true;
            var slides = Array.prototype.slice.call(root.querySelectorAll('[data-nx-slide]'));
            if (!slides.length) return;
            var dots = Array.prototype.slice.call(root.querySelectorAll('[data-nx-dot]'));
            var iv = parseInt(root.getAttribute('data-nx-interval') || '5200', 10);
            var cur = 0, timer = null, n = slides.length;
            function go(i) {
              cur = (i + n) % n;
              slides.forEach(function (s, k) { s.classList.toggle('is-on', k === cur); });
              dots.forEach(function (d, k) {
                d.classList.toggle('is-on', k === cur);
                d.setAttribute('aria-current', k === cur ? 'true' : 'false');
              });
            }
            function stop() { if (timer) { clearInterval(timer); timer = null; } }
            function play() { stop(); if (n > 1 && iv > 0) timer = setInterval(function () { go(cur + 1); }, iv); }
            Array.prototype.forEach.call(root.querySelectorAll('[data-nx-prev]'), function (b) {
              b.addEventListener('click', function () { go(cur - 1); play(); });
            });
            Array.prototype.forEach.call(root.querySelectorAll('[data-nx-next]'), function (b) {
              b.addEventListener('click', function () { go(cur + 1); play(); });
            });
            dots.forEach(function (d, k) { d.addEventListener('click', function () { go(k); play(); }); });
            root.addEventListener('mouseenter', stop);
            root.addEventListener('mouseleave', play);
            var x0 = null;
            root.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; stop(); }, { passive: true });
            root.addEventListener('touchend', function (e) {
              if (x0 === null) return;
              var dx = e.changedTouches[0].clientX - x0; x0 = null;
              if (Math.abs(dx) > 42) go(dx > 0 ? cur - 1 : cur + 1);
              play();
            }, { passive: true });
            play();
          }
          function boot() { document.querySelectorAll('[data-nx-scene]').forEach(initScene); }
          boot();
          document.addEventListener('nexus:navigated', boot);
        })();
      </script>
    @endonce
@endif
