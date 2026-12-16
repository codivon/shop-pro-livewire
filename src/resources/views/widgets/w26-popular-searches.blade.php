{{-- ============================================================
    NexusTheme — W-26 جستجوهای پرطرفدار (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + ردیف چیپ‌های nx-chip قالب NEXSU
              (در nx-search-tags).
    گزینه‌ها:  head + slot1..10 (show/title/link) — فقط اسلات‌های پرشده
              (nexus_slot_visible روی title) رندر می‌شوند؛ اگر لینک اسلات
              خالی باشد جستجوی همین عنوان (front.products.index?q=) می‌گیرد.
    داده:     nexus_slot / nexus_slot_visible ($widget)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head  = nexus_head_data($widget, 'جستجوهای پرطرفدار', 'چیزی که دیگران دنبالش بودند', 'search');

    $vitChips = [];
    for ($vitI = 1; $vitI <= 10; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        if (!nexus_slot_visible($widget, $vitI, ['title'])) {
            continue;
        }
        $vitChips[] = [
            'title' => (string) nexus_slot($widget, $vitI, 'title', ''),
            'link'  => (string) nexus_slot($widget, $vitI, 'link', ''),
        ];
    }
@endphp
@if(count($vitChips))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
              <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
              </div>
            </div>
            @if($head['link'] !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-search-tags">
          @foreach($vitChips as $vitChip)
            <a class="nx-chip" href="{{ $vitChip['link'] !== '' ? $vitChip['link'] : route('front.products.index', ['q' => $vitChip['title']]) }}">
              <svg width="13" height="13" aria-hidden="true"><use href="#i-search"/></svg>
              {{ $vitChip['title'] }}
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
