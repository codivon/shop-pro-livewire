<?php

namespace App\Livewire\Admin\Themes;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Product;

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

    /* فاز ۱۰ — محصول‌پیکر جستجودار (آیدی/عنوان) برای فیلدهای product / product_one */
    public bool $prodPickerOpen = false;

    /** مسیر کامل فیلد مقصد در entries (مثل «entries.0.product_id») */
    public string $prodPickerPath = '';

    /** single = فقط یک کالا | multi = چند کالا (شناسه‌ها با ویرگول) */
    public string $prodPickerMode = 'single';

    public string $prodPickerQuery = '';

    public array $prodPickerResults = [];

    /** فاز ۱۰ — عنوان/تصویر کالاهای انتخاب‌شده برای نمایش چیپ‌ها (کلید = مسیر فیلد) */
    public array $prodMeta = [];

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

    /**
     * فاز ۱۲ — افزودن آیتم جدید (نامحدود).
     * صفحاتی که در کاتالوگ قالب «add_batch => N» دارند (مثل نبرد بنچمارک
     * NX-30 با ۲) با هر کلیک، N آیتمِ جفت‌شده با هم می‌سازند: قالب هر آیتم
     * به‌ترتیب از defaults کاتالوگ چرخه می‌شود (طرف ۱/طرف ۲، طرف ۱/طرف ۲ و…)
     * تا جفت‌ها کامل ساخته شوند؛ بدون defaults = آیتم خالی مثل قبل.
     */
    public function addEntry(): void
    {
        $fields  = $this->pageDef['entries']['fields'];
        $batch   = max(1, (int) ($this->pageDef['add_batch'] ?? 1));
        $defaults = $this->pageDef['entries']['defaults'] ?? [];

        for ($b = 0; $b < $batch; $b++) {
            $row = [];

            if ($batch > 1 && $defaults !== []) {
                $template = $defaults[((count($this->entries) + $b) % count($defaults))];
                foreach ($fields as $field) {
                    $row[$field['key']] = array_key_exists($field['key'], $template)
                        ? (string) $template[$field['key']]
                        : ($field['default'] ?? '');
                }
            } else {
                foreach ($fields as $field) {
                    $row[$field['key']] = $field['default'];
                }
            }

            $this->entries[] = $row;
        }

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

    /* ═══════════ فاز ۱۰ — محصول‌پیکر جستجودار ═══════════ */

    /**
     * باز کردن پیکر کالا برای یک فیلد مشخص — کالاها با شناسه و عنوان جستجو می‌شوند.
     */
    public function openProdPicker(string $path, string $mode = 'single'): void
    {
        $this->prodPickerPath = $path;
        $this->prodPickerMode = $mode === 'multi' ? 'multi' : 'single';
        $this->prodPickerQuery = '';
        $this->prodPickerResults = [];
        $this->prodPickerOpen = true;
        $this->searchProdPicker();
    }

    public function closeProdPicker(): void
    {
        $this->prodPickerOpen = false;
        $this->prodPickerQuery = '';
        $this->prodPickerResults = [];
    }

    /** سینک خودکار جستجو با wire:model.live روی فیلد جستجوی مودال */
    public function updatedProdPickerQuery(): void
    {
        $this->searchProdPicker();
    }

    /** جستجوی کالا با شناسه (عدد) یا عنوان — کالاهای منتشرشده */
    public function searchProdPicker(): void
    {
        $q = trim($this->prodPickerQuery);

        $query = Product::query();

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', '%'.$q.'%');

                if (ctype_digit($q)) {
                    $w->orWhere('id', (int) $q);
                }
            });
        }

        $this->prodPickerResults = $query->published()
            ->orderByDesc('id')
            ->limit(14)
            ->get(['id', 'title', 'image'])
            ->map(fn ($p) => [
                'id'    => $p->id,
                'title' => (string) $p->title,
                'image' => (string) $p->imageUrl(),
            ])
            ->all();
    }

    /** افزودن کالای انتخاب‌شده به فیلد مقصد — تک‌کالا: پیکر می‌بندد */
    public function pickProduct(int $id): void
    {
        if ($this->prodPickerPath === '' || ! str_starts_with($this->prodPickerPath, 'entries.')) {
            return;
        }

        $key = substr($this->prodPickerPath, strlen('entries.'));

        if ($this->prodPickerMode === 'single') {
            data_set($this->entries, $key, (string) $id);
            $this->closeProdPicker();

            return;
        }

        /* چندکالا: شناسه‌ها با ویرگول — تکراری اضافه نمی‌شود، پیکر باز می‌ماند */
        $ids = $this->parseIdList((string) data_get($this->entries, $key, ''));

        if (! in_array((string) $id, $ids, true)) {
            $ids[] = (string) $id;
            data_set($this->entries, $key, implode(',', $ids));
        }

        $this->searchProdPicker();
    }

    /** حذف یک کالا از فیلد مقصد (چیپ ×) */
    public function removeProd(string $path, string $id): void
    {
        if (! str_starts_with($path, 'entries.')) {
            return;
        }

        $key = substr($path, strlen('entries.'));
        $ids = array_values(array_filter(
            $this->parseIdList((string) data_get($this->entries, $key, '')),
            fn ($v) => $v !== (string) $id
        ));

        data_set($this->entries, $key, implode(',', $ids));
    }

    /** فهرست شناسه‌های عددی از رشتهٔ ویرگولی */
    private function parseIdList(string $raw): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $raw)), fn ($v) => ctype_digit($v)));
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
        /* فاز ۱۰ — عنوان/تصویر کالاهای انتخاب‌شده برای چیپ‌های فیلدهای product*
           کلید prodMeta = مسیر کامل فیلد در entries (مثل entries.0.product_id) */
        $metaIds = [];

        foreach ($this->entries as $i => $entry) {
            if (! is_array($entry)) {
                continue;
            }

            foreach ($this->pageDef['entries']['fields'] as $field) {
                if (! in_array($field['type'], ['product', 'product_one'], true)) {
                    continue;
                }

                foreach ($this->parseIdList((string) ($entry[$field['key']] ?? '')) as $id) {
                    $metaIds['entries.'.$i.'.'.$field['key']][$id] = true;
                }
            }
        }

        $allIds = [];
        foreach ($metaIds as $ids) {
            foreach (array_keys($ids) as $id) {
                $allIds[] = (int) $id;
            }
        }

        $meta = $allIds === []
            ? collect()
            : Product::query()
                ->whereIn('id', array_unique($allIds))
                ->get(['id', 'title', 'image'])
                ->mapWithKeys(fn ($p) => [$p->id => [
                    'title' => (string) $p->title,
                    'image' => (string) $p->imageUrl(),
                ]]);

        $this->prodMeta = [];

        foreach ($metaIds as $path => $ids) {
            $this->prodMeta[$path] = collect(array_keys($ids))
                ->map(fn ($id) => ['id' => (int) $id] + ($meta[(int) $id] ?? ['title' => 'کالای #'.$id, 'image' => '']))
                ->values()
                ->all();
        }

        return view('admin-panel::livewire.admin.themes.theme-page')
            ->title($this->pageDef['title'] ?? 'امکانات قالب');
    }
}
