{{-- ============================================================
    VITRIN Theme — B-21 شبکه‌های اجتماعی مجله (sidebar social)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-21) — .swidget + .row.g10.wrap-f از
              .col.g4.tc با .sharebtn (tg برای تلگرام) + برچسب زیر آیکون.
    آیکون‌ها: اسپرایت قالب youtube/x/aparat/linkedin اختصاصی ندارد؛
              نزدیک‌ترین نمادها: youtube→play، x→x، aparat→play، linkedin→link.
    گزینه‌ها: instagram/telegram/youtube/x/aparat/linkedin (لینک هر شبکه؛
              فقط شبکه‌های پرُر رندر می‌شوند)
    ناحیه:    sidebar — بدون wrapper بخش
    ============================================================ --}}
@php
    $vitNets = [
        ['key' => 'instagram', 'label' => 'اینستاگرام', 'icon' => 'instagram', 'cls' => ''],
        ['key' => 'telegram',  'label' => 'تلگرام',    'icon' => 'send',       'cls' => 'tg'],
        ['key' => 'youtube',   'label' => 'یوتیوب',    'icon' => 'play',       'cls' => ''],
        ['key' => 'x',         'label' => 'ایکس',      'icon' => 'x',          'cls' => ''],
        ['key' => 'aparat',    'label' => 'آپارات',    'icon' => 'play',       'cls' => ''],
        ['key' => 'linkedin',  'label' => 'لینکدین',   'icon' => 'link',       'cls' => ''],
    ];
    $vitNets = array_values(array_filter($vitNets, function ($vitN) use ($widget) {
        return trim((string) $widget->option($vitN['key'], '')) !== '';
    }));

    /* فال‌بک نمایشی — وقتی هیچ شبکه‌ای توسط مدیر پر نشده باشد، چهار آیتم
       پیش‌فرض قالب (اینستاگرام/تلگرام/یوتیوب/ایکس) با لینک '#' رندر می‌شود
       تا ابزارک هرگز خالی نماند؛ با پر شدن گزینه‌ها رندر گزینه‌محور می‌شود. */
    if ($vitNets === []) {
        $vitNets = [
            ['key' => 'instagram', 'label' => 'اینستاگرام', 'icon' => 'instagram', 'cls' => '',   'url' => '#'],
            ['key' => 'telegram',  'label' => 'تلگرام',    'icon' => 'send',       'cls' => 'tg', 'url' => '#'],
            ['key' => 'youtube',   'label' => 'یوتیوب',    'icon' => 'play',       'cls' => '',   'url' => '#'],
            ['key' => 'x',         'label' => 'ایکس',      'icon' => 'x',          'cls' => '',   'url' => '#'],
        ];
    }
    /* فاز ۲۵۶ — اعمال گزینه‌های بخش (پس‌زمینه/فاصلهٔ بالا و پایین px) */
    $vitAttrs = vitrin_section_attrs($widget);
@endphp
@if($vitNets)
    <div class="swidget" style="{{ $vitAttrs['style'] }}">
      <div class="stitle"><svg class="ic ic16 red"><use href="#i-share"/></svg> مجله را دنبال کنید</div>
      <div class="row g10 wrap-f">
        @foreach($vitNets as $vitN)
          @php $vitUrl = array_key_exists('url', $vitN) ? $vitN['url'] : trim((string) $widget->option($vitN['key'], '')); @endphp
          <div class="col g4 tc">
            <a class="sharebtn {{ $vitN['cls'] }}" href="{{ $vitUrl }}" target="_blank" rel="noopener" aria-label="{{ $vitN['label'] }}"><svg class="ic ic18"><use href="#i-{{ $vitN['icon'] }}"/></svg></a>
            <span class="fs10 sub fw7">{{ $vitN['label'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
@endif
