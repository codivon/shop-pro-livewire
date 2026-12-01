{{-- VITRIN Theme — دکمهٔ علاقه‌مندی محصول (لایووایر ۴) --}}
{{-- دو حالت: card = دکمهٔ قلب روی کارت (.pfav قالب ویترین) | page = دکمهٔ متن‌دار صفحات --}}
@if ($variant === 'card')
    <button type="button"
            wire:key="vitrin-favorites-{{ $productId }}"
            class="pfav {{ $isFavorite ? 'on' : '' }}"
            data-product="{{ $productId }}"
            data-wire-favorites="1"
            wire:click="toggle"
            wire:loading.attr="disabled"
            wire:target="toggle"
            aria-label="{{ $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            style="{{ $isFavorite ? 'color:var(--red)' : '' }}">
        <svg class="ic ic16" {{ $isFavorite ? 'style="fill:var(--red)"' : '' }}><use href="#i-heart"/></svg>
    </button>
@else
    <button type="button"
            wire:key="vitrin-favorites-page-{{ $productId }}"
            class="btn btn-ghost {{ $isFavorite ? 'on' : '' }}"
            data-product="{{ $productId }}"
            data-wire-favorites="1"
            wire:click="toggle"
            wire:loading.attr="disabled"
            wire:target="toggle"
            aria-label="{{ $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            style="{{ $isFavorite ? 'color:var(--red);border-color:var(--red-soft)' : '' }}">
        <svg class="ic ic16" {{ $isFavorite ? 'style="fill:var(--red)"' : '' }}><use href="#i-heart"/></svg>
        {{ $isFavorite ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}
    </button>
@endif
