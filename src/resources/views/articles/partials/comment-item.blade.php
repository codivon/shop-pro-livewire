{{-- ============================================================
    NexusTheme — آیتم دیدگاه (articles/partials/comment-item)
    فاز ۲۶۹ — برای رندر AJAX دیدگاه‌های جدید و در نمایش اولیه
    زبان طراحی NEXSU: کارت nxb-cm + ردیف اکشن‌های nxb-cfoot.
    قراردادهای AJAX قدیمی حفظ شده: id comment-{id}، .vit-cact با
    data-action/data-comment-id/data-type، .cm-reply-btn، .nxb-cm-replies.
    متغیرها: $comment, $vitCommentName, $vitAvColor, $vitLikedComments
    ============================================================ --}}
@php
    $vitUserLiked    = isset($vitLikedComments[$comment->id . '_like']);
    $vitUserDisliked = isset($vitLikedComments[$comment->id . '_dislike']);
@endphp
<div class="nxb-cm" id="comment-{{ $comment->id }}">
    <span class="nxb-av" style="background:{{ $vitAvColor($comment) }}">{{ mb_substr($vitCommentName($comment), 0, 1) }}</span>
    <div style="flex:1;min-width:0">
        <div class="nxb-cmhead">
            <span class="nxb-cname">{{ $vitCommentName($comment) }}</span>
            @if($comment->admin)
                <span class="nx-badge nx-badge--amber">نویسنده مقاله</span>
            @endif
            @if(($comment->status ?? 'accepted') === 'pending')
                <span class="nx-badge nx-badge--amber"><svg width="12" height="12"><use href="#i-clock"/></svg> در انتظار تایید</span>
            @endif
            <span class="nxb-cdate">{{ jdate($comment->created_at)->format('d F Y') }}</span>
        </div>
        <p class="nxb-ctext">{{ $comment->body }}</p>
        <div class="nxb-cfoot">
            <button type="button" class="nxb-cact vit-cact {{ $vitUserLiked ? 'liked' : '' }}"
                    data-action="{{ route('front.articles.comments.like', $comment) }}"
                    data-comment-id="{{ $comment->id }}" data-type="like">
                <svg width="14" height="14"><use href="#i-check"/></svg> مفید بود <span>{{ nexus_fa_num($comment->likes_count ?? 0) }}</span>
            </button>
            <button type="button" class="nxb-cact vit-cact {{ $vitUserDisliked ? 'liked' : '' }}"
                    data-action="{{ route('front.articles.comments.like', $comment) }}"
                    data-comment-id="{{ $comment->id }}" data-type="dislike">
                <svg width="14" height="14"><use href="#i-x"/></svg> <span>{{ nexus_fa_num($comment->dislikes_count ?? 0) }}</span>
            </button>
            <button type="button" class="nxb-cact cm-reply-btn" data-comment-id="{{ $comment->id }}"
                    data-user-name="{{ $vitCommentName($comment) }}">
                <svg width="14" height="14"><use href="#i-chat"/></svg> پاسخ
            </button>
        </div>

        @foreach($comment->comments()->where('status','accepted')->get() as $reply)
            @php
                $vitReplyLiked    = isset($vitLikedComments[$reply->id . '_like']);
                $vitReplyDisliked = isset($vitLikedComments[$reply->id . '_dislike']);
            @endphp
            <div class="nxb-cm-replies">
                <div class="nxb-cm" id="comment-{{ $reply->id }}">
                    <span class="nxb-av nxb-av--sm" style="background:{{ $vitAvColor($reply) }}">{{ mb_substr($vitCommentName($reply), 0, 1) }}</span>
                    <div style="flex:1;min-width:0">
                        <div class="nxb-cmhead">
                            <span class="nxb-cname">{{ $vitCommentName($reply) }}</span>
                            @if($reply->admin)
                                <span class="nx-badge nx-badge--amber">نویسنده مقاله</span>
                            @endif
                            <span class="nxb-cdate">{{ jdate($reply->created_at)->format('d F Y') }}</span>
                        </div>
                        <p class="nxb-ctext">{{ $reply->body }}</p>
                        <div class="nxb-cfoot">
                            <button type="button" class="nxb-cact vit-cact {{ $vitReplyLiked ? 'liked' : '' }}"
                                    data-action="{{ route('front.articles.comments.like', $reply) }}"
                                    data-comment-id="{{ $reply->id }}" data-type="like">
                                <svg width="14" height="14"><use href="#i-check"/></svg> مفید بود <span>{{ nexus_fa_num($reply->likes_count ?? 0) }}</span>
                            </button>
                            <button type="button" class="nxb-cact vit-cact {{ $vitReplyDisliked ? 'liked' : '' }}"
                                    data-action="{{ route('front.articles.comments.like', $reply) }}"
                                    data-comment-id="{{ $reply->id }}" data-type="dislike">
                                <svg width="14" height="14"><use href="#i-x"/></svg> <span>{{ nexus_fa_num($reply->dislikes_count ?? 0) }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
