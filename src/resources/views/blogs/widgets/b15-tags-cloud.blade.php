{{-- ============================================================
    VITRIN Theme — B-15 برچسب‌های داغ (sidebar tags cloud)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-15) — .swidget + .tagcloud/.tg
              (دو تگ اول با کلاس big مثل قالب)
    لینک‌ها:  route('front.articles.index', ['tag' => slug]) — آرشیو مقالات
              از پارامتر tag پشتیبانی می‌کند (ArticleController).
    گزینه‌ها: count/show_counts (اگر روشن باشد، تعداد مقالات در title لینک)
    داده:     vitrin_widget_tags($widget) — تگ‌ها با posts_count
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitTags       = vitrin_widget_tags($widget);
    $vitShowCounts = $widget->option('show_counts', 'no') === 'yes';
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitTags->count())
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 violet"><use href="#i-tag"/></svg> برچسب‌های داغ</div>
      <div class="tagcloud">
        @foreach($vitTags as $vitTag)
          <a class="tg @if($loop->index < 2) big @endif"
             href="{{ route('front.articles.index', ['tag' => $vitTag->slug]) }}"
             @if($vitShowCounts) title="{{ vitrin_fa_num($vitTag->posts_count) }} مقاله" @endif>{{ $vitTag->name }}</a>
        @endforeach
      </div>
    </div>
@endif
