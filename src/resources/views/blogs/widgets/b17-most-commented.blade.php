{{-- ============================================================
    NexusTheme — b17-most-commented — ردیف‌های پربحث‌ترین با تعداد نظر
    زبان طراحی NEXSU: سربرگ nx-side-title + ردیف‌های شماره‌دار nxb-poprow
    (هم‌خانوادهٔ nx-pop-row قالب). منطق قدیمی حفظ شده: تقسیم ستونی با slice.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitMC = nexus_widget_posts($widget, ['count' => max(3, (int) $widget->option('count', 6))]);
    $vitCols = (int) $widget->option('grid_cols', 2);
    $vitHalf = ceil($vitMC->count() / $vitCols);

    $vitMCTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitMCShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitMCIcon = (string) (nexus_copt($widget, 'stitle_icon', '') ?: 'chat');
    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['chat' => 'chat', 'message' => 'chat', 'comment' => 'chat', 'trend' => 'trend'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        <div class="nxb-wfull">
            @if($vitMCShowTitle && $vitMCTitle !== '')
                <div class="nx-side-title">
                    <svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitMCIcon] ?? 'chat' }}"/></svg> {{ $vitMCTitle }}
                    <a class="nx-wsec-more nxb-side-more" href="{{ route('front.articles.index') }}">نمایش همه <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                </div>
            @endif
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="nxb-col">
                        @foreach($vitMC->slice($vitC * $vitHalf, $vitHalf) as $vitP)
                            <a class="nxb-poprow" href="{{ nexus_article_url($vitP) }}">
                                <span class="nxb-pop-n">{{ nexus_fa_num($loop->index + 1 + $vitC * $vitHalf) }}</span>
                                <span class="nxb-pop-body">
                                    <span class="nxb-pop-t">{{ $vitP->title }}</span>
                                    <span class="nxb-pop-m">
                                        <span><svg width="12" height="12"><use href="#i-chat"/></svg> {{ nexus_fa_num($vitP->accepted_comments_count ?? $vitP->acceptedComments()->count()) }} نظر</span>
                                        <span><svg width="12" height="12"><use href="#i-clock"/></svg> {{ jdate($vitP->created_at)->ago() }}</span>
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
