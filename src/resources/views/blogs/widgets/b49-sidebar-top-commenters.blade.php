{{-- ============================================================
    NexusTheme — b49-sidebar-top-commenters — برترین مفسران (سایدبار)
    زبان طراحی NEXSU: nx-side-card + ردیف nxb-userrow با آواتار nxb-av.
    منطق قدیمی حفظ شده: show_follow + data-toggle.
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) nexus_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) nexus_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) nexus_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) nexus_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) nexus_copt($widget, 'mb', 0) . 'px';
    }

    $vitUsers = nexus_widget_top_commenters($widget, max(2, (int) $widget->option('count', 4)));
    $vitShowFollow = $widget->option('show_follow', 'yes') === 'yes';
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'برترین مفسران'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'users'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['users' => 'user', 'user' => 'user', 'chat' => 'chat', 'crown' => 'trophy'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'user' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitUsers as $vitUser)
        @php
            /* نام کاربر از first_name/last_name */
            $vitUName = trim(($vitUser->first_name ?? '') . ' ' . ($vitUser->last_name ?? '')) ?: 'کاربر';
        @endphp
        <div class="nxb-userrow nxb-userrow--flat">
            <span class="nxb-av nxb-av--sm" style="background:{{ nexus_avatar_color((object)['id' => $vitUser->id ?? 0]) }}">{{ mb_substr($vitUName, 0, 1) }}</span>
            <div class="nxb-userrow-body">
                <div class="nxb-userrow-n">{{ $vitUName }}</div>
                <div class="nxb-userrow-r">{{ nexus_fa_num($vitUser->comments_count ?? 0) }} نظر ثبت‌شده</div>
            </div>
            @if($vitShowFollow)<button type="button" class="nxb-follow nxb-follow--sm" data-toggle>دنبال</button>@endif
        </div>
    @endforeach
</div>
