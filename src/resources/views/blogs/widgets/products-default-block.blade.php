{{-- اسلایدر محصولات — ویجت‌ساز وبلاگ — بازنویسی با مارک‌آپ قالب ویترین --}}
{{-- الگو: سکشن ریل قالب (§3.1 کتاب دستور) → .rail.pw-5 + کارت محصول یکدست
     (front::partials.product-card — PCARD قالب) --}}
{{-- حالت ویژهٔ shortcode حفظ شده: وقتی همین ویجت با کلید products-moment-block
     از شورت‌کد فراخوانی شود، اول گرید شگفت‌انگیز (ویجت صفحهٔ اصلی) و بعد
     ریل محصولات رندر می‌شود --}}
@php
    $variables = get_widget($widget);
    $products  = $variables['products'];
    $widget_1  = $widget->ordering;
    $shortCode = false;
    if (isset($widget->shortcode)) {
        $shortCode = true;
    }
@endphp

@if ($widget->key == "products-moment-block")
    {{-- حالت ویژه: گرید شگفت‌انگیز + ریل محصولات --}}
    @if ($widget_1 == $widget->ordering && $shortCode == true)
        @include('front::widgets.products-moment-block')

        <section class="sec reveal">
            <div class="wrap">
                <div class="sec-head" data-rail-scope>
                    <div class="row g10">
                        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-target"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $widget->option('title') }}</h2>
                        </div>
                        <div class="row g8 ms-auto">
                            <div class="dots" data-dots></div>
                            <button type="button" class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                            <button type="button" class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                        </div>
                    </div>
                </div>

                <div class="rail pw-5" data-rail>
                    <div class="rail-track">
                        @foreach ($products as $product)
                            @include('front::partials.product-card', ['product' => $product, 'withTimer' => false, 'hoverBtns' => true])
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@else
    @if ($products->count())
        <section class="sec reveal">
            <div class="wrap">
                <div class="sec-head" data-rail-scope>
                    <div class="row g10">
                        <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-target"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $widget->option('title') }}</h2>
                        </div>
                        <div class="row g8 ms-auto">
                            <div class="dots" data-dots></div>
                            <button type="button" class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
                            <button type="button" class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
                        </div>
                    </div>
                </div>

                <div class="rail pw-5" data-rail>
                    <div class="rail-track">
                        @foreach ($products as $product)
                            @include('front::partials.product-card', ['product' => $product, 'withTimer' => false, 'hoverBtns' => true])
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif
@endif
