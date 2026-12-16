{{-- ============================================================
    NexusTheme — NX-02 نوار اعتماد (سکشن «مزایای خرید»)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-trust-row با آیکون رنگی و متن.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    $nxItems = [];

    /* فاز ۳ — منبع آیتم‌ها: آمار واقعی فروشگاه (کالا/برند/فروشنده/مقاله/سفارش) یا دستی */
    if ((string) nexus_copt($widget, 'source', 'db') === 'db') {
        $nxCounts = nexus_shop_counts($widget);
        $nxTrustMap = [
            ['shield', 'volt',    'products', 'کالای اورجینال با گارانتی رسمی'],
            ['trophy', 'amber',   'brands',   'برند رسمی و نمایندگی مستقیم'],
            ['store',  'cyan',    'sellers',  'فروشندهٔ فعال و تأییدشده'],
            ['news',   'magenta', 'posts',    'مقالهٔ تخصصی راهنمای خرید'],
            ['cart',   'green',   'orders',   'سفارش موفق ثبت‌شده'],
        ];
        foreach ($nxTrustMap as $nxPair) {
            if (($nxCounts[$nxPair[2]] ?? 0) > 0) {
                $nxItems[] = [
                    'text'  => nexus_fa_num($nxCounts[$nxPair[2]]) . ' ' . $nxPair[3],
                    'icon'  => $nxPair[0],
                    'color' => $nxPair[1],
                    'link'  => '',
                ];
            }
        }
    }
    if (count($nxItems) < 3) {
        $nxItems = [];
        for ($nxI = 1; $nxI <= 5; $nxI++) {
            $nxTxt = trim((string) nexus_copt($widget, 'item' . $nxI . '_text', ''));
            if ($nxTxt === '') {
                continue;
            }
            $nxItems[] = [
                'text'  => $nxTxt,
                'icon'  => (string) nexus_copt($widget, 'item' . $nxI . '_icon', 'shield'),
                'color' => (string) nexus_copt($widget, 'item' . $nxI . '_color', 'volt'),
                'link'  => trim((string) nexus_copt($widget, 'item' . $nxI . '_link', '')),
            ];
        }
    }
@endphp
@if(count($nxItems))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="مزایای خرید">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div class="nx-trust-row" style="width:100%;justify-content:space-between" data-reveal>
                @foreach($nxItems as $nxI => $nxItem)
                    @php $nxHideM = $nxI === 4 ? ' nx-hide-m' : ''; @endphp
                    @if($nxItem['link'] !== '')
                        <a href="{{ $nxItem['link'] }}" class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</a>
                    @else
                        <div class="nx-trust-item{{ $nxHideM }}"><svg width="18" height="18" style="color:var(--{{ $nxItem['color'] }})"><use href="#i-{{ $nxItem['icon'] }}"/></svg> {{ $nxItem['text'] }}</div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
