{{-- ============================================================
    NexusTheme — W-46 مطالب منتخب مجله (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + چیدمان دونیمهٔ nx-wmag:
              مطلب شاخص (کارت nx-post-card با خلاصه) در ستون راست +
              دو کارت مقاله nx-post-card (partial مشترک) در ستون چپ.
    داده:     nexus_widget_posts($widget) — منبع پیش‌فرض editor_pick.
              مطلب اول → شاخص؛ مطلب ۲ و ۳ → کارت‌های جانبی.
              نشان دسته از نخستین دستهٔ مقاله؛ نویسنده از رابطهٔ admin.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $posts = nexus_widget_posts($widget);
    $head = nexus_head_data($widget, 'داغ‌ترین مطالب مجله', 'پرخواننده‌ترین‌های هفته گذشته', 'flame');

    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitShowAuthor  = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';

    $vitStyle = $widget->option('style', 'postcard') === 'editorial' ? 'editorial' : 'postcard';
    $vitFeatured = $posts->first();
    $vitSide     = $posts->skip(1)->take(2)->values();
@endphp
@if($vitFeatured)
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
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wmag" data-reveal>
          @php
              $vitFeatCat = $vitFeatured->categories->first()->title ?? '';
              $vitAuthor  = $vitFeatured->admin->full_name ?? 'ناشناس';
          @endphp
          <article class="nx-post-card">
            <div class="nx-post-media">
              <a href="{{ nexus_article_url($vitFeatured) }}" aria-label="{{ $vitFeatured->title }}">
                <img src="{{ $vitFeatured->image ? asset($vitFeatured->image) : asset('/no-image-product.svg') }}"
                     loading="lazy" decoding="async" alt="{{ $vitFeatured->title }}">
              </a>
              @if(trim($vitFeatCat) !== '')
                <span class="nx-badge nx-badge--magenta nx-wmedia-badge">{{ $vitFeatCat }}</span>
              @endif
            </div>
            <div class="nx-post-body">
              <h3><a href="{{ nexus_article_url($vitFeatured) }}">{{ $vitFeatured->title }}</a></h3>
              @if($vitShowExcerpt)
                @php $vitDesc = nexus_excerpt($vitFeatured, 28); @endphp
                @if($vitDesc !== '')
                  <p style="line-height:2.2">{{ $vitDesc }}</p>
                @endif
              @endif
              <div class="nx-post-meta">
                @if($vitShowAuthor)
                  <span>
                    <span class="nx-wav nx-wav--sm {{ 'nx-wav--' . ((intval($vitFeatured->id ?? 0) % 5) + 1) }}" style="width:20px;height:20px;border-radius:6px;font-size:10px">{{ mb_substr($vitAuthor, 0, 1) }}</span>
                    {{ $vitAuthor }}
                  </span>
                @endif
                @if($vitShowReading)
                  <span><svg width="13" height="13"><use href="#i-clock"/></svg> {{ nexus_fa_num(nexus_reading_min($vitFeatured)) }} دقیقه</span>
                @endif
                @if($vitShowViews)
                  <span><svg width="13" height="13"><use href="#i-eye"/></svg> {{ nexus_views_fmt($vitFeatured->view ?? 0) }}</span>
                @endif
              </div>
            </div>
          </article>
          @if(count($vitSide))
            <div style="display:flex;flex-direction:column;gap:14px">
              @foreach($vitSide as $post)
                @include('front::partials.blog-card', [
                    'post'        => $post,
                    'showCat'     => $vitStyle === 'postcard',
                    'showAuthor'  => false,
                    'showViews'   => $vitShowViews,
                    'showReading' => $vitShowReading,
                ])
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
