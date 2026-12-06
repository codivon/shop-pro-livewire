{{-- ============================================================
    VitrinTheme — سازندهٔ داینامیک «نوار بالای هدر (Hstrip)» (فاز ۲۳۷)
    ------------------------------------------------------------
    به‌جای فیلدهای ثابت، ردیف‌های دلخواه با عنوان + آیکون + لینک + سمت:
      • دکمهٔ «افزودن مورد» → ردیف تازه (wire:click="addItem")
      • آیکون هر ردیف → مودال پیکر آیکون (اسپرایت تم با پیش‌نمایش SVG
        درون‌خطی + ورودی مقدار خام مثل منوها: lucide:/material-icons:/fa:)
      • جابه‌جایی بالا/پایین + حذف + ذخیرهٔ مستقل (Livewire)
    طراحی مطابق کارت‌های دیگر پنل (ap-card / گرید فیلدهای settings).
    ============================================================ --}}
@php
    /* پیش‌نمایش آیکون در پنل: اسپرایت تم (#i-*) در ادمین لود نمی‌شود، پس
       همان SVG درون‌خطی پیکر رندر می‌شود؛ بقیهٔ فرمت‌ها (lucide/material/fa)
       با همان موتور منوها رندر می‌شوند. */
    $vitIconHtml = function (?string $value, string $cls = 'size-4') {
        $val = trim((string) $value);
        if ($val === '') {
            return '';
        }
        if (str_starts_with($val, '#i-')) {
            $name = substr($val, 3);
            $set = \Themes\VitrinTheme\src\Livewire\Admin\HstripSettings::iconSet();
            if (isset($set[$name])) {
                return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . e($cls) . '">' . $set[$name]['path'] . '</svg>';
            }
            return '';
        }
        try {
            return vitrin_menu_icon_html($val, $cls);
        } catch (\Throwable $e) {
            return '';
        }
    };
@endphp
<div id="vitrin-hstrip" class="ap-card overflow-hidden p-0">
    {{-- ===== سربرگ کارت ===== --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-4 sm:px-6">
        <div class="flex items-center gap-3">
            <span class="flex size-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-rose-500 to-rose-700 text-white shadow-md">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true">
                    <rect width="18" height="10" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M8 21h8"/><path d="M12 13v8"/>
                </svg>
            </span>
            <div>
                <h2 class="text-[15px] font-bold">نوار بالای هدر (Hstrip)</h2>
                <p class="mt-0.5 text-[11px] text-ink-3 dark:text-night-ink-2">ردیف‌های دلخواه با عنوان، آیکون و لینک — سمت راست یا چپ نوار</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-[11px] font-bold text-ink-2 dark:text-night-ink-2">
            {{ $savedLabel }}
        </span>
    </div>

    <div class="border-t px-4 py-4 sm:px-6">
        <p class="mb-3 text-[11px] font-bold text-ink-3 dark:text-night-ink-2">
            موارد نوار — ترتیب نمایش از بالا به پایین هر سمت است؛ آیکون خالی یعنی بدون آیکون.
        </p>

        <div class="flex flex-col gap-3">
            @forelse($items as $i => $item)
                <div class="rounded-2xl border bg-white p-3 dark:bg-night-card" wire:key="hstrip-row-{{ $i }}">
                    <div class="grid grid-cols-12 items-end gap-2">
                        {{-- آیکون + پیکر --}}
                        <div class="col-span-6 sm:col-span-3 md:col-span-2">
                            <label class="mb-1 block text-[10.5px] font-bold text-ink-3 dark:text-night-ink-2">آیکون</label>
                            <button type="button" class="flex h-10 w-full items-center gap-2 rounded-xl border px-2 text-ink-2 dark:text-night-ink-2 hover:border-rose-400"
                                    wire:click="openPicker({{ $i }})" title="انتخاب آیکون">
                                <span class="grid size-7 shrink-0 place-items-center rounded-lg bg-ink-1/5 dark:bg-white/10">
                                    {!! $vitIconHtml($item['icon'] ?? '', 'size-4') ?: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4" style="opacity:.35"><path d="M12 5v14M5 12h14"/></svg>' !!}
                                </span>
                                <span class="truncate text-[10.5px] font-bold" dir="auto">{{ ($item['icon'] ?? '') ?: 'بدون آیکون' }}</span>
                            </button>
                        </div>

                        {{-- عنوان --}}
                        <div class="col-span-6 sm:col-span-4 md:col-span-3">
                            <label class="mb-1 block text-[10.5px] font-bold text-ink-3 dark:text-night-ink-2">عنوان</label>
                            <input type="text" class="h-10 w-full rounded-xl border px-3 text-[12.5px] font-bold outline-none focus:border-rose-400"
                                   wire:model.live.debounce.300ms="items.{{ $i }}.title" placeholder="مثلاً: پیگیری سفارش">
                        </div>

                        {{-- لینک --}}
                        <div class="col-span-12 sm:col-span-5 md:col-span-5">
                            <label class="mb-1 block text-[10.5px] font-bold text-ink-3 dark:text-night-ink-2">لینک</label>
                            <input type="text" class="h-10 w-full rounded-xl border px-3 text-[12px] outline-none focus:border-rose-400" dir="ltr"
                                   wire:model.live.debounce.300ms="items.{{ $i }}.url" placeholder="/profile/orders یا tel:02112345678">
                        </div>

                        {{-- سمت --}}
                        <div class="col-span-6 sm:col-span-3 md:col-span-2">
                            <label class="mb-1 block text-[10.5px] font-bold text-ink-3 dark:text-night-ink-2">سمت نوار</label>
                            <select class="h-10 w-full rounded-xl border px-2 text-[12px] font-bold outline-none focus:border-rose-400"
                                    wire:model.live="items.{{ $i }}.side">
                                <option value="start" @if(($item['side'] ?? 'start') === 'start') selected @endif>سمت راست</option>
                                <option value="end" @if(($item['side'] ?? 'start') === 'end') selected @endif>سمت چپ</option>
                            </select>
                        </div>
                    </div>

                    {{-- ابزار ردیف --}}
                    <div class="mt-2 flex items-center gap-1.5">
                        <button type="button" class="grid size-8 place-items-center rounded-lg border text-ink-3 hover:text-rose-500 disabled:opacity-30"
                                wire:click="moveItem({{ $i }}, 'up')" @if($i === 0) disabled @endif title="بالا">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4"><path d="m18 15-6-6-6 6"/></svg>
                        </button>
                        <button type="button" class="grid size-8 place-items-center rounded-lg border text-ink-3 hover:text-rose-500 disabled:opacity-30"
                                wire:click="moveItem({{ $i }}, 'down')" @if($i === count($items) - 1) disabled @endif title="پایین">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <span class="mr-auto"></span>
                        <button type="button" class="flex h-8 items-center gap-1.5 rounded-lg border border-red-200 px-2.5 text-[11px] font-bold text-red-500 hover:bg-red-50 dark:border-red-500/30 dark:hover:bg-red-500/10"
                                wire:click="removeItem({{ $i }})" wire:confirm="این مورد حذف شود؟">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-3.5"><path d="M3 6h18"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            حذف
                        </button>
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border border-dashed p-6 text-center text-[12px] font-bold text-ink-3">
                    هنوز موردی ثبت نشده — فوترِ خالی یعنی «پیش‌فرض هوشمند قالب».
                </div>
            @endforelse
        </div>

        {{-- افزودن مورد — فاز ۲۵۶: دکمهٔ «ذخیرهٔ نوار» حذف شد؛ ذخیرهٔ نوار از
             دکمهٔ «ذخیره تغییرات» فرم والد انجام می‌شود (هم‌زمان با بقیهٔ بخش‌ها). --}}
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" class="inline-flex h-10 items-center gap-2 rounded-xl border border-dashed px-4 text-[12px] font-bold text-ink-2 hover:border-rose-400 hover:text-rose-500"
                    wire:click="addItem">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4"><path d="M12 5v14M5 12h14"/></svg>
                افزودن مورد
            </button>
            <span class="grow"></span>
            <span class="text-[11px] font-bold text-ink-3 dark:text-night-ink-2">ذخیره با «ذخیره تغییرات» پایین صفحه</span>
        </div>
    </div>

    {{-- ===== مودال پیکر آیکون ===== --}}
    @if($pickerFor !== null)
        <div class="fixed inset-0 z-[70] flex items-center justify-center bg-black/55 p-4" wire:click="closePicker">
            <div class="flex max-h-[85vh] w-full max-w-[560px] flex-col overflow-hidden rounded-3xl bg-white shadow-2xl dark:bg-night-card"
                 wire:click.stop>
                <div class="flex items-center justify-between border-b px-5 py-4">
                    <h3 class="text-[14px] font-bold">انتخاب آیکون — ردیف {{ $pickerFor + 1 }}</h3>
                    <button type="button" class="grid size-9 place-items-center rounded-xl border text-ink-3 hover:text-rose-500" wire:click="closePicker" aria-label="بستن">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="size-4"><path d="M18 6 6 18M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="border-b px-5 py-3">
                    <input type="text" class="h-10 w-full rounded-xl border px-3 text-[12.5px] outline-none focus:border-rose-400"
                           placeholder="جستجو بین آیکون‌ها (فارسی یا نام لاتین)…" wire:model.live.debounce.300ms="pickerSearch">
                </div>

                <div class="grid max-h-[46vh] grid-cols-4 gap-2 overflow-y-auto p-5 sm:grid-cols-6">
                    @foreach($icons as $name => $set)
                        <button type="button" class="flex flex-col items-center gap-1.5 rounded-xl border p-2 hover:border-rose-400 hover:bg-rose-50 dark:hover:bg-white/5"
                                wire:click="pickSpriteIcon('{{ $name }}')" title="{{ $name }}" wire:key="icon-{{ $name }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-6 text-ink-2 dark:text-night-ink-2">
                                {!! $set['path'] !!}
                            </svg>
                            <span class="w-full truncate text-center text-[9.5px] font-bold text-ink-3">{{ $set['label'] }}</span>
                        </button>
                    @endforeach
                    @if(count($icons) === 0)
                        <p class="col-span-full py-6 text-center text-[12px] font-bold text-ink-3">آیکونی با این جستجو پیدا نشد.</p>
                    @endif
                </div>

                {{-- مقدار خام مثل صفحهٔ منوها --}}
                <div class="border-t px-5 py-4" x-data="{ raw: @js((string) ($items[$pickerFor]['icon'] ?? '')) }">
                    <label class="mb-1 block text-[11px] font-bold text-ink-3 dark:text-night-ink-2">
                        مقدار خام آیکون (مثل منوها): <code class="font-mono text-[10px]" dir="ltr">lucide:cart</code> ، <code class="font-mono text-[10px]" dir="ltr">material-icons:home</code> ، <code class="font-mono text-[10px]" dir="ltr">fa:star</code>
                    </label>
                    <div class="flex gap-2">
                        <input type="text" x-ref="rawIcon" x-model="raw" dir="ltr"
                               class="h-10 grow rounded-xl border px-3 font-mono text-[12px] outline-none focus:border-rose-400" placeholder="lucide:cart یا #i-cart">
                        <button type="button" class="inline-flex h-10 items-center rounded-xl px-4 text-[12px] font-bold text-white"
                                style="background: var(--ap-accent, #e62e4d)"
                                x-on:click="$wire.applyRawIcon(raw); raw = ''">
                            ثبت
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@script
<script>
    /* ============================================================
       فاز ۲۵۶ — دکمهٔ «ذخیرهٔ نوار» حذف شد؛ ذخیرهٔ نوار از دکمهٔ
       «ذخیره تغییرات» فرم والد انجام می‌شود:
       «سابر» این بخش در window.__vitSectionSavers ثبت می‌شود و
       رهگیریِ submit والد (با گارد window.__vitThemeSubmitBound —
       اولین ویویی که لود می‌شود آن را ثبت می‌کند) اول همهٔ سابرها را
       بی‌صدا اجرا می‌کند و بعد اکشن save والد.
       مقادیر ردیف‌ها wire:model.live هستند؛ پس وضعیتِ سرور همیشه
       تازه است و saveItems همان لحظه مقدارهای نهایی را می‌خواند.
       ============================================================ */
    window.__vitSectionSavers = window.__vitSectionSavers || [];
    window.__vitSectionSavers.push(async () => {
        await $wire.call('saveItems', true);
    });

    if (!window.__vitThemeSubmitBound) {
        window.__vitThemeSubmitBound = true;

        document.addEventListener('submit', (e) => {
            const vitForm = e.target;
            if (!vitForm || !vitForm.querySelector || !vitForm.querySelector('#vitrin-appearance, #vitrin-hstrip')) return;

            // re-dispatch داخلی (فقط وقتی window.Livewire در دسترس نیست): بگذار مسیر عادی ادامه یابد
            if (window.__vitInternalSubmit === true) {
                window.__vitInternalSubmit = false;
                return;
            }

            e.preventDefault();
            e.stopPropagation();

            const vitRun = async () => {
                const vitSubmitBtn = vitForm.querySelector('button[type="submit"]');

                const vitParentRoot = vitForm.closest('[wire\\:id]');
                const vitParentWire = (vitParentRoot && window.Livewire) ? window.Livewire.find(vitParentRoot.getAttribute('wire:id')) : null;

                if (vitSubmitBtn) { vitSubmitBtn.disabled = true; vitSubmitBtn.style.opacity = '0.7'; }

                // ۱) ذخیرهٔ بی‌صدای همهٔ بخش‌های اختصاصی قالب (پوسته + نوار Hstrip)
                const vitSavers = window.__vitSectionSavers || [];
                for (const vitSaver of vitSavers) {
                    try { await vitSaver(); } catch (vitErr) { console.error('vitrin-theme: section save failed', vitErr); }
                }

                // ۲) ذخیرهٔ تنظیمات قالب (اکشن والد — toast و لودینگِ خودش را دارد)
                try {
                    if (vitParentWire) {
                        await vitParentWire.call('save');
                    } else {
                        window.__vitInternalSubmit = true;
                        vitForm.dispatchEvent(new window.Event('submit', { bubbles: true, cancelable: true }));
                    }
                } finally {
                    window.__vitInternalSubmit = false;
                    if (vitSubmitBtn) { vitSubmitBtn.disabled = false; vitSubmitBtn.style.opacity = '1'; }
                }
            };

            vitRun();
        }, true);
    }
</script>
@endscript
