{{-- ============================================================
    VITRIN Theme — B-11 نقدهای امتیازدار (scored reviews)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-11) — sec-head + grid gc3 از
              .scorecard (نشان امتیاز .score + کارت postcard داخلش)
    امتیاز:   از متای مقاله (گزینهٔ score_key، پیش‌فرض score) خوانده
              می‌شود؛ اگر خالی بود نشان امتیاز رندر نمی‌شود.
    کارت:     partial مشترک front::partials.blog-card (با toggles ابزارک)
    گزینه‌ها: source (فالبک mostviewed)/post_type/count + toggles +
              post_categories + show_score/score_key
    داده:     vitrin_widget_posts($widget)
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPosts = vitrin_widget_posts($widget);

    $vitShowScore = $widget->option('show_score', 'yes') === 'yes';
    $vitScoreKey  = trim((string) ($widget->option('score_key', 'score') ?: 'score'));

    /* toggles کارت مشترک */
    $vitCardArgs = [
        'post'        => null,
        'showCat'     => true,
        'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
        'showViews'   => $widget->option('show_views', 'yes') === 'yes',
        'showReading' => $widget->option('show_reading', 'yes') === 'yes',
        'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
    ];
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'نقد و بررسی‌های امتیازدار', 'تست عملی با امتیاز نهایی تیم تحریریه', 'star') !!}
      <div class="grid gc3">
        @foreach($vitPosts as $vitP)
          @php
              /* امتیاز از متای مقاله (JSON cast) */
              $vitScore = '';
              if ($vitShowScore) {
                  $vitMeta = $vitP->meta;
                  if (is_string($vitMeta)) {
                      $vitMeta = json_decode($vitMeta, true);
                  }
                  $vitScore = trim((string) (is_array($vitMeta) ? ($vitMeta[$vitScoreKey] ?? '') : ''));
              }
          @endphp
          <div class="scorecard">
            @if($vitScore !== '')
              <span class="score"><svg class="ic ic14"><use href="#i-star"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', $vitScore)) }}</span>
            @endif
            @include('front::partials.blog-card', ['post' => $vitP,
                'showCat'     => $vitCardArgs['showCat'],
                'showAuthor'  => $vitCardArgs['showAuthor'],
                'showViews'   => $vitCardArgs['showViews'],
                'showReading' => $vitCardArgs['showReading'],
                'showExcerpt' => $vitCardArgs['showExcerpt'],
            ])
          </div>
        @endforeach
      </div>
    </div>
@endif
