<?php

namespace App\Observers;

use App\Models\Menu;
use Illuminate\Support\Facades\Cache;

/**
 * باطل‌سازی کش درخت منوی فرانت.
 *
 * قبلاً «front.menu.data» (کش ۵ دقیقه‌ای کامپوزر تم) هیچ‌وقت باطل نمی‌شد؛
 * ادمین منو می‌ساخت/ویرایش می‌کرد ولی فرانت تا ۵ دقیقه همان درخت قبلی را
 * نشان می‌داد («منوهایی که انتخاب می‌کنم را نمی‌آورد»).
 * این آبزروبر همهٔ مسیرهای تغییر منو (پنل جدید لایووایر، کنترلر قدیمی، سیدر) را پوشش می‌دهد.
 */
class MenuObserver
{
    public function saved(Menu $menu): void
    {
        $this->forget();
    }

    public function deleted(Menu $menu): void
    {
        $this->forget();
    }

    /*
    | فاز ۱۶ — مسیرهای دسته‌جمعی پنل (MenuManager: حذف با whereIn، ذخیرهٔ درخت
    | SortableJS و جابه‌جایی‌ها) با کوئری خام اجرا می‌شوند و رویداد مدل (deleted/
    | saved) هیچ‌وقت روی آن‌ها fire نمی‌شود؛ یعنی کش تا ۵ دقیقه کهنه می‌ماند و
    | «منو را حذف کردم ولی همچنان نمایش می‌دهد». این متد استاتیک همهٔ نقاط
    | تغییرِ دسته‌جمعی هم مستقیم صدا می‌زنند تا باطل‌سازی قطعی باشد.
    */
    public static function invalidateFrontCache(): void
    {
        Cache::forget('front.menu.data');
    }

    protected function forget(): void
    {
        self::invalidateFrontCache();
    }
}
