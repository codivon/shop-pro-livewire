{{-- ============================================================
    VITRIN Theme — دکمهٔ علاقه‌مندی محصول (لایووایر ۴)
    ------------------------------------------------------------
    کامپوننت: Themes\VitrinTheme\src\Livewire\FavoritesButton
      public: $productId / $isFavorite / $variant ('card' | 'page')
      متد:    toggle() — مهمان → ریدایرکت لاگین، عضو → افزودن/حذف درجا
    مارک‌آپ قالب ویترین:
      • card → دکمهٔ قلب کارت محصول (.pfav قالب category.html — حالت
        روشن با کلاس .on و پرشدن قلب با CSS خود قالب)
      • page → دکمهٔ متن‌دار صفحات (.btn.btn-ghost)
    همهٔ wire directives نسخهٔ قبل عیناً حفظ شده:
      wire:key / wire:click="toggle" / wire:loading.attr="disabled" /
      wire:target="toggle" + data-product + data-wire-favorites + aria-*
    ============================================================ --}}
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
            aria-pressed="{{ $isFavorite ? 'true' : 'false' }}">
        <svg class="ic ic16" @if($isFavorite) style="fill:var(--red)" @endif><use href="#i-heart"/></svg>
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
            @if($isFavorite) style="color:var(--red);border-color:var(--red-soft)" @endif>
        <svg class="ic ic16" @if($isFavorite) style="fill:var(--red)" @endif><use href="#i-heart"/></svg>
        {{ $isFavorite ? 'علاقه‌مندی فعال' : 'علاقه‌مندی' }}
    </button>
@endif
