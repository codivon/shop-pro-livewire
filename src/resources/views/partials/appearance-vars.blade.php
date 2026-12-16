{{-- ============================================================
     پوستهٔ رنگی قالب برای لایوت‌های مستقل (ورود/ثبت‌نام،
     چک‌اوت و نتیجهٔ پرداخت).
     ------------------------------------------------------------
     صفحات ورود و چک‌اوت لایوت اختصاصی دارند و از تزریق متغیرهای
     پوسته جا نمی‌مانند. این پارشال همان بلوک master.blade.php است
     — با همان منطق و همان خروجی تا در mergeNewHead ناوبری SPA
     بین صفحات، تگ تکراری dedupe شود.
     زبان قالب NEXSU: متغیر تاکیدی --volt (+ سازگاری نام‌های قدیمی
     زیرسیستم‌های عملکردی --red/--main-color-one و ...).
     ============================================================ --}}
@php
    try {
        $nx_partial_state = \Themes\NexusTheme\src\Support\PaletteEngine::stateFromOption();
    } catch (\Throwable $nx_partial_error) {
        $nx_partial_state = null;
    }

    $nx_partial_payload = $nx_partial_state['payload'] ?? null;

    if (! is_array($nx_partial_payload) || empty($nx_partial_payload['base'])) {
        $nx_partial_payload = [
            'base'            => '#c8ff2e',
            'hover'           => '#8fb800',
            'dark_base'       => '#c8ff2e',
            'dark_hover'      => '#d9ff5c',
            'scale'           => [],
            'gradient'        => ['#c8ff2e', '#38e1ff'],
            'gradient_angle'  => 120,
            'mode'            => 'dark',
            'font_color'      => null,
            'font_color_dark' => null,
        ];
    }

    try {
        $nx_partial_rgb = \Themes\NexusTheme\src\Support\PaletteEngine::hexToRgbString($nx_partial_payload['base'] ?? '#c8ff2e');
        $nx_partial_rgb_dark = \Themes\NexusTheme\src\Support\PaletteEngine::hexToRgbString($nx_partial_payload['dark_base'] ?? ($nx_partial_payload['base'] ?? '#c8ff2e'));
    } catch (\Throwable $nx_partial_rgb_error) {
        $nx_partial_rgb = '200, 255, 46';
        $nx_partial_rgb_dark = $nx_partial_rgb;
    }

    $nx_partial_font = $nx_partial_payload['font_color'] ?? null;
    $nx_partial_font_dark = $nx_partial_payload['font_color_dark'] ?? null;

    $nx_partial_gradient = 'linear-gradient(' . (int) ($nx_partial_payload['gradient_angle'] ?? 120) . 'deg, '
        . implode(', ', array_slice(array_filter($nx_partial_payload['gradient'] ?? ['#c8ff2e', '#38e1ff']), 0, 2)) . ')';
@endphp
<style id="nexus-appearance-vars">
    :root {
        --volt: {{ $nx_partial_payload['dark_base'] ?? $nx_partial_payload['base'] }};
        --volt-strong: {{ $nx_partial_payload['dark_hover'] ?? $nx_partial_payload['hover'] }};
        --volt-dim: rgba({{ $nx_partial_rgb_dark }}, 0.14);
        --grad-volt: {{ $nx_partial_gradient }};
        --shadow-volt: 0 12px 42px -10px rgba({{ $nx_partial_rgb_dark }}, 0.35);
@if (! empty($nx_partial_payload['scale']) && is_array($nx_partial_payload['scale']))
@foreach ($nx_partial_payload['scale'] as $nx_partial_step => $nx_partial_hex)
        --st-primary-{{ $nx_partial_step }}: {{ $nx_partial_hex }};
@endforeach
@endif
@if ($nx_partial_font_dark)
        --text: {{ $nx_partial_font_dark }};
@endif
    }

    html[data-theme="light"] {
        --volt: {{ $nx_partial_payload['base'] }};
        --volt-strong: {{ $nx_partial_payload['hover'] }};
        --volt-dim: rgba({{ $nx_partial_rgb }}, 0.13);
@if ($nx_partial_font)
        --text: {{ $nx_partial_font }};
@endif
    }

    {{-- رنگ‌های تاکیدی اکسنت — هم‌قرارداد master --}}
    html[data-accent="magenta"] { --volt: #ff2d78 !important; --volt-dim: rgba(255,45,120,.14) !important; }
    html[data-accent="cyan"] { --volt: #38e1ff !important; --volt-dim: rgba(56,225,255,.13) !important; }
    html[data-accent="amber"] { --volt: #ffb020 !important; --volt-dim: rgba(255,176,32,.15) !important; }
    html[data-accent="red"] { --volt: #ff4757 !important; --volt-dim: rgba(255,71,87,.14) !important; }

    {{-- ابزارهای گرادیان پالت برای بخش‌های ویژهٔ قالب (عیناً مثل master.blade.php) --}}
    .nx-grad-volt {
        background-image: var(--grad-volt) !important;
    }
    .st-gradient {
        background-image: var(--grad-volt) !important;
    }
</style>
