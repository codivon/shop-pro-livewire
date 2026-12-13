{{-- ============================================================
    VITRIN Theme — W-01 اسلایدر هیرو
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-01) — .hero[data-hero] با
              .hero-slide / .hero-blob / .htxt / .himg / .hero-dots / .hero-arrow
              (موتور اسلایدر: theme.js → initHeroes روی [data-hero])
    گزینه‌ها:  slider_group/slider_count/slider_ordering (لایهٔ helpers)
              + slider_height + show_bullets/show_arrows (autoplay و
              autoplay_speed را موتور JS با ۵.۲ ثانیه ثابت مدیریت می‌کند)
              + fallback_fullscreen داخل vitrin_widget_sliders اعمال می‌شود.
    داده:     vitrin_widget_sliders($widget) — فیلدها: title/description/link/image
    فال‌بک:   بدون اسلاید در گروه → یک اسلاید پیش‌فرض با محتوای قالب (W-01)
              تا موتور data-hero همیشه کار کند.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $sliders = vitrin_widget_sliders($widget);

    /* فال‌بک محتوایی — وقتی هیچ اسلایدی در گروه نیست، یک اسلاید نمونهٔ قالب رندر می‌شود */
    $vitFallback = $sliders->isEmpty();

    $vitHeight = (int) $widget->option('slider_height', 420);
    $vitDots   = $widget->option('show_bullets', 'yes') === 'yes';
    $vitArrows = $widget->option('show_arrows', 'yes') === 'yes';
    $vitBlobs  = ['var(--orange)', 'var(--green)', 'var(--violet)', 'var(--gold)'];
@endphp
@if(count($sliders) || $vitFallback)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="hero grad-deep" data-hero>
          @foreach($sliders as $slider)
            <div class="hero-slide{{ $loop->first ? ' on' : '' }}"@if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
              <span class="hero-blob" style="background:{{ $vitBlobs[$loop->index % count($vitBlobs)] }};top:-80px;inset-inline-start:{{ 10 + ($loop->index * 18) }}%"></span>
              <div class="htxt">
                <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> پیشنهاد ویژه</span>
                <h2 class="htitle">{{ $slider->title ?: 'فروش ویژه' }}</h2>
                @if(trim((string) $slider->description) !== '')
                  <p class="hdesc">{{ \Illuminate\Support\Str::limit($slider->description, 160) }}</p>
                @endif
                <a class="btn btn-white mt16" href="{{ $slider->link ?: '#' }}">مشاهده کنید</a>
              </div>
              {{-- فاز ۲۸۵ — نسخهٔ پاسخگو ۶۶۰×۶۶۰ WebP (جعبهٔ نمایش ۳۳۰px + رتینا) —
                   قبلاً تصویر اصلی تا ۳۰۰۰×۴۵۰۰ (۵۱۲KB) بارگیری می‌شد --}}
              <img class="himg" width="660" height="660"
                   src="{{ $slider->image ? vitrin_img($slider->image, 660, 660) : asset('/no-image-product.svg') }}"
                   @if(!$loop->first) loading="lazy" @endif decoding="async"
                   alt="{{ $slider->title ?: 'اسلایدر هیرو' }}">
            </div>
          @endforeach
          @if($vitFallback)
            <div class="hero-slide on"@if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
              <span class="hero-blob" style="background:{{ $vitBlobs[0] }};top:-80px;inset-inline-start:10%"></span>
              <div class="htxt">
                <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> پیشنهاد ویژه</span>
                <h2 class="htitle">فروش ویژهٔ اوپا</h2>
                <p class="hdesc">تخفیف‌های باورنکردنی روی محبوب‌ترین کالاها — فقط تا پایان هفته</p>
                <a class="btn btn-white mt16" href="/products">مشاهده کنید</a>
              </div>
              <img class="himg" width="660" height="660" src="{{ asset('themes/VitrinTheme/img/products/products-6b0b1870e63a1.jpg') }}" decoding="async" alt="فروش ویژهٔ اوپا">
            </div>
          @endif
          @if($vitDots && count($sliders) > 1)
            <div class="hero-dots"></div>
          @endif
          @if($vitArrows && count($sliders) > 1)
            <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
            <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
          @endif
        </div>
      </div>
    </section>
@endif
