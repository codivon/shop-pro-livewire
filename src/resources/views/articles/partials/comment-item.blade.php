{{-- ============================================================
    VITRIN Theme — آیتم دیدگاه (articles/partials/comment-item)
    فاز ۲۶۹ — برای رندر AJAX دیدگاه‌های جدید و در نمایش اولیه
    متغیرها: $comment, $vitCommentName, $vitAvColor, $vitLikedComments
    ============================================================ --}}
@php
    $vitUserLiked    = isset($vitLikedComments[$comment->id . '_like']);
    $vitUserDisliked = isset($vitLikedComments[$comment->id . '_dislike']);
@endphp
<div class="cm" id="comment-{{ $comment->id }}">
    <span class="avatar av-40" style="background:{{ $vitAvColor($comment) }}">{{ mb_substr($vitCommentName($comment), 0, 1) }}</span>
    <div class="grow">
        <div class="cmhead">
            <span class="cname">{{ $vitCommentName($comment) }}</span>
            @if($comment->admin)
                <span class="badge b-soft-gold">نویسنده مقاله</span>
            @endif
            @if(($comment->status ?? 'accepted') === 'pending')
                <span class="badge b-gold"><svg class="ic ic12"><use href="#i-clock"/></svg> در انتظار تایید</span>
            @endif
            <span class="cdate">{{ jdate($comment->created_at)->format('d F Y') }}</span>
        </div>
        <p class="ctext">{{ $comment->body }}</p>
        <div class="cfoot">
            <button type="button" class="cact vit-cact {{ $vitUserLiked ? 'liked' : '' }}"
                    data-action="{{ route('front.articles.comments.like', $comment) }}"
                    data-comment-id="{{ $comment->id }}" data-type="like">
                <svg class="ic ic14"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($comment->likes_count ?? 0) }}</span>
            </button>
            <button type="button" class="cact vit-cact {{ $vitUserDisliked ? 'liked' : '' }}"
                    data-action="{{ route('front.articles.comments.like', $comment) }}"
                    data-comment-id="{{ $comment->id }}" data-type="dislike">
                <svg class="ic ic14"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($comment->dislikes_count ?? 0) }}</span>
            </button>
            <button type="button" class="cact cm-reply-btn" data-comment-id="{{ $comment->id }}"
                    data-user-name="{{ $vitCommentName($comment) }}">
                <svg class="ic ic14"><use href="#i-chat"/></svg> پاسخ
            </button>
        </div>

        @foreach($comment->comments()->where('status','accepted')->get() as $reply)
            @php
                $vitReplyLiked    = isset($vitLikedComments[$reply->id . '_like']);
                $vitReplyDisliked = isset($vitLikedComments[$reply->id . '_dislike']);
            @endphp
            <div class="cm-replies">
                <div class="cm" id="comment-{{ $reply->id }}">
                    <span class="avatar av-32" style="background:{{ $vitAvColor($reply) }}">{{ mb_substr($vitCommentName($reply), 0, 1) }}</span>
                    <div class="grow">
                        <div class="cmhead">
                            <span class="cname">{{ $vitCommentName($reply) }}</span>
                            @if($reply->admin)
                                <span class="badge b-soft-gold">نویسنده مقاله</span>
                            @endif
                            <span class="cdate">{{ jdate($reply->created_at)->format('d F Y') }}</span>
                        </div>
                        <p class="ctext">{{ $reply->body }}</p>
                        <div class="cfoot">
                            <button type="button" class="cact vit-cact {{ $vitReplyLiked ? 'liked' : '' }}"
                                    data-action="{{ route('front.articles.comments.like', $reply) }}"
                                    data-comment-id="{{ $reply->id }}" data-type="like">
                                <svg class="ic ic14"><use href="#i-thumbup"/></svg> مفید بود <span>{{ vitrin_fa_num($reply->likes_count ?? 0) }}</span>
                            </button>
                            <button type="button" class="cact vit-cact {{ $vitReplyDisliked ? 'liked' : '' }}"
                                    data-action="{{ route('front.articles.comments.like', $reply) }}"
                                    data-comment-id="{{ $reply->id }}" data-type="dislike">
                                <svg class="ic ic14"><use href="#i-thumbdown"/></svg> <span>{{ vitrin_fa_num($reply->dislikes_count ?? 0) }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
