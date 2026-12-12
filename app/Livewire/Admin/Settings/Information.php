<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Province;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * تنظیمات کلی سایت — پورت ۱:۱ Back\SettingController::showInformation/updateInformation
 * + ویوی back/settings/information.blade.php
 *
 * کلیدهای options دقیقاً همان قدیمی‌ها هستند (info_* / map_api / multi_language_enabled).
 *
 * تفاوت‌های مستندشده با قدیمی:
 *  1. تصاویر (info_icon/info_logo/info_logo_dark/info_og_image)
 *     مثل پنل قدیمی از File Manager سایت (Alexusmai FM) انتخاب می‌شوند — انتخابگر رسانه
 *     پنل جدید همان URL/مسیر رشته‌ای را در option ذخیره می‌کند (مقدار قبلی حفظ/جایگزین).
 *  3. فاز ۲۱۵ — فیلد «لوگوی حالت دارک» (info_logo_dark) اضافه شد؛ در فرانت، تم
 *     SaniarTheme در دارک‌مود به‌جای فیلتر سفیدسازی، این لوگو را (در صورت آپلود) نشان می‌دهد.
 *  2. پس از تغییر admin_route_prefix، قدیمی Artisan::call('route:cache') اجرا می‌کرد؛
 * route:cache با روت‌های closure و Livewire ناسازگار است → فقط change_env.
 */
#[Title('تنظیمات کلی')]
class Information extends Component
{
    use WithFileUploads;

    /* ---------------- اطلاعات پایه ---------------- */

    public string $info_site_title = '';

    public string $info_email = '';

    public string $info_tel = '';

    public string $info_fax = '';

    public string $info_postal_code = '';

    public string $info_support_phone = '';

    public string $info_working_hours = '';

    public string $info_primary_color = '#6366f1';

    public string $info_primary_color_text = '#6366f1';

    public string $info_province_id = '';

    public string $info_city_id = '';

    public string $info_address = '';

    /* ---------------- تصاویر و لوگو ---------------- */

    /** مقدار تازه انتخاب‌شده از File Manager (مسیر/URL رشته‌ای) — خالی یعنی «بدون تغییر» */
    public string $info_icon = '';

    public string $info_logo = '';

    /** فاز ۲۱۵ — لوگوی اختصاصی حالت دارک فرانت (خالی یعنی «بدون تغییر») */
    public string $info_logo_dark = '';

    public string $info_og_image = '';

    /** مسیرهای فعلی (برای پیش‌نمایش) — یک‌بار در mount خوانده می‌شود */
    public string $current_info_icon = '';

    public string $current_info_logo = '';

    /** فاز ۲۱۵ — مسیر فعلی لوگوی دارک (برای پیش‌نمایش) */
    public string $current_info_logo_dark = '';

    public string $current_info_og_image = '';

    /* ---------------- پیکربندی پیشرفته ---------------- */

    public string $admin_route_prefix = '';

    public string $multi_language_enabled = '0';

    /* ---------------- سئو و متا ---------------- */

    public string $info_tags = '';

    public string $info_canonical = '';

    public string $info_short_description = '';

    public string $info_footer_text = '';

    public string $info_robots_txt = '';

    public string $info_enamad = '';

    public string $info_samandehi = '';

    /* ---------------- سئو و متا (فاز ۲۶۵ — آنالیتیکس و تأیید وب‌مسترها) ---------------- */

    /** شناسهٔ اندازه‌گیری Google Analytics 4 (G-XXXXXXXXXX) — اسنیپت gtag در فرانت خودکار تزریق می‌شود */
    public string $info_ga_id = '';

    /** کد تأیید مالکیت Google Search Console (محتوای متا google-site-verification) */
    public string $info_gsc_code = '';

    /** کد تأیید مالکیت Yandex Webmaster */
    public string $info_yandex_code = '';

    /** کد تأیید مالکیت Bing Webmaster */
    public string $info_bing_code = '';

    /** اسکیمای سفارشی JSON-LD (خام؛ داخل تگ script type=application/ld+json در head رندر می‌شود) */
    public string $info_schema_json = '';

    /* ---------------- مجوزها (فاز ۲۰۷ — تب «مجوزها») ---------------- */

    /**
     * لیست مجوزها/نشان‌های اعتماد (جایگزین مدرن دو فیلد قدیمی enamad/samandehi).
     * هر ردیف: {type: image|html|link, title, image, code, link, active}
     * (image_file فقط در زمان اجرا برای آپلود است — ذخیره نمی‌شود)
     *
     * @var array<int, array{type: string, title: string, image: string, code: string, link: string, active: bool}>
     */
    public array $info_licenses = [];

    /* ---------------- اسکریپت‌ها ---------------- */

    public string $info_gtm_id = '';

    public string $info_meta_pixel = '';

    public string $info_header_codes = '';

    public string $info_scripts = '';

    /* ---------------- نقشه ---------------- */

    public string $info_latitude = '38.07709880960678';

    public string $info_Longitude = '46.28582686185837';

    public string $info_map_zoom = '13';

    public string $map_api = '';

    public string $info_map_type = 'mapir';

    /* فاز ۲۷۰ — نقشه نشان */
    public string $neshan_web_api = '';

    public string $neshan_service_api = '';

    public function mount(): void
    {
        auth('adminPanel')->user()?->can('settings.information') ?: abort(403);

        // مقادیر یک‌بار در mount از option() خوانده می‌شوند و در پراپرتی‌های public می‌مانند؛
        // ذخیره با option_update کش option را invalidه می‌کند (Cache::forever با مقدار جدید) — حباب کش نمی‌سازد.
        $this->info_site_title = (string) option('info_site_title');
        $this->info_email = (string) option('info_email');
        $this->info_tel = (string) option('info_tel');
        $this->info_fax = (string) option('info_fax');
        $this->info_postal_code = (string) option('info_postal_code');
        $this->info_support_phone = (string) option('info_support_phone');
        $this->info_working_hours = (string) option('info_working_hours');
        $this->info_primary_color = (string) (option('info_primary_color') ?: '#6366f1');
        $this->info_primary_color_text = (string) (option('info_primary_color_text') ?: $this->info_primary_color);
        $this->info_province_id = (string) option('info_province_id');
        $this->info_city_id = (string) option('info_city_id');
        $this->info_address = (string) option('info_address');

        $this->current_info_icon = (string) option('info_icon');
        $this->current_info_logo = (string) option('info_logo');
        $this->current_info_logo_dark = (string) option('info_logo_dark');
        $this->current_info_og_image = (string) option('info_og_image');

        $this->admin_route_prefix = (string) config('general.admin_route_prefix');
        $this->multi_language_enabled = (string) option('multi_language_enabled', '0');

        $this->info_tags = (string) option('info_tags');
        $this->info_canonical = (string) option('info_canonical');
        $this->info_short_description = (string) option('info_short_description');
        $this->info_footer_text = (string) option('info_footer_text');
        $this->info_robots_txt = (string) option('info_robots_txt', "User-agent: *\nAllow: /");
        $this->info_enamad = (string) option('info_enamad');
        $this->info_samandehi = (string) option('info_samandehi');

        // فاز ۲۶۵ — فیلدهای سئو/آنالیتیکس
        $this->info_ga_id = (string) option('info_ga_id');
        $this->info_gsc_code = (string) option('info_gsc_code');
        $this->info_yandex_code = (string) option('info_yandex_code');
        $this->info_bing_code = (string) option('info_bing_code');
        $this->info_schema_json = (string) option('info_schema_json');

        // فاز ۲۰۷ — بارگذاری مجوزها؛ فالبک: مهاجرت خودکار از دو فیلد قدیمی (اینماد/ساماندهی)
        $this->info_licenses = $this->loadLicensesFromOption();

        $this->info_gtm_id = (string) option('info_gtm_id');
        $this->info_meta_pixel = (string) option('info_meta_pixel');
        $this->info_header_codes = (string) option('info_header_codes');
        $this->info_scripts = (string) option('info_scripts');

        $this->info_latitude = (string) (option('info_latitude') ?: '38.07709880960678');
        $this->info_Longitude = (string) (option('info_Longitude') ?: '46.28582686185837');
        $this->info_map_zoom = (string) (option('info_map_zoom') ?: '13');
        $this->map_api = (string) option('map_api');
        $this->info_map_type = (string) (option('info_map_type') ?: 'mapir');
    }

    /** شهرهای استان انتخاب‌شده (پورت showInformation) */
    public function getCitiesProperty(): array
    {
        if (! $this->info_province_id) {
            return [];
        }

        $province = Province::find($this->info_province_id);

        return $province ? $province->cities->all() : [];
    }

    public function provinces()
    {
        return Province::detectLang()->get();
    }

    public function updatedInfoProvinceId(): void
    {
        // تغییر استان → شهر ریست شود (آبشار قدیمی با ajax provinces.get-cities)
        $this->info_city_id = '';
    }

    /* ---------------- مجوزها (فاز ۲۰۷) ---------------- */

    public const LICENSE_TYPES = [
        'image' => 'تصویر (لایو یا آدرس)',
        'html'  => 'کد HTML',
        'link'  => 'لینک',
    ];

    /** ساخت یک ردیف مجوز با مقادیر پیش‌فرض */
    private function defaultLicense(string $type = 'html'): array
    {
        return [
            'type'   => array_key_exists($type, self::LICENSE_TYPES) ? $type : 'html',
            'title'  => '',
            'image'  => '',
            'code'   => '',
            'link'   => '',
            'active' => true,
        ];
    }

    /**
     * خواندن مجوزها از option؛ اگر هنوز ثبت نشده بود، از دو فیلد قدیمی
     * info_enamad/info_samandehi مهاجرت می‌کند (اینماد همیشه به‌طور پیش‌فرض هست).
     */
    private function loadLicensesFromOption(): array
    {
        $raw = trim((string) option('info_licenses'));

        if ($raw !== '') {
            $decoded = json_decode($raw, true);

            if (is_array($decoded)) {
                return array_values(array_map(function ($row) {
                    $license = $this->defaultLicense((string) ($row['type'] ?? 'html'));
                    $license['title']  = (string) ($row['title'] ?? '');
                    $license['image']  = (string) ($row['image'] ?? '');
                    $license['code']   = (string) ($row['code'] ?? '');
                    $license['link']   = (string) ($row['link'] ?? '');
                    $license['active'] = array_key_exists('active', $row) ? (bool) $row['active'] : true;

                    return $license;
                }, $decoded));
            }
        }

        // فالبک/مهاجرت: اینماد به‌طور پیش‌فرض + ساماندهی اگر کد قدیمی داشته باشد
        $licenses = [];

        $licenses[] = array_merge($this->defaultLicense('html'), [
            'title' => 'اینماد',
            'code'  => (string) option('info_enamad'),
        ]);

        $samandehi = trim((string) option('info_samandehi'));

        if ($samandehi !== '') {
            $licenses[] = array_merge($this->defaultLicense('html'), [
                'title' => 'ساماندهی',
                'code'  => $samandehi,
            ]);
        }

        return $licenses;
    }

    public function addLicense(): void
    {
        $this->info_licenses[] = $this->defaultLicense('html');
    }

    public function removeLicense(int $index): void
    {
        if (! isset($this->info_licenses[$index])) {
            return;
        }

        unset($this->info_licenses[$index]);
        $this->info_licenses = array_values($this->info_licenses);
    }

    public function moveLicense(int $index, string $direction): void
    {
        $count = count($this->info_licenses);
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if ($index < 0 || $index >= $count || $target < 0 || $target >= $count) {
            return;
        }

        [$this->info_licenses[$index], $this->info_licenses[$target]]
            = [$this->info_licenses[$target], $this->info_licenses[$index]];

        $this->info_licenses = array_values($this->info_licenses);
    }

    /**
     * ذخیرهٔ نهایی مجوزها (شامل آپلود فایل تصویر) و پاک‌سازی فایل‌های بی‌استفادهٔ قدیمی.
     * خروجی: [json قدیمی، json جدید] برای ثبت در لاگ اکتیویتی.
     */
    private function persistLicenses(): array
    {
        $oldJson = trim((string) option('info_licenses'));
        $oldRows = [];

        if ($oldJson !== '') {
            $decoded = json_decode($oldJson, true);

            if (is_array($decoded)) {
                $oldRows = $decoded;
            }
        }

        $licenses = [];

        foreach ($this->info_licenses as $row) {
            $license = $this->defaultLicense((string) ($row['type'] ?? 'html'));
            $license['title']  = trim((string) ($row['title'] ?? ''));
            $license['image']  = trim((string) ($row['image'] ?? ''));
            $license['code']   = (string) ($row['code'] ?? '');
            $license['link']   = trim((string) ($row['link'] ?? ''));
            $license['active'] = (bool) ($row['active'] ?? true);

            // فایل تازه انتخاب‌شده (آپلود فایل تصویر) → ذخیره در uploads/licenses
            $file = $row['image_file'] ?? null;

            if ($file instanceof TemporaryUploadedFile) {
                $stored = $file->store('licenses', 'local');
                $license['image'] = '/uploads/' . ltrim((string) $stored, '/');
            }

            $licenses[] = $license;
        }

        // پاک‌سازی فایل‌های قدیمی داخل uploads/licenses که از لیست حذف/جایگزین شده‌اند
        $newFiles = collect($licenses)->pluck('image')->filter()->all();
        $obsolete = [];

        foreach ($oldRows as $oldRow) {
            $oldImage = (string) ($oldRow['image'] ?? '');

            if ($oldImage !== '' && str_starts_with($oldImage, '/uploads/licenses/')
                && file_exists(public_path($oldImage)) && ! in_array($oldImage, $newFiles, true)) {
                $obsolete[] = $oldImage;
            }
        }

        foreach ($obsolete as $oldFile) {
            @unlink(public_path($oldFile));
        }

        $json = json_encode($licenses, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        option_update('info_licenses', $json);

        // پس از ذخیره، لیست از option تازه خوانده می‌شود (ورودی فایل موقت هم پاک می‌شود)
        $this->info_licenses = $this->loadLicensesFromOption();

        return [$oldJson, $json];
    }

    /* ---------------- ذخیره (پورت updateInformation) ---------------- */

    public function save(): void
    {
        auth('adminPanel')->user()?->can('settings.information') ?: abort(403);

        $this->validate([
            'info_site_title' => 'required',
            'info_icon' => 'nullable|string|max:2048',
            'info_logo' => 'nullable|string|max:2048',
            'info_logo_dark' => 'nullable|string|max:2048',
            'info_og_image' => 'nullable|string|max:2048',
            'info_city_id' => 'nullable|exists:cities,id',
            'info_province_id' => 'nullable|exists:provinces,id',

            // فاز ۲۰۷ — مجوزها
            'info_licenses' => 'array',
            'info_licenses.*.type' => 'required|in:image,html,link',
            'info_licenses.*.title' => 'nullable|string|max:255',
            'info_licenses.*.image' => 'nullable|string|max:2048',
            'info_licenses.*.code' => 'nullable|string',
            'info_licenses.*.link' => 'nullable|string|max:2048',
            'info_licenses.*.image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            'info_licenses.*.active' => 'nullable|boolean',
        ], [
            'info_site_title.required' => 'عنوان وبسایت الزامی است.',
            'info_icon.max' => 'آدرس تصویر آیکون سایت معتبر نیست.',
            'info_logo.max' => 'آدرس تصویر لوگو معتبر نیست.',
            'info_logo_dark.max' => 'آدرس تصویر لوگوی حالت دارک معتبر نیست.',
            'info_og_image.max' => 'آدرس تصویر OG معتبر نیست.',
            'info_city_id.exists' => 'شهر انتخاب‌شده معتبر نیست.',
            'info_province_id.exists' => 'استان انتخاب‌شده معتبر نیست.',

            'info_licenses.*.type.required' => 'نوع مجوز برای هر ردیف الزامی است.',
            'info_licenses.*.type.in' => 'نوع مجوز انتخابی نامعتبر است.',
            'info_licenses.*.title.max' => 'عنوان مجوز حداکثر ۲۵۵ کاراکتر است.',
            'info_licenses.*.image.max' => 'آدرس تصویر مجوز معتبر نیست.',
            'info_licenses.*.image_file.image' => 'فایل مجوز باید تصویر باشد.',
            'info_licenses.*.image_file.mimes' => 'فرمت مجاز تصویر: JPG، PNG، WEBP یا GIF.',
            'info_licenses.*.image_file.max' => 'حداکثر حجم تصویر مجوز ۳ مگابایت است.',
        ], [
            'info_site_title' => 'عنوان وبسایت',
        ]);

        $allChanges = [];
        $adminName = auth('adminPanel')->user()->full_name ?? auth('adminPanel')->user()->name ?? 'مدیر';

        // ========== 1. آپلود فایل‌ها (در قدیمی کامنت بود — طبق اسپک فعال شد) ==========
        $fileInputs = [
            'info_icon' => 'آیکون سایت',
            'info_logo' => 'لوگوی شرکت',
            'info_logo_dark' => 'لوگوی حالت دارک',
            'info_og_image' => 'تصویر OG (اشتراک‌گذاری)',
        ];

        $fileChanges = [];
        foreach ($fileInputs as $key => $title) {
            // مقدار تازه انتخاب‌شده از File Manager (رشته) — مثل قدیمی مستقیماً در option ذخیره می‌شود
            $newPath = trim((string) $this->{$key});

            if ($newPath !== '' && $newPath !== (string) option($key)) {
                $oldFile = option($key);

                option_update($key, $newPath);

                // به‌روزرسانی مسیر فعلی برای پیش‌نمایش
                $this->{'current_'.$key} = $newPath;
                $this->{$key} = '';

                $fileChanges[$key] = [
                    'old' => $oldFile ?: 'بدون فایل',
                    'new' => $newPath,
                    'title' => $title,
                ];
            }
        }

        if (! empty($fileChanges)) {
            $allChanges['file_uploads'] = $fileChanges;
        }

        // ========== 2. تغییرات env (پیشوند ادمین) ==========
        $admin_route_prefix_changed = false;
        // نکته: مقایسه با config (نه env) — وقتی کانفیگ کش شده است env() مقدار نمی‌دهد
        // و باعث change_env→config:cache در هر ذخیره می‌شد.
        $oldAdminRoutePrefix = config('general.admin_route_prefix');
        $newAdminRoutePrefix = $this->admin_route_prefix;

        if ($oldAdminRoutePrefix != $newAdminRoutePrefix) {
            $admin_route_prefix_changed = true;
            // cacheConfig=false + بازسازی مؤجل: config:cache وسط چرخهٔ Livewire
            // اپ دوم را بوت و Facadeها را جابه‌جا می‌کند (منشأ ارور $start) — ممنوع.
            change_env('ADMIN_ROUTE_PREFIX', $newAdminRoutePrefix, false);
            defer_config_rebuild();
            // قدیمی: Artisan::call('route:cache') — با Livewire/روت‌های closure ناسازگار است؛ اجرا نمی‌شود

            $allChanges['env_settings'] = [
                'admin_route_prefix' => [
                    'old' => $oldAdminRoutePrefix ?: 'admin',
                    'new' => $newAdminRoutePrefix,
                    'title' => 'پیشوند آدرس مدیریت',
                ],
            ];

            $this->admin_route_prefix = (string) config('general.admin_route_prefix');
        }

        // ========== 3. ذخیره‌ی options (پورت حلقه‌ی request->all قدیمی) ==========
        $optionKeys = [
            'info_site_title', 'info_email', 'info_tel', 'info_fax', 'info_postal_code',
            'info_support_phone', 'info_working_hours', 'info_primary_color',
            'info_primary_color_text', 'info_province_id', 'info_city_id', 'info_address',
            'multi_language_enabled',
            'info_tags', 'info_canonical', 'info_short_description', 'info_footer_text',
            'info_robots_txt', 'info_enamad', 'info_samandehi',
            'info_ga_id', 'info_gsc_code', 'info_yandex_code', 'info_bing_code', 'info_schema_json',
            'info_gtm_id', 'info_meta_pixel', 'info_header_codes', 'info_scripts',
            'info_latitude', 'info_Longitude', 'info_map_zoom', 'map_api', 'info_map_type',
            'neshan_web_api', 'neshan_service_api',
        ];

        $optionChanges = [];
        foreach ($optionKeys as $key) {
            $value = (string) ($this->{$key} ?? '');
            $oldValue = option($key);

            if ($oldValue != $value) {
                $optionChanges[$key] = [
                    'old' => $oldValue ?: 'خالی',
                    'new' => $value ?: 'خالی',
                    'title' => $this->getInformationFieldTitle($key),
                ];
            }

            option_update($key, $value);
        }

        if (! empty($optionChanges)) {
            $allChanges['option_settings'] = $optionChanges;
        }

        // ========== 3.5 مجوزها (فاز ۲۰۷) — شامل آپلود فایل تصویر هر مجوز ==========
        [$oldLicensesJson, $newLicensesJson] = $this->persistLicenses();

        if ($oldLicensesJson !== $newLicensesJson) {
            $allChanges['option_settings']['info_licenses'] = [
                'old'   => $oldLicensesJson ?: 'خالی',
                'new'   => $newLicensesJson ?: 'خالی',
                'title' => 'مجوزها (نشان‌های اعتماد)',
            ];
        }

        // ========== 4. لاگ نهایی (پورت دقیق) ==========
        if (! empty($allChanges)) {
            $logMessage = "مدیر {$adminName} تنظیمات اطلاعات کلی سایت را به‌روزرسانی کرد: ";
            $changeDetails = [];

            if (isset($allChanges['file_uploads'])) {
                foreach ($allChanges['file_uploads'] as $change) {
                    $changeDetails[] = "{$change['title']} آپلود شد";
                }
            }

            if (isset($allChanges['env_settings'])) {
                foreach ($allChanges['env_settings'] as $change) {
                    $changeDetails[] = "{$change['title']} از «{$change['old']}» به «{$change['new']}»";
                }
            }

            if (isset($allChanges['option_settings']) && ! empty($allChanges['option_settings'])) {
                foreach ($allChanges['option_settings'] as $change) {
                    $changeDetails[] = "{$change['title']} از «{$change['old']}» به «{$change['new']}»";
                }
            }

            $logMessage .= implode('، ', $changeDetails);

            activity()
                ->causedBy(auth('adminPanel')->user())
                ->withProperties([
                    'action' => 'تنظیمات اطلاعات کلی سایت را به‌روزرسانی کرد',
                    'changes' => $allChanges,
                    'ip' => request()->ip(),
                ])
                ->log($logMessage);
        }

        if ($admin_route_prefix_changed) {
            $this->dispatch('toast', message: 'پیشوند آدرس مدیریت تغییر کرد. برای اعمال کامل، کش مسیرها/کانفیگ سرور باید تازه شود.', type: 'warning');
        }

        $this->dispatch('toast', message: 'تنظیمات کلی سایت ذخیره شد.', type: 'success');
    }

    /** پورت دقیق getInformationFieldTitle قدیمی */
    private function getInformationFieldTitle($key)
    {
        $titles = [
            'info_site_title' => 'عنوان وبسایت',
            'info_email' => 'ایمیل',
            'info_tel' => 'تلفن',
            'info_fax' => 'فکس',
            'info_postal_code' => 'کد پستی',
            'info_support_phone' => 'شماره پشتیبانی',
            'info_working_hours' => 'ساعات کاری',
            'info_primary_color' => 'رنگ اصلی سایت',
            'info_primary_color_text' => 'رنگ اصلی سایت (متن)',
            'info_address' => 'آدرس',
            'info_province_id' => 'استان',
            'info_city_id' => 'شهر',
            'info_icon' => 'آیکون سایت',
            'info_logo' => 'لوگوی شرکت',
            'info_logo_dark' => 'لوگوی حالت دارک',
            'info_og_image' => 'تصویر OG (اشتراک‌گذاری)',
            'info_tags' => 'کلمات کلیدی',
            'info_canonical' => 'آدرس کانونیکال',
            'info_short_description' => 'توضیحات کوتاه (Meta Description)',
            'info_footer_text' => 'متن فوتر',
            'info_robots_txt' => 'Robots.txt',
            'info_gtm_id' => 'شناسه Google Tag Manager',
            'info_meta_pixel' => 'شناسه Meta Pixel',
            'info_header_codes' => 'کدهای هدر',
            'info_scripts' => 'اسکریپت‌های اضافه',
            'info_enamad' => 'اسکریپت نماد اعتماد',
            'info_samandehi' => 'کد ساماندهی',
            'info_ga_id' => 'شناسهٔ Google Analytics 4',
            'info_gsc_code' => 'کد تأیید Google Search Console',
            'info_yandex_code' => 'کد تأیید Yandex Webmaster',
            'info_bing_code' => 'کد تأیید Bing Webmaster',
            'info_schema_json' => 'اسکیمای سفارشی JSON-LD',
            'info_latitude' => 'عرض جغرافیایی (Latitude)',
            'info_Longitude' => 'طول جغرافیایی (Longitude)',
            'info_map_zoom' => 'سطح زوم نقشه',
            'map_api' => 'کلید API نقشه (map.ir)',
            'info_map_type' => 'نوع نقشه',
            'neshan_web_api' => 'کلید API وب نقشه نشان',
            'neshan_service_api' => 'کلید API سرویس نقشه نشان',
            'admin_route_prefix' => 'پیشوند آدرس ورود به بخش مدیریت',
            'multi_language_enabled' => 'فعال کردن سایت چند زبانه',
            'info_copyright_text' => 'متن کپی‌رایت',
            'info_terms_url' => 'لینک قوانین و مقررات',
            'info_privacy_url' => 'لینک حریم خصوصی',
            'info_about_us' => 'درباره ما',
            'info_contact_us' => 'تماس با ما',
        ];

        return $titles[$key] ?? $this->humanReadableKey($key);
    }

    /** پورت دقیق humanReadableKey قدیمی */
    private function humanReadableKey($key)
    {
        $cleanKey = str_replace('info_', '', $key);
        $cleanKey = str_replace('_', ' ', $cleanKey);

        return ucwords($cleanKey);
    }

    public function render()
    {
        return view('admin-panel::livewire.admin.settings.information')
            ->layout('admin-panel::layout');
    }
}
