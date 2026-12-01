{{-- ============================================================
    VITRIN Theme — ویجت دو بنر بزرگ میانی (W-04 قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:  .b2grid از دو .bbox (دقیقاً W-04 قالب)
    منطق قدیمی (عیناً حفظ شده):
      • $variables['index_middle_2_banners'] (هندلر سمت helper سقف ۲ دارد)
      • لینک $banner->link ?: '#'  — تصویر asset($banner->image)
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_2_banners'];
@endphp
@if(count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="b2grid">
          @foreach($banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
