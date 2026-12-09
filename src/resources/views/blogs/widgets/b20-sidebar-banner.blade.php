{{-- ============================================================
    VITRIN Theme — B-20 بنر تبلیغاتی (Sidebar Banner)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — <a class="swidget grad-deep">
    داده:    vitrin_widget_banners($widget) یا تصویر دلخواه
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, banner_group,
    banner_count, banner_ordering, custom_image, custom_url, alt_text
    ============================================================ --}}
@php
    $vitBanners = vitrin_widget_banners($widget);
    $vitCustomImg = $widget->option('custom_image', '');
    $vitCustomUrl = $widget->option('custom_url', '');
    $vitAlt = $widget->option('alt_text', '');
    $vitBanner = $vitBanners->first();
@endphp
@if($vitBanner)
    <a class="swidget" href="{{ $vitBanner->link ?: '#' }}" style="border:0;overflow:hidden;border-radius:14px">
        @if($vitBanner->image)
            <img src="{{ asset($vitBanner->image) }}" alt="{{ $vitBanner->title }}" style="width:100%;display:block">
        @else
            <div class="grad-deep p20 tc" style="color:#fff">
                <div class="fs14 fw9">{{ $vitBanner->title }}</div>
                @if($vitBanner->description) <div class="fs11 mt6">{{ $vitBanner->description }}</div> @endif
            </div>
        @endif
    </a>
@elseif($vitCustomImg)
    <a class="swidget" href="{{ $vitCustomUrl ?: '#' }}" style="border:0;overflow:hidden;border-radius:14px">
        <img src="{{ asset($vitCustomImg) }}" alt="{{ $vitAlt }}" style="width:100%;display:block">
    </a>
@endif
