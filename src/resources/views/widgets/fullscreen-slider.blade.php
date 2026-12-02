{{-- ============================================================
    VITRIN Theme — FULLSCREEN-SLIDER اسلایدر تمام صفحه
    ------------------------------------------------------------
    فاز ۲۲۸ — ابزارک درخواستی مدیر: اسلایدری که «همیشه بدون فاصلهٔ
    راست/چپ» و چسبیده به لبه‌های صفحه رندر می‌شود (بدون کانتینر wrap).
      • دو حالت نمایش (گزینهٔ display_mode):
          images → فقط تصاویر تمام‌شونده (بدون متن — عیناً اسلایدر
                    فقط‌تصویر، با دات/فلش/سوایپ موتور data-hero)
          hero   → مثل اسلایدر هیرو (W-01): بک‌گراند گرادیان + بلاب
                    رنگی + عنوان/توضیحات/دکمه از فیلدهای اسلایدر
      • فاز ۲۲۹ — تنظیمات حالت هیرو (برچسب/عنوان/توضیح/متن و لینک
        دکمه) در فرم ابزارک فقط با انتخاب حالت هیرو ظاهر می‌شوند
        (show-if) و اینجا به‌عنوان مقدار پیش‌فرضِ اسلایدهایی که
        فیلد متن ندارند استفاده می‌شوند.
      • گروه اسلایدر: پیش‌فرض fullscreen_slider (گروه «اسلایدر تمام
        صفحه» در مدیریت اسلایدها) + تعداد/ترتیب/ارتفاع/دات/فلش.
    داده:     vitrin_widget_sliders($widget, group, count)
    فال‌بک:   گروه خالی → تصاویر نمونهٔ قالب تا موتور data-hero زنده بماند.
    ============================================================ --}}
@php
    $vitMode   = $widget->option('display_mode', 'images') === 'hero' ? 'hero' : 'images';
    $vitGroup  = (string) ($widget->option('slider_group', 'fullscreen_slider') ?: 'fullscreen_slider');
    $vitCount  = max(1, (int) $widget->option('slider_count', 5) ?: 5);

    $vitSliders = vitrin_widget_sliders($widget, $vitGroup, $vitCount);

    /* فاز ۲۲۹ — تنظیمات هیرو (فقط در حالت hero مصرف می‌شود) */
    $vitHeroTag      = trim((string) $widget->option('hero_tag', '')) ?: 'پیشنهاد ویژه';
    $vitHeroTitle    = trim((string) $widget->option('hero_title', '')) ?: 'اسلایدر تمام صفحه';
    $vitHeroDesc     = trim((string) $widget->option('hero_desc', ''));
    $vitHeroBtnText  = trim((string) $widget->option('hero_btn_text', '')) ?: 'مشاهده کنید';
    $vitHeroBtnLink  = trim((string) $widget->option('hero_btn_link', '')) ?: '/products';

    $vitHeight = (int) $widget->option('slider_height', 520);
    $vitDots   = $widget->option('show_bullets', 'yes') === 'yes';
    $vitArrows = $widget->option('show_arrows', 'yes') === 'yes';
    $vitMt     = (int) $widget->option('mt', 0);

    /* فال‌بک تصویری — گروه خالی، اسلاید نمونهٔ قالب */
    $vitFallback = $vitSliders->isEmpty();
    $vitFallbackImgs = [
        ['img' => 'themes/VitrinTheme/img/blog/hero1.jpg', 'title' => $vitHeroTitle, 'desc' => $vitHeroDesc ?: 'تخفیف‌های ویژهٔ اوپا را از دست ندهید', 'link' => $vitHeroBtnLink],
        ['img' => 'themes/VitrinTheme/img/blog/home.jpg',  'title' => 'جشنوارهٔ فروش ویژه',  'desc' => $vitHeroDesc ?: 'هزاران کالا با قیمت باورنکردنی',        'link' => $vitHeroBtnLink],
    ];
    $vitBlobs = ['var(--orange)', 'var(--green)', 'var(--violet)', 'var(--gold)'];
@endphp
@if(count($vitSliders) || $vitFallback)
    <section class="sec reveal fs-slider fs-{{ $vitMode }}" @if($vitMt > 0) style="margin-top:{{ $vitMt }}px" @endif>
      <div class="hero fs-hero" data-hero>
        @foreach($vitSliders as $slider)
          <div class="hero-slide fs-slide{{ $loop->first ? ' on' : '' }}"@if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
            @if($vitMode === 'hero')
              <span class="hero-blob" style="background:{{ $vitBlobs[$loop->index % count($vitBlobs)] }};top:-80px;inset-inline-start:{{ 10 + ($loop->index * 18) }}%"></span>
              <div class="htxt">
                <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> {{ $vitHeroTag }}</span>
                <h2 class="htitle">{{ $slider->title ?: $vitHeroTitle }}</h2>
                @if(trim((string) $slider->description) !== '' || $vitHeroDesc !== '')
                  <p class="hdesc">{{ $slider->description ?: $vitHeroDesc }}</p>
                @endif
                <a class="btn btn-white mt16" href="{{ $slider->link ?: $vitHeroBtnLink }}">{{ $vitHeroBtnText }}</a>
              </div>
              <img class="himg" src="{{ $slider->image ? asset($slider->image) : asset('/no-image-product.svg') }}"
                   @if(!$loop->first) loading="lazy" @endif decoding="async"
                   alt="{{ $slider->title ?: $vitHeroTitle }}">
            @else
              <a class="fs-imgwrap" href="{{ $slider->link ?: '#' }}"
                 aria-label="{{ $slider->title ?: 'اسلایدر تمام صفحه' }}">
                <img class="fs-img" src="{{ $slider->image ? asset($slider->image) : asset('/no-image-product.svg') }}"
                     @if(!$loop->first) loading="lazy" @endif decoding="async"
                     alt="{{ $slider->title ?: 'اسلایدر تمام صفحه' }}">
              </a>
            @endif
          </div>
        @endforeach
        @if($vitFallback)
          @foreach($vitFallbackImgs as $vitFb)
            <div class="hero-slide fs-slide{{ $loop->first ? ' on' : '' }}"@if($vitHeight > 0) style="min-height:{{ $vitHeight }}px"@endif>
              @if($vitMode === 'hero')
                <span class="hero-blob" style="background:{{ $vitBlobs[$loop->index % count($vitBlobs)] }};top:-80px;inset-inline-start:{{ 10 + ($loop->index * 18) }}%"></span>
                <div class="htxt">
                  <span class="htag"><svg class="ic ic14 gold"><use href="#i-sparkles"/></svg> {{ $vitHeroTag }}</span>
                  <h2 class="htitle">{{ $vitFb['title'] }}</h2>
                  <p class="hdesc">{{ $vitFb['desc'] }}</p>
                  <a class="btn btn-white mt16" href="{{ $vitFb['link'] }}">{{ $vitHeroBtnText }}</a>
                </div>
                <img class="himg" src="{{ asset($vitFb['img']) }}" decoding="async" alt="{{ $vitFb['title'] }}">
              @else
                <a class="fs-imgwrap" href="{{ $vitFb['link'] }}" aria-label="{{ $vitFb['title'] }}">
                  <img class="fs-img" src="{{ asset($vitFb['img']) }}" decoding="async" alt="{{ $vitFb['title'] }}">
                </a>
              @endif
            </div>
          @endforeach
        @endif
        @if($vitDots && (count($vitSliders) > 1 || $vitFallback))
          <div class="hero-dots"></div>
        @endif
        @if($vitArrows && (count($vitSliders) > 1 || $vitFallback))
          <button class="hero-arrow a-next" aria-label="اسلاید بعدی"><svg class="ic ic20"><use href="#i-chevl"/></svg></button>
          <button class="hero-arrow a-prev" aria-label="اسلاید قبلی"><svg class="ic ic20"><use href="#i-chevr"/></svg></button>
        @endif
      </div>
    </section>
@endif
