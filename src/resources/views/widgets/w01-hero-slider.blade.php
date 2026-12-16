{{-- ============================================================
    NexusTheme — W-01 اسلایدر هیرو (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-hero سینمایی قالب NEXSU (index.html [NX-001]) —
              گرید پس‌زمینه (nx-grid-bg) + اسکن‌لاین (nx-scanlines) +
              هالهٔ نئون (nx-glow-orb) + اسلایدهای صحنه‌ای با
              kicker/title/sub/CTA و تصویر nx-hv-img.
    موتور:    اسکریپت درون‌خطی data-nx-scene (تعویض با دات/فلش/
              سوایپ/اتوپلی؛ main.js موتور اسلایدر ندارد و اسلایدرِ
              درون‌خطی طبق قرارداد حفظ می‌شود).
    گزینه‌ها: slider_group/slider_count/slider_ordering (لایهٔ helpers)
              + slider_height + show_bullets/show_arrows + autoplay_speed
              + fallback_fullscreen داخل nexus_widget_sliders اعمال می‌شود.
    داده:     nexus_widget_sliders($widget) — فیلدها: title/description/link/image
    فال‌بک:   بدون اسلاید در گروه → یک اسلاید پیش‌فرض رندر می‌شود
              تا صحنه همیشه زنده بماند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $sliders = nexus_widget_sliders($widget);

    /* فال‌بک محتوایی — وقتی هیچ اسلایدی در گروه نیست، یک اسلاید نمونه رندر می‌شود */
    $vitFallback = $sliders->isEmpty();

    $vitHeight = (int) $widget->option('slider_height', 420);
    $vitDots   = $widget->option('show_bullets', 'yes') === 'yes';
    $vitArrows = $widget->option('show_arrows', 'yes') === 'yes';
    $vitSpeed  = max(2500, (int) $widget->option('autoplay_speed', 5200) ?: 5200);

    $vitSceneId = 'nxHeroW' . ($widget->id ?? uniqid());
@endphp
@if(count($sliders) || $vitFallback)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-hero nx-hero--wsec nx-scanlines" data-nx-scene data-nx-interval="{{ $vitSpeed }}" id="{{ $vitSceneId }}"
             @if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif
             role="region" aria-roledescription="carousel" aria-label="اسلایدر هیرو">
          <div class="nx-grid-bg"></div>
          <div class="nx-glow-orb nx-glow-orb--volt" style="width:420px;height:420px;top:-120px;inset-inline-start:-90px"></div>
          <div class="nx-glow-orb nx-glow-orb--magenta" style="width:340px;height:340px;bottom:-90px;inset-inline-end:-60px"></div>
          <div class="nx-hero-inner nx-hero-stage{{ $attrs['wrap'] ? '' : ' nx-container' }}">
            @foreach($sliders as $slider)
              <div class="nx-hero-slide{{ $loop->first ? ' is-on' : '' }}" data-nx-slide
                   @if($vitHeight > 0) style="min-height:{{ $vitHeight - 40 }}px"@endif>
                <div class="nx-hero-copy">
                  <span class="nx-hero-kicker"><i></i> پیشنهاد ویژه</span>
                  <h2 class="nx-hero-title">{{ $slider->title ?: 'فروش ویژه' }}</h2>
                  @if(trim((string) $slider->description) !== '')
                    <p class="nx-hero-sub">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                  @endif
                  <div class="nx-hero-cta">
                    <a class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" href="{{ $slider->link ?: '#' }}">
                      مشاهده کنید <svg width="17" height="17"><use href="#i-arrow-left"/></svg>
                    </a>
                  </div>
                </div>
                {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۶۶۰×۶۶۰ WebP (جعبهٔ نمایش ۳۳۰px + رتینا) --}}
                <div class="nx-hero-visual">
                  <div class="nx-hv-img">
                    <img width="660" height="660"
                         src="{{ $slider->image ? nexus_img($slider->image, 660, 660) : asset('/no-image-product.svg') }}"
                         @if(!$loop->first) loading="lazy" @endif decoding="async"
                         alt="{{ $slider->title ?: 'اسلایدر هیرو' }}">
                  </div>
                </div>
              </div>
            @endforeach
            @if($vitFallback)
              <div class="nx-hero-slide is-on" data-nx-slide
                   @if($vitHeight > 0) style="min-height:{{ $vitHeight - 40 }}px"@endif>
                <div class="nx-hero-copy">
                  <span class="nx-hero-kicker"><i></i> پیشنهاد ویژه</span>
                  <h2 class="nx-hero-title">فروش ویژهٔ اوپا</h2>
                  <p class="nx-hero-sub">تخفیف‌های باورنکردنی روی محبوب‌ترین کالاها — فقط تا پایان هفته</p>
                  <div class="nx-hero-cta">
                    <a class="nx-btn nx-btn--primary nx-btn--lg nx-btn--glow" href="/products">
                      مشاهده کنید <svg width="17" height="17"><use href="#i-arrow-left"/></svg>
                    </a>
                  </div>
                </div>
                <div class="nx-hero-visual">
                  <div class="nx-hv-img">
                    <img width="660" height="660" src="{{ asset('themes/NexusTheme/img/hero-rig.jpg') }}" decoding="async" alt="فروش ویژهٔ اوپا">
                  </div>
                </div>
              </div>
            @endif

            @if($vitDots && count($sliders) > 1)
              <div class="nx-scene-dots">
                @foreach($sliders as $slider)
                  <button type="button" class="nx-scene-dot{{ $loop->first ? ' is-on' : '' }}" data-nx-dot aria-label="اسلاید {{ nexus_fa_num($loop->iteration) }}"></button>
                @endforeach
              </div>
            @endif
            @if($vitArrows && count($sliders) > 1)
              <div class="nx-scene-arrows">
                <button type="button" class="nx-icon-btn" data-nx-prev aria-label="اسلاید قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                <button type="button" class="nx-icon-btn" data-nx-next aria-label="اسلاید بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
              </div>
            @endif
          </div>
        </div>
      </div>
    </section>
    @once
      <script>
        /* موتور صحنهٔ اسلاید nx — دات/فلش/سوایپ/اتوپلی (درون‌خطی؛ جایگزین موتور حذف‌شدهٔ data-hero) */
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
              /* RTL: کشیدن به سمت راست = اسلاید قبلی */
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
