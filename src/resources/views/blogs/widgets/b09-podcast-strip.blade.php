{{-- ============================================================
    VITRIN Theme — B-09 نوار پادکست (Podcast Strip)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — podcastrow (pico + pt + pm + pplay)
    داده:    vitrin_widget_posts($widget) با post_type=podcast
    آپشن‌ها: title, subtitle, show_title, bg_style, container, mt, mb,
    source, post_type, count, post_categories, strip_layout,
    show_excerpt, show_author, show_date, show_duration, show_views,
    title_link, title_link_text
    ============================================================ --}}
@php
    $vitPosts = vitrin_widget_posts($widget, ['post_type' => 'podcast']);
    $vitLayout = $widget->option('strip_layout', '2col');
    $vitShowDuration = $widget->option('show_duration', 'yes') === 'yes';
    $vitGradients = ['grad-violet', 'grad-orange', 'grad-red', 'grad-green', 'grad-gold'];
    $vitIcons = ['headphones', 'mic', 'play', 'music'];
@endphp
@if($vitPosts->count())
<div>
    {!! vitrin_section_head($widget, 'پادکست‌ها', 'هر هفته یک گفت‌وگوی تخصصی', 'headphones') !!}
    <div class="grid {{ $vitLayout === '1col' ? 'gc1' : 'gc2' }}" style="grid-template-columns:repeat({{ $vitLayout === '1col' ? 1 : 2 }},1fr)">
        @foreach($vitPosts as $vitLoop => $vitPost)
            @php
                $vitI = $vitLoop % 5;
                $vitReadMin = max(1, ceil(str_word_count(strip_tags($vitPost->content ?? '')) / 200));
            @endphp
            <div class="podcastrow">
                <span class="pico {{ $vitGradients[$vitI] }}"><svg class="ic ic20"><use href="#i-{{ $vitIcons[$vitI % 4] }}"/></svg></span>
                <div>
                    <div class="pt">{{ $vitPost->title }}</div>
                    <div class="pm">
                        @if($vitShowDuration) قسمت {{ vitrin_fa_num($vitLoop + 1) }} · {{ vitrin_fa_num($vitReadMin) }} دقیقه @endif
                    </div>
                </div>
                <button class="pplay" aria-label="پخش"><svg class="ic ic18"><use href="#i-play"/></svg></button>
            </div>
        @endforeach
    </div>
</div>
@endif
