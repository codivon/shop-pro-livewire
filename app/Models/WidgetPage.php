<?php

namespace App\Models;

use App\Traits\Languageable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

/**
 * فاز ۲۴۷ — صفحهٔ ابزارک (چیدمان قابل‌ذخیرهٔ صفحهٔ اصلی/مقالات)
 * ---------------------------------------------------------------------------
 * گام اول پنل ابزارک‌ها: مدیر کارت «صفحه‌ها» را می‌بیند؛ هر کارت یک چیدمان
 * کامل از ابزارک‌هاست (مثل «صفحه اصلی 1») و با کلیک وارد مدیریت ابزارک‌های
 * همان صفحه می‌شود. فقط یک صفحه در هر (page, theme, lang) فعال است و فرانت
 * ابزارک‌های همان صفحه را رندر می‌کند.
 *
 * بک‌آپ/بازیابی: ساختار کامل صفحه + ابزارک‌ها + options در JSON
 * (kind = shoppro-widget-pages) خروجی گرفته می‌شود و قابل بازگرداندن است.
 */
class WidgetPage extends Model
{
    use Languageable;

    protected $guarded = ['id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function widgets()
    {
        return $this->hasMany(Widget::class);
    }

    /** برچسب فارسی نوع صفحه (home / posts) */
    public static function pageLabel(string $page): string
    {
        return match ($page) {
            'home'  => 'صفحه اصلی',
            'posts' => 'مقالات',
            default => $page,
        };
    }

    /** برچسب فارسی نوع همین صفحه */
    public function label(): string
    {
        return static::pageLabel((string) $this->page);
    }

    /**
     * id صفحهٔ فعال برای (نوع صفحه + قالب [+ زبان]).
     * اولویت: صفحهٔ فعالِ همین زبان ← هر صفحهٔ فعال ← آخرین صفحهٔ ساخته‌شده.
     * خروجی null یعنی هیچ صفحه‌ای وجود ندارد ⇒ فرانت به رفتار قدیمی
     * (ویجت‌های بدون widget_page_id) برمی‌گردد.
     *
     * گارد کامل جدول/اتصال: هر خطایی (مثلاً اجرای کد قدیمی قبل از migrate)
     * بدون کرش، null برمی‌گرداند.
     */
    public static function activeIdFor(string $page, string $theme, ?string $lang = null): ?int
    {
        try {
            if (! Schema::hasTable('widget_pages')) {
                return null;
            }

            $base = static::query()->where('page', $page)->where('theme', $theme);

            if ($lang !== null) {
                $id = (clone $base)->where('lang', $lang)->where('is_active', true)->value('id');

                if ($id) {
                    return (int) $id;
                }
            }

            $id = (clone $base)->where('is_active', true)->orderBy('id')->value('id');

            if ($id) {
                return (int) $id;
            }

            $id = (clone $base)->orderByDesc('id')->value('id');

            return $id ? (int) $id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
