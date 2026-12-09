{{-- ============================================================
    VITRIN Theme — b23-sortbar — نوار مرتب‌سازی و تغییر نما
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitLabel = trim((string) vitrin_copt($widget, 'label', 'مرتب‌سازی:'));
            $vitCurrentSort = request('sort', 'latest');
            $vitTotal = $widgets->sum(fn($w) => 0); {{-- placeholder --}}
        @endphp
        <div class="sortbar">
            <span class="sl">{{ $vitLabel }}</span>
            <a class="sopt{{ $vitCurrentSort === 'latest' ? ' on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}">جدیدترین</a>
            <a class="sopt{{ $vitCurrentSort === 'mostviewed' ? ' on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'mostviewed']) }}">پربازدید</a>
            <a class="sopt{{ $vitCurrentSort === 'mostcommented' ? ' on' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'mostcommented']) }}">محبوب‌ترین</a>
            <div class="viewtoggle ms-auto">
                <button class="on" aria-label="نمایش شبکه‌ای"><svg class="ic ic16"><use href="#i-grid"/></svg></button>
                <button aria-label="نمایش لیستی"><svg class="ic ic16"><use href="#i-list"/></svg></button>
            </div>
        </div>
    </div>
</section>
