{{-- ============================================================
    NexusTheme — W-70 مقایسه‌ها و نقدها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  nx-section/nx-container + سربرگ nx-wsec-head + گرید
              nx-wgrid nx-wgrid-3 از کارت‌های مقاله (partial مشترک
              front::partials.blog-card با زبان nx-post-card).
              لینک «همهٔ مقایسه‌ها» فقط وقتی گزینهٔ title_link پر باشد
              (قرارداد nexus_head_data).
    کارت:     partial مشترک front::partials.blog-card (showCat/showAuthor/
              showViews/showReading/showExcerpt با گزینه‌های ابزارک).
    داده:     nexus_widget_posts($widget) — source/post_type/count/
              post_categories از گزینه‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $posts = nexus_widget_posts($widget);

    /* نگاشت نام آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['leaf'=>'package','shirt'=>'tag','timer'=>'clock','coins'=>'wallet','book'=>'news','sliders'=>'compare','compass'=>'map','layers'=>'compare','crown'=>'trophy','users'=>'user','smartphone'=>'phone'];
    $vitIco = fn (string $i, string $fb = '') => ($i !== '' ? ($vitIconMap[$i] ?? $i) : $fb);

    $head = nexus_head_data($widget, 'مقایسه‌ها و نقدها', 'قبل از انتخاب، دو راستی را با هم بسنجید', 'compare');
@endphp
@if(count($posts))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head">
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $vitIco($head['icon'], 'compare') }}"/></svg>
              <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-3">
          @foreach($posts as $post)
            @include('front::partials.blog-card', [
                'post'        => $post,
                'showCat'     => true,
                'showAuthor'  => $widget->option('show_author', 'yes') === 'yes',
                'showViews'   => $widget->option('show_views', 'yes') === 'yes',
                'showReading' => $widget->option('show_reading', 'yes') === 'yes',
                'showExcerpt' => $widget->option('show_excerpt', 'yes') === 'yes',
            ])
          @endforeach
        </div>
      </div>
    </section>
@endif
