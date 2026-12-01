{{-- ویجت نوار دسته‌بندی دایره‌ای (W-02 قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $categories = $variables['categories'];
    $widget_link = $widget->option('link') ?: route('front.products.index');
    $softs = ['soft-red', 'soft-violet', 'soft-green', 'soft-orange', 'soft-pink', 'soft-teal', 'soft-gold', 'soft-ink'];
@endphp
@if(count($categories))
    <section class="sec reveal">
      <div class="wrap">
        @if($widget->option('title'))
          <div class="sec-head">
            <div class="row g10">
              <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-grid"/></svg></span>
              <div><h2 class="sec-title">{{ $widget->option('title') }}</h2></div>
            </div>
            <a class="sec-more" href="{{ $widget_link }}">همه دسته‌ها <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
          </div>
        @endif
        <div class="rail pw-6" data-rail data-rail-scope>
          <div class="rail-track">
            @foreach($categories as $category)
              <a class="catcircle" href="{{ $category->link }}">
                <span class="cimg {{ $softs[$loop->index % count($softs)] }}">
                  @if($category->image)
                    <img src="{{ asset($category->image) }}" alt="{{ $category->title }}" loading="lazy" style="width:100%;height:100%;object-fit:contain">
                  @else
                    <svg class="ic ic20"><use href="#i-{{ vitrin_cat_icon($category->icon ?? '') }}"/></svg>
                  @endif
                </span>
                <span class="clabel">{{ $category->title }}</span>
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
