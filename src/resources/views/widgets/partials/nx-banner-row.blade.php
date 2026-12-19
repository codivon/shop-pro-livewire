{{-- ============================================================
    NexusTheme — پارشیال مشترک ردیف بنرهای ساده (دو/سه/چهار بنر)
    ------------------------------------------------------------
    فاز ۲۰ — ورودی‌ها: $widget (رکورد ویجت) و $rowClass
    (nx-wbanner-row--2 / --3 / --4).
    بنرهای گروه انتخابی از پنل «بنرها» کنار هم چیده می‌شوند؛
    اگر گروه خالی بود، فال‌بک (URL > فایل) نشان داده می‌شود.
    ارتفاع/گردی/برش/تب-جدید از گزینه‌های خود ویجت.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);

    /* فاز ۲۱ — کلاس سفارشی CSS بستهٔ مشترک هم در این پارشیال اعمال شود
       (تا قبل برای سه ویجت بنر نادیده گرفته می‌شد) */
    $vitCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۲۰ — گروه بنرها: گزینهٔ ویجت؛ خالی بودن = گروه پیش‌فرض همین ویجت از کاتالوگ.
       تعداد = ردیفِ ویجت (دو/سه/چهار) — بیش از آن از همان گروه نمایش داده نمی‌شود. */
    $vitRowCount = max(1, (int) ($rowCount ?? 0) ?: (int) preg_replace('/\D/', '', $rowClass ?? '2') ?: 2);
    $vitGroup = trim((string) nexus_copt($widget, 'banner_group', (string) ($groupKey ?? '')));
    if ($vitGroup === '') {
        $vitGroup = (string) ($groupKey ?? '');
    }
    $banners = $vitGroup !== '' ? nexus_widget_banners($widget, $vitGroup, $vitRowCount) : collect();

    $vitRadius = (int) nexus_copt($widget, 'banner_radius', 18);
    $vitHeight = (int) nexus_copt($widget, 'banner_height', 260);
    $vitFit    = nexus_copt($widget, 'banner_fit', 'cover') === 'contain' ? 'contain' : 'cover';
    $vitTarget = nexus_copt($widget, 'banner_new_tab', 'no') === 'yes' ? ' target="_blank" rel="noopener"' : '';

    /* فال‌بک وقتی هیچ بنری در گروه نیست — اولویت: URL > فایل */
    $vitFallUrl = trim((string) nexus_copt($widget, 'fallback_image_url', ''));
    if ($vitFallUrl === '') {
        $vitFallFile = trim((string) nexus_copt($widget, 'fallback_image', ''));
        $vitFallUrl  = $vitFallFile !== '' ? nexus_media_url($vitFallFile) : '';
    }
    $vitFallLink = trim((string) nexus_copt($widget, 'fallback_link', '#')) ?: '#';
@endphp
@if(count($banners))
    <section class="{{ $attrs['class'] }}{{ $vitCustom ? ' ' . $vitCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="{{ $ariaLabel ?? 'بنرها' }}">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-wbanner-row {{ $rowClass }}" data-reveal>
                @foreach($banners as $banner)
                    <a class="nx-wbanner" href="{{ $banner->link ?: '#' }}"{!! $vitTarget !!}
                       style="border-radius:{{ $vitRadius }}px;height:{{ $vitHeight }}px"
                       aria-label="{{ $banner->title ?: 'بنر' }}">
                        {{-- نسخهٔ پاسخگو WebP تا ۱۲۸۰px --}}
                        <img src="{{ nexus_img($banner->image, 1280, 1280) }}"
                             @if(!$loop->first) loading="lazy" @endif decoding="async"
                             alt="{{ $banner->image_alt ?: ($banner->title ?: 'بنر') }}"
                             style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@elseif($vitFallUrl !== '')
    <section class="{{ $attrs['class'] }}{{ $vitCustom ? ' ' . $vitCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="{{ $ariaLabel ?? 'بنرها' }}">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-wbanner-row {{ $rowClass }}" data-reveal>
                <a class="nx-wbanner" href="{{ $vitFallLink }}"{!! $vitTarget !!}
                   style="border-radius:{{ $vitRadius }}px;height:{{ $vitHeight }}px" aria-label="بنر">
                    <img src="{{ $vitFallUrl }}" loading="lazy" decoding="async" alt="بنر"
                         style="width:100%;height:100%;object-fit:{{ $vitFit }};border-radius:inherit">
                </a>
            </div>
        </div>
    </section>
@endif
