{{-- ============================================================
    VITRIN Theme — b18-sidebar-search — جعبه جستجوی سایدبار
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'جستجو در مجله'));
            $vitPh = trim((string) vitrin_copt($widget, 'placeholder', 'مثلاً: خرید گوشی اقساطی'));
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'search'));
        @endphp
        <div class="stitle"><svg class="ic ic16 red"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
        <form action="{{ route('front.articles.index') }}" method="GET" class="pos-rel">
            <input class="inp" name="q" style="padding-inline-start:42px" placeholder="{{ $vitPh }}" value="{{ request('q') }}">
            <svg class="ic ic18 sub pos-abs" style="top:14px;inset-inline-start:14px"><use href="#i-search"/></svg>
        </form>
</div>
