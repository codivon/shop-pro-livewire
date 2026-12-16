{{-- ============================================================
    NexusTheme — b50-sidebar-comments — آخرین نظرات (سایدبار)
    زبان طراحی NEXSU: nx-side-card + ردیف nxb-cmtrow با آواتار nxb-av.
    منطق قدیمی حفظ شده: کوئری Comment های accepted مقالات.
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

    /* نظرات تأییدشدهٔ مقالات (جدول comments) — نه Reviewهای محصولات */
    $vitComments = \App\Models\Comment::query()
        ->where('commentable_type', \App\Models\Post::class)
        ->where('status', 'accepted')
        ->with('user:id,first_name,last_name')
        ->latest()
        ->take(max(1, (int) $widget->option('count', 3)))
        ->get();
    $vitTitle = trim((string) nexus_copt($widget, 'title', 'آخرین نظرات'));
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'chat'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['chat' => 'chat', 'comment' => 'chat', 'message' => 'chat', 'quote' => 'chat'];
@endphp
<div class="nx-side-card{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'chat' }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitComments as $vitIdx => $vitCmt)
        @php
            $vitCUser = $vitCmt->user;
            $vitCName = trim(($vitCUser->first_name ?? '') . ' ' . ($vitCUser->last_name ?? '')) ?: 'کاربر';
        @endphp
        <div class="nxb-cmtrow nxb-cmtrow--flat{{ $vitIdx > 0 ? ' nxb-mt' : '' }}">
            <span class="nxb-av nxb-av--sm" style="background:{{ nexus_avatar_color((object)['id' => $vitCUser->id ?? 0]) }}">{{ mb_substr($vitCName, 0, 1) }}</span>
            <div class="nxb-cmtrow-body">
                <div class="nxb-cmtrow-n">{{ $vitCName }} <span class="nxb-cmtrow-date">· {{ jdate($vitCmt->created_at)->ago() }}</span></div>
                <div class="nxb-cmtrow-t">{{ mb_substr(strip_tags((string) $vitCmt->body), 0, 120) }}</div>
            </div>
        </div>
    @endforeach
</div>
