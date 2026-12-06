<?php

namespace Themes\VitrinTheme\src\Livewire\Admin;

use Livewire\Component;

/**
 * VitrinTheme — سازندهٔ داینامیک «نوار بالای هدر (Hstrip)» (فاز ۲۳۷)
 * ---------------------------------------------------------------------------
 * فیلدهای ثابت قبلی (عنوان/آدرس ۴ لینک + شمارهٔ تماس + پیام ارسال) حذف شد؛
 * به‌جای آن‌ها ردیف‌های دلخواه با «عنوان + آیکون + لینک + سمت» ساخته می‌شوند:
 *   • دکمهٔ «افزودن مورد» ردیف تازه می‌سازد
 *   • هر ردیف: آیکون (مودال پیکر آیکون) + عنوان + آدرس + سمت (راست/چپ)
 *   • جابه‌جایی بالا/پایین + حذف
 * ذخیره در option «vitrin_hstrip_items» به‌صورت JSON؛ خالی بودن = پیش‌فرض
 * هوشمند قالب. آیکون‌ها همان قرارداد منوها را دارند (اسپرایت تم #i-* و
 * مقادیر خام lucide:/material-icons:/fa:) تا با vitrin_menu_icon_html
 * رندر شوند.
 */
class HstripSettings extends Component
{
    /** ردیف‌های نوار: [['title','url','icon','side']] */
    public array $items = [];

    /** مودال پیکر آیکون برای کدام ردیف باز است (null = بسته) */
    public ?int $pickerFor = null;

    /** جستجوی پیکر آیکون */
    public string $pickerSearch = '';

    /** برچسب ذخیره */
    public string $savedLabel = '';

    /** تعداد اسلایدهای نمونه هنگام خالی بودن */
    public function mount(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $this->loadItems();
    }

    /** خواندن ردیف‌ها از option (خالی = پیش‌فرض هوشمند) */
    private function loadItems(): void
    {
        $raw = trim((string) option('vitrin_hstrip_items', ''));

        if ($raw !== '') {
            try {
                $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
                if (is_array($decoded)) {
                    $this->items = $this->sanitizeItems($decoded);
                    $this->savedLabel = count($this->items) . ' مورد ذخیره‌شده';
                    return;
                }
            } catch (\Throwable $e) {
                /* JSON خراب — پیش‌فرض */
            }
        }

        $this->items = $this->defaultItems();
        $this->savedLabel = 'پیش‌فرض قالب (هنوز ذخیرهٔ سفارشی ثبت نشده)';
    }

    /** route() امن — با کش قدیمی روت‌ها (route:cache کهنه) یا نام جاافتاده،
        به‌جای RouteNotFoundException که رندر کامپوننت را می‌شکند، آدرس جایگزین
        برمی‌گرداند؛ فاز ۲۴۰ — علت «دیده‌نشدن سازندهٔ Hstrip در پنل» همین خطای
        خاموشِ mount بود. */
    private function safeRoute(string $name, string $fallback): string
    {
        try {
            return (string) route($name);
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    /** پیش‌فرض‌های هوشمند — دقیقاً رفتار فعلی فروشگاه */
    private function defaultItems(): array
    {
        $siteTitle = option('info_site_title', 'اوپاشاپ');
        $tel = trim((string) option('info_support_phone', '')) ?: trim((string) option('info_tel', ''));
        $user = auth('web')->user();

        $items = [
            ['title' => 'فروشنده شوید',   'url' => $this->safeRoute('front.showStore', '/stores'), 'icon' => '#i-store',  'side' => 'start'],
            ['title' => 'پیگیری سفارش',   'url' => $user ? $this->safeRoute('front.orders.index', '/profile/orders') : $this->safeRoute('front.user.profile', '/profile'), 'icon' => '#i-package', 'side' => 'start'],
            ['title' => 'سوالات متداول',  'url' => (string) url('pages/faq'), 'icon' => '#i-help', 'side' => 'start'],
            ['title' => 'مجله ' . $siteTitle, 'url' => $this->safeRoute('front.blog.index', '/blog'), 'icon' => '#i-news', 'side' => 'start'],
        ];

        if ($tel !== '') {
            $items[] = ['title' => $tel, 'url' => 'tel:' . preg_replace('/\s+/', '', $tel), 'icon' => '#i-headset', 'side' => 'end'];
        }
        $items[] = ['title' => 'ارسال به سراسر ایران', 'url' => $this->safeRoute('front.contact.index', '/contact'), 'icon' => '#i-truck', 'side' => 'end'];

        return $items;
    }

    /** پاکسازی ردیف‌های ورودی */
    private function sanitizeItems(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                continue;
            }
            $title = trim((string) ($row['title'] ?? ''));
            $url   = trim((string) ($row['url'] ?? ''));
            if ($title === '' && $url === '') {
                continue;
            }
            $out[] = [
                'title' => mb_substr($title, 0, 120),
                'url'   => mb_substr($url, 0, 500),
                'icon'  => mb_substr(trim((string) ($row['icon'] ?? '')), 0, 120),
                'side'  => (($row['side'] ?? 'start') === 'end') ? 'end' : 'start',
            ];
        }
        return $out;
    }

    public function addItem(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        $this->items[] = ['title' => '', 'url' => '', 'icon' => '#i-link', 'side' => 'start'];
    }

    public function removeItem(int $index): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        if (isset($this->items[$index])) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function moveItem(int $index, string $dir): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        $to = $dir === 'up' ? $index - 1 : $index + 1;
        if (! isset($this->items[$index]) || ! isset($this->items[$to]) || $to < 0) {
            return;
        }
        [$this->items[$index], $this->items[$to]] = [$this->items[$to], $this->items[$index]];
        $this->items = array_values($this->items);
    }

    /* ---------- پیکر آیکون ---------- */

    public function openPicker(int $index): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        if (! isset($this->items[$index])) {
            return;
        }
        $this->pickerFor = $index;
        $this->pickerSearch = '';
    }

    public function closePicker(): void
    {
        $this->pickerFor = null;
        $this->pickerSearch = '';
    }

    /** انتخاب آیکون اسپرایت تم برای ردیف باز */
    public function pickSpriteIcon(string $name): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        if ($this->pickerFor === null || ! isset($this->items[$this->pickerFor])) {
            return;
        }
        if (! preg_match('/^[a-z0-9-]+$/i', $name)) {
            return;
        }
        $this->items[$this->pickerFor]['icon'] = '#i-' . $name;
        $this->pickerFor = null;
        $this->pickerSearch = '';
    }

    /** ثبت مقدار خام آیکون (lucide:/material-icons:/fa:/#i-*) از ورودی دستی */
    public function applyRawIcon(string $value): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);
        if ($this->pickerFor === null || ! isset($this->items[$this->pickerFor])) {
            return;
        }
        $value = trim((string) $value);
        if ($value === '') {
            return;
        }
        $this->items[$this->pickerFor]['icon'] = mb_substr($value, 0, 120);
        $this->pickerFor = null;
        $this->pickerSearch = '';
    }

    /** فیلتر پیکر بر اساس جستجو */
    public function getFilteredIconsProperty(): array
    {
        $icons = static::iconSet();
        $q = trim($this->pickerSearch);
        if ($q === '') {
            return $icons;
        }
        $out = [];
        foreach ($icons as $name => $set) {
            if (str_contains($name, mb_strtolower($q)) || str_contains($set['label'], $q)) {
                $out[$name] = $set;
            }
        }
        return $out;
    }

    /** مجموعهٔ آیکون‌های اسپرایت تم (name + برچسب فارسی + مسیر SVG) */
    public static function iconSet(): array
    {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }
        $cache = require __DIR__ . '/../../Support/icons.php';
        return is_array($cache) ? $cache : [];
    }

    /* ---------- ذخیره ---------- */

    /**
     * فاز ۲۵۶ — دکمهٔ «ذخیرهٔ نوار» حذف شد؛ ذخیره از دکمهٔ «ذخیره تغییرات»
     * فرم والد انجام می‌شود (submit والد در JS رهگیری می‌شود) و این متد
     * با $quiet = true صدا زده می‌شود تا فقط toastِ ذخیرهٔ والد دیده شود.
     */
    public function saveItems(bool $quiet = false): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $items = $this->sanitizeItems($this->items);
        $json = count($items) ? json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';

        option_update('vitrin_hstrip_items', $json);

        $this->items = $items ?: $this->defaultItems();
        $this->savedLabel = $items ? (count($items) . ' مورد ذخیره شد') : 'پیش‌فرض قالب (حذف موارد سفارشی)';

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        try {
            activity()
                ->causedBy($admin)
                ->withProperties([
                    'action' => 'نوار بالای هدر را ویرایش کرد',
                    'changes' => ['تعداد موارد' => count($items)],
                    'ip' => request()->ip(),
                ])
                ->log("مدیر {$adminName} نوار بالای هدر (Hstrip) را با " . count($items) . ' مورد ذخیره کرد.');
        } catch (\Throwable $e) {
            /* activity logger اختیاری است */
        }

        // فاز ۲۵۶ — در ذخیرهٔ همراه با «ذخیره تغییرات» والد بی‌صدا (بدون toast)
        if (! $quiet) {
            $this->dispatch('toast', message: 'نوار بالای هدر ذخیره شد (' . count($items) . ' مورد).', type: 'success');
        }
    }

    public function render()
    {
        return view('front::livewire.admin.hstrip', [
            'icons' => $this->filtered_icons,
        ]);
    }
}
