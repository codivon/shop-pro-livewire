{{-- =====================================================================
    VITRIN Theme — صفحه‌بندی عمومی (کامپوننت لاراول paginator)
    ------------------------------------------------------------
    استفاده: {{ $referrals->links('front::components.paginate') }}
    (user/referrals/index.blade.php و هر جای دیگر با links())
    API قدیمی لاراول عیناً حفظ شده — این ویو دقیقاً با همان دو متغیری که
    متد links() می‌فرستد کار می‌کند:
      • $paginator → hasPages() / onFirstPage() / hasMorePages() /
        previousPageUrl() / nextPageUrl() / currentPage()
      • $elements  → آرایهٔ پنجرهٔ صفحه‌ها (عدد | آرایهٔ [page => url] | رشتهٔ «...»)
    خروجی: همان ساختار .pagination قالب ویترین (هم‌ساخت
    front::partials.vitrin-pagination) — فلش قبلی/بعدی با #i-arrowr /
    #i-arrowl، صفحهٔ جاری با .on، جداکنندهٔ dots-p و اعداد فارسی.
    ===================================================================== --}}
@if ($paginator->hasPages())
    <div class="pagination" style="margin-top:18px" role="navigation" aria-label="صفحه‌بندی">

        {{-- دکمهٔ قبلی — همان فلش راست‌به‌چپ قالب --}}
        @if (!$paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="قبلی">
                <svg class="ic ic16"><use href="#i-arrowr"/></svg>
            </a>
        @else
            <button type="button" disabled aria-label="قبلی">
                <svg class="ic ic16"><use href="#i-arrowr"/></svg>
            </button>
        @endif

        {{-- صفحات — همان قرارداد قدیمی لاراول ($elements) --}}
        @if (!empty($elements))
            @foreach ($elements as $element)
                {{-- جداکنندهٔ «سه‌نقطه» --}}
                @if (is_string($element))
                    <span class="dots-p">…</span>
                @endif

                {{-- لینک صفحات --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <button type="button" class="on" aria-current="page">{{ vitrin_fa_num($page) }}</button>
                        @else
                            <a href="{{ $url }}">{{ vitrin_fa_num($page) }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        @endif

        {{-- دکمهٔ بعدی --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="بعدی">
                <svg class="ic ic16"><use href="#i-arrowl"/></svg>
            </a>
        @else
            <button type="button" disabled aria-label="بعدی">
                <svg class="ic ic16"><use href="#i-arrowl"/></svg>
            </button>
        @endif

    </div>
@endif
