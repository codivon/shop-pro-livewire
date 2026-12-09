{{-- ============================================================
    VITRIN Theme — B-35 کارت‌های شبکه‌های اجتماعی
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > grid gc4 > bbox grad-* (btitle + bsub)
    داده: لینک شبکه‌ها از گزینه‌های social_* هسته + زیرنویس دلخواه
    گزینه‌ها: count_labels («کلید:متن | کلید۲:متن۲»), mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitLabels = collect();
    foreach (preg_split('/\s*\|\s*/', (string) vitrin_copt($widget, 'count_labels', '')) as $vitPart) {
        $vitPart = trim($vitPart);
        if ($vitPart === '') continue;
        $vitPair = explode(':', $vitPart, 2);
        if (count($vitPair) === 2) $vitLabels[trim($vitPair[0])] = trim($vitPair[1]);
    }

    $vitBoxes = collect([
        ['key' => 'instagram', 'icon' => 'i-instagram', 'title' => 'اینستاگرام', 'grad' => 'grad-red',    'extra' => ''],
        ['key' => 'telegram',  'icon' => 'i-send',      'title' => 'تلگرام',    'grad' => 'grad-violet', 'extra' => ''],
        ['key' => 'whatsapp',  'icon' => 'i-message',   'title' => 'واتس‌اپ',   'grad' => 'grad-green',  'extra' => ''],
    ])->filter(fn ($vitB) => trim((string) option('social_' . $vitB['key'], '')) !== '')->values();

    $vitRss = ['key' => 'rss', 'icon' => 'i-rss', 'title' => 'فید RSS', 'grad' => 'grad-gold',
               'extra' => 'style="min-height:100px;color:var(--ink)"'];
@endphp
@if($vitBoxes->count() || trim((string) vitrin_copt($widget, 'count_labels', '')) !== '')
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="grid gc4" style="grid-template-columns:repeat({{ $vitBoxes->count() + 1 }},1fr)">
            @foreach($vitBoxes as $vitB)
                <a class="bbox {{ $vitB['grad'] }}" href="{{ option('social_' . $vitB['key']) }}" target="_blank" rel="nofollow noopener" style="min-height:100px">
                    <div class="row g10"><svg class="ic ic24"><use href="#{{ $vitB['icon'] }}"/></svg><div><div class="btitle fs14">{{ $vitB['title'] }}</div><div class="bsub">{{ $vitLabels->get($vitB['key'], $vitB['title']) }}</div></div></div>
                </a>
            @endforeach
            <a class="bbox {{ $vitRss['grad'] }}" href="{{ route('front.blog.index') }}" @if($vitRss['extra']) {{ $vitRss['extra'] }} @endif>
                <div class="row g10"><svg class="ic ic24"><use href="#{{ $vitRss['icon'] }}"/></svg><div><div class="btitle fs14">{{ $vitRss['title'] }}</div><div class="bsub" style="color:var(--sub)">{{ $vitLabels->get('rss', 'به‌روزرسانی روزانه') }}</div></div></div>
            </a>
        </div>
    </div>
</section>
@endif
