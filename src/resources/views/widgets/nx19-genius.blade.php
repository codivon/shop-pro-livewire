{{-- ============================================================
    NexusTheme — NX-19 پیشنهادگر هوشمند (Build Genius)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-genius با دو گروه چیپ (بودجه/کاربرد)
    و ستون نتیجهٔ nx-genius-res. پیشنهادها JSON (data-nx-genius).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'هوش پیشنهادگر', 'BUILD GENIUS', 'بودجه و کاربردت را بگو؛ همان لحظه بهترین ترکیب را می‌سازیم', '', '', true);

    $nxBudgets = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'budgets_text', '')) as $nxLine) {
        if (empty($nxLine[0])) {
            continue;
        }
        $nxBudgets[] = ['label' => $nxLine[0], 'key' => $nxLine[1] ?? (string) count($nxBudgets)];
    }
    $nxUses = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'uses_text', '')) as $nxLine) {
        if (empty($nxLine[0])) {
            continue;
        }
        $nxUses[] = ['label' => $nxLine[0], 'icon' => ($nxLine[1] ?? '') !== '' ? $nxLine[1] : 'gamepad', 'key' => $nxLine[2] ?? ('u' . count($nxUses))];
    }
    $nxRigs = [];
    foreach (nexus_parse_lines(nexus_copt($widget, 'rigs_text', '')) as $nxLine) {
        if (count($nxLine) < 4) {
            continue;
        }
        $nxRigs[] = [
            'budget' => $nxLine[0],
            'use'    => $nxLine[1],
            'name'   => $nxLine[2],
            'tag'    => $nxLine[3],
            'specs'  => isset($nxLine[4]) && $nxLine[4] !== '' ? array_map('trim', explode(',', $nxLine[4])) : [],
            'price'  => (int) preg_replace('/[^0-9]/', '', $nxLine[5] ?? '0'),
        ];
    }

    $nxGeniusJson = json_encode([
        'rigs'     => $nxRigs,
        'ctaText'  => trim((string) nexus_copt($widget, 'cta_text', 'مشاهده و سفارش')),
        'ctaLink'  => trim((string) nexus_copt($widget, 'cta_link', '/products')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="پیشنهادگر هوشمند">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        <div class="nx-genius" data-genius data-nx-genius="{{ $nxGeniusJson }}" data-reveal>
            <div>
                <h3>{{ nexus_copt($widget, 'intro_title', 'دو انتخاب، یک پیشنهاد کامل') }}</h3>
                <p>{{ nexus_copt($widget, 'intro_desc') }}</p>
                @if(count($nxBudgets))
                    <span class="nx-genius-lbl">۱. بودجه‌ات چقدر است؟</span>
                    <div class="nx-genius-opts">
                        @foreach($nxBudgets as $nxBudget)
                            <button class="nx-chip" data-genius-budget="{{ $nxBudget['key'] }}">{{ $nxBudget['label'] }}</button>
                        @endforeach
                    </div>
                @endif
                @if(count($nxUses))
                    <span class="nx-genius-lbl">۲. با سیستم چی‌کار می‌کنی؟</span>
                    <div class="nx-genius-opts">
                        @foreach($nxUses as $nxUse)
                            <button class="nx-chip" data-genius-use="{{ $nxUse['key'] }}"><svg width="14" height="14"><use href="#i-{{ $nxUse['icon'] }}"/></svg> {{ $nxUse['label'] }}</button>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="nx-genius-res">
                <p style="font-size:12.5px;color:var(--muted)">{{ nexus_copt($widget, 'placeholder_text', 'دو گزینه را انتخاب کن تا پیشنهاد اختصاصی‌ات را همین‌جا ببینی...') }}</p>
            </div>
        </div>
    </div>
</section>
