{{-- ============================================================
    NexusTheme — b42-comments-preview — پیش‌نمایش آخرین نظرات
    زبان طراحی NEXSU: ردیف nxb-cmtrow با آواتار nxb-av + متن دو خطی.
    منطق قدیمی حفظ شده: کوئری Comment های accepted مقالات + cols.
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitComments = \App\Models\Comment::query()
        ->where('commentable_type', \App\Models\Post::class)
        ->where('status', 'accepted')
        ->with('user:id,first_name,last_name')
        ->latest()
        ->take(max(1, (int) $widget->option('count', 3)))
        ->get();
    $vitCols = max(2, (int) $widget->option('grid_cols', 3));
    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'chat'));

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['chat' => 'chat', 'comment' => 'chat', 'message' => 'chat', 'quote' => 'chat'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($vitComments->count())
            <div class="nxb-wfull">
                @if($vitShowTitle && $vitTitle !== '')
                    <div class="nx-side-title"><svg width="17" height="17"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'chat' }}"/></svg> {{ $vitTitle }}</div>
                @endif
                <div class="nxb-grid nxb-grid-{{ $vitCols }}">
                    @foreach($vitComments as $vitCmt)
                        @php
                            $vitCUser = $vitCmt->user;
                            $vitCName = trim(($vitCUser->first_name ?? '') . ' ' . ($vitCUser->last_name ?? '')) ?: 'کاربر';
                        @endphp
                        <div class="nx-card nx-card-pad nxb-cmtrow">
                            <span class="nxb-av nxb-av--sm" style="background:{{ nexus_avatar_color((object)['id' => $vitCUser->id ?? 0]) }}">{{ mb_substr($vitCName, 0, 1) }}</span>
                            <div class="nxb-cmtrow-body">
                                <div class="nxb-cmtrow-n">{{ $vitCName }} <span class="nxb-cmtrow-date">· {{ jdate($vitCmt->created_at)->ago() }}</span></div>
                                <div class="nxb-cmtrow-t">{{ mb_substr(strip_tags((string) $vitCmt->body), 0, 120) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
