{{-- ============================================================
    VITRIN Theme — W-18 خبرنامه فروشگاه
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-18) — .newsletter با .ntitle/.ndesc
              + چیپ‌ها + فرم .nform. فرم به روت واقعی خبرنامه
              (front.newsletter.subscribe با فیلد contact) وصل است.
    گزینه‌ها:  head (title/subtitle) + text + show_chips + chip1..3_text
    داده:     بدون وابستگی داده — فقط گزینه‌ها؛ اگر title و text هر دو
              خالی باشند چیزی رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'از تخفیف‌ها جا نمان!', 'عضو خبرنامه شو؛ اولین نفر باش', 'send');

    $vitText  = trim((string) $widget->option('text', ''));
    $vitChips = $widget->option('show_chips', 'yes') === 'yes';
    $vitChipsData = [];
    foreach ([1 => ['gift', 'soft-red'], 2 => ['tag', 'soft-orange'], 3 => ['percent', 'soft-gold']] as $vitI => $vitChip) {
        $vitChipText = trim((string) $widget->option('chip' . $vitI . '_text', ''));
        if ($vitChipText !== '') {
            $vitChipsData[] = ['text' => $vitChipText, 'icon' => $vitChip[0], 'soft' => $vitChip[1]];
        }
    }
@endphp
@if(($head && $head['title'] !== '') || $vitText !== '')
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="newsletter">
          <div style="position:relative;z-index:2">
            @if($head && $head['title'] !== '')
              <div class="ntitle">{{ $head['title'] }}</div>
            @endif
            @if($vitText !== '')
              <p class="ndesc">{{ $vitText }}</p>
            @endif
            @if($vitChips && count($vitChipsData))
              <div class="row g8 mt12 wrap-f">
                @foreach($vitChipsData as $vitChip)
                  <span class="chip chip-sm {{ $vitChip['soft'] }}" style="border:0"><svg class="ic ic14"><use href="#i-{{ $vitChip['icon'] }}"/></svg> {{ $vitChip['text'] }}</span>
                @endforeach
              </div>
            @endif
          </div>
          <form class="nform" action="{{ route('front.newsletter.subscribe') }}" method="post">
            @csrf
            <input class="inp" type="email" name="contact" placeholder="ایمیل خود را وارد کنید" aria-label="ایمیل برای خبرنامه">
            <button class="btn btn-red" type="submit">عضویت</button>
          </form>
        </div>
      </div>
    </section>
@endif
