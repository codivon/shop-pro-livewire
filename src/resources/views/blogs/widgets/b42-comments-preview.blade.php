{{-- ============================================================
    VITRIN Theme — b42-comments-preview — پیش‌نمایش آخرین نظرات
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitComments = \App\Models\Comment::query()
                ->where('commentable_type', \App\Models\Post::class)
                ->where('status', 'accepted')
                ->with('user:id,first_name,last_name')
                ->latest()
                ->take(max(1, (int) $widget->option('count', 3)))
                ->get();
            $vitCols = max(2, (int) $widget->option('grid_cols', 3));
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'chat'));
        @endphp
        @if($vitComments->count())
            <div class="wfull">
                @if($vitShowTitle && $vitTitle !== '')
                    <div class="stitle"><svg class="ic ic16 green"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
                @endif
                <div class="grid gc{{ $vitCols }}">
                    @foreach($vitComments as $vitCmt)
                        @php
                            $vitCUser = $vitCmt->user;
                            $vitCName = trim(($vitCUser->first_name ?? '') . ' ' . ($vitCUser->last_name ?? '')) ?: 'کاربر';
                        @endphp
                        <div class="row-s g8">
                            <span class="avatar av-32 shrink0" style="background:{{ vitrin_avatar_color((object)['id' => $vitCUser->id ?? 0]) }}">{{ mb_substr($vitCName, 0, 1) }}</span>
                            <div>
                                <div class="fs12 fw8">{{ $vitCName }} <span class="fs10 sub fw6">· {{ jdate($vitCmt->created_at)->ago() }}</span></div>
                                <div class="fs11 sub clamp2 fw5 mt4">{{ mb_substr(strip_tags((string) $vitCmt->body), 0, 120) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
