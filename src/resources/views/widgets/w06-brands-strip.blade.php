{{-- ============================================================
    NexusTheme — W-06 نوار برندها (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + ریل nx-rail از کارت‌های
              nx-brandcard قالب NEXSU.
    موتور ریل: درگ‌پذیر خودکار main.js (.nx-rail) + فلش‌های
              data-rail-prev/next با شناسهٔ یکتا (گزینهٔ autoplay
              روی موتور اثری ندارد — نوار با درگ/فلش جابه‌جا می‌شود).
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link) + count + show_name
    داده:     nexus_widget_brands($widget) — name/image/slug
              لینک برند: front.brands.show (slug)
    فال‌بک:   بدون برند در دیتابیس → کارت‌های متنی برندهای نمونه
              (nx-brandcard بدون تصویر).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $brands = nexus_widget_brands($widget);
    $head = nexus_head_data($widget, 'برندهای محبوب', 'با گارانتی رسمی نمایندگی در اوپاشاپ', 'store');

    $vitShowName = $widget->option('show_name', 'no') === 'yes';

    /* فال‌بک محتوایی — بدون برند، کارت‌های متنی نمونه */
    $vitFallback = $brands->isEmpty();
    $vitFallbackBrands = ['اپل', 'سامسونگ', 'شیائومی', 'هوآوی', 'رنسو', 'انرژیزر', 'جی‌بی‌ال', 'انکر'];

    $vitRailId = 'nxBrandsW' . ($widget->id ?? uniqid());
@endphp
@if(count($brands) || $vitFallback)
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-wsec-head">
          @if($head)
            <div class="nx-wsec-head-title"@if($head['color'] !== '') data-hue="{{ $head['color'] }}"@endif>
              <svg width="20" height="20" aria-hidden="true"><use href="#i-{{ $head['icon'] }}"></use></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
              </div>
            </div>
          @endif
          <div class="nx-rail-nav">
            @if($head && $head['link'] !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }}</a>
            @endif
            <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
            <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
          </div>
        </div>
        <div class="nx-rail" id="{{ $vitRailId }}">
          @if(count($brands))
            @foreach($brands as $brand)
              <a class="nx-brandcard" href="{{ route('front.brands.show', ['brand' => $brand]) }}">
                @if($brand->image)
                  <img src="{{ nexus_img($brand->image, 200, 200) }}" alt="{{ $brand->name }}" loading="lazy" decoding="async">
                @endif
                @if($vitShowName || !$brand->image)
                  <span class="nx-bname">{{ $brand->name }}</span>
                @endif
              </a>
            @endforeach
          @else
            @foreach($vitFallbackBrands as $vitBrand)
              <a class="nx-brandcard" href="#">
                <span class="nx-bname">{{ $vitBrand }}</span>
              </a>
            @endforeach
          @endif
        </div>
      </div>
    </section>
@endif
