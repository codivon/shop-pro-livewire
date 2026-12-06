{{-- ============================================================
    VITRIN Theme — B-20 بنر سایدبار (sidebar banner)
    ------------------------------------------------------------
    مارک‌آپ:  باکس بنر گرد قالب (B-20) — اگر بنرِ گروه
              «b20_sidebar_banner» موجود باشد لینک تصویری گرد رندر می‌شود؛
              در غیر این صورت فالبک، جعبهٔ گرادیانی باشگاه خودِ قالب است
              (grad-deep) تا ابزارک هرگز خالی نماند.
    گزینه‌ها: banner_group/banner_count/banner_ordering/banner_height/
              banner_radius/banner_fit/banner_new_tab
    داده:     vitrin_widget_banners($widget)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitBanners    = vitrin_widget_banners($widget);
    $vitHeight     = (int) $widget->option('banner_height', 280);
    $vitRadius     = (int) $widget->option('banner_radius', 16);
    $vitFit        = $widget->option('banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget     = $widget->option('banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';
    /* فاز ۲۵۶ — فاصلهٔ اضافی بالا/پایین (px) روی عنصر بیرونی */
    $vitMt = (int) $widget->option('mt', 0);
    $vitMb = (int) $widget->option('mb', 0);
    $vitSpacing = ($vitMt > 0 || $vitMb > 0) ? 'margin-top:' . $vitMt . 'px;margin-bottom:' . $vitMb . 'px' : '';
@endphp
@php $vitSpacingStyle = $vitSpacing !== '' ? ' style="' . $vitSpacing . '"' : ''; @endphp
@if($vitBanners->count())
    <div{!! $vitSpacingStyle !!}>
    @foreach($vitBanners as $vitBanner)
      @php $vitSrc = $vitBanner->image ? asset($vitBanner->image) : ''; @endphp
      @if($vitSrc !== '')
        <a class="swidget" href="{{ $vitBanner->link ?: '#' }}"{!! $vitTarget !!}
           style="padding:0;overflow:hidden;border:0;border-radius:{{ $vitRadius }}px;color:#fff"
           aria-label="{{ $vitBanner->title ?: 'بنر' }}">
          <img src="{{ $vitSrc }}" alt="{{ $vitBanner->image_alt ?: ($vitBanner->title ?: 'بنر') }}" loading="lazy" decoding="async"
               style="display:block;width:100%;height:{{ $vitHeight }}px;object-fit:{{ $vitFit }};border-radius:inherit">
        </a>
      @endif
    @endforeach
    </div>
@else
    <div{!! $vitSpacingStyle !!}>
    <a class="swidget grad-deep" href="#" style="color:#fff;border:0">
      <div class="row g8"><svg class="ic ic18 gold"><use href="#i-crown"/></svg><span class="fs14 fw9">باشگاه اوپا</span></div>
      <div class="fs11 fw6 mt6" style="color:rgba(255,255,255,.75)">امتیاز بگیر، جایزه‌ی خرید کن</div>
      <span class="btn btn-white btn-sm mt12" style="width:fit-content">عضویت رایگان</span>
    </a>
</div>
@endif
