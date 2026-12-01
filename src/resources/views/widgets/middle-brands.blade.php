{{-- ============================================================
    VITRIN Theme — ویجت برندها (W-06 نوار برندها + marquee قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:
      • حالت slider (پیش‌فرض) → rail pw-6 با rail-btn/dots (مثل W-06 قالب)
      • حالت marquee → .marquee-wrap/.marquee-track قالب (base.css: تکرار
        محتوا ×۲ + انیمیشن ticker؛ duration از option marquee_speed)
      • کارت برند: .brandcard (img + bname / فالبک bname) از پارشیال مشترک
        widgets.partials.brand-logo — همان قرارداد نسخهٔ قبل
    منطق قدیمی (عیناً حفظ شده):
      • $variables['index_middle_brands']
      • option('display_mode', 'slider') | option('autoplay', 'yes') |
        option('autoplay_speed', 3000) | option('marquee_speed', 30) |
        option('title') | option('title_below')
      • لینک route('front.brands.show', $brand->slug)
      • در حالت marquee نسخهٔ دوم aria-hidden="true" tabindex="-1"
    تفاوت آگاهانهٔ تم:
      • rail موتور قالب ویترین autoplay دائمی ندارد؛ autoplay/autoplay_speed
        در حالت slider خوانده و به‌صورت data-* روی track می‌ماند (سازگاری
        پنل ادمین) و حالت متحرک واقعی همان marquee است.
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $brands        = $variables['index_middle_brands'];

    $displayMode   = $widget->option('display_mode', 'slider');
    $autoplay      = $widget->option('autoplay', 'yes');
    $autoplaySpeed = (int) ($widget->option('autoplay_speed', 3000) ?: 3000);
    $marqueeSpeed  = (int) ($widget->option('marquee_speed', 30) ?: 30);
    $title         = $widget->option('title');
    $titleBelow    = $widget->option('title_below');
@endphp

@if (count($brands))
    <section class="sec reveal" aria-label="{{ $title ?: 'برندهای فروشگاه' }}">
      <div class="wrap">
        @if ($displayMode === 'marquee')
          {{-- ===== حالت رونده (مارکی بی‌پایان با موتور ticker قالب) ===== --}}
          @if ($title || $titleBelow)
            <div class="sec-head">
              <div class="row g10">
                <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-store"/></svg></span>
                <div>
                  <h2 class="sec-title">{{ $title ?: 'برندهای محبوب' }}</h2>
                  @if ($titleBelow)
                    <div class="sec-sub">{{ $titleBelow }}</div>
                  @endif
                </div>
              </div>
            </div>
          @endif
          <div class="marquee-wrap">
            <div class="marquee-track" style="animation-duration: {{ $marqueeSpeed }}s">
              @for ($pass = 0; $pass < 2; $pass++)
                @foreach ($brands as $brand)
                  {{-- فاصلهٔ کارت‌ها با margin-inline-end (نه gap) تا حلقهٔ marquee
                       بدون پرشِ نصفِ گپ، بی‌درز بچرخد (قرارداد ticker قالب) --}}
                  <a href="{{ route('front.brands.show', $brand->slug) }}"
                     class="brandcard"
                     style="margin-inline-end:14px;flex-shrink:0"
                     @if ($pass === 1) aria-hidden="true" tabindex="-1" @endif>
                    @include('front::widgets.partials.brand-logo', ['brand' => $brand])
                  </a>
                @endforeach
              @endfor
            </div>
          </div>
        @else
          {{-- ===== حالت اسلایدر (ریل قالب ویترین — درگ/فلش/دات) ===== --}}
          <div class="sec-head" data-rail-scope>
            <div class="row g10">
              <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-store"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $title ?: 'برندهای محبوب' }}</h2>
                @if ($titleBelow)
                  <div class="sec-sub">{{ $titleBelow }}</div>
                @endif
              </div>
            </div>
            <div class="row g8"
                 @if ($autoplay !== 'yes') data-vit-autoplay="0" @else data-vit-autoplay="{{ $autoplaySpeed }}" @endif>
              <div class="dots" data-dots></div>
              <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
              <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
            </div>
          </div>
          <div class="rail pw-6" data-rail>
            <div class="rail-track">
              @foreach ($brands as $brand)
                <a href="{{ route('front.brands.show', $brand->slug) }}" class="brandcard" title="{{ $brand->name_fa ?? $brand->name }}">
                  @include('front::widgets.partials.brand-logo', ['brand' => $brand])
                </a>
              @endforeach
            </div>
          </div>
        @endif
      </div>
    </section>
@endif
