{{-- ============================================================
    VITRIN Theme — گرید دسته‌بندی محصولات (ویجت‌ساز وبلاگ)
    ------------------------------------------------------------
    معادل قالب ویترین: W-02 نوار دسته‌بندی دایره‌ای (catcircle روی ریل)
    فالبک آیکونی دسته‌های بدون تصویر: vitrin_cat_icon (اسپرایت قالب)
    دیتا و optionهای قدیمی دست‌نخورده:
      $variables['categories'] + $category->link + شمارش واقعی کالاها
      (allPublishedProducts) + option('title')
    ============================================================ --}}
@php
    $variables  = get_widget($widget);
    $categories = $variables['categories'];
    $vitSofts   = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp

@if ($categories->count())
    <section class="sec reveal">
        <div class="wrap">
            @if($widget->option('title'))
                <div class="sec-head">
                    <div class="row g10">
                        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-grid"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $widget->option('title', 'دسته بندی محصولات') }}</h2>
                            <div class="sec-sub">خرید بر اساس دسته‌بندی</div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="rail pw-6" data-rail data-rail-scope>
                <div class="rail-track">
                    @foreach ($categories as $category)
                        <a class="catcircle" href="{{ $category->link }}" aria-label="{{ $category->title }}">
                            <span class="cimg {{ $vitSofts[$loop->index % count($vitSofts)] }}">
                                @if($category->image)
                                    <img src="{{ asset($category->image) }}" alt="{{ $category->title }}"
                                         loading="lazy" decoding="async"
                                         style="width:100%;height:100%;object-fit:contain">
                                @else
                                    <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($category->icon ?? '') }}"/></svg>
                                @endif
                            </span>
                            <span class="clabel">{{ $category->title }}</span>
                            {{-- شمارش واقعی کالاهای منتشرشدهٔ دسته (منطق قدیمی) --}}
                            <span class="fs10 sub fw7">{{ vitrin_fa_num($category->allPublishedProducts()->count()) }} کالا</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
