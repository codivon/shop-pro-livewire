{{-- ============================================================
    NexusTheme — دکمهٔ علاقه‌مندی محصول (لایووایر ۴)
    ------------------------------------------------------------
    کامپوننت: Themes\NexusTheme\src\Livewire\FavoritesButton
      public: $productId / $isFavorite / $variant ('card' | 'page')
      متد:    toggle() — مهمان → ریدایرکت لاگین، عضو → افزودن/حذف درجا
    مارک‌آپ قالب NEXSU:
      • card → دکمهٔ قلب کارت محصول (nx-fav داخل .nx-pcard-actions —
        حالت روشن با کلاس .is-on و پرشدن قلب با CSS خود قالب)
      • page → دکمهٔ متن‌دار صفحات (nx-btn nx-btn--ghost)
    همهٔ wire directives نسخهٔ قبل عیناً حفظ شده:
      wire:key / wire:click="toggle" / wire:loading.attr="disabled" /
      wire:target="toggle" + data-product + data-wire-favorites + aria-*
    ============================================================ --}}
@if ($variant === 'card')
    <button type="button"
            wire:key="nexus-favorites-{{ $productId }}"
            class="nx-fav {{ $isFavorite ? 'is-on' : '' }}"
            data-product="{{ $productId }}"
            data-wire-favorites="1"
            wire:click="toggle"
            wire:loading.attr="disabled"
            wire:target="toggle"
            aria-label="{{ $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
        <svg width="16" height="16" @if($isFavorite) style="fill:currentColor" @endif><use href="#i-heart"/></svg>
    </button>
@else
    <button type="button"
            wire:key="nexus-favorites-page-{{ $productId }}"
            class="nx-btn nx-btn--ghost nx-btn--sm {{ $isFavorite ? 'is-on' : '' }}"
            data-product="{{ $productId }}"
            data-wire-favorites="1"
            wire:click="toggle"
            wire:loading.attr="disabled"
            wire:target="toggle"
            aria-label="{{ $isFavorite ? 'حذف از علاقه‌مندی‌ها' : 'افزودن به علاقه‌مندی' }}"
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}"
            @if($isFavorite) style="color:var(--volt);border-color:var(--volt-dim)" @endif>
        <svg width="15" height="15" @if($isFavorite) style="fill:currentColor" @endif><use href="#i-heart"/></svg>
        {{ $isFavorite ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}
    </button>
@endif
