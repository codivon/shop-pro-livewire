{{-- فاز ۱۴ — مدیریت لینک‌های فوتر اختصاصی قالب (امکانات قالب)
     گروه‌های لینک + لینک‌های هر گروه: افزودن/ویرایش/حذف/فعال-غیرفعال
     + تعیین «نمایش در صفحه‌ها» (صفحات صفحه‌ساز قالب فعال — مثل تنظیمات بر اساس صفحه‌ها)
     ذخیره در option «theme_footer_links_{قالب}» و مصرف در فوتر تم --}}
<div class="mx-auto max-w-6xl space-y-5 p-4 sm:p-6">

    {{-- سرصفحه --}}
    <div class="ap-card flex flex-wrap items-center justify-between gap-3 p-4 sm:p-5">
        <div class="flex items-center gap-3">
            <span class="flex size-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/12 dark:text-brand-400">
                <x-admin-panel::icon name="link-2" class="size-5.5" />
            </span>
            <div>
                <h1 class="text-sm font-extrabold">لینک‌های فوتر — اختصاصی قالب فعال</h1>
                <p class="mt-0.5 max-w-2xl text-[11.5px] text-ink-3 dark:text-night-ink-2">
                    گروه‌های لینک و لینک‌های هر گروه را مدیریت کنید؛ هر گروه را فعال/غیرفعال کنید و تعیین کنید در کدام صفحه‌ها نمایش داده شود (خالی = همهٔ صفحه‌ها).
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <span class="ap-badge bg-brand-50 text-brand-700 dark:bg-brand-500/12 dark:text-brand-400">
                قالب فعال: {{ theme_display_name() }}
            </span>
            <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">
                {{ count($groups) }} گروه
            </span>
        </div>
    </div>

    {{-- نوار افزودن گروه --}}
    <div class="ap-card p-4 sm:p-5">
        <h2 class="mb-3 flex items-center gap-2 text-sm font-bold">
            <x-admin-panel::icon name="plus" class="size-4.5 text-brand-600 dark:text-brand-400" />
            افزودن گروه لینک
        </h2>
        <form wire:submit="addGroup" class="flex flex-wrap items-center gap-3">
            <input type="text" wire:model="newGroupTitle" placeholder="عنوان گروه (مثلاً: دسترسی سریع)" class="ap-input !py-2 max-w-sm flex-1">
            <button type="submit" wire:loading.attr="disabled" wire:target="addGroup" class="ap-btn !py-2">
                <x-admin-panel::icon name="plus" class="size-4" />
                افزودن گروه
            </button>
            <span class="text-[11px] text-ink-3 dark:text-night-ink-2">بعد از افزودن، لینک‌ها را داخل گروه تعریف کنید و سپس «ذخیره» را بزنید.</span>
        </form>
    </div>

    @if ($migratedFromLegacy)
        <div class="ap-card border-amber-300 bg-amber-50/60 p-3 text-[11.5px] font-semibold text-amber-700 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-400">
            لینک‌های بخش قدیمی «لینک‌های فوتر» پنل به‌صورت خودکار به این بخش منتقل شدند؛ بعد از ذخیره، فوتر قالب از همین داده استفاده می‌کند.
        </div>
    @endif

    {{-- گروه‌ها --}}
    @forelse ($groups as $gi => $group)
        <div class="ap-card overflow-hidden" wire:key="tfl-group-{{ $gi }}">
            <div class="flex flex-wrap items-center gap-3 border-b border-line px-4 py-3 dark:border-night-line">
                {{-- فعال/غیرفعال گروه --}}
                <label class="flex cursor-pointer items-center gap-2" title="فعال / غیرفعال">
                    <input type="checkbox" wire:model="groups.{{ $gi }}.enabled" class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4">
                    <span class="text-[11px] font-bold text-ink-2 dark:text-night-ink">فعال</span>
                </label>

                {{-- عنوان گروه --}}
                <input type="text" wire:model="groups.{{ $gi }}.title" class="ap-input !py-1.5 !text-xs max-w-[220px]" placeholder="عنوان گروه">

                <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">
                    {{ count($group['links'] ?? []) }} لینک
                </span>

                <div class="ms-auto flex items-center gap-1.5">
                    {{-- نمایش در صفحه‌ها --}}
                    <details class="relative">
                        <summary class="ap-btn-outline !py-1.5 !text-[11px] cursor-pointer list-none inline-flex items-center gap-1.5 select-none">
                            <x-admin-panel::icon name="layers" class="size-3.5" />
                            نمایش در صفحه‌ها
                            <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">{{ count($group['pages'] ?? []) === 0 ? 'همه' : count($group['pages']) }}</span>
                        </summary>
                        <div class="absolute z-30 mt-2 w-72 rounded-xl border border-line bg-surface p-3 shadow-xl dark:border-night-line dark:bg-night-2">
                            @php $tflPages = $this->widgetPages(); @endphp
                            @if (count($tflPages))
                                <p class="mb-2 text-[10.5px] font-semibold text-ink-3 dark:text-night-ink-2">بدون انتخاب = نمایش در همهٔ صفحه‌ها</p>
                                <div class="max-h-52 space-y-1.5 overflow-y-auto pl-1">
                                    @foreach ($tflPages as $tflPage)
                                        <label class="flex cursor-pointer items-center gap-2 rounded-lg px-1.5 py-1 text-[11.5px] font-semibold text-ink-2 hover:bg-surface-2 dark:text-night-ink dark:hover:bg-night-3">
                                            <input type="checkbox" value="{{ $tflPage['id'] }}" wire:model="groups.{{ $gi }}.pages" class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4">
                                            {{ $tflPage['label'] }}
                                        </label>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-[11.5px] font-semibold text-ink-3 dark:text-night-ink-2">هنوز صفحه‌ای در صفحه‌ساز (/admin/widgets) ساخته نشده؛ گروه در همهٔ صفحه‌ها نمایش داده می‌شود.</p>
                            @endif
                        </div>
                    </details>

                    {{-- جابه‌جایی گروه --}}
                    <button type="button" wire:click="moveGroup({{ $gi }}, 'up')" @if($gi === 0) disabled @endif
                            class="rounded-lg border border-line p-1.5 text-ink-2 transition-colors hover:bg-surface-2 disabled:opacity-30 dark:border-night-line dark:text-night-ink dark:hover:bg-night-3" title="بالا">
                        <x-admin-panel::icon name="chevron-up" class="size-3.5" />
                    </button>
                    <button type="button" wire:click="moveGroup({{ $gi }}, 'down')" @if($gi === count($groups) - 1) disabled @endif
                            class="rounded-lg border border-line p-1.5 text-ink-2 transition-colors hover:bg-surface-2 disabled:opacity-30 dark:border-night-line dark:text-night-ink dark:hover:bg-night-3" title="پایین">
                        <x-admin-panel::icon name="chevron-down" class="size-3.5" />
                    </button>

                    {{-- حذف گروه با تأیید دومرحله‌ای --}}
                    @if ($confirmingGroupDelete === $gi)
                        <span class="text-[11px] font-bold text-red-600">حذف شود؟</span>
                        <button type="button" wire:click="removeGroup({{ $gi }})" class="rounded-lg bg-red-600 px-2.5 py-1.5 text-[11px] font-bold text-white">بله، حذف</button>
                        <button type="button" wire:click="$set('confirmingGroupDelete', null)" class="rounded-lg border border-line px-2.5 py-1.5 text-[11px] font-bold text-ink-2 dark:border-night-line dark:text-night-ink">انصراف</button>
                    @else
                        <button type="button" wire:click="$set('confirmingGroupDelete', {{ $gi }})"
                                class="rounded-lg border border-red-200 p-1.5 text-red-600 transition-colors hover:bg-red-50 dark:border-red-500/30 dark:hover:bg-red-500/10" title="حذف گروه">
                            <x-admin-panel::icon name="trash-2" class="size-3.5" />
                        </button>
                    @endif
                </div>
            </div>

            {{-- لینک‌های گروه --}}
            <div class="divide-y divide-line dark:divide-night-line">
                @forelse ($group['links'] ?? [] as $li => $link)
                    <div class="flex flex-wrap items-center gap-2 px-4 py-2.5" wire:key="tfl-link-{{ $gi }}-{{ $li }}">
                        <label class="flex cursor-pointer items-center" title="فعال / غیرفعال">
                            <input type="checkbox" wire:model="groups.{{ $gi }}.links.{{ $li }}.enabled" class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4">
                        </label>
                        <input type="text" wire:model="groups.{{ $gi }}.links.{{ $li }}.title" placeholder="عنوان لینک" class="ap-input !py-1.5 !text-xs w-44">
                        <input type="text" wire:model="groups.{{ $gi }}.links.{{ $li }}.url" placeholder="آدرس (/pages/about)" dir="ltr" class="ap-input !py-1.5 !text-xs w-56 font-mono">
                        <label class="flex cursor-pointer items-center gap-1.5 text-[11px] font-bold text-ink-2 dark:text-night-ink" title="باز شدن در تب جدید">
                            <input type="checkbox" wire:model="groups.{{ $gi }}.links.{{ $li }}.new_tab" class="size-4 rounded border-surface-4 text-brand-600 focus:ring-brand-500/30 dark:border-night-4">
                            تب جدید
                        </label>
                        <div class="ms-auto flex items-center gap-1">
                            <button type="button" wire:click="moveLink({{ $gi }}, {{ $li }}, 'up')" @if($li === 0) disabled @endif
                                    class="rounded-lg border border-line p-1.5 text-ink-2 transition-colors hover:bg-surface-2 disabled:opacity-30 dark:border-night-line dark:text-night-ink dark:hover:bg-night-3" title="بالا">
                                <x-admin-panel::icon name="chevron-up" class="size-3.5" />
                            </button>
                            <button type="button" wire:click="moveLink({{ $gi }}, {{ $li }}, 'down')" @if($li === count($group['links']) - 1) disabled @endif
                                    class="rounded-lg border border-line p-1.5 text-ink-2 transition-colors hover:bg-surface-2 disabled:opacity-30 dark:border-night-line dark:text-night-ink dark:hover:bg-night-3" title="پایین">
                                <x-admin-panel::icon name="chevron-down" class="size-3.5" />
                            </button>
                            <button type="button" wire:click="removeLink({{ $gi }}, {{ $li }})"
                                    class="rounded-lg border border-red-200 p-1.5 text-red-600 transition-colors hover:bg-red-50 dark:border-red-500/30 dark:hover:bg-red-500/10" title="حذف لینک">
                                <x-admin-panel::icon name="x" class="size-3.5" />
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-4 text-center text-[11.5px] font-semibold text-ink-3 dark:text-night-ink-2">
                        برای این گروه هنوز لینکی ثبت نشده است.
                    </div>
                @endforelse
            </div>

            <div class="border-t border-line px-4 py-2.5 dark:border-night-line">
                <button type="button" wire:click="addLink({{ $gi }})" wire:loading.attr="disabled" wire:target="addLink"
                        class="ap-btn-outline !py-1.5 !text-[11px]">
                    <x-admin-panel::icon name="plus" class="size-3.5" />
                    افزودن لینک به این گروه
                </button>
            </div>
        </div>
    @empty
        <div class="ap-card p-10 text-center">
            <x-admin-panel::icon name="link-2" class="mx-auto size-8 text-ink-3 dark:text-night-ink-2" />
            <h3 class="mt-3 text-sm font-bold">هنوز گروهی ثبت نشده است</h3>
            <p class="mx-auto mt-1.5 max-w-md text-[11.5px] text-ink-3 dark:text-night-ink-2">
                با فرم بالا اولین گروه لینک فوتر را بسازید؛ گروه‌های لینک در ستون‌های فوتر قالب نمایش داده می‌شوند.
            </p>
        </div>
    @endforelse

    {{-- نوار ذخیره --}}
    @if (count($groups))
        <div class="sticky bottom-4 z-20">
            <div class="ap-card flex items-center justify-between gap-3 border-brand-200 p-3 dark:border-brand-500/30">
                <span class="text-[11px] font-semibold text-ink-3 dark:text-night-ink-2">
                    تغییرات فقط با «ذخیره» اعمال می‌شود؛ لینک‌های بدون عنوان یا آدرس هنگام ذخیره حذف می‌شوند.
                </span>
                <button type="button" wire:click="save" wire:loading.attr="disabled" wire:target="save"
                        class="ap-btn !py-2">
                    <x-admin-panel::icon name="save" class="size-4" />
                    ذخیرهٔ لینک‌های فوتر
                </button>
            </div>
        </div>
    @endif
</div>
