{{-- ============================================================
    VITRIN Theme — W-58 پک‌های اقتصادی
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-58) — sec-head + grid gc3 با کارت‌های
              card r20 p16 col g10 (عنوان/توضیح + زنجیرهٔ تصاویر + دکمهٔ خرید).
    داده:     vitrin_widget_banners($widget) — هر بنر = یک پک:
              title/description/image/link. قیمت و درصد تخفیف مارک‌آپ قالب
              دادهٔ واقعی ندارند و حذف شدند؛ تصویر دوم به بعد وجود ندارد
              (بنر تک‌تصویر است) و زنجیره به همان یک تصویر ساده می‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitBanners = vitrin_widget_banners($widget);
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
                       src="{{ asset($banner->image) }}" loading="lazy" decoding="async"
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
