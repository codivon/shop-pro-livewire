<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * فاز ۲۴۷ — صفحه‌ساز ابزارک‌ها (چیدمان‌های چندگانهٔ «صفحهٔ اصلی» و «مقالات») + بک‌آپ/بازیابی
 * ---------------------------------------------------------------------------
 * تا الان برای هر section (home/posts) فقط یک مجموعهٔ تختِ ابزارک وجود داشت.
 * با این مایگریشن مفهوم «صفحهٔ ابزارک» اضافه می‌شود:
 *   • جدول widget_pages = هر ردیف یک «صفحه» با عنوان دلخواه (مثل «صفحه اصلی 1»)
 *   • ستون widgets.widget_page_id = ابزارک‌های متعلق به هر صفحه
 *   • backfill: برای هر ترکیب (page, theme, lang) موجود در widgets یک
 *     «چیدمان پیش‌فرض» ساخته می‌شود که فعال است و ویجت‌های فعلی به آن
 *     متصل می‌شوند ⇒ رفتار فرانت دست‌نخورده می‌ماند (فقط یک صفحهٔ فعال).
 *
 * قاعدهٔ فعال‌بودن: در هر (page, theme, lang) فقط یک صفحه فعال است و
 * فرانت ابزارک‌های همان صفحه را رندر می‌کند (WidgetPage::activeIdFor).
 */
class CreateWidgetPagesTable extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('widget_pages')) {
            Schema::create('widget_pages', function (Blueprint $table) {
                $table->id();
                $table->string('page', 50)->default('home'); // نوع صفحه: home | posts
                $table->string('title');                     // عنوان چیدمان (نمایش در کارت‌ها)
                $table->string('theme', 100);                // قالب مالک
                $table->string('lang', 30)->default('fa');
                $table->boolean('is_active')->default(false); // چیدمان فعال روی سایت
                $table->timestamps();

                $table->index('page');
                $table->index('theme');
                $table->index('lang');
                $table->index('is_active');
                $table->index(['page', 'theme', 'lang', 'is_active']);
            });
        }

        /* اتصال ویجت‌ها به صفحهٔ ابزارک — حذف صفحه = حذف ابزارک‌های آن (FK cascade)
         * (widget_options هم به widgets با FK cascade وصل است ⇒ کل زنجیره پاک می‌شود) */
        if (Schema::hasTable('widgets') && ! Schema::hasColumn('widgets', 'widget_page_id')) {
            Schema::table('widgets', function (Blueprint $table) {
                $table->unsignedBigInteger('widget_page_id')->nullable();
                $table->index('widget_page_id');
                $table->foreign('widget_page_id')->references('id')->on('widget_pages')->onDelete('cascade');
            });
        }

        /* ===== backfill: هر ویجتِ بدون صفحه → «چیدمان پیش‌فرض» فعال همان (page, theme, lang) ===== */
        if (Schema::hasTable('widgets') && Schema::hasColumn('widgets', 'widget_page_id')) {
            $labels = ['home' => 'صفحه اصلی', 'posts' => 'مقالات'];

            $combos = DB::table('widgets')
                ->select('page', 'theme', 'lang')
                ->whereNull('widget_page_id')
                ->distinct()
                ->get();

            foreach ($combos as $combo) {
                $pageId = DB::table('widget_pages')->insertGetId([
                    'page'       => $combo->page ?: 'home',
                    'title'      => 'چیدمان پیش‌فرض '.($labels[$combo->page] ?? $combo->page),
                    'theme'      => (string) $combo->theme,
                    'lang'       => $combo->lang ?: 'fa',
                    'is_active'  => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $query = DB::table('widgets')->whereNull('widget_page_id');

                // مقایسهٔ NULL-safe (برخلاف where('col', null))
                foreach (['page', 'theme', 'lang'] as $column) {
                    $value = $combo->$column;

                    $query->where(
                        $column,
                        $value === null ? null : (string) $value
                    );
                }

                $query->update(['widget_page_id' => $pageId]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('widgets') && Schema::hasColumn('widgets', 'widget_page_id')) {
            Schema::table('widgets', function (Blueprint $table) {
                try {
                    $table->dropForeign(['widget_page_id']);
                } catch (\Throwable $e) {
                }

                try {
                    $table->dropIndex(['widget_page_id']);
                } catch (\Throwable $e) {
                }

                $table->dropColumn('widget_page_id');
            });
        }

        Schema::dropIfExists('widget_pages');
    }
}
