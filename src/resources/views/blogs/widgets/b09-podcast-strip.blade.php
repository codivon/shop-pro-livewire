{{-- ============================================================
    VITRIN Theme — b09-podcast-strip — ردیف‌های پادکست با دکمه پخش
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitPods = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 2))]);
        @endphp
        {!! vitrin_section_head($widget, 'پادکست', 'شنیدن‌های هر هفته', 'headphones', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitPods->count())
            <div class="grid gc2">
                @foreach($vitPods as $vitP)
                    <div class="podcastrow">
                        <span class="pico {{ $loop->iteration % 2 ? 'grad-violet' : 'grad-orange' }}">
                            <svg class="ic ic20"><use href="#i-{{ $loop->iteration % 2 ? 'headphones' : 'mic' }}"/></svg>
                        </span>
                        <div>
                            <div class="pt">{{ $vitP->title }}</div>
                            <div class="pm">قسمت {{ vitrin_fa_num($loop->iteration) }} · {{ vitrin_fa_num(vitrin_reading_min($vitP)) }} دقیقه</div>
                        </div>
                        <a href="{{ vitrin_article_url($vitP) }}" class="pplay" aria-label="پخش"><svg class="ic ic18"><use href="#i-play"/></svg></a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
