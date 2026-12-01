{{-- ============================================================
    VITRIN Theme — B-24 مجله در یک نگاه (infographics)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-24) — sec-head + grid gc3 از
              .infocard (شکل بصری .ifig + عنوان + توضیح)
    شکل بصری: اگر تصویر اسلات پر باشد همان تصویر؛ وگرنه سه الگوی تزئینی
              قالب به‌ترتیب چرخش می‌کند (نمودار میله‌ای / دایرهٔ درصد /
              مسیر سه‌گامی).
    گزینه‌ها: count + slot1..4_show/title/text/image — فقط اسلات‌های
              پرُر رندر می‌شوند (حداکثر تعداد انتخابی).
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitMax = max(1, (int) $widget->option('count', 4) ?: 4);

    /* الگوهای تزئینی قالب — ارتفاع میله‌ها/درصدها ثابتِ قالب */
    $vitBarSets = [
        [45, 70, 55, 90],
        [60, 35, 80, 50],
        [70, 55, 85, 65],
    ];

    $vitCards = [];
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        $vitX = trim((string) $widget->option('slot' . $vitI . '_text', ''));
        $vitImg = trim((string) $widget->option('slot' . $vitI . '_image', ''));
        if ($vitT === '' && $vitX === '' && $vitImg === '') {
            continue;
        }
        if (count($vitCards) >= $vitMax) {
            break;
        }
        $vitCards[] = ['title' => $vitT, 'text' => $vitX, 'image' => $vitImg];
    }
@endphp
@if($vitCards)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'مجله در یک نگاه', 'اطلاع‌های بصری از رفتار خوانندگان', 'trend') !!}
      <div class="grid gc3">
        @foreach($vitCards as $vitC)
          <div class="infocard">
            <div class="ifig">
              @if($vitC['image'] !== '')
                <img src="{{ asset($vitC['image']) }}" alt="{{ $vitC['title'] ?: 'اینفوگرافیک' }}" loading="lazy" decoding="async" style="width:100%;height:100%;object-fit:cover">
              @elseif($loop->index % 3 === 0)
                {{-- نمودار میله‌ای --}}
                <div class="bars">
                    @foreach($vitBarSets[intdiv($loop->index, 3) % 3] as $vitH)
                        <i style="height:{{ $vitH }}%"></i>
                    @endforeach
                </div>
              @elseif($loop->index % 3 === 1)
                {{-- دایرهٔ درصد --}}
                <div style="width:86px;height:86px;border-radius:50%;background:conic-gradient(var(--red) 0 68%,var(--line) 68% 100%);display:grid;place-items:center">
                  <span class="fs14 fw9 red" style="background:#fff;width:62px;height:62px;border-radius:50%;display:grid;place-items:center">{{ vitrin_fa_num(68) }}٪</span>
                </div>
              @else
                {{-- مسیر سه‌گامی --}}
                <div class="row g8">
                  <span class="badge b-red">{{ vitrin_fa_num(1) }}</span><svg class="ic ic14 sub"><use href="#i-chevl"/></svg>
                  <span class="badge b-orange">{{ vitrin_fa_num(2) }}</span><svg class="ic ic14 sub"><use href="#i-chevl"/></svg>
                  <span class="badge b-green">{{ vitrin_fa_num(3) }}</span>
                </div>
              @endif
            </div>
            @if($vitC['title'] !== '')<div class="fs13 fw9">{{ $vitC['title'] }}</div>@endif
            @if($vitC['text'] !== '')<div class="fs11 sub">{{ $vitC['text'] }}</div>@endif
          </div>
        @endforeach
      </div>
    </div>
@endif
