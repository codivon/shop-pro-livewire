{{-- ============================================================
    VITRIN Theme — b25-quote-card — کارت نقل‌قول برجسته
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitQuote = trim((string) vitrin_copt($widget, 'quote_text', ''));
            $vitName = trim((string) vitrin_copt($widget, 'speaker_name', ''));
            $vitRole = trim((string) vitrin_copt($widget, 'speaker_role', ''));
            $vitCardColor = trim((string) vitrin_copt($widget, 'card_color', 'none'));
        @endphp
        <div class="quotecard{{ $vitCardColor !== 'none' ? ' vit-bg-soft' : '' }}"@if($vitCardColor !== 'none') style="background:var(--{{ str_replace('soft-', '', $vitCardColor) }}-soft)"@endif>
            <svg class="ic ic28 qmark gold"><use href="#i-quote"/></svg>
            <div class="qtxt fs18">{{ $vitQuote }}</div>
            <div class="qwho">
                <span class="avatar av-48" style="background:#e62e4d">{{ mb_substr($vitName, 0, 1) }}</span>
                <div>
                    <div class="qn">{{ $vitName }}</div>
                    <div class="qr">{{ $vitRole }}</div>
                </div>
            </div>
        </div>
    </div>
</section>
