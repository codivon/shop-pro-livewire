{{-- NexusTheme — صفحه‌بندی با زبان قالب NEXSU (.nx-pagination)
     استفاده: @include('front::partials.nexus-pagination', ['paginator' => $products]) --}}
@if($paginator->hasPages())
    @php
        $nxPages = [];
        $nxCurrent = $paginator->currentPage();
        $nxLast = $paginator->lastPage();
        $nxStart = max(1, $nxCurrent - 2);
        $nxEnd = min($nxLast, $nxCurrent + 2);
        if ($nxStart > 1) { $nxPages[] = 1; if ($nxStart > 2) { $nxPages[] = '...'; } }
        for ($nxI = $nxStart; $nxI <= $nxEnd; $nxI++) { $nxPages[] = $nxI; }
        if ($nxEnd < $nxLast) { if ($nxEnd < $nxLast - 1) { $nxPages[] = '...'; } $nxPages[] = $nxLast; }
    @endphp
    <nav class="nx-pagination mt24" aria-label="صفحه‌بندی نتایج">
        @if(!$paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="صفحه قبل"><svg width="16" height="16"><use href="#i-chev-right"/></svg></a>
        @else
            <button type="button" disabled aria-label="صفحه قبل"><svg width="16" height="16"><use href="#i-chev-right"/></svg></button>
        @endif
        @foreach($nxPages as $nxPage)
            @if($nxPage === '...')
                <span class="nx-pag-dots">…</span>
            @elseif($nxPage == $nxCurrent)
                <a href="{{ $paginator->url($nxPage) }}" class="is-on" aria-current="page">{{ nexus_fa_num($nxPage) }}</a>
            @else
                <a href="{{ $paginator->url($nxPage) }}">{{ nexus_fa_num($nxPage) }}</a>
            @endif
        @endforeach
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="صفحه بعد"><svg width="16" height="16"><use href="#i-chev-left"/></svg></a>
        @else
            <button type="button" disabled aria-label="صفحه بعد"><svg width="16" height="16"><use href="#i-chev-left"/></svg></button>
        @endif
    </nav>
@endif
