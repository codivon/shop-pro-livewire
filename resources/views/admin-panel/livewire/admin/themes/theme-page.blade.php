{{-- صفحهٔ اختصاصی قالب فعال (فاز ۶) — فرم آیتم‌های نامحدود.
     تعریف صفحه/فیلدها از کاتالوگ قالب (AdminPages.php) می‌آید و
     کامپوننت ThemePageSettings همهٔ منطق افزودن/حذف/جابه‌جایی/ذخیره
     را مدیریت می‌کند. مقادیر در option «theme_page_{key}» ذخیره می‌شود.

     فاز ۱۰ — انواع فیلد جدید:
       • product      — چندکالا با محصول‌پیکر جستجودار (شناسه/عنوان) + حذف چیپ
       • product_one  — تک‌کالا با همان جستجو (فقط یک کالا)
       • icon         — انتخابگر آیکون مختص قالب (مودال اسپرایت، مثل صفحهٔ منوها)
       • image        — انتخابگر رسانه‌های سایت (مثل «آیکون سایت» تنظیمات) --}}
@php
    /* فاز ۱۰ — آیکون‌های اسپرایت قالب فعال (برای مودال انتخابگر آیکون) */
    $nxIcons = (array) config('front.adminIcons.icons', []);
    $nxIconList = collect($nxIcons)->map(fn ($ic, $name) => [
        'name'  => (string) $name,
        'title' => (string) ($ic['title'] ?? $name),
    ])->values()->all();
@endphp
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
                @php
                    /* فاز ۱۲ — صفحات جفت‌شده (add_batch=2 مثل NX-30): عنوان کارت هر آیتم = «نبرد X — طرف Y»
                       + نام نبرد (از طرف ۱ همان جفت) هم کنارش می‌آید */
                    $nxBatch = max(1, (int) ($pageDef['add_batch'] ?? 1));
                    if ($nxBatch > 1) {
                        $nxBattleNo = intdiv($i, $nxBatch) + 1;
                        $nxSideNo = ($i % $nxBatch) + 1;
                        $nxFa = static fn ($n) => strtr((string) $n, ['0'=>'۰','1'=>'۱','2'=>'۲','3'=>'۳','4'=>'۴','5'=>'۵','6'=>'۶','7'=>'۷','8'=>'۸','9'=>'۹']);
                        $nxEntryTitle = 'نبرد ' . $nxFa($nxBattleNo) . ' — طرف ' . $nxFa($nxSideNo);
                        if ($nxSideNo === 1 && trim((string) ($entry['battle_name'] ?? '')) !== '') {
                            $nxEntryTitle .= ' • ' . trim((string) $entry['battle_name']);
                        }
                    } else {
                        $nxEntryTitle = $pageDef['entries']['label'] . ' ' . ($i + 1);
                    }
                @endphp
                <div class="ap-card p-4" wire:key="entry-{{ $i }}">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <span class="flex items-center gap-2 text-[12.5px] font-bold">
                            <input type="checkbox" wire:model.live="selected" value="{{ $i }}"
                                   class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4"
                                   aria-label="انتخاب {{ $nxEntryTitle }} برای حذف گروهی">
                            <span class="flex size-7 items-center justify-center rounded-lg bg-surface-2 text-[11px] text-ink-3 dark:bg-night-3 dark:text-night-ink-2 fa-digits">{{ $i + 1 }}</span>
                            {{ $nxEntryTitle }}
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
                                $fPath = 'entries.'.$i.'.'.$fKey;
                                $fId = 'tpf-'.$i.'-'.$fKey;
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
                                @elseif ($field['type'] === 'image')
                                    {{-- فاز ۱۰ — انتخابگر رسانه‌های سایت (همان تجربهٔ «آیکون سایت» تنظیمات) --}}
                                    <x-admin-panel::media-picker wireModel="{{ $fPath }}" :value="$entry[$fKey] ?? ''" height="h-36" />
                                @elseif ($field['type'] === 'icon')
                                    {{-- فاز ۱۰ — انتخابگر آیکون مختص قالب: فیلد + پیش‌نمایش + دکمهٔ مودال --}}
                                    <div class="flex items-center gap-2">
                                        <span class="flex size-10 shrink-0 items-center justify-center rounded-xl border border-line bg-surface-2 dark:border-night-line dark:bg-night-3" aria-hidden="true">
                                            @if (($entry[$fKey] ?? '') !== '' && isset($nxIcons[$entry[$fKey]]))
                                                <svg width="20" height="20"><use id="tpf-prev-{{ $i }}-{{ $fKey }}" href="#i-{{ $entry[$fKey] }}"></use></svg>
                                            @else
                                                <x-admin-panel::icon name="shapes" class="size-4 text-ink-3 dark:text-night-ink-2" />
                                            @endif
                                        </span>
                                        <input id="{{ $fId }}" type="text" wire:model="entries.{{ $i }}.{{ $fKey }}"
                                               placeholder="{{ $field['placeholder'] ?: 'نام آیکون قالب' }}"
                                               class="ap-input flex-1 font-mono" dir="ltr">
                                        <button type="button" x-data
                                                x-on:click="$dispatch('open-nx-icon-picker', { target: '{{ $fId }}' })"
                                                class="ap-btn-outline inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3! text-xs font-bold"
                                                aria-haspopup="dialog" aria-label="انتخاب آیکون">
                                            <x-admin-panel::icon name="shapes" class="size-4" />
                                            انتخاب
                                        </button>
                                    </div>
                                @elseif (in_array($field['type'], ['product', 'product_one'], true))
                                    {{-- فاز ۱۰ — محصول‌پیکر جستجودار (شناسه/عنوان) + چیپ‌های قابل حذف --}}
                                    <div class="rounded-xl border border-line bg-surface-2 p-2.5 dark:border-night-line dark:bg-night-3">
                                        @php $fProds = $prodMeta[$fPath] ?? []; @endphp
                                        @if (count($fProds))
                                            <div class="mb-2 flex flex-wrap gap-2">
                                                @foreach ($fProds as $fp)
                                                    <span class="inline-flex max-w-full items-center gap-2 rounded-lg border border-line bg-surface px-2 py-1.5 text-[11.5px] font-semibold dark:border-night-line dark:bg-night-2" wire:key="prod-{{ $i }}-{{ $fKey }}-{{ $fp['id'] }}">
                                                        @if (($fp['image'] ?? '') !== '')
                                                            <img src="{{ $fp['image'] }}" alt="" width="28" height="28" class="size-7 rounded-md object-cover" loading="lazy">
                                                        @endif
                                                        <span class="min-w-0 max-w-[220px] truncate">{{ $fp['title'] }}</span>
                                                        <span class="shrink-0 font-mono text-[10px] text-ink-3 dark:text-night-ink-2 fa-digits">#{{ $fp['id'] }}</span>
                                                        <button type="button" wire:click="removeProd('{{ $fPath }}', '{{ $fp['id'] }}')"
                                                                class="rounded-md p-0.5 text-red-500 transition-colors hover:bg-red-50 dark:hover:bg-red-500/10"
                                                                title="حذف کالا" aria-label="حذف کالای {{ $fp['title'] }}">
                                                            <x-admin-panel::icon name="x" class="size-3.5" />
                                                        </button>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <p class="mb-2 text-[11px] font-semibold text-ink-3 dark:text-night-ink-2">کالایی انتخاب نشده است.</p>
                                        @endif
                                        <button type="button" wire:click="openProdPicker('{{ $fPath }}', '{{ $field['type'] === 'product' ? 'multi' : 'single' }}')"
                                                class="ap-btn-ghost w-full !border-dashed !py-2 text-[11.5px]">
                                            <x-admin-panel::icon name="search" class="size-3.5" />
                                            جستجو و افزودن کالا (شناسه یا عنوان)
                                        </button>
                                    </div>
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

    {{-- افزودن آیتم جدید — فاز ۱۲: صفحات جفت‌شده با هر کلیک یک نبرد کامل (طرف ۱ + طرف ۲) می‌سازند --}}
    @php
        $nxBatch = max(1, (int) ($pageDef['add_batch'] ?? 1));
        $nxAddLabel = $nxBatch > 1
            ? 'افزودن نبرد جدید (طرف ۱ و طرف ۲ با هم ساخته می‌شوند)'
            : 'افزودن ' . $pageDef['entries']['label'] . ' جدید';
    @endphp
    <button type="button" wire:click="addEntry" class="ap-btn-ghost w-full !border-dashed">
        <x-admin-panel::icon name="plus" class="size-4" />
        {{ $nxAddLabel }}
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

{{-- ═══════════ فاز ۱۰ — مودال محصول‌پیکر جستجودار (یک‌بار در هر صفحه) ═══════════ --}}
{{-- فاز ۱۱ — سقف ارتفاع/ایندکس با استایل درون‌خطی هم تضمین می‌شود تا حتی اگر
     کلاس‌های دلخواه تیلویند در بیلد پنل نبودند، مودال هرگز از صفحه نزند بیرون --}}
@if ($prodPickerOpen)
@php
    /* فاز ۱۱ — شناسه‌های کالاهای همین فیلد تا دکمهٔ «انتخاب شده» نشان داده شود */
    $ppSelectedIds = collect($prodMeta[$prodPickerPath] ?? [])
        ->pluck('id')->map(fn ($v) => (int) $v)->all();
@endphp
<div class="fixed inset-0 flex items-center justify-center p-4 sm:p-6" style="z-index:300" role="dialog" aria-modal="true" aria-label="جستجو و افزودن کالا">
    <div class="absolute inset-0 bg-slate-950/55 backdrop-blur-sm" wire:click="closeProdPicker" aria-hidden="true"></div>

    <div class="relative flex w-full max-w-xl flex-col overflow-hidden rounded-2xl border border-line bg-surface shadow-pop dark:border-night-line dark:bg-night-2"
         style="max-height:min(86vh,780px)"
         wire:key="prod-picker-modal">
        {{-- سربرگ مودال --}}
        <div class="flex items-center justify-between gap-3 border-b border-line px-4 py-3 dark:border-night-line">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                    <x-admin-panel::icon name="search" class="size-4.5" />
                </span>
                <div>
                    <h3 class="text-sm font-bold">جستجو و افزودن کالا</h3>
                    <p class="text-[11px] text-ink-3 dark:text-night-ink-2">
                        {{ $prodPickerMode === 'multi' ? 'چند کالا می‌توانید اضافه کنید — با ضربدر چیپ‌ها حذف می‌شوند' : 'فقط یک کالا انتخاب می‌شود — با انتخاب، مودال بسته می‌شود' }}
                    </p>
                </div>
            </div>
            <button type="button" wire:click="closeProdPicker" class="ap-btn-ghost !p-2" title="بستن">
                <x-admin-panel::icon name="x" class="size-4.5" />
            </button>
        </div>

        {{-- جستجو --}}
        <div class="border-b border-line px-4 py-3 dark:border-night-line">
            <div class="relative">
                <x-admin-panel::icon name="search" class="pointer-events-none absolute end-3 top-1/2 size-4 -translate-y-1/2 text-ink-3" />
                <input type="text" wire:model.live.debounce.300ms="prodPickerQuery"
                       wire:keydown.enter.prevent
                       class="ap-input min-h-10 pe-10! text-[13px]" placeholder="شناسهٔ کالا یا بخشی از عنوان…"
                       aria-label="جستجوی کالا">
            </div>
        </div>

        {{-- نتایج --}}
        <div class="min-h-0 flex-1 overflow-y-auto p-3">
            @if (count($prodPickerResults))
                <div class="space-y-2">
                    @foreach ($prodPickerResults as $pr)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-line bg-surface px-3 py-2 dark:border-night-line dark:bg-night-1"
                             wire:key="prod-res-{{ $pr['id'] }}">
                            <div class="flex min-w-0 items-center gap-3">
                                @if (($pr['image'] ?? '') !== '')
                                    <img src="{{ $pr['image'] }}" alt="" width="40" height="40" class="size-10 shrink-0 rounded-lg object-cover" loading="lazy">
                                @else
                                    <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-surface-3 text-ink-3 dark:bg-night-3">
                                        <x-admin-panel::icon name="box" class="size-4.5" />
                                    </span>
                                @endif
                                <div class="min-w-0">
                                    <p class="truncate text-[12.5px] font-bold">{{ $pr['title'] }}</p>
                                    <p class="font-mono text-[10.5px] text-ink-3 dark:text-night-ink-2 fa-digits">شناسه: {{ $pr['id'] }}</p>
                                </div>
                            </div>
                            @if (in_array((int) $pr['id'], $ppSelectedIds, true))
                                {{-- فاز ۱۱ — کالای انتخاب‌شدهٔ همین فیلد: دکمهٔ حالت‌دار غیرفعال --}}
                                <button type="button" disabled aria-disabled="true" title="این کالا برای این فیلد انتخاب شده است"
                                        class="inline-flex shrink-0 cursor-default items-center gap-1.5 rounded-xl border border-brand-200 bg-brand-50 px-3! py-2! text-[11.5px] font-bold text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/10 dark:text-brand-300">
                                    <x-admin-panel::icon name="check" class="size-3.5" />
                                    انتخاب شده
                                </button>
                            @else
                                <button type="button" wire:click="pickProduct({{ $pr['id'] }})"
                                        class="ap-btn-primary inline-flex shrink-0 items-center gap-1.5 rounded-xl px-3! py-2! text-[11.5px]">
                                    <x-admin-panel::icon name="plus" class="size-3.5" />
                                    افزودن
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center gap-2 py-10 text-center">
                    <x-admin-panel::icon name="search-x" class="size-8 text-ink-3 dark:text-night-ink-2" />
                    <p class="text-[12px] font-bold">کالایی پیدا نشد</p>
                    <p class="max-w-xs text-[11px] text-ink-3 dark:text-night-ink-2">
                        @if (trim($prodPickerQuery) !== '')
                            عبارت «{{ $prodPickerQuery }}» نتیجه‌ای نداشت — با شناسهٔ عددی یا بخشی از عنوان دوباره جستجو کنید.
                        @else
                            چیزی بنویسید تا کالاهای فروشگاه با شناسه و عنوان جستجو شوند.
                        @endif
                    </p>
                </div>
            @endif
        </div>

        {{-- فوتر مودال --}}
        <div class="flex items-center justify-between gap-3 border-t border-line px-4 py-2.5 dark:border-night-line">
            <span class="text-[11px] font-semibold text-ink-3 dark:text-night-ink-2">
                {{ count($prodPickerResults) }} نتیجه
            </span>
            <button type="button" wire:click="closeProdPicker" class="ap-btn-ghost rounded-xl px-3! py-2! text-[11.5px]">
                اتمام
            </button>
        </div>
    </div>
</div>
@endif

@if (count($nxIconList))
    {{-- ═══════════ فاز ۱۰ — مودال انتخابگر آیکون قالب (یک‌بار در هر صفحه) ═══════════ --}}
    {{-- اسپرایت آیکون‌های فرانت — یک‌بار رندر تا <use> در مودال و پیش‌نمایش فیلدها کار کند --}}
    <svg style="display:none" aria-hidden="true" focusable="false">
        @foreach ($nxIcons as $nxIconName => $nxIconDef)
            {!! $nxIconDef['sym'] !!}
        @endforeach
    </svg>

    <div x-data="nxIconPicker" x-cloak
         x-on:open-nx-icon-picker.window="openWith($event.detail.target)"
         x-on:keydown.escape.window="if (open) { $event.stopImmediatePropagation(); open = false }"
         aria-hidden="true">
        <div x-show="open" x-transition.opacity class="fixed inset-0 z-[310] bg-black/50 backdrop-blur-sm"
             style="position:fixed;inset:0;z-index:310"
             x-on:click="open = false" aria-hidden="true"></div>

        <div x-show="open" x-transition.scale.origin.center
             class="fixed inset-4 z-[311] mx-auto flex max-h-[92vh] w-auto max-w-3xl flex-col overflow-hidden rounded-3xl border border-line bg-surface shadow-2xl sm:inset-x-auto sm:left-1/2 sm:w-[min(44rem,calc(100vw-2rem))] sm:-translate-x-1/2 dark:border-night-line dark:bg-night-1"
             style="z-index:311"
             role="dialog" aria-modal="true" aria-label="انتخاب آیکون قالب">

            {{-- سربرگ --}}
            <header class="shrink-0 border-b border-line bg-surface-2/60 px-4 py-3 dark:border-night-line dark:bg-night-2/60">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-extrabold">
                        <x-admin-panel::icon name="shapes" class="size-4.5 text-brand-600 dark:text-brand-400" />
                        انتخاب آیکون قالب
                    </h3>
                    <button type="button" x-on:click="open = false"
                            class="min-h-11 rounded-xl p-1.5 text-ink-3 transition-colors hover:bg-surface-3 hover:text-red-500 dark:text-night-ink-2 dark:hover:bg-night-3"
                            aria-label="بستن">
                        <x-admin-panel::icon name="x" class="size-4.5" />
                    </button>
                </div>

                <div class="mt-3">
                    <div class="relative">
                        <x-admin-panel::icon name="search" class="pointer-events-none absolute end-3 top-1/2 size-4 -translate-y-1/2 text-ink-3" />
                        <input type="text" x-model="q" x-ref="q" autocomplete="off"
                               class="ap-input min-h-10 pe-10! py-2! text-[13px]" placeholder="جستجوی آیکون… (نام یا عنوان فارسی)">
                    </div>
                    <p class="mt-2 text-[10.5px] text-ink-3 dark:text-night-ink-2">
                        این آیکون‌ها همان اسپرایت قالب فعال هستند و دقیقاً همین شکل در فرانت رندر می‌شوند.
                    </p>
                </div>
            </header>

            {{-- شبکهٔ آیکون‌ها --}}
            <div class="min-h-0 flex-1 overflow-y-auto p-4">
                <div class="grid grid-cols-6 gap-2 sm:grid-cols-8 md:grid-cols-10">
                    <template x-for="icon in filtered" :key="icon.name">
                        <button type="button" x-on:click="pick(icon)"
                                class="group flex min-h-16 cursor-pointer flex-col items-center justify-center gap-1.5 rounded-xl border border-line bg-surface p-1.5 transition-all hover:border-brand-400 hover:bg-brand-50/50 dark:border-night-line dark:bg-night-2 dark:hover:border-brand-500/50 dark:hover:bg-brand-500/10"
                                x-bind:title="icon.title">
                            <span class="text-ink-2 group-hover:text-brand-600 dark:text-night-ink dark:group-hover:text-brand-300">
                                <svg width="22" height="22"><use x-bind:href="'#i-' + icon.name"></use></svg>
                            </span>
                            <span class="w-full truncate text-center font-mono text-[8px] leading-3 text-ink-3 dark:text-night-ink-2" x-text="icon.name"></span>
                        </button>
                    </template>
                </div>

                <div class="py-6 text-center text-[12px] font-semibold text-ink-3 dark:text-night-ink-2" x-show="filtered.length === 0">
                    <x-admin-panel::icon name="search-x" class="mx-auto mb-2 size-8 text-ink-3" />
                    آیکونی با این نام پیدا نشد
                </div>
            </div>

            <footer class="shrink-0 border-t border-line px-4 py-2 text-[11px] font-semibold text-ink-3 dark:border-night-line dark:text-night-ink-2">
                <span class="fa-digits" x-text="filtered.length"></span> آیکون — کلیک روی هر آیکون = انتخاب و نوشتن در فیلد
            </footer>
        </div>
    </div>

    @once
        <script>
            /* انتخابگر آیکون قالب — همان تجربهٔ صفحهٔ منوها؛ مقدار = نام اسپرایت قالب */
            document.addEventListener('alpine:init', () => {
                Alpine.data('nxIconPicker', () => ({
                    open: false,
                    target: '',
                    q: '',
                    icons: @json($nxIconList),
                    get filtered() {
                        const q = String(this.q || '').trim().toLowerCase();
                        if (!q) return this.icons;
                        return this.icons.filter((i) => i.name.includes(q) || (i.title || '').toLowerCase().includes(q));
                    },
                    openWith(target) {
                        this.target = String(target || '');
                        this.q = '';
                        this.open = true;
                        this.$nextTick(() => { this.$refs.q && this.$refs.q.focus(); });
                    },
                    pick(icon) {
                        const input = this.target ? document.getElementById(this.target) : null;
                        if (input) {
                            input.value = icon.name;
                            input.dispatchEvent(new Event('input', { bubbles: true }));
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                            input.focus();
                        }
                        /* پیش‌نمایش کنار فیلد هم همان لحظه عوض شود */
                        const prev = this.target ? document.getElementById('tpf-prev-' + this.target) : null;
                        if (prev) prev.setAttribute('href', '#i-' + icon.name);
                        this.open = false;
                    },
                }));
            });
        </script>
    @endonce
@endif
</div>
