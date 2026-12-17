{{-- ============================================================
    NexusTheme — NX-04 نقشهٔ دسته‌بندی‌ها (صورت فلکی)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: nx-constellation با خطوط SVG و گره‌های
    nx-const-node (آیکون + عنوان + شمارش) + ردیف چیپ‌ها.
    منبع: دسته‌های فروشگاه (با شمارش) یا فهرست دستی «عنوان|شمارش|آیکون».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نقشه‌ی دسته‌بندی‌ها', 'GAME MAP', 'از اینجا هر مسیر به سمت تجهیزات موردنیازت باز می‌شود', '/products', 'همه دسته‌ها');
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 8) ?: 8);

    $nxNodes = [];
    $nxIcons = ['pc', 'monitor', 'cpu', 'gamepad', 'headset', 'keyboard', 'mouse', 'drive', 'fan', 'box', 'zap', 'ram'];
    /* فاز ۷ — شمارش واقعی به‌همراه زیردسته‌ها (همان معنای صفحهٔ دسته‌بندی) */
    $nxCatCounts = [];
    try {
        $nxCatList = nexus_widget_product_categories($widget, $nxCount);
        $nxCatCounts = $nxCatList->isNotEmpty() ? front_category_published_counts($nxCatList) : [];
    } catch (\Throwable $e) {
        $nxCatCounts = [];
    }
    if ($nxSource === 'db') {
        foreach (nexus_widget_product_categories($widget, $nxCount) as $nxCat) {
            $nxNodes[] = [
                'title' => $nxCat->title,
                'count' => isset($nxCatCounts[$nxCat->id]) && $nxCatCounts[$nxCat->id] > 0
                    ? nexus_fa_num($nxCatCounts[$nxCat->id]) . ' محصول' : '',
                'icon'  => $nxIcons[count($nxNodes) % count($nxIcons)],
                'link'  => route('front.products.category', ['category' => $nxCat->slug ?? $nxCat->id]),
            ];
        }
    }
    if (empty($nxNodes)) {
        $nxIcons = ['pc', 'monitor', 'cpu', 'gamepad', 'headset', 'keyboard', 'mouse', 'drive', 'fan', 'box', 'zap', 'ram'];
        foreach (nexus_parse_lines(nexus_copt($widget, 'cats_text', '')) as $nxI => $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxNodes[] = [
                'title' => $nxLine[0],
                'count' => $nxLine[1] ?? '',
                'icon'  => ($nxLine[2] ?? '') !== '' ? $nxLine[2] : ($nxIcons[$nxI % count($nxIcons)]),
                'link'  => '/products',
            ];
        }
    }

    $nxChips = [];
    if (nexus_copt($widget, 'show_chips', 'yes') === 'yes') {
        foreach (preg_split('/\r\n|\r|\n/', (string) nexus_copt($widget, 'chips_text', '')) as $nxI => $nxLine) {
            $nxLine = trim($nxLine);
            if ($nxLine === '') {
                continue;
            }
            $nxChips[] = ['text' => $nxLine, 'on' => $nxI === 0];
        }
    }

    /* فاز ۶ — نوع نمایش: صورت فلکی (پیش‌فرض) / لیست زیرهم / اسلایدر ریل
       برای وقتی تعداد دسته‌ها زیاد می‌شود */
    $nxLayout = (string) nexus_copt($widget, 'layout', 'constellation');
    $nxRailId = 'nxCats' . ($widget->id ?? uniqid());
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="دسته‌بندی‌ها">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @include('front::partials.nx-widget-head', ['head' => $head])
        @if(count($nxNodes))
            @if($nxLayout === 'constellation')
                <div class="nx-constellation" data-reveal="zoom">
                    <svg class="nx-const-lines" viewBox="0 0 1200 260" preserveAspectRatio="none" aria-hidden="true">
                        <line x1="200" y1="130" x2="440" y2="90" stroke="rgba(200,255,46,.18)" stroke-width="1"/>
                        <line x1="440" y1="90" x2="680" y2="130" stroke="rgba(200,255,46,.18)" stroke-width="1"/>
                        <line x1="680" y1="130" x2="920" y2="80" stroke="rgba(200,255,46,.18)" stroke-width="1"/>
                        <line x1="200" y1="130" x2="380" y2="200" stroke="rgba(56,225,255,.14)" stroke-width="1"/>
                        <line x1="380" y1="200" x2="680" y2="130" stroke="rgba(56,225,255,.14)" stroke-width="1"/>
                        <line x1="680" y1="130" x2="980" y2="210" stroke="rgba(255,45,120,.14)" stroke-width="1"/>
                    </svg>
                    <div class="nx-const-nodes">
                        @foreach($nxNodes as $nxNode)
                            <a href="{{ $nxNode['link'] }}" class="nx-const-node">
                                <i><svg width="22" height="22"><use href="#i-{{ $nxNode['icon'] }}"/></svg></i>
                                <b>{{ $nxNode['title'] }}</b>
                                @if($nxNode['count'] !== '')<span>{{ $nxNode['count'] }}</span>@endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @elseif($nxLayout === 'list')
                {{-- لیست زیرهم — هر دسته یک ردیف کامل با آیکون/عنوان/شمارش --}}
                <div class="nx-const-list" data-reveal="zoom">
                    @foreach($nxNodes as $nxNode)
                        <a href="{{ $nxNode['link'] }}" class="nx-const-row">
                            <i><svg width="20" height="20"><use href="#i-{{ $nxNode['icon'] }}"/></svg></i>
                            <b>{{ $nxNode['title'] }}</b>
                            @if($nxNode['count'] !== '')<span>{{ $nxNode['count'] }}</span>@endif
                            <svg class="nx-const-row-chev" width="15" height="15"><use href="#i-chev-left"/></svg>
                        </a>
                    @endforeach
                </div>
            @else
                {{-- اسلایدر ریل افقی — مناسب دسته‌های زیاد --}}
                <div class="nx-sec-head" data-reveal>
                    <div></div>
                    <div class="nx-rail-nav">
                        <button class="nx-icon-btn" data-rail-prev="{{ $nxRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
                        <button class="nx-icon-btn" data-rail-next="{{ $nxRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
                    </div>
                </div>
                <div class="nx-rail" id="{{ $nxRailId }}" data-reveal="zoom">
                    @foreach($nxNodes as $nxNode)
                        <a href="{{ $nxNode['link'] }}" class="nx-const-node" style="width:180px;height:auto;min-height:132px">
                            <i><svg width="22" height="22"><use href="#i-{{ $nxNode['icon'] }}"/></svg></i>
                            <b>{{ $nxNode['title'] }}</b>
                            @if($nxNode['count'] !== '')<span>{{ $nxNode['count'] }}</span>@endif
                        </a>
                    @endforeach
                </div>
            @endif
        @endif
        @if(count($nxChips))
            <div class="mt16" style="display:flex;gap:8px;overflow-x:auto;padding-bottom:4px;scrollbar-width:none">
                @foreach($nxChips as $nxChip)
                    <a href="/products" class="nx-chip{{ $nxChip['on'] ? ' is-on' : '' }}">{{ $nxChip['text'] }}</a>
                @endforeach
            </div>
        @endif
    </div>
</section>
