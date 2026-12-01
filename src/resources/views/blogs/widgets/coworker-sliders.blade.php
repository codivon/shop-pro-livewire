{{-- ============================================================
    VITRIN Theme — نوار برندها / لوگوی همکاران (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-06 ریل برندها (brandcard) — معادل مستقیم
    در صفحات مجلهٔ قالب ندارد؛ طبق دستور با کلاس‌های VITRIN ساخته شد.
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['coworker_sliders'] + لینک نسبی قدیمی brands/{link}
      + option('title')
    ============================================================ --}}
@php
    $variables        = get_widget($widget);
    $coworker_sliders = $variables['coworker_sliders'];
@endphp

@if ($coworker_sliders->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head" data-rail-scope>
                <div class="row g10">
                    <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-store"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', option('info_site_title', 'اوپاشاپ')) }}</h2>
                        <div class="sec-sub">برترین برندهای اصلی و خارجی</div>
                    </div>
                </div>
                <div class="row g8">
                    <div class="dots" data-dots></div>
                    <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                    <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                </div>
            </div>

            <div class="rail pw-6" data-rail data-rail-scope>
                <div class="rail-track">
                    @foreach ($coworker_sliders as $slider)
                        {{-- لینک نسبی قدیمی حفظ شده است --}}
                        <a class="brandcard" href="brands/{{ $slider->link }}" title="{{ $slider->title }}">
                            @if($slider->image)
                                <img src="{{ $slider->image ? asset($slider->image) : asset('/no-image-product.svg') }}"
                                     alt="{{ $slider->title }}" loading="lazy" decoding="async"
                                     style="max-height:44px;object-fit:contain">
                            @else
                                <span class="bname">{{ $slider->title }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
