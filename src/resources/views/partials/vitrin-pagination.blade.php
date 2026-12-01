{{-- VITRIN Theme — صفحه‌بندی با استایل قالب ویترین (.pagination)
     استفاده: @include('front::partials.vitrin-pagination', ['paginator' => $products]) --}}
@if($paginator->hasPages())
    @php
        $vitPages = [];
        $vitCurrent = $paginator->currentPage();
        $vitLast = $paginator->lastPage();
        $vitStart = max(1, $vitCurrent - 2);
        $vitEnd = min($vitLast, $vitCurrent + 2);
        if ($vitStart > 1) { $vitPages[] = 1; if ($vitStart > 2) { $vitPages[] = '...'; } }
        for ($vitI = $vitStart; $vitI <= $vitEnd; $vitI++) { $vitPages[] = $vitI; }
        if ($vitEnd < $vitLast) { if ($vitEnd < $vitLast - 1) { $vitPages[] = '...'; } $vitPages[] = $vitLast; }
    @endphp
    <div class="pagination" style="margin-top:18px">
        @if(!$paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="قبلی"><svg class="ic ic16"><use href="#i-arrowr"/></svg></a>
        @else
            <button disabled aria-label="قبلی"><svg class="ic ic16"><use href="#i-arrowr"/></svg></button>
        @endif
        @foreach($vitPages as $vitPage)
            @if($vitPage === '...')
                <span class="dots-p">…</span>
            @elseif($vitPage == $vitCurrent)
                <button class="on">{{ vitrin_fa_num($vitPage) }}</button>
            @else
                <a href="{{ $paginator->url($vitPage) }}">{{ vitrin_fa_num($vitPage) }}</a>
            @endif
        @endforeach
        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="بعدی"><svg class="ic ic16"><use href="#i-arrowl"/></svg></a>
        @else
            <button disabled aria-label="بعدی"><svg class="ic ic16"><use href="#i-arrowl"/></svg></button>
        @endif
    </div>
@endif
