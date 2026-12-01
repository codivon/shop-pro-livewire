<?php

namespace Themes\SaniarTheme\src\Livewire\Admin;

use Livewire\Attributes\On;
use Livewire\Component;
use Themes\SaniarTheme\src\Support\PaletteEngine;

/**
 * SaniarTheme — تنظیمات ظاهری قالب (فاز ۲۰۸ — فاز ۲۱۰)
 * ---------------------------------------------------------------------------
 * کارتِ کاملاً اختصاصیِ قالب در صفحهٔ «تنظیمات قالب» پنل مدیریت:
 *   • ۱۲ پالت آماده + شخصی‌سازی (کد HEX دلخواه)
 *   • اسلایدر گرمی/سردی رنگ (چرخش Hue به سمت گرم/سرد + کم‌رنگ/پررنگ)
 *   • تولید طیف ۵۰..۹۵۰ با پیش‌نمایش زنده
 *   • حالت پیش‌فرض روشن/تیرهٔ سایت
 *   • فاز ۲۱۰ — رنگ فونت (متن) سایت؛ جدا برای حالت روشن و تم شب؛
 *     خالی بودن هرکدام = پیش‌فرض قالب (بدون بازنویسی متغیر --color-site).
 *   • ذخیرهٔ پوسته در option «saniar_appearance» (مستقل از زبان) —
 *     فرانت همان لحظه با تزریق متغیرهای CSS در master.blade.php
 *     کل تم را با رنگ‌های جدید می‌بیند.
 *   • فاز ۲۲۵ — دکمهٔ «ذخیره پوسته» حذف شد؛ ذخیره از دکمهٔ «ذخیره تغییرات»
 *     فرم والد انجام می‌شود (submit والد در JS رهگیری می‌شود؛ saveSkin با
 *     $quiet=true صدا زده می‌شود تا فقط یک toast دیده شود) و دکمهٔ
 *     «بازگشت به پیش‌فرض» به نوار ذخیرهٔ پایین صفحهٔ والد منتقل شد
 *     (رویداد theme-appearance-reset → resetSkin).
 *
 * پیش‌نمایش زنده کاملاً سمت مرورگر (JS داخل ویو) انجام می‌شود و
 * شبکه فقط هنگام ذخیره/بازگشت به پیش‌فرض درگیر است؛ منبع حقیقتِ
 * ذخیره‌شده همیشه PaletteEngine (PHP) است.
 *
 * این کامپوننت داخل فرمِ ThemeSettings رندر می‌شود؛ همهٔ دکمه‌هایش
 * type="button" هستند تا فرم والد submit نشود.
 */
class AppearanceSettings extends Component
{
    /** کلید پالت انتخاب‌شده (رندر سرور برای انتخابِ اولیه) */
    public string $palette = PaletteEngine::DEFAULT_PALETTE;

    /** گرمی/سردی: −۱۰۰ (بسیار گرم) تا +۱۰۰ (بسیار سرد) */
    public int $warmth = 0;

    /** رنگ اصلی حالت شخصی‌سازی */
    public string $custom = PaletteEngine::DEFAULT_CUSTOM;

    /** حالت پیش‌فرض سایت: light | dark */
    public string $mode = 'light';

    /** فاز ۲۱۰ — رنگ فونت (متن) سایت در حالت روشن؛ خالی = پیش‌فرض قالب */
    public string $fontColor = '';

    /** فاز ۲۱۰ — رنگ فونت (متن) سایت در تم شب؛ خالی = پیش‌فرض قالب */
    public string $fontColorDark = '';

    /** برچسب وضعیت ذخیره‌شده (نشان «ذخیره‌سازی: …») */
    public string $savedLabel = '';

    /** آیا پوسته‌ای ذخیره شده است؟ */
    public bool $saved = false;

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $state = PaletteEngine::stateFromOption();

        $this->palette = $state['palette'];
        $this->warmth = (int) $state['warmth'];
        $this->custom = $state['custom'];
        $this->mode = $state['mode'];
        $this->fontColor = (string) ($state['font_color'] ?? '');
        $this->fontColorDark = (string) ($state['font_color_dark'] ?? '');
        $this->savedLabel = $state['label'];
        $this->saved = $state['saved'];
    }

    /**
     * همگام‌سازی وضعیت از JS (قبل از ذخیره) — یک رفت‌وبرگشت برای همهٔ مقادیر.
     */
    public function syncState($palette = null, $warmth = null, $custom = null, $mode = null, $fontColor = null, $fontColorDark = null): void
    {
        if (is_string($palette) && $palette !== '') {
            $this->palette = $palette;
        }
        if ($warmth !== null && $warmth !== '') {
            $this->warmth = max(-100, min(100, (int) $warmth));
        }
        if (is_string($custom) && $custom !== '') {
            $this->custom = PaletteEngine::normalizeHex($custom, $this->custom);
        }
        if (is_string($mode) && in_array($mode, ['light', 'dark'], true)) {
            $this->mode = $mode;
        }
        if (is_string($fontColor)) {
            $this->fontColor = PaletteEngine::normalizeHexOrNull($fontColor) ?? '';
        }
        if (is_string($fontColorDark)) {
            $this->fontColorDark = PaletteEngine::normalizeHexOrNull($fontColorDark) ?? '';
        }
    }

    /**
     * ذخیرهٔ پوسته — همان لحظه روی فرانت اعمال می‌شود.
     * فاز ۲۲۵ — از دکمهٔ «ذخیره تغییرات» فرم والد هم صدا زده می‌شود:
     * در آن حالت ($quiet = true) toast جداگانه نمی‌دهد تا فقط پیام ذخیرهٔ والد دیده شود؛
     * نشان «ذخیره‌سازی» سربرگ کارت به‌روز می‌شود و لاگ اکتیویتی ثبت می‌ماند.
     */
    public function saveSkin(bool $quiet = false): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $previous = PaletteEngine::stateFromOption();
        $payload = PaletteEngine::resolve($this->palette, $this->warmth, $this->custom, $this->mode, [
            'font_color'      => $this->fontColor,
            'font_color_dark' => $this->fontColorDark,
        ]);

        if (PaletteEngine::isDefaultState($payload)) {
            $payload['label'] = 'گرادیان اینستاگرامی (پیش‌فرض)';
        }

        option_update(PaletteEngine::OPTION_KEY, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // لاگ اکتیویتی مطابق سبک بقیهٔ بخش‌های پنل
        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->causedBy($admin)
            ->withProperties([
                'action' => 'پوستهٔ رنگی قالب را ذخیره کرد',
                'changes' => [
                    'from' => $previous['saved'] ? $previous['label'] : 'پیش‌فرض',
                    'to' => [
                        'پالت' => $payload['label'],
                        'رنگ اصلی' => $payload['base'],
                        'گرمی/سردی' => $payload['warmth'],
                        'حالت پیش‌فرض' => $payload['mode'] === 'dark' ? 'تیره' : 'روشن',
                        'رنگ فونت (روشن)' => $payload['font_color'] ?? 'پیش‌فرض',
                        'رنگ فونت (تم شب)' => $payload['font_color_dark'] ?? 'پیش‌فرض',
                    ],
                ],
                'ip' => request()->ip(),
            ])
            ->log("مدیر {$adminName} پوستهٔ رنگی قالب را ذخیره کرد: «{$payload['label']}» — رنگ اصلی {$payload['base']}");

        $this->savedLabel = $payload['label'];
        $this->saved = true;

        // فاز ۲۲۵ — در ذخیرهٔ همراه با «ذخیره تغییرات» والد بی‌صدا (بدون toast)
        if (! $quiet) {
            $this->dispatch('toast', message: 'پوستهٔ «'.$payload['label'].'» ذخیره شد و روی کل سایت اعمال گردید.', type: 'success');
        }
    }

    /**
     * بازگشت به پیش‌فرض (گرادیان اینستاگرامی، بدون گرمی، حالت روشن).
     * فاز ۲۲۵ — دکمه‌اش از خود کارت به نوار ذخیرهٔ پایین صفحهٔ «تنظیمات قالب»
     * منتقل شد؛ از آنجا با رویداد theme-appearance-reset به اینجا می‌رسد.
     */
    #[On('theme-appearance-reset')]
    public function resetSkin(): void
    {
        auth('adminPanel')->user()?->can('themes.settings') ?: abort(403);

        $previous = PaletteEngine::stateFromOption();

        option_update(PaletteEngine::OPTION_KEY, '');

        $admin = auth('adminPanel')->user();
        $adminName = $admin->full_name ?? $admin->name ?? 'مدیر';

        activity()
            ->causedBy($admin)
            ->withProperties([
                'action' => 'پوستهٔ رنگی قالب به پیش‌فرض بازگشت',
                'changes' => [
                    'from' => $previous['saved'] ? $previous['label'] : 'پیش‌فرض',
                    'to' => 'گرادیان اینستاگرامی (پیش‌فرض)',
                ],
                'ip' => request()->ip(),
            ])
            ->log("مدیر {$adminName} پوستهٔ رنگی قالب را به پیش‌فرض بازگرداند.");

        $default = PaletteEngine::defaultPayload();

        $this->palette = PaletteEngine::DEFAULT_PALETTE;
        $this->warmth = 0;
        $this->custom = PaletteEngine::DEFAULT_CUSTOM;
        $this->mode = 'light';
        $this->fontColor = '';
        $this->fontColorDark = '';
        $this->savedLabel = $default['label'];
        $this->saved = false;

        // وضعیت تازه برای JS (UI انتخاب‌ها و طیف باید ریست شود)
        $this->dispatch('appearance-reset', palette: $this->palette, warmth: $this->warmth, custom: $this->custom, mode: $this->mode, fontColor: '', fontColorDark: '', label: $this->savedLabel);

        $this->dispatch('toast', message: 'پوستهٔ قالب به حالت پیش‌فرض بازگشت.', type: 'info');
    }

    public function render()
    {
        // طیف و رنگ‌های زندهٔ سمت سرور برای رندر اولیه؛ پس از آن JS لحظه‌ای به‌روزرسانی می‌کند
        $preview = PaletteEngine::resolve($this->palette, $this->warmth, $this->custom, $this->mode, [
            'font_color'      => $this->fontColor,
            'font_color_dark' => $this->fontColorDark,
        ]);

        return view('front::livewire.admin.appearance', [
            'palettes' => PaletteEngine::palettes(),
            'preview' => $preview,
        ]);
    }
}
