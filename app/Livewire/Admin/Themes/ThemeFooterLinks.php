<?php

namespace App\Livewire\Admin\Themes;

use App\Models\Link;
use App\Models\WidgetPage;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * فاز ۱۴ — مدیریت «لینک‌های فوتر» اختصاصی قالب فعال (داخل امکانات قالب).
 * ---------------------------------------------------------------------------
 * درخواست کاربر: بخش «لینک‌های فوتر» پنل (LinkIndex/LinkGroups سراسری) به
 * امکانات قالب منتقل شود ولی اختصاصیِ هر قالب باشد، حرفه‌ای‌تر شود و بتوان
 * تعیین کرد هر گروه در کدام صفحه‌ها نمایش داده شود (مثل «تنظیمات بر اساس
 * صفحه‌ها»: مشترک = همهٔ صفحه‌ها، یا صفحات صفحه‌ساز قالب فعال).
 *
 * ساختار داده (JSON در option با کلید theme_footer_links_{قالب}):
 *   ['groups' => [
 *       ['title' => 'دسترسی سریع', 'enabled' => true, 'pages' => [3, 5],
 *        'links' => [['title' => 'درباره ما', 'url' => '/about',
 *                     'enabled' => true, 'new_tab' => false], ...]],
 *   ]]
 *
 * pages خالی = نمایش در همهٔ صفحه‌ها؛ در غیر این صورت فقط صفحات ابزارکِ
 * انتخاب‌شدهٔ قالب فعال (front_widget_page_context در فرانت ست می‌شود).
 *
 * انتقال خودکار: اگر option خالی باشد و لینک‌های قدیمی جدول links موجود
 * باشند، در اولین باز شدن همین صفحه به‌صورت گروه‌بندی‌شده وارد می‌شوند
 * (بخش قدیمی سراسری برای قالب‌های دیگر دست‌نخورده می‌ماند).
 */
#[Layout('admin-panel::layout')]
#[Title('لینک‌های فوتر قالب')]
class ThemeFooterLinks extends Component
{
    /** گروه‌ها — هر گروه آرایه‌ای از title/enabled/pages/links */
    public array $groups = [];

    /** تأیید حذف گروه (ایندکس) */
    public ?int $confirmingGroupDelete = null;

    /** عنوان گروه جدید برای «افزودن گروه» */
    public string $newGroupTitle = '';

    /** آیا داده‌های این صفحه از بخش قدیمی (جدول links) منتقل شده؟ */
    public bool $migratedFromLegacy = false;

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $raw = option($this->optionKey(), '');

        $data = json_decode((string) $raw, true);

        if (is_array($data) && isset($data['groups']) && is_array($data['groups']) && $data['groups'] !== []) {
            $this->groups = $this->normalize($data['groups']);

            return;
        }

        /* ---------- انتقال یک‌باره از بخش قدیمی (جدول links) ---------- */
        $this->groups = $this->migrateLegacyLinks();
        $this->migratedFromLegacy = $this->groups !== [];
    }

    /** کلید option اختصاصیِ قالب فعال */
    public static function optionKey(): string
    {
        return 'theme_footer_links_'.self::themeSlug();
    }

    /** اسلاگ نام قالب فعال (هم‌قرارداد هلپرهای فرانت تم‌ها) */
    public static function themeSlug(): string
    {
        $theme = (string) config('front.theme_name', 'theme');

        return strtolower(preg_replace('/[^A-Za-z0-9]+/', '_', $theme)) ?: 'theme';
    }

    /**
     * کلید کش فرانت فوتر قالب فعال — فاز ۱۵: تم‌محور شد.
     * همهٔ تم‌ها (NexusTheme/VitrinTheme/SaniarTheme/WeblakShop) در هلپر خودشان
     * گروه‌های فوتر را با همین کلید «footer.theme.links.{اسلاگ‌قالب}» کش می‌کنند
     * تا save() بتواند دقیقاً کشِ قالب فعال را بشکند.
     */
    public static function cacheKey(): string
    {
        return 'footer.theme.links.'.self::themeSlug();
    }

    /**
     * صفحات ابزارکِ قالب فعال برای «نمایش در صفحه‌ها» —
     * همان لیست زمینه‌های بخش «تنظیمات بر اساس صفحه‌ها».
     */
    public function widgetPages(): array
    {
        if (! class_exists(WidgetPage::class) || ! \Schema::hasTable('widget_pages')) {
            return [];
        }

        return WidgetPage::query()
            ->where('theme', config('front.theme_name'))
            ->orderBy('page')
            ->orderBy('id')
            ->get()
            ->map(fn ($wp) => [
                'id'    => (int) $wp->id,
                'label' => trim((string) $wp->title) !== ''
                    ? \App\Models\WidgetPage::pageLabel((string) $wp->page).' — '.(string) $wp->title
                    : \App\Models\WidgetPage::pageLabel((string) $wp->page).' #'.$wp->id,
                'type'  => (string) $wp->page,
            ])->all();
    }

    /* ============================ گروه‌ها ============================ */

    public function addGroup(): void
    {
        $title = trim($this->newGroupTitle);

        $this->groups[] = [
            'title'   => $title !== '' ? $title : 'گروه جدید',
            'enabled' => true,
            'pages'   => [],
            'links'   => [],
        ];

        $this->newGroupTitle = '';
    }

    public function removeGroup(int $index): void
    {
        if (isset($this->groups[$index])) {
            unset($this->groups[$index]);
            $this->groups = array_values($this->groups);
        }

        $this->confirmingGroupDelete = null;
    }

    public function moveGroup(int $index, string $dir): void
    {
        $to = $dir === 'up' ? $index - 1 : $index + 1;

        if (! isset($this->groups[$to]) || ! isset($this->groups[$index])) {
            return;
        }

        [$this->groups[$to], $this->groups[$index]] = [$this->groups[$index], $this->groups[$to]];
        $this->groups = array_values($this->groups);
    }

    /** افزودن لینک به یک گروه */
    public function addLink(int $index): void
    {
        if (! isset($this->groups[$index])) {
            return;
        }

        $this->groups[$index]['links'][] = [
            'title'   => '',
            'url'     => '',
            'enabled' => true,
            'new_tab' => false,
        ];
    }

    public function removeLink(int $groupIndex, int $linkIndex): void
    {
        if (isset($this->groups[$groupIndex]['links'][$linkIndex])) {
            unset($this->groups[$groupIndex]['links'][$linkIndex]);
            $this->groups[$groupIndex]['links'] = array_values($this->groups[$groupIndex]['links']);
        }
    }

    public function moveLink(int $groupIndex, int $linkIndex, string $dir): void
    {
        $to = $dir === 'up' ? $linkIndex - 1 : $linkIndex + 1;
        $links = $this->groups[$groupIndex]['links'] ?? null;

        if (! is_array($links) || ! isset($links[$to]) || ! isset($links[$linkIndex])) {
            return;
        }

        [$links[$to], $links[$linkIndex]] = [$links[$linkIndex], $links[$to]];
        $this->groups[$groupIndex]['links'] = array_values($links);
    }

    /* ============================ ذخیره ============================ */

    public function save(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $this->groups = $this->normalize($this->groups);

        /* گروه بی‌عنوان و بی‌لینک حذف می‌شود */
        $this->groups = array_values(array_filter(
            $this->groups,
            fn ($g) => trim((string) ($g['title'] ?? '')) !== '' && count($g['links'] ?? []) > 0
        ));

        option_update(
            $this->optionKey(),
            json_encode(['groups' => array_values($this->groups)], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        /* کش فرانت فوتر قالب بشکند (کلید تم‌محور — هم‌قرارداد هلپرهای تم‌ها؛
           کلید قدیمی تم Nexus هم برای دورهٔ گذار پاک می‌شود) */
        Cache::forget(self::cacheKey());
        Cache::forget('nexus.footer.links');

        $this->dispatch('toast', message: 'لینک‌های فوتر قالب ذخیره شد.');
    }

    /** نرمال‌سازی کامل ساختار گروه‌ها/لینک‌ها */
    private function normalize(array $groups): array
    {
        $out = [];

        foreach ($groups as $group) {
            if (! is_array($group)) {
                continue;
            }

            $links = [];

            foreach ((array) ($group['links'] ?? []) as $link) {
                if (! is_array($link)) {
                    continue;
                }

                $links[] = [
                    'title'   => trim((string) ($link['title'] ?? '')),
                    'url'     => trim((string) ($link['url'] ?? '')),
                    'enabled' => (bool) ($link['enabled'] ?? true),
                    'new_tab' => (bool) ($link['new_tab'] ?? false),
                ];
            }

            $out[] = [
                'title'   => trim((string) ($group['title'] ?? '')),
                'enabled' => (bool) ($group['enabled'] ?? true),
                /* صفحات = شناسه‌های عددی؛ خالی = همهٔ صفحه‌ها */
                'pages'   => array_values(array_unique(array_filter(
                    array_map('intval', (array) ($group['pages'] ?? [])),
                    fn ($v) => $v > 0
                ))),
                'links'   => $links,
            ];
        }

        return $out;
    }

    /** انتقال لینک‌های بخش قدیمی پنل (جدول links) به ساختار جدید */
    private function migrateLegacyLinks(): array
    {
        try {
            if (! \Schema::hasTable((new Link)->getTable()) || Link::query()->count() === 0) {
                return [];
            }

            /* فهرست گروه‌های قدیمی — فاز ۱۵: منطق LinkGroups (حذف‌شده) همین‌جا
               درون‌خطی شد: گروه‌های ثابت کانفیگ front.linkGroups + گروه‌های
               افزودهٔ مدیر با options کلید link_groups_{n} */
            $titles = self::legacyGroupTitles();

            $grouped = Link::query()->orderBy('ordering')->get()->groupBy('link_group_id');
            $out = [];

            foreach ($grouped as $groupKey => $links) {
                $links = $links->filter(fn ($l) => trim((string) $l->title) !== '');

                if ($links->isEmpty()) {
                    continue;
                }

                $out[] = [
                    'title'   => $titles[(string) $groupKey] ?? ('گروه '.$groupKey),
                    'enabled' => true,
                    'pages'   => [],
                    'links'   => $links->map(fn ($l) => [
                        'title'   => (string) $l->title,
                        'url'     => (string) $l->link,
                        'enabled' => true,
                        'new_tab' => false,
                    ])->values()->all(),
                ];
            }

            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * گروه‌های قدیمی (فاز ۱۵ — جایگزین LinkGroups::allGroups حذف‌شده):
     * گروه‌های ثابت کانفیگ front.linkGroups + گروه‌های افزودهٔ مدیر (options).
     * خروجی: [کلید => عنوان نمایشی]
     */
    private function legacyGroupTitles(): array
    {
        $titles = [];

        try {
            $configGroups = collect(config('front.linkGroups', []))
                ->filter(fn ($group) => isset($group['key']))
                ->values();

            $configKeys = $configGroups->pluck('key')->all();

            foreach ($configGroups as $group) {
                $titles[(string) $group['key']] = (string) ($group['name'] ?? $group['key']);
            }

            $extraGroups = \App\Models\Option::query()
                ->where('option_name', 'like', 'link_groups_%')
                ->where('lang', app()->getLocale())
                ->get();

            foreach ($extraGroups as $option) {
                $key = (int) str_replace('link_groups_', '', $option->option_name);

                if (in_array($key, $configKeys, true)) {
                    continue;
                }

                $titles[(string) $key] = (string) $option->option_value;
            }
        } catch (\Throwable $e) {
            return $titles;
        }

        return $titles;
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.themes.theme-footer-links')
            ->title('لینک‌های فوتر قالب');
    }
}
