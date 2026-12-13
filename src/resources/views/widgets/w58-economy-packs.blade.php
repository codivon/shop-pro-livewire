{{-- ============================================================
    VITRIN Theme — W-58 پک‌های اقتصادی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-58) — sec-head + grid gc3 با کارت‌های
              card r20 p16 col g10 (عنوان/توضیح + زنجیرهٔ تصاویر + دکمهٔ خرید).
    داده:     vitrin_widget_banners($widget) — هر بنر = یک پک:
              title/description/image/link. قیمت و درصد تخفیف مارک‌آپ قالب
              دادهٔ واقعی ندارند و حذف شدند؛ تصویر دوم به بعد وجود ندارد
              (بنر تک‌تصویر است) و زنجیره به همان یک تصویر ساده می‌شود.
    فال‌بک:   گروه بنر خالی → ۳ کارت پک نمونهٔ قالب (W-58) با تصاویر
              باندل‌شدهٔ قالب و همان مارک‌آپ کارت.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);

    /* فال‌بک محتوایی — گروه بنر خالی → ۳ پک نمونهٔ قالب (W-58)؛
       آبجکت‌های ثابت با همان فیلدهای Banner تا حلقه دست‌نخورده بماند */
    if ($vitBanners->isEmpty()) {
        $vitBanners = collect([
            (object) ['title' => 'پک موبایل کامل', 'description' => 'آیفون ۱۷ + ردمی A5 + گلس و قاب', 'image' => 'themes/VitrinTheme/img/products/products-6aff5de9e1f31.jpg', 'link' => ''],
            (object) ['title' => 'پک همراه اقتصادی', 'description' => 'گلکسی A08 + ردمی A5 برای زوج‌ها', 'image' => 'themes/VitrinTheme/img/products/products-6b07237717520.jpg', 'link' => ''],
            (object) ['title' => 'پک خانواده', 'description' => 'گلکسی A07 + رنسو R220 برای همه اعضای خانه', 'image' => 'themes/VitrinTheme/img/products/products-6b0724a0b232f.jpg', 'link' => ''],
        ]);
    }
@endphp
@if(count($vitBanners))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'پک‌های اقتصادی اوپا', 'با خرید ترکیبی، هر بار بیشتر صرفه‌جویی کن', 'package') !!}
        <div class="grid gc3">
          @foreach($vitBanners as $banner)
            <div class="card r20 p16 col g10">
              <div class="row between">
                <div>
                  @if(trim((string) $banner->title) !== '')
                    <div class="fs13 fw9 ink">{{ $banner->title }}</div>
                  @endif
                  @if(trim((string) $banner->description) !== '')
                    <div class="fs11 sub fw6 mt4">{{ $banner->description }}</div>
                  @endif
                </div>
              </div>
              @if($banner->image)
                <div class="row g8">
                  <img class="r12" style="width:64px;height:64px;object-fit:contain;background:var(--soft);padding:6px"
                       src="{{ vitrin_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'پک اقتصادی' }}">
                </div>
              @endif
              <div class="row between mt4">
                <a class="btn btn-soft-red btn-sm" href="{{ $banner->link ?: '#' }}">خرید پک</a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
