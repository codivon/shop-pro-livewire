{{-- ============================================================
    NexusTheme — W-53 مقایسه سریع گوشی‌ها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + ردیف وسط‌چین کارت‌های nx-wcmp
              با جداکنندهٔ دایره‌ای nx-wcmp-vs + دکمهٔ CTA nx-btn--danger.
    گزینه‌ها: ۳ اسلات slotN_show/title/specs/price/link + slotN_image —
              specs به‌صورت سطر فرعی زیر عنوان رندر می‌شود. هر کارت به
              slotN_link لینک می‌شود.
              دکمهٔ CTA از title_link (برچسب title_link_text) می‌آید.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'مقایسه سریع گوشی‌ها', 'سه گوشی انتخاب کن و مشخصات را کنار هم ببین', 'compare');

    /* اسلات‌های فعال */
    $vitItems = [];
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) nexus_slot($widget, $vitI, 'title', ''));
        $vitImage = trim((string) nexus_slot($widget, $vitI, 'image', ''));
        $vitSpecs = trim((string) nexus_slot($widget, $vitI, 'specs', ''));
        $vitPrice = trim((string) nexus_slot($widget, $vitI, 'price', ''));
        if ($vitTitle === '' && $vitImage === '' && $vitSpecs === '' && $vitPrice === '') {
            continue;
        }
        $vitItems[] = [
            'title' => $vitTitle,
            'image' => $vitImage,
            'specs' => $vitSpecs,
            'price' => $vitPrice,
            'link'  => trim((string) nexus_slot($widget, $vitI, 'link', '')),
        ];
    }

    $vitCtaLink = trim((string) $widget->option('title_link', ''));
@endphp
@if(count($vitItems))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div style="max-width:860px">
          @if($head)
            <div class="nx-wsec-head" data-reveal>
              <div class="nx-wsec-head-title">
                <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  @if(trim((string) $head['subtitle']) !== '')
                    <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                  @endif
                </div>
              </div>
              @if(trim((string) $head['link']) !== '')
                <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
              @endif
            </div>
          @endif
          <div class="flex aic" style="gap:10px;justify-content:center;flex-wrap:wrap" data-reveal>
            @foreach($vitItems as $vitItem)
              @if($vitItem['link'] !== '')
                <a class="nx-wcmp" href="{{ $vitItem['link'] }}" style="width:210px">
                  <img src="{{ $vitItem['image'] !== '' ? asset($vitItem['image']) : asset('/no-image-product.svg') }}"
                       loading="lazy" decoding="async" alt="{{ $vitItem['title'] ?: 'گوشی' }}">
                  @if($vitItem['title'] !== '')
                    <div class="nx-wcmp-title">{{ $vitItem['title'] }}</div>
                  @endif
                  @if($vitItem['specs'] !== '')
                    <div style="font-size:11px;color:var(--muted);font-weight:600">{{ $vitItem['specs'] }}</div>
                  @endif
                  @if($vitItem['price'] !== '')
                    <div class="nx-num" style="font-size:13.5px;font-weight:800;color:var(--magenta)">{{ nexus_fa_num($vitItem['price']) }}</div>
                  @endif
                </a>
              @else
                <div class="nx-wcmp" style="width:210px">
                  <img src="{{ $vitItem['image'] !== '' ? asset($vitItem['image']) : asset('/no-image-product.svg') }}"
                       loading="lazy" decoding="async" alt="{{ $vitItem['title'] ?: 'گوشی' }}">
                  @if($vitItem['title'] !== '')
                    <div class="nx-wcmp-title">{{ $vitItem['title'] }}</div>
                  @endif
                  @if($vitItem['specs'] !== '')
                    <div style="font-size:11px;color:var(--muted);font-weight:600">{{ $vitItem['specs'] }}</div>
                  @endif
                  @if($vitItem['price'] !== '')
                    <div class="nx-num" style="font-size:13.5px;font-weight:800;color:var(--magenta)">{{ nexus_fa_num($vitItem['price']) }}</div>
                  @endif
                </div>
              @endif
              @if(!$loop->last)
                <span class="nx-wcmp-vs">VS</span>
              @endif
            @endforeach
          </div>
          @if($vitCtaLink !== '')
            <div class="flex" style="justify-content:center;margin-top:16px">
              <a class="nx-btn nx-btn--danger" href="{{ $vitCtaLink }}">
                <svg width="16" height="16"><use href="#i-compare"/></svg>
                {{ trim((string) $widget->option('title_link_text', '')) ?: 'مقایسه کن' }}
              </a>
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
