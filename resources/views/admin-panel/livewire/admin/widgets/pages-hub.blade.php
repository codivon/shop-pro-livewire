{{-- فاز ۲۴۷ — گام اول ابزارک‌ها: کارت‌های «صفحه‌ها» (چیدمان‌های ذخیره‌شده) --}}
{{-- هر کارت یک چیدمان کامل از ابزارک‌هاست؛ کلیک = ورود به مدیریت ابزارک‌های همان صفحه.
     این ویو توسط WidgetIndex و PostWidgetIndex (بخش مقالات) به‌اشتراک گذاشته می‌شود.
     فاز ۲۴۹ — mx-auto/max-w-6xl به ریشهٔ پایدار widgets.blade.php منتقل شد؛ اینجا فقط space-y-5. --}}
<div class="space-y-5">

    {{-- ===== سربرگ گرادیانی برند (هم‌خانوادهٔ سربرگ لیست ابزارک‌ها) ===== --}}
    <div class="relative overflow-hidden rounded-3xl bg-linear-to-bl from-brand-700 via-brand-600 to-brand-500 p-5 text-white shadow-lg shadow-brand-600/20 sm:p-6">
        <span class="pointer-events-none absolute -top-10 -left-10 size-44 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-14 left-1/3 size-52 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></span>

        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <span class="flex size-13 items-center justify-center rounded-2xl bg-white/15 shadow-inner backdrop-blur">
                    <x-admin-panel::icon name="layout-template" class="size-7" />
                </span>
                <div>
                    <h1 class="text-lg font-bold sm:text-xl">{{ $this->pagesTitle() }}</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-white/85">
                        <span>{{ $this->pagesSubtitle() }}</span>
                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold">
                            قالب: {{ get_current_theme()['name'] ?? '—' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                {{-- بازیابی از بک‌آپ --}}
                <button type="button" wire:click="openRestoreModal"
                        class="flex items-center gap-2 rounded-2xl bg-slate-950/25 px-4 py-3 text-[13px] font-bold text-white ring-1 ring-white/30 backdrop-blur transition-all duration-200 hover:bg-slate-950/35"
                        title="بازگرداندن صفحه‌ها و ابزارک‌ها از فایل بک‌آپ">
                    <x-admin-panel::icon name="archive-restore" class="size-4.5" />
                    بازیابی از بک‌آپ
                </button>

                {{-- بک‌آپ کامل همهٔ صفحه‌های این بخش --}}
                <button type="button" wire:click="backupAllPages" wire:loading.attr="disabled" wire:target="backupAllPages"
                        class="flex items-center gap-2 rounded-2xl bg-slate-950/25 px-4 py-3 text-[13px] font-bold text-white ring-1 ring-white/30 backdrop-blur transition-all duration-200 hover:bg-slate-950/35"
                        title="دانلود یک فایل JSON شامل همهٔ صفحه‌ها و ابزارک‌های این بخش">
                    <x-admin-panel::icon name="cloud-download" class="size-4.5" />
                    بک‌آپ کامل
                </button>

                {{-- ایجاد صفحهٔ جدید --}}
                <button type="button" wire:click="openCreatePageModal"
                        class="group flex items-center gap-2.5 rounded-2xl bg-white px-4 py-3 text-[13px] font-bold text-brand-700 shadow-lg shadow-brand-900/20 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-brand-50 text-brand-600 transition-transform duration-200 group-hover:rotate-90">
                        <x-admin-panel::icon name="plus" class="size-4.5" />
                    </span>
                    <span>
                        ایجاد صفحهٔ جدید
                        <span class="mt-0.5 block text-[10px] font-semibold text-brand-600/80">چیدمان موازی بسازید</span>
                    </span>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== گرید کارت‌ها ===== --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($this->widgetPages as $wp)
            <div wire:key="widget-page-card-{{ $wp->id }}"
                 class="group relative flex min-h-[190px] flex-col overflow-hidden rounded-3xl border border-line bg-surface shadow-sm transition-all duration-200 hover:-translate-y-1 hover:border-brand-300 hover:shadow-xl dark:border-night-line dark:bg-night-2 dark:hover:border-brand-500/40">

                {{-- نوار بالای کارت برای صفحهٔ فعال --}}
                @if ($wp->is_active)
                    <span class="absolute inset-x-0 top-0 h-1 bg-linear-to-l from-emerald-400 to-emerald-500" aria-hidden="true"></span>
                @endif

                {{-- بدنهٔ کلیک‌پذیر: ورود به ابزارک‌های صفحه --}}
                <button type="button" wire:click="enterPage({{ $wp->id }})"
                        class="flex flex-1 flex-col p-5 text-start transition-colors group-hover:bg-brand-50/30 dark:group-hover:bg-brand-500/5"
                        aria-label="ورود به ابزارک‌های صفحهٔ {{ $wp->title }}">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex size-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600 shadow-sm transition-all duration-200 group-hover:scale-105 dark:bg-brand-500/12 dark:text-brand-400">
                            <x-admin-panel::icon name="layout-template" class="size-6" />
                        </span>
                        @if ($wp->is_active)
                            <span class="ap-badge flex items-center gap-1 bg-emerald-50 text-[10px] font-bold text-emerald-700 dark:bg-emerald-500/12 dark:text-emerald-400">
                                <span class="size-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                فعال روی سایت
                            </span>
                        @endif
                    </div>

                    <h3 class="mt-3.5 truncate text-[15px] font-bold text-ink dark:text-night-ink" title="{{ $wp->title }}">
                        {{ $wp->title }}
                    </h3>

                    <p class="mt-2 flex flex-wrap items-center gap-1.5 text-[11px] text-ink-3 dark:text-night-ink-2">
                        <span class="ap-badge bg-surface-3 dark:bg-night-3">
                            <x-admin-panel::icon name="layers" class="size-3" />
                            <span class="fa-digits">{{ number_format($wp->widgets_count) }}</span>
                            ابزارک
                        </span>
                        <span class="ap-badge bg-surface-3 dark:bg-night-3">
                            <x-admin-panel::icon name="clock" class="size-3" />
                            <span class="fa-digits">{{ \App\Livewire\Admin\Widgets\WidgetIndex::jdate($wp->updated_at) }}</span>
                        </span>
                    </p>

                    <span class="mt-auto flex items-center gap-1 pt-3.5 text-[11.5px] font-bold text-brand-600 dark:text-brand-400">
                        مدیریت ابزارک‌ها
                        <x-admin-panel::icon name="chevron-left" class="size-3.5 transition-transform duration-200 group-hover:-translate-x-1" />
                    </span>
                </button>

                {{-- نوار اکشن‌های کارت --}}
                <div class="flex items-center gap-1 border-t border-line/70 px-3 py-2 dark:border-night-line/70">
                    @unless ($wp->is_active)
                        <button type="button" wire:click="activatePage({{ $wp->id }})"
                                class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-[10.5px] font-bold text-emerald-600 transition-colors hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-500/10"
                                title="این چیدمان در سایت نمایش داده شود">
                            <x-admin-panel::icon name="check-circle" class="size-3.5" />
                            فعال‌سازی
                        </button>
                    @endunless

                    <button type="button" wire:click="openRenamePage({{ $wp->id }})"
                            class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-brand-50 hover:text-brand-600 dark:text-night-ink-2 dark:hover:bg-brand-500/10"
                            title="تغییر نام صفحه" aria-label="تغییر نام {{ $wp->title }}">
                        <x-admin-panel::icon name="pencil" class="size-4" />
                    </button>

                    <button type="button" wire:click="backupPage({{ $wp->id }})" wire:loading.attr="disabled" wire:target="backupPage({{ $wp->id }})"
                            class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-brand-50 hover:text-brand-600 dark:text-night-ink-2 dark:hover:bg-brand-500/10"
                            title="بک‌آپ‌گیری (دانلود JSON)" aria-label="بک‌آپ {{ $wp->title }}">
                        <x-admin-panel::icon name="download" class="size-4" />
                    </button>

                    <span class="flex-1"></span>

                    <button type="button" wire:click="confirmPageDelete({{ $wp->id }})"
                            class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-red-50 hover:text-red-600 dark:text-night-ink-2 dark:hover:bg-red-500/10"
                            title="حذف صفحه (ابزارک‌هایش هم حذف می‌شوند)" aria-label="حذف {{ $wp->title }}">
                        <x-admin-panel::icon name="trash-2" class="size-4" />
                    </button>
                </div>
            </div>
        @empty
            {{-- حالت خالی (فقط وقتی کارت ایجاد هم به‌تنهایی کافی نیست) --}}
            <div class="col-span-full flex flex-col items-center gap-3 rounded-3xl border border-line bg-surface p-10 text-center dark:border-night-line dark:bg-night-2">
                <span class="flex size-14 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/10 dark:text-brand-400">
                    <x-admin-panel::icon name="layout-template" class="size-7" />
                </span>
                <p class="text-sm font-bold">هنوز هیچ صفحه‌ای ساخته نشده است</p>
                <p class="max-w-md text-xs leading-6 text-ink-3 dark:text-night-ink-2">
                    با دکمهٔ «ایجاد صفحهٔ جدید» اولین چیدمان {{ $this->pageLabel() }} را بسازید؛
                    ابزارک‌ها را داخل آن بچینید و هر وقت خواستید چیدمان دیگری را جایگزین آن کنید.
                    چیدمان قبلی با بک‌آپ محفوظ می‌ماند.
                </p>
            </div>
        @endforelse

        {{-- فاز ۲۵۲ — کارت ایجاد سریع به «انتهای» لیست منتقل شد (درخواست کاربر) --}}
        <button type="button" wire:click="openCreatePageModal" wire:key="widget-page-create-card"
                class="group flex min-h-[190px] flex-col items-center justify-center gap-3 rounded-3xl border-2 border-dashed border-line bg-surface-2/50 p-5 text-center transition-all duration-200 hover:border-brand-400 hover:bg-brand-50/40 dark:border-night-line dark:bg-night-2/40 dark:hover:border-brand-500/50 dark:hover:bg-brand-500/5">
            <span class="flex size-12 items-center justify-center rounded-2xl border border-brand-200 bg-white text-brand-500 shadow-sm transition-all duration-200 group-hover:scale-110 group-hover:shadow-md dark:border-brand-500/30 dark:bg-night-3 dark:text-brand-400">
                <x-admin-panel::icon name="plus" class="size-6" />
            </span>
            <span class="text-[13.5px] font-bold text-ink-2 dark:text-night-ink">ایجاد صفحهٔ جدید</span>
            <span class="max-w-[220px] text-[11px] leading-5 text-ink-3 dark:text-night-ink-2">
                مثلاً «صفحه اصلی 1» یا «صفحه اصلی 2» — بعد از ساخت، مستقیم وارد ابزارک‌هایش می‌شوید
            </span>
        </button>
    </div>

    {{-- راهنمای کوتاه --}}
    <div class="ap-card flex flex-col gap-3 border border-brand-100 bg-brand-50/40 p-4 dark:border-brand-500/20 dark:bg-brand-500/5 sm:flex-row sm:items-center">
        <span class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-brand-100 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
            <x-admin-panel::icon name="info" class="size-4.5" />
        </span>
        <p class="text-[11.5px] leading-6 text-ink-2 dark:text-night-ink-2">
            در هر بخش ({{ $this->pageLabel() }}) فقط یک صفحه روی سایت نمایش داده می‌شود؛
            با «فعال‌سازی» چیدمان موردنظر را جایگزین چیدمان فعلی کنید — بدون اینکه چیدمان قبلی پاک شود.
            از هر صفحه می‌توانید «بک‌آپ» بگیرید و بعداً با «بازیابی از بک‌آپ» آن را برگردانید یا روی فروشگاه دیگری منتقل کنید.
        </p>
    </div>

    {{-- ================= مودال ایجاد صفحهٔ جدید ================= --}}
    <div x-data="{ open: @entangle('showCreatePageModal') }"
         x-show="open" x-cloak
         class="fixed inset-0 z-[75] flex items-end justify-center p-0 sm:items-center sm:p-4">
        <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" x-show="open" x-on:click="open = false" x-transition.opacity aria-hidden="true"></div>
        <div x-show="open" x-on:click.stop
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             class="relative w-full max-w-lg overflow-hidden rounded-t-3xl border border-line bg-surface shadow-pop sm:rounded-3xl dark:border-night-line dark:bg-night-2"
             role="dialog" aria-modal="true" aria-label="ایجاد صفحهٔ جدید">
            <div class="flex items-center justify-between border-b border-line px-5 py-3.5 dark:border-night-line">
                <h3 class="flex items-center gap-2 text-sm font-bold">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                        <x-admin-panel::icon name="plus" class="size-4" />
                    </span>
                    ایجاد صفحهٔ جدید {{ $this->pageLabel() }}
                </h3>
                <button type="button" x-on:click="open = false"
                        class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 dark:hover:bg-night-3" aria-label="بستن">
                    <x-admin-panel::icon name="x" class="size-4" />
                </button>
            </div>

            <form wire:submit="createPage" class="space-y-4 p-5">
                <div>
                    <label for="ap-page-title" class="mb-1.5 block text-xs font-bold text-ink-2 dark:text-night-ink-2">
                        عنوان صفحه <span class="text-red-500">*</span>
                    </label>
                    <input id="ap-page-title" type="text" wire:model="pageTitleInput" required maxlength="120"
                           placeholder="مثلاً: صفحه اصلی 1"
                           class="ap-input" autofocus>
                    @error('pageTitleInput') <p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-start gap-2 rounded-2xl border border-brand-100 bg-brand-50/50 p-3 dark:border-brand-500/20 dark:bg-brand-500/5">
                    <x-admin-panel::icon name="info" class="mt-0.5 size-4 shrink-0 text-brand-500" />
                    <p class="text-[11px] leading-5.5 text-ink-2 dark:text-night-ink-2">
                        بعد از ساخت، مستقیم وارد ابزارک‌های این صفحه می‌شوید.
                        @if (! $this->widgetPages->contains('is_active', true))
                            این اولین صفحه است و به‌صورت خودکار روی سایت فعال می‌شود.
                        @else
                            صفحه‌های جدید تا زمان «فعال‌سازی» در سایت نمایش داده نمی‌شوند.
                        @endif
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4 dark:border-night-line">
                    <button type="button" x-on:click="open = false" class="ap-btn-outline !py-2 !text-xs">انصراف</button>
                    <button type="submit" class="ap-btn-primary !py-2 !text-xs" wire:loading.attr="disabled" wire:target="createPage">
                        <x-admin-panel::icon name="check" class="size-4" />
                        ساخت صفحه
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= مودال تغییر نام صفحه ================= --}}
    <div x-data="{ open: @entangle('showRenamePageModal') }"
         x-show="open" x-cloak
         class="fixed inset-0 z-[75] flex items-end justify-center p-0 sm:items-center sm:p-4">
        <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" x-show="open" x-on:click="open = false" x-transition.opacity aria-hidden="true"></div>
        <div x-show="open" x-on:click.stop
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             class="relative w-full max-w-lg overflow-hidden rounded-t-3xl border border-line bg-surface shadow-pop sm:rounded-3xl dark:border-night-line dark:bg-night-2"
             role="dialog" aria-modal="true" aria-label="تغییر نام صفحه">
            <div class="flex items-center justify-between border-b border-line px-5 py-3.5 dark:border-night-line">
                <h3 class="flex items-center gap-2 text-sm font-bold">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                        <x-admin-panel::icon name="pencil" class="size-4" />
                    </span>
                    تغییر نام صفحه
                </h3>
                <button type="button" x-on:click="open = false"
                        class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 dark:hover:bg-night-3" aria-label="بستن">
                    <x-admin-panel::icon name="x" class="size-4" />
                </button>
            </div>

            <form wire:submit="renamePage" class="space-y-4 p-5">
                <div>
                    <label for="ap-rename-page" class="mb-1.5 block text-xs font-bold text-ink-2 dark:text-night-ink-2">
                        عنوان جدید <span class="text-red-500">*</span>
                    </label>
                    <input id="ap-rename-page" type="text" wire:model="renamePageTitle" required maxlength="120"
                           class="ap-input" autofocus>
                    @error('renamePageTitle') <p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4 dark:border-night-line">
                    <button type="button" x-on:click="open = false" class="ap-btn-outline !py-2 !text-xs">انصراف</button>
                    <button type="submit" class="ap-btn-primary !py-2 !text-xs" wire:loading.attr="disabled" wire:target="renamePage">
                        <x-admin-panel::icon name="check" class="size-4" />
                        ذخیره
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= مودال تأیید حذف صفحه ================= --}}
    @if ($this->confirmingPageDelete)
        @php
            $deletingPage = \App\Models\WidgetPage::query()->whereKey($this->confirmingPageDelete)->where('page', $this->page)->first();
        @endphp
        <div class="fixed inset-0 z-[80] flex items-end justify-center p-0 sm:items-center sm:p-4"
             x-on:keydown.escape.window="$wire.confirmingPageDelete = null" role="dialog" aria-modal="true" aria-label="حذف صفحهٔ ابزارک">
            <div class="absolute inset-0 bg-slate-950/55 backdrop-blur-sm" wire:click="$set('confirmingPageDelete', null)" aria-hidden="true"></div>

            <div class="relative w-full max-w-md overflow-hidden rounded-t-3xl border border-line bg-surface shadow-pop sm:rounded-3xl dark:border-night-line dark:bg-night-2">
                <div class="flex flex-col items-center gap-3 p-6 text-center">
                    <span class="flex size-12 items-center justify-center rounded-2xl bg-red-50 text-red-500 dark:bg-red-500/10 dark:text-red-400">
                        <x-admin-panel::icon name="alert-triangle" class="size-6" />
                    </span>
                    <h3 class="text-sm font-bold">حذف صفحهٔ «{{ $deletingPage?->title ?? '—' }}»</h3>
                    <p class="text-xs leading-6 text-ink-2 dark:text-night-ink-2">
                        همهٔ ابزارک‌های این صفحه (<span class="fa-digits font-bold">{{ number_format($deletingPage?->widgets_count ?? $deletingPage?->widgets()->count() ?? 0) }}</span> مورد)
                        هم حذف می‌شوند و قابل بازگشت نیست.
                        @if ($deletingPage?->is_active)
                            <span class="mt-2 block font-bold text-amber-600 dark:text-amber-400">این صفحه فعال است؛ بعد از حذف، آخرین صفحهٔ باقی‌مانده به‌صورت خودکار فعال می‌شود.</span>
                        @endif
                    </p>
                    <p class="text-[11px] text-ink-3 dark:text-night-ink-2">پیشنهاد: اول از صفحه «بک‌آپ» بگیرید تا چیدمان از دست نرود.</p>
                </div>
                <div class="flex items-center justify-end gap-2 border-t border-line px-5 py-3.5 dark:border-night-line">
                    <button type="button" wire:click="$set('confirmingPageDelete', null)" class="ap-btn-outline !py-2 !text-xs">انصراف</button>
                    <button type="button" wire:click="deletePage" wire:loading.attr="disabled" wire:target="deletePage"
                            class="flex items-center gap-1.5 rounded-xl bg-red-500 px-4 py-2 text-xs font-bold text-white shadow-sm transition-all hover:bg-red-600">
                        <x-admin-panel::icon name="trash-2" class="size-4" />
                        حذف قطعی
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- ================= مودال بازیابی از بک‌آپ ================= --}}
    <div x-data="{ open: @entangle('showRestoreModal') }"
         x-show="open" x-cloak
         class="fixed inset-0 z-[75] flex items-end justify-center p-0 sm:items-center sm:p-4">
        <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" x-show="open" x-on:click="open = false" x-transition.opacity aria-hidden="true"></div>
        <div x-show="open" x-on:click.stop
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             class="relative w-full max-w-lg overflow-hidden rounded-t-3xl border border-line bg-surface shadow-pop sm:rounded-3xl dark:border-night-line dark:bg-night-2"
             role="dialog" aria-modal="true" aria-label="بازیابی از بک‌آپ">
            <div class="flex items-center justify-between border-b border-line px-5 py-3.5 dark:border-night-line">
                <h3 class="flex items-center gap-2 text-sm font-bold">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                        <x-admin-panel::icon name="archive-restore" class="size-4" />
                    </span>
                    بازیابی از بک‌آپ
                </h3>
                <button type="button" x-on:click="open = false"
                        class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 dark:hover:bg-night-3" aria-label="بستن">
                    <x-admin-panel::icon name="x" class="size-4" />
                </button>
            </div>

            <form wire:submit="restoreBackup" enctype="multipart/form-data" class="space-y-4 p-5"
                  x-data="{ uploading: false, progress: 0, uploadFailed: false }"
                  x-on:livewire-upload-start.window="if ($event.detail?.property === 'restoreFile') { uploading = true; progress = 0; uploadFailed = false; }"
                  x-on:livewire-upload-progress.window="if ($event.detail?.property === 'restoreFile') { progress = $event.detail?.progress ?? 0; }"
                  x-on:livewire-upload-finish.window="if ($event.detail?.property === 'restoreFile') { uploading = false; }"
                  x-on:livewire-upload-error.window="if ($event.detail?.property === 'restoreFile') { uploading = false; uploadFailed = true; }">
                <div>
                    <label for="ap-restore-file" class="mb-1.5 block text-xs font-bold text-ink-2 dark:text-night-ink-2">
                        فایل بک‌آپ (JSON) <span class="text-red-500">*</span>
                    </label>
                    <input id="ap-restore-file" type="file" accept=".json,application/json" wire:model="restoreFile"
                           class="ap-input file:ml-2 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-[11px] file:font-bold file:text-brand-700 dark:file:bg-brand-500/10 dark:file:text-brand-400">
                    @error('restoreFile') <p class="mt-1 text-[11px] font-semibold text-red-500">{{ $message }}</p> @enderror

                    {{-- فاز ۲۴۹ — نوار پیشرفت آپلود با درصد --}}
                    <div x-show="uploading" x-cloak class="mt-2 rounded-2xl border border-brand-200 bg-brand-50/60 p-3 dark:border-brand-500/25 dark:bg-brand-500/10">
                        <div class="mb-1.5 flex items-center justify-between text-[10.5px] font-bold text-brand-700 dark:text-brand-300">
                            <span class="flex items-center gap-1.5">
                                <svg class="size-3.5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/>
                                </svg>
                                در حال آپلود فایل…
                            </span>
                            <span class="fa-digits" x-text="progress + '٪'"></span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-surface-3 dark:bg-night-3">
                            <div class="h-full rounded-full bg-linear-to-l from-brand-600 to-brand-400 transition-all duration-200"
                                 :style="'width:' + progress + '%'" role="progressbar" aria-label="پیشرفت آپلود فایل بک‌آپ"></div>
                        </div>
                    </div>

                    {{-- پیام شکست آپلود (مثلاً حجم بیش از حد مجاز سرور) --}}
                    <div x-show="uploadFailed" x-cloak class="mt-2 flex items-start gap-2 rounded-2xl border border-red-200 bg-red-50 p-3 text-[11px] leading-5 text-red-700 dark:border-red-500/25 dark:bg-red-500/10 dark:text-red-300">
                        <x-admin-panel::icon name="triangle-alert" class="mt-0.5 size-4 shrink-0" />
                        <span>
                            <b>آپلود فایل ناکام ماند.</b>
                            احتمالاً حجم فایل بیشتر از حد مجاز سرور است یا ارتباط قطع شده؛ فایل را دوباره انتخاب کنید.
                        </span>
                    </div>

                    <div wire:loading wire:target="restoreFile" class="mt-2 flex items-center gap-2 text-[11px] text-ink-3 dark:text-night-ink-2">
                        <x-admin-panel::icon name="refresh-cw" class="size-3.5 animate-spin" />
                        در حال بارگذاری فایل…
                    </div>
                </div>

                <div class="flex items-start gap-2 rounded-2xl border border-amber-200 bg-amber-50/60 p-3 dark:border-amber-500/20 dark:bg-amber-500/5">
                    <x-admin-panel::icon name="info" class="mt-0.5 size-4 shrink-0 text-amber-500" />
                    <p class="text-[11px] leading-5.5 text-ink-2 dark:text-night-ink-2">
                        همهٔ صفحه‌های داخل فایل به‌صورت «کپی جدید» ساخته می‌شوند (بدون حذف یا تغییر صفحه‌های فعلی)
                        و تا زمان «فعال‌سازی» در سایت نمایش داده نمی‌شوند. هر دو نوع فایل — بک‌آپ تک‌صفحه و بک‌آپ کامل — پشتیبانی می‌شود.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-line pt-4 dark:border-night-line">
                    <button type="button" x-on:click="open = false" class="ap-btn-outline !py-2 !text-xs">انصراف</button>
                    <button type="submit" class="ap-btn-primary !py-2 !text-xs" wire:loading.attr="disabled" wire:target="restoreBackup" :disabled="uploading">
                        <x-admin-panel::icon name="archive-restore" class="size-4" />
                        بازیابی
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
