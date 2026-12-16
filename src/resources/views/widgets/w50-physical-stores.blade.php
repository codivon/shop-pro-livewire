{{-- ============================================================
    NexusTheme — W-50 فروشگاه‌های حضوری (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  چیدمان دونیمهٔ nx-wstores — ستون راست (سربرگ
              nx-wsec-head + فهرست شعبه‌ها با الگوی nx-branch قالب)
              و ستون چپ کارت تصویر nx-wstore-card با لایهٔ رویی +
              نشان شهر (nx-badge--red).
    گزینه‌ها: ۳ اسلات slotN_show/title/text/link + slotN_image — هر اسلات
              یک شعبه (عنوان/آدرس/لینک). کارت سمت چپ از نخستین تصویرِ
              اسلات‌ها پر می‌شود (نشان = عنوان همان اسلات)؛ بدون تصویر حذف
              می‌شود. ویجت بدون هیچ اسلات فعال رندر نمی‌شود.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $head = nexus_head_data($widget, 'فروشگاه‌های حضوری', 'دوست داری کالا را حضوری ببینی و ببری؟', 'pin');

    /* اسلات‌های فعال */
    $vitStores = [];
    $vitCardImage = null;
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitTitle = trim((string) nexus_slot($widget, $vitI, 'title', ''));
        $vitText  = trim((string) nexus_slot($widget, $vitI, 'text', ''));
        $vitImage = trim((string) nexus_slot($widget, $vitI, 'image', ''));
        if ($vitTitle === '' && $vitText === '' && $vitImage === '') {
            continue;
        }
        if ($vitCardImage === null && $vitImage !== '') {
            $vitCardImage = ['image' => $vitImage, 'title' => $vitTitle];
        }
        $vitStores[] = [
            'title' => $vitTitle,
            'text'  => $vitText,
            'link'  => trim((string) nexus_slot($widget, $vitI, 'link', '')),
        ];
    }
@endphp
@if(count($vitStores))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="flex" style="gap:24px;align-items:flex-start;flex-wrap:wrap" data-reveal>
          <div style="flex:1;min-width:300px">
            @if($head)
              <div class="nx-wsec-head" style="margin-bottom:16px">
                <div class="nx-wsec-head-title">
                  <svg width="18" height="18" style="color:var(--magenta)"><use href="#i-{{ $head['icon'] }}"/></svg>
                  <div>
                    <h2>{{ $head['title'] }}</h2>
                    @if(trim((string) $head['subtitle']) !== '')
                      <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                    @endif
                  </div>
                </div>
              </div>
            @endif
            <div style="display:flex;flex-direction:column">
              @foreach($vitStores as $vitStore)
                <div class="nx-branch">
                  <span class="nx-wstore-pin"><svg width="16" height="16"><use href="#i-pin"/></svg></span>
                  <div style="min-width:0">
                    @if($vitStore['title'] !== '')
                      @if($vitStore['link'] !== '')
                        <a style="font-size:12.5px;font-weight:800" href="{{ $vitStore['link'] }}">{{ $vitStore['title'] }}</a>
                      @else
                        <div style="font-size:12.5px;font-weight:800">{{ $vitStore['title'] }}</div>
                      @endif
                    @endif
                    @if($vitStore['text'] !== '')
                      <div style="font-size:11.5px;color:var(--text-2);font-weight:600;line-height:1.9;margin-top:4px">{{ $vitStore['text'] }}</div>
                    @endif
                  </div>
                </div>
              @endforeach
            </div>
          </div>
          @if($vitCardImage)
            <div class="nx-wstore-card" style="width:320px;height:200px">
              <img src="{{ nexus_img($vitCardImage['image'], 640, 640) }}" loading="lazy" decoding="async"
                   alt="{{ $vitCardImage['title'] ?: 'نقطهٔ تحویل حضوری' }}">
              <div style="position:absolute;inset:0;display:grid;place-items:center">
                <span style="display:flex;flex-direction:column;align-items:center;gap:6px">
                  <svg width="32" height="32" style="color:var(--magenta)"><use href="#i-pin"/></svg>
                  <span style="font-size:11px;color:#fff;font-weight:700">کالای سبد تو را از اینجا تحویل بگیر</span>
                </span>
              </div>
              @if($vitCardImage['title'] !== '')
                <span class="nx-badge nx-badge--red" style="position:absolute;top:12px;inset-inline-end:12px">{{ $vitCardImage['title'] }}</span>
              @endif
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
