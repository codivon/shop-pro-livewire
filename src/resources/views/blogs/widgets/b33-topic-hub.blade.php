{{-- ============================================================
    VITRIN Theme — B-33 هاب‌های موضوعی (topic hub)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-33) — sec-head + .card.p20 با
              سربرگ آیکون‌دار و لینک‌های fitem (i-chevl)
    ساختار:   گزینه‌های اسلات فقط عنوان+لینک دارند (بدون عنوان کارت)،
              پس همهٔ لینک‌های پرُر داخل یک کارت «هاب موضوعی» رندر می‌شوند؛
              عنوان گزینهٔ title سربرگ کارت است و sec-head از فالبک helper
              می‌آید. رنگ لینک‌ها به‌ترتیب قالب: red → violet → green.
    گزینه‌ها: title + slot1..6_show/title/link
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitColors = ['red', 'violet', 'green'];

    $vitLinks = [];
    for ($vitI = 1; $vitI <= 6; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitT = trim((string) $widget->option('slot' . $vitI . '_title', ''));
        if ($vitT === '') {
            continue;
        }
        $vitLinks[] = ['title' => $vitT, 'link' => trim((string) $widget->option('slot' . $vitI . '_link', ''))];
    }

    /* عنوان کارت — گزینهٔ title با فالبک قالب */
    $vitHubTitle = trim((string) $widget->option('title', '')) ?: 'مرکز دانستنی‌های موبایل';
@endphp
@if($vitLinks)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'هاب‌های موضوعی', 'همه مطالب هر موضوع در یک صفحه', 'compass') !!}
      <div class="grid gc3">
        <div class="card p20">
          <div class="row g10 mb12"><span class="sec-ico soft-violet"><svg class="ic ic18"><use href="#i-compass"/></svg></span><span class="fs15 fw9">{{ $vitHubTitle }}</span></div>
          @foreach($vitLinks as $vitL)
            <a class="fitem" href="{{ $vitL['link'] ?: route('front.blog.index') }}"><svg class="ic ic12 {{ $vitColors[$loop->index % 3] }}"><use href="#i-chevl"/></svg> {{ $vitL['title'] }}</a>
          @endforeach
        </div>
      </div>
    </div>
@endif
