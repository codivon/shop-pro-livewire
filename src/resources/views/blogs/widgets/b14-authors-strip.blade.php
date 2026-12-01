{{-- ============================================================
    VITRIN Theme — B-14 نویسندگان مجله (authors strip)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-14) — sec-head + grid gc5 از
              .card.p16.tc (آواتار حرف اول + نام + شمارش مقاله +
              دکمهٔ «دنبال کن» data-toggle)
    آواتار:   رنگ پالت قالب بر اساس شناسهٔ نویسنده (هم‌خانوادهٔ
              vitrin_avatar_color ولی برای مدل Admin)
    گزینه‌ها: count
    داده:     vitrin_widget_authors($widget) — نویسنده‌ها با posts_count
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitAuthors = vitrin_widget_authors($widget);

    $vitPalette = ['#e62e4d', '#8b5cf6', '#0e9f6e', '#ff7a1a', '#14b8a6', '#ec4899', '#f2b420', '#3b82f6'];
@endphp
@if($vitAuthors->count())
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      {!! vitrin_section_head($widget, 'نویسندگان مجله', 'تیم تحریریه اوپاشاپ', 'users') !!}
      <div class="grid gc5">
        @foreach($vitAuthors as $vitA)
          @php
              $vitName = trim((string) ($vitA->fullname ?? '')) ?: trim(($vitA->first_name ?? '') . ' ' . ($vitA->last_name ?? ''));
          @endphp
          <div class="card p16 tc col g6">
            <span class="avatar av-48 ms-auto me-auto" style="background:{{ $vitPalette[$vitA->id % count($vitPalette)] }}">{{ mb_substr($vitName, 0, 1) }}</span>
            <span class="fs12 fw8">{{ $vitName }}</span>
            <span class="fs10 sub">{{ vitrin_fa_num($vitA->posts_count) }} مقاله</span>
            <button type="button" class="btn btn-soft-red btn-sm ms-auto me-auto mt4" data-toggle>دنبال کن</button>
          </div>
        @endforeach
      </div>
    </div>
@endif
