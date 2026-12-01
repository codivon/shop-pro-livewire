{{-- اسلایدر مطالب وبلاگ (ویجت‌ساز وبلاگ) — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: ریل اسلایدر قالب (.rail + .rail-track با دکمه‌های data-rail و نقاط data-dots)
     + کارت مقالهٔ یکدست قالب (front::partials.blog-card — POSTCARD) --}}
@php
    $variables = get_widget($widget);
    /* FIX: کلید خروجی helpers برای ویجت «posts» همان «posts» است
       (نه «blogs») — مقدار قبلی همیشه null بود و count(null) خطا می‌داد. */
    $posts     = $variables['posts'];
@endphp

@if (count($posts))
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head" data-rail-scope>
                <div class="row g10">
                    <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'آخرین مطالب') }} <span class="red">وبلاگ</span></h2>
                    </div>
                    <div class="row g8 ms-auto">
                        <div class="dots" data-dots></div>
                        <button type="button" class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                        <button type="button" class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                    </div>
                </div>
                @if ($widget->option('link'))
                    <a class="sec-more" href="{{ $widget->option('link') }}">
                        {{ $widget->option('link_title', 'مشاهده همه') }} <svg class="ic ic14"><use href="#i-chevl"/></svg>
                    </a>
                @endif
            </div>

            <div class="rail pw-4" data-rail>
                <div class="rail-track">
                    @foreach ($posts as $post)
                        @include('front::partials.blog-card', ['post' => $post])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
