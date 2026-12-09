{{-- ============================================================
    VITRIN Theme — B-06 انتخاب سردبیر (جعبه تیره)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > grad-dark r24 p24 > badge + grid gc3
    داده: مقالات «انتخاب سردبیر» (is_editor_pick)
    گزینه‌ها: badge_text, archive_link, archive_text, count, grid_cols,
              show_author, show_reading, bg_style, mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitBadge = trim($widget->option('badge_text', '')) ?: 'انتخاب سردبیر';
    $vitLink  = trim($widget->option('archive_link', ''));
    $vitLinkText = trim($widget->option('archive_text', '')) ?: 'آرشیو انتخاب‌ها';
    $vitCount = max(2, (int) $widget->option('count', 3));
    $vitCols  = max(2, (int) $widget->option('grid_cols', 3));
    $vitShowAuthor = $widget->option('show_author', 'yes') === 'yes';
    $vitShowReading = $widget->option('show_reading', 'yes') === 'yes';
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    $vitPosts = \App\Models\Post::query()
        ->with(['admin', 'categories'])
        ->published()
        ->editorPick()
        ->latest()
        ->take($vitCount)
        ->get();
@endphp
@if($vitPosts->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="grad-dark r24 p24">
            <div class="row between mb16 wrap-f g10">
                <span class="badge b-gold"><svg class="ic ic12"><use href="#i-crown"/></svg> {{ $vitBadge }}</span>
                @if($vitLink) <a class="sec-more" href="{{ $vitLink }}" style="color:#fff">{{ $vitLinkText }}</a> @endif
            </div>
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitPosts as $vitPost)
                    <a class="col g10" href="{{ route('front.articles.show', ['slug' => $vitPost->slug]) }}">
                        <img class="r14" style="height:120px;width:100%;object-fit:cover" loading="lazy" decoding="async"
                             src="{{ $vitPost->image ? asset($vitPost->image) : theme_asset('img/blog/news.jpg') }}" alt="{{ $vitPost->title }}">
                        <div class="fs13 fw8 white clamp2">{{ $vitPost->title }}</div>
                        <div class="fs10" style="color:rgba(255,255,255,.5)">
                            @if($vitShowAuthor && $vitPost->admin) {{ trim(($vitPost->admin->first_name ?? '').' '.($vitPost->admin->last_name ?? '')) }} · @endif
                            @if($vitShowReading) {{ vitrin_fa_num(max(1, ceil(str_word_count(strip_tags((string) ($vitPost->content ?? ''))) / 200))) }} دقیقه
                            @else {{ jdate($vitPost->created_at)->format('d F Y') }}
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
