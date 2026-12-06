{{-- تنظیمات قالب — پورت back/themes/settings.blade.php — بازطراحی مدرن --}}
{{-- فیلدها بر اساس «linebreak» (سربرگ بخش قدیمی) به کارت‌های مستقل بخش‌بندی می‌شوند --}}
@php
    $errors = $errors ?? (new \Illuminate\Support\ViewErrorBag())->put('default', new \Illuminate\Support\MessageBag());

    // بخش‌بندی: هر linebreak = آغاز بخش جدید؛ فیلدهای قبل از اولین linebreak = بخش «عمومی»
    $sections = [];
    $currentTitle = 'تنظیمات عمومی';
    $currentFields = [];

    foreach ($this->settingsFields() as $setting) {
        if (($setting['input-type'] ?? '') === 'linebreak') {
            if (! empty($currentFields)) {
                $sections[] = ['title' => $currentTitle, 'html' => null, 'fields' => $currentFields];
            }
            $currentTitle = trim(strip_tags($setting['title'] ?? '')) ?: 'تنظیمات';
            $currentHtml = $setting['html'] ?? null;
            $currentFields = [];
            // عنوان بخش با html سفارشی قدیمی هم پشتیبانی می‌شود
            $sections[] = ['title' => $currentTitle, 'html' => $currentHtml, 'fields' => null, 'header_only' => true];
            continue;
        }
        $currentFields[] = $setting;
    }
    if (! empty($currentFields)) {
        $sections[] = ['title' => $currentTitle, 'html' => null, 'fields' => $currentFields];
    }

    // ادغام header_only با بخش بعدی (سربرگ سفارشی + فیلدهایش در یک کارت)
    $final = [];
    $count = count($sections);
    for ($i = 0; $i < $count; $i++) {
        $sec = $sections[$i];
        if (! empty($sec['header_only']) && isset($sections[$i + 1]) && empty($sections[$i + 1]['header_only'])) {
            $next = $sections[$i + 1];
            $final[] = [
                'title'  => $sec['html'] ? null : $sec['title'],
                'html'   => $sec['html'],
                'fields' => $next['fields'],
            ];
            $i++;
        } elseif (empty($sec['header_only'])) {
            $final[] = $sec;
        }
    }

    // فاز ۲۲۲ — آیا کارت اختصاصی قالب (input-type=custom) در تنظیمات هست؟
    // دکمهٔ «بازگشت به پیش‌فرض» فقط برای قالب‌هایی که کارت پوسته دارند نمایش داده می‌شود
    // (کارت از طریق رویداد theme-appearance-reset به آن گوش می‌دهد)
    $hasAppearanceCard = false;
    foreach ($final as $sec) {
        foreach (($sec['fields'] ?? []) as $field) {
            if (($field['input-type'] ?? '') === 'custom') {
                $hasAppearanceCard = true;
                break 2;
            }
        }
    }

    $sectionIcons = ['sliders-horizontal', 'palette', 'layout-panel-top', 'shopping-bag', 'newspaper', 'phone', 'share-2', 'settings'];
@endphp
<div class="mx-auto max-w-6xl space-y-5">

    {{-- سربرگ --}}
    <div class="relative overflow-hidden rounded-3xl bg-linear-to-bl from-brand-700 via-brand-600 to-brand-500 p-5 text-white shadow-lg shadow-brand-600/20 sm:p-6">
        <span class="pointer-events-none absolute -top-10 -left-10 size-44 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></span>
        <span class="pointer-events-none absolute -bottom-14 left-1/3 size-52 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></span>

        <div class="relative flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <a href="{{ route('np.themes.index') }}"
                   class="flex size-11 items-center justify-center rounded-2xl bg-white/15 shadow-inner backdrop-blur transition-transform hover:scale-105"
                   title="بازگشت به لیست قالب‌ها" aria-label="بازگشت به لیست قالب‌ها">
                    <x-admin-panel::icon name="arrow-right" class="size-5" />
                </a>
                <span class="flex size-13 items-center justify-center rounded-2xl bg-white/15 shadow-inner backdrop-blur">
                    <x-admin-panel::icon name="settings-2" class="size-7" />
                </span>
                <div>
                    <h1 class="text-lg font-bold sm:text-xl">تنظیمات قالب</h1>
                    <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-white/85">
                        <span>قالب فعال:</span>
                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold">{{ config('general.current_theme') }}</span>
                        <span class="rounded-full bg-white/15 px-2 py-0.5 text-[10px] font-bold">
                            <span class="fa-digits">{{ number_format(count($this->settingsFields())) }}</span> فیلد
                        </span>
                    </p>
                </div>
            </div>
            <p class="hidden text-[11px] leading-6 text-white/80 sm:block sm:max-w-64">
                تغییرات پس از ذخیره، مستقیماً روی فروشگاه اعمال می‌شود.
            </p>
        </div>
    </div>

    {{-- ================= فاز ۲۵۵ — انتخاب زمینهٔ تنظیمات (مشترک / صفحه‌های صفحه‌ساز) ================= --}}
    @if (count($this->settingsContexts) > 1 || $this->isPageContext())
        <div class="ap-card overflow-hidden p-0">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-line bg-surface-2/50 px-4 py-3 dark:border-night-line dark:bg-night-3/40">
                <h2 class="flex items-center gap-2 text-[13px] font-bold">
                    <x-admin-panel::icon name="layout-template" class="size-4 text-brand-600 dark:text-brand-400" />
                    تنظیمات بر اساس صفحه‌ها
                </h2>
                <p class="text-[10.5px] text-ink-3 dark:text-night-ink-2">
                    تنظیمات «مشترک» پیش‌فرض همهٔ صفحه‌هاست؛ هر صفحه می‌تواند اختصاصی خودش را داشته باشد.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-2.5 p-4 sm:grid-cols-3 lg:grid-cols-4">
                @foreach ($this->settingsContexts as $ctx)
                    @php
                        /* فاز ۲۵۵ — فعال بودن کارت زمینه (null فقط برای «مشترک») */
                        $ctxActive = $ctx['id'] === null
                            ? $context === null
                            : ($context !== null && (int) $context === (int) $ctx['id']);
                    @endphp
                    <button type="button" wire:click="selectContext({{ $ctx['id'] === null ? 'null' : $ctx['id'] }})"
                            class="relative flex flex-col gap-1 rounded-2xl border p-3 text-start transition-all duration-200 {{ $ctxActive
                                ? 'border-brand-500 bg-brand-50/70 shadow-sm ring-1 ring-brand-500/30 dark:border-brand-500/60 dark:bg-brand-500/10'
                                : 'border-line bg-surface hover:border-brand-300 hover:bg-brand-50/40 dark:border-night-line dark:bg-night-2 dark:hover:border-brand-500/40 dark:hover:bg-brand-500/5' }}"
                            aria-pressed="{{ $ctxActive ? 'true' : 'false' }}">
                        <span class="flex items-center gap-1.5">
                            <x-admin-panel::icon name="{{ $ctx['type'] === 'common' ? 'globe' : ($ctx['type'] === 'home' ? 'home' : 'newspaper') }}" class="size-3.5 shrink-0 {{ $ctxActive ? 'text-brand-600 dark:text-brand-400' : 'text-ink-3 dark:text-night-ink-2' }}" />
                            <span class="truncate text-[12.5px] font-bold" title="{{ $ctx['title'] }}">{{ $ctx['title'] }}</span>
                        </span>
                        <span class="flex items-center justify-between gap-1.5">
                            <span class="truncate text-[10px] text-ink-3 dark:text-night-ink-2">{{ $ctx['subtitle'] }}</span>
                            @if ($ctx['type'] !== 'common')
                                <span class="shrink-0 rounded-full px-1.5 py-0.5 text-[9px] font-bold {{ $ctx['overridden'] ? 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400' : 'bg-surface-3 text-ink-3 dark:bg-night-3 dark:text-night-ink-2' }}">
                                    {{ $ctx['overridden'] ? number_format($ctx['overridden']).' اختصاصی' : 'مشترک' }}
                                </span>
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>

            @if ($this->isPageContext())
                {{-- نوار اقدامات زمینهٔ صفحه --}}
                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line bg-brand-50/40 px-4 py-3 dark:border-night-line dark:bg-brand-500/5">
                    <p class="text-[11px] leading-5 text-ink-2 dark:text-night-ink-2">
                        <span class="font-bold">در حال ویرایش: {{ $this->contextLabel() }}</span>
                        — فیلدهای بدون تنظیم اختصاصی از «مشترک» ارث می‌برند؛ تغییر مشترک روی این صفحه هم اثر می‌گذارد مگر اختصاصی ذخیره شود.
                    </p>
                    <div class="flex items-center gap-2">
                        <button type="button" wire:click="openCopyModal" class="ap-btn-outline !px-3 !py-1.5 !text-[11px]">
                            <x-admin-panel::icon name="copy" class="size-3.5" />
                            کپی تنظیمات از…
                        </button>
                        <button type="button" wire:click="resetPageToCommon" wire:loading.attr="disabled" wire:target="resetPageToCommon"
                                wire:confirm="همهٔ تنظیمات اختصاصی این صفحه حذف شود و از تنظیمات مشترک پیروی کند؟"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-line bg-surface px-3 py-1.5 text-[11px] font-bold text-ink-2 transition-colors hover:border-rose-300 hover:text-rose-600 dark:border-night-line dark:bg-night-3 dark:text-night-ink-2 dark:hover:border-rose-500/40 dark:hover:text-rose-400">
                            <x-admin-panel::icon name="rotate-ccw" class="size-3.5" />
                            بازگشت به تنظیمات مشترک
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endif

    @php
    /* فاز ۲۵۵ — نشانِ فیلد اختصاصیِ صفحه کنار عنوان فیلد
       (کلوژر بدون this — امن در همهٔ موتورهای رندر Blade) */
    $isPageCtxForBadge = $this->isPageContext();
    $fieldOverrideBadge = function ($setting) use ($isPageCtxForBadge, $overriddenKeys) {
        if (! $isPageCtxForBadge || ! in_array($setting['key'], $overriddenKeys, true)) {
            return '';
        }

        return ' <span class="ap-badge bg-amber-50 text-[9px] font-bold text-amber-700 dark:bg-amber-500/12 dark:text-amber-400">اختصاصی این صفحه</span>';
    };
@endphp
@if (count($this->settingsFields()))
        <form wire:submit="save" class="space-y-5">

            {{-- ===== کارت‌های بخش‌بندی‌شده ===== --}}
            @foreach ($final as $si => $section)
                @if (count($section['fields'] ?? []) === 1 && ($section['fields'][0]['input-type'] ?? '') === 'custom')
                    {{-- فاز ۲۰۸ — بخش تک‌فیلدی از نوع «custom»: ویو کاملاً اختصاصیِ قالبِ فعال
                         (سربرگ، طراحی و منطق ذخیرهٔ مستقل داخل خودِ ویو است) — بدون قاب عمومی.
                         هر قالبی می‌تواند با تعریف فیلدی با input-type=custom + view اختصاصی،
                         کارت تنظیمات مخصوص خودش را در همین صفحه داشته باشد. --}}
                    @include($section['fields'][0]['view'])
                @else
                <section class="ap-card overflow-hidden p-0">
                    {{-- سربرگ بخش --}}
                    <div class="flex items-center gap-2.5 border-b border-line bg-surface-2/50 px-4 py-3 dark:border-night-line dark:bg-night-3/40">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                            <x-admin-panel::icon name="{{ $sectionIcons[$si % count($sectionIcons)] }}" class="size-4" />
                        </span>
                        @if ($section['html'])
                            {!! $section['html'] !!}
                        @else
                            <h2 class="text-[13px] font-bold">{{ $section['title'] }}</h2>
                        @endif
                        <span class="ms-auto rounded-full bg-surface-3 px-2 py-0.5 text-[10px] font-bold text-ink-3 dark:bg-night-3 dark:text-night-ink-2">
                            <span class="fa-digits">{{ number_format(count($section['fields'])) }}</span> فیلد
                        </span>
                    </div>

                    {{-- فیلدهای بخش --}}
                    <div class="grid grid-cols-1 gap-x-5 gap-y-4 p-4 sm:p-5 md:grid-cols-2">
                        @foreach ($section['fields'] as $setting)
                            @switch($setting['input-type'] ?? '')

                                @case('select')
                                    @php
                                        $isYesNo = count($setting['options'] ?? []) === 2
                                            && in_array('yes', array_column($setting['options'], 'value'), true)
                                            && in_array('no', array_column($setting['options'], 'value'), true);
                                    @endphp
                                    <div class="{{ ap_clean_legacy_class($setting['class'] ?? null) }} min-w-0">
                                        <label class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs font-semibold">{{ $setting['title'] }}{!! $fieldOverrideBadge($setting) !!}</label>

                                        @if ($isYesNo)
                                            {{-- سوییچ دوتایی بله/خیر : عرض کامل و هم‌عرض با فیلدهای متن --}}
                                            <div class="flex w-full rounded-xl border border-line bg-surface-2 p-1 dark:border-night-line dark:bg-night-3" role="group" aria-label="{{ $setting['title'] }}">
                                                @foreach ($setting['options'] as $opt)
                                                    <button type="button"
                                                            wire:click="$set('settings.{{ $setting['key'] }}', '{{ $opt['value'] }}')"
                                                            class="flex-1 rounded-lg px-3 py-1.5 text-xs font-bold transition-all duration-200 {{ ($settings[$setting['key']] ?? '') == $opt['value']
                                                                ? 'bg-surface text-brand-600 shadow-sm dark:bg-night-2 dark:text-brand-400'
                                                                : 'text-ink-3 hover:text-ink-2 dark:text-night-ink-2' }}"
                                                            :aria-pressed="{{ ($settings[$setting['key']] ?? '') == $opt['value'] ? 'true' : 'false' }}">
                                                        {{ $opt['title'] }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        @else
                                            <select wire:model="settings.{{ $setting['key'] }}" class="ap-input w-full !py-2">
                                                @foreach (($setting['options'] ?? []) as $opt)
                                                    <option value="{{ $opt['value'] }}">{{ $opt['title'] }}</option>
                                                @endforeach
                                            </select>
                                        @endif
                                    </div>
                                    @break

                                @case('input')
                                    <div class="{{ ap_clean_legacy_class($setting['class'] ?? null) }} min-w-0">
                                        <label class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs font-semibold">{{ $setting['title'] }}{!! $fieldOverrideBadge($setting) !!}</label>
                                        <input type="text" wire:model="settings.{{ $setting['key'] }}" class="ap-input w-full !py-2">
                                    </div>
                                    @break

                                @case('file')
                                    {{-- : فیلدهای تصویری قالب از رسانه‌های سایت (فایل‌منیجر) انتخاب می‌شوند — هم‌راستا با درخواست «تصاویر از فایل‌های خود سایت» --}}
                                    <div class="md:col-span-2 {{ ap_clean_legacy_class($setting['class'] ?? null) }} min-w-0">
                                        <label class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs font-semibold">{{ $setting['title'] }}{!! $fieldOverrideBadge($setting) !!}</label>
                                        <x-admin-panel::media-picker
                                            wireModel="settings.{{ $setting['key'] }}"
                                            :value="$settings[$setting['key']] ?? ''"
                                            hint="تصویر را از رسانه‌های سایت انتخاب کنید — می‌توانید فایل جدید هم آپلود کنید"
                                            height="h-40 sm:h-48"
                                        />
                                    </div>
                                    @break

                                @case('editor')
                                @case('inline-editor')
                                    <div class="md:col-span-2 {{ ap_clean_legacy_class($setting['class'] ?? null) }}">
                                        <label class="mb-1.5 flex flex-wrap items-center gap-1.5 text-xs font-semibold">{{ $setting['title'] }}{!! $fieldOverrideBadge($setting) !!}</label>
                                        <textarea wire:model="settings.{{ $setting['key'] }}" rows="4" class="ap-input !py-2">{{ $settings[$setting['key']] ?? '' }}</textarea>
                                    </div>
                                    @break

                                @case('custom')
                                    {{-- فاز ۲۴۰ — فیلد سفارشی قالب (input-type=custom) در بخش‌های چندفیلدی:
                                         مثل سازندهٔ داینامیک «نوار بالای هدر (Hstrip)» تم ویترین که کنار
                                         کلید «نمایش نوار» در یک کارت استاندارد می‌آید. ویوی اختصاصی قالب
                                         تمام‌عرض رندر می‌شود و ذخیره هم داخل کامپوننت لایووایر خودِ ویو
                                         انجام می‌شود، نه در فرم والد. بخش‌های تک‌فیلدیِ custom همچنان از
                                         مسیر سریعِ بالای حلقه (بدون قاب عمومی) رندر می‌شوند.
                                         [تست‌شده با هارنس محلی: رندر + افزودن مورد + پیکر آیکون + ذخیره] --}}
                                    @if (!empty($setting['view']) && view()->exists($setting['view']))
                                        <div class="md:col-span-2 min-w-0">
                                            @include($setting['view'])
                                        </div>
                                    @endif
                                    @break

                            @endswitch
                        @endforeach
                    </div>
                </section>
                @endif
            @endforeach

            {{-- نوار ذخیره چسبان پایین --}}
            <div class="sticky bottom-4 z-30">
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-line bg-surface/95 px-4 py-3 shadow-pop backdrop-blur sm:px-5 dark:border-night-line dark:bg-night-2/95">
                    <p class="flex items-center gap-2 text-[11px] text-ink-3 dark:text-night-ink-2">
                        <x-admin-panel::icon name="info" class="size-4 shrink-0" />
                        <span class="hidden sm:inline">ذخیره برای: <b class="text-ink-2 dark:text-night-ink">{{ $this->contextLabel() }}</b> — تغییرات مستقیماً روی فروشگاه اعمال می‌شود.</span>
                        <span class="sm:hidden">ذخیره برای: {{ $this->contextLabel() }}</span>
                    </p>
                    <div class="flex items-center gap-2">
                        @if ($hasAppearanceCard)
                            {{-- فاز ۲۲۲ — بازگشت پوستهٔ قالب به پیش‌فرض؛ کنار «ذخیره تغییرات»
                                 (کارت اختصاصی قالب رویداد theme-appearance-reset را می‌شنود و ریست می‌کند) --}}
                            <button type="button" wire:click="$dispatch('theme-appearance-reset')"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-line bg-surface px-3.5 py-2 text-[12px] font-bold text-ink-2 transition-colors hover:border-rose-300 hover:text-rose-600 dark:border-night-line dark:bg-night-3 dark:text-night-ink-2 dark:hover:border-rose-500/40 dark:hover:text-rose-400">
                                <x-admin-panel::icon name="rotate-ccw" class="size-4" />
                                بازگشت به پیش‌فرض
                            </button>
                        @endif
                        <button type="submit" wire:loading.attr="disabled" wire:target="save" class="ap-btn-primary !py-2">
                            <span wire:loading.remove wire:target="save" class="inline-flex items-center gap-2">
                                <x-admin-panel::icon name="check" class="size-4" />
                                ذخیره تغییرات
                            </span>
                            <span wire:loading wire:target="save" class="inline-flex items-center gap-2">
                                <svg class="size-4 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M21 12a9 9 0 1 1-6.219-8.56" stroke-linecap="round"/>
                                </svg>
                                در حال ذخیره…
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @else
        <div class="ap-card flex flex-col items-center justify-center gap-2 p-10 text-center">
            <span class="flex size-12 items-center justify-center rounded-2xl bg-surface-2 text-ink-3 dark:bg-night-3">
                <x-admin-panel::icon name="settings-2" class="size-6" />
            </span>
            <p class="text-sm font-bold">چیزی برای نمایش وجود ندارد!</p>
            <p class="text-xs text-ink-3 dark:text-night-ink-2">قالب فعال هیچ فیلد تنظیماتی تعریف نکرده است.</p>
        </div>
    @endif

    {{-- ================= فاز ۲۵۵ — مودال «کپی تنظیمات از…» =================
         صفحهٔ تازه را مثل صفحهٔ قبل پر می‌کند تا ادمین همهٔ تنظیمات را دوباره تغییر ندهد.
         کپی فقط «فرم» را پر می‌کند؛ با «ذخیره تغییرات» اعمال می‌شود. --}}
    <div x-data="{ open: @entangle('showCopyModal') }"
         x-show="open" x-cloak
         class="fixed inset-0 z-[75] flex items-end justify-center p-0 sm:items-center sm:p-4">
        <div class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm" x-show="open" x-on:click="open = false" x-transition.opacity aria-hidden="true"></div>
        <div x-show="open" x-on:click.stop
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 translate-y-6 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             class="relative w-full max-w-lg overflow-hidden rounded-t-3xl border border-line bg-surface shadow-pop sm:rounded-3xl dark:border-night-line dark:bg-night-2"
             role="dialog" aria-modal="true" aria-label="کپی تنظیمات از زمینهٔ دیگر">
            <div class="flex items-center justify-between border-b border-line px-5 py-3.5 dark:border-night-line">
                <h3 class="flex items-center gap-2 text-sm font-bold">
                    <span class="flex size-8 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                        <x-admin-panel::icon name="copy" class="size-4" />
                    </span>
                    کپی تنظیمات از…
                </h3>
                <button type="button" x-on:click="open = false" class="rounded-lg p-1.5 text-ink-3 transition-colors hover:bg-surface-3 dark:hover:bg-night-3" aria-label="بستن">
                    <x-admin-panel::icon name="x" class="size-4" />
                </button>
            </div>

            <div class="space-y-2.5 p-5">
                <p class="mb-1 text-[11.5px] leading-6 text-ink-3 dark:text-night-ink-2">
                    مقادیر فعلیِ زمینهٔ مبدأ در فرم ریخته می‌شود؛ سپس می‌توانید موارد دلخواه را تغییر داده و «ذخیره تغییرات» را بزنید.
                </p>

                <button type="button" wire:click="copyFrom(null)"
                        class="flex w-full items-center justify-between gap-3 rounded-2xl border border-line p-3.5 text-start transition-colors hover:border-brand-400 hover:bg-brand-50/40 dark:border-night-line dark:bg-night-2 dark:hover:border-brand-500/50 dark:hover:bg-brand-500/5">
                    <span class="flex items-center gap-2.5">
                        <span class="flex size-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                            <x-admin-panel::icon name="globe" class="size-4.5" />
                        </span>
                        <span>
                            <span class="block text-[13px] font-bold">مشترک (پیش‌فرض)</span>
                            <span class="block text-[10.5px] text-ink-3 dark:text-night-ink-2">تنظیمات عمومی قالب</span>
                        </span>
                    </span>
                    <x-admin-panel::icon name="chevron-left" class="size-4 text-ink-3" />
                </button>

                @foreach ($this->settingsContexts as $ctx)
                    @if ($ctx['id'] !== null && (int) $ctx['id'] !== (int) $context)
                        <button type="button" wire:click="copyFrom({{ $ctx['id'] }})"
                                class="flex w-full items-center justify-between gap-3 rounded-2xl border border-line p-3.5 text-start transition-colors hover:border-brand-400 hover:bg-brand-50/40 dark:border-night-line dark:bg-night-2 dark:hover:border-brand-500/50 dark:hover:bg-brand-500/5">
                            <span class="flex items-center gap-2.5">
                                <span class="flex size-9 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                                    <x-admin-panel::icon name="{{ $ctx['type'] === 'home' ? 'home' : 'newspaper' }}" class="size-4.5" />
                                </span>
                                <span class="min-w-0">
                                    <span class="block truncate text-[13px] font-bold">{{ $ctx['title'] }}</span>
                                    <span class="block text-[10.5px] text-ink-3 dark:text-night-ink-2">{{ $ctx['subtitle'] }} @if ($ctx['overridden']) — <span class="fa-digits">{{ number_format($ctx['overridden']) }}</span> فیلد اختصاصی @endif</span>
                                </span>
                            </span>
                            <x-admin-panel::icon name="chevron-left" class="size-4 shrink-0 text-ink-3" />
                        </button>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</div>
