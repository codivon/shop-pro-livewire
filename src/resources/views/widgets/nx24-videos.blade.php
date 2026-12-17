{{-- ============================================================
    NexusTheme — NX-24 ویدیوهای ویژه (ریل معرفی با پخش مودال) — فاز ۸
    ------------------------------------------------------------
    جایگزین «دراپ بعدی» — محتوا از «امکانات قالب ← ویدیوهای ویژه»
    (option با کلید theme_page_nx24-videos): عنوان/توضیح/تصویر پوستر/
    لینک ویدیو نامحدود (یوتیوب، آپارات، ویمیو یا فایل مستقیم mp4/webm).
    کارت پوستر با نشان پخش؛ کلیک = پخش داخل مودال (iframe/video با
    تزریق تنبل — فقط یک ویدیو در هر لحظه). نبود ویدیو = بدون رندر.
    چیدمان: اسلایدر ریل (پیش‌فرض) یا گرید.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'ویدیوهای ویژه', 'VIDEO HUB', 'معرفی‌ها، تریلرها و آموزش‌های فروشگاه — همه یک‌جا');
    $nxLayout = (string) nexus_copt($widget, 'layout', 'rail');
    $nxRailId = 'nxVids' . ($widget->id ?? uniqid());
    $nxDefaultPoster = 'themes/NexusTheme/src/resources/assets/img/screen.jpg';

    /* فاز ۸ — ویدیوها از صفحهٔ اختصاصی قالب (آیتم‌های نامحدود) */
    $nxVideos = [];
    $nxPageDef = function_exists('theme_admin_page') ? theme_admin_page('nx24-videos') : null;
    if ($nxPageDef !== null) {
        $nxEntries = theme_admin_page_entries($nxPageDef['option_key'], $nxPageDef['entries']['defaults']);
        if ((int) nexus_copt($widget, 'count', 0) > 0) {
            $nxEntries = array_slice($nxEntries, 0, (int) nexus_copt($widget, 'count', 0));
        }
        foreach ($nxEntries as $nxEntry) {
            $nxTitle = trim((string) ($nxEntry['title'] ?? ''));
            $nxEmbed = nexus_video_embed($nxEntry['video'] ?? '');
            if ($nxTitle === '' || $nxEmbed === null) {
                continue;
            }
            $nxPoster = trim((string) ($nxEntry['image'] ?? ''));
            $nxVideos[] = [
                'title' => $nxTitle,
                'badge' => trim((string) ($nxEntry['badge'] ?? '')),
                'desc'  => trim((string) ($nxEntry['desc'] ?? '')),
                'img'   => $nxPoster !== '' ? nexus_img($nxPoster, 640, 400) : nexus_img($nxDefaultPoster, 640, 400),
                'type'  => $nxEmbed['type'],
                'src'   => $nxEmbed['src'],
            ];
        }
    }
@endphp
@if(count($nxVideos))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="ویدیوهای ویژه">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @if($nxLayout === 'rail')
                @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
            @else
                @include('front::partials.nx-widget-head', ['head' => $head])
            @endif

            @if($nxLayout === 'rail')
                <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                    @foreach($nxVideos as $nxVid)
                        <button class="nx-vid-card" type="button" data-vid data-vid-type="{{ $nxVid['type'] }}" data-vid-src="{{ $nxVid['src'] }}" data-vid-title="{{ $nxVid['title'] }}" data-vid-desc="{{ $nxVid['desc'] }}" style="width:min(330px,86vw);flex-shrink:0">
                            <span class="nx-vid-media">
                                <img src="{{ $nxVid['img'] }}" alt="{{ $nxVid['title'] }}" loading="lazy">
                                <span class="nx-vid-play"><svg width="20" height="20"><use href="#i-play"/></svg></span>
                                @if($nxVid['badge'] !== '')<span class="nx-vid-badge">{{ $nxVid['badge'] }}</span>@endif
                            </span>
                            <span class="nx-vid-body">
                                <b>{{ $nxVid['title'] }}</b>
                                @if($nxVid['desc'] !== '')<small>{{ $nxVid['desc'] }}</small>@endif
                            </span>
                        </button>
                    @endforeach
                </div>
            @else
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px" data-reveal>
                    @foreach($nxVideos as $nxVid)
                        <button class="nx-vid-card" type="button" data-vid data-vid-type="{{ $nxVid['type'] }}" data-vid-src="{{ $nxVid['src'] }}" data-vid-title="{{ $nxVid['title'] }}" data-vid-desc="{{ $nxVid['desc'] }}">
                            <span class="nx-vid-media">
                                <img src="{{ $nxVid['img'] }}" alt="{{ $nxVid['title'] }}" loading="lazy">
                                <span class="nx-vid-play"><svg width="20" height="20"><use href="#i-play"/></svg></span>
                                @if($nxVid['badge'] !== '')<span class="nx-vid-badge">{{ $nxVid['badge'] }}</span>@endif
                            </span>
                            <span class="nx-vid-body">
                                <b>{{ $nxVid['title'] }}</b>
                                @if($nxVid['desc'] !== '')<small>{{ $nxVid['desc'] }}</small>@endif
                            </span>
                        </button>
                    @endforeach
                </div>
            @endif

            {{-- مودال پخش ویدیو — یک نمونه برای کل ویجت --}}
            <div class="nx-vid-modal" data-vid-modal aria-hidden="true">
                <div class="nx-vid-modal-back" data-vid-close></div>
                <div class="nx-vid-modal-box" role="dialog" aria-modal="true" aria-label="پخش ویدیو">
                    <button class="nx-vid-x" type="button" data-vid-close aria-label="بستن ویدیو"><svg width="17" height="17"><use href="#i-x"/></svg></button>
                    <div class="nx-vid-stage" data-vid-stage></div>
                    <div class="nx-vid-cap">
                        <b data-vid-title></b>
                        <p data-vid-desc></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
