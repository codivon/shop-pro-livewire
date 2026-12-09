{{-- ============================================================
    VITRIN Theme — B-21 دنبال‌کردن مجله (فول‌عرض)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > wfull > sharebtn + زیر هر شبکه
    داده: شبکه‌های اجتماعی واقعی سایت (گزینه‌های social_* هسته)
    گزینه‌ها: show_title/title, stitle_icon/color, subtitle, count_labels, mt, mb
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitSubtitle = trim(vitrin_copt($widget, 'subtitle', ''));

    /* متن‌های دلخواه زیر هر شبکه: «instagram:۱۲۰k | telegram:۸۵k» */
    $vitLabels = collect();
    foreach (preg_split('/\s*\|\s*/', (string) vitrin_copt($widget, 'count_labels', '')) as $vitPart) {
        $vitPart = trim($vitPart);
        if ($vitPart === '') continue;
        $vitPair = explode(':', $vitPart, 2);
        if (count($vitPair) === 2) $vitLabels[trim($vitPair[0])] = trim($vitPair[1]);
    }

    /* شبکه‌های فعال سایت — همان گزینه‌های هسته که فوتر استفاده می‌کند */
    $vitSocials = collect([
        ['key' => 'instagram', 'icon' => 'i-instagram', 'label' => 'اینستاگرام', 'cls' => ''],
        ['key' => 'telegram',  'icon' => 'i-send',      'label' => 'تلگرام',    'cls' => 'tg'],
        ['key' => 'whatsapp',  'icon' => 'i-message',   'label' => 'واتس‌اپ',   'cls' => 'wa'],
        ['key' => 'aparat',    'icon' => 'i-video',     'label' => 'آپارات',    'cls' => ''],
        ['key' => 'youtube',   'icon' => 'i-video',     'label' => 'یوتیوب',    'cls' => ''],
        ['key' => 'eitaa',     'icon' => 'i-send',      'label' => 'ایتا',      'cls' => 'tg'],
    ])->filter(fn ($vitS) => trim((string) option('social_' . $vitS['key'], '')) !== '')
      ->map(function ($vitS) use ($vitLabels) {
          $vitS['url'] = option('social_' . $vitS['key']);
          $vitS['label_txt'] = $vitLabels->get($vitS['key'], '');
          return $vitS;
      })->values();

    /* همیشه: ایمیل و RSS */
    $vitEmail = trim((string) option('info_email', ''));
@endphp
@if($vitSocials->count() || $vitEmail)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="wfull">
            <div class="row between wrap-f g14 mb12">
                {!! vitrin_wfull_head($widget, 'مجله را دنبال کنید', 'share', 'red') !!}
                @if($vitSubtitle) <span class="fs11 sub fw7">{{ $vitSubtitle }}</span> @endif
            </div>
            <div class="row g10 wrap-f">
                @foreach($vitSocials as $vitS)
                    <div class="col g4 tc">
                        <a class="sharebtn {{ $vitS['cls'] }}" href="{{ $vitS['url'] }}" target="_blank" rel="nofollow noopener" aria-label="{{ $vitS['label'] }}"><svg class="ic ic18"><use href="#{{ $vitS['icon'] }}"/></svg></a>
                        @if($vitS['label_txt']) <span class="fs10 sub fw7">{{ $vitS['label_txt'] }}</span> @endif
                    </div>
                @endforeach
                @if($vitEmail)
                    <div class="col g4 tc">
                        <a class="sharebtn" href="mailto:{{ $vitEmail }}" aria-label="ایمیل"><svg class="ic ic18"><use href="#i-at"/></svg></a>
                        @if($vitLabels->get('email')) <span class="fs10 sub fw7">{{ $vitLabels->get('email') }}</span> @endif
                    </div>
                @endif
                <div class="col g4 tc">
                    <a class="sharebtn" href="{{ route('front.blog.index') }}" aria-label="RSS"><svg class="ic ic18"><use href="#i-rss"/></svg></a>
                    @if($vitLabels->get('rss')) <span class="fs10 sub fw7">{{ $vitLabels->get('rss') }}</span> @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif
