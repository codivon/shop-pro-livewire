{{-- ============================================================
    VITRIN Theme — B-31 گالری تصاویر رویداد (gallery post)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-31) — sec-head + grid gc3 از
              کاشی‌های .ugc (عکس مربعی قالب)
    سربرگ:    به‌صورت دستی ساخته می‌شود (نه helper) تا لینک گزینهٔ
              «link» (ارسال عکس) در جایگاه sec-more قالب رندر شود؛
              respect گزینهٔ show_title هم دارد.
    اسلات‌ها: تصویر اصلی گزینهٔ image + تصاویر slot1..4 (اگر link اسلات
              پر باشد کاشی لینک‌دار می‌شود) — فقط تصاویر پرُر.
    فال‌بک:   بدون هیچ تصویر، سربرگ + سه کاشی جای‌نگه‌دار (آیکون تصویر)
              رندر می‌شود تا بخش هرگز خالی نماند.
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle   = trim((string) $widget->option('title', '')) ?: 'گالری تصاویر رویداد';
    $vitHeadOk  = $widget->option('show_title', 'yes') === 'yes' && $vitTitle !== '';
    $vitLink    = trim((string) $widget->option('link', ''));

    $vitTiles = [];
    if (trim((string) $widget->option('image', '')) !== '') {
        $vitTiles[] = ['image' => trim((string) $widget->option('image', '')), 'link' => $vitLink];
    }
    for ($vitI = 1; $vitI <= 4; $vitI++) {
        if ($widget->option('slot' . $vitI . '_show', 'yes') !== 'yes') {
            continue;
        }
        $vitImg = trim((string) $widget->option('slot' . $vitI . '_image', ''));
        if ($vitImg === '') {
            continue;
        }
        $vitTiles[] = [
            'image' => $vitImg,
            'link'  => trim((string) $widget->option('slot' . $vitI . '_link', '')),
        ];
    }

    /* فال‌بک نمایشی — بدون تصویر، سه کاشی با تصاویر واقعی قالب رندر می‌شود؛
       با آپلود تصویر توسط مدیر، رندر گزینه‌محور عادی برمی‌گردد. (فاز ۲۴۳) */
    if ($vitTiles === []) {
        $vitTiles = [
            ['image' => theme_asset('img/blog/review.jpg'), 'link' => ''],
            ['image' => theme_asset('img/blog/watch.jpg'), 'link' => ''],
            ['image' => theme_asset('img/blog/kitchen.jpg'), 'link' => ''],
        ];
    }

    /* فال‌بک تصاویر قالب، آدرس کامل است — فقط مسیرهای نسبی با asset() پیشوند می‌گیرند */
    $vitImgSrc = function ($vitImg) {
        if ($vitImg === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#', $vitImg) || str_starts_with($vitImg, 'themes/')) {
            return $vitImg;
        }
        return asset($vitImg);
    };
@endphp
@if($vitTiles && ($vitHeadOk || count($vitTiles)))
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      @if($vitHeadOk)
        <div class="sec-head">
          <div class="row g10">
            <span class="sec-ico soft-pink"><svg class="ic ic18"><use href="#i-image"/></svg></span>
            <div><h2 class="sec-title">{{ $vitTitle }}</h2><div class="sec-sub">عکس‌های واقعی محصولات، از زبان خریداران</div></div>
          </div>
          @if($vitLink !== '')
            <a class="sec-more" href="{{ $vitLink }}">ارسال عکس <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
      @endif
      <div class="grid gc3">
        @foreach($vitTiles as $vitTile)
          @if($vitTile['image'] === '')
            {{-- کاشی جای‌نگه‌دار — پس‌زمینهٔ .ugc از CSS قالب --}}
            <div class="ugc" style="display:grid;place-items:center"><svg class="ic ic24 sub"><use href="#i-image"/></svg></div>
          @elseif($vitTile['link'] !== '')
            <a class="ugc" href="{{ $vitTile['link'] }}" aria-label="مشاهده تصویر">
              <img src="{{ $vitImgSrc($vitTile['image']) }}" alt="تصویر گالری" loading="lazy" decoding="async">
            </a>
          @else
            <div class="ugc">
              <img src="{{ $vitImgSrc($vitTile['image']) }}" alt="تصویر گالری" loading="lazy" decoding="async">
            </div>
          @endif
        @endforeach
      </div>
    </div>
@endif
