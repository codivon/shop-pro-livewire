{{-- ============================================================
    VITRIN Theme — B-14 نویسندگان مجله
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > sec-head + grid gc5 > card p16 tc col g6
    داده: نویسندگان واقعی (Admin) با تعداد مقالهٔ منتشرشده
    گزینه‌ها: sec-head*, count, grid_cols, show_role, follow_text,
              follow_mode (profile لینک / toggle دکمه), mt, mb
    ============================================================ --}}
@php
    $attrs    = vitrin_section_attrs($widget);
    $vitCount = max(3, (int) $widget->option('count', 5));
    $vitCols  = max(3, (int) $widget->option('grid_cols', 5));
    $vitShowRole = $widget->option('show_role', 'yes') === 'yes';
    $vitFollowText = trim($widget->option('follow_text', '')) ?: 'دنبال کن';
    $vitFollowMode = (string) $widget->option('follow_mode', 'profile');
    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];

    $vitAuthors = \App\Models\Admin::query()
        ->whereHas('posts', fn ($q) => $q->published())
        ->withCount(['posts' => fn ($q) => $q->published()])
        ->orderByDesc('posts_count')
        ->take($vitCount)
        ->get();
@endphp
@if($vitAuthors->count())
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        {!! vitrin_section_head($widget, 'نویسندگان مجله', 'تیم تحریریه', 'users') !!}
        <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
            @foreach($vitAuthors as $vitLoop => $vitAuthor)
                @php $vitName = trim(($vitAuthor->first_name ?? '').' '.($vitAuthor->last_name ?? '')) ?: ($vitAuthor->username ?? ''); @endphp
                <div class="card p16 tc col g6">
                    <span class="avatar av-48 ms-auto me-auto" style="background:{{ $vitPalette[$vitLoop % 8] }}">{{ mb_substr($vitName, 0, 1) }}</span>
                    <span class="fs12 fw8">{{ $vitName }}</span>
                    @if($vitShowRole && ($vitAuthor->roles->first()->name ?? null)) <span class="fs10 sub">{{ $vitAuthor->roles->first()->name }}</span> @endif
                    @if($vitAuthor->username)
                        <a class="btn btn-soft-red btn-sm ms-auto me-auto mt4" href="{{ route('front.articles.index', ['profile' => $vitAuthor->username]) }}">{{ $vitFollowText }}</a>
                    @elseif($vitFollowMode === 'toggle')
                        <button class="btn btn-soft-red btn-sm ms-auto me-auto mt4" data-toggle>{{ $vitFollowText }}</button>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
