{{-- ============================================================
    VITRIN Theme — بنر عریض مجله (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-09 بنر عریض (bbox grad-deep + bimg)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['banner'] + option('link') / option('image')
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $banners   = $variables['banner'] ?? collect();
@endphp

@if (count($banners))
    <section class="sec reveal">
        <div class="wrap">
            <div class="col g14">
                @foreach($banners as $banner)
                    <a class="bbox grad-deep" style="min-height:190px"
                       href="{{ $widget->option('link', '#') }}" title="{{ $banner->title }}">
                        <div>
                            <div class="btitle">{{ $banner->title ?: 'پیشنهاد ویژه' }}</div>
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
