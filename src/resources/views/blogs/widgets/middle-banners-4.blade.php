{{-- بنر چهارتایی صفحهٔ مقالات — فاز ۲۰۶: حذف فیلتر معیوب places از ویو --}}
{{-- فیلتر گروه نمایش/صفحه در helpers (front_widget_banners) انجام می‌شود؛
     چهار بنر در چیدمان ۲×۲ نمایش داده می‌شوند --}}
{{-- مارک‌آپ قالب ویترین: بنر ۲×۲ با .grid.gc2 + .bbox (همسان ویجت بنر چهارتایی صفحهٔ اصلی) --}}
@php
    $variables              = get_widget($widget);
    $index_middle_4_banners = $variables['index_middle_4_banners'] ?? collect();
@endphp

@if ($index_middle_4_banners->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="grid gc2">
                @foreach ($index_middle_4_banners->take(4) as $banner)
                    <a class="bbox" href="{{ $banner->link ?: '#' }}"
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
