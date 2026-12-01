{{-- ============================================================
    VITRIN Theme — B-05 مقالات ویژه (list rows)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-05) — sec-head + col g14 از
              .postrow (تصویر + بدنهٔ عنوان/خلاصه/نویسنده و متا)
              نشان دسته فقط روی ردیف اول با پس‌زمینهٔ violet — مطابق قالب.
    صفحه‌بندی: اگر گزینهٔ paginated=yes باشد از vitrin_widget_posts_paginated
              (با per_page و احترام به ?cat/?sort) + partial صفحه‌بندی استفاده
              می‌شود؛ وگرنه فهرست سادهٔ source/count.
    گزینه‌ها: source/post_type/count + toggles + post_categories +
              paginated/per_page/show_cat_badge
    داده:     vitrin_widget_posts / vitrin_widget_posts_paginated
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitPaginated    = $widget->option('paginated', 'no') === 'yes';
    $vitPerPage      = max(1, (int) $widget->option('per_page', 5) ?: 5);
    $vitShowCatBadge = $widget->option('show_cat_badge', 'yes') === 'yes';

    if ($vitPaginated) {
        $vitPosts = vitrin_widget_posts_paginated($widget, $vitPerPage);
        $vitRows  = $vitPosts;
    } else {
        $vitRows = vitrin_widget_posts($widget);
    }

    /* toggles نمایشی مشترک */
    $vitShowDesc    = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitShowAuthor  = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';

    $vitHasRows = $vitPaginated ? $vitRows->count() > 0 : count($vitRows) > 0;
@endphp
@if($vitHasRows)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'مقالات ویژه', 'روایت مفصل مطالب داغ هفته', 'list') !!}
      <div class="col g14">
        @foreach($vitRows as $vitP)
          @php $vitDesc = trim((string) ($vitP->description ?? $vitP->short_description ?? $vitP->summary ?? '')); @endphp
          <article class="postrow">
            <a href="{{ vitrin_article_url($vitP) }}" class="pimg">
              <img src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/laptop.jpg') }}"
                   alt="{{ $vitP->title }}" loading="lazy" decoding="async">
              @if($vitShowCatBadge && $loop->first && ($vitP->categories->first()->title ?? null))
                <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">{{ $vitP->categories->first()->title }}</span>
              @endif
            </a>
            <div class="pbody">
              <a href="{{ vitrin_article_url($vitP) }}" class="ptitle">{{ $vitP->title }}</a>
              @if($vitShowDesc && $vitDesc !== '')
                <p class="fs11 sub clamp2 fw5">{{ $vitDesc }}</p>
              @endif
              <div class="row between mt8 wrap-f g10">
                @if($vitShowAuthor && ($vitP->admin->fullname ?? '') !== '')
                  <div class="row g8"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitP) }}">{{ mb_substr($vitP->admin->fullname, 0, 1) }}</span><span class="fs11 fw8">{{ $vitP->admin->fullname }}</span></div>
                @endif
                <div class="row g12 fs10 sub fw6">
                  @if($vitShowReading)<span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</span> @endif
                  @if($vitShowViews)<span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitP->view) }}</span> @endif
                </div>
              </div>
            </div>
          </article>
        @endforeach
      </div>
      @if($vitPaginated)
        @include('front::partials.vitrin-pagination', ['paginator' => $vitRows])
      @endif
    </div>
@endif
