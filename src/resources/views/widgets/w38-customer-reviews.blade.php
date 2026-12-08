{{-- ============================================================
    VITRIN Theme — W-38 نظرات مشتریان
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-38) — sec-head با data-rail-scope و
              دات‌ها/فلش‌ها + rail pw-3 با کارت‌های .testi (ستاره‌ها + تِست +
              آواتار/نام + نشان تأیید).
    داده:     vitrin_widget_comments($widget) — نقدهای تأییدشدهٔ کالاها از
              جدول reviews (نه comments؛ comments ستون rating ندارد).
              فیلدها: body / rating (مقیاس ۵) / user / product (کالا).
              نشان کارت «نظر تأییدشده» است (وضعیت accepted — ادعای خرید
              تأییدشده در قالب دادهٔ واقعی نداشت).
              گزینهٔ autoplay در موتور ریل theme.js قراردادی ندارد و اثر ندارد.
    فال‌بک:   بدون نظر تأییدشده → ۳ کارت نمونهٔ قالب (W-38) با همان مارک‌آپ
              .testi — به‌شکل آبجکت‌های ثابت داخل همان حلقه رندر می‌شوند.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $comments = vitrin_widget_comments($widget);
    $head = vitrin_head_data($widget, 'نظرات مشتریان اوپا', 'تجربه‌های واقعی، بدون فیلتر', 'smile');

    $vitShowProduct = $widget->option('show_product', 'yes') === 'yes';
    $vitPalette     = ['#0e9f6e', '#ec4899', '#8b5cf6', '#e62e4d', '#ff7a1a', '#14b8a6'];

    /* فال‌بک محتوایی — بدون نقد تأییدشده، ۳ کارت نمونهٔ قالب (W-38)؛
       آبجکت‌های ثابت با همان فیلدهای Review تا حلقه دست‌نخورده بماند */
    if (count($comments) === 0) {
        $comments = collect([
            (object) ['id' => 1, 'rating' => 5, 'body' => 'کیفیت عالی بود، خیلی سریع هم رسید — از خرید راضی‌ام.', 'user' => (object) ['first_name' => 'مهسا', 'last_name' => 'ک.'], 'product' => null],
            (object) ['id' => 2, 'rating' => 5, 'body' => 'از سفارش تا تحویل کمتر از پنج ساعت طول کشید؛ بسته‌بندی هم خیلی حرفه‌ای بود.', 'user' => (object) ['first_name' => 'رضا', 'last_name' => 'از تهران'], 'product' => null],
            (object) ['id' => 3, 'rating' => 4, 'body' => 'قیمتش از همه جا بهتر بود و کد تخفیف خبرنامه هم رویش اعمال شد.', 'user' => (object) ['first_name' => 'کیان', 'last_name' => 'از مشهد'], 'product' => null],
        ]);
    }
@endphp
@if(count($comments))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        @if($head)
        <div class="sec-head" data-rail-scope>
          <div class="row g10">
            <span class="sec-ico soft-green"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
            <div>
              <h2 class="sec-title">{{ $head['title'] }}</h2>
              @if(trim((string) $head['subtitle']) !== '')
                <div class="sec-sub">{{ $head['subtitle'] }}</div>
              @endif
            </div>
          </div>
          <div class="row g8">
            <div class="dots" data-dots></div>
            <button class="rail-btn" data-rail-prev aria-label="قبلی"><svg class="ic ic16"><use href="#i-chevr"/></svg></button>
            <button class="rail-btn" data-rail-next aria-label="بعدی"><svg class="ic ic16"><use href="#i-chevl"/></svg></button>
          </div>
        </div>
        @endif
        <div class="rail pw-3" data-rail>
          <div class="rail-track">
            @foreach($comments as $comment)
              @php
                  $vitRating = (int) round((float) ($comment->rating ?? 0));
                  $vitUser = trim((string) (($comment->user->first_name ?? '') . ' ' . ($comment->user->last_name ?? ''))) ?: 'کاربر اوپا';
                  $vitColor = $vitPalette[$comment->id % count($vitPalette)];
              @endphp
              <div class="testi">
                @if($vitRating > 0)
                  <div class="stars">
                    @for($vitStar = 1; $vitStar <= 5; $vitStar++)
                      <svg class="ic ic14" style="{{ $vitStar <= $vitRating ? 'fill:var(--gold)' : 'color:var(--sub)' }}"><use href="#i-star"/></svg>
                    @endfor
                  </div>
                @endif
                <p class="ttxt">{!! nl2br(e($comment->body)) !!}</p>
                @if($vitShowProduct && $comment->product && trim((string) $comment->product->title) !== '')
                  <div class="fs11 sub fw6">دربارهٔ {{ $comment->product->title }}</div>
                @endif
                <div class="tq">
                  <div class="row g8">
                    <span class="avatar av-32" style="background:{{ $vitColor }}">{{ mb_substr($vitUser, 0, 1) }}</span>
                    <span class="fs12 fw8">{{ $vitUser }}</span>
                  </div>
                  <span class="badge b-soft-green">نظر تأییدشده</span>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
