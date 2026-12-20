<?php

namespace Tests\Feature\Packages;

use App\Livewire\Admin\Packages\PackageIndex;
use App\Models\Admin;
use App\Models\InstalledModule;
use App\Models\InstalledTheme;
use App\Models\ModuleInstallLog;
use App\Support\MarketplaceSettings;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\Attributes\TestDox;
use Tests\Support\ShopTestSetup;
use Tests\TestCase;

/**
 * فاز ۲۹۵ — کنترل حجم snapshot لایووایر بازار + رفع «قفل ابدی مودال پیشرفت».
 * ---------------------------------------------------------------------------
 * باگ ۱ (خطای کاربر: «صفحه دوم پکیج نمی‌رود» + ERR_CONNECTION_RESET):
 *   سرور بازار برای یک پکیج descriptionِ ~۶۴KB می‌دهد؛ با ۱۲ پکیج در هر صفحه
 *   snapshot هر POST لایووایر تا ~۴۲۰KB می‌رسید و WAF/شبکهٔ داخلی چنین بدنه‌ای
 *   را به‌صورت متناوب RESET می‌کرد. راهکار: لاغرسازی props ویو (برش description
 *   + حذف کلیدهای سنگین) — کارت‌ها فقط فیلدهای سبک می‌خواهند و مودال جزئیات
 *   دیتای خودش را جدا می‌خواند.
 *
 * باگ ۲ (رفتار زنده روی هاست: مودال «در حال نصب اسمبل هوشمند» در ۳۵٪ قفل شد
 *   و کل صفحه بلاک ماند): نصبِ updating که job آن مرده، برای همیشه updating
 *   می‌ماند. راهکار: سقف ۱۰ دقیقه بدون پیشرفت ⇒ خودکار failed ⇒ مودال می‌بندد.
 */
class MarketPayloadTest extends TestCase
{
    use ShopTestSetup;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpShop();
    }

    /* ================= کمکی‌ها ================= */

    private function newCreator(): Admin
    {
        Gate::define('packages.index', fn ($user = null) => true);
        Gate::define('packages.installed', fn ($user = null) => true);

        $creator = Admin::create([
            'first_name' => 'تست',
            'last_name' => 'پیلود ۹۵',
            'username' => 'payload95-'.Str::random(6),
            'email' => 'payload95-'.Str::random(6).'@test.ir',
            'password' => Hash::make('secret1234'),
            'level' => 'creator',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($creator, 'adminPanel');

        return $creator;
    }

    /** پکیج فیک با descriptionِ سنگین ~۶۴KB (قرارداد واقعی سرور بازار) */
    private function fatPackage(string $slug = 'fat-desc-package'): array
    {
        return [
            'slug' => $slug,
            'name' => 'پکیج با توضیح سنگین',
            // ~۶۴KB HTML مثل پاسخ واقعی سرور بازار (ریشهٔ snapshot ۴۲۰KB)
            'description' => '<p>'.str_repeat('توضیح طولانی برای تست حجم — ', 2200).'</p>',
            'short_description' => 'توضیح کوتاه پکیج',
            'meta_description' => 'متا',
            'author' => 'تست',
            'category' => 'shop',
            'is_free' => true,
            'price' => 0,
            'default_price' => 0,
            'version' => '1.0.0',
            'latest_version' => [
                'version' => '1.0.0',
                'changelog' => str_repeat('چنج‌لاگ سنگین — ', 2000),
                'released_at' => '2026-01-01',
            ],
            'active_versions' => [['version' => '1.0.0']],
            'active_pricing_plans' => [['id' => 1, 'price' => 0, 'discount_price' => 0, 'duration_months' => 0]],
            'versions' => [['version' => '1.0.0', 'notes' => str_repeat('x', 4000)]],
        ];
    }

    /** قالب فیک با descriptionِ سنگین */
    private function fatTemplate(string $slug = 'fat-desc-template'): array
    {
        return [
            'slug' => $slug,
            'name' => 'قالب با توضیح سنگین',
            'description' => '<p>'.str_repeat('توضیح طولانی قالب برای تست حجم — ', 2100).'</p>',
            'short_description' => 'توضیح کوتاه قالب',
            'is_free' => true,
            'price' => 0,
            'discount' => 0,
            'latest_version' => ['version' => '1.0.0'],
        ];
    }

    private function fakeMarketApi(): void
    {
        Http::fake(function (Request $request) {
            $url = $request->url();

            if (str_contains($url, '/check-update')) {
                return Http::response(['has_update' => false, 'latest_version' => '1.0.0']);
            }

            // دیتایل پکیج فیک — با متن‌های سنگین برای تست سقف‌ها (قبل از الگوی کلی لیست)
            if (str_contains($url, '/api/v1/packages/fat-desc-package')) {
                $detail = $this->fatPackage();
                $detail['long_description'] = '<p>'.str_repeat('توضیح بلند مودال — ', 2200).'</p>';
                // قرارداد API: چنج‌لاگ آرایه است (نسخه => تغییرات) — ۱۵ ورودی با متن طولانی
                $detail['changelog'] = array_map(
                    fn ($i) => ['t'.str_repeat('x', 900)],
                    range(1, 15)
                );
                $detail['versions'] = array_map(
                    fn ($i) => ['version' => "1.0.$i", 'notes' => str_repeat('n', 800)],
                    range(1, 20)
                );

                return Http::response(['data' => $detail]);
            }

            if (str_contains($url, '/api/v1/packages')) {
                return Http::response([
                    'data' => [$this->fatPackage()],
                    'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => MarketplaceSettings::itemsPerPage(), 'total' => 1],
                    'subscription_summary' => [
                        'has_active_subscription' => true,
                        'plan_name' => 'طرح طلایی',
                        'days_remaining' => 30,
                    ],
                ]);
            }

            if (str_contains($url, '/api/v1/templates')) {
                return Http::response([
                    'data' => [$this->fatTemplate()],
                    'meta' => ['current_page' => 1, 'last_page' => 1, 'per_page' => MarketplaceSettings::itemsPerPage(), 'total' => 1],
                ]);
            }

            return Http::response([]);
        });
    }

    /** بزرگ‌ترین wire:snapshot داخل HTML رندرشده (بایت) */
    private function biggestSnapshotBytes(string $html): int
    {
        $biggest = 0;
        if (preg_match_all('/wire:snapshot="([^"]+)"/', $html, $matches)) {
            foreach ($matches[1] as $encoded) {
                $decoded = json_decode(html_entity_decode($encoded, ENT_QUOTES | ENT_HTML5, 'UTF-8'), true);
                if (is_array($decoded)) {
                    $biggest = max($biggest, strlen(json_encode($decoded)));
                }
            }
        }

        return $biggest;
    }

    /* ================= ۱) کنترل حجم snapshot ================= */

    #[Test]
    #[TestDox('باگ ۱ — descriptionِ ~۶۴KB دیگر نباید snapshot را باد کند (برش + حذف کلیدهای سنگین)')]
    public function fat_descriptions_do_not_inflate_livewire_snapshot(): void
    {
        $this->newCreator();
        $this->fakeMarketApi();

        $component = Livewire::test(PackageIndex::class);

        // رندر اول = تب «همه» ⇒ هم پکیج و هم قالب لاغر شده‌اند
        $packages = $component->instance()->packages;
        $this->assertNotEmpty($packages);
        $first = $packages[0];

        // description برش خورده (سقف ۳۰۰ + «…»)
        $this->assertLessThanOrEqual(
            301,
            mb_strlen((string) ($first['description'] ?? '')),
            'description باید تا سقف ۳۰۰ کاراکتر برش بخورد'
        );

        // latest_version فقط نسخه/تاریخ — چنج‌لاگ سنگین حذف و hasUpdate سالم است
        $this->assertSame('1.0.0', $first['latest_version']['version'] ?? null);
        $this->assertArrayNotHasKey('changelog', $first['latest_version'] ?? [], 'چنج‌لاگ داخل latest_version باید حذف شود');

        // کلیدهای سنگین حذف شده‌اند
        foreach (['active_pricing_plans', 'pricing_plans', 'plans', 'versions'] as $key) {
            $this->assertArrayNotHasKey($key, $first, "کلید سنگین {$key} نباید در props ویو باشد");
        }

        // latest_version فقط نسخه/تاریخ — hasUpdate کارت‌ها به version وابسته است
        $this->assertSame('1.0.0', $first['latest_version']['version'] ?? null);

        // قالب‌ها هم لاغر شده‌اند
        $templates = $component->instance()->templates;
        $this->assertNotEmpty($templates);
        $this->assertLessThanOrEqual(301, mb_strlen((string) ($templates[0]['description'] ?? '')));

        // خودِ snapshot: بزرگ‌ترین wire:snapshot صفحه باید چند کیلوبایتی بماند
        // (رفتار قبلی: ~۴۲۰KB ⇒ ERR_CONNECTION_RESET روی شبکهٔ کاربر)
        $snapshotBytes = $this->biggestSnapshotBytes($component->html());
        $this->assertGreaterThan(0, $snapshotBytes, 'wire:snapshot باید در HTML باشد');
        $this->assertLessThan(
            50 * 1024,
            $snapshotBytes,
            'snapshot لایووایر بازار باید زیر ۵۰KB بماند (قبلاً ~۴۲۰KB بود و POST را RESET می‌کرد)'
        );
    }

    /* ================= ۲) رفع قفل ابدی مودال پیشرفت ================= */

    #[Test]
    #[TestDox('فاز ۲۹۵ — دیتای مودال جزئیات هم سقف دارد (long_description/چنج‌لاگ/نسخه‌ها)')]
    public function detail_modal_data_is_capped_for_snapshot(): void
    {
        $this->newCreator();
        $this->fakeMarketApi();

        $component = Livewire::test(PackageIndex::class);
        $component->call('openDetail', 'fat-desc-package');

        $detail = $component->instance()->detail;
        $this->assertIsArray($detail);
        $this->assertLessThanOrEqual(
            12001,
            mb_strlen((string) ($detail['long_description'] ?? '')),
            'long_description مودال باید تا سقف ۱۲هزار کاراکتر برش بخورد'
        );
        $this->assertLessThanOrEqual(12001, mb_strlen((string) ($detail['long_description'] ?? '')));
        $this->assertIsArray($detail['changelog'] ?? null, 'چنج‌لاگ باید آرایه بماند (قرارداد API)');
        $this->assertLessThanOrEqual(10, count($detail['changelog']), 'چنج‌لاگ به ۱۰ ورودی آخر محدود می‌شود');
        $this->assertLessThanOrEqual(10, count($detail['versions'] ?? []), 'تاریخچهٔ نسخه‌ها به ۱۰ نسخهٔ آخر محدود می‌شود');

        // پلن‌ها برای انتخاب طرح باید سر جایشان باشند
        $this->assertNotEmpty($component->instance()->detailPlanId ?? null, 'پلن ارزان‌ترین باید انتخاب شده باشد');
    }


    #[Test]
    #[TestDox('باگ ۲ — نصبِ updatingِ رهاشده (>۱۰ دقیقه بدون پیشرفت) خودکار failed و مودال بسته می‌شود')]
    public function stale_updating_install_is_auto_released(): void
    {
        $this->newCreator();

        $module = InstalledModule::create([
            'slug' => 'stale-inst-'.Str::random(6),
            'name' => 'اسمبل هوشمند (تست رهاشدگی)',
            'version' => '1.0.0',
            'status' => InstalledModule::STATUS_UPDATING,
            'is_active' => false,
            'license_key' => 'LIC-STALE-99',
            'installed_at' => now()->subMinutes(30),
            'updated_at' => now()->subMinutes(12),
        ]);

        // آخرین لاگ هم کهنه است (۱۲ دقیقه قبل) — مرجع تشخیص رهاشدگی
        $log = ModuleInstallLog::create([
            'module_slug' => $module->slug,
            'module_name' => $module->name,
            'action' => ModuleInstallLog::ACTION_UPDATE,
            'status' => ModuleInstallLog::STATUS_RUNNING,
            'message' => 'شروع بروزرسانی',
        ]);
        $log->created_at = now()->subMinutes(12);
        $log->save();

        $component = Livewire::test(PackageIndex::class);
        $component->set('progressSlug', $module->slug);
        $component->set('progressName', $module->name);
        $component->call('pollProgress');

        // رکورد failed شده و مودال بسته شده است
        $this->assertSame(InstalledModule::STATUS_FAILED, $module->fresh()->status);
        $this->assertNull($component->instance()->progressSlug);
        $this->assertSame([], $component->instance()->progressState);

        // لاگ شفاف لغو نوشته شده است
        $releasedLog = ModuleInstallLog::where('module_slug', $module->slug)
            ->where('status', ModuleInstallLog::STATUS_FAILED)
            ->latest('id')
            ->first();
        $this->assertNotNull($releasedLog, 'باید لاگ «لغو خودکار» نوشته شود');
        $this->assertStringContainsString('دقیقه', (string) $releasedLog->message);
    }

    #[Test]
    #[TestDox('نصبِ updatingِ تازه (<۱۰ دقیقه) نباید رها شود — مودال باز می‌ماند')]
    public function fresh_updating_install_is_not_released(): void
    {
        $this->newCreator();

        $module = InstalledModule::create([
            'slug' => 'fresh-inst-'.Str::random(6),
            'name' => 'نصب تازه',
            'version' => '1.0.0',
            'status' => InstalledModule::STATUS_UPDATING,
            'is_active' => false,
            'license_key' => 'LIC-FRESH-99',
            'installed_at' => now(),
            'updated_at' => now()->subSeconds(30),
        ]);

        $component = Livewire::test(PackageIndex::class);
        $component->set('progressSlug', $module->slug);
        $component->set('progressName', $module->name);
        $component->call('pollProgress');

        $this->assertSame(InstalledModule::STATUS_UPDATING, $module->fresh()->status);
        $this->assertSame($module->slug, $component->instance()->progressSlug, 'مودال نصب تازه باید باز بماند');
    }

    #[Test]
    #[TestDox('باگ ۲ برای قالب‌ها — قالبِ updatingِ رهاشده خودکار failed و مودال بسته می‌شود')]
    public function stale_updating_template_is_auto_released(): void
    {
        $this->newCreator();

        $theme = InstalledTheme::create([
            'slug' => 'stale-tpl-'.Str::random(6),
            'name' => 'قالب رهاشده',
            'version' => '1.0.0',
            'status' => InstalledTheme::STATUS_UPDATING,
            'is_active' => false,
            'installed_at' => now()->subMinutes(30),
        ]);
        // updated_at در fillable نیست — مستقیم می‌نویسیم (۱۲ دقیقه بدون پیشرفت)
        $theme->forceFill(['updated_at' => now()->subMinutes(12)])->save();
        $theme->refresh();

        $component = Livewire::test(PackageIndex::class);
        $component->set('progressSlug', $theme->slug);
        $component->set('progressName', $theme->name);
        $component->set('progressKind', 'template');
        $component->call('pollProgress');

        $this->assertSame(InstalledTheme::STATUS_FAILED, $theme->fresh()->status);
        $this->assertNull($component->instance()->progressSlug);
        $this->assertSame([], $component->instance()->progressState);
    }

    #[Test]
    #[TestDox('مودال بدون رکورد و بدون لاگ هم قفل نمی‌ماند — بلافاصله خطا و بستن')]
    public function missing_module_and_log_releases_modal(): void
    {
        $this->newCreator();

        $component = Livewire::test(PackageIndex::class);
        $component->set('progressSlug', 'no-such-module-'.Str::random(6));
        $component->set('progressName', 'شبح');
        $component->call('pollProgress');

        $this->assertNull($component->instance()->progressSlug, 'مودال نباید برای همیشه باز بماند');
        $this->assertSame([], $component->instance()->progressState);
    }
}
