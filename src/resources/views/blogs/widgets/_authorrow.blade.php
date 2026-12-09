{{-- ============================================================
    VITRIN Theme — ردیف authorrow قالب (استفادهٔ مشترک b37)
    مارک‌آپ دقیق blog-2.html — authorrow > avatar + an + ar + afollow
    پارامترها: vitRow (user_id+cnt+user), vitLoop, vitShowFollow, vitFollowText
    ============================================================ --}}
@php $vitUser = $vitRow->user; $vitName = $vitUser->full_name ?: ($vitUser->name ?? $vitUser->username ?? 'کاربر'); @endphp
<div class="authorrow">
    <span class="avatar av-32" style="background:{{ ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'][$vitLoop % 8] }}">{{ mb_substr($vitName, 0, 1) }}</span>
    <div><div class="an">{{ $vitName }}</div><div class="ar">{{ vitrin_fa_num($vitRow->cnt) }} نظر ثبت‌شده</div></div>
    @if(!empty($vitShowFollow))
        <button class="afollow" data-toggle>{{ $vitFollowText }}</button>
    @endif
</div>
