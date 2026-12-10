{{-- ============================================================
    VITRIN Theme — b49-sidebar-top-commenters — برترین مفسران (سایدبار)
    بازنویسی فاز ۲۶۵ بر اساس قالب خام blog.html — ردیف‌های authorrow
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

    $vitUsers = vitrin_widget_top_commenters($widget, max(2, (int) $widget->option('count', 4)));
    $vitShowFollow = $widget->option('show_follow', 'yes') === 'yes';
    $vitTitle = trim((string) vitrin_copt($widget, 'title', 'برترین مفسران'));
    $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'users'));
@endphp
<div class="swidget{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}"@if(count($vitSStyle)) style="{{ implode(';', $vitSStyle) }}"@endif>
    <div class="stitle"><svg class="ic ic16 green"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
    @foreach($vitUsers as $vitUser)
        @php
            /* نام کاربر از first_name/last_name */
            $vitUName = trim(($vitUser->first_name ?? '') . ' ' . ($vitUser->last_name ?? '')) ?: 'کاربر';
        @endphp
        <div class="authorrow">
            <span class="avatar av-32" style="background:{{ vitrin_avatar_color((object)['id' => $vitUser->id ?? 0]) }}">{{ mb_substr($vitUName, 0, 1) }}</span>
            <div>
                <div class="an">{{ $vitUName }}</div>
                <div class="ar">{{ vitrin_fa_num($vitUser->comments_count ?? 0) }} نظر ثبت‌شده</div>
            </div>
            @if($vitShowFollow)<button class="afollow" data-toggle>دنبال</button>@endif
        </div>
    @endforeach
</div>
