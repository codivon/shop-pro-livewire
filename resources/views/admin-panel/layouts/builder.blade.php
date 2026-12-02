{{-- Layout تمام‌صفحه‌ی ویجت‌ساز — مستقل از سایدبار/تاپ‌بار پنل --}}
@php
    /* فاز ۲۱۲ — پوستهٔ رنگی پنل (تنظیمات ظاهری سایدبار) — مثل layout اصلی */
    try {
        $ap_appearance_payload = \App\Support\PaletteEngine::stateFromOption()['payload'] ?? null;
    } catch (\Throwable $ap_appearance_error) {
        $ap_appearance_payload = null;
    }
    if (! is_array($ap_appearance_payload) || empty($ap_appearance_payload['scale'])) {
        $ap_appearance_payload = \App\Support\PaletteEngine::defaultPayload();
    }
    $ap_admin_theme_cookie = request()->cookie('admin-theme');
    $ap_admin_theme_class = $ap_admin_theme_cookie === 'dark'
        ? 'dark'
        : ($ap_admin_theme_cookie === 'light'
            ? ''
            : (($ap_appearance_payload['mode'] ?? 'light') === 'dark' ? 'dark' : ''));
    $ap_base_extra = $ap_appearance_payload['base'] ?? '#059669';
@endphp
<!DOCTYPE html>
<html lang="fa" dir="rtl"
      class="h-full {{ $ap_admin_theme_class }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-prefix" content="{{ admin_route_prefix() }}">
    <meta name="admin-appearance-mode" content="{{ $ap_appearance_payload['mode'] ?? 'light' }}">

    <title>@yield('title', 'ویجت‌ساز') | پنل مدیریت {{ option('info_site_title', config('app.name')) }}</title>

    @vite(['resources/admin-panel/css/admin.css', 'resources/admin-panel/js/admin.js'])
    @livewireStyles

    {{-- فاز ۲۱۲ — پوستهٔ رنگی پنل: بازنویسی کامل توکن‌ها با پارشیال مشترک --}}
    @include('admin-panel::partials.appearance-vars')

    {{-- فاز ۲۲۸ اصلاحیه ۲ — فیلتر جستجوی کلاینت‌ساید ابزارک‌ها (افزودن/ویرایش در ویجت‌ساز)
         تعریف تابع در «لایوت» (خارج از مورف لایووایر) انجام می‌شود؛ @assets در
         کامپوننت‌های full-page به head تزریق نمی‌شود و اسکریپت داخل کامپوننت با مورف حذف
         می‌شود. گارد window.X = window.X || تضمین می‌کند دوباره تعریف نشود. --}}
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

        /* فاز ۲۲۹ — نمایش شرطی فیلدهای تنظیمات ابزارک (show-if قالب تم) —
           همان منطق لایوت اصلی؛ در صفحه‌ساز هم مودال افزودن/ویرایش دارد. */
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
        window.addEventListener('livewire:morphed', function (e) {
            if (window.apSyncConditionalFields) window.apSyncConditionalFields(e.detail && e.detail.el ? e.detail.el : document);
        });
        document.addEventListener('DOMContentLoaded', function () {
            if (window.apSyncConditionalFields) window.apSyncConditionalFields(document);
        });
        document.addEventListener('change', function (e) {
            if (e.target && (e.target.id || '').indexOf('option-') === 0) {
                if (window.apSyncConditionalFields) window.apSyncConditionalFields(document);
            }
        }, true);
    </script>

    <style>
        .ap-cond-hidden { display: none !important; }
    </style>

    <style id="admin-appearance-extra">
        .cat-row.ap-drop-before {
            box-shadow: inset 0 3px 0 0 var(--color-brand-500), 0 6px 16px -8px {{ $ap_base_extra }}59;
        }

        .cat-row.ap-drop-after {
            box-shadow: inset 0 -3px 0 0 var(--color-brand-500), 0 6px 16px -8px {{ $ap_base_extra }}59;
        }

        @keyframes pulse-dot {
            0%, 100% { box-shadow: 0 0 0 0 {{ $ap_base_extra }}80; }
            50% { box-shadow: 0 0 0 5px {{ $ap_base_extra }}00; }
        }
    </style>
</head>
<body class="min-h-screen">
{{ $slot }}

{{-- Toasts (رویداد toast dispatch لایووایر + ap-toast) --}}
<x-admin-panel::toasts />

@livewireScripts
@stack('scripts')
</body>
</html>
