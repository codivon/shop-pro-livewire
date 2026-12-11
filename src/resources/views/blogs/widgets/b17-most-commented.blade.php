{{-- ============================================================
    VITRIN Theme — b17-most-commented — ردیف‌های پربحث‌ترین با تعداد نظر
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitMC = vitrin_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
            $vitCols = (int) $widget->option('grid_cols', 2);
            $vitHalf = ceil($vitMC->count() / $vitCols);
        @endphp
        @php
            $vitMCTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitMCShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitMCIcon = (string) (vitrin_copt($widget, 'stitle_icon', '') ?: 'chat');
            $vitMCColor = (string) (vitrin_copt($widget, 'stitle_color', '') ?: 'teal');
        @endphp
        <div class="wfull">
            @if($vitMCShowTitle && $vitMCTitle !== '')
                <div class="stitle"><svg class="ic ic16 {{ $vitMCColor }}"><use href="#i-{{ $vitMCIcon }}"/></svg> {{ $vitMCTitle }}
                    <a class="sec-more fs11" href="{{ route('front.articles.index') }}" style="margin-inline-start:auto">نمایش همه <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                </div>
            @endif
            <div class="grid gc{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="col">
                        @foreach($vitMC->slice($vitC * $vitHalf, $vitHalf) as $vitP)
                            <a class="trendrow" href="{{ vitrin_article_url($vitP) }}">
                                <span class="tnum">{{ vitrin_fa_num($loop->index + 1 + $vitC * $vitHalf) }}</span>
                                <span>
                                    <span class="tt">{{ $vitP->title }}</span>
                                    <span class="tm">
                                        <span class="m"><svg class="ic ic12"><use href="#i-chat"/></svg> {{ vitrin_fa_num($vitP->accepted_comments_count ?? $vitP->acceptedComments()->count()) }} نظر</span>
                                        <span class="m"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</span>
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
