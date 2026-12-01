{{-- ویجت مقالات مجله (W-15 قالب ویترین — POSTCARD) --}}
@php
    $variables = get_widget($widget);
    $posts = $variables['posts'];
    $widget_title   = $widget->option('title', 'مجله');
    $widget_link    = $widget->option('link') ?: route('front.blog.index');
    $widget_link_title = $widget->option('link_title', 'مشاهده همه');
@endphp
@if(count($posts))
    <section class="sec reveal">
      <div class="wrap">
        <div class="sec-head">
          <div class="row g10">
            <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-news"/></svg></span>
            <div><h2 class="sec-title">{{ $widget_title }}</h2></div>
          </div>
          <a class="sec-more" href="{{ $widget_link }}">{{ $widget_link_title }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
        </div>
        <div class="grid gc4">
          @foreach($posts->take(8) as $post)
            <article class="postcard">
              <a href="{{ route('front.articles.show', $post->slug) }}" class="pimg">
                <img loading="lazy" decoding="async" src="{{ $post->image ? asset($post->image) : asset('/no-image-product.svg') }}" alt="{{ $post->title }}">
                @if($post->category)
                  <span class="pcat">{{ $post->category->title }}</span>
                @endif
              </a>
              <div class="pbody">
                <a href="{{ route('front.articles.show', $post->slug) }}" class="ptitle">{{ $post->title }}</a>
                @if(trim((string) $post->description) !== '')
                  <p class="pdesc">{{ \Illuminate\Support\Str::limit(strip_tags($post->description), 110) }}</p>
                @endif
                <div class="pfoot">
                  <div class="pauthor"><span class="avatar av-24" style="background:var(--red)">{{ mb_substr(trim($post->author ?? 'و'), 0, 1) }}</span><span class="n">{{ $post->author ?? 'تحریریه' }}</span></div>
                  <div class="pmeta"><span class="m"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(number_format($post->view ?? 0)) }}</span><span class="m"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($post->created_at)->format('%d %B %Y') }}</span></div>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      </div>
    </section>
@endif
