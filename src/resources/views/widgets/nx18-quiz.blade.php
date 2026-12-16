{{-- ============================================================
    NexusTheme — NX-18 کوییز تعاملی (تو چه نوعی هستی؟)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-card با گرید دوستونه؛ ستون متن +
    ستون گزینه‌های nx-quiz-opt و جعبهٔ نتیجهٔ data-quiz-result.
    متن نتایج به‌صورت JSON (data-nx-quiz) — nx-widgets.js.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    $nxOpts = [];
    for ($nxI = 1; $nxI <= 4; $nxI++) {
        $nxTxt = trim((string) nexus_copt($widget, 'opt' . $nxI, ''));
        if ($nxTxt === '') {
            continue;
        }
        $nxOpts[] = [
            'key'  => chr(96 + $nxI), /* a..d */
            'text' => $nxTxt,
            'res'  => trim((string) nexus_copt($widget, 'res' . $nxI, '')),
            /* فاز ۳ — لینک نتیجه (معمولاً صفحهٔ دستهٔ پیشنهادی) */
            'link' => trim((string) nexus_copt($widget, 'opt' . $nxI . '_link', '')),
        ];
    }
    $nxQuizJson = json_encode([
        'options' => $nxOpts,
        'title'   => trim((string) nexus_copt($widget, 'title', '')),
    ], JSON_UNESCAPED_UNICODE);
@endphp
@if(count($nxOpts))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="کوییز">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-card nx-card-pad" data-reveal data-quiz data-nx-quiz="{{ $nxQuizJson }}" style="background:radial-gradient(ellipse at 90% 0%,rgba(255,45,120,.08),transparent 50%),var(--surface)">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:30px">
                    <div>
                        @if(trim((string) nexus_copt($widget, 'head_tag', '')) !== '')
                            <span class="nx-sec-tag">{{ nexus_copt($widget, 'head_tag') }}</span>
                        @endif
                        <h2 style="font-size:22px;font-weight:900">{{ nexus_copt($widget, 'title') }}</h2>
                        @if(trim((string) nexus_copt($widget, 'subtitle', '')) !== '')
                            <p class="text-muted" style="font-size:13px;margin-top:8px">{{ nexus_copt($widget, 'subtitle') }}</p>
                        @endif
                    </div>
                    <div>
                        @foreach($nxOpts as $nxI => $nxOpt)
                            <button class="nx-quiz-opt" data-quiz-opt="{{ $nxOpt['key'] }}"><i>{{ strtoupper($nxOpt['key']) }}</i> {{ $nxOpt['text'] }}</button>
                        @endforeach
                        <div data-quiz-result style="display:none;margin-top:14px" class="nx-card nx-card-pad"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
