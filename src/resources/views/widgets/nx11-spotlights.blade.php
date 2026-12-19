{{-- ============================================================
    NexusTheme — NX-11 اسپات‌لایت دوگانه (GPU/CPU)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html قالب NEXSU (سکشن NX-011): دو کارت
    nx-card کنار هم با نشان رنگی + برچسب مونو + تصویر + عنوان +
    توضیح + قیمت نمایشی + دکمه. گرید ۱×۱ در دسکتاپ، تک‌ستون در موبایل.
    اولویت تصویر هر کارت: آدرس URL > فایل آپلودی > تصویر پیش‌فرض قالب.
    لینک دکمه: شناسهٔ کالا (عدد) → صفحهٔ همان کالا؛ رشته → مسیر.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));

    /* فاز ۲۰ — دادهٔ هر کارت از گزینه‌های ویجت */
    $nxCards = [];
    foreach ([1, 2] as $nxIdx) {
        $nxLink = trim((string) nexus_copt($widget, 'c' . $nxIdx . '_btn_link', ''));
        if ($nxLink !== '' && ctype_digit($nxLink)) {
            try {
                $nxProd = \App\Models\Product::query()->published()->find((int) $nxLink);
                $nxLink = $nxProd ? route('front.products.show', ['product' => $nxProd]) : '';
            } catch (\Throwable $e) {
                $nxLink = '';
            }
        } elseif ($nxLink !== '' && !str_starts_with($nxLink, 'http') && !str_starts_with($nxLink, '/')) {
            $nxLink = '/' . $nxLink;
        }

        $nxImgUrl = trim((string) nexus_copt($widget, 'c' . $nxIdx . '_image_url', ''));

        $nxCards[] = [
            'badge' => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_badge', '')),
            'tag'   => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_tag', '')),
            'img'   => $nxImgUrl !== '' ? $nxImgUrl : nexus_widget_file($widget, 'c' . $nxIdx . '_image', $nxIdx === 1 ? 'gpu.jpg' : 'cpu.jpg'),
            'title' => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_title', '')),
            'desc'  => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_desc', '')),
            'price' => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_price', '')),
            'btn'   => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_btn_text', '')),
            'link'  => $nxLink,
            'color' => trim((string) nexus_copt($widget, 'c' . $nxIdx . '_color', $nxIdx === 1 ? 'volt' : 'cyan')),
        ];
    }
@endphp
<section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="معرفی قطعات پرچمدار">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-spot-duo">
            @foreach($nxCards as $nxC)
                @php
                    /* گرادیان شعاعی رنگ کارت — عین قالب: ولت از ۸۰٪، سایان از ۲۰٪ افقی */
                    $nxGrad = $loop->index === 0
                        ? 'background:radial-gradient(ellipse at 80% 20%,var(--' . $nxC['color'] . '-dim),transparent 60%),var(--surface)'
                        : 'background:radial-gradient(ellipse at 20% 20%,var(--' . $nxC['color'] . '-dim),transparent 60%),var(--surface)';
                @endphp
                <article class="nx-card nx-card-pad nx-spot-duo-card" data-reveal style="position:relative;overflow:hidden;{{ $nxGrad }}">
                    <div class="flex aic jbc">
                        @if($nxC['badge'] !== '')
                            <span class="nx-badge nx-badge--{{ $nxC['color'] }}">{{ $nxC['badge'] }}</span>
                        @endif
                        @if($nxC['tag'] !== '')
                            <span class="nx-mono text-muted" style="font-size:11px">{{ $nxC['tag'] }}</span>
                        @endif
                    </div>
                    <img src="{{ $nxC['img'] }}" alt="{{ $nxC['title'] ?: 'قطعهٔ پرچمدار' }}" style="border-radius:18px;margin-block:18px;width:100%;height:230px;object-fit:cover" data-parallax="8" loading="lazy">
                    @if($nxC['title'] !== '')
                        <h3 style="font-size:19px;font-weight:900">{{ $nxC['title'] }}</h3>
                    @endif
                    @if($nxC['desc'] !== '')
                        <p class="text-2" style="font-size:13px;margin-top:8px">{{ $nxC['desc'] }}</p>
                    @endif
                    @if($nxC['price'] !== '' || ($nxC['btn'] !== '' && $nxC['link'] !== ''))
                        <div class="flex aic jbc mt16">
                            @if($nxC['price'] !== '')
                                <div class="nx-price"><b>{{ $nxC['price'] }}<small>تومان</small></b></div>
                            @endif
                            @if($nxC['btn'] !== '' && $nxC['link'] !== '')
                                <a href="{{ $nxC['link'] }}" class="nx-btn nx-btn--outline nx-btn--sm">{{ $nxC['btn'] }}</a>
                            @endif
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
