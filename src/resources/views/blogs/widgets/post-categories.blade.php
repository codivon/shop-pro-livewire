{{-- دسته‌بندی مطالب وبلاگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: سکشن سرویس‌های قالب (.svc در shop.css) + سرصفحهٔ استاندارد (sec-head) --}}
{{-- فالبک آیکونی: کتاب (#i-book) — هم‌ارز آیکون ژورنال تم پیشین (بدون no-image محصول) --}}
@php
    $variables  = get_widget($widget);
    $categories = $variables['categories'];

    /* چرخش رنگ جعبهٔ آیکون از پالت قالب */
    $vitSofts = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp

@if ($categories->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-grid"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'دسته بندی') }} <span class="red">مطالب</span></h2>
                        <div class="sec-sub">مقالات مجله بر اساس موضوع</div>
                    </div>
                </div>
                <a class="sec-more" href="{{ route('front.articles.index') }}">
                    مشاهده همه <svg class="ic ic14"><use href="#i-chevl"/></svg>
                </a>
            </div>

            <div class="grid gc4">
                @foreach ($categories as $category)
                    <a class="svc" href="{{ route('front.articles.index', ['cat' => $category->slug]) }}"
                       aria-label="{{ $category->title }}">
                        <span class="ico {{ $vitSofts[$loop->index % count($vitSofts)] }}">
                            @if ($category->image)
                                <img src="{{ asset($category->image) }}" alt="{{ $category->title }}"
                                     loading="lazy" decoding="async"
                                     style="width:26px;height:26px;object-fit:contain;border-radius:inherit">
                            @else
                                <svg class="ic ic20"><use href="#i-book"/></svg>
                            @endif
                        </span>
                        <span class="t1">{{ $category->title }}</span>
                        <span class="t2">مشاهده مقالات</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
