<?php

namespace App\Livewire\Admin\Sliders;

use App\Models\Slider;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * فرم ایجاد/ویرایش اسلایدر — پورت ۱:۱ SliderController@store/update (+validateSlider با همان پیام‌های فارسی).
 *
 * تصویر مثل پنل قدیمی از File Manager سایت انتخاب می‌شود (input مخفی رشته‌ای →
 * در قدیمی window.open('/file-manager/fm-button') و callbackی fmSetLink)؛
 * در پنل جدید همان تجربه داخل مودال iframe ارائه می‌شود. مقدار = مسیر/URL رشته‌ای.
 * در ویرایش، بدون انتخاب تصویر جدید، تصویر قبلی حفظ می‌گردد (مثل قدیمی).
 */
#[Layout('admin-panel::layout')]
#[Title('فرم اسلایدر')]
class SliderForm extends Component
{
    public ?Slider $slider = null;

    public bool $isEditing = false;

    /* ---------------- فیلدهای فرم (پورت store/update) ---------------- */

    /** تصویر به‌صورت مسیر/URL رشته‌ای از File Manager سایت (پورت دقیق قدیمی) */
    public string $image = '';

    public array $pages = [];

    /** فاز ۲۵۵ — صفحه‌های هدف صفحه‌ساز (خالی = همهٔ صفحه‌ها) */
    public array $widgetPageIds = [];

    public array $groups = [];

    /**
     * فاز ۴ — مقادیر شخصی‌سازی هر گروه نمایش (فیلدهای بازشده با تیک‌خوردن گروه).
     * ساختار: ['hero_slider' => ['btn1_url' => '/products', ...]]
     * فقط مقادیر گروه‌های فعلاً انتخاب‌شده و فقط کلیدهای معتبر کاتالوگ قالب ذخیره می‌شوند.
     */
    public array $groupSettings = [];

    public string $title = '';

    public string $motionTitle = '';

    public string $link = '';

    public ?string $description = null;

    public bool $published = true;

    /* ============================ دسترسی + Mount ============================ */

    public function mount(?Slider $slider = null): void
    {
        if ($slider && $slider->exists) {
            auth('adminPanel')->user()?->can('sliders.update') ?: abort(403);

            $this->slider = $slider;
            $this->isEditing = true;

            // پیش‌بارگذاری (مثل فرم edit قدیمی)
            $this->pages = $slider->pages ?: [];
            $this->widgetPageIds = array_map('intval', $slider->widget_page_ids ?: []);
            $this->groups = $slider->groups ?: [];
            $this->groupSettings = $slider->group_settings ?: [];
            $this->title = (string) $slider->title;
            $this->motionTitle = (string) $slider->motionTitle;
            $this->link = (string) $slider->link;
            $this->description = $slider->description;
            $this->published = (bool) $slider->published;
            $this->image = (string) ($slider->image ?? '');
        } else {
            auth('adminPanel')->user()?->can('sliders.create') ?: abort(403);
        }
    }

    /* ============================ مراجع ============================ */

    /** کاتالوگ صفحات با لیبل فارسی از خود مدل (پورت _pages_section قدیمی) */
    #[Computed]
    public function pageOptions(): array
    {
        return Slider::availablePages();
    }

    /** کاتالوگ گروه‌ها با لیبل/ابعاد فارسی از خود مدل (پورت _checkbox_grid قدیمی) */
    #[Computed]
    public function groupOptions(): array
    {
        return Slider::availableGroups();
    }

    /**
     * فاز ۴ — فیلدهای شخصی‌سازی گروه‌های نمایش از کاتالوگ قالب فعال.
     * خروجی: [groupKey => ['label' => .., 'fields' => [...], 'iconOptions' => [...]]]
     * فقط گروه‌هایی که خود قالب برایشان fields تعریف کرده اینجا هستند؛
     * قالب‌های بدون شخصی‌سازی، پنل اضافه‌ای در فرم نمی‌بینند.
     */
    #[Computed]
    public function fieldGroups(): array
    {
        $out = [];

        foreach ($this->groupOptions as $groupKey => $group) {
            if (! empty($group['fields'])) {
                $out[$groupKey] = $group;
            }
        }

        return $out;
    }

    /** فاز ۲۵۵ — صفحه‌های ابزارکِ قالب فعال (برای «صفحه‌های هدف صفحه‌ساز») */
    #[Computed]
    public function widgetPageOptions(): array
    {
        return Slider::widgetPageOptions();
    }

    /** فاز ۲۵۵ — همان فهرست، گروه‌بندی‌شده بر اساس نوع صفحه برای رندر فرم */
    #[Computed]
    public function widgetPagesGrouped(): array
    {
        return Slider::widgetPageOptionsGrouped();
    }

    /* ---------------- صفحه‌های هدف صفحه‌ساز (فاز ۲۵۵) ---------------- */

    public function selectAllWidgetPages(): void
    {
        $this->widgetPageIds = array_keys($this->widgetPageOptions);
    }

    public function clearWidgetPages(): void
    {
        $this->widgetPageIds = [];
    }

    /* ---------------- دکمه‌های «انتخاب همه / پاک کردن» (پورت sk-mini-btn قدیمی) ---------------- */

    public function selectAllPages(): void
    {
        $this->pages = array_keys($this->pageOptions);
    }

    public function clearPages(): void
    {
        $this->pages = [];
    }

    public function selectAllGroups(): void
    {
        $this->groups = array_keys($this->groupOptions);
    }

    public function clearGroups(): void
    {
        $this->groups = [];
    }

    /* ============================ اعتبارسنجی (پورت ۱:۱ validateSlider) ============================ */

    protected function rules(): array
    {
        // فاز ۲۴۵ — اسلایدر «صفحه اصلی فروشندگان» مستقل از گروه رندر می‌شود؛
        // وقتی تنها صفحهٔ انتخابی sellers است، «گروه‌های نمایش» اختیاری می‌شود.
        // اگر صفحه‌ای مثل home/posts هم انتخاب شده باشد، گروه همچنان الزامی است
        // چون جایگاه رندر آن صفحات با گروه مشخص می‌شود.
        $needsGroup = ! empty(array_diff($this->pages ?: [], ['sellers']));

        return [
            // قدیمی: 'image' => 'required|max:2048' (رشته‌ای از File Manager)
            'image'         => $this->isEditing ? 'nullable|string|max:2048' : 'required|string|max:2048',
            'pages'         => 'required|array|min:1',
            'pages.*'       => 'required|string|in:'.implode(',', array_keys(Slider::availablePages())),
            'groups'        => $needsGroup ? 'required|array|min:1' : 'nullable|array',
            'groups.*'      => 'required|string|in:'.implode(',', array_keys(Slider::availableGroups())),
            /* فاز ۲۵۵ — صفحه‌های هدف صفحه‌ساز: اختیاری؛ فقط شناسه‌های معتبر همین قالب */
            'widgetPageIds' => 'nullable|array',
            'widgetPageIds.*' => 'integer|distinct',
            'title'         => 'nullable|string|max:255',
            'motionTitle'   => 'nullable|string|max:255',
            'link'          => 'nullable|string|max:500',
            'description'   => 'nullable|string',
            'published'     => 'boolean',
        ];
    }

    protected function messages(): array
    {
        return [
            'image.required'  => 'انتخاب تصویر اسلایدر الزامی است.',
            'image.max'       => 'آدرس تصویر اسلایدر معتبر نیست.',
            'pages.required'  => 'انتخاب حداقل یک صفحه الزامی است.',
            'pages.min'       => 'باید حداقل یک صفحه را انتخاب کنید.',
            'pages.*.in'      => 'صفحه‌ی انتخاب شده معتبر نیست.',
            'groups.required' => 'انتخاب حداقل یک گروه الزامی است.',
            'groups.min'      => 'باید حداقل یک گروه را انتخاب کنید.',
            'groups.*.in'     => 'گروه انتخاب شده معتبر نیست.',
            'widgetPageIds.*.integer' => 'صفحهٔ صفحه‌ساز انتخاب‌شده معتبر نیست.',
            'widgetPageIds.*.distinct' => 'یک صفحهٔ صفحه‌ساز دوبار انتخاب شده است.',
        ];
    }

    /* ============================ ذخیره (پورت ۱:۱ store/update) ============================ */

    public function save(): void
    {
        if ($this->isEditing) {
            auth('adminPanel')->user()?->can('sliders.update') ?: abort(403);
        } else {
            auth('adminPanel')->user()?->can('sliders.create') ?: abort(403);
        }

        try {
            $this->validate();
        } catch (ValidationException $e) {
            $first = collect($e->errors())->flatten()->first();

            $this->dispatch('toast', message: $first ?? 'لطفا خطاهای فرم را برطرف کنید.', type: 'error');

            throw $e;
        }

        // قدیمی روی ConvertEmptyStringsToNull تکیه داشت → خالی‌ها null ذخیره شوند

        /* فاز ۴ — پالایش شخصی‌سازی گروه‌ها: فقط گروه‌های فعلاً تیک‌خورده،
           فقط کلیدهای معتبرِ تعریف‌شده در کاتالوگ قالب فعال؛ گروه بدون فیلد یا
           بدون هیچ مقدار پرشده ذخیره نمی‌شود (null = بدون شخصی‌سازی). */
        $cleanSettings = [];
        foreach ($this->fieldGroups as $gKey => $gDef) {
            if (! in_array($gKey, $this->groups, true)) {
                continue;
            }

            $submitted = is_array($this->groupSettings[$gKey] ?? null) ? $this->groupSettings[$gKey] : [];
            $values = [];
            foreach ($gDef['fields'] as $field) {
                $fieldKey = $field['key'] ?? null;
                if (! $fieldKey) {
                    continue;
                }
                $value = trim((string) ($submitted[$fieldKey] ?? ''));
                if ($value !== '') {
                    $values[$fieldKey] = $value;
                }
            }

            if ($values !== []) {
                $cleanSettings[$gKey] = $values;
            }
        }

        $payload = [
            'title'           => $this->title ?: null,
            'pages'           => $this->pages,
            'groups'          => $this->groups,
            /* فاز ۴ — شخصی‌سازی اختصاصی هر گروه نمایش (فیلدهای بازشده در فرم) */
            'group_settings'  => $cleanSettings ?: null,
            /* فاز ۲۵۵ — صفحه‌های هدف صفحه‌ساز؛ خالی = null یعنی همهٔ صفحه‌ها؛
               فقط شناسه‌های متعلق به قالب فعلی پذیرفته می‌شود */
            'widget_page_ids' => collect($this->widgetPageIds)
                ->map(fn ($id) => (int) $id)
                ->filter(fn ($id) => isset($this->widgetPageOptions[$id]))
                ->values()
                ->all() ?: null,
            'link'            => $this->link ?: null,
            'motionTitle'     => $this->motionTitle ?: null,
            'description'     => $this->description ?: null,
            'published'       => $this->published,
            'lang'            => app()->getLocale(), // مثل store/update قدیمی
            // پورت دقیق قدیمی: 'image' => $request->image (رشته‌ای از File Manager)
            'image'           => $this->image ?: null,
        ];

        if ($this->isEditing) {
            $this->slider->update($payload);

            session()->flash('np-toast', ['type' => 'success', 'message' => 'اسلایدر با موفقیت ویرایش شد.']);
        } else {
            // انحراف مستند: قدیمی ordering را null می‌گذاشت (اسلایدر جدید بالای لیست می‌پرید)؛
            // برای سازگاری با مرتب‌سازی ۱..n، انتهای لیست قرار می‌گیرد.
            $payload['ordering'] = (int) Slider::max('ordering') + 1;

            Slider::create($payload);

            session()->flash('np-toast', ['type' => 'success', 'message' => 'اسلایدر با موفقیت ایجاد شد.']);
        }

        $this->redirectIntended(route('np.sliders.index', absolute: false), navigate: true);
    }

    /* ---------------- نمایش ---------------- */

    public function render()
    {
        return view('admin-panel::livewire.admin.sliders.slider-form');
    }
}
