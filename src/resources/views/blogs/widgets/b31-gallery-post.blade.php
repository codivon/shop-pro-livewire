{{-- ============================================================
    VITRIN Theme — B-31 گالری تصاویر
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc3 > ugc > ulike
    داده: عکس‌های آپلودشده از گزینه‌های ویجت (slot1..6_image + likes)
    گزینه‌ها: sec-head*, slot*_image/likes, footer_text, count, grid_cols, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(3, (int) $widget->option('count', 6));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));
    $vitFooter = trim(vitrin_copt($widget, 'footer_text', ''));

    $vitItems = collect();
    for ($vitI = 1; $vitI <= 12 && $vitItems->count() < $vitCount; $vitI++) {
        $vitImg = trim((string) vitrin_copt($widget, 'slot' . $vitI . '_image', ''));
        if ($vitImg === '') continue;
        $vitItems->push([
            'img'  => str_starts_with($vitImg, 'http') || str_starts_with($vitImg, '/') ? $vitImg : asset($vitImg),
            'alt'  => 'گالری ' . $vitI,
            'like' => $vitImg !== '' ? trim((string) vitrin_copt($widget, 'slot' . $vitI . '_likes', '')) : '',
        ]);
    }
    /* فالبک تصاویر قالب وقتی آپلودی نیست */
    if ($vitItems->isEmpty()) {
        $vitFallback = ['news', 'review', 'guide', 'hero1', 'video', 'audio'];
        $vitFbLikes  = ['۸۷۴', '۱٫۱k', '۶۲۳', '۱٫۹k', '۵۴۰', '۸۰۲'];
        foreach (array_slice($vitFallback, 0, $vitCount) as $vitK => $vitName) {
            $vitItems->push([
                'img'  => theme_asset('img/blog/' . $vitName . '.jpg'),
                'alt'  => 'گالری تصاویر مجله',
                'like' => $vitFbLikes[$vitK] ?? '',
            ]);
        }
    }
@endphp
@if($vitItems->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'گالری تصاویر', 'عکس‌های واقعی محصولات', 'image') !!}
        <div class="grid gc{{ $vitCols }}">
            @foreach($vitItems as $vitItem)
                <div class="ugc"><img src="{{ $vitItem['img'] }}" alt="{{ $vitItem['alt'] }}" loading="lazy" decoding="async">@if($vitItem['like']) <span class="ulike"><svg class="ic ic12"><use href="#i-heart"/></svg> {{ $vitItem['like'] }}</span> @endif</div>
            @endforeach
        </div>
        @if($vitFooter)
            <div class="fs11 sub tc mt12">{{ $vitFooter }}</div>
        @endif
    </div>
</section>
@endif
