{{-- ============================================================
    VITRIN Theme — B-18 جستجوی مجله (نمونهٔ الگوی ویجت‌های سایدبار)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-18) — .swidget با stitle و inp.
    رفتار:   فرم جستجو به front.blog.search ارسال می‌شود (?q=).
    ============================================================ --}}
@php
    $vitPlaceholder = (string) $widget->option('placeholder', 'مثلاً: خرید گوشی اقساطی');
    $vitTitle = trim((string) $widget->option('title', 'جستجو در مجله')) ?: 'جستجو در مجله';
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
<div class="swidget" style="{{ $vitAttrs['style'] }}">
    <div class="stitle"><svg class="ic ic16 red"><use href="#i-search"/></svg> {{ $vitTitle }}</div>
    <form class="pos-rel" method="get" action="{{ route('front.blog.search') }}" role="search">
        <input class="inp" style="padding-inline-start:42px" type="search" name="q"
               value="{{ request('q') }}" placeholder="{{ $vitPlaceholder }}"
               aria-label="{{ $vitTitle }}">
        <svg class="ic ic18 sub pos-abs" style="top:14px;inset-inline-start:14px"><use href="#i-search"/></svg>
    </form>
</div>
