<?php

namespace App\Livewire\Admin\Widgets\Concerns;

use App\Models\Category;
use App\Models\Widget;
use App\Services\WidgetTemplateRegistry;
use Illuminate\Support\Facades\Storage;

/**
 * منطق مشترک options ابزارک بین WidgetForm / WidgetBuilder / WidgetIndex (مودال‌ها)
 *
 * پورت ۱:۱ از back/widgets (getRequestOptions + saveWidgetOptions) که قبلاً
 * در WidgetForm و WidgetBuilder کپی شده بود؛ الان یک‌جاست.
 */
trait InteractsWithWidgetTemplates
{
    /* ================================================================
     *  مقادیر options رکورد موجود → فرم
     * ================================================================ */

    /**
     * پر کردن optionValues از رکورد (پورت WidgetForm::loadOptionValues).
     * فایل‌ها در optionValues نمی‌آیند (مثل فرم قدیمی که file input فقط فایل جدید را submit می‌کند).
     */
    protected function loadOptionValuesFor(?Widget $widget): void
    {
        $this->optionValues = [];
        $this->fileUploads = [];

        $template = $this->templateForCurrentKey();

        if (! $template || empty($template['options'])) {
            return;
        }

        foreach ($template['options'] as $option) {
            $optionKey = $option['key'];

            if (in_array($option['input-type'], ['post_categories', 'product_categories'], true)) {
                $widgetOption = $widget?->options()->where('key', $optionKey)->first();

                $this->optionValues[$optionKey] = $widgetOption
                    ? $widgetOption->categories()->pluck('categories.id')->map(fn ($id) => (string) $id)->toArray()
                    : [];
            } elseif ($option['input-type'] !== 'file') {
                // فاز ۱۸۹ — هرگز (string) آرایه نگیر (ریشهٔ «Array to string conversion»)
                $this->optionValues[$optionKey] = WidgetTemplateRegistry::scalarOrNull(
                    $widget?->option($optionKey, $option['default'] ?? '') ?? $option['default'] ?? ''
                );
            }
        }
    }

    /**
     * مقدار پیش‌فرض optionValues برای یک نوع تازه انتخاب‌شده (حالت ایجاد).
     * input → default قالب، select → «default کانفیگ تم» و اگر default بین
     * گزینه‌ها نبود، اولین گزینه.
     *
     * فاز ۲۵۸ — قبلاً select همیشه اولین گزینه را می‌گرفت و «default کانفیگ»
     * نادیده می‌ماند؛ نتیجه: ابزارک «شگفت‌انگیز» با source=newest به‌جای
     * source=special ساخته می‌شد (و only_special/only_discount=yes به‌جای no)
     * و در فرانت فقط ۱ محصول نمایش داده می‌شد.
     */
    protected function initOptionValuesForNew(string $key): void
    {
        $this->optionValues = [];
        $this->fileUploads = [];

        $template = WidgetTemplateRegistry::findConfigForPage($this->widgetPage(), $key);

        if (! $template || empty($template['options'])) {
            return;
        }

        foreach ($template['options'] as $option) {
            $optionKey = $option['key'];

            if (in_array($option['input-type'], ['post_categories', 'product_categories'], true)) {
                $this->optionValues[$optionKey] = [];
            } elseif ($option['input-type'] === 'select') {
                // فاز ۱۸۹ — گارد ساختار آیتم‌های select (آرایه‌ی تخت هم پشتیبانی می‌شود)
                $items = collect($option['options'] ?? [])
                    ->map(fn ($item) => is_array($item) ? $item : ['value' => $item, 'title' => $item])
                    ->values();

                $firstValue = $items->first()['value'] ?? null;

                /* فاز ۲۵۸ — default کانفیگ ملاک است؛ فقط اگر بین گزینه‌ها نبود
                   (یا default اصلاً تعریف نشده بود) به اولین گزینه برمی‌گردیم */
                $default = array_key_exists('default', $option)
                    ? WidgetTemplateRegistry::scalarOrNull($option['default'])
                    : null;

                $exists = $items->contains(fn ($item) => (string) ($item['value'] ?? '') === (string) $default);

                $this->optionValues[$optionKey] = ($default !== null && $exists)
                    ? $default
                    : WidgetTemplateRegistry::scalarOrNull($firstValue);
            } elseif ($option['input-type'] !== 'file') {
                $this->optionValues[$optionKey] = WidgetTemplateRegistry::scalarOrNull($option['default'] ?? '');
            }
        }
    }

    /** template متناظر با کلید جاری (هر کامپوننت پیاده‌سازی می‌کند) */
    abstract protected function templateForCurrentKey(): ?array;

    /** صفحه‌ی ابزارک ('home' یا 'posts') — برای دسته‌بندی‌ها و registry */
    abstract public function widgetPage(): string;

    /* ================================================================
     *  فرم → آرایه options (پورت getRequestOptions قدیمی)
     * ================================================================ */

    protected function getRequestOptions(array $template, Widget $widget): array
    {
        $options = [];

        foreach ($template['options'] as $index => $option) {
            $optionKey = $option['key'];

            switch ($option['input-type']) {
                case 'input': {
                    $options[$index]['input-type'] = $option['input-type'];
                    $options[$index]['key'] = $optionKey;
                    $options[$index]['value'] = $this->optionValues[$optionKey] ?? null;
                    break;
                }

                case 'file': {
                    if (! file_exists(public_path('/uploads/widgets'))) {
                        Storage::disk('public')->makeDirectory('/uploads/widgets');
                    }

                    $file = $this->fileUploads[$optionKey] ?? null;

                    if ($file) {
                        $name = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
                        $path = $file->storeAs('widgets', $name);
                        $options[$index]['value'] = '/uploads/' . $path;
                    } else {
                        // بدون آپلود جدید → نگه‌داشتن مقدار قبلی
                        $options[$index]['value'] = $widget->option($optionKey);
                    }

                    $options[$index]['input-type'] = $option['input-type'];
                    $options[$index]['key'] = $optionKey;

                    break;
                }

                case 'select': {
                    $options[$index]['input-type'] = $option['input-type'];
                    $options[$index]['key'] = $optionKey;
                    $options[$index]['value'] = $this->optionValues[$optionKey] ?? null;
                    break;
                }

                case 'post_categories':
                case 'product_categories': {
                    $options[$index]['input-type'] = $option['input-type'];
                    $options[$index]['key'] = $optionKey;
                    $options[$index]['value'] = $this->optionValues[$optionKey] ?? null;
                    break;
                }
            }
        }

        return $options;
    }

    /* ================================================================
     *  ذخیره options (پورت saveWidgetOptions قدیمی)
     *  categories → value='on'/'off' + sync پیوت
     * ================================================================ */

    protected function saveWidgetOptions(Widget $widget, array $options): void
    {
        foreach ($options as $option) {
            switch ($option['input-type']) {
                case 'post_categories':
                case 'product_categories': {
                    $value = is_array($option['value']) && ! empty($option['value']) ? 'on' : 'off';

                    $insertedOption = $widget->options()->create([
                        'key'   => $option['key'],
                        'value' => $value,
                    ]);

                    $insertedOption->categories()->sync(is_array($option['value']) ? $option['value'] : []);

                    break;
                }

                default: {
                    // فاز ۱۸۹ — آخرین خط دفاع: هیچ آرایه‌ای به ستون value دیتابیس نرسد؛
                    // insert آرایه = خطای «Array to string conversion»
                    $widget->options()->create([
                        'key'   => $option['key'],
                        'value' => is_array($option['value'])
                            ? json_encode($option['value'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                            : $option['value'],
                    ]);
                }
            }
        }
    }

    /* ================================================================
     *  اعتبارسنجی options (پورت Validator::make($request->options, rules))
     *  + شبیه‌سازی submit فرم HTML برای فیلدهای خالی
     * ================================================================ */

    /**
     * آماده‌سازی + اعتبارسنجی optionValues با rules قالب.
     * خروجی: آرایه خطاها به شکل ['optionValues.KEY' => message] (خالی = معتبر).
     */
    protected function validateOptionValues(array $template): array
    {
        // شبیه‌سازی submit فرم قدیمی: همه optionها مثل فرم HTML مقدار می‌گیرند
        foreach (($template['options'] ?? []) as $option) {
            $optionKey = $option['key'];

            if ($option['input-type'] === 'select' && (($this->optionValues[$optionKey] ?? '') === '')) {
                // فاز ۱۸۹ — گارد ساختار آیتم اول select + هرگز آرایه در optionValues ننشیند
                $firstItem = is_array($option['options'][0] ?? null) ? $option['options'][0] : null;
                $this->optionValues[$optionKey] = WidgetTemplateRegistry::scalarOrNull($firstItem['value'] ?? null);
            } elseif ($option['input-type'] === 'input' && ! array_key_exists($optionKey, $this->optionValues)) {
                $this->optionValues[$optionKey] = WidgetTemplateRegistry::scalarOrNull($option['default'] ?? null);
            }
        }

        $validator = \Illuminate\Support\Facades\Validator::make($this->optionValues, $template['rules'] ?? []);

        if ($validator->fails()) {
            return collect($validator->errors()->toArray())
                ->mapWithKeys(fn ($messages, $optionKey) => ['optionValues.' . $optionKey => $messages[0]])
                ->all();
        }

        return [];
    }

    /* ================================================================
     *  لاگ تغییرات (پورت ساختار activity log قدیمی)
     * ================================================================ */

    protected function formatOptionValue($optionKey, $value)
    {
        if (is_null($value)) {
            return 'خالی';
        }

        if (is_array($value)) {
            if (empty($value)) {
                return 'هیچ موردی انتخاب نشده';
            }

            if ($optionKey === 'post_categories' || $optionKey === 'product_categories') {
                try {
                    $categoryNames = [];
                    $categories = Category::query()->whereIn('id', $value)->get();

                    foreach ($categories as $category) {
                        if (isset($category->title) && $category->title) {
                            $categoryNames[] = $category->title;
                        } elseif (isset($category->name) && $category->name) {
                            $categoryNames[] = $category->name;
                        } else {
                            $categoryNames[] = "#{$category->id}";
                        }
                    }

                    return ! empty($categoryNames) ? implode('، ', $categoryNames) : implode('، ', $value);
                } catch (\Exception) {
                    return implode('، ', $value);
                }
            }

            /* فاز ۲۰۳ — اعضای تودرتو (مثل اسلایدها) به JSON خوانا تبدیل می‌شوند
               تا implode روی آرایهٔ درون آرایه، خطای «Array to string» ندهد */
            return implode('، ', array_map(function ($item) {
                return is_array($item)
                    ? json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                    : (string) $item;
            }, $value));
        }

        if (is_bool($value)) {
            return $value ? 'بله' : 'خیر';
        }

        return $value ?: 'خالی';
    }

    protected function getOptionFieldTitle(string $optionKey): string
    {
        $titles = [
            'title'            => 'عنوان',
            'link'             => 'لینک',
            'link_title'       => 'عنوان لینک',
            'limit'            => 'تعداد نمایش',
            'order_by'         => 'ترتیب نمایش',
            'sort_by'          => 'مرتب‌سازی بر اساس',
            'show_more'        => 'نمایش دکمه بیشتر',
            'show_pagination'  => 'نمایش صفحه‌بندی',
            'ordering'         => 'ترتیب نمایش',
            'background_color' => 'رنگ پس‌زمینه',
            'text_color'       => 'رنگ متن',
            'button_text'      => 'متن دکمه',
            'button_link'      => 'لینک دکمه',
            'image'            => 'تصویر',
            'image_mobile'     => 'تصویر موبایل',
            'banner_link'      => 'لینک بنر',
            'alt_text'         => 'متن جایگزین تصویر',
            'slides'           => 'اسلایدها',
            'autoplay'         => 'پخش خودکار',
            'autoplay_speed'   => 'سرعت پخش خودکار',
            'dots'             => 'نقاط ناوبری',
            'arrows'           => 'فلش‌های ناوبری',
            'post_categories'    => 'دسته‌بندی‌های مقالات',
            'product_categories' => 'دسته‌بندی‌های محصولات',
            'product_ids'      => 'محصولات خاص',
            'show_price'       => 'نمایش قیمت',
            'show_rating'      => 'نمایش امتیاز',
            'show_quick_view'  => 'نمایش دکمه مشاهده سریع',
            'post_ids'         => 'مقالات خاص',
            'show_excerpt'     => 'نمایش خلاصه',
            'show_author'      => 'نمایش نویسنده',
            'show_date'        => 'نمایش تاریخ',
            'banner_position'  => 'موقعیت بنر',
            'banner_width'     => 'عرض بنر',
            'banner_height'    => 'ارتفاع بنر',
            'number'           => 'تعداد استوری',
            'group'            => 'گروه',
        ];

        return $titles[$optionKey] ?? str_replace('_', ' ', $optionKey);
    }

    /** عکس فوری options قبل از بازنویسی (برای لاگ) */
    protected function snapshotWidgetOptions(Widget $widget): array
    {
        $old = [];

        foreach ($widget->options as $option) {
            $old[$option->key] = in_array($option->key, ['post_categories', 'product_categories'], true)
                ? $option->categories->pluck('id')->toArray()
                : $option->value;
        }

        return $old;
    }

    /** مقایسه options قبل/بعد و ساخت آرایه تغییرات (برای لاگ) */
    protected function widgetOptionChanges(Widget $widget, array $oldOptions): array
    {
        $widget->refresh();

        $newOptions = [];

        foreach ($widget->options as $option) {
            $newOptions[$option->key] = in_array($option->key, ['post_categories', 'product_categories'], true)
                ? $option->categories->pluck('id')->toArray()
                : $option->value;
        }

        $changes = [];
        $allKeys = array_unique(array_merge(array_keys($oldOptions), array_keys($newOptions)));

        foreach ($allKeys as $optionKey) {
            $oldValue = $oldOptions[$optionKey] ?? null;
            $newValue = $newOptions[$optionKey] ?? null;

            if ($oldValue != $newValue) {
                $changes[$optionKey] = [
                    'old'   => $this->formatOptionValue($optionKey, $oldValue),
                    'new'   => $this->formatOptionValue($optionKey, $newValue),
                    'title' => $this->getOptionFieldTitle($optionKey),
                ];
            }
        }

        return $changes;
    }

    /** ثبت لاگ یکسان با ساختار قدیمی */
    protected function logWidgetActivity(Widget $widget, array $allChanges, string $actionLabel, string $pageLabel): void
    {
        if (empty($allChanges)) {
            return;
        }

        $adminName = auth('adminPanel')->user()?->full_name ?? auth('adminPanel')->user()?->name ?? 'مدیر';
        $changeDetails = [];

        /* فاز ۲۰۳ — ریشهٔ خطای «Array to string conversion» در اولین ذخیره:
           $allChanges علاوه بر تغییرات تخت (title/is_active/ordering)،
           کلید «options» را هم دارد که خودش لایه‌ای تودرتو است
           (کلیدها = نام گزینه‌ها؛ هر عضو = آرایهٔ title/old/new).
           اگر یکی از گزینه‌ها دقیقاً «title» نام داشت، آرایهٔ آن در
           رشتهٔ درون‌یابی می‌شد و خطا می‌داد. پیمایش بازگشتی ساختار را
           درست باز می‌کند و مقادیر آرایه‌ای هم به رشتهٔ امن تبدیل می‌شوند. */
        $this->collectWidgetChangeLines($allChanges, $changeDetails);

        $logMessage = "مدیر {$adminName} ابزارک {$pageLabel} «{$widget->title}» را ویرایش کرد: " . implode('، ', $changeDetails);

        activity()
            ->performedOn($widget)
            ->causedBy(auth('adminPanel')->user())
            ->withProperties([
                'action'       => $actionLabel,
                'widget_title' => $widget->title,
                'widget_id'    => $widget->id,
                'page'         => $this->widgetPage(),
                'changes'      => $allChanges,
                'ip'           => request()->ip(),
            ])
            ->log($logMessage);
    }

    /**
     * تبدیل امن مقدار تغییر به رشته (برای درون‌یابی در متن لاگ).
     * آرایه‌های تخت با «،» به هم می‌چسبند؛ اعضای تودرتو به JSON خوانا می‌روند.
     */
    protected function widgetChangeValueToString($value): string
    {
        if (is_null($value)) {
            return 'خالی';
        }

        if (is_bool($value)) {
            return $value ? 'بله' : 'خیر';
        }

        if (is_array($value)) {
            if (empty($value)) {
                return 'هیچ موردی';
            }

            $parts = array_map(function ($item) {
                if (is_array($item)) {
                    return json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }

                return (string) $item;
            }, $value);

            return implode('، ', $parts);
        }

        return (string) $value;
    }

    /**
     * پیمایش بازگشتی ساختار تغییرات؛ هم ساختار تخت (title/old/new)
     * و هم لایهٔ تودرتو (options => [key => [title/old/new]]) را پوشش می‌دهد.
     */
    protected function collectWidgetChangeLines(array $changes, array &$out): void
    {
        foreach ($changes as $change) {
            if (! is_array($change)) {
                continue;
            }

            $isFlatChange = isset($change['title'])
                && ! is_array($change['title'])
                && array_key_exists('old', $change)
                && array_key_exists('new', $change);

            if ($isFlatChange) {
                $out[] = "{$change['title']} از «{$this->widgetChangeValueToString($change['old'])}» به «{$this->widgetChangeValueToString($change['new'])}»";

                continue;
            }

            $this->collectWidgetChangeLines($change, $out);
        }
    }
}
