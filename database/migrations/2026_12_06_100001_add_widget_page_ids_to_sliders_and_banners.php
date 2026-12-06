<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * فاز ۲۵۵ — «صفحه‌های هدف صفحه‌ساز» برای اسلایدرها و بنرها
 * ---------------------------------------------------------------------------
 * درخواست کاربر: در فرم افزودن/ویرایش اسلایدر و بنر، گزینه‌ای زیر «نمایش در صفحه»
 * اضافه شود تا بتوان صفحه‌هایی که در /admin/widgets ساخته شده‌اند (WidgetPage)
 * را انتخاب کرد و آن اسلایدر/بنر فقط در همان صفحه‌ها نمایش داده شود.
 *
 *   • ستون widget_page_ids (JSON nullable) روی sliders و banners
 *     — null یا [] یعنی «همهٔ صفحه‌ها» (رفتار پیش‌فرض و کاملاً سازگار با عقب؛
 *       هیچ ردیف موجودی تغییر نمی‌کند)
 *   • فیلتر نمایش در فرانت با اسکوپ forWidgetPage() اعمال می‌شود
 *   • برچسب فرم: «صفحه‌های هدف صفحه‌ساز» — جدا از «نمایش در صفحه» (home/posts)
 *
 * نکتهٔ چندقالبی: فقط شناسهٔ صفحه‌های ابزارک «قالب فعال» در فرم نشان داده می‌شود؛
 * شناسه‌های قالب‌های دیگر در DB دست‌نخورده می‌مانند (با تغییر قالب دوباره ظاهر می‌شوند).
 */
class AddWidgetPageIdsToSlidersAndBanners extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sliders') && ! Schema::hasColumn('sliders', 'widget_page_ids')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->json('widget_page_ids')->nullable()->after('groups');
            });
        }

        if (Schema::hasTable('banners') && ! Schema::hasColumn('banners', 'widget_page_ids')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->json('widget_page_ids')->nullable()->after('groups');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sliders') && Schema::hasColumn('sliders', 'widget_page_ids')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->dropColumn('widget_page_ids');
            });
        }

        if (Schema::hasTable('banners') && Schema::hasColumn('banners', 'widget_page_ids')) {
            Schema::table('banners', function (Blueprint $table) {
                $table->dropColumn('widget_page_ids');
            });
        }
    }
}
