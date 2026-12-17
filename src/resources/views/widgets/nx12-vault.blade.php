{{-- ============================================================
    NexusTheme — NX-12 گنجینهٔ دسته‌ها (کارت‌های لینک‌دار)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید کارت‌های nx-card با آیکون رنگی
    چرخشی + عنوان + شمارش. منبع: دسته‌های فروشگاه (شمارش واقعی) یا
    فهرست دستی «عنوان|شمارش|آیکون|لینک».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'گنجینه‌ی دسته‌ها', 'HARDWARE VAULT', '', '/products', 'مشاهده همه');
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 4) ?: 4);
    $nxHues = ['volt', 'cyan', 'magenta', 'amber', 'green'];
    $nxIcons = ['cpu', 'drive', 'fan', 'zap', 'monitor', 'box', 'ram', 'gpu-sym'];

    /* فاز ۷ — شمارش واقعی «به‌همراه زیردسته‌ها» (کالای دیجیتال = خودش + موبایل و…)
       با همان هلپر صفحهٔ دسته‌بندی (front_category_published_counts)؛ دستهٔ مادر
       دیگر صفر نشان داده نمی‌شود وقتی فقط کالاهای فرزند دارد. */
    $nxShowCount = nexus_copt($widget, 'show_count', 'yes') === 'yes';
    $nxItems = [];
    if ($nxSource === 'db') {
        $nxCats = nexus_widget_product_categories($widget, $nxCount);
        $nxCounts = [];
        try {
            $nxCounts = $nxCats->isNotEmpty() ? front_category_published_counts($nxCats) : [];
        } catch (\Throwable $e) {
            $nxCounts = [];
        }
        foreach ($nxCats as $nxCat) {
            $nxItems[] = [
                'title' => $nxCat->title,
                'count' => $nxShowCount && isset($nxCounts[$nxCat->id]) && $nxCounts[$nxCat->id] > 0
                    ? nexus_fa_num($nxCounts[$nxCat->id]) . ' کالا' : '',
                'icon'  => $nxIcons[count($nxItems) % count($nxIcons)],
                'link'  => route('front.products.category', ['category' => $nxCat->slug ?? $nxCat->id]),
            ];
        }
    }
    if (empty($nxItems)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'items_text', '')) as $nxI => $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxItems[] = [
                'title' => $nxLine[0],
                'count' => $nxLine[1] ?? '',
                'icon'  => ($nxLine[2] ?? '') !== '' ? $nxLine[2] : $nxIcons[$nxI % count($nxIcons)],
                'link'  => ($nxLine[3] ?? '') !== '' ? $nxLine[3] : '/products',
            ];
        }
    }
@endphp
@if(count($nxItems))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="دسته‌بندی‌ها">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px" data-reveal>
                @foreach($nxItems as $nxI => $nxItem)
                    <a href="{{ $nxItem['link'] }}" class="nx-card nx-card-pad flex aic g16" style="align-items:center">
                        <i style="width:50px;height:50px;border-radius:16px;background:var(--{{ $nxHues[$nxI % count($nxHues)] }}-dim);color:var(--{{ $nxHues[$nxI % count($nxHues)] }});display:grid;place-items:center;flex-shrink:0"><svg width="23" height="23"><use href="#i-{{ $nxItem['icon'] }}"/></svg></i>
                        <div><b style="font-size:14px">{{ $nxItem['title'] }}</b>@if($nxItem['count'] !== '')<span class="text-muted" style="font-size:11.5px;display:block">{{ $nxItem['count'] }}</span>@endif</div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
