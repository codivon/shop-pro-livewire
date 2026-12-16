{{-- ============================================================
    NexusTheme — FULLSCREEN-SLIDER اسلایدر تمام صفحه (زبان NEXSU)
    ------------------------------------------------------------
    ابزارک درخواستی مدیر: اسلایدری که «همیشه بدون فاصلهٔ راست/چپ»
    و چسبیده به لبه‌های صفحه رندر می‌شود (بدون کانتینر محدود —
    nx-container--full).
      • دو حالت نمایش (گزینهٔ display_mode):
          images → فقط تصاویر تمام‌شونده (بدون متن — صحنهٔ
                    nx-fslider با دات/فلش/سوایپ موتور data-nx-scene)
          hero   → مثل اسلایدر هیرو W-01: پس‌زمینهٔ گرید/اسکن‌لاین
                    + عنوان/توضیحات/دکمه از فیلدهای اسلایدر
      • تنظیمات حالت هیرو (برچسب/عنوان/توضیح/متن و لینک دکمه)
        به‌عنوان مقدار پیش‌فرضِ اسلایدهایی که فیلد متن ندارند
        استفاده می‌شوند.
      • گروه اسلایدر: پیش‌فرض fullscreen_slider + تعداد/ترتیب/
        ارتفاع/دات/فلش.
    داده:     nexus_widget_sliders($widget, group, count)
    فال‌بک:   گروه خالی → تصاویر نمونه تا صحنه زنده بماند.
    ============================================================ --}}
@php
    $vitMode   = $widget->option('display_mode', 'images') === 'hero' ? 'hero' : 'images';
    $vitGroup  = (string) ($widget->option('slider_group', 'fullscreen_slider') ?: 'fullscreen_slider');
    $vitCount  = max(1, (int) $widget->option('slider_count', 5) ?: 5);

    $vitSliders = nexus_widget_sliders($widget, $vitGroup, $vitCount);

    /* تنظیمات هیرو (فقط در حالت hero مصرف می‌شود) */
    $vitHeroTag      = trim((string) $widget->option('hero_tag', '')) ?: 'پیشنهاد ویژه';
    $vitHeroTitle    = trim((string) $widget->option('hero_title', '')) ?: 'اسلایدر تمام صفحه';
    $vitHeroDesc     = trim((string) $widget->option('hero_desc', ''));
    $vitHeroBtnText  = trim((string) $widget->option('hero_btn_text', '')) ?: 'مشاهده کنید';
    $vitHeroBtnLink  = trim((string) $widget->option('hero_btn_link', '')) ?: '/products';

    $vitHeight = (int) $widget->option('slider_height', 520);
    $vitDots   = $widget->option('show_bullets', 'yes') === 'yes';
    $vitArrows = $widget->option('show_arrows', 'yes') === 'yes';
    $vitMt     = (int) $widget->option('mt', 0);
    $vitSpeed  = max(2500, (int) $widget->option('autoplay_speed', 5200) ?: 5200);

    /* فال‌بک تصویری — گروه خالی، اسلاید نمونه */
    $vitFallback = $vitSliders->isEmpty();
    $vitFallbackImgs = [
        ['img' => 'themes/NexusTheme/img/laptop.jpg', 'title' => $vitHeroTitle, 'desc' => $vitHeroDesc ?: 'تخفیف‌های ویژهٔ اوپا را از دست ندهید', 'link' => $vitHeroBtnLink],
        ['img' => 'themes/NexusTheme/img/screen.jpg',  'title' => 'جشنوارهٔ فروش ویژه',  'desc' => $vitHeroDesc ?: 'هزاران کالا با قیمت باورنکردنی',        'link' => $vitHeroBtnLink],
    ];

    $vitSceneId = 'nxFsW' . ($widget->id ?? uniqid());
@endphp
@if(count($vitSliders) || $vitFallback)
    <section class="nx-section nx-wsec"@if($vitMt > 0) style="margin-top:{{ $vitMt }}px; padding-block:0"@else style="padding-block:0"@endif>
      <div class="nx-container nx-container--full nx-container--flush">
        <div class="nx-fslider nx-fslider--full"
             data-nx-scene data-nx-interval="{{ $vitSpeed }}" id="{{ $vitSceneId }}"
             role="region" aria-roledescription="carousel" aria-label="اسلایدر تمام صفحه">
          @foreach($vitSliders as $slider)
            <div class="nx-fslider-slide{{ $loop->first ? ' is-on' : '' }}" data-nx-slide
                 @if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
              @if($vitMode === 'hero')
                <div class="nx-hero nx-hero--wsec nx-scanlines" style="min-height:inherit">
                  <div class="nx-grid-bg"></div>
                  <div class="nx-hero-inner">
                    <div class="nx-hero-slide is-on" style="display:grid">
                      <div class="nx-hero-copy">
                        <span class="nx-hero-kicker"><i></i> {{ $vitHeroTag }}</span>
                        <h2 class="nx-hero-title">{{ $slider->title ?: $vitHeroTitle }}</h2>
                        @if(trim((string) $slider->description) !== '' || $vitHeroDesc !== '')
                          <p class="nx-hero-sub">{{ $slider->description ?: $vitHeroDesc }}</p>
                        @endif
                        <div class="nx-hero-cta">
                          <a class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" href="{{ $slider->link ?: $vitHeroBtnLink }}">
                            {{ $vitHeroBtnText }} <svg width="17" height="17"><use href="#i-arrow-left"/></svg>
                          </a>
                        </div>
                      </div>
                      <div class="nx-hero-visual">
                        <div class="nx-hv-img">
                          <img src="{{ $slider->image ? nexus_media_url($slider->image) : asset('/no-image-product.svg') }}"
                               @if(!$loop->first) loading="lazy" @endif decoding="async"
                               alt="{{ $slider->title ?: $vitHeroTitle }}">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              @else
                <a class="nx-fslider-link" href="{{ $slider->link ?: '#' }}"
                   aria-label="{{ $slider->title ?: 'اسلایدر تمام صفحه' }}">
                  <img class="nx-fslider-img" src="{{ nexus_media_url($slider->image) }}"
                       @if(!$loop->first) loading="lazy" @endif decoding="async"
                       alt="{{ $slider->title ?: 'اسلایدر تمام صفحه' }}">
                </a>
              @endif
            </div>
          @endforeach
          @if($vitFallback)
            @foreach($vitFallbackImgs as $vitFb)
              <div class="nx-fslider-slide{{ $loop->first ? ' is-on' : '' }}" data-nx-slide
                   @if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
                @if($vitMode === 'hero')
                  <div class="nx-hero nx-hero--wsec nx-scanlines" style="min-height:inherit">
                    <div class="nx-grid-bg"></div>
                    <div class="nx-hero-inner">
                      <div class="nx-hero-slide is-on" style="display:grid">
                        <div class="nx-hero-copy">
                          <span class="nx-hero-kicker"><i></i> {{ $vitHeroTag }}</span>
                          <h2 class="nx-hero-title">{{ $vitFb['title'] }}</h2>
                          <p class="nx-hero-sub">{{ $vitFb['desc'] }}</p>
                          <div class="nx-hero-cta">
                            <a class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" href="{{ $vitFb['link'] }}">
                              {{ $vitHeroBtnText }} <svg width="17" height="17"><use href="#i-arrow-left"/></svg>
                            </a>
                          </div>
                        </div>
                        <div class="nx-hero-visual">
                          <div class="nx-hv-img">
                            <img src="{{ asset($vitFb['img']) }}" decoding="async" alt="{{ $vitFb['title'] }}">
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                @else
                  <a class="nx-fslider-link" href="{{ $vitFb['link'] }}" aria-label="{{ $vitFb['title'] }}">
                    <img class="nx-fslider-img" src="{{ asset($vitFb['img']) }}" decoding="async" alt="{{ $vitFb['title'] }}">
                  </a>
                @endif
              </div>
            @endforeach
          @endif

          @if($vitDots)
            <div class="nx-scene-dots">
              @if(count($vitSliders))
                @foreach($vitSliders as $slider)
                  <button type="button" class="nx-scene-dot{{ $loop->first ? ' is-on' : '' }}" data-nx-dot aria-label="اسلاید {{ nexus_fa_num($loop->iteration) }}"></button>
                @endforeach
              @else
                @foreach($vitFallbackImgs as $vitFb)
                  <button type="button" class="nx-scene-dot{{ $loop->first ? ' is-on' : '' }}" data-nx-dot aria-label="اسلاید {{ nexus_fa_num($loop->iteration) }}"></button>
                @endforeach
              @endif
            </div>
          @endif
          @if($vitArrows)
            <div class="nx-scene-arrows">
              <button type="button" class="nx-icon-btn" data-nx-prev aria-label="اسلاید قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button type="button" class="nx-icon-btn" data-nx-next aria-label="اسلاید بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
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
