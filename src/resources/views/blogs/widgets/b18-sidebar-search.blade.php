{{-- ============================================================
    NexusTheme — b18-sidebar-search — جعبه جستجوی سایدبار
    زبان طراحی NEXSU: nx-side-card + nx-side-title + nx-input-wrap با
    nx-input-icon (قالب). منطق قدیمی حفظ شده: GET به front.articles.index.
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }

    $vitTitle = trim((string) nexus_copt($widget, 'title', 'جستجو در مجله'));
    $vitPh = trim((string) nexus_copt($widget, 'placeholder', 'مثلاً: خرید گوشی اقساطی'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'search'));
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>

        <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIcon ?: 'search' }}"/></svg> {{ $vitTitle }}</div>
        <form action="{{ route('front.articles.index') }}" method="GET" role="search">
            <div class="nx-input-wrap">
                <svg class="nx-input-icon"><use href="#i-search"/></svg>
                <input class="nx-input" name="search" placeholder="{{ $vitPh }}" value="{{ request('search') }}" aria-label="جستجوی مقالات">
            </div>
        </form>
</div>
