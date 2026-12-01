{{-- نوار ویژگی‌ها (feature) — ویجت‌ساز وبلاگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: W-14 «خدمات» قالب → .grid.gc5 + .svc (آیکون‌باکس رنگی + عنوان) --}}
@php
    $variables       = get_widget($widget);
    $sevices_sliders = $variables['sevices_sliders'];

    /* چرخش رنگ جعبهٔ آیکون از پالت قالب */
    $vitSofts = ['soft-green', 'soft-red', 'soft-gold', 'soft-teal', 'soft-orange', 'soft-violet', 'soft-pink', 'soft-ink'];
@endphp

@if ($sevices_sliders->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="grid gc5">
                @foreach ($sevices_sliders as $slider)
                    <a href="{{ $slider->link ?: '#' }}" class="svc" aria-label="{{ $slider->title }}">
                        <span class="ico {{ $vitSofts[$loop->index % count($vitSofts)] }}">
                            @if ($slider->image)
                                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title }}"
                                     loading="lazy" decoding="async"
                                     style="width:22px;height:22px;object-fit:contain">
                            @else
                                <svg class="ic ic20"><use href="#i-shield"/></svg>
                            @endif
                        </span>
                        <span class="t1">{{ $slider->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
