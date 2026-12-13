{{-- ============================================================
    VITRIN Theme — b05-list-rows — لیست عمودی مقالات با تصویر کناری
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitListPosts = vitrin_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 4))]);
            $vitOpt = fn ($k, $d = null) => $widget->option($k, $d);
            $vitCardOpts = [
                'showCat' => false, 'showExcerpt' => $vitOpt('show_excerpt', 'yes') === 'yes',
                'showAuthor' => $vitOpt('show_author', 'yes') === 'yes',
                'showViews' => $vitOpt('show_views', 'yes') === 'yes',
                'showReading' => $vitOpt('show_reading', 'yes') === 'yes',
                'showDate' => $vitOpt('show_date', 'no') === 'yes',
            ];
        @endphp
        {!! vitrin_section_head($widget, 'مقالات ویژه', 'روایت‌های مفصل هفته', 'list', route('front.articles.index'), 'نمایش همه') !!}
        @if($vitListPosts->count())
            <div class="col g14">
                @foreach($vitListPosts as $vitPost)
                    <article class="postrow">
                        <a href="{{ vitrin_article_url($vitPost) }}" class="pimg">
                            <img src="{{ $vitPost->image ? vitrin_img($vitPost->image, 320, 320) : theme_asset('img/blog/guide.jpg') }}" alt="{{ $vitPost->title }}" loading="lazy">
                            @if($vitPost->categories->first())
                                <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">{{ $vitPost->categories->first()->title }}</span>
                            @endif
                        </a>
                        <div class="pbody">
                            <a href="{{ vitrin_article_url($vitPost) }}" class="ptitle">{{ $vitPost->title }}</a>
                            @if($vitCardOpts['showExcerpt'])
                                <p class="fs11 sub clamp2 fw5">{{ vitrin_excerpt($vitPost, 30) }}</p>
                            @endif
                            <div class="row between mt8 wrap-f g10">
                                @php $vitAuthor = $vitPost->author ?? $vitPost->admin; @endphp
                                @if($vitCardOpts['showAuthor'] && $vitAuthor)
                                    <div class="row g8"><span class="avatar av-24" style="background:{{ vitrin_avatar_color($vitPost) }}">{{ mb_substr($vitAuthor->full_name ?? '?', 0, 1) }}</span><span class="fs11 fw8">{{ $vitAuthor->full_name ?? '' }}</span></div>
                                @endif
                                <div class="row g12 fs10 sub fw6">
                                    @if($vitCardOpts['showReading'])<span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num(vitrin_reading_min($vitPost)) }} دقیقه</span>@endif
                                    @if($vitCardOpts['showViews'])<span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_views_fmt((int)($vitPost->view ?? 0)) }}</span>@endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
