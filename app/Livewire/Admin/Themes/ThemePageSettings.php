<?php

namespace App\Livewire\Admin\Themes;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * فاز ۶ — صفحهٔ اختصاصی قالب فعال (سیستم «امکانات قالب»).
 * ---------------------------------------------------------------------------
 * قالب فعال با فایل themes/{Theme}/config/AdminPages.php صفحاتِ امکاناتِ
 * اضافهٔ خودش را اعلام می‌کند؛ این کامپوننتِ «عمومی» برای «هر» صفحهٔ
 * اعلام‌شده یک فرمِ کامل با آیتم‌های نامحدود می‌سازد:
 *   • افزودن / حذف / جابه‌جایی (بالا/پایین) آیتم‌ها بدون سقف تعداد
 *   • فیلدهای هر آیتم از خود کاتالوگ قالب می‌آید (text/select/textarea/number)
 *   • ذخیرهٔ نهایی به‌صورت JSON در جدول option با کلید «theme_page_{key}»
 * ویجت‌های قالب هم از همین option می‌خوانند (theme_admin_page_entries).
 *
 * قالبی که AdminPages ندارد، نه منویی دارد و نه مسیری معتبر؛ کلید ناموجود
 * یا نامعتبر اینجا ۴۰۴ می‌دهد (رفتار «نیست = هیچ»).
 */
#[Layout('admin-panel::layout')]
#[Title('امکانات قالب')]
class ThemePageSettings extends Component
{
    /** کلید صفحهٔ اختصاصی قالب (از query string: ?page=nx10-fps-lab) */
    public string $page = '';

    /**
     * آیتم‌های فرم — هر آیتم آرایه‌ای از فیلدهای کاتالوگ قالب است:
     * [['title' => 'RTX 5070 Ti', 'type' => 'gpu', ...], ...]
     */
    public array $entries = [];

    /** تعریف کامل صفحه از کاتالوگ قالب (پر می‌شود در mount) */
    public array $pageDef = [];

    /** فاز ۸ — ایندکس‌های تیک‌خورده برای «حذف گروهی» (رشته‌های عددی از چک‌باکس‌ها) */
    public array $selected = [];

    /** فاز ۸ — چک‌باکس «انتخاب همه» بالای فهرست */
    public bool $allSelected = false;

    public function mount(?string $page = null): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $key = $page ?? (string) request()->query('page', '');
        $def = theme_admin_page($key);

        if ($def === null) {
            abort(404, 'صفحهٔ اختصاصی قالب با این کلید تعریف نشده است');
        }

        $this->page = $key;
        $this->pageDef = $def;
        $this->entries = theme_admin_page_entries($def['option_key'], $def['entries']['defaults']);
    }

    /** افزودن آیتم خالی جدید (نامحدود) */
    public function addEntry(): void
    {
        $blank = [];

        foreach ($this->pageDef['entries']['fields'] as $field) {
            $blank[$field['key']] = $field['default'];
        }

        $this->entries[] = $blank;

        /* ایندکس‌ها جابه‌جا می‌شوند — انتخاب‌ها معتبر نمی‌مانند */
        $this->selected = [];
        $this->allSelected = false;
    }

    public function removeEntry(int $index): void
    {
        if (isset($this->entries[$index])) {
            unset($this->entries[$index]);
            $this->entries = array_values($this->entries);
        }

        $this->selected = [];
        $this->allSelected = false;
    }

    /** فاز ۸ — حذف گروهی همهٔ آیتم‌های تیک‌خورده */
    public function deleteSelected(): void
    {
        if ($this->selected === []) {
            return;
        }

        $kill = array_map('intval', $this->selected);
        $kept = [];

        foreach ($this->entries as $i => $entry) {
            if (! in_array($i, $kill, true)) {
                $kept[] = $entry;
            }
        }

        $this->entries = array_values($kept);
        $this->selected = [];
        $this->allSelected = false;
    }

    public function moveUp(int $index): void
    {
        if ($index > 0 && isset($this->entries[$index])) {
            [$this->entries[$index - 1], $this->entries[$index]] = [$this->entries[$index], $this->entries[$index - 1]];
            $this->entries = array_values($this->entries);
        }

        $this->selected = [];
        $this->allSelected = false;
    }

    public function moveDown(int $index): void
    {
        if (isset($this->entries[$index]) && isset($this->entries[$index + 1])) {
            [$this->entries[$index + 1], $this->entries[$index]] = [$this->entries[$index], $this->entries[$index + 1]];
            $this->entries = array_values($this->entries);
        }

        $this->selected = [];
        $this->allSelected = false;
    }

    /** فاز ۸ — سینک چک‌باکس «انتخاب همه» با انتخاب‌ها */
    public function updatedAllSelected($value): void
    {
        $this->selected = $value ? array_map('strval', array_keys($this->entries)) : [];
    }

    /**
     * ذخیرهٔ همهٔ آیتم‌ها — فیلدهای required چک می‌شوند، آیتم کاملاً خالی
     * حذف می‌شود و فقط کلیدهای معتبر کاتالوگ قالب نگه داشته می‌شوند.
     */
    public function save(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $fields = $this->pageDef['entries']['fields'];
        $validKeys = collect($fields)->pluck('key')->all();

        $clean = [];

        foreach ($this->entries as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $row = [];
            $hasValue = false;

            foreach ($validKeys as $key) {
                $value = trim((string) ($entry[$key] ?? ''));
                $row[$key] = $value;

                if ($value !== '') {
                    $hasValue = true;
                }
            }

            /* آیتم کاملاً خالی = حذف */
            if (! $hasValue) {
                continue;
            }

            /* فیلدهای requiredِ خالی → خطا */
            foreach ($fields as $field) {
                if (! empty($field['required']) && trim((string) $row[$field['key']]) === '') {
                    $this->addError('entries', "فیلد «{$field['label']}» در همهٔ آیتم‌ها باید پر شود.");

                    return;
                }
            }

            $clean[] = $row;
        }

        option_update($this->pageDef['option_key'], json_encode(array_values($clean), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        $this->entries = $clean;

        $this->dispatch('toast', message: 'آیتم‌های «'.$this->pageDef['title'].'» ذخیره شد.');
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.themes.theme-page')
            ->title($this->pageDef['title'] ?? 'امکانات قالب');
    }
}
