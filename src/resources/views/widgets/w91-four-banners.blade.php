{{-- ============================================================
    NexusTheme — W-91 چهار بنر (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  گرید چهار ستونهٔ nx-wbanners nx-wbanners--4 (موبایل دوستونه
              و در عرض‌های خیلی کم تک‌ستونه)؛ بنر اصلی از helper
              nexus_widget_banner_box ساخته می‌شود (کلاس bbox خروجی helper
              با CSS اسکوپ‌شدهٔ .nx-wbanners در extra-widgets.css به ظاهر
              nx-wbanner هم‌ارزش می‌شود) و فال‌بک‌ها مستقیماً a.nx-wbanner.
    گزینه‌ها:  banner_group/banner_count/banner_ordering + banner_height/
              banner_radius/banner_fit/banner_new_tab (داخل هلپر باکس)
    داده:     nexus_widget_banners($widget) + nexus_widget_banner_box($widget, $banner)
    فال‌بک:   گروه بنر خالی → چهار جعبهٔ تصویری با fallback_image؛
              بدون ردیف گزینه، بخش رندر نمی‌شود (فاز ۲۵۸).
    گروه بنر: «w91_four_banners» — به‌صورت خودکار در کاتالوگ «گروه‌های نمایش»
              فرم افزودن/ویرایش بنر (bannerGroups تم) ظاهر می‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $banners = nexus_widget_banners($widget)->filter(fn ($b) => (string) $b->image !== '')->values();

    /* فال‌بک فایل — وقتی هیچ بنری در گروه نیست؛
       بدون ردیف گزینه، تصویر قالب به‌عنوان پیش‌فرض استفاده می‌شود */
    /* فاز ۲۵۸ — تصویر فال‌بک خودکارِ قالب حذف شد؛ تصویر قالب جای «بنر اصلی»
       نمایش داده می‌شد. الان فقط وقتی مدیر خودش «تصویر فال‌بک» را در تنظیمات
       ابزارک ست کرده باشد نمایش داده می‌شود وگرنه بخش بدون بنر رندر نمی‌شود. */
    $vitFallback = trim((string) (nexus_fallback_image($widget)));
    $vitFallbackUrl = ($banners->isEmpty() && $vitFallback !== '') ? nexus_img($vitFallback, 1280, 1280) : null;
@endphp
@if(count($banners) || $vitFallbackUrl)
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wbanners nx-wbanners--4">
          @if(count($banners))
            @foreach($banners as $banner)
              {!! nexus_widget_banner_box($widget, $banner, $loop->index + 1) !!}
            @endforeach
          @else
            @for($vitI = 0; $vitI < 4; $vitI++)
              <a class="nx-wbanner" href="#" aria-label="بنر">
                <img src="{{ $vitFallbackUrl }}" loading="lazy" decoding="async" alt="بنر"
                     style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
              </a>
            @endfor
          @endif
        </div>
      </div>
    </section>
@endif
