{{-- ============================================================
    VITRIN Theme — B-35 همراه شوید (follow strip)
    ------------------------------------------------------------
    مارک‌آپ:  عیناً blog.html قالب (B-35) — grid gc4 از جعبه‌های .bbox
              گرادیانی (اینستاگرام grad-red / تلگرام grad-violet /
              یوتیوب grad-green)
    گزینه‌ها: title (عنوان کوچک بالای نوار) + instagram/telegram/youtube
              — فقط شبکه‌های پرُر رندر می‌شوند؛ آمار دنبال‌کننده داده
              ندارد و نمایش داده نمی‌شود.
    ناحیه:    main — بلوک سادهٔ داخل ستون اصلی
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);

    $vitTitle = trim((string) $widget->option('title', ''));

    $vitNets = [
        ['key' => 'instagram', 'label' => 'اینستاگرام', 'icon' => 'instagram', 'grad' => 'grad-red',   'extra' => ''],
        ['key' => 'telegram',  'label' => 'تلگرام',    'icon' => 'send',       'grad' => 'grad-violet', 'extra' => ''],
        ['key' => 'youtube',   'label' => 'یوتیوب',    'icon' => 'play',       'grad' => 'grad-green',  'extra' => ''],
    ];
    $vitNets = array_values(array_filter($vitNets, function ($vitN) use ($widget) {
        return trim((string) $widget->option($vitN['key'], '')) !== '';
    }));

    /* فال‌بک نمایشی — وقتی هیچ شبکه‌ای توسط مدیر پر نشده باشد، سه آیتم
       پیش‌فرض قالب (اینستاگرام/تلگرام/یوتیوب) با لینک '#' رندر می‌شود
       تا نوار هرگز خالی نماند؛ با پر شدن گزینه‌ها رندر گزینه‌محور می‌شود. */
    if ($vitNets === []) {
        $vitNets = [
            ['key' => 'instagram', 'label' => 'اینستاگرام', 'icon' => 'instagram', 'grad' => 'grad-red',    'extra' => '', 'url' => '#'],
            ['key' => 'telegram',  'label' => 'تلگرام',    'icon' => 'send',       'grad' => 'grad-violet', 'extra' => '', 'url' => '#'],
            ['key' => 'youtube',   'label' => 'یوتیوب',    'icon' => 'play',       'grad' => 'grad-green',  'extra' => '', 'url' => '#'],
        ];
    }
@endphp
@if($vitNets)
    <div @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      @if($vitTitle !== '')
        <div class="fs13 fw9 mb12">{{ $vitTitle }}</div>
      @endif
      <div class="grid gc4">
        @foreach($vitNets as $vitN)
          @php $vitUrl = array_key_exists('url', $vitN) ? $vitN['url'] : trim((string) $widget->option($vitN['key'], '')); @endphp
          <a class="bbox {{ $vitN['grad'] }}" href="{{ $vitUrl }}" target="_blank" rel="noopener" style="min-height:100px" aria-label="{{ $vitN['label'] }}">
            <div class="row g10"><svg class="ic ic24"><use href="#i-{{ $vitN['icon'] }}"/></svg><div><div class="btitle fs14">{{ $vitN['label'] }}</div><div class="bsub">دنبال کنید</div></div></div>
          </a>
        @endforeach
      </div>
    </div>
@endif
