{{-- ============================================================
    NexusTheme — W-03 شگفت‌انگیز اوپا (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  پنل فلش‌سیل nx-flash (نمونهٔ الگو: amazing.html قالب
              NEXSU + nx-deal-banner) — سربرگ با بج FLASH SALE و
              نشان «زنده»، تایمر nx-countdown--volt، ریل کارت‌های
              محصول nx-rail--wide و دکمهٔ گرادیانی «مشاهده همه».
    کارت:     پارشیال مشترک front::partials.product-card (nx-pcard)
              با تایمر nx-countdown--card روی کالاهای ویژهٔ زمان‌دار.
    موتور ریل: درگ‌پذیر خودکار main.js (.nx-rail) + فلش‌های
              data-rail-prev/next با شناسهٔ یکتا.
    گزینه‌ها:  head (show_title/title/subtitle/icon/title_link/title_link_text)
              + product_block (source/count/only_*/with_timer/timer_preset)
              + bg_style/container
    داده:     nexus_widget_products($widget) — لایهٔ helpers.php
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget);
    $head = nexus_head_data($widget, 'شگفت‌انگیز اوپا', 'تخفیف‌های باورنکردنی امروز', 'flame');

    /* تایمر سراسری: پایان ویژهٔ اولین محصول، وگرنه گزینهٔ timer_preset ساعت */
    $vitPresetHours = max(1, (int) $widget->option('timer_preset', 24) ?: 24);
    $vitTimer = null;
    if ($widget->option('with_timer', 'yes') === 'yes') {
        $first = $products->first();
        if ($first && $first->isSpecial() && $first->special_end_date && now()->lt($first->special_end_date)) {
            $vitTimer = now()->diffInSeconds($first->special_end_date);
        } else {
            $vitTimer = $vitPresetHours * 3600;
        }
    }

    /* گزینهٔ «تایمر پایان ویژه» (with_timer) روی کارت هر محصول هم
       اعمال می‌شود: شمارش معکوس واقعی تا special_end_date همان کالا */
    $vitCardTimer = $widget->option('with_timer', 'yes') === 'yes';

    $vitShowOff   = $widget->option('show_discount', 'yes') === 'yes';
    /* گزینهٔ «نوار موجودی» — کارت مشترک nx-pcard نوار موجودی ندارد؛
       فقط برای حفظ سازگاری گزینه خوانده می‌شود (نیازمند تصمیم بعدی) */
    $vitShowStock = $widget->option('show_stock_bar', 'yes') === 'yes';

    $vitLink       = trim((string) $widget->option('title_link', '')) ?: route('front.products.specials');
    $vitLinkText   = trim((string) $widget->option('title_link_text', '')) ?: 'مشاهده همهٔ شگفت‌انگیزها';
    $vitRailId     = 'nxAmzW' . ($widget->id ?? uniqid());
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif>
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-flash">
          <div class="nx-flash-head">
            <div class="nx-flash-title">
              <span class="nx-badge nx-badge--magenta" style="width:max-content"><svg width="12" height="12"><use href="#i-flame"/></svg> FLASH SALE</span>
              @if($head)
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  @if($head['subtitle'] !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif
                </div>
              @endif
              <span class="nx-flash-live"><i></i> زنده</span>
            </div>
            <div class="nx-flash-side">
              @if($vitTimer !== null && $vitTimer > 0)
                <div class="nx-countdown nx-countdown--volt nx-countdown--dark" data-countdown="{{ (int) $vitTimer }}" dir="ltr" aria-label="زمان باقیماندهٔ فلش‌سیل">
                  <div class="nx-cd-cell"><b class="cd-d">۰۰</b><span>روز</span></div>
                  <div class="nx-cd-cell"><b class="cd-h">۰۰</b><span>ساعت</span></div>
                  <div class="nx-cd-cell"><b class="cd-m">۰۰</b><span>دقیقه</span></div>
                  <div class="nx-cd-cell"><b class="cd-s">۰۰</b><span>ثانیه</span></div>
                </div>
              @endif
              <a class="nx-btn nx-btn--grad nx-btn--sm" href="{{ $vitLink }}">{{ $vitLinkText }} <svg width="14" height="14"><use href="#i-percent"/></svg></a>
            </div>
          </div>

          <div class="nx-rail nx-rail--wide" id="{{ $vitRailId }}">
            @foreach($products as $product)
              @include('front::partials.product-card', [
                  'product'     => $product,
                  'withTimer'   => $vitCardTimer,
                  'showOff'     => $vitShowOff,
                  'showFav'     => false,
                  'showViewBtn' => true,
              ])
            @endforeach
          </div>

          <div class="flex aic jbc g8 mt8">
            <div class="nx-rail-nav">
              <button type="button" class="nx-icon-btn" data-rail-prev="{{ $vitRailId }}" aria-label="قبلی"><svg width="17" height="17"><use href="#i-chev-right"/></svg></button>
              <button type="button" class="nx-icon-btn" data-rail-next="{{ $vitRailId }}" aria-label="بعدی"><svg width="17" height="17"><use href="#i-chev-left"/></svg></button>
            </div>
            <a class="nx-wsec-more" href="{{ $vitLink }}">{{ $vitLinkText }} <svg width="14" height="14" aria-hidden="true"><use href="#i-arrow-left"></use></svg></a>
          </div>
        </div>
      </div>
    </section>
@endif
