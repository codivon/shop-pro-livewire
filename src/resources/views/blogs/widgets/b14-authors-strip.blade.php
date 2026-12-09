{{-- ============================================================
    VITRIN Theme — b14-authors-strip — کارت‌های نویسندگان با دکمه دنبال‌کردن
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitAuthors = vitrin_widget_authors($widget, max(1, (int) $widget->option('count', 5)));
            $vitCols = max(2, (int) $widget->option('grid_cols', 5));
            $vitFollowText = trim((string) vitrin_copt($widget, 'follow_text', 'دنبال کن'));
        @endphp
        {!! vitrin_section_head($widget, 'نویسندگان مجله', 'تیم تحریریه', 'users') !!}
        @if($vitAuthors->count())
            <div class="grid gc{{ $vitCols }}">
                @foreach($vitAuthors as $vitA)
                    @php
                        /* جدول admins ستون name ندارد — نام از first_name/last_name */
                        $vitAName = trim(($vitA->first_name ?? '') . ' ' . ($vitA->last_name ?? '')) ?: ($vitA->username ?? 'نویسنده');
                    @endphp
                    <div class="card p16 tc col g6">
                        <span class="avatar av-48 ms-auto me-auto" style="background:{{ vitrin_avatar_color((object)['id' => $vitA->id ?? 0]) }}">{{ mb_substr($vitAName, 0, 1) }}</span>
                        <span class="fs12 fw8">{{ $vitAName }}</span>
                        <span class="fs10 sub">{{ vitrin_fa_num($vitA->posts_count ?? 0) }} مقاله</span>
                        <button class="btn btn-soft-red btn-sm ms-auto me-auto mt4" data-toggle>{{ $vitFollowText }}</button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
