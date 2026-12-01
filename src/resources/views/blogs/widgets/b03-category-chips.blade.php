{{-- ============================================================
    VITRIN Theme — B-03 چیپ‌های دسته‌بندی (category chips)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-03) — .blogchips > .chip + .ccnt
    لینک‌ها:  route('front.blog.index') با پارامتر ?cat={slug} —
              چیپ اول «همه مقالات» بدون پارامتر cat.
    فعال:     چیپی که با request('cat') فعلی برابر است (و چیپ «همه»
              وقتی هیچ cat انتخاب نشده) کلاس on می‌گیرد.
    گزینه‌ها: count/show_counts/first_chip_all
    داده:     vitrin_widget_blog_categories($widget) — دسته‌ها با post_count
    ناحیه:    top — بخش تمام‌عرض با wrapper استاندارد sec/wrap
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitCats        = vitrin_widget_blog_categories($widget);
    $vitShowCounts  = $widget->option('show_counts', 'yes') === 'yes';
    $vitFirstAll    = $widget->option('first_chip_all', 'yes') === 'yes';
    $vitActiveCat   = (string) request('cat');
    $vitIndexUrl    = route('front.blog.index');

    /* شمارش «همه مقالات» فقط وقتی نمایش شمارش‌ها روشن است */
    $vitTotal = 0;
    if ($vitShowCounts && $vitFirstAll) {
        $vitTotal = \App\Models\Post::query()->published()->count();
    }
@endphp
@if($vitFirstAll || $vitCats->count())
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="blogchips">
          @if($vitFirstAll)
            <a class="chip @if($vitActiveCat === '') on @endif" href="{{ $vitIndexUrl }}">
                همه مقالات
                @if($vitShowCounts) <span class="ccnt">{{ vitrin_fa_num($vitTotal) }}</span> @endif
            </a>
          @endif
          @foreach($vitCats as $vitCat)
            <a class="chip @if($vitActiveCat === (string) $vitCat->slug) on @endif"
               href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">
                {{ $vitCat->title }}
                @if($vitShowCounts) <span class="ccnt">{{ vitrin_fa_num($vitCat->post_count) }}</span> @endif
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
