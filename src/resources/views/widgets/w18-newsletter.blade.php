{{-- ============================================================
    NexusTheme — W-18 خبرنامه فروشگاه (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  جعبهٔ nx-newsletter قالب NEXSU — عنوان/توضیح/چیپ‌های
              nx-chip + فرم از پارشیال nx شدهٔ تم
              (@include('front::partials.nexus-newsletter') که خودش
              <livewire:nexus-newsletter-box /> یا فرم استاتیک با روت
              front.newsletter.subscribe را رندر می‌کند).
    گزینه‌ها:  head (title/subtitle) + text + show_chips + chip1..3_text
    داده:     بدون وابستگی داده — فقط گزینه‌ها؛ اگر title و text هر دو
              خالی باشند چیزی رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'از تخفیف‌ها جا نمان!', 'عضو خبرنامه شو؛ اولین نفر باش', 'send');

    $vitText  = trim((string) $widget->option('text', ''));
    $vitChips = $widget->option('show_chips', 'yes') === 'yes';
    $vitChipsData = [];
    foreach ([1 => 'gift', 2 => 'tag', 3 => 'percent'] as $vitI => $vitIcon) {
        $vitChipText = trim((string) $widget->option('chip' . $vitI . '_text', ''));
        if ($vitChipText !== '') {
            $vitChipsData[] = ['text' => $vitChipText, 'icon' => $vitIcon];
        }
    }
@endphp
@if(($head && $head['title'] !== '') || $vitText !== '')
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-newsletter">
          <div>
            @if($head && $head['title'] !== '')
              <h2 class="nx-nl-title">{{ $head['title'] }}</h2>
            @endif
            @if($vitText !== '')
              <p class="nx-nl-desc">{{ $vitText }}</p>
            @endif
            @if($vitChips && count($vitChipsData))
              <div class="nx-nl-chips">
                @foreach($vitChipsData as $vitChip)
                  <span class="nx-chip"><svg width="14" height="14"><use href="#i-{{ $vitChip['icon'] }}"/></svg> {{ $vitChip['text'] }}</span>
                @endforeach
              </div>
            @endif
          </div>
          {{-- فرم خبرنامه — پارشیال nx شدهٔ تم (لایووایر + فال‌بک استاتیک) --}}
          @include('front::partials.nexus-newsletter')
        </div>
      </div>
    </section>
@endif
