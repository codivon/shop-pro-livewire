{{-- ============================================================
    VITRIN Theme — ویجت بنرهای ۴تایی میانی (W-13-ish گرید بنر)
    ------------------------------------------------------------
    مارک‌آپ:  .grid.gc4 قالب ویترین (دسکتاپ ۴ ستون، موبایل ۲ ستون —
              دقیقاً همان col-md-3 / col-6 نسخهٔ قبل)
    منطق قدیمی (عیناً حفظ شده):
      • $variables['index_middle_banners'] (هندلر سمت helper سقف ۴ دارد)
      • لینک $banner->link ?: '#'  — تصویر asset($banner->image)
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_banners'];
@endphp
@if(count($banners))
    <section class="sec reveal">
      <div class="wrap">
        <div class="grid gc4">
          @foreach($banners as $banner)
            <a class="bbox" href="{{ $banner->link ?: '#' }}" aria-label="{{ $banner->title ?: 'بنر' }}">
              <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
