<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * فاز ۴ — «شخصی‌سازی اختصاصی هر گروه نمایش» برای اسلایدرها
 * ---------------------------------------------------------------------------
 * درخواست کاربر: در فرم افزودن/ویرایش اسلایدر، وقتی در «گروه‌های نمایش» گروهی
 * (مثلاً «اسلایدر هیرو» ابزارک NX-01 قالب نکسوس) تیک می‌خورد، فیلدهای
 * شخصی‌سازی همان گروه باز شود — متن/آدرس/آیکون دو دکمهٔ CTA، سه کارت شناور
 * کنار تصویر (با آیکون) و آیتم‌های آماری زیر دکمه‌ها — تا اسلایدر کاملاً
 * داینامیک شود.
 *
 *   • فهرست فیلدهای هر گروه توسط خود قالب فعال تعریف می‌شود
 *     (themes/{Theme}/config/general.php → sliderGroups → هر گروه → 'fields')
 *     و از طریق theme_slider_groups() به فرم ادمین می‌رسد؛ قالب‌هایی که
 *     فیلدی تعریف نکنند هیچ پنل اضافه‌ای در فرم نمی‌بینند (سازگار با عقب).
 *   • مقادیر در ستون JSON «group_settings» رکورد اسلایدر ذخیره می‌شود:
 *       ['hero_slider' => ['btn1_url' => '/products', ...]]
 *   • فرم فقط مقادیر گروه‌های فعلاً انتخاب‌شده را می‌نویسد؛ null یعنی
 *     هیچ شخصی‌سازی‌ای ثبت نشده و ویو به تنظیمات دستی ابزارک فالبک می‌کند.
 */
class AddGroupSettingsToSliders extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sliders') && ! Schema::hasColumn('sliders', 'group_settings')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->json('group_settings')->nullable()->after('groups');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('sliders') && Schema::hasColumn('sliders', 'group_settings')) {
            Schema::table('sliders', function (Blueprint $table) {
                $table->dropColumn('group_settings');
            });
        }
    }
}
