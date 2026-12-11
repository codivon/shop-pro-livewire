{{-- ============================================================
    VITRIN Theme — b37-top-commenters — ردیف‌های برترین مفسران
    فاز ۲۶۸ — عنوان پویا
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTC = vitrin_widget_top_commenters($widget, max(2, (int) $widget->option('count', 4)));
            $vitCols = (int) $widget->option('grid_cols', 2);
            $vitHalf = ceil($vitTC->count() / $vitCols);
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'users'));
        @endphp
        <div class="wfull">
            @if($vitShowTitle && $vitTitle !== '')
                <div class="stitle"><svg class="ic ic16 green"><use href="#i-{{ $vitIcon }}"/></svg> {{ $vitTitle }}</div>
            @endif
            <div class="grid gc{{ $vitCols }}">
                @for($vitC = 0; $vitC < $vitCols; $vitC++)
                    <div class="col">
                        @foreach($vitTC->slice($vitC * $vitHalf, $vitHalf) as $vitUser)
                            @php
                                $vitUName = trim(($vitUser->first_name ?? '') . ' ' . ($vitUser->last_name ?? '')) ?: 'کاربر';
                            @endphp
                            <div class="authorrow">
                                <span class="avatar av-32" style="background:{{ vitrin_avatar_color((object)['id' => $vitUser->id ?? 0]) }}">{{ mb_substr($vitUName, 0, 1) }}</span>
                                <div>
                                    <div class="an">{{ $vitUName }}</div>
                                    <div class="ar">{{ vitrin_fa_num($vitUser->comments_count ?? 0) }} نظر ثبت‌شده</div>
                                </div>
                                <button class="afollow" data-toggle>دنبال</button>
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
