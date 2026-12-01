{{-- ============================================================
    VITRIN Theme — ویجت همکاران/لوگوی برندها (ریل قالب ویترین — W-06)
    ------------------------------------------------------------
    مارک‌آپ:  sec-head + rail pw-6 از .brandcard (img + bname / فالبک bname)
    منطق قدیمی (عیناً حفظ شده):
      • $variables['coworker_sliders']
      • عنوان از option('title') با فالبک option('info_site_title')
      • زیرعنوان ثابت «برترین برندهای اصلی و خارجی»
      • لینک $item->link ?: '#'  — تصویر asset($item->image)
    ============================================================ --}}
@php
    $variables = get_widget($widget);
    $coworker_sliders = $variables['coworker_sliders'];
    $widget_title = $widget->option('title') ?: option('info_site_title', 'فروشگاه ویترین');
@endphp

@if(count($coworker_sliders))
    <section class="sec reveal">
      <div class="wrap">
        <div class="sec-head" data-rail-scope>
          <div class="row g10">
            <span class="sec-ico soft-ink"><svg class="ic ic18"><use href="#i-store"/></svg></span>
            <div>
              <h2 class="sec-title">{{ $widget_title }}</h2>
              <div class="sec-sub">برترین برندهای اصلی و خارجی</div>
            </div>
          </div>
          <div class="row g8">
            <div class="dots" data-dots></div>
            <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
            <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
          </div>
        </div>
        <div class="rail pw-6" data-rail>
          <div class="rail-track">
            @foreach($coworker_sliders as $vitCoworker)
              <a class="brandcard" href="{{ $vitCoworker->link ?: '#' }}" title="{{ $vitCoworker->title }}">
                @if($vitCoworker->image)
                  <img src="{{ asset($vitCoworker->image) }}" alt="{{ $vitCoworker->title }}" loading="lazy" decoding="async">
                  <span class="bname">{{ $vitCoworker->title }}</span>
                @else
                  <span class="bname">{{ $vitCoworker->title }}</span>
                @endif
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
