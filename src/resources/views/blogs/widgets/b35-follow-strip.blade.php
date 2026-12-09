{{-- ============================================================
    VITRIN Theme — B-35 نوار دنبال‌کردن (Follow Strip)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — grid gc4 > bbox grad-{color}
    داده:    لینک‌های شبکه‌های اجتماعی از آپشن‌های ویجت
    آپشن‌ها: title, subtitle, bg_style, bg_custom, container, mt, mb,
    show_instagram, show_telegram, show_youtube, show_linkedin,
    show_aparat, show_counts, icon_color
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitItems = [];
    if ($widget->option('show_instagram', 'yes') === 'yes')
        $vitItems[] = ['grad' => 'grad-red', 'icon' => 'instagram', 'title' => 'اینستاگرام', 'sub' => option('social_instagram_count', '۱۲۰k') . ' دنبال‌کننده', 'url' => $widget->option('instagram_url', option('social_instagram', '#'))];
    if ($widget->option('show_telegram', 'yes') === 'yes')
        $vitItems[] = ['grad' => 'grad-violet', 'icon' => 'send', 'title' => 'تلگرام', 'sub' => option('social_telegram_count', '۸۵k') . ' عضو', 'url' => $widget->option('telegram_url', option('social_telegram', '#'))];
    if ($widget->option('show_youtube', 'yes') === 'yes')
        $vitItems[] = ['grad' => 'grad-green', 'icon' => 'youtube', 'title' => 'یوتیوب', 'sub' => option('social_youtube_count', '۴۰k') . ' مشترک', 'url' => $widget->option('youtube_url', option('social_youtube', '#'))];
    if ($widget->option('show_aparat', 'no') === 'yes')
        $vitItems[] = ['grad' => 'grad-gold', 'icon' => 'video', 'title' => 'آپارات', 'sub' => option('social_aparat_count', '') . ' دنبال‌کننده', 'url' => $widget->option('aparat_url', option('social_aparat', '#'))];
    $vitCols = min(4, max(2, count($vitItems)));
@endphp
@if(!empty($vitItems))
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="{{ $widget->option('container', 'wrap') === 'full' ? '' : 'wrap' }}">
        <div class="grid gc{{ $vitCols }}" style="grid-template-columns:repeat({{ $vitCols }},1fr)">
            @foreach($vitItems as $vitItem)
                <a class="bbox {{ $vitItem['grad'] }}" href="{{ $vitItem['url'] }}" target="_blank" rel="noopener" style="min-height:100px">
                    <div class="row g10">
                        <svg class="ic ic24"><use href="#i-{{ $vitItem['icon'] }}"/></svg>
                        <div>
                            <div class="btitle fs14">{{ $vitItem['title'] }}</div>
                            <div class="bsub">{{ $vitItem['sub'] }}</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
