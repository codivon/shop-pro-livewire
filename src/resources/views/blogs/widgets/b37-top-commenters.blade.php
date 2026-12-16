{{-- ============================================================
    NexusTheme — b37-top-commenters — ردیف‌های برترین مفسران
    زبان طراحی NEXSU: ردیف کارت nxb-userrow با آواتار nxb-av + دکمهٔ
    دنبال‌کردن (رفتار toggle عیناً حفظ شده: data-toggle).
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTC = nexus_widget_top_commenters($widget, max(2, (int) $widget->option('count', 4)));
    $vitCols = (int) $widget->option('grid_cols', 2);
    $vitHalf = ceil($vitTC->count() / $vitCols);
    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'users'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['users' => 'user', 'user' => 'user', 'chat' => 'chat', 'trophy' => 'trophy', 'crown' => 'trophy', 'star' => 'star'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        <div class="nxb-wfull">
            @if($vitShowTitle && $vitTitle !== '')
                <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'user' }}"/></svg> {{ $vitTitle }}</div>
            @endif
            <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="nxb-col">
                        @foreach($vitTC->slice($vitC * $vitHalf, $vitHalf) as $vitUser)
                            @php
                                $vitUName = trim(($vitUser->first_name ?? '') . ' ' . ($vitUser->last_name ?? '')) ?: 'کاربر';
                            @endphp
                            <div class="nx-card nx-card-pad nxb-userrow">
                                <span class="nxb-av nxb-av--sm" style="background:{{ nexus_avatar_color((object)['id' => $vitUser->id ?? 0]) }}">{{ mb_substr($vitUName, 0, 1) }}</span>
                                <div class="nxb-userrow-body">
                                    <div class="nxb-userrow-n">{{ $vitUName }}</div>
                                    <div class="nxb-userrow-r">{{ nexus_fa_num($vitUser->comments_count ?? 0) }} نظر ثبت‌شده</div>
                                </div>
                                <button type="button" class="nxb-follow nxb-follow--sm" data-toggle>دنبال</button>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
