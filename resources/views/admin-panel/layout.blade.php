@php
    /* فاز ۲۱۲ — پوستهٔ رنگی پنل (تنظیمات ظاهری سایدبار):
       option «admin_appearance» (JSON ساخت App\Support\PaletteEngine) خوانده و
       با پارشیال مشترک «appearance-vars» به‌صورت بازنویسی کامل توکن‌های پنل
       بعد از CSS کامپایل‌شده تزریق می‌شود — کل پنل (سایدبار/کارت‌ها/خط‌ها/
       متن‌ها/دکمه‌ها/تم‌شب) یک‌جا و هماهنگ رنگ می‌گیرد.
       وقتی چیزی ذخیره نشده، پوشهٔ پیش‌فرض = زمردیِ فعلی (بدون هیچ تغییر ظاهری). */
    try {
        $ap_appearance_state = \App\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $ap_appearance_error) {
        $ap_appearance_state = null;
    }

    $ap_appearance_payload = $ap_appearance_state['payload'] ?? null;

    if (! is_array($ap_appearance_payload) || empty($ap_appearance_payload['scale'])) {
        $ap_appearance_payload = \App\Support\PaletteEngine::defaultPayload();
    }

    /* حالت پیش‌فرض پنل: کوکیِ انتخابِ کاربر مقدم است؛ بدون کوکی، انتخابِ
       مدیر در صفحهٔ «تنظیمات ظاهری» (روشن/تیره) ملاک می‌شود. */
    $ap_admin_theme_cookie = request()->cookie('admin-theme');

    if ($ap_admin_theme_cookie === 'dark') {
        $ap_admin_theme_class = 'dark';
    } elseif ($ap_admin_theme_cookie === 'light') {
        $ap_admin_theme_class = '';
    } else {
        $ap_admin_theme_class = ($ap_appearance_payload['mode'] ?? 'light') === 'dark' ? 'dark' : '';
    }
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl"
      class="h-full lw-booting {{ $ap_admin_theme_class }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-prefix" content="{{ admin_route_prefix() }}">
    {{-- فاز ۲۰۸ — مرجع حالت پیش‌فرض پنل برای ApTheme.get (وقتی کوکی‌ای نیست) --}}
    <meta name="admin-appearance-mode" content="{{ $ap_appearance_payload['mode'] ?? 'light' }}">

    <title>@yield('title', $title ?? 'داشبورد') | پنل مدیریت {{ option('info_site_title', config('app.name')) }}</title>

    {{-- کوکی «پنل فعال» — صفحات و منوهای پکیج‌ها با همین کوکی بین پنل جدید/قدیمی سوییچ می‌کنند --}}
    <script>document.cookie = 'ap_panel=new; path=/; max-age=31536000; SameSite=Lax';</script>

    {{-- رزرو ترتیب لایه‌ها (عیناً مثل module-new) قبل از هر CSSی. روی صفحه‌های پنل
        بی‌اثر است (هیچ قاعده‌ای در این لایه‌ها نیست) اما اگر با SPA-navigate/دکمه‌ی بازگشت به
        صفحه‌ی پل برگردیم، mergeNewHead بلوک‌های استایل پل را «دیرتر» به head اضافه می‌کند؛
        بدون این پرولود، legacy بعد از utilities می‌افتید و کروم پل می‌شکست. این نسخه با نسخه‌ی
        module-new عیناً یکسان است تا در mergeNewHead dedupe شود (دو بار تعریف نشود). --}}
    <style>@layer ap-early, theme, base, legacy, ap-late;</style>

    @vite(['resources/admin-panel/css/admin.css', 'resources/admin-panel/js/admin.js'])
    @livewireStyles

    {{-- فاز ۲۲۸ اصلاحیه ۲ — فیلتر جستجوی کلاینت‌ساید ابزارک‌ها (انتخاب نوع + فیلدهای تنظیمات)
         تعریف تابع در «لایوت» (خارج از مورف لایووایر) انجام می‌شود؛ چون @assets در
         کامپوننت‌های full-page لایووایر ۴ به head تزریق نمی‌شود و تگ اسکریپتِ معمولی
         داخل کامپوننت هم با مورف حذف می‌شود (هر دو در آزمایش مرورگر شکست خوردند).
         گارد window.X = window.X || تضمین می‌کند در مسیرهای دیگر دوباره تعریف نشود. --}}
    <script>
        window.apWidgetSearch = window.apWidgetSearch || function (input) {
            var root = input.closest('[data-ap-search-root]');
            if (!root) return;
            var q = (input.value || '').trim().toLowerCase();
            var visible = 0;
            root.querySelectorAll('[data-ap-search]').forEach(function (el) {
                var hay = el.getAttribute('data-ap-search') || '';
                var show = q === '' || hay.indexOf(q) !== -1;
                el.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            root.querySelectorAll('[data-ap-search-empty]').forEach(function (el) {
                el.style.display = (q !== '' && visible === 0) ? '' : 'none';
            });
        };

        /* فاز ۲۲۹ — نمایش شرطی فیلدهای تنظیمات ابزارک (show-if قالب تم).
           هر [data-show-if] به شکل {"key":"display_mode","value":"hero"} فقط وقتی
           مقدار فعلی فیلد کنترل‌کننده (select/input با id «option-select-{key}» /
           «option-input-{key}» یا wire:model همان کلید) برابر value باشد دیده می‌شود.
           مخفیت با کلاس ap-cond-hidden (display:none !important) انجام می‌شود تا با
           فیلتر جستجوی apWidgetSearch (که style.display را دستکاری می‌کند) تداخل نکند. */
        window.apSyncConditionalFields = window.apSyncConditionalFields || function (root) {
            root = root && root.querySelectorAll ? root : document;
            root.querySelectorAll('[data-show-if]').forEach(function (el) {
                var raw = el.getAttribute('data-show-if');
                if (!raw) return;
                var cond;
                try { cond = JSON.parse(raw); } catch (e) { return; }
                if (!cond || !cond.key) return;
                var ctrl = document.getElementById('option-select-' + cond.key)
                        || document.getElementById('option-input-' + cond.key)
                        || root.querySelector('[wire\\:model="optionValues.' + cond.key + '"]')
                        || document.querySelector('[wire\\:model="optionValues.' + cond.key + '"]');
                if (!ctrl) return;
                var val = (ctrl.value || '').trim();
                var show = String(val) === String(cond.value);
                el.classList.toggle('ap-cond-hidden', !show);
            });
        };

        /* پس از هر مورف لایووایر (باز شدن مودال‌ها، تغییر حالت نمایش و ...) دوباره همگام شود */
        window.addEventListener('livewire:morphed', function (e) {
            if (window.apSyncConditionalFields) window.apSyncConditionalFields(e.detail && e.detail.el ? e.detail.el : document);
        });
        document.addEventListener('DOMContentLoaded', function () {
            if (window.apSyncConditionalFields) window.apSyncConditionalFields(document);
        });
        /* بازخورد فوری روی تغییر ورودی‌ها (قبل از رفت‌وبرگشت سرور) */
        document.addEventListener('change', function (e) {
            if (e.target && (e.target.id || '').indexOf('option-') === 0) {
                if (window.apSyncConditionalFields) window.apSyncConditionalFields(document);
            }
        }, true);
    </script>

    {{-- فاز ۲۲۹ — کلاس مخفیت‌کنندهٔ فیلدهای شرطی (بعد از استایل‌های اصلی) --}}
    <style>
        .ap-cond-hidden { display: none !important; }
    </style>

    {{-- Font Awesome برای آیکون‌های منوی پکیج‌ها (همان منبعی که پنل قدیمی/پل استفاده می‌کند) --}}
    {{-- خودمیزبانی FA: cdnjs روی IPهای ایران کند/مسدود است و رندر همهٔ صفحات پنل را بلاک می‌کرد --}}
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}" referrerpolicy="no-referrer" />

    {{-- فاز ۲۱۲ — پوستهٔ رنگی پنل: بازنویسی کامل توکن‌ها (طیف برند + سطوح
         روشن/شب + خط‌ها + متن‌ها) با پارشیال مشترک، بعد از @vite تا برنده شود. --}}
    @include('admin-panel::partials.appearance-vars')

    {{-- استایل‌های اختصاصی همین لایوت (خط drop ردیف‌ها و نقطهٔ پالس) --}}
    @php $ap_base_extra = $ap_appearance_payload['base'] ?? '#059669'; @endphp
    <style id="admin-appearance-extra">
        /* خط راهنمای drop ردیف‌ها (طبقه‌بندی‌ها) — قرینهٔ admin.css با رنگ پوسته */
        .cat-row.ap-drop-before {
            box-shadow: inset 0 3px 0 0 var(--color-brand-500), 0 6px 16px -8px {{ $ap_base_extra }}59;
        }

        .cat-row.ap-drop-after {
            box-shadow: inset 0 -3px 0 0 var(--color-brand-500), 0 6px 16px -8px {{ $ap_base_extra }}59;
        }

        /* نقطهٔ پالس (وضعیت‌ها) */
        @keyframes pulse-dot {
            0%, 100% { box-shadow: 0 0 0 0 {{ $ap_base_extra }}80; }
            50% { box-shadow: 0 0 0 5px {{ $ap_base_extra }}00; }
        }
    </style>

    {{-- پاک‌سازی استایل‌های پل بعد از SPA-navigate (عیناً مثل module-new — dedupe در
        mergeNewHead). اگر از صفحه‌ی پکیج (پل) به اینجا ناوبری SPA شده باشد، بلوک‌های
        data-ap-bridge-style پل هنوز در head هستند (Livewire assetها را حذف نمی‌کند) و اسکیل
        !important قدیمی به سایدبار/تاپ‌بار پنل ضربه زده است؛ این اسکریپت بعد از swap آن‌ها را
        حذف می‌کند (صفحه‌ی پنل #ap-chrome-side ندارد → شرط برقرار است). --}}
    <script>
        document.addEventListener('livewire:navigated', function () {
            if (! document.getElementById('ap-chrome-side')) {
                document.head.querySelectorAll('[data-ap-bridge-style]').forEach(function (el) { el.remove(); });
            }
        });
    </script>
</head>
<body class="min-h-screen">

{{-- بدنه با درایور Alpine سایدبار --}}
<div x-data="apSidebar" class="min-h-screen flex flex-col">

    {{-- پوشش موبایل --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.200ms
         class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-sm lg:hidden"
         x-on:click="open = false" aria-hidden="true"></div>

    <div class="flex flex-1">
        <x-admin-panel::sidebar />

        {{-- ستون اصلی --}}
        <div class="flex min-w-0 flex-1 flex-col lg:mr-[17rem]">
            {{-- : $title (از #[Title] Livewire) صریحاً پاس داده می‌شود — کامپوننت‌های anonymous اسکوپ والد را ارث نمی‌برند --}}
            <x-admin-panel::topbar :title="($title ?? null)" />

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>

            <footer class="ap-footer px-4 py-4 sm:px-6 lg:px-8">
                <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 text-xs text-ink-3 dark:text-night-ink-2">
                    <span>پنل مدیریت {{ option('info_site_title', config('app.name')) }} — نسخه جدید (Livewire 4)</span>
                    <span class="fa-digits">© {{ date('Y') }}</span>
                </div>
            </footer>
        </div>
    </div>

    {{-- Toasts --}}
    <x-admin-panel::toasts />
</div>

@if (session('np-toast'))
    @php $npToast = session('np-toast') @endphp
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            window.ApToast?.{{ in_array($npToast['type'] ?? '', ['success', 'error', 'info']) ? $npToast['type'] : 'info' }}(
                {{ json_encode($npToast['message'] ?? '') }});
        });
    </script>
@endif

@livewireScripts

{{-- گارد بوت لایووایر + نگهبان خودترمیم asset
     ۱) کلاس lw-booting تا لحظه راه‌اندازی لایووایر، spanهای wire:loading را مخفی نگه می‌دارد
        (رفع دکمه‌هایی که از ابتدا «در حال ذخیره…» نشان می‌دهند وقتی JS لایووایر لود نشده).
     ۲) اگر اسکریپت لایووایر بعد از ۶ ثانیه لود نشد (مثل 404 پس از تغییر APP_KEY که
        URL سرویسِ asset را عوض می‌کند)، یک‌بار صفحه تازه‌سازی می‌شود (بدون حلقه بی‌پایان). --}}
<script>
    (function () {
        var root = document.documentElement;
        var unboot = function () {
            root.classList.remove('lw-booting');
            document.removeEventListener('livewire:init', unboot);
            document.removeEventListener('livewire:initialized', unboot);
            document.removeEventListener('livewire:navigated', unboot);
        };
        document.addEventListener('livewire:init', unboot);
        document.addEventListener('livewire:initialized', unboot);
        document.addEventListener('livewire:navigated', unboot);
        setTimeout(function () {
            if (window.Livewire) { unboot(); return; }
            try {
                var stamp = 'ap-lw-boot-reload';
                var last = parseInt(sessionStorage.getItem(stamp) || '0', 10);
                if (Date.now() - last > 30000) {
                    sessionStorage.setItem(stamp, String(Date.now()));
                    location.reload();
                }
            } catch (e) { /* دسترسی به sessionStorage نیست — چیزی نکن */ }
        }, 6000);
    })();
</script>
@stack('scripts')
</body>
</html>
