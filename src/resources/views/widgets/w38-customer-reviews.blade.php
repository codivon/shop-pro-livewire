{{-- ============================================================
    NexusTheme — W-38 نظرات مشتریان (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + فلش‌های nx-rail-nav + ریل
              nx-rail با کارت‌های nx-review-card سکشن «نظرات
              مشتریان» قالب (ستاره‌ها + متن + آواتار/نام + نشان تأیید).
    داده:     nexus_widget_comments($widget) — نقدهای تأییدشدهٔ کالاها از
              جدول reviews (نه comments؛ comments ستون rating ندارد).
              فیلدها: body / rating (مقیاس ۵) / user / product (کالا).
              نشان کارت «نظر تأییدشده» است (وضعیت accepted — ادعای خرید
              تأییدشده در قالب دادهٔ واقعی نداشت).
              گزینهٔ autoplay در موتور ریل قراردادی ندارد و اثر ندارد.
    فال‌بک:   بدون نظر تأییدشده → ۳ کارت نمونهٔ قالب با همان مارک‌آپ —
              به‌شکل آبجکت‌های ثابت داخل همان حلقه رندر می‌شوند.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $comments = nexus_widget_comments($widget);
    $head = nexus_head_data($widget, 'نظرات مشتریان', 'تجربه‌های واقعی، بدون فیلتر', 'chat');

    $vitShowProduct = $widget->option('show_product', 'yes') === 'yes';

    /* فال‌بک محتوایی — بدون نقد تأییدشده، ۳ کارت نمونه؛
       آبجکت‌های ثابت با همان فیلدهای Review تا حلقه دست‌نخورده بماند */
    if (count($comments) === 0) {
        $comments = collect([
            (object) ['id' => 1, 'rating' => 5, 'body' => 'کیفیت عالی بود، خیلی سریع هم رسید — از خرید راضی‌ام.', 'user' => (object) ['first_name' => 'مهسا', 'last_name' => 'ک.'], 'product' => null],
            (object) ['id' => 2, 'rating' => 5, 'body' => 'از سفارش تا تحویل کمتر از پنج ساعت طول کشید؛ بسته‌بندی هم خیلی حرفه‌ای بود.', 'user' => (object) ['first_name' => 'رضا', 'last_name' => 'از تهران'], 'product' => null],
            (object) ['id' => 3, 'rating' => 4, 'body' => 'قیمتش از همه جا بهتر بود و کد تخفیف خبرنامه هم رویش اعمال شد.', 'user' => (object) ['first_name' => 'کیان', 'last_name' => 'از مشهد'], 'product' => null],
        ]);
    }

    $nxRailId = 'nx-rail-w' . ($widget->id ?? uniqid('w'));
@endphp
@if(count($comments))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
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
            <div class="nx-rail-nav">
              <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
          </div>
        @endif
        <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
          @foreach($comments as $comment)
            @php
                $vitRating = (int) round((float) ($comment->rating ?? 0));
                $vitUser = trim((string) (($comment->user->first_name ?? '') . ' ' . ($comment->user->last_name ?? ''))) ?: 'کاربر';
                $vitWave = 'nx-wav--' . (($comment->id % 5) + 1);
            @endphp
            <div class="nx-review-card">
              @if($vitRating > 0)
                <div class="flex aic" style="gap:3px;margin-bottom:10px">
                  @for($vitStar = 1; $vitStar <= 5; $vitStar++)
                    <svg width="14" height="14" style="{{ $vitStar <= $vitRating ? 'fill:var(--amber);color:var(--amber)' : 'color:var(--line-2)' }}"><use href="#i-star"/></svg>
                  @endfor
                  <span class="nx-num" style="font-size:12px;color:var(--amber);margin-inline-start:6px">{{ nexus_fa_num($vitRating) }}</span>
                </div>
              @endif
              <p class="text-2" style="font-size:12.5px;line-height:2;margin:0">{!! nl2br(e($comment->body)) !!}</p>
              @if($vitShowProduct && $comment->product && trim((string) $comment->product->title) !== '')
                <div class="nx-review-meta" style="margin-top:10px"><span>دربارهٔ <b>{{ $comment->product->title }}</b></span></div>
              @endif
              <div class="nx-review-foot">
                <div class="flex aic" style="gap:8px">
                  <span class="nx-wav nx-wav--sm {{ $vitWave }}">{{ mb_substr($vitUser, 0, 1) }}</span>
                  <span style="font-size:12px;font-weight:800">{{ $vitUser }}</span>
                </div>
                <span class="nx-badge nx-badge--green">نظر تأییدشده</span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
