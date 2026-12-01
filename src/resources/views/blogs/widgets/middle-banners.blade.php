{{-- بنر تکی صفحهٔ مقالات — فاز ۲۰۶: حذف فیلتر معیوب places از ویو --}}
{{-- فیلتر گروه نمایش/صفحه در helpers (front_widget_banners) انجام می‌شود؛
     بنرِ بدون هیچ «گروه نمایش» در همهٔ گروه‌ها دیده می‌شود --}}
{{-- مارک‌آپ قالب ویترین: بنر عریض با کلاس .bbox قالب (W-09 index.html) --}}
@php
    $variables            = get_widget($widget);
    $index_middle_banners = $variables['index_middle_banners'] ?? collect();
@endphp

@if ($index_middle_banners->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="col g14">
                @foreach ($index_middle_banners as $banner)
                    <a class="bbox" href="{{ $banner->link ?: '#' }}" style="min-height:190px"
                       aria-label="{{ $banner->title ?: 'بنر' }}" title="{{ $banner->title }}">
                        @if ($banner->image)
                            <img src="{{ asset($banner->image) }}" alt="{{ $banner->title ?: 'بنر' }}"
                                 loading="lazy" decoding="async"
                                 style="width:100%;height:100%;object-fit:cover;border-radius:inherit">
                        @else
                            {{-- فالبک: بنر بدون تصویر → جعبهٔ گرادیانی قالب با عنوان --}}
                            <div>
                                <div class="btitle">{{ $banner->title ?: 'بنر تبلیغاتی' }}</div>
                                <div class="bsub">روی بنر کلیک کنید</div>
                            </div>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
