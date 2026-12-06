{{-- ============================================================
    VITRIN Theme — B-19 دسته‌های مجله (sidebar categories)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-19) — .swidget + .stitle + .fitem/.cnt
    آیکون:    چرخش مجموعهٔ آیکون/رنگ قالب (book red، star gold، news orange،
              layers violet، bulb teal، compass green، home pink) —
              با گزینهٔ show_icons خاموش می‌شود.
    لینک‌ها:  route('front.blog.index', ['cat' => slug])
    گزینه‌ها: count/show_counts/show_icons
    داده:     vitrin_widget_blog_categories($widget) — دسته‌ها با post_count
    ناحیه:    sidebar — بدون wrapper بخش (خودِ .swidget داخل aside)
    ============================================================ --}}
@php
    $vitCats        = vitrin_widget_blog_categories($widget);
    $vitShowCounts  = $widget->option('show_counts', 'yes') === 'yes';
    $vitShowIcons   = $widget->option('show_icons', 'yes') === 'yes';

    /* جفت‌های [آیکون، رنگ] قالب — چرخشی روی دسته‌ها */
    $vitIconMap = [
        ['book', 'red'],
        ['star', 'gold'],
        ['news', 'orange'],
        ['layers', 'violet'],
        ['bulb', 'teal'],
        ['compass', 'green'],
        ['home', 'pink'],
    ];
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitCats->count())
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 red"><use href="#i-grid"/></svg> دسته‌های مجله</div>
      @foreach($vitCats as $vitCat)
        @php $vitIc = $vitIconMap[$loop->index % count($vitIconMap)]; @endphp
        <a class="fitem" href="{{ route('front.blog.index', ['cat' => $vitCat->slug]) }}">
            @if($vitShowIcons)<svg class="ic ic14 {{ $vitIc[1] }}"><use href="#i-{{ $vitIc[0] }}"/></svg> @endif{{ $vitCat->title }}
            @if($vitShowCounts) <span class="cnt">{{ vitrin_fa_num($vitCat->post_count) }}</span> @endif
        </a>
      @endforeach
    </div>
@endif
