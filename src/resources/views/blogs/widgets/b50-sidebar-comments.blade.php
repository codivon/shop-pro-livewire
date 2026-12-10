{{-- ============================================================
    VITRIN Theme — b50-sidebar-comments — آخرین نظرات (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — ردیف‌های row-s با آواتار
    ============================================================ --}}
@php
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
    /* استایل سفارشی سایدبار — رنگ پس‌زمینه + فاصلهٔ بالا/پایین */
    $vitSStyle = [];
    if (($vitBgC = trim((string) vitrin_copt($widget, 'bg_custom', ''))) !== '') {
        $vitSStyle[] = 'background:' . $vitBgC;
    }
    if ((int) vitrin_copt($widget, 'mt', 0) > 0) {
        $vitSStyle[] = 'margin-top:' . (int) vitrin_copt($widget, 'mt', 0) . 'px';
    }
    if ((int) vitrin_copt($widget, 'mb', 0) > 0) {
        $vitSStyle[] = 'margin-bottom:' . (int) vitrin_copt($widget, 'mb', 0) . 'px';
    }

    /* نظرات تأییدشدهٔ مقالات (جدول comments) — نه Reviewهای محصولات */
    $vitComments = \App\Models\Comment::query()
        ->where('commentable_type', \App\Models\Post::class)
        ->where('status', 'accepted')
        ->with('user:id,first_name,last_name')
        ->latest()
        ->take(max(1, (int) $widget->option('count', 3)))
        ->get();
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'آخرین نظرات'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'chat'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 green"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitComments as $vitIdx => $vitCmt)
        @php
            $vitCUser = $vitCmt->user;
            $vitCName = trim(($vitCUser->first_name ?? '') . ' ' . ($vitCUser->last_name ?? '')) ?: 'کاربر';
        @endphp
        <div class="row-s g8{{ $vitIdx > 0 ? ' mt10' : '' }}">
            <span class="avatar av-32 shrink0" style="background:{{ vitrin_avatar_color((object)['id' => $vitCUser->id ?? 0]) }}">{{ mb_substr($vitCName, 0, 1) }}</span>
            <div>
                <div class="fs12 fw8">{{ $vitCName }} <span class="fs10 sub fw6">· {{ jdate($vitCmt->created_at)->ago() }}</span></div>
                <div class="fs11 sub clamp2 fw5 mt4">{{ mb_substr(strip_tags((string) $vitCmt->body), 0, 120) }}</div>
            </div>
        </div>
    @endforeach
</div>
