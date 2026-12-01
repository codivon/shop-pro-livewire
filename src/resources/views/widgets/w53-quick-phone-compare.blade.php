{{-- ============================================================
    VITRIN Theme — W-53 مقایسه سریع گوشی‌ها
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-53) — sec-head داخل .wfull + ردیف
              cmp-item ها با جداکنندهٔ cmp-vs + دکمهٔ CTA «مقایسه کن».
    گزینه‌ها: ۳ اسلات slotN_show/title/specs/price/link + slotN_image —
              specs مارک‌آپ قالب خط ندارد و به‌صورت سطر فرعی زیر عنوان
              رندر می‌شود. دکمهٔ «حذف از مقایسه» (.cx) در theme.js قرارداد
              ندارد و حذف شد؛ هر cmp-item به slotN_link لینک می‌شود.
              دکمهٔ CTA از title_link (برچسب title_link_text) می‌آید.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $head = vitrin_head_data($widget, 'مقایسه سریع گوشی‌ها', 'سه گوشی انتخاب کن و مشخصات را کنار هم ببین', 'sliders');

    /* اسلات‌های فعال */
    $vitItems = [];
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) vitrin_slot($widget, $vitI, 'title', ''));
        $vitImage = trim((string) vitrin_slot($widget, $vitI, 'image', ''));
        $vitSpecs = trim((string) vitrin_slot($widget, $vitI, 'specs', ''));
        $vitPrice = trim((string) vitrin_slot($widget, $vitI, 'price', ''));
        if ($vitTitle === '' && $vitImage === '' && $vitSpecs === '' && $vitPrice === '') {
            continue;
        }
        $vitItems[] = [
            'title' => $vitTitle,
            'image' => $vitImage,
            'specs' => $vitSpecs,
            'price' => $vitPrice,
            'link'  => trim((string) vitrin_slot($widget, $vitI, 'link', '')),
        ];
    }

    $vitCtaLink = trim((string) $widget->option('title_link', ''));
@endphp
@if(count($vitItems))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull">
          @if($head)
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
              <div>
                <h2 class="sec-title">{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                @endif
              </div>
            </div>
          </div>
          @endif
          <div class="row g10 jc-center wrap-f">
            @foreach($vitItems as $vitItem)
              @if($vitItem['link'] !== '')
                <a class="cmp-item" href="{{ $vitItem['link'] }}" style="width:210px">
                  <img src="{{ $vitItem['image'] !== '' ? asset($vitItem['image']) : asset('/no-image-product.svg') }}"
                       loading="lazy" decoding="async" alt="{{ $vitItem['title'] ?: 'گوشی' }}">
                  @if($vitItem['title'] !== '')
                    <div class="fs12 fw8 ink clamp2">{{ $vitItem['title'] }}</div>
                  @endif
                  @if($vitItem['specs'] !== '')
                    <div class="fs11 sub fw6">{{ $vitItem['specs'] }}</div>
                  @endif
                  @if($vitItem['price'] !== '')
                    <div class="fs13 fw9 red">{{ vitrin_fa_num($vitItem['price']) }}</div>
                  @endif
                </a>
              @else
                <div class="cmp-item" style="width:210px">
                  <img src="{{ $vitItem['image'] !== '' ? asset($vitItem['image']) : asset('/no-image-product.svg') }}"
                       loading="lazy" decoding="async" alt="{{ $vitItem['title'] ?: 'گوشی' }}">
                  @if($vitItem['title'] !== '')
                    <div class="fs12 fw8 ink clamp2">{{ $vitItem['title'] }}</div>
                  @endif
                  @if($vitItem['specs'] !== '')
                    <div class="fs11 sub fw6">{{ $vitItem['specs'] }}</div>
                  @endif
                  @if($vitItem['price'] !== '')
                    <div class="fs13 fw9 red">{{ vitrin_fa_num($vitItem['price']) }}</div>
                  @endif
                </div>
              @endif
              @if(!$loop->last)
                <span class="cmp-vs">VS</span>
              @endif
            @endforeach
          </div>
          @if($vitCtaLink !== '')
            <div class="row jc-center mt16">
              <a class="btn btn-red" href="{{ $vitCtaLink }}">
                <svg class="ic ic16"><use href="#i-sliders"/></svg>
                {{ trim((string) $widget->option('title_link_text', '')) ?: 'مقایسه کن' }}
              </a>
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
