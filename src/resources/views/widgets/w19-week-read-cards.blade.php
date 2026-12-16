{{-- ============================================================
    NexusTheme — W-19 کارت‌های خواندنی هفته (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-4 از کارت‌های
              nx-post-card قالب NEXSU (پارشیال مشترک blog-card).
    گزینه‌ها:  head + post_block (source=mostviewed/post_type/count/
              post_categories) + show_excerpt/show_author/show_views/show_reading
    داده:     nexus_widget_posts($widget)
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $posts = nexus_widget_posts($widget);
    $head  = nexus_head_data($widget, 'خواندنی‌های این هفته', 'پرخواننده‌ترین مطالب هفت روز گذشته', 'file');

    $vitCardOpts = [
        'showCat'     => true,
        'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
        'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
        'showViews'   => $widget->option('show_views', 'yes') === 'yes',
        'showReading' => $widget->option('show_reading', 'yes') === 'yes',
    ];
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
              <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
              </div>
            </div>
            @if($head['link'] !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-4">
          @foreach($posts as $post)
            @include('front::partials.blog-card', ['post' => $post] + $vitCardOpts)
          @endforeach
        </div>
      </div>
    </section>
@endif
