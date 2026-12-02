{{-- ============================================================
    VITRIN Theme — MAIN-SLIDER اسلایدر اصلی و محصولات شگفت‌انگیز
    ------------------------------------------------------------
    فاز ۲۲۶ — ابزارک درخواستی مدیر: اسلایدری که «فقط تصویر» نمایش
    می‌دهد و کنارش ستونِ محصولات شگفت‌انگیز (با تایمر) قرار دارد
    (چیدمان دیجیتال‌استایلی). طبق قالب طراحی شده:
      • اسلایدر: همان موتور قالب (.hero[data-hero] + hero-dots/arrow
        + سوایپ) با hero-slide تمام‌تصویر (بدون متن htxt).
      • ستون کناری: پنل تیرهٔ .amazing قالب با amz-logo + تایمر
        + کارت‌های .amz-item به‌صورت عمودی (CSS: vms-).
      • گزینهٔ «دو بنر کناری»: تصاویر بنر از گروه بنر انتخابی زیر
        اسلایدر/ستون شگفت‌انگیز.
      • جایگاه ستون کناری: راست/چپ (banner_position).
    گزینه‌ها:  number/show_moment/moment_number/show_banners/
              banner_number/banner_position/ordering (خواست مدیر) +
              slider_group + moment_group (منبع شگفت‌انگیز) +
              banner_group (گروه بنرهای کناری) + bg/container/mt
    داده:     vitrin_widget_sliders + vitrin_widget_products +
              vitrin_widget_banners
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitNumber  = max(1, (int) $widget->option('number', 5) ?: 5);
    $vitOrder   = $widget->option('ordering', 'asc') === 'desc' ? 'desc' : 'asc';

    /* اسلایدها — فقط تصویر + لینک (بدون متن) */
    $vitGroup   = (string) ($widget->option('slider_group', 'main_sliders') ?: 'main_sliders');
    $vitSliders = vitrin_widget_sliders($widget, $vitGroup, $vitNumber);

    $vitShowMoment = $widget->option('show_moment', 'yes') !== 'no';
    $vitMomentNum  = max(1, (int) $widget->option('moment_number', 6) ?: 6);

    /* ستون شگفت‌انگیز — محصولات ویژهٔ فعال با تایمر پایان ویژگی */
    $vitMoment = collect();
    $vitTimer  = 0;
    if ($vitShowMoment) {
        $vitMoment = vitrin_widget_products($widget, ['source' => 'special', 'count' => $vitMomentNum, 'only_available' => 'yes', 'only_discount' => 'no', 'only_special' => 'no']);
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
    $vitBanners     = $vitShowBanners ? vitrin_widget_banners($widget, $vitBannerGroup, $vitBannerNum) : collect();

    $vitSide = $widget->option('banner_position', 'right') !== 'left' ? 'right' : 'left';
    $vitHasSide = ($vitShowMoment && count($vitMoment)) || count($vitBanners);

    /* فال‌بک تصویری — بدون اسلاید، یک اسلاید نمونهٔ قالب تا موتور data-hero زنده بماند */
    $vitFallback = $vitSliders->isEmpty();
@endphp
@if(count($vitSliders) || $vitFallback || $vitHasSide)
    {{-- بدون ستون کناری → اسلایدر تمام‌صفحه: بدون کانتینر wrap و چسبیده به لبهٔ راست/چپ --}}
    <section class="{{ $attrs['class'] }} @if(!$vitHasSide) vms-full @endif" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      @if($vitHasSide)
        <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
      @endif
        <div class="vms vms-side-{{ $vitSide }} @if(!$vitHasSide) vms-no-side @endif">
          <div class="hero vms-hero grad-deep" data-hero>
            @foreach($vitSliders as $slider)
              <div class="hero-slide vms-slide{{ $loop->first ? ' on' : '' }}">
                <a class="vms-imgwrap" href="{{ $slider->link ?: '#' }}"
                   aria-label="{{ $slider->title ?: 'اسلایدر اصلی' }}">
                  <img class="vms-img" src="{{ vitrin_media_url($slider->image) }}"
                       @if(!$loop->first) loading="lazy" @endif decoding="async"
                       alt="{{ $slider->title ?: 'اسلایدر اصلی' }}">
                </a>
              </div>
            @endforeach
            @if($vitFallback)
              <div class="hero-slide vms-slide on">
                <a class="vms-imgwrap" href="/products" aria-label="فروش ویژهٔ اوپا">
                  <img class="vms-img" src="{{ asset('themes/VitrinTheme/img/products/products-6b0b1870e63a1.jpg') }}"
                       decoding="async" alt="فروش ویژهٔ اوپا">
                </a>
              </div>
            @endif
            <div class="hero-dots"></div>
            <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
            <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
          </div>
          @if($vitHasSide)
            <div class="vms-side">
              @if($vitShowMoment && count($vitMoment))
                <div class="amazing vms-amz">
                  <div class="amz-head">
                    <div class="row g10">
                      <span class="amz-logo"><svg class="ic ic20 gold"><use href="#i-flame"/></svg> شگفت‌انگیز اوپا</span>
                    </div>
                    @if($vitTimer > 0)
                      <div class="timer" data-countdown="{{ (int) $vitTimer }}" dir="ltr"><span class="cd cd-h">۰۰</span><i>:</i><span class="cd cd-m">۰۰</span><i>:</i><span class="cd cd-s">۰۰</span></div>
                    @endif
                  </div>
                  <div class="vms-amz-list">
                    @foreach($vitMoment as $product)
                      @php
                          $vitOld = $product->getLowestDiscount(true);
                          $vitNew = $product->getLowestPrice(true);
                          $vitOff = ($vitOld && $vitNew && $vitOld > $vitNew) ? (int) round((($vitOld - $vitNew) / $vitOld) * 100) : 0;
                      @endphp
                      <a class="amz-item" href="{{ route('front.products.show', ['product' => $product]) }}">
                        <img src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                             @if(!$loop->first) loading="lazy" decoding="async" @endif
                             alt="{{ $product->image_alt ?: $product->title }}">
                        @if($vitOff > 0)
                          <span class="aoff">٪{{ vitrin_fa_num($vitOff) }}</span>
                        @endif
                        <div class="an">{{ $product->title }}</div>
                        <div class="aprice">
                          @if($vitOff > 0)
                            <span class="aold">{{ vitrin_fa_num(number_format($vitOld)) }}</span>
                          @endif
                          @if($vitNew)
                            <span class="anew">{{ vitrin_fa_num(number_format($vitNew)) }} <small>تومان</small></span>
                          @else
                            <span class="anew">{{ $product->getLowestPrice() }}</span>
                          @endif
                        </div>
                      </a>
                    @endforeach
                  </div>
                  <div class="amz-foot">
                    <a class="amz-all" href="/products?sort_field=special">مشاهده همهٔ شگفت‌انگیزها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                  </div>
                </div>
              @endif
              @if(count($vitBanners))
                <div class="vms-banners">
                  @foreach($vitBanners as $banner)
                    <a class="vms-banner" href="{{ $banner->link ?: '#' }}">
                      <img src="{{ vitrin_media_url($banner->image) }}"
                           loading="lazy" decoding="async" alt="{{ $banner->title ?: 'بنر کنار اسلایدر' }}">
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          @endif
        </div>
      @if($vitHasSide)
      </div>
      @endif
    </section>
@endif
