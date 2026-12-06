{{-- ============================================================
    VITRIN Theme — B-22 صفحه‌بندی لیست مجله (pagination)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-22) — .pagination با دکمه‌های
              قبلی/بعدی + شماره‌ها + نقطه‌ها (partial مشترک
              front::partials.vitrin-pagination)
    منطق:     ابزارک‌های صفحه، نمونهٔ جدا هستند؛ برای ناهم‌خوان نبودن با
              لیست اصلی، همین پرس‌وجوی لیست صفحه‌بندی‌شدهٔ B-04 با همان
              فیلترهای ?cat/?sort و per_page=9 تکرار می‌شود (لینک‌ها
              قطعی بر اساس شمارهٔ صفحه‌اند).
    گزینهٔ standalone: بله = این بلوک خودش صفحه‌بندی می‌سازد (پیش‌فرض)؛
              خیر = هیچ (صفحه‌بندی را خود ابزارک لیست انجام می‌دهد).
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    if ($widget->option('standalone', 'yes') === 'yes') {
        $vitPag = \App\Models\Post::query()->with(['admin', 'categories'])->published();

        /* فیلتر دسته (?cat) — هم‌سو با vitrin_widget_posts_paginated */
        if (request()->filled('cat')) {
            $vitCat = \App\Models\Category::where('slug', request('cat'))->first();
            if ($vitCat) {
                $vitPag->whereHas('categories', fn ($vitQ) => $vitQ->where('categories.id', $vitCat->id));
            }
        }

        /* مرتب‌سازی (?sort) — هم‌سو با vitrin_widget_posts_paginated */
        switch ((string) request('sort', 'latest')) {
            case 'most_viewed':
                $vitPag->orderByDesc('view');
                break;
            case 'most_popular':
                $vitPag->withCount('likes')->orderByDesc('likes_count');
                break;
            case 'most_commented':
                $vitPag->withCount(['acceptedComments' => fn ($vitQ) => $vitQ->where('status', 'accepted')])
                    ->orderByDesc('accepted_comments_count');
                break;
            case 'editor_pick':
                $vitPag->where('is_editor_pick', true)->latest();
                break;
            default:
                $vitPag->latest();
        }

        $vitPag = $vitPag->paginate(9)->withQueryString();
    } else {
        $vitPag = null;
    }
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitPag)
    <div style="{{ $vitAttrs['style'] }}">
        @include('front::partials.vitrin-pagination', ['paginator' => $vitPag])
    </div>
@endif
