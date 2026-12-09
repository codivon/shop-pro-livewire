{{-- ============================================================
    VITRIN Theme — b42-comments-preview — پیش‌نمایش آخرین نظرات کاربران
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitComments = vitrin_widget_comments($widget, max(1, (int) $widget->option('count', 3)));
            $vitCols = max(2, (int) $widget->option('grid_cols', 3));
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'آخرین نظرات خوانندگان'));
        @endphp
        <div class="wfull">
            <div class="stitle"><svg class="ic ic16 green"><use href="#i-chat"/></svg> {{ $vitTitle }}</div>
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitComments as $vitCmt)
                    @php $vitUser = $vitCmt->user; @endphp
                    <div class="row-s g8">
                        <span class="avatar av-32 shrink0" style="background:{{ vitrin_avatar_color((object)['id' => $vitUser->id ?? 0]) }}">{{ mb_substr($vitUser->full_name ?? '?', 0, 1) }}</span>
                        <div>
                            <div class="fs12 fw8">{{ $vitUser->full_name ?? 'کاربر' }} <span class="fs10 sub fw6">· {{ jdate($vitCmt->created_at)->ago() }}</span></div>
                            <div class="fs11 sub clamp2 fw5 mt4">{{ mb_substr(strip_tags($vitCmt->body), 0, 100) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
