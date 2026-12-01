{{-- اسلایدر محصولات شگفت‌انگیز — ویجت‌ساز وبلاگ (با تایمر) — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: سکشن ریل قالب (§3.1 کتاب دستور) → .rail.pw-5 + کارت محصول یکدست
     (front::partials.product-card — PCARD قالب با withTimer=true) --}}
@php
    $variables = get_widget($widget);
    $products  = $variables['products'];
@endphp

@if ($products->count())
    <section class="sec reveal">
        <div class="wrap">
            <div class="sec-head" data-rail-scope>
                <div class="row g10">
                    <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-zap"/></svg></span>
                    <div>
                        <h2 class="sec-title">{{ $widget->option('title', 'پیشنهاد شگفت انگیز') }}</h2>
                        <div class="sec-sub">تا پایان زمان، فرصت خرید با تخفیف</div>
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

            <div class="rail pw-5" data-rail>
                <div class="rail-track">
                    @foreach ($products as $product)
                        @include('front::partials.product-card', ['product' => $product, 'withTimer' => true, 'hoverBtns' => true])
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
