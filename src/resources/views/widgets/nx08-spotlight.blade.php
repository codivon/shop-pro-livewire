{{-- ============================================================
    NexusTheme — NX-08 اسپات‌لایت پرچمداران (دو کارت ویژه)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: دو nx-card با پس‌زمینهٔ radial-gradient
    رنگی، بج + متن فنی + تصویر پارالاکسی + عنوان/متن/قیمت/دکمه.
    محتوای تحریریه‌ای — کاملاً دستی از گزینه‌ها.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    $nxCards = [];
    for ($nxI = 1; $nxI <= 2; $nxI++) {
        $nxT = trim((string) nexus_copt($widget, 'card' . $nxI . '_title', ''));
        if ($nxT === '') {
            continue;
        }
        $nxColor = (string) nexus_copt($widget, 'card' . $nxI . '_color', 'volt');
        $nxCards[] = [
            'color' => $nxColor,
            'badge' => trim((string) nexus_copt($widget, 'card' . $nxI . '_badge', '')),
            'meta'  => trim((string) nexus_copt($widget, 'card' . $nxI . '_meta', '')),
            'image' => nexus_widget_file($widget, 'card' . $nxI . '_image', $nxI === 1 ? 'gpu2.jpg' : 'cpu.jpg'),
            'title' => $nxT,
            'desc'  => trim((string) nexus_copt($widget, 'card' . $nxI . '_desc', '')),
            'price' => trim((string) nexus_copt($widget, 'card' . $nxI . '_price', '')),
            'btn'   => trim((string) nexus_copt($widget, 'card' . $nxI . '_btn', '')),
            'link'  => trim((string) nexus_copt($widget, 'card' . $nxI . '_link', '')),
        ];
    }
@endphp
@if(count($nxCards))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="معرفی کالاهای پرچمدار">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:18px">
                @foreach($nxCards as $nxCard)
                    <article class="nx-card nx-card-pad" data-reveal style="position:relative;overflow:hidden;background:radial-gradient(ellipse at 80% 20%,var(--{{ $nxCard['color'] }}-dim),transparent 60%),var(--surface)">
                        <div class="flex aic jbc">
                            @if($nxCard['badge'] !== '')<span class="nx-badge nx-badge--{{ $nxCard['color'] }}">{{ $nxCard['badge'] }}</span>@endif
                            @if($nxCard['meta'] !== '')<span class="nx-mono text-muted" style="font-size:11px">{{ $nxCard['meta'] }}</span>@endif
                        </div>
                        <img src="{{ $nxCard['image'] }}" alt="{{ $nxCard['title'] }}" style="border-radius:18px;margin-block:18px;width:100%;height:230px;object-fit:cover" data-parallax="8" loading="lazy">
                        <h3 style="font-size:19px;font-weight:900">{{ $nxCard['title'] }}</h3>
                        @if($nxCard['desc'] !== '')
                            <p class="text-2" style="font-size:13px;margin-top:8px">{{ $nxCard['desc'] }}</p>
                        @endif
                        <div class="flex aic jbc mt16">
                            @if($nxCard['price'] !== '')<div class="nx-price"><b>{{ $nxCard['price'] }}</b></div>@endif
                            @if($nxCard['btn'] !== '')<a href="{{ $nxCard['link'] ?: '/products' }}" class="nx-btn nx-btn--outline nx-btn--sm">{{ $nxCard['btn'] }}</a>@endif
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
