{{-- فرم ایجاد/ویرایش اسلایدر — پنل جدید — پورت ۱:۱ back/sliders/create|edit + _image_uploader + _pages_section + _checkbox_grid --}}
@php
    $errors = $errors ?? (new \Illuminate\Support\ViewErrorBag())->put('default', new \Illuminate\Support\MessageBag());
@endphp
@php
    $pageOptions  = $this->pageOptions;
    $groupOptions = $this->groupOptions;
    /* فاز ۲۵۵ — صفحه‌های ابزارکِ قالب فعال، گروه‌بندی‌شده بر اساس نوع صفحه */
    $widgetPageGroups = $this->widgetPagesGrouped;
    $widgetPageTotal  = count($widgetPageGroups['home']) + count($widgetPageGroups['posts']);
@endphp

<div class="mx-auto max-w-7xl">

    <form wire:submit="save" class="space-y-6"
          x-on:keydown.enter="if ($event.target.tagName !== 'TEXTAREA') { $event.preventDefault(); }">

        {{-- سربرگ --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="flex size-10 items-center justify-center rounded-xl bg-brand-600 text-white">
                    <x-admin-panel::icon name="images" class="size-5" />
                </span>
                <div>
                    <h1 class="text-base font-extrabold">{{ $isEditing ? 'ویرایش اسلایدر' : 'ایجاد اسلایدر جدید' }}</h1>
                    <p class="text-[11px] text-ink-3 dark:text-night-ink-2">
                        @if ($isEditing)
                            شناسه: <span class="fa-digits">{{ number_format($slider->id) }}</span>
                            @if ($title) — {{ $title }} @endif
                        @else
                            اسلایدر در صفحات انتخابی سایت با گروه مشخص نمایش داده می‌شود.
                        @endif
                    </p>
                </div>
            </div>
            <a href="{{ route('np.sliders.index') }}" wire:navigate class="ap-btn-ghost !py-2">
                <x-admin-panel::icon name="arrow-right" class="size-4" />
                بازگشت به اسلایدرها
            </a>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-5">

            {{-- ستون چک‌باکس‌ها (صفحات + گروه‌ها) — پورت ستون col-lg-7 قدیمی --}}
            <div class="space-y-5 lg:col-span-3">

                {{-- تصویر اسلایدر (پورت _image_uploader قدیمی — انتخاب از File Manager سایت) --}}
                <div class="ap-card p-5">
                    <h2 class="mb-4 flex items-center gap-2 text-sm font-bold">
                        <x-admin-panel::icon name="image" class="size-4.5 text-brand-600 dark:text-brand-400" />
                        تصویر اسلایدر
                    </h2>

                    <x-admin-panel::media-picker
                        wireModel="image"
                        :value="$image"
                        hint="تصویر را از رسانه‌های سایت انتخاب کنید — پنجره مدیریت فایل‌ها باز می‌شود و می‌توانید فایل جدید هم آپلود کنید"
                        required
                        height="h-44 sm:h-52"
                    />
                </div>

                {{-- نمایش در صفحه (پورت _pages_section — ۳ صفحه ثابت با لیبل خود مدل) --}}
                <div class="ap-card p-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="flex items-center gap-2 text-sm font-bold">
                            <x-admin-panel::icon name="file-text" class="size-4.5 text-brand-600 dark:text-brand-400" />
                            نمایش در صفحه
                        </h2>
                        <div class="flex items-center gap-2">
                            <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">
                                <span class="fa-digits">{{ number_format(count($pages)) }}</span> مورد انتخاب شده
                            </span>
                            <button type="button" wire:click="selectAllPages" class="ap-btn-outline !px-2.5 !py-1.5 !text-[11px]">
                                <x-admin-panel::icon name="check-check" class="size-3.5" />
                                انتخاب همه
                            </button>
                            <button type="button" wire:click="clearPages" class="ap-btn-ghost !px-2.5 !py-1.5 !text-[11px]">
                                <x-admin-panel::icon name="x" class="size-3.5" />
                                پاک کردن
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                        @foreach ($pageOptions as $pageKey => $pageLabel)
                            <label class="flex cursor-pointer flex-col gap-2 rounded-xl border p-3 transition-colors has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/60 dark:border-night-line dark:bg-night-2 dark:has-[:checked]:bg-brand-500/10">
                                <span class="flex items-center justify-between gap-2">
                                    <span class="flex items-center gap-2 text-[13px] font-bold">{{ $pageLabel }}</span>
                                    <input type="checkbox" wire:model="pages" value="{{ $pageKey }}"
                                           class="size-4 shrink-0 rounded-md border-line text-brand-600 focus:ring-brand-500/30 dark:border-night-line">
                                </span>
                                <code class="text-[10px] text-ink-3 dark:text-night-ink-2" dir="ltr">{{ $pageKey }}</code>
                            </label>
                        @endforeach
                    </div>
                    @error('pages') <p class="mt-2.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- فاز ۲۵۵ — صفحه‌های هدف صفحه‌ساز (زیر «نمایش در صفحه») --}}
                <div class="ap-card p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="flex items-center gap-2 text-sm font-bold">
                            <x-admin-panel::icon name="layout-template" class="size-4.5 text-brand-600 dark:text-brand-400" />
                            صفحه‌های هدف صفحه‌ساز
                            <span class="ap-badge bg-brand-50 text-[10px] font-bold text-brand-700 dark:bg-brand-500/12 dark:text-brand-400">اختیاری</span>
                        </h2>
                        <div class="flex items-center gap-2">
                            <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">
                                @if (count($widgetPageIds))
                                    <span class="fa-digits">{{ number_format(count($widgetPageIds)) }}</span> صفحه انتخاب شده
                                @else
                                    همهٔ صفحه‌ها (پیش‌فرض)
                                @endif
                            </span>
                            @if ($widgetPageTotal)
                                <button type="button" wire:click="selectAllWidgetPages" class="ap-btn-outline !px-2.5 !py-1.5 !text-[11px]">
                                    <x-admin-panel::icon name="check-check" class="size-3.5" />
                                    انتخاب همه
                                </button>
                                <button type="button" wire:click="clearWidgetPages" class="ap-btn-ghost !px-2.5 !py-1.5 !text-[11px]">
                                    <x-admin-panel::icon name="x" class="size-3.5" />
                                    پاک کردن
                                </button>
                            @endif
                        </div>
                    </div>

                    <p class="mb-3 flex items-start gap-2 rounded-xl bg-brand-50/60 p-3 text-[11px] leading-5 text-brand-800 dark:bg-brand-500/10 dark:text-brand-300">
                        <x-admin-panel::icon name="info" class="mt-0.5 size-3.5 shrink-0" />
                        <span>
                            این بخش جدا از «نمایش در صفحه» است و به <b>صفحه‌هایی</b> که در ابزارک‌ها (صفحه‌ساز) ساخته‌اید مربوط می‌شود — بر اساس قالب فعال: <b>{{ theme_display_name() }}</b>.
                            اگر صفحه‌ای انتخاب نکنید، این اسلایدر در <b>همهٔ</b> صفحه‌ها نمایش داده می‌شود؛ وگرنه فقط در صفحه‌های انتخاب‌شده.
                        </span>
                    </p>

                    @if ($widgetPageTotal)
                        <div class="space-y-4">
                            @foreach (['home' => 'صفحه‌های اصلی', 'posts' => 'صفحه‌های مقالات'] as $wpType => $wpTypeLabel)
                                @if (! empty($widgetPageGroups[$wpType]))
                                    <div>
                                        <p class="mb-2 flex items-center gap-1.5 text-[11px] font-bold text-ink-3 dark:text-night-ink-2">
                                            <x-admin-panel::icon name="{{ $wpType === 'home' ? 'home' : 'newspaper' }}" class="size-3.5" />
                                            {{ $wpTypeLabel }}
                                        </p>
                                        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
                                            @foreach ($widgetPageGroups[$wpType] as $wpId => $wpTitle)
                                                <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl border p-2.5 transition-colors has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/60 dark:border-night-line dark:bg-night-2 dark:has-[:checked]:bg-brand-500/10">
                                                    <span class="min-w-0 truncate text-[12.5px] font-bold" title="{{ $wpTitle }}">{{ $wpTitle }}</span>
                                                    <input type="checkbox" wire:model="widgetPageIds" value="{{ $wpId }}"
                                                           class="size-4 shrink-0 rounded-md border-line text-brand-600 focus:ring-brand-500/30 dark:border-night-line">
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        @error('widgetPageIds') <p class="mt-2.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    @else
                        <p class="flex items-center gap-2 rounded-xl border border-dashed border-line p-3.5 text-[11.5px] text-ink-3 dark:border-night-line dark:text-night-ink-2">
                            <x-admin-panel::icon name="layout-template" class="size-4 shrink-0" />
                            هنوز صفحه‌ای در صفحه‌ساز قالب فعلی ساخته نشده — این اسلایدر روی همهٔ صفحه‌ها نمایش داده می‌شود.
                            (برای ساخت صفحه: <span class="font-bold">ابزارک‌ها</span> در پنل)
                        </p>
                    @endif
                </div>

                {{-- گروه‌های نمایش (پورت _checkbox_grid با ابعاد تصویر) --}}
                <div class="ap-card p-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="flex items-center gap-2 text-sm font-bold">
                            <x-admin-panel::icon name="layers" class="size-4.5 text-brand-600 dark:text-brand-400" />
                            گروه‌های نمایش
                            @if (! empty($pages) && empty(array_diff($pages, ['sellers'])))
                                <span class="ap-badge bg-amber-50 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">اختیاری</span>
                            @endif
                        </h2>
                        <div class="flex items-center gap-2">
                            <span class="ap-badge bg-surface-2 text-ink-2 dark:bg-night-3 dark:text-night-ink-2">
                                <span class="fa-digits">{{ number_format(count($groups)) }}</span> مورد انتخاب شده
                            </span>
                            <button type="button" wire:click="selectAllGroups" class="ap-btn-outline !px-2.5 !py-1.5 !text-[11px]">
                                <x-admin-panel::icon name="check-check" class="size-3.5" />
                                انتخاب همه
                            </button>
                            <button type="button" wire:click="clearGroups" class="ap-btn-ghost !px-2.5 !py-1.5 !text-[11px]">
                                <x-admin-panel::icon name="x" class="size-3.5" />
                                پاک کردن
                            </button>
                        </div>
                    </div>

                    {{-- فاز ۲۴۵ — وقتی تنها صفحهٔ انتخابی «صفحه اصلی فروشندگان» است، گروه اختیاری است --}}
                    @if (! empty($pages) && empty(array_diff($pages, ['sellers'])))
                        <p class="mb-3 flex items-start gap-2 rounded-xl bg-amber-50 p-3 text-[11px] leading-5 text-amber-700 dark:bg-amber-500/10 dark:text-amber-400">
                            <x-admin-panel::icon name="info" class="mt-0.5 size-3.5 shrink-0" />
                            برای صفحهٔ «صفحه اصلی فروشندگان» انتخاب گروه الزامی نیست؛ اسلایدر مستقیماً در صفحهٔ فروشنده نمایش داده می‌شود. اگر صفحهٔ دیگری هم انتخاب شود، انتخاب گروه الزامی خواهد بود.
                        </p>
                    @endif

                    <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        @foreach ($groupOptions as $groupKey => $group)
                            <label class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border p-3 transition-colors has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/60 dark:border-night-line dark:bg-night-2 dark:has-[:checked]:bg-brand-500/10">
                                <span class="min-w-0">
                                    <span class="flex items-center gap-1.5">
                                        <span class="block truncate text-[13px] font-bold">{{ $group['label'] }}</span>
                                        {{-- فاز ۴ — نشان گروه‌های دارای شخصی‌سازی (فیلدها با تیک باز می‌شوند) --}}
                                        @if (isset($this->fieldGroups[$groupKey]))
                                            <span class="ap-badge shrink-0 bg-violet-50 text-[9.5px] font-bold text-violet-700 dark:bg-violet-500/12 dark:text-violet-400">قابل شخصی‌سازی</span>
                                        @endif
                                    </span>
                                    <span class="fa-digits mt-0.5 block text-[11px] text-ink-3 dark:text-night-ink-2">ابعاد: {{ $group['size'] }}</span>
                                </span>
                                {{-- فاز ۴ — wire:model.live تا پنل شخصی‌سازی بلافاصله با تیک باز شود --}}
                                <input type="checkbox" wire:model.live="groups" value="{{ $groupKey }}"
                                       class="size-4 shrink-0 rounded-md border-line text-brand-600 focus:ring-brand-500/30 dark:border-night-line">
                            </label>
                        @endforeach
                    </div>
                    @error('groups') <p class="mt-2.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror

                    {{-- فاز ۴ — پنل شخصی‌سازی گروه‌های تیک‌خورده؛ فیلدها از کاتالوگ قالب فعال
                         (themes/{Theme}/config/general.php → sliderGroups → fields) می‌آیند و
                         مقادیر در ستون group_settings رکورد ذخیره می‌شود. قالبی که برای
                         گروهش فیلدی تعریف نکرده باشد، هیچ پنلی اینجا نمی‌بیند. --}}
                    @foreach ($this->fieldGroups as $groupKey => $groupDef)
                        @if (in_array($groupKey, $groups))
                            @php
                                $gValues = $groupSettings[$groupKey] ?? [];
                                $lastSection = null;
                            @endphp
                            <div wire:key="gs-{{ $groupKey }}" class="mt-4 overflow-hidden rounded-2xl border border-brand-200 bg-brand-50/50 dark:border-brand-500/25 dark:bg-brand-500/8">
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-brand-200/70 bg-white/60 px-4 py-3 dark:border-brand-500/20 dark:bg-night-2/60">
                                    <h3 class="flex items-center gap-2 text-[12.5px] font-bold">
                                        <x-admin-panel::icon name="settings-2" class="size-4 text-brand-600 dark:text-brand-400" />
                                        شخصی‌سازی گروه «{{ $groupDef['label'] }}»
                                    </h3>
                                    <span class="text-[10.5px] text-ink-3 dark:text-night-ink-2">عنوان و توضیح اسلاید از فیلدهای بالا (عنوان/توضیحات) خوانده می‌شود؛ فیلدهای خالی به تنظیمات ابزارک قالب فالبک می‌شوند</span>
                                </div>
                                <div class="grid grid-cols-1 gap-2.5 p-4 sm:grid-cols-2">
                                    @foreach ($groupDef['fields'] as $f)
                                        @php
                                            $fSection = (string) ($f['section'] ?? '');
                                            $fType = (string) ($f['type'] ?? 'text');
                                            $fModel = 'groupSettings.'.$groupKey.'.'.$f['key'];
                                            $fPlaceholder = (string) ($f['default'] ?? '');
                                            /* فاز ۶ — عرض هر فیلد از خود کاتالوگ قالب می‌آید ('w' => half|full):
                                               دو فیلد کنار هم (متن+آیکون دکمه)، ردیف کامل (آدرس/توضیح) و
                                               خط جداکنندهٔ هر بخش؛ فیلد بدون 'w' = رفتار قبلی بر اساس نوع */
                                            $fW = $f['w'] ?? (in_array($fType, ['select', 'textarea']) ? 'full' : 'half');
                                            $fCell = $fW === 'full' ? 'col-span-full' : '';
                                        @endphp
                                        @if ($fSection !== $lastSection)
                                            <div class="col-span-full mt-1 flex items-center gap-2 first:mt-0">
                                                <span class="text-[11px] font-bold text-ink-3 dark:text-night-ink-2">{{ $fSection !== '' ? $fSection : 'سایر تنظیمات' }}</span>
                                                <span class="h-px flex-1 bg-line dark:bg-night-line"></span>
                                            </div>
                                            @php $lastSection = $fSection; @endphp
                                        @endif
                                        @if (in_array($fType, ['icon', 'select']))
                                            <div class="{{ $fCell }}">
                                                <label class="mb-1.5 block text-[12px] font-semibold">{{ $f['label'] }}</label>
                                                <select wire:model="{{ $fModel }}" @if($fType === 'icon') dir="ltr" class="ap-input font-mono !text-xs" @else class="ap-input" @endif>
                                                    @php
                                                        $fOpts = collect($f['options'] ?? [])
                                                            ->map(fn ($o) => is_array($o) ? [$o['value'] ?? '', $o['title'] ?? ''] : [$o, $o])
                                                            ->when(empty($f['options']), fn ($c) => $fType === 'icon'
                                                                ? collect($groupDef['iconOptions'] ?? [])->map(fn ($ic) => [$ic, $ic])
                                                                : collect());
                                                    @endphp
                                                    <option value="">— پیش‌فرض —</option>
                                                    @foreach ($fOpts as $opt)
                                                        <option value="{{ $opt[0] }}">{{ $opt[1] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @elseif ($fType === 'textarea')
                                            <div class="{{ $fCell }}">
                                                <label class="mb-1.5 block text-[12px] font-semibold">{{ $f['label'] }}</label>
                                                <textarea wire:model="{{ $fModel }}" rows="2" placeholder="{{ $fPlaceholder }}" class="ap-input"></textarea>
                                            </div>
                                        @else
                                            <div class="{{ $fCell }}">
                                                <label class="mb-1.5 block text-[12px] font-semibold">{{ $f['label'] }}</label>
                                                <input type="text" wire:model="{{ $fModel }}" placeholder="{{ $fPlaceholder }}"
                                                       @if($fType === 'url') dir="ltr" class="ap-input font-mono !text-xs" @else class="ap-input" @endif>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- ستون اطلاعات — پورت sk-info-card قدیمی --}}
            <div class="space-y-5 lg:col-span-2">
                <div class="ap-card space-y-4 p-5">
                    <h2 class="flex items-center gap-2 text-sm font-bold">
                        <x-admin-panel::icon name="info" class="size-4.5 text-brand-600 dark:text-brand-400" />
                        اطلاعات اسلایدر
                    </h2>

                    <div>
                        <label class="mb-1.5 block text-[13px] font-semibold" for="slider-title">عنوان</label>
                        <input id="slider-title" type="text" wire:model="title" class="ap-input" placeholder="عنوان اسلایدر">
                        @error('title') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[13px] font-semibold" for="slider-motion-title">عنوان متحرک</label>
                        <input id="slider-motion-title" type="text" wire:model="motionTitle" class="ap-input" placeholder="Motion Title">
                        @error('motionTitle') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[13px] font-semibold" for="slider-link">لینک (داخلی یا خارجی)</label>
                        <input id="slider-link" type="text" wire:model="link" dir="ltr" class="ap-input font-mono !text-xs" placeholder="products یا https://...">
                        @error('link') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-[13px] font-semibold" for="slider-description">توضیحات</label>
                        <textarea id="slider-description" wire:model="description" rows="4" class="ap-input" placeholder="توضیحات اسلایدر…"></textarea>
                        @error('description') <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- نوار ذخیره (پورت sk-info-card-footer + publish-box) --}}
        <div class="ap-card sticky bottom-4 z-20 flex flex-wrap items-center justify-between gap-3 p-4 shadow-pop sm:p-5">
            <label class="flex cursor-pointer items-center gap-2.5 text-[13px] font-semibold">
                <input type="checkbox" wire:model="published"
                       class="size-4 rounded-md border-line text-brand-600 focus:ring-brand-500/30 dark:border-night-line">
                <span>
                    انتشار اسلایدر
                    <span class="block text-[11px] font-normal text-ink-3 dark:text-night-ink-2">اگر فعال باشد، اسلایدر بلافاصله در سایت نمایش داده می‌شود.</span>
                </span>
            </label>
            <div class="flex items-center gap-2">
                <a href="{{ route('np.sliders.index') }}" wire:navigate class="ap-btn-ghost !py-2.5">انصراف</a>
                <button type="submit" wire:loading.attr="disabled" wire:target="save" class="ap-btn-primary !py-2.5">
                    <x-admin-panel::icon name="check" class="size-4" />
                    {{ $isEditing ? 'به‌روزرسانی' : 'ذخیره اسلایدر' }}
                </button>
            </div>
        </div>
    </form>

</div>
