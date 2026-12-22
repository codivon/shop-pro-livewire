@php
    /* فاز ۲۸ — گرهٔ آکاردئون منوی موبایل (بازگشتی تا آخرین فرزند).
       دریافت: $nxNode = ['t','href','target','icon','kids'] • $nxLevel •
       $nxIsMenu (true = آیتم منوی پنل با آیکون دلخواه، false = دستهٔ کالا).
       عنوان همیشه لینک است؛ دکمهٔ + زیرشاخهٔ همان گره را باز/بسته می‌کند و
       اولین گزینهٔ بدنهٔ بازشده، لینک «همهٔ …» همان شاخه است. */
    $nxLevel    = $nxLevel ?? 1;
    $nxIsMenu   = $nxIsMenu ?? false;
    $nxNodeKids = $nxNode['kids'] ?? [];
    $nxHref     = trim((string) ($nxNode['href'] ?? '')) !== '' ? $nxNode['href'] : '#';
    $nxTarget   = $nxNode['target'] ?? '';

    $nxIconOut = '';
    if ($nxLevel === 1) {
        if ($nxIsMenu) {
            $nxIconOut = nexus_menu_icon_html($nxNode['icon'] ?? null, 'nx-mnav-mic');
        } elseif (!empty($nxNode['icon'])) {
            $nxIconOut = '<span class="nx-mnav-cic"><svg width="16" height="16"><use href="#i-' . $nxNode['icon'] . '"/></svg></span>';
        }
    }
@endphp
<div class="nx-mnav-cat nx-mnav-l{{ $nxLevel }}{{ count($nxNodeKids) ? ' nx-mnav-has-kids' : '' }}{{ $nxHref === '#' ? ' nx-mnav-nolink' : '' }}">
    <div class="nx-mnav-cat-row">
        <a href="{{ $nxHref }}" @if(trim($nxTarget) !== '') {!! $nxTarget !!} @endif class="nx-mnav-cat-link">
            {!! $nxIconOut !!}
            <span class="nx-mnav-cat-t">{{ $nxNode['t'] }}</span>
        </a>
        @if(count($nxNodeKids))
            <button type="button" class="nx-mnav-plus" data-nx-acc-btn aria-expanded="false" aria-label="نمایش زیرشاخه‌های {{ $nxNode['t'] }}">
                <svg width="13" height="13"><use href="#i-plus"/></svg>
            </button>
        @endif
    </div>
    @if(count($nxNodeKids))
        <div class="nx-mnav-cat-body">
            <a href="{{ $nxHref }}" @if(trim($nxTarget) !== '') {!! $nxTarget !!} @endif class="nx-mnav-all">همهٔ {{ $nxNode['t'] }} ←</a>
            @foreach($nxNodeKids as $nxKidNode)
                @include('front::partials.nx-mnav-cat', ['nxNode' => $nxKidNode, 'nxLevel' => $nxLevel + 1, 'nxIsMenu' => $nxIsMenu])
            @endforeach
        </div>
    @endif
</div>
