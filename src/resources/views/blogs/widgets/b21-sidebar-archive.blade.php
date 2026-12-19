{{-- ============================================================
    NexusTheme — b21-sidebar-archive — دسترسی سریع به آرشیو
    فاز ۲۳ — ابزارک ناحیهٔ sidebar مجله (مثل کارت آرشیو قالب مرجع
    blog.html): کارت گرادیانی ولت با توضیح، فیلد جستجو، چیپ کلیدواژه‌های
    داغ (از جستجوهای پرطرفدار سایت یا فهرست دستی) و دو دکمهٔ میان‌بر.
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
    $vitStyleAttr = count($vitSStyle) ? ' style="' . implode(';', $vitSStyle) . '"' : '';

    $vitTitle  = trim((string) nexus_copt($widget, 'title', 'دسترسی سریع به آرشیو'));
    $vitDesc   = trim((string) nexus_copt($widget, 'desc', ''));
    $vitSearch = nexus_copt($widget, 'show_search', 'yes') === 'yes';
    $vitPh     = trim((string) nexus_copt($widget, 'search_placeholder', 'کلیدواژه را بنویسید…'));
    $vitKwSrc  = (string) nexus_copt($widget, 'keywords_source', 'popular');
    $vitKwCount = max(2, (int) nexus_copt($widget, 'keywords_count', 6) ?: 6);

    /* کلیدواژه‌های داغ — جستجوهای پرطرفدار سایت یا فهرست دستی */
    $vitKeywords = collect();
    if ($vitKwSrc === 'popular') {
        $vitKeywords = nexus_popular_searches($vitKwCount)->keys()->values();
    } elseif ($vitKwSrc === 'manual') {
        $vitKeywords = collect(preg_split('/\r\n|\r|\n/u', (string) nexus_copt($widget, 'keywords_text', '')))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->take($vitKwCount)
            ->values();
    }

    $vitBtn1Text = trim((string) nexus_copt($widget, 'btn1_text', ''));
    $vitBtn1Link = trim((string) nexus_copt($widget, 'btn1_link', ''));
    $vitBtn2Text = trim((string) nexus_copt($widget, 'btn2_text', ''));
    $vitBtn2Link = trim((string) nexus_copt($widget, 'btn2_link', ''));
@endphp
<div class="nx-side-card nxb-arccard{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" {!! $vitStyleAttr !!}>
    <div class="nxb-arc-head">
        <span class="nxb-arc-badge"><svg width="13" height="13"><use href="#i-zap"/></svg> آرشیو مجله</span>
        <div class="nx-side-title" style="margin-bottom:0"><svg width="17" height="17"><use href="#i-news"/></svg> {{ $vitTitle }}</div>
    </div>
    @if($vitDesc !== '')
        <div class="nxb-arc-desc">{{ $vitDesc }}</div>
    @endif
    @if($vitSearch)
        <form action="{{ route('front.articles.index') }}" method="GET" role="search" class="nxb-arc-form">
            <div class="nx-input-wrap">
                <svg class="nx-input-icon"><use href="#i-search"/></svg>
                <input class="nx-input" name="search" placeholder="{{ $vitPh }}" aria-label="جستجوی آرشیو مقالات">
            </div>
        </form>
    @endif
    @if($vitKeywords->isNotEmpty())
        <div class="nxb-arc-kws">
            @foreach($vitKeywords as $vitKw)
                <a class="nxb-arc-kw" href="{{ route('front.articles.index', ['search' => $vitKw]) }}">#{{ $vitKw }}</a>
            @endforeach
        </div>
    @endif
    @if($vitBtn1Text !== '' || $vitBtn2Text !== '')
        <div class="nxb-arc-btns">
            @if($vitBtn1Text !== '')
                <a class="nx-btn nx-btn--primary nx-btn--sm nx-btn--block" href="{{ $vitBtn1Link ?: route('front.articles.index') }}">{{ $vitBtn1Text }}</a>
            @endif
            @if($vitBtn2Text !== '')
                <a class="nx-btn nx-btn--ghost nx-btn--sm nx-btn--block" href="{{ $vitBtn2Link ?: route('front.articles.index') }}">{{ $vitBtn2Text }}</a>
            @endif
        </div>
    @endif
</div>
