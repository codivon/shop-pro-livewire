{{-- ============================================================
    NexusTheme — b14-authors-strip — کارت‌های نویسندگان با دکمه دنبال‌کردن
    زبان طراحی NEXSU: nx-author-card قالب (blog-2.html) — آواتار + نام +
    شمار مقاله + دکمهٔ دنبال‌کردن. رفتار toggle عیناً حفظ شده (data-toggle).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitAuthors = nexus_widget_authors($widget, max(1, (int) $widget->option('count', 5)));
    $vitCols = max(2, (int) $widget->option('grid_cols', 5));
    $vitFollowText = trim((string) nexus_copt($widget, 'follow_text', 'دنبال کن'));

    $head = nexus_head_data($widget, 'نویسندگان مجله', 'تیم تحریریه', 'user');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'user' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitAuthors->count())
            <div class="nxb-authors nxb-authors-{{ $vitCols }}">
                @foreach($vitAuthors as $vitA)
                    @php
                        /* جدول admins ستون name ندارد — نام از first_name/last_name */
                        $vitAName = trim(($vitA->first_name ?? '') . ' ' . ($vitA->last_name ?? '')) ?: ($vitA->username ?? 'نویسنده');
                    @endphp
                    <div class="nx-author-card">
                        <span class="nxb-av nxb-av--lg" style="background:{{ nexus_avatar_color((object)['id' => $vitA->id ?? 0]) }}">{{ mb_substr($vitAName, 0, 1) }}</span>
                        <b>{{ $vitAName }}</b>
                        <span>{{ nexus_fa_num($vitA->posts_count ?? 0) }} مقاله</span>
                        <button type="button" class="nxb-follow" data-toggle>{{ $vitFollowText }}</button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
