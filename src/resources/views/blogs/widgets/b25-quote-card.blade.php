{{-- ============================================================
    VITRIN Theme — B-25 کارت گفتاورد (Quote Card)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > quotecard (qmark + qtxt + qwho)
    داده:    متن گفتاورد از آپشن‌های ویجت
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, quote_text,
    quote_author, quote_role, author_initial, avatar_color, quote_mark_color
    ============================================================ --}}
@php
    $vitQuote = trim($widget->option('quote_text', '')) ?: 'خوب خرید کردن هنر نیست؛ اطلاعات است.';
    $vitAuthor = trim($widget->option('quote_author', '')) ?: 'سارا محمدی';
    $vitRole = trim($widget->option('quote_role', '')) ?: 'سردبیر مجله';
    $vitInitial = trim($widget->option('author_initial', '')) ?: mb_substr($vitAuthor, 0, 1);
    $vitAvatarColor = $widget->option('avatar_color', '#e62e4d');
    $vitMarkColor = $widget->option('quote_mark_color', 'gold');
@endphp
<div class="swidget" style="padding:10px">
    <div class="quotecard">
        <svg class="ic ic28 qmark {{ $vitMarkColor }}"><use href="#i-quote"/></svg>
        <div class="qtxt">{{ $vitQuote }}</div>
        <div class="qwho">
            <span class="avatar av-32" style="background:{{ $vitAvatarColor }}">{{ $vitInitial }}</span>
            <div>
                <div class="qn">{{ $vitAuthor }}</div>
                <div class="qr">{{ $vitRole }}</div>
            </div>
        </div>
    </div>
</div>
