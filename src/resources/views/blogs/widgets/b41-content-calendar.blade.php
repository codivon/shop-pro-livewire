{{-- ============================================================
    VITRIN Theme — b41-content-calendar — کارت‌های تقویم محتوایی هفته
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitDays = ['red', 'orange', 'gold', 'green'];
            $vitSlots = [];
            for ($i = 1; $i <= 4; $i++) {
                $vitSlots[] = [
                    'day' => vitrin_copt($widget, "slot{$i}_day", ''),
                    'title' => vitrin_copt($widget, "slot{$i}_title", ''),
                    'desc' => vitrin_copt($widget, "slot{$i}_desc", ''),
                    'color' => $vitDays[$i-1],
                ];
            }
        @endphp
        {!! vitrin_section_head($widget, 'تقویم محتوایی هفته', 'بدانید هر روز چه چیزی منتشر می‌شود', 'calendar') !!}
        <div class="grid gc4">
            @foreach($vitSlots as $vitSlot)
                <div class="card p14 tc">
                    <span class="badge b-{{ $vitSlot['color'] }} mb8">{{ $vitSlot['day'] }}</span>
                    <div class="fs12 fw8 mt6">{{ $vitSlot['title'] }}</div>
                    <div class="fs11 sub mt4">{{ $vitSlot['desc'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
