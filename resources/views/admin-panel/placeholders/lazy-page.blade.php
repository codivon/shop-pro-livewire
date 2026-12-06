{{-- فاز ۲۵۲ — اسکلتِ بارگذاری تنبل (lazy placeholder) صفحات Livewire پنل
     این ویو با config('livewire.component_placeholder') به‌عنوان جایگزینِ سراسری
     رجیستر شده است؛ صفحاتی که #[Lazy] دارند ابتدا همین اسکلت را نشان می‌دهند
     (باز شدن فوری صفحه) و بعد دادهٔ واقعی با یک درخواست پس‌زمینه‌ای جای آن را می‌گیرد. --}}
<div class="ap-lazy-skeleton space-y-5" aria-busy="true" aria-live="polite">
    {{-- سربرگ اسکلتی --}}
    <div class="ap-card flex items-center gap-3.5 p-5">
        <span class="size-11 shrink-0 animate-pulse rounded-2xl bg-brand-100 dark:bg-brand-500/15"></span>
        <div class="min-w-0 flex-1 space-y-2.5">
            <span class="block h-4 w-44 max-w-full animate-pulse rounded-lg bg-ink-3/15 dark:bg-night-ink-2/20"></span>
            <span class="block h-3 w-72 max-w-full animate-pulse rounded-lg bg-ink-3/10 dark:bg-night-ink-2/10"></span>
        </div>
        <span class="hidden h-10 w-28 shrink-0 animate-pulse rounded-xl bg-brand-100 sm:block dark:bg-brand-500/15"></span>
        <span class="hidden h-10 w-28 shrink-0 animate-pulse rounded-xl bg-ink-3/10 sm:block dark:bg-night-ink-2/15"></span>
    </div>

    {{-- کارت‌های آماری اسکلتی --}}
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
        @foreach (range(1, 4) as $i)
            <div class="ap-card flex items-center gap-3 p-4" wire:key="sk-stat-{{ $i }}">
                <span class="size-9 shrink-0 animate-pulse rounded-xl bg-brand-50 dark:bg-brand-500/10"></span>
                <div class="min-w-0 flex-1 space-y-2">
                    <span class="block h-3 w-20 animate-pulse rounded bg-ink-3/10 dark:bg-night-ink-2/15"></span>
                    <span class="block h-4 w-14 animate-pulse rounded bg-ink-3/15 dark:bg-night-ink-2/20"></span>
                </div>
            </div>
        @endforeach
    </div>

    {{-- بدنهٔ جدول/لیست اسکلتی --}}
    <div class="ap-card p-5">
        <div class="mb-4 flex items-center justify-between gap-3">
            <span class="block h-4 w-36 animate-pulse rounded-lg bg-ink-3/15 dark:bg-night-ink-2/20"></span>
            <span class="block h-9 w-24 animate-pulse rounded-xl bg-ink-3/10 dark:bg-night-ink-2/15"></span>
        </div>
        <div class="space-y-3">
            @foreach (range(1, 7) as $i)
                <div class="flex items-center gap-3" wire:key="sk-row-{{ $i }}">
                    <span class="size-8 shrink-0 animate-pulse rounded-full bg-ink-3/10 dark:bg-night-ink-2/15"></span>
                    <span class="block h-3 flex-1 animate-pulse rounded bg-ink-3/10 dark:bg-night-ink-2/15" style="width: calc(92% - {{ $i * 6 }}px)"></span>
                    <span class="hidden h-3 w-16 animate-pulse rounded bg-ink-3/10 sm:block dark:bg-night-ink-2/15"></span>
                    <span class="hidden h-6 w-14 animate-pulse rounded-full bg-brand-50 sm:block dark:bg-brand-500/10"></span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- متن بارگذاری --}}
    <div class="flex items-center justify-center gap-2 text-[12px] font-semibold text-ink-3 dark:text-night-ink-2">
        <svg class="size-4 animate-spin text-brand-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round" />
        </svg>
        در حال بارگذاری اطلاعات…
    </div>
</div>
