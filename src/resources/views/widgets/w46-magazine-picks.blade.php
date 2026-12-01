{{-- ============================================================
    VITRIN Theme — W-46 مطالب منتخب مجله
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-46) — sec-head + .b2grid: مطلب شاخص
              (postrow postcard) در ستون راست + دو کارت postcard در ستون چپ.
    داده:     vitrin_widget_posts($widget) — منبع پیش‌فرض editor_pick.
              مطلب اول → شاخص؛ مطلب ۲ و ۳ → کارت‌های جانبی.
              نشان دسته از نخستین دستهٔ مقاله؛ نویسنده از رابطهٔ admin.
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $posts = vitrin_widget_posts($widget);

    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitShowAuthor  = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews   = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';

    $vitStyle = $widget->option('style', 'postcard') === 'editorial' ? 'editorial' : 'postcard';
    $vitFeatured = $posts->first();
    $vitSide     = $posts->skip(1)->take(2)->values();
@endphp
@if($vitFeatured)
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        {!! vitrin_section_head($widget, 'داغ‌ترین مطالب مجله', 'پرخواننده‌ترین‌های هفته گذشته', 'flame') !!}
        <div class="b2grid" style="align-items:start">
          @php
              $vitFeatCat = $vitFeatured->categories->first()->title ?? '';
              $vitAuthor  = $vitFeatured->admin->full_name ?? 'ناشناس';
          @endphp
          <article class="postrow {{ $vitStyle === 'editorial' ? '' : 'postcard' }}">
            <a href="{{ vitrin_article_url($vitFeatured) }}" class="pimg" style="width:340px;min-height:260px">
              <img src="{{ $vitFeatured->image ? asset($vitFeatured->image) : asset('/no-image-product.svg') }}"
                   loading="lazy" decoding="async" alt="{{ $vitFeatured->title }}">
            </a>
            <div class="pbody">
              @if(trim($vitFeatCat) !== '')
                <span class="badge b-soft-red" style="width:fit-content">{{ $vitFeatCat }}</span>
              @endif
              <a href="{{ vitrin_article_url($vitFeatured) }}" class="ptitle">{{ $vitFeatured->title }}</a>
              @if($vitShowExcerpt)
                @php $vitDesc = vitrin_excerpt($vitFeatured, 28); @endphp
                @if($vitDesc !== '')
                  <p class="pdesc fs11 sub" style="line-height:2.2">{{ $vitDesc }}</p>
                @endif
              @endif
              @if($vitShowAuthor || $vitShowReading || $vitShowViews)
                <div class="pfoot">
                  @if($vitShowAuthor)
                    <div class="pauthor">
                      <span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitFeatured) }}">{{ mb_substr($vitAuthor, 0, 1) }}</span>
                      <span class="n">{{ $vitAuthor }}</span>
                    </div>
                  @endif
                  @if($vitShowReading || $vitShowViews)
                    <div class="pmeta">
                      @if($vitShowReading)
                        <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitFeatured)) }} دقیقه</span>
                      @endif
                      @if($vitShowViews)
                        <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($vitFeatured->view ?? 0) }}</span>
                      @endif
                    </div>
                  @endif
                </div>
              @endif
            </div>
          </article>
          @if(count($vitSide))
            <div class="col g14">
              @foreach($vitSide as $post)
                @php $vitCat = $post->categories->first()->title ?? ''; @endphp
                <article class="{{ $vitStyle === 'editorial' ? 'postrow' : 'postcard' }}">
                  <a href="{{ vitrin_article_url($post) }}" class="pimg" style="{{ $vitStyle === 'editorial' ? 'width:190px' : 'height:120px' }}">
                    <img src="{{ $post->image ? asset($post->image) : asset('/no-image-product.svg') }}"
                         loading="lazy" decoding="async" alt="{{ $post->title }}">
                    @if(trim($vitCat) !== '' && $vitStyle !== 'editorial')
                      <span class="pcat">{{ $vitCat }}</span>
                    @endif
                  </a>
                  <div class="pbody">
                    <a href="{{ vitrin_article_url($post) }}" class="ptitle{{ $vitStyle === 'editorial' ? '' : ' clamp2' }}" style="height:auto">{{ $post->title }}</a>
                    @if($vitShowViews || $vitShowReading)
                      <div class="pmeta">
                        @if($vitShowViews)
                          <span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt($post->view ?? 0) }}</span>
                        @endif
                        @if($vitShowReading)
                          <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($post)) }} دقیقه</span>
                        @endif
                      </div>
                    @endif
                  </div>
                </article>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </section>
@endif
