{{-- ============================================================
    VITRIN Theme — ویجت سه بنر میانی (W-07 قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:  .b3grid از سه .bbox (دقیقاً W-07 قالب)
    منطق قدیمی (عیناً حفظ شده):
      • $variables['index_middle_3_banners'] (هندلر سمت helper سقف ۳ دارد)
      • لینک $banner->link ?: '#'  — تصویر asset($banner->image)
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_3_banners'];
@endphp
@if(count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="b3grid">
          @foreach($banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
