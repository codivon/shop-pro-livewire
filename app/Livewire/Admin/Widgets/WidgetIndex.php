<?php

namespace App\Livewire\Admin\Widgets;

use App\Models\Category;
use App\Models\Widget;
use App\Models\WidgetOption;
use App\Models\WidgetPage;
use App\Livewire\Admin\Widgets\Concerns\InteractsWithWidgetTemplates;
use App\Services\WidgetTemplateRegistry;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;
use Morilog\Jalali\Jalalian;

#[Title('ابزارک‌ها')]
class WidgetIndex extends Component
{
    use WithFileUploads;
    use InteractsWithWidgetTemplates;

    /** صفحه‌ی ابزارک‌ها: 'home' یا 'posts' (کلاس PostWidgetIndex مقدار posts ست می‌کند) */
    public string $page = 'home';

    /**
     * فاز ۲۴۷ — صفحه‌ساز ابزارک‌ها:
     * null = گام اول (کارت‌های «صفحه‌ها») / عدد = مدیریت ابزارک‌های آن صفحه
     * با کوئری‌استرینگ همگام است (?pageId=3) تا لینک/رفرش حفظ شود.
     * (untyped — مثل WarehouseVariations::productId؛ در mount نرمال می‌شود
     * تا مقدار خراب از URL مثل ?pageId=abc کرش ندهد.)
     */
    #[Url]
    public $pageId = null;

    public ?int $confirmingDelete = null;

    /* ================================================================
     * مودال‌های ایجاد/ویرایش (لیست به‌جای کارت + درگ + مودال)
     * ================================================================ */

    /** مودال انتخاب نوع ابزارک (گرید کارت‌ها) */
    public bool $showTypeModal = false;

    /** مودال مشخصات ابزارک (ایجاد یا ویرایش) */
    public bool $showFormModal = false;

    /** false = ایجاد، true = ویرایش */
    public bool $isModalEditing = false;

    public ?int $modalWidgetId = null;

    public string $modalKey = '';

    public string $modalTitle = '';

    public bool $modalActive = true;

    /** ترتیب نمایش — خالی = آخر لیست */
    public $modalOrdering = '';

    /** مقادیر options — پورت request->options قدیمی */
    public array $optionValues = [];

    /** فایل‌های آپلودی جدید — [option-key => TemporaryUploadedFile] */
    public array $fileUploads = [];

    /* ================================================================
     * فاز ۲۴۷ — وضعیت گام «صفحه‌ها» (کارت‌ها) + بک‌آپ/بازیابی
     * ================================================================ */

    /** مودال ایجاد صفحهٔ جدید */
    public bool $showCreatePageModal = false;

    /** عنوان صفحهٔ جدید (مودال ایجاد) */
    public string $pageTitleInput = '';

    /** مودال تغییر نام صفحه */
    public bool $showRenamePageModal = false;

    public ?int $renamingPageId = null;

    public string $renamePageTitle = '';

    /** id صفحه در مودال تأیید حذف */
    public ?int $confirmingPageDelete = null;

    /** مودال بازیابی از بک‌آپ */
    public bool $showRestoreModal = false;

    /** فایل JSON بک‌آپ */
    public $restoreFile = null;

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        /* انحراف مستند از قدیمی:
         * WidgetController قدیمی در سازنده اگر registry صفحه خالی بود abort(404) می‌کرد؛
         * تصمیم تأییدشده‌ی کارفرما: پنل جدید به‌جای 404 حالت خالی دوستانه رندر می‌کند و
         * وقتی ماژول‌ها (یا config قالب) ویجتی ثبت کنند همان صفحه به‌صورت کامل کار می‌کند.
         */

        // نرمال‌سازی pageId از URL (فقط عدد صحیح مثبت؛ مقدار خراب → کارت‌ها)
        $this->pageId = is_numeric($this->pageId) && (int) $this->pageId > 0
            ? (int) $this->pageId
            : null;

        // صفحهٔ ابزارک نامعتبر از URL (صفحهٔ متعلق به قالب/بخش دیگر) → برگشت به کارت‌ها
        if ($this->pageId !== null && $this->currentWidgetPage() === null) {
            $this->pageId = null;
        }
    }

    /* ================================================================
     *  صفحه (PostWidgetIndex رونویسی می‌کند)
     * ================================================================ */

    public function widgetPage(): string
    {
        return $this->page;
    }

    /* ================================================================
     *  فاز ۲۴۷ — گام «صفحه‌ها» (کارت‌ها)
     * ================================================================ */

    /** عنوان بزرگ گام کارت‌ها */
    public function pagesTitle(): string
    {
        return 'صفحه‌های اصلی';
    }

    /** توضیح زیرعنوان گام کارت‌ها */
    public function pagesSubtitle(): string
    {
        return 'هر کارت یک چیدمان کامل از ابزارک‌هاست؛ روی کارت بزنید تا ابزارک‌های آن صفحه را بچینید. صفحهٔ «فعال» همانی است که در سایت نمایش داده می‌شود.';
    }

    /** صفحهٔ ابزارک باز از URL/کلیک — فقط اگر متعلق به همین بخش/قالب باشد */
    #[Computed]
    public function currentWidgetPage(): ?WidgetPage
    {
        if ($this->pageId === null) {
            return null;
        }

        return WidgetPage::query()
            ->whereKey($this->pageId)
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->first();
    }

    /** کارت‌های صفحه‌های این بخش (home / posts) + شمار ابزارک‌ها */
    #[Computed]
    public function widgetPages()
    {
        return WidgetPage::query()
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->detectLang()
            ->withCount('widgets')
            ->orderByDesc('id')
            ->get();
    }

    /** ورود به مدیریت ابزارک‌های یک صفحه (کلیک روی کارت) */
    public function enterPage(int $pageId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $page = WidgetPage::query()
            ->whereKey($pageId)
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->first();

        if (! $page) {
            $this->dispatch('toast', message: 'صفحهٔ ابزارک یافت نشد.', type: 'error');

            return;
        }

        $this->pageId = $pageId;
    }

    /** بازگشت به کارت‌های صفحه‌ها */
    public function backToPages(): void
    {
        $this->pageId = null;
        $this->confirmingDelete = null;
        $this->closeModals();
    }

    /* ---------------- ایجاد / تغییر نام / فعال‌سازی / حذف صفحه ---------------- */

    public function openCreatePageModal(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->pageTitleInput = '';
        $this->showCreatePageModal = true;
    }

    /** ایجاد صفحهٔ جدید و ورود مستقیم به ابزارک‌هایش */
    public function createPage(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->validate([
            'pageTitleInput' => 'required|string|max:120',
        ], [
            'pageTitleInput.required' => 'عنوان صفحه الزامی است.',
        ], [
            'pageTitleInput' => 'عنوان صفحه',
        ]);

        $theme = get_current_theme()['name'] ?? '';
        $title = trim($this->pageTitleInput);

        // اولین صفحهٔ این بخش به‌صورت خودکار «فعال» می‌شود تا فرانت خالی نماند
        $isFirst = ! WidgetPage::query()
            ->where('page', $this->page)
            ->where('theme', $theme)
            ->detectLang()
            ->exists();

        $page = WidgetPage::create([
            'title'     => $title,
            'page'      => $this->page,
            'theme'     => $theme,
            'lang'      => app()->getLocale(),
            'is_active' => $isFirst,
        ]);

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->performedOn($page)
            ->causedBy($admin)
            ->withProperties([
                'action'   => 'صفحهٔ ابزارک ' . $this->pageLabel() . ' را ایجاد کرد',
                'page_id'  => $page->id,
                'is_active' => $isFirst,
                'ip'       => request()->ip(),
            ])
            ->log("مدیر {$adminName} صفحهٔ ابزارک {$this->pageLabel()} «{$title}» را ایجاد کرد" . ($isFirst ? ' (به‌صورت خودکار فعال شد)' : ''));

        $this->showCreatePageModal = false;
        $this->pageTitleInput = '';
        unset($this->widgetPages);

        $this->dispatch('toast', message: 'صفحهٔ «' . $title . '» ساخته شد' . ($isFirst ? ' و فعال شد.' : '. برای نمایش در سایت از «فعال‌سازی» استفاده کنید.'), type: 'success');

        // ورود مستقیم به ابزارک‌های صفحهٔ تازه‌ساخته
        $this->pageId = $page->id;
    }

    public function openRenamePage(int $pageId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $page = WidgetPage::query()->whereKey($pageId)->where('page', $this->page)->first();

        if (! $page) {
            return;
        }

        $this->renamingPageId = $page->id;
        $this->renamePageTitle = (string) $page->title;
        $this->showRenamePageModal = true;
    }

    public function renamePage(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->validate([
            'renamePageTitle' => 'required|string|max:120',
        ], [
            'renamePageTitle.required' => 'عنوان صفحه الزامی است.',
        ], [
            'renamePageTitle' => 'عنوان صفحه',
        ]);

        $page = WidgetPage::query()->whereKey((int) $this->renamingPageId)->where('page', $this->page)->first();

        if (! $page) {
            $this->dispatch('toast', message: 'صفحهٔ ابزارک یافت نشد.', type: 'error');

            return;
        }

        $oldTitle = $page->title;
        $page->update(['title' => trim($this->renamePageTitle)]);

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->performedOn($page)
            ->causedBy($admin)
            ->withProperties([
                'action' => 'نام صفحهٔ ابزارک را تغییر داد',
                'changes' => ['title' => ['old' => $oldTitle, 'new' => $page->title]],
                'ip'     => request()->ip(),
            ])
            ->log("مدیر {$adminName} نام صفحهٔ ابزارک {$this->pageLabel()} را از «{$oldTitle}» به «{$page->title}» تغییر داد.");

        $this->showRenamePageModal = false;
        $this->renamingPageId = null;
        $this->renamePageTitle = '';
        unset($this->widgetPages, $this->currentWidgetPage);

        $this->dispatch('toast', message: 'نام صفحه با موفقیت تغییر کرد.', type: 'success');
    }

    /** فعال‌سازی صفحه روی سایت (فقط یک صفحه در هر بخش فعال است) */
    public function activatePage(int $pageId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $page = WidgetPage::query()
            ->whereKey($pageId)
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->first();

        if (! $page) {
            $this->dispatch('toast', message: 'صفحهٔ ابزارک یافت نشد.', type: 'error');

            return;
        }

        DB::transaction(function () use ($page) {
            WidgetPage::query()
                ->where('page', $page->page)
                ->where('theme', $page->theme)
                ->where('lang', $page->lang)
                ->whereKeyNot($page->id)
                ->update(['is_active' => false]);

            $page->update(['is_active' => true]);
        });

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->performedOn($page)
            ->causedBy($admin)
            ->withProperties([
                'action'  => 'صفحهٔ ابزارک را روی سایت فعال کرد',
                'page_id' => $page->id,
                'ip'      => request()->ip(),
            ])
            ->log("مدیر {$adminName} صفحهٔ ابزارک {$this->pageLabel()} «{$page->title}» را فعال کرد و اکنون در سایت نمایش داده می‌شود.");

        unset($this->widgetPages, $this->currentWidgetPage);

        $this->dispatch('toast', message: 'صفحهٔ «' . $page->title . '» فعال شد و اکنون در سایت نمایش داده می‌شود.', type: 'success');
    }

    public function confirmPageDelete(int $pageId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->confirmingPageDelete = $pageId;
    }

    /** حذف صفحه + همهٔ ابزارک‌هایش (هشدار در مودال تأیید) */
    public function deletePage(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $pageId = $this->confirmingPageDelete;

        if (! $pageId) {
            return;
        }

        $page = WidgetPage::query()
            ->whereKey($pageId)
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->first();

        if (! $page) {
            $this->confirmingPageDelete = null;

            return;
        }

        $wasActive = (bool) $page->is_active;
        $title = (string) $page->title;
        $widgetsCount = $page->widgets()->count();

        // فاز ۲۵۵ — تنظیمات اختصاصی قالبِ این صفحه («wp{id}:…») هم پاک شود
        // تا کلیدهای بی‌صاحب در جدول options باقی نمانند.
        try {
            front_widget_page_options_delete((int) $pageId);
        } catch (\Throwable $e) {
            report($e);
        }

        // حذف صریح options سپس ویجت‌ها سپس صفحه (قطعیت در همهٔ درایورهای DB)
        foreach ($page->widgets()->get() as $widget) {
            $widget->options()->delete();
            $widget->delete();
        }

        $page->delete();

        $this->confirmingPageDelete = null;

        // اگر صفحهٔ باز حذف شد → برگشت به کارت‌ها
        if ($this->pageId === (int) $pageId) {
            $this->pageId = null;
        }

        // اگر صفحهٔ فعال حذف شد، آخرین صفحهٔ باقی‌مانده فعال شود تا فرانت خالی نماند
        $fallbackTitle = null;

        if ($wasActive) {
            $next = WidgetPage::query()
                ->where('page', $this->page)
                ->where('theme', get_current_theme()['name'] ?? '')
                ->detectLang()
                ->orderByDesc('id')
                ->first();

            if ($next) {
                $next->update(['is_active' => true]);
                $fallbackTitle = $next->title;
            }
        }

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->causedBy($admin)
            ->withProperties([
                'action'       => 'صفحهٔ ابزارک را حذف کرد',
                'page_title'   => $title,
                'widgets_count' => $widgetsCount,
                'was_active'   => $wasActive,
                'ip'           => request()->ip(),
            ])
            ->log("مدیر {$adminName} صفحهٔ ابزارک {$this->pageLabel()} «{$title}» را همراه {$widgetsCount} ابزارک حذف کرد.");

        unset($this->widgetPages, $this->currentWidgetPage);

        $message = 'صفحهٔ «' . $title . '» همراه ' . number_format($widgetsCount) . ' ابزارک حذف شد.';
        $message .= $fallbackTitle ? ' صفحهٔ «' . $fallbackTitle . '» به‌عنوان صفحهٔ فعال در دست است.' : '';

        $this->dispatch('toast', message: $message, type: 'success');
    }

    /* ---------------- بک‌آپ (دانلود JSON) ---------------- */

    /** ساختار استاندارد فایل بک‌آپ — هم تک‌صفحه و هم بک‌آپ کامل با همین قالب */
    protected function backupEnvelope(array $pages): array
    {
        return [
            'kind'        => 'shoppro-widget-pages',
            'version'     => 1,
            'exported_at' => now()->toIso8601String(),
            'theme'       => current_theme_name(),
            'section'     => $this->page,
            'pages'       => $pages,
        ];
    }

    /** خروجی کامل یک صفحه + ابزارک‌ها + options */
    protected function pagePayload(WidgetPage $page): array
    {
        $widgets = $page->widgets()
            ->orderBy('ordering')
            ->with('options')
            ->get();

        return [
            'title'     => (string) $page->title,
            'page'      => (string) $page->page,
            'is_active' => (bool) $page->is_active,
            'widgets'   => $widgets->map(function (Widget $widget) {
                return [
                    'key'       => (string) $widget->key,
                    'title'     => (string) $widget->title,
                    'is_active' => (bool) $widget->is_active,
                    'ordering'  => (int) ($widget->ordering ?? 0),
                    'options'   => $widget->options->map(function (WidgetOption $option) {
                        $data = [
                            'key'   => (string) $option->key,
                            'value' => $option->value,
                        ];

                        // دسته‌بندی‌های پیوسته (post_categories / product_categories) هم ذخیره شود
                        if (in_array($option->key, ['post_categories', 'product_categories'], true)) {
                            try {
                                $data['categories'] = $option->categories()->pluck('categories.id')->values()->all();
                            } catch (\Throwable $e) {
                                $data['categories'] = [];
                            }
                        }

                        return $data;
                    })->values()->all(),
                ];
            })->values()->all(),
        ];
    }

    protected function backupFilename(): string
    {
        return 'widget-pages-' . $this->page . '-' . now()->format('Ymd-His') . '.json';
    }

    /** بک‌آپ‌گیری یک صفحه (کارت) — دانلود JSON */
    public function backupPage(int $pageId): mixed
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $page = WidgetPage::query()
            ->whereKey($pageId)
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->first();

        if (! $page) {
            $this->dispatch('toast', message: 'صفحهٔ ابزارک یافت نشد.', type: 'error');

            return null;
        }

        $payload = $this->backupEnvelope([$this->pagePayload($page)]);

        $adminName = auth('adminPanel')->user()?->full_name ?? auth('adminPanel')->user()?->name ?? 'مدیر';

        activity()
            ->causedBy(auth('adminPanel')->user())
            ->withProperties([
                'action'   => 'از صفحهٔ ابزارک بک‌آپ گرفت',
                'page_id'  => $page->id,
                'ip'       => request()->ip(),
            ])
            ->log("مدیر {$adminName} از صفحهٔ ابزارک {$this->pageLabel()} «{$page->title}» بک‌آپ JSON گرفت.");

        return response()->streamDownload(
            function () use ($payload) {
                echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            },
            $this->backupFilename(),
            ['Content-Type' => 'application/json']
        );
    }

    /** بک‌آپ کامل همهٔ صفحه‌های این بخش — یک فایل JSON */
    public function backupAllPages(): mixed
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $pages = WidgetPage::query()
            ->where('page', $this->page)
            ->where('theme', get_current_theme()['name'] ?? '')
            ->detectLang()
            ->orderByDesc('id')
            ->get();

        if ($pages->isEmpty()) {
            $this->dispatch('toast', message: 'هنوز صفحه‌ای برای بک‌آپ‌گیری وجود ندارد.', type: 'info');

            return null;
        }

        $payload = $this->backupEnvelope($pages->map(fn (WidgetPage $page) => $this->pagePayload($page))->values()->all());

        $adminName = auth('adminPanel')->user()?->full_name ?? auth('adminPanel')->user()?->name ?? 'مدیر';

        activity()
            ->causedBy(auth('adminPanel')->user())
            ->withProperties([
                'action'      => 'از همهٔ صفحه‌های ابزارک بک‌آپ گرفت',
                'pages_count' => $pages->count(),
                'ip'          => request()->ip(),
            ])
            ->log("مدیر {$adminName} بک‌آپ کامل صفحه‌های ابزارک {$this->pageLabel()} ({$pages->count()} صفحه) را گرفت.");

        return response()->streamDownload(
            function () use ($payload) {
                echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            },
            $this->backupFilename(),
            ['Content-Type' => 'application/json']
        );
    }

    /* ---------------- بازیابی از بک‌آپ ---------------- */

    public function openRestoreModal(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->reset('restoreFile');
        $this->showRestoreModal = true;
    }

    public function closeRestoreModal(): void
    {
        $this->showRestoreModal = false;
        $this->reset('restoreFile');
    }

    /** بازیابی فایل بک‌آپ: ساخت صفحه‌ها + ابزارک‌ها + options (بدون فعال‌سازی خودکار) */
    public function restoreBackup(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->validate([
            'restoreFile' => 'required|file|max:20480',
        ], [
            'restoreFile.required' => 'انتخاب فایل بک‌آپ الزامی است.',
        ], [
            'restoreFile' => 'فایل بک‌آپ',
        ]);

        $raw = @file_get_contents($this->restoreFile->getRealPath());
        $data = $raw !== false ? json_decode($raw, true) : null;

        if (! is_array($data)
            || ($data['kind'] ?? null) !== 'shoppro-widget-pages'
            || (int) ($data['version'] ?? 0) !== 1
            || ! isset($data['pages'])
            || ! is_array($data['pages'])) {
            $this->dispatch('toast', message: 'فایل انتخاب‌شده یک بک‌آپ معتبرِ صفحه‌های ابزارک نیست.', type: 'error');

            return;
        }

        $theme = current_theme_name();
        $lang = app()->getLocale();
        $createdPages = 0;
        $createdWidgets = 0;
        $skipped = 0;

        try {
            DB::transaction(function () use ($data, $theme, $lang, &$createdPages, &$createdWidgets, &$skipped) {
                foreach ($data['pages'] as $pageData) {
                    if (! is_array($pageData)) {
                        $skipped++;

                        continue;
                    }

                    $pageType = (string) ($pageData['page'] ?? '');

                    if (! in_array($pageType, ['home', 'posts'], true)) {
                        $skipped++;

                        continue;
                    }

                    $title = trim((string) ($pageData['title'] ?? ''));

                    if ($title === '') {
                        $title = WidgetPage::pageLabel($pageType) . ' بازیابی‌شده';
                    }

                    // بازیابی هرگز صفحه را خودکار فعال نمی‌کند (تصمیم صریح مدیر با «فعال‌سازی»)
                    $newPage = WidgetPage::create([
                        'title'     => $title,
                        'page'      => $pageType,
                        'theme'     => $theme,
                        'lang'      => $lang,
                        'is_active' => false,
                    ]);

                    $createdPages++;

                    foreach ((array) ($pageData['widgets'] ?? []) as $index => $widgetData) {
                        if (! is_array($widgetData)) {
                            continue;
                        }

                        $key = trim((string) ($widgetData['key'] ?? ''));

                        if ($key === '') {
                            continue;
                        }

                        $widget = Widget::create([
                            'title'          => trim((string) ($widgetData['title'] ?? $key)) ?: $key,
                            'key'            => $key,
                            'is_active'      => (bool) ($widgetData['is_active'] ?? true),
                            'theme'          => $theme,
                            'lang'           => $lang,
                            'ordering'       => (int) ($widgetData['ordering'] ?? ($index + 1)),
                            'page'           => $pageType,
                            'widget_page_id' => $newPage->id,
                        ]);

                        $createdWidgets++;

                        foreach ((array) ($widgetData['options'] ?? []) as $optionData) {
                            if (! is_array($optionData)) {
                                continue;
                            }

                            $optionKey = trim((string) ($optionData['key'] ?? ''));

                            if ($optionKey === '') {
                                continue;
                            }

                            $optionValue = $optionData['value'] ?? null;

                            $createdOption = $widget->options()->create([
                                'key'   => $optionKey,
                                'value' => is_array($optionValue)
                                    ? json_encode($optionValue, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                                    : $optionValue,
                            ]);

                            // بازگرداندن دسته‌بندی‌های پیوسته (فقط idهای موجود)
                            if (! empty($optionData['categories']) && is_array($optionData['categories'])) {
                                try {
                                    $ids = Category::query()
                                        ->whereIn('id', array_map('intval', $optionData['categories']))
                                        ->pluck('id')
                                        ->all();

                                    if (! empty($ids)) {
                                        $createdOption->categories()->sync($ids);
                                    }
                                } catch (\Throwable $e) {
                                    // گزینهٔ بدون دسته‌بندی — ادامه
                                }
                            }
                        }
                    }
                }
            });
        } catch (\Throwable $e) {
            report($e);

            $this->dispatch('toast', message: 'بازیابی بک‌آپ با خطا مواجه شد؛ لطفاً دوباره تلاش کنید.', type: 'error');

            return;
        }

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->causedBy($admin)
            ->withProperties([
                'action'          => 'بک‌آپ صفحه‌های ابزارک را بازیابی کرد',
                'created_pages'   => $createdPages,
                'created_widgets' => $createdWidgets,
                'skipped'         => $skipped,
                'ip'              => request()->ip(),
            ])
            ->log("مدیر {$adminName} بک‌آپ صفحه‌های ابزارک را بازیابی کرد: {$createdPages} صفحه و {$createdWidgets} ابزارک ساخته شد.");

        $this->closeRestoreModal();
        unset($this->widgetPages);

        $message = 'بازیابی کامل شد: ' . number_format($createdPages) . ' صفحه و ' . number_format($createdWidgets) . ' ابزارک ساخته شد.';

        if ($skipped > 0) {
            $message .= ' (' . number_format($skipped) . ' مورد نامعتبر نادیده گرفته شد.)';
        }

        $message .= ' برای نمایش در سایت، صفحهٔ موردنظر را «فعال» کنید.';

        $this->dispatch('toast', message: $message, type: 'success');
    }

    /* ---------------- ابزارک‌ها (در حالت لیست؛ محدود به صفحهٔ باز) ---------------- */

    /* ---------------- لیست (پورت index قدیمی) ---------------- */

    #[Computed]
    public function widgets()
    {
        // فاز ۲۴۷ — در حالت صفحهٔ باز، فقط ابزارک‌های همان صفحه؛
        // در حالت کارت‌ها (pageId=null) ویجتی لیست نمی‌شود.
        return Widget::query()
            ->detectLang()
            ->where('theme', get_current_theme()['name'] ?? '')
            ->where('page', $this->page)
            ->where('widget_page_id', $this->pageId)
            ->orderBy('ordering')
            ->get();
    }

    /* ---------------- ابزارک‌های ثبت‌شده (config قالب + ماژول‌ها) ---------------- */

    /** کلیدهای مجاز برای این صفحه — وقتی خالی است یعنی هیچ نوع ابزارکی ثبت نشده */
    public function registryKeys(): array
    {
        return WidgetTemplateRegistry::allKeysForPage($this->page);
    }

    /** عنوان خوانا برای هر نوع ابزارک */
    public function typeTitle(string $key): string
    {
        $templates = WidgetTemplateRegistry::mergedForPage($this->page);

        return $templates[$key]['title'] ?? $key;
    }

    public function isRegistryEmpty(): bool
    {
        return empty($this->registryKeys());
    }

    /* ================================================================
     * مودال نوع → مشخصات
     * ================================================================ */

    /** template متناظر با کلید جاری مودال */
    protected function templateForCurrentKey(): ?array
    {
        if ($this->modalKey === '') {
            return null;
        }

        return WidgetTemplateRegistry::findConfigForPage($this->page, $this->modalKey);
    }

    #[Computed]
    public function modalWidget(): ?Widget
    {
        if (! $this->modalWidgetId) {
            return null;
        }

        return $this->widgets->firstWhere('id', $this->modalWidgetId);
    }

    /** مقدار فعلی یک option (برای نمایش در فرم) */
    public function optionValue(string $optionKey): ?string
    {
        if (array_key_exists($optionKey, $this->optionValues) && $this->optionValues[$optionKey] !== '') {
            // فاز ۱۸۹ — مقدار آرایه‌ای (مثل کلید مشترک با دسته‌بندی‌ها) هرگز به رشته تبدیل نشود
            return is_array($this->optionValues[$optionKey])
                ? implode('، ', $this->optionValues[$optionKey])
                : (string) $this->optionValues[$optionKey];
        }

        $widget = $this->modalWidget;

        return $widget ? $widget->option($optionKey) : null;
    }

    /* ---------------- دسته‌بندی‌ها (پورت template() قدیمی — برای partial options) ---------------- */

    #[Computed]
    public function productCategories()
    {
        return \App\Models\Category::query()->detectLang()->where('type', 'productcat')->orderBy('ordering')->get();
    }

    #[Computed]
    public function postCategories()
    {
        return \App\Models\Category::query()->detectLang()->where('type', 'postcat')->orderBy('ordering')->get();
    }

    /* ---------------- جریان ایجاد: انتخاب نوع → مشخصات → ایجاد ---------------- */

    /** گام ۱: باز کردن مودال انتخاب نوع (ایجاد) */
    public function openAddFlow(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->isModalEditing = false;
        $this->modalWidgetId = null;
        $this->modalKey = '';
        $this->modalTitle = '';
        $this->modalActive = true;
        $this->modalOrdering = '';
        $this->reset('optionValues', 'fileUploads');

        $this->showTypeModal = true;
    }

    /** انتخاب نوع از مودال (هم در جریان ایجاد، هم تغییر نوع هنگام ویرایش) */
    public function pickType(string $key): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        if (! in_array($key, $this->registryKeys(), true)) {
            $this->dispatch('toast', message: 'ویجت یافت نشد.', type: 'error');

            return;
        }

        $template = WidgetTemplateRegistry::findConfigForPage($this->page, $key);

        if (! $template) {
            $this->dispatch('toast', message: 'ویجت یافت نشد.', type: 'error');

            return;
        }

        $wasCreating = ! $this->isModalEditing;

        $this->modalKey = $key;

        // عنوان پیشنهادی: فقط در جریان ایجاد (ویرایش: عنوان کاربر حفظ شود)
        if ($wasCreating && $this->modalTitle === '') {
            $this->modalTitle = (string) ($template['title'] ?? $key);
        }

        if ($wasCreating) {
            $this->modalActive = false; // تا تکمیل تنظیمات غیرفعال (مطابق اسپک)
            $this->modalOrdering = (int) $this->widgets->max('ordering') + 1;
            $this->initOptionValuesForNew($key);
        } else {
            // تغییر نوع در ویرایش: options از default نوع جدید
            $this->initOptionValuesForNew($key);
        }

        $this->showTypeModal = false;
        $this->showFormModal = true;
    }

    /** گام ۲: دکمه «ایجاد» — پورت store قدیمی */
    public function saveModal(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        // گام «صفحه‌ها» هنوز انتخاب نشده → ابزارک‌ای ساخته نشود
        if ($this->pageId === null || $this->currentWidgetPage() === null) {
            $this->dispatch('toast', message: 'ابتدا از کارت‌ها یک صفحه را انتخاب کنید.', type: 'error');

            return;
        }

        $isEditing = $this->isModalEditing;

        // عنوان اجباری + نوع اجباری
        $this->validate([
            'modalTitle' => 'required|string|max:191',
            'modalKey'   => $isEditing ? 'nullable' : 'required',
        ], [
            'modalTitle.required' => 'عنوان ابزارک الزامی است.',
            'modalKey.required'   => 'نوع ابزارک را انتخاب کنید.',
        ], [
            'modalTitle' => 'عنوان ابزارک',
            'modalKey'   => 'نوع ابزارک',
        ]);

        $template = WidgetTemplateRegistry::findConfigForPage($this->page, $this->modalKey);

        if (! $template) {
            $this->dispatch('toast', message: 'ویجت یافت نشد.', type: 'error');

            return;
        }

        $errors = $this->validateOptionValues($template);

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        if ($isEditing) {
            /* ========== پورت update قدیمی ========== */
            $widget = $this->modalWidget;

            if (! $widget) {
                $this->dispatch('toast', message: 'ابزارک یافت نشد.', type: 'error');

                return;
            }

            $oldOptions = $this->snapshotWidgetOptions($widget);
            $oldTitle = $widget->title;
            $oldActive = (bool) $widget->is_active;
            $oldOrdering = (int) ($widget->ordering ?? 0);

            $widget->update([
                'title'     => $this->modalTitle,
                'key'       => $this->modalKey, // تغییر نوع مجاز (مثل select فرم قدیمی)
                'is_active' => $this->modalActive,
                'ordering'  => (int) $this->modalOrdering > 0 ? (int) $this->modalOrdering : $widget->ordering,
            ]);

            $options = $this->getRequestOptions($template, $widget);
            $widget->options()->delete();
            $this->saveWidgetOptions($widget, $options);

            // لاگ (ساختار قدیمی)
            $allChanges = [];

            if ($oldTitle !== $widget->title) {
                $allChanges['title'] = ['title' => 'عنوان ابزارک', 'old' => $oldTitle, 'new' => $widget->title];
            }

            if ($oldActive !== $widget->is_active) {
                $allChanges['is_active'] = [
                    'title' => 'وضعیت',
                    'old'   => $oldActive ? 'فعال' : 'غیرفعال',
                    'new'   => $widget->is_active ? 'فعال' : 'غیرفعال',
                ];
            }

            if ($oldOrdering !== (int) $widget->ordering) {
                $allChanges['ordering'] = ['title' => 'ترتیب نمایش', 'old' => $oldOrdering, 'new' => $widget->ordering];
            }

            $optionChanges = $this->widgetOptionChanges($widget, $oldOptions);

            if (! empty($optionChanges)) {
                $allChanges['options'] = $optionChanges;
            }

            $this->logWidgetActivity($widget, $allChanges, 'ابزارک  ' . $this->pageLabel() . ' را ویرایش کرد', $this->pageLabel());

            $message = 'تغییرات ابزارک «' . $widget->title . '» ذخیره شد.';
        } else {
            /* ========== پورت store قدیمی + صفحهٔ ابزارک (فاز ۲۴۷) ========== */
            $maxOrdering = (int) $this->widgets->max('ordering');

            /* ذخیرهٔ صریح page: قبلاً payload بدون page بود و ستون به
             * پیش‌فرض DB یعنی 'home' می‌افتاد ⇒ ویجتِ ساخته‌شده از
             * admin/posts-widgets (که مارک‌آپ مشترک را از همین کلاس به‌ارث می‌برد)
             * در «ابزارک‌های صفحه اصلی» ظاهر می‌شد. پورت رفتار قدیمی:
             * PostWidgetController::store صریحاً 'page' => 'posts' می‌گذاشت. */
            $widget = Widget::create([
                'title'          => $this->modalTitle,
                'key'            => $this->modalKey,
                'is_active'      => $this->modalActive,
                'theme'          => current_theme_name(),
                'lang'           => app()->getLocale(),
                'ordering'       => (int) $this->modalOrdering > 0 ? (int) $this->modalOrdering : $maxOrdering + 1,
                'page'           => $this->page,
                'widget_page_id' => $this->pageId,
            ]);

            $options = $this->getRequestOptions($template, $widget);
            $this->saveWidgetOptions($widget, $options);

            activity()
                ->performedOn($widget)
                ->causedBy(auth('adminPanel')->user())
                ->withProperties([
                    'action'    => 'ابزارک ' . $this->pageLabel() . ' را ایجاد کرد',
                    'widget_id' => $widget->id,
                    'page'      => $this->page,
                    'ip'        => request()->ip(),
                ])
                ->log("مدیر ابزارک {$this->pageLabel()} «{$widget->title}» را ایجاد کرد");

            $message = 'ابزارک «' . $widget->title . '» ایجاد شد.';
        }

        $this->closeModals();
        unset($this->widgets, $this->widgetPages);

        $this->dispatch('toast', message: $message, type: 'success');
    }

    /* ---------------- ویرایش ---------------- */

    /** باز کردن مودال مشخصات برای ویرایش */
    public function openEditModal(int $widgetId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $widget = $this->widgets->firstWhere('id', $widgetId);

        if (! $widget) {
            return;
        }

        $this->isModalEditing = true;
        $this->modalWidgetId = $widgetId;
        $this->modalKey = (string) $widget->key;
        $this->modalTitle = (string) $widget->title;
        $this->modalActive = (bool) $widget->is_active;
        $this->modalOrdering = (int) ($widget->ordering ?? 0);
        $this->loadOptionValuesFor($widget);

        $this->showFormModal = true;
    }

    public function closeModals(): void
    {
        $this->showTypeModal = false;
        $this->showFormModal = false;
        $this->isModalEditing = false;
        $this->modalWidgetId = null;
        $this->modalKey = '';
        $this->modalTitle = '';
        $this->modalActive = true;
        $this->modalOrdering = '';
        $this->reset('optionValues', 'fileUploads');
    }

    public function pageLabel(): string
    {
        return 'صفحه اصلی';
    }

    /* ---------------- toggle سریع وضعیت (بهبود کوچک — مستند) ---------------- */

    public function toggleActive(int $widgetId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $widget = Widget::query()
            ->where('id', $widgetId)
            ->where('page', $this->page)
            ->when($this->pageId !== null, fn ($q) => $q->where('widget_page_id', $this->pageId))
            ->first();

        if ($widget) {
            $widget->update(['is_active' => ! $widget->is_active]);

            $this->dispatch('toast', message: $widget->is_active ? 'ابزارک فعال شد.' : 'ابزارک غیرفعال شد.', type: 'success');
        }
    }

    /* ---------------- ترتیب (پورت sort قدیمی + درگ لیست) ---------------- */

    /**
     * پورت WidgetController::sort — آرایه‌ی id ها به ترتیب جدید → ordering = 1..n
     */
    public function reorderWidgets(array $widgetIds): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $theme = get_current_theme()['name'] ?? '';
        $i = 1;

        foreach ($widgetIds as $widgetId) {
            Widget::query()
                ->where('id', (int) $widgetId)
                ->where('theme', $theme)
                ->where('page', $this->page)
                ->when($this->pageId !== null, fn ($q) => $q->where('widget_page_id', $this->pageId))
                ->update(['ordering' => $i++]);
        }

        unset($this->widgets);

        $this->dispatch('toast', message: 'ترتیب ذخیره شد.', type: 'success');
    }

    public function moveUp(int $widgetId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $ordered = $this->widgets->pluck('id')->values();
        $current = $ordered->search($widgetId);

        if ($current === false || $current === 0) {
            return;
        }

        [$ordered[$current], $ordered[$current - 1]] = [$ordered[$current - 1], $ordered[$current]];

        $this->reorderWidgets($ordered->all());
    }

    public function moveDown(int $widgetId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $ordered = $this->widgets->pluck('id')->values();
        $current = $ordered->search($widgetId);

        if ($current === false || $current === $ordered->count() - 1) {
            return;
        }

        [$ordered[$current], $ordered[$current + 1]] = [$ordered[$current + 1], $ordered[$current]];

        $this->reorderWidgets($ordered->all());
    }

    /* ---------------- حذف (پورت destroy قدیمی) ---------------- */

    public function confirmDelete(int $widgetId): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $this->confirmingDelete = $widgetId;
    }

    public function delete(): void
    {
        auth('adminPanel')->user()?->can('themes.widgets') ?: abort(403);

        $deletedId = $this->confirmingDelete;

        $widget = Widget::query()
            ->where('id', $this->confirmingDelete)
            ->where('page', $this->page)
            ->when($this->pageId !== null, fn ($q) => $q->where('widget_page_id', $this->pageId))
            ->first();

        if ($widget) {
            // پورت WidgetController::destroy — حذف صریح options + رکورد
            $widget->options()->delete();
            $widget->delete();
        }

        // اگر مودال ابزارک حذف‌شده باز بود بسته شود
        if ($deletedId && $this->modalWidgetId === $deletedId) {
            $this->closeModals();
        }

        $this->confirmingDelete = null;
        unset($this->widgets, $this->widgetPages);

        $this->dispatch('toast', message: 'ابزارک با موفقیت حذف شد.', type: 'success');
    }

    /* ---------------- روت‌ها (PostWidgetIndex رونویسی می‌کند) ---------------- */

    public function routePrefix(): string
    {
        return 'np.widgets';
    }

    public function pageTitle(): string
    {
        return 'ابزارک‌های صفحه اصلی';
    }

    public function builderRoute(): ?string
    {
        try {
            return route('np.widgets.builder');
        } catch (\Throwable) {
            return null;
        }
    }

    /** مسیر ویجت‌ساز با حفظ صفحهٔ باز (فاز ۲۴۷) */
    public function builderRouteWithPage(): ?string
    {
        if ($this->pageId === null) {
            return $this->builderRoute();
        }

        try {
            return route('np.widgets.builder', ['pageId' => $this->pageId]);
        } catch (\Throwable) {
            return $this->builderRoute();
        }
    }

    /** تاریخ شمسی (نمایش در کارت‌ها) */
    public static function jdate($date, string $format = 'Y/m/d'): string
    {
        if (! $date) {
            return '—';
        }

        return Jalalian::fromDateTime($date)->format($format);
    }

    public function createRoute(): string
    {
        return route($this->routePrefix() . '.create');
    }

    public function editRoute(Widget $widget): string
    {
        return route($this->routePrefix() . '.edit', ['widget' => $widget]);
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.widgets.widgets')
            ->layout('admin-panel::layout');
    }
}
