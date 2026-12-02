{{-- ============================================================
    VITRIN Theme — MAIN-SLIDER اسلایدر اصلی و محصولات شگفت‌انگیز
    ------------------------------------------------------------
    فاز ۲۲۹ — بازطراحی طبق اسکرین‌شات مدیر (چیدمان دیجیتال‌استایلی):
      • این ابزارک «هرگز» تمام‌صفحه نمی‌شود؛ همیشه دوستونه است —
        اسلایدری فقط‌تصویر + ستون کناری.
      • ستون کناری «محصولات شگفت‌انگیز»: پنل تیرهٔ دیجیتال‌استایلی با
        تایمر چهارخانه (روز/ساعت/دقیقه/ثانیه)، بج درصد تخفیف، تصویر
        بزرگ محصول، امتیاز، عنوان فارسی/انگلیسی، قیمت + قیمت قدیم،
        دکمهٔ «خرید محصول» و دات‌های چرخشی بین محصولات ویژه —
        دقیقاً مثل اسکرین‌شات ارسالی مدیر.
      • ستون کناری «بنرها»: تصاویر بنر گروه انتخابی، روی هم.
      • اگر هر دو خاموش باشد → برای اینکه اسلایدر تمام‌صفحه نشود،
        دو بنر نمونهٔ قالب در ستون کناری رندر می‌شود.
      • جایگاه ستون کناری: راست/چپ (banner_position).
    گزینه‌ها:  number/show_moment/moment_number/show_banners/
              banner_number/banner_position/ordering (خواست مدیر) +
              slider_group + banner_group + bg/container/mt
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

    $vitSide  = $widget->option('banner_position', 'right') !== 'left' ? 'right' : 'left';

    /* فاز ۲۲۹ — فال‌بک ستون کناری: وقتی نه شگفت‌انگیز هست و نه بنر،
       دو بنر نمونهٔ قالب رندر می‌شود تا چیدمان دوستونه حفظ بماند
       و اسلایدر هرگز تمام‌صفحه نشود. */
    $vitFallbackBanners = [];
    if (! ($vitShowMoment && count($vitMoment)) && ! count($vitBanners)) {
        $vitFallbackBanners = [
            ['img' => 'themes/VitrinTheme/img/blog/home.jpg',  't' => 'فروش ویژهٔ اوپا',   'href' => route('front.products.specials')],
            ['img' => 'themes/VitrinTheme/img/blog/hero1.jpg', 't' => 'تخفیف‌های پایان فصل', 'href' => route('front.products.discount')],
        ];
    }

    $vitHasSide = ($vitShowMoment && count($vitMoment)) || count($vitBanners) || count($vitFallbackBanners);

    /* فال‌بک تصویری اسلایدر — بدون اسلاید، یک اسلاید نمونهٔ قالب تا موتور data-hero زنده بماند */
    $vitFallback = $vitSliders->isEmpty();
@endendphp
@if(count($vitSliders) || $vitFallback || $vitHasSide)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="vms vms-side-{{ $vitSide }}">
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
                {{-- ===== پنل شگفت‌انگیز دیجیتال‌استایلی (فاز ۲۲۹ — مثل اسکرین‌شات مدیر) ===== --}}
                <div class="vms-special">
                  <div class="vms-sp-head">
                    <span class="vms-sp-logo"><svg class="ic ic20 gold"><use href="#i-flame"/></svg> شگفت‌انگیز اوپا</span>
                    <span class="vms-sp-live"><i></i> زنده</span>
                  </div>

                  {{-- تایمر چهارخانه: روز/ساعت/دقیقه/ثانیه --}}
                  @if($vitTimer > 0)
                    <div class="vms-cdgrid" data-countdown="{{ (int) $vitTimer }}" dir="ltr" aria-label="زمان باقی‌ماندهٔ پیشنهاد ویژه">
                      <span class="cdbox"><b class="cd cd-d">۰۰</b><i>روز</i></span>
                      <span class="cdbox"><b class="cd cd-h">۰۰</b><i>ساعت</i></span>
                      <span class="cdbox"><b class="cd cd-m">۰۰</b><i>دقیقه</i></span>
                      <span class="cdbox"><b class="cd cd-s">۰۰</b><i>ثانیه</i></span>
                    </div>
                  @endif

                  {{-- صحنهٔ چرخش محصولات — موتور data-hero (اتوپلی + سوایپ + دات) --}}
                  <div class="vms-sp-stage" data-hero>
                    @foreach($vitMoment as $product)
                      @php
                          $vitOld = $product->getLowestDiscount(true);
                          $vitNew = $product->getLowestPrice(true);
                          $vitOff = ($vitOld && $vitNew && $vitOld > $vitNew) ? (int) round((($vitOld - $vitNew) / $vitOld) * 100) : 0;
                          $vitRate = (float) ($product->rating ?? 0);
                          $vitRateCnt = (int) ($product->reviews_count ?? 0);
                      @endphp
                      <div class="hero-slide vms-sp-slide{{ $loop->first ? ' on' : '' }}">
                        <a class="vms-sp-card" href="{{ route('front.products.show', ['product' => $product]) }}">
                          @if($vitOff > 0)
                            <span class="vms-sp-off">٪{{ vitrin_fa_num($vitOff) }} <small>تخفیف</small></span>
                          @endif
                          <img class="vms-sp-img"
                               src="{{ $product->image ? asset($product->image) : asset('/no-image-product.svg') }}"
                               @if(!$loop->first) loading="lazy" decoding="async" @endif
                               alt="{{ $product->image_alt ?: $product->title }}">
                          @if($vitRate > 0)
                            <span class="vms-sp-rate">
                              <svg class="ic ic14 gold"><use href="#i-star"/></svg>
                              {{ vitrin_fa_num(str_replace('.', '٫', (string) round($vitRate, 1))) }}
                              @if($vitRateCnt > 0)<span class="vms-sp-ratecnt">({{ vitrin_fa_num($vitRateCnt) }} نفر)</span>@endif
                            </span>
                          @endif
                          <span class="vms-sp-name">{{ $product->title }}</span>
                          @if(trim((string) $product->title_en) !== '')
                            <span class="vms-sp-en" dir="ltr">{{ $product->title_en }}</span>
                          @endif
                          <span class="vms-sp-price">
                            <b>{{ vitrin_fa_num(number_format($vitNew ?: $product->getLowestPrice())) }} <small>تومان</small></b>
                            @if($vitOld && $vitNew && $vitOld > $vitNew)
                              <s>{{ vitrin_fa_num(number_format($vitOld)) }}</s>
                            @endif
                          </span>
                          <span class="vms-sp-buy"><svg class="ic ic16"><use href="#i-cart"/></svg> خرید محصول</span>
                        </a>
                      </div>
                    @endforeach
                    <div class="hero-dots"></div>
                  </div>

                  <a class="vms-sp-all" href="/products?sort_field=special">مشاهده همهٔ شگفت‌انگیزها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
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
              @elseif(count($vitFallbackBanners))
                {{-- فال‌بک — ستون کناری هرگز خالی نمی‌ماند تا اسلایدر تمام‌صفحه نشود --}}
                <div class="vms-banners">
                  @foreach($vitFallbackBanners as $vitFb)
                    <a class="vms-banner" href="{{ $vitFb['href'] }}">
                      <img src="{{ asset($vitFb['img']) }}" loading="lazy" decoding="async" alt="{{ $vitFb['t'] }}">
                    </a>
                  @endforeach
                </div>
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
