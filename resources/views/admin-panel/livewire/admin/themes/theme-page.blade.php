{{-- صفحهٔ اختصاصی قالب فعال (فاز ۶) — فرم آیتم‌های نامحدود.
     تعریف صفحه/فیلدها از کاتالوگ قالب (AdminPages.php) می‌آید و
     کامپوننت ThemePageSettings همهٔ منطق افزودن/حذف/جابه‌جایی/ذخیره
     را مدیریت می‌کند. مقادیر در option «theme_page_{key}» ذخیره می‌شود. --}}
<div class="mx-auto max-w-6xl space-y-5 p-4 sm:p-6">
    {{-- سرصفحهٔ صفحه --}}
    <div class="ap-card flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5">
        <div class="flex items-center gap-3">
            <span class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                <x-admin-panel::icon :name="$pageDef['icon'] ?? 'sparkles'" class="size-5.5" />
            </span>
            <div>
                <h1 class="text-sm font-extrabold">{{ $pageDef['title'] }}</h1>
                @if (($pageDef['description'] ?? '') !== '')
                    <p class="mt-0.5 max-w-2xl text-[11.5px] text-ink-3 dark:text-night-ink-2">{{ $pageDef['description'] }}</p>
                @endif
            </div>
        </div>
        <span class="ap-badge bg-brand-50 text-brand-700 dark:bg-brand-500/12 dark:text-brand-400">
            قالب فعال: {{ theme_display_name() }}
        </span>
    </div>

    @error('entries')
        <div class="ap-card border-red-300 bg-red-50/60 p-3 text-xs font-semibold text-red-600 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400">
            {{ $message }}
        </div>
    @enderror

    {{-- فهرست آیتم‌ها (نامحدود) --}}
    @if (count($entries))
        {{-- فاز ۸ — نوار انتخاب گروهی --}}
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-surface-3 bg-surface px-3 py-2 dark:border-night-3 dark:bg-night-2">
            <label class="flex cursor-pointer select-none items-center gap-2 text-[11.5px] font-bold text-ink-2 dark:text-night-ink">
                <input type="checkbox" wire:model.live="allSelected" class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4">
                انتخاب همهٔ {{ $pageDef['entries']['label'] }}ها ({{ count($entries) }})
            </label>
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-semibold text-ink-3 dark:text-night-ink-2">
                    {{ count($selected) }} مورد انتخاب شده
                </span>
                <button type="button" wire:click="deleteSelected" wire:loading.attr="disabled" wire:target="deleteSelected"
                        @if (count($selected) === 0) disabled @endif wire:key="bulk-delete-btn"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-2.5 py-1.5 text-[11px] font-bold text-red-600 transition-colors hover:bg-red-100 disabled:cursor-not-allowed disabled:opacity-40 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20">
                    <x-admin-panel::icon name="trash-2" class="size-3.5" />
                    حذف گروهی
                </button>
            </div>
        </div>

        <div class="space-y-3">
            @foreach ($entries as $i => $entry)
                <div class="ap-card p-4" wire:key="entry-{{ $i }}">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-[12.5px] font-bold">
                            <input type="checkbox" wire:model.live="selected" value="{{ $i }}"
                                   class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4"
                                   aria-label="انتخاب {{ $pageDef['entries']['label'] }} {{ $i + 1 }} برای حذف گروهی">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-surface-2 text-[11px] text-ink-3 dark:bg-night-3 dark:text-night-ink-2 fa-digits">{{ $i + 1 }}</span>
                            {{ $pageDef['entries']['label'] }} {{ $i + 1 }}
                        </span>
                        <div class="flex items-center gap-1">
                            <button type="button" wire:click="moveUp({{ $i }})" @if($i === 0) disabled @endif
                                    class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 hover:text-ink disabled:opacity-40 dark:text-night-ink-2 dark:hover:bg-night-3"
                                    title="انتقال به بالا" aria-label="انتقال آیتم به بالا">
                                <x-admin-panel::icon name="chevron-up" class="size-4" />
                            </button>
                            <button type="button" wire:click="moveDown({{ $i }})" @if($i === count($entries) - 1) disabled @endif
                                    class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 hover:text-ink disabled:opacity-40 dark:text-night-ink-2 dark:hover:bg-night-3"
                                    title="انتقال به پایین" aria-label="انتقال آیتم به پایین">
                                <x-admin-panel::icon name="chevron-down" class="size-4" />
                            </button>
                            <button type="button" wire:click="removeEntry({{ $i }})"
                                    class="rounded-lg p-1.5 text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-500/10"
                                    title="حذف آیتم" aria-label="حذف آیتم">
                                <x-admin-panel::icon name="trash-2" class="size-4" />
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        @foreach ($pageDef['entries']['fields'] as $field)
                            @php
                                $fKey = $field['key'];
                                $fCell = ($field['col'] ?? 'full') === 'half' ? '' : 'sm:col-span-2';
                            @endphp
                            <div class="{{ $fCell }}">
                                <label class="mb-1.5 block text-[12px] font-semibold">
                                    {{ $field['label'] }}
                                    @if (! empty($field['required'])) <span class="text-red-500">*</span> @endif
                                </label>

                                @if ($field['type'] === 'select')
                                    <select wire:model="entries.{{ $i }}.{{ $fKey }}" class="ap-input">
                                        @if (! empty($field['default'])) <option value="">{{ $field['placeholder'] !== '' ? $field['placeholder'] : '— انتخاب کنید —' }}</option> @endif
                                        @foreach ($field['options'] as $opt)
                                            <option value="{{ $opt['value'] }}">{{ $opt['title'] }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($field['type'] === 'textarea')
                                    <textarea wire:model="entries.{{ $i }}.{{ $fKey }}" rows="3" placeholder="{{ $field['placeholder'] }}" class="ap-input"></textarea>
                                @else
                                    <input type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" step="any" wire:model="entries.{{ $i }}.{{ $fKey }}"
                                           placeholder="{{ $field['placeholder'] }}" class="ap-input" @if($fKey === 'data') dir="ltr" @endif>
                                @endif

                                @if (($field['help'] ?? '') !== '')
                                    <p class="mt-1 text-[10.5px] text-ink-3 dark:text-night-ink-2">{{ $field['help'] }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="ap-card flex flex-col items-center gap-3 p-10 text-center">
            <span class="flex size-12 items-center justify-center rounded-2xl bg-surface-2 text-ink-3 dark:bg-night-3 dark:text-night-ink-2">
                <x-admin-panel::icon :name="$pageDef['icon'] ?? 'sparkles'" class="size-6" />
            </span>
            <p class="text-[13px] font-bold">هنوز {{ $pageDef['entries']['label'] }}ی ثبت نشده است</p>
            <p class="max-w-sm text-[11.5px] text-ink-3 dark:text-night-ink-2">
                با دکمهٔ زیر اولین {{ $pageDef['entries']['label'] }} را اضافه کنید؛ ویجت قالب بعد از ذخیره از همین آیتم‌ها می‌خواند.
            </p>
        </div>
    @endif

    {{-- افزودن آیتم جدید --}}
    <button type="button" wire:click="addEntry" class="ap-btn-ghost w-full !border-dashed">
        <x-admin-panel::icon name="plus" class="size-4" />
        افزودن {{ $pageDef['entries']['label'] }} جدید
    </button>

    {{-- نوار ذخیره --}}
    <div class="ap-card sticky bottom-4 z-20 flex flex-wrap items-center justify-between gap-3 p-4 shadow-pop sm:p-5">
        <p class="text-[11.5px] text-ink-3 dark:text-night-ink-2">
            مقادیر در ویجت قالب بلافاصله بعد از ذخیره استفاده می‌شوند.
        </p>
        <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save" class="ap-btn-primary !py-2.5">
            <x-admin-panel::icon name="check" class="size-4" />
            ذخیرهٔ تغییرات
        </button>
    </div>
</div>
