{{-- ============================================================
    VITRIN Theme — ویجت بنرهای میانی ۴تایی عرضی (W-04/W-35 قالب ویترین)
    ------------------------------------------------------------
    مارک‌آپ:  .grid.gc4 قالب ویترین — دسکتاپ ۴ ستون (مثل col-md-3 نسخهٔ
              قبل) و موبایل ۲ ستون (مثل col-6 همان نسخه؛ base.css در
              موبایل .gc4 را ۲ ستونه می‌کند) → همان ۲×۲ موبایل فاز ۲۲۰
    منطق قدیمی (عیناً حفظ شده):
      • $variables['index_middle_4_banners'] (هندلر سمت helper سقف ۴ دارد)
      • همهٔ بنرها بدون take اضافه در ویو — لینک/تصویر از خود بنر
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners = $variables['index_middle_4_banners'];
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
