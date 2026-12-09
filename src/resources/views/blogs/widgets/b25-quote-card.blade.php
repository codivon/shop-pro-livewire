{{-- ============================================================
    VITRIN Theme — B-25 کارت نقل‌قول سردبیر
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > quotecard > qmark + qtxt + qwho
    گزینه‌ها: quote_text, author_name, author_role, avatar_text,
              avatar_color, mt, mb
    ============================================================ --}}
@php
    $attrs  = vitrin_section_attrs($widget);
    $vitQuote = trim(vitrin_copt($widget, 'quote_text', ''));
    $vitName  = trim(vitrin_copt($widget, 'author_name', ''));
    $vitRole  = trim(vitrin_copt($widget, 'author_role', ''));
    $vitAvatarText = trim(vitrin_copt($widget, 'avatar_text', ''));
    $vitColor = (string) (vitrin_copt($widget, 'avatar_color', '') ?: 'red');
    $vitColorMap = ['red' => '#e62e4d', 'orange' => '#ff7a1a', 'gold' => '#f2b420', 'green' => '#0e9f6e',
                    'teal' => '#14b8a6', 'violet' => '#8b5cf6', 'pink' => '#ec4899', 'blue' => '#3b82f6', 'ink' => '#1f2937'];
@endphp
@if($vitQuote)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="quotecard">
            <svg class="ic ic28 qmark gold"><use href="#i-quote"/></svg>
            <div class="qtxt fs18">«{{ $vitQuote }}»</div>
            @if($vitName)
                <div class="qwho">
                    <span class="avatar av-48" style="background:{{ $vitColorMap[$vitColor] ?? '#e62e4d' }}">{{ mb_substr($vitAvatarText ?: $vitName, 0, 1) }}</span>
                    <div><div class="qn">{{ $vitName }}</div>@if($vitRole) <div class="qr">{{ $vitRole }}</div> @endif</div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif
