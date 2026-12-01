{{-- ============================================================
    VITRIN Theme — B-36 مقالات دستهٔ خاص (articles by category)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-36) — sec-head با لینک «همه مقالات
              دسته» + گرید کارت‌های مقاله
    دسته:     گزینهٔ post_categories دسته را انتخاب می‌کند؛ اگر خالی بود
              پرخواننده‌ترین دستهٔ مجله (فالبک). سربرگ به‌صورت دستی ساخته
              می‌شود تا رنگ شاخص دسته (accent) روی sec-ico و لینک دسته
              در sec-more (همان لینک ?cat) اعمال شود.
    چیدمان:   گزینهٔ layout — grid (postcard) / rows (postrow) /
              list (فهرست تیتری fitem)
    کارت:     partial مشترک front::partials.blog-card (با toggles ابزارک)
    گزینه‌ها: source (فالبک category)/post_type/count + toggles +
              post_categories + layout/accent
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    /* دستهٔ هدف: انتخاب پنل یا فالبک پرخواننده‌ترین دستهٔ مجله */
    $vitCatIds = vitrin_widget_category_ids($widget, 'post_categories');
    if (! empty($vitCatIds)) {
        $vitCat = \App\Models\Category::query()->whereIn('id', $vitCatIds)->first();
    } else {
        $vitCat = vitrin_widget_blog_categories($widget, 1)->first();
    }

    /* مقالات دسته — منبع category با احترام به انتخاب پنل */
    $vitPosts = vitrin_widget_posts($widget, ['source' => 'category']);

    $vitLayout = (string) ($widget->option('layout', 'grid') ?: 'grid');
    $vitAccent = trim((string) $widget->option('accent', '#e62e4d')) ?: '#e62e4d';

    /* toggles کارت مشترک */
    $vitCardArgs = [
        'showCat'     => true,
        'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
        'showViews'   => $widget->option('show_views', 'yes') === 'yes',
        'showReading' => $widget->option('show_reading', 'yes') === 'yes',
        'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
    ];
@endphp
@if($vitPosts->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      @if($widget->option('show_title', 'yes') === 'yes')
        <div class="sec-head">
          <div class="row g10">
            <span class="sec-ico" style="background:{{ $vitAccent }}1a;color:{{ $vitAccent }}"><svg class="ic ic18"><use href="#i-home"/></svg></span>
            <div>
              <h2 class="sec-title">{{ $vitCat->title ?? 'مقالات دستهٔ خاص' }}</h2>
              <div class="sec-sub">مقالات منتشرشدهٔ این دسته</div>
            </div>
          </div>
          @if($vitCat)
            <a class="sec-more" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">همه مقالات دسته <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          @endif
        </div>
      @endif

      @if($vitLayout === 'rows')
        <div class="col g14">
          @foreach($vitPosts as $vitP)
            @php $vitDesc = trim((string) ($vitP->description ?? $vitP->short_description ?? $vitP->summary ?? '')); @endphp
            <article class="postrow">
              <a href="{{ vitrin_article_url($vitP) }}" class="pimg">
                <img src="{{ $vitP->image ? asset($vitP->image) : theme_asset('img/blog/home.jpg') }}"
                     alt="{{ $vitP->title }}" loading="lazy" decoding="async">
              </a>
              <div class="pbody">
                <a href="{{ vitrin_article_url($vitP) }}" class="ptitle">{{ $vitP->title }}</a>
                @if($vitCardArgs['showExcerpt'] && $vitDesc !== '')
                  <p class="fs11 sub clamp2 fw5">{{ $vitDesc }}</p>
                @endif
                <div class="row between mt8 wrap-f g10">
                  @if($vitCardArgs['showAuthor'] && ($vitP->admin->fullname ?? '') !== '')
                    <div class="row g8"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitP) }}">{{ mb_substr($vitP->admin->fullname, 0, 1) }}</span><span class="fs11 fw8">{{ $vitP->admin->fullname }}</span></div>
                  @endif
                  @if($vitCardArgs['showViews'])
                    <div class="row g12 fs10 sub fw6"><span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitP->view) }}</span></div>
                  @endif
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @elseif($vitLayout === 'list')
        <div class="card p20">
          @foreach($vitPosts as $vitP)
            <a class="fitem" href="{{ vitrin_article_url($vitP) }}">
              <svg class="ic ic12" style="color:{{ $vitAccent }}"><use href="#i-chevl"/></svg> {{ $vitP->title }}
            </a>
          @endforeach
        </div>
      @else
        <div class="grid gc3">
          @foreach($vitPosts as $vitP)
            @include('front::partials.blog-card', ['post' => $vitP,
                'showCat'     => $vitCardArgs['showCat'],
                'showAuthor'  => $vitCardArgs['showAuthor'],
                'showViews'   => $vitCardArgs['showViews'],
                'showReading' => $vitCardArgs['showReading'],
                'showExcerpt' => $vitCardArgs['showExcerpt'],
            ])
          @endforeach
        </div>
      @endif
    </div>
@endif
