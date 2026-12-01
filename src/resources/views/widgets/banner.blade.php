{{-- ============================================================
    VITRIN Theme — ویجت بنر تکی (W-09 بنر عریض قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:  .bbox grad-deep (min-height:190px) + .btitle + .bimg + btn-white
    منطق قدیمی (عیناً حفظ شده):
      • $variables['banner']  — کلکسیون بنرهای ویجت (مثل نسخهٔ قبلی با foreach)
      • لینک  از option('link', '#')
      • تصویر از option('image')  — متن دکمهٔ ثابت قالب
      • عنوان/alt از $banner->title
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners   = $variables['banner'] ?? collect();
@endphp

@if (count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="grid">
          @foreach($banners as $banner)
            <a class="bbox grad-deep" style="min-height:190px"
               href="{{ $widget->option('link', '#') }}" title="{{ $banner->title }}">
              <div>
                <div class="btitle">{{ $banner->title ?: $widget->option('title', 'پیشنهاد ویژه') }}</div>
                <span class="btn btn-white btn-sm mt12">مشاهده کنید</span>
              </div>
              @if($widget->option('image'))
                <img class="bimg" src="{{ asset($widget->option('image')) }}"
                     alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async">
              @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
