{{-- ============================================================
    VITRIN Theme — B-05 فهرست ردیفی مقالات (List Rows)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — col g14 > postrow (pimg + pbody)
    داده:    vitrin_widget_posts($widget)
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, row_layout,
    image_ratio, show_excerpt, show_author, show_date,
    show_comments, show_cat_badge, show_rank, show_views,
    excerpt_length, title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget);
    $vitLayout = $widget->option('row_layout', 'horizontal');
    $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowViews = $widget->option('show_views', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitShowExcerpt = $widget->option('show_excerpt', 'yes') === 'yes';
    $vitShowDate = $widget->option('show_date', 'yes') === 'yes';
    $vitShowRank = $widget->option('show_rank', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'مقالات ویژه', 'روایت مفصل مطالب داغ هفته', 'list') !!}
    <div class="col g14">
        @foreach($vitPosts as $vitPost)
            @php
                $vitCat = $vitPost->category->title ?? $vitPost->categories->first()->title ?? null;
                $vitAu = $vitPost->author ?? $vitPost->admin;
                $vitAuName = $vitAu->full_name ?? $vitAu->name ?? null;
                $vitImg = $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/laptop.jpg');
                $vitReadMin = max(1, ceil(str_word_count(strip_tags($vitPost->content ?? '')) / 200));
                $vitViews = $vitPost->view ?? 0;
                $vitViewTxt = $vitViews >= 1000 ? rtrim(rtrim(number_format($vitViews / 1000, 1), '0'), '.') . 'k' : $vitViews;
            @endphp
            <article class="postrow">
                <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="pimg">
                    <img src="{{ $vitImg }}" alt="{{ $vitPost->title }}" loading="lazy">
                    @if($vitShowCat && $vitCat) <span class="badge" style="position:absolute;top:12px;inset-inline-end:12px;background:var(--violet)">{{ $vitCat }}</span> @endif
                </a>
                <div class="pbody">
                    <a href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}" class="ptitle">{{ $vitPost->title }}</a>
                    @if($vitShowExcerpt)
                        <p class="fs11 sub clamp2 fw5">{{ trim(strip_tags($vitPost->description ?? $vitPost->short_description ?? '')) }}</p>
                    @endif
                    <div class="row between mt8 wrap-f g10">
                        <div class="row g8">
                            @if($vitShowAuthor && $vitAuName)
                                <span class="avatar av-24" style="background:{{ $vitPalette[($vitPost->id ?? 0) % 8] }}">{{ mb_substr($vitAuName, 0, 1) }}</span>
                                <span class="fs11 fw8">{{ $vitAuName }}</span>
                            @endif
                        </div>
                        <div class="row g12 fs10 sub fw6">
                            @if($vitShowReading) <span class="row g4"><svg class="ic ic12"><use href="#i-clock"/></svg> {{ vitrin_fa_num($vitReadMin) }} دقیقه</span> @endif
                            @if($vitShowViews) <span class="row g4"><svg class="ic ic12"><use href="#i-eye"/></svg> {{ vitrin_fa_num(str_replace('.', '٫', $vitViewTxt)) }}</span> @endif
                            @if($vitShowDate) <span class="row g4"><svg class="ic ic12"><use href="#i-calendar"/></svg> {{ jdate($vitPost->created_at)->format('d F') }}</span> @endif
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endif
