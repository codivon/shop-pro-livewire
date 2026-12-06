<?php

namespace App\Livewire\Admin\Themes;

use App\Models\Option;
use App\Models\WidgetPage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * تنظیمات قالب — فاز ۲۵۵ «تنظیمات بر اساس صفحه‌های صفحه‌ساز»
 * ---------------------------------------------------------------------------
 * بازطراحی بر اساس درخواست کاربر: تنظیمات قالب دیگر فقط سراسری نیست؛
 *   • زمینهٔ «مشترک» = تنظیمات پیش‌فرض همهٔ صفحه‌ها (مثل قبل؛ کلیدهای dt_* سراسری)
 *   • برای هر «صفحهٔ ابزارک» قالب فعال (/admin/widgets) می‌توان تنظیمات اختصاصی
 *     ذخیره کرد؛ کلیدها با پیشوند «wp{id}:» در جدول options می‌نشینند.
 *   • فرانت: تم‌ها با front_widget_page_context($id) زمینهٔ صفحهٔ فعال را ثبت
 *     می‌کنند و option() خودکار «اختصاصیِ صفحه → مشترک» را می‌خواند.
 *   • «کپی تنظیمات از…» صفحهٔ تازه را مثل صفحهٔ قبلی پر می‌کند تا ادمین همهٔ
 *     تنظیمات را دوباره تغییر ندهد.
 *   • ذخیرهٔ صفحه = فقط فیلدهای «متفاوت با مشترک» به‌صورت اختصاصی ذخیره می‌شوند
 *     (بقیه از مشترک ارث می‌برند) و بازگشت به ارث‌بری با یک دکمه انجام می‌شود.
 *
 * کارت‌های اختصاصی قالب (input-type=custom مثل سازندهٔ پوسته/نوار هدر تم ویترین)
 * ذخیرهٔ مستقل خودشان را دارند و همچنان مشترک/سراسری می‌مانند (محدودیت مستندشده).
 */
#[Title('تنظیمات قالب')]
class ThemeSettings extends Component
{
    /**
     * مقادیر تنظیمات (input/select/editor/inline-editor/file) — کلیدها عیناً کلیدهای options قالب.
     * : فیلدهای file هم مثل بقیه یک «مسیر رشته‌ای» هستند که با انتخابگر رسانه
     * (File Manager سایت) پر می‌شود — مطابق درخواست «تصاویر از فایل‌های خود سایت».
     */
    public array $settings = [];

    /**
     * فاز ۲۵۵ — زمینهٔ فعلی ویرایش: null = مشترک (پیش‌فرض همهٔ صفحه‌ها)؛
     * عدد = شناسهٔ صفحهٔ ابزارکِ قالب فعال (ذخیره با پیشوند wp{id}:).
     * (untyped — مقدار خراب در selectContext نرمال می‌شود.)
     */
    public $context = null;

    /** فاز ۲۵۵ — کلیدهایی که در همین زمینه «اختصاصی صفحه» ذخیره شده‌اند (برای نشانِ فیلدها) */
    public array $overriddenKeys = [];

    /** فاز ۲۵۵ — مودال «کپی تنظیمات از…» */
    public bool $showCopyModal = false;

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        // پیش‌بارگذاری مقادیر زمینهٔ مشترک (رفتار قبلی)
        $this->loadSettings();
    }

    /** فیلدهای تنظیمات قالب فعال (config('front.settings.fields')) */
    public function settingsFields(): array
    {
        return config('front.settings.fields', []);
    }

    /* ================================================================
     * فاز ۲۵۵ — زمینه‌های تنظیمات (مشترک + صفحه‌های صفحه‌ساز قالب فعال)
     * ================================================================ */

    /**
     * فهرست زمینه‌ها: اول «مشترک»، بعد صفحه‌های ابزارک قالب فعال (home سپس posts)
     * همراه با تعداد تنظیمات اختصاصی هر صفحه برای نشان روی کارت‌ها.
     */
    #[Computed]
    public function settingsContexts(): array
    {
        $contexts = [
            [
                'id'         => null,
                'type'       => 'common',
                'title'      => 'مشترک (پیش‌فرض)',
                'subtitle'   => 'همهٔ صفحه‌هایی که تنظیم اختصاصی ندارند',
                'overridden' => 0,
            ],
        ];

        $pages = $this->activeThemePages();
        $counts = $this->pageOverrideCounts();

        foreach ($pages as $wp) {
            $contexts[] = [
                'id'         => (int) $wp->id,
                'type'       => (string) $wp->page,
                'title'      => (string) $wp->title,
                'subtitle'   => WidgetPage::pageLabel((string) $wp->page),
                'overridden' => $counts[(int) $wp->id] ?? 0,
            ];
        }

        return $contexts;
    }

    /** صفحه‌های ابزارک قالب فعال (گارد کامل جدول/کلاس — هسته‌های قدیمی امن بمانند) */
    private function activeThemePages()
    {
        try {
            if (! class_exists(WidgetPage::class)
                || ! \Illuminate\Support\Facades\Schema::hasTable('widget_pages')) {
                return collect();
            }
        } catch (\Throwable $e) {
            return collect();
        }

        return WidgetPage::query()
            ->where('theme', current_theme_name())
            ->orderBy('page')
            ->orderBy('title')
            ->get();
    }

    /** تعداد تنظیمات اختصاصی («wp{id}:») هر صفحه — با یک کوئری */
    private function pageOverrideCounts(): array
    {
        try {
            $counts = [];

            Option::query()
                ->where('option_name', 'like', 'wp%:%')
                ->pluck('option_name')
                ->each(function ($name) use (&$counts) {
                    if (preg_match('/^wp(\d+):/', (string) $name, $m)) {
                        $id = (int) $m[1];
                        $counts[$id] = ($counts[$id] ?? 0) + 1;
                    }
                });

            return $counts;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** برچسب زمینهٔ فعلی (برای لاگ/توست/نوار ذخیره) */
    public function contextLabel(): string
    {
        if ($this->context === null) {
            return 'مشترک (پیش‌فرض)';
        }

        foreach ($this->settingsContexts as $ctx) {
            if ($ctx['id'] !== null && (int) $ctx['id'] === (int) $this->context) {
                return 'صفحه «'.$ctx['title'].'»';
            }
        }

        return 'نامشخص';
    }

    /** آیا زمینهٔ فعلی یک صفحهٔ ابزارک است؟ */
    public function isPageContext(): bool
    {
        return $this->context !== null;
    }

    /** تغییر زمینهٔ ویرایش (null = مشترک) — مقدار خراب امن به مشترک برمی‌گردد */
    public function selectContext($id = null): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        if ($id !== null && $id !== '') {
            $valid = false;

            foreach ($this->settingsContexts as $ctx) {
                if ($ctx['id'] !== null && (int) $ctx['id'] === (int) $id) {
                    $valid = true;
                    break;
                }
            }

            $this->context = $valid ? (int) $id : null;
        } else {
            $this->context = null;
        }

        $this->showCopyModal = false;
        $this->loadSettings();
    }

    /**
     * فاز ۲۵۵ — بارگذاری مقادیر زمینهٔ فعلی:
     * مشترک = مقدار سراسری؛ صفحه = اختصاصیِ صفحه و اگر نبود ارث از مشترک
     * (فیلدهای ارث‌برده در UI با نشانِ «از مشترک» مشخص می‌شوند).
     */
    private function loadSettings(): void
    {
        $ctx = $this->isPageContext() ? (int) $this->context : null;
        $this->overriddenKeys = [];

        foreach ($this->settingsFields() as $setting) {
            $type = $setting['input-type'] ?? '';

            if (! in_array($type, ['input', 'editor', 'inline-editor', 'select', 'file'], true)) {
                continue;
            }

            $key = $setting['key'];

            if ($ctx !== null) {
                $pageValue = option('wp'.$ctx.':'.$key, null);

                if ($pageValue !== null && $pageValue !== '') {
                    $this->settings[$key] = (string) $pageValue;
                    $this->overriddenKeys[] = $key;
                } else {
                    $this->settings[$key] = (string) option($key);
                }
            } else {
                $this->settings[$key] = (string) option($key);
            }
        }
    }

    /* ================================================================
     * فاز ۲۵۵ — کپی تنظیمات از زمینهٔ دیگر (صفحهٔ تازه مثل صفحهٔ قبل)
     * ================================================================ */

    public function openCopyModal(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        if (! $this->isPageContext()) {
            $this->dispatch('toast', message: 'کپی تنظیمات فقط برای صفحه‌های صفحه‌ساز است؛ اول یک صفحه را انتخاب کنید.', type: 'error');

            return;
        }

        $this->showCopyModal = true;
    }

    /** مقادیر مؤثر زمینهٔ مبدأ (اختصاصی صفحه → مشترک) برای پر کردن فرم */
    public function copyFrom($source = null): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        if (! $this->isPageContext()) {
            $this->dispatch('toast', message: 'کپی تنظیمات فقط برای صفحه‌های صفحه‌ساز است.', type: 'error');

            return;
        }

        $sourceId = ($source !== null && $source !== '') ? (int) $source : null;

        /* مبدأ باید معتبر باشد (مشترک یا یکی از صفحه‌های همین قالب، غیر از خودش) */
        if ($sourceId !== null && $sourceId === (int) $this->context) {
            $this->dispatch('toast', message: 'مبدأ کپی نمی‌تواند خودِ همین صفحه باشد.', type: 'error');

            return;
        }

        foreach ($this->settingsFields() as $setting) {
            if (! in_array($setting['input-type'] ?? '', ['input', 'editor', 'inline-editor', 'select', 'file'], true)) {
                continue;
            }

            $this->settings[$setting['key']] = (string) front_page_option($sourceId, $setting['key']);
        }

        $this->showCopyModal = false;

        $sourceLabel = $sourceId === null ? 'مشترک (پیش‌فرض)' : $this->pageLabelById($sourceId);

        $this->dispatch('toast', message: 'تنظیمات از «'.$sourceLabel.'» کپی شد — برای اعمال، ذخیره تغییرات را بزنید.', type: 'success');
    }

    /** برچسب فارسی یک صفحهٔ ابزارک بر اساس شناسه */
    private function pageLabelById(int $id): string
    {
        foreach ($this->settingsContexts as $ctx) {
            if ($ctx['id'] !== null && (int) $ctx['id'] === $id) {
                return $ctx['title'];
            }
        }

        return 'صفحه #'.$id;
    }

    /**
     * فاز ۲۵۵ — حذف همهٔ تنظیمات اختصاصی صفحهٔ فعلی → ارث‌بری کامل از مشترک.
     */
    public function resetPageToCommon(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        if (! $this->isPageContext()) {
            return;
        }

        $ctx = (int) $this->context;
        $deleted = front_widget_page_options_delete($ctx);

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->causedBy($admin)
            ->withProperties([
                'action'         => 'تنظیمات اختصاصی صفحه حذف شد',
                'widget_page_id' => $ctx,
                'deleted_count'  => $deleted,
                'ip'             => request()->ip(),
            ])
            ->log("مدیر {$adminName} تنظیمات اختصاصی صفحهٔ «{$this->pageLabelById($ctx)}» را حذف کرد تا از تنظیمات مشترک ارث ببرد");

        $this->loadSettings();

        $this->dispatch('toast', message: 'تنظیمات اختصاصی صفحه حذف شد؛ این صفحه اکنون از تنظیمات مشترک پیروی می‌کند.', type: 'success');
    }

    /* ================================================================
     * ذخیره (پورت ۱:۱ updateSettings قدیمی + گسترش فاز ۲۵۵)
     * ================================================================ */

    public function save(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $this->isPageContext() ? $this->saveForPage() : $this->saveCommon();
    }

    /** ذخیرهٔ زمینهٔ مشترک — دقیقاً رفتار قبلی (کلیدهای سراسری) */
    private function saveCommon(): void
    {
        $allChanges = [];
        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        $settingsFields = $this->settingsFields();

        // عنوان فارسی فیلدهای فایل (برای لاگ)
        $fileFields = [];
        foreach ($settingsFields as $setting) {
            if (isset($setting['input-type']) && $setting['input-type'] === 'file') {
                $fileFields[$setting['key']] = $setting['title'] ?? $setting['key'];
            }
        }

        // ========== بررسی تغییرات همه تنظیمات (شامل مسیر فایل‌های انتخابی از رسانه‌ها) ==========
        $optionChanges = [];
        $fileChanges = [];

        foreach ($this->settings as $key => $value) {
            $oldValue = (string) option($key);

            if ($oldValue == $value) {
                continue;
            }

            $title = $this->getThemeFieldTitle($key, $settingsFields);

            $entry = [
                'old'   => $oldValue ?: 'خالی',
                'new'   => $value ?: 'خالی',
                'title' => $title,
            ];

            if (isset($fileFields[$key])) {
                // فایل جدید: فایل قبلی اگر داخل uploads/themes و متعلق به همین کلید بود حذف می‌شود
                if ($oldValue && str_starts_with($oldValue, '/uploads/themes/') && file_exists(public_path($oldValue))) {
                    @unlink(public_path($oldValue));
                }
                $fileChanges[$key] = $entry;
            } else {
                $optionChanges[$key] = $entry;
            }

            option_update($key, $value);
        }

        if (! empty($fileChanges)) {
            $allChanges['file_selected'] = $fileChanges;
        }

        if (! empty($optionChanges)) {
            $allChanges['option_settings'] = $optionChanges;
        }

        // ========== ثبت لاگ (پورت دقیق) ==========
        $changeDetails = [];

        if (isset($allChanges['file_selected'])) {
            foreach ($allChanges['file_selected'] as $change) {
                $changeDetails[] = "{$change['title']} تغییر کرد";
            }
        }

        if (isset($allChanges['option_settings'])) {
            foreach ($allChanges['option_settings'] as $change) {
                $changeDetails[] = "{$change['title']} از «{$change['old']}» به «{$change['new']}»";
            }
        }

        if (! empty($changeDetails)) {
            $logMessage = "مدیر {$adminName} تنظیمات مشترک قالب را به‌روزرسانی کرد: " . implode('، ', $changeDetails);

            activity()
                ->causedBy($admin)
                ->withProperties([
                    'action'  => 'تنظیمات قالب را به‌روزرسانی کرد',
                    'changes' => $allChanges,
                    'ip'      => request()->ip(),
                ])
                ->log($logMessage);
        }

        // پیش‌بارگذاری مجدد مقادیر
        $this->loadSettings();

        $this->dispatch('toast', message: 'تنظیمات مشترک قالب با موفقیت ذخیره شد.', type: 'success');
    }

    /**
     * ذخیرهٔ زمینهٔ صفحهٔ ابزارک (فاز ۲۵۵):
     * فقط فیلدهای «متفاوت با مشترک» به‌صورت اختصاصی («wp{id}:») ذخیره می‌شوند؛
     * فیلدهایی که به مقدار مشترک برگشته‌اند، از اختصاصی حذف می‌شوند تا ارث‌بری
     * مشترک ادامه یابد (پیش‌فرض = مشترک، درخواست کاربر).
     */
    private function saveForPage(): void
    {
        $ctx = (int) $this->context;
        $prefix = 'wp'.$ctx.':';
        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        $settingsFields = $this->settingsFields();

        $fileFields = [];
        foreach ($settingsFields as $setting) {
            if (isset($setting['input-type']) && $setting['input-type'] === 'file') {
                $fileFields[$setting['key']] = $setting['title'] ?? $setting['key'];
            }
        }

        $savedChanges = [];
        $removedCount = 0;

        foreach ($settingsFields as $setting) {
            if (! in_array($setting['input-type'] ?? '', ['input', 'editor', 'inline-editor', 'select', 'file'], true)) {
                continue;
            }

            $key = $setting['key'];
            $storageKey = $prefix.$key;
            $value = (string) ($this->settings[$key] ?? '');
            $commonValue = (string) option($key);
            $oldPageValue = (string) (option($storageKey, null) ?? '');

            /* فیلد به مقدار مشترک برگشته؟ → حذف اختصاصی (ارث‌بری) */
            if ($value === $commonValue) {
                if ($oldPageValue !== '') {
                    // فایل اختصاصیِ صفحه که دیگر استفاده نمی‌شود حذف می‌شود
                    if ($oldPageValue !== $commonValue
                        && str_starts_with($oldPageValue, '/uploads/themes/')
                        && file_exists(public_path($oldPageValue))) {
                        @unlink(public_path($oldPageValue));
                    }

                    Option::query()
                        ->where('option_name', $storageKey)
                        ->where('lang', app()->getLocale())
                        ->delete();
                    \Illuminate\Support\Facades\Cache::forget('options.'.app()->getLocale().'.'.$storageKey);
                    \Illuminate\Support\Facades\Cache::forget('options.fa.'.$storageKey);
                    $removedCount++;
                }

                continue;
            }

            if ($oldPageValue == $value) {
                continue; // بدون تغییر
            }

            $title = $setting['title'] ?? $key;

            /* فایل اختصاصی قبلی صفحه که جایگزین می‌شود حذف می‌شود */
            if (isset($fileFields[$key])
                && $oldPageValue !== ''
                && $oldPageValue !== $commonValue
                && str_starts_with($oldPageValue, '/uploads/themes/')
                && file_exists(public_path($oldPageValue))) {
                @unlink(public_path($oldPageValue));
            }

            option_update($storageKey, $value);

            $savedChanges[] = [
                'title' => $title,
                'old'   => $oldPageValue !== '' ? $oldPageValue : 'ارث از مشترک ('.($commonValue ?: 'خالی').')',
                'new'   => $value ?: 'خالی',
                'file'  => isset($fileFields[$key]),
            ];
        }

        /* لاگ فعالیت */
        if (! empty($savedChanges) || $removedCount > 0) {
            $details = [];

            foreach ($savedChanges as $change) {
                $details[] = ($change['file'] ? $change['title'].' تغییر کرد' : "{$change['title']} از «{$change['old']}» به «{$change['new']}»");
            }

            if ($removedCount > 0) {
                $details[] = "<span class=\"fa-digits\">{$removedCount}</span> فیلد به ارث‌بری مشترک برگشت";
            }

            activity()
                ->causedBy($admin)
                ->withProperties([
                    'action'         => 'تنظیمات اختصاصی صفحه را به‌روزرسانی کرد',
                    'widget_page_id' => $ctx,
                    'changes'        => $savedChanges,
                    'removed'        => $removedCount,
                    'ip'             => request()->ip(),
                ])
                ->log("مدیر {$adminName} تنظیمات اختصاصی صفحهٔ «{$this->pageLabelById($ctx)}» را به‌روزرسانی کرد: ".implode('، ', $details));
        }

        // پیش‌بارگذاری مجدد + به‌روزرسانی نشانِ فیلدها و شمارندهٔ کارت‌ها
        $this->loadSettings();
        unset($this->settingsContexts);

        $message = ! empty($savedChanges)
            ? 'تنظیمات اختصاصی صفحهٔ «'.$this->pageLabelById($ctx).'» ذخیره شد.'
            : 'تغییری نسبت به تنظیمات مشترک نبود؛ صفحه از تنظیمات مشترک پیروی می‌کند.';

        $this->dispatch('toast', message: $message, type: 'success');
    }

    /**
     * دریافت عنوان فارسی فیلدهای تنظیمات قالب (پورت دقیق getThemeFieldTitle قدیمی)
     */
    private function getThemeFieldTitle($key, $settingsFields)
    {
        foreach ($settingsFields as $setting) {
            if (isset($setting['key']) && $setting['key'] === $key) {
                return $setting['title'] ?? $key;
            }
        }

        // ترجمه فیلدهای رایج
        $titles = [
            // تنظیمات نمایش
            'dt_show_price_change_chart'     => 'نمایش نمودار تغییرات قیمت محصول',
            'show_product_share_links'       => 'نمایش لینک‌های اشتراک‌گذاری محصول',
            'dt_product_reviews_description' => 'متن توضیحات بخش نظرات محصول',

            // تنظیمات پاپ آپ
            'dt_index_popup_image'        => 'تصویر پاپ آپ',
            'dt_index_popup_image_mobile' => 'تصویر پاپ آپ (نسخه موبایل)',
            'dt_index_popup_link'         => 'لینک تصویر پاپ آپ',
            'dt_index_popup_text'         => 'متن پاپ آپ',

            // تنظیمات صفحه تماس
            'dt_show_form_in_contact'            => 'نمایش فرم تماس',
            'dt_show_map_in_contact'             => 'نمایش نقشه در صفحه تماس',
            'dt_show_contact_top_description'    => 'نمایش توضیحات بالای صفحه تماس',
            'dt_show_contact_bottom_description' => 'نمایش توضیحات پایین صفحه تماس',
            'dt_contact_bottom_description'      => 'متن توضیحات پایین صفحه تماس',

            // تنظیمات هدر و فوتر
            'dt_show_top_banner'  => 'نمایش بنر بالای صفحه',
            'dt_show_bottom_banner' => 'نمایش بنر پایین صفحه',
            'dt_header_style'     => 'استایل هدر',
            'dt_footer_style'     => 'استایل فوتر',

            // تنظیمات رنگ
            'dt_primary_color'   => 'رنگ اصلی قالب',
            'dt_secondary_color' => 'رنگ ثانویه قالب',
            'dt_header_color'    => 'رنگ هدر',
            'dt_footer_color'    => 'رنگ فوتر',
        ];

        return $titles[$key] ?? str_replace('_', ' ', $key);
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.themes.settings')
            ->layout('admin-panel::layout');
    }
}
