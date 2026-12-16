{{-- =====================================================================
    NexusTheme — صفحه‌بندی عمومی (کامپوننت لاراول paginator) — زبان طراحی NEXSU
    ------------------------------------------------------------
    استفاده: {{ $referrals->links('front::components.paginate') }}
    (user/referrals/index.blade.php و هر جای دیگر با links())
    API قدیمی لاراول عیناً حفظ شده — این ویو دقیقاً با همان دو متغیری که
    متد links() می‌فرستد کار می‌کند:
      • $paginator → hasPages() / onFirstPage() / hasMorePages() /
        previousPageUrl() / nextPageUrl() / currentPage()
      • $elements  → آرایهٔ پنجرهٔ صفحه‌ها (عدد | آرایهٔ [page => url] | رشتهٔ «...»)
    خروجی: ساختار .nx-pagination قالب NEXSU (هم‌ساخت
    front::partials.nexus-pagination) — فلش قبلی/بعدی با #i-chev-right /
    #i-chev-left و rel="prev"/rel="next" (قرارداد بازسازی JS صفحهٔ محصول)،
    صفحهٔ جاری با .is-on، جداکنندهٔ nx-pag-dots و اعداد فارسی.
    ===================================================================== --}}
@if ($paginator->hasPages())
    <nav class="nx-pagination mt16" role="navigation" aria-label="صفحه‌بندی">

        {{-- دکمهٔ قبلی — rel="prev" بخشی از قرارداد JS بازسازی صفحه‌بندی است --}}
        @if (!$paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="صفحه قبل">
                <svg width="16" height="16"><use href="#i-chev-right"/></svg>
            </a>
        @else
            <button type="button" disabled aria-label="صفحه قبل">
                <svg width="16" height="16"><use href="#i-chev-right"/></svg>
            </button>
        @endif

        {{-- صفحات — همان قرارداد قدیمی لاراول ($elements) --}}
        @if (!empty($elements))
            @foreach ($elements as $element)
                {{-- جداکنندهٔ «سه‌نقطه» --}}
                @if (is_string($element))
                    <span class="nx-pag-dots">…</span>
                @endif

                {{-- لینک صفحات --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a href="{{ $url }}" class="is-on" aria-current="page">{{ nexus_fa_num($page) }}</a>
                        @else
                            <a href="{{ $url }}">{{ nexus_fa_num($page) }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        @endif

        {{-- دکمهٔ بعدی --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="صفحه بعد">
                <svg width="16" height="16"><use href="#i-chev-left"/></svg>
            </a>
        @else
            <button type="button" disabled aria-label="صفحه بعد">
                <svg width="16" height="16"><use href="#i-chev-left"/></svg>
            </button>
        @endif

    </nav>
@endif
