{{-- ============================================================
    NexusTheme — W-62 اوتلت (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  پنل راه‌راه nx-woutlet با سربرگ سفارشی nx-wsec-head
              (نشان nx-badge--red «اوتلت») + گرید nx-wgrid-6 کارت‌های
              محصول + ردیف توضیح اوتلت در پا.
    گزینه‌ها:  head استاندارد + بلوک محصول (source/count/only_*/with_timer/
              show_*/product_categories) — منبع پیش‌فرض «discount».
    کارت:     partial مشترک front::partials.product-card (تایمر/امتیاز/تخفیف/
              علاقه‌مندی/دکمهٔ مشاهده با گزینه‌های ابزارک؛ show_installment
              نشان «اقساطی» می‌گذارد).
    داده:     nexus_widget_products($widget).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $products = nexus_widget_products($widget);
    $head = nexus_head_data($widget, 'اوتلت', 'ارزان‌ترین قیمت‌ها روی کالاهای پلمب', 'tag');

    $vitWithTimer     = $widget->option('with_timer', 'no') === 'yes';
    $vitInstallBadge  = $widget->option('show_installment', 'no') === 'yes' ? 'اقساطی' : null;
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        <div class="nx-woutlet" data-reveal>
          @if($head)
            <div class="nx-wsec-head" style="margin-bottom:16px">
              <div class="nx-wsec-head-title">
                <svg width="18" height="18" style="color:var(--magenta)"><use href="#i-{{ $head['icon'] }}"/></svg>
                <div>
                  <h2>{{ $head['title'] }}</h2>
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                </div>
              </div>
              <div class="flex aic g8">
                <span class="nx-badge nx-badge--red">اوتلت</span>
                @if($head['link'] !== '')
                  <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
                @endif
              </div>
            </div>
          @endif
          <div class="nx-wgrid nx-wgrid-6">
            @foreach($products as $product)
              @include('front::partials.product-card', [
                  'product'     => $product,
                  'withTimer'   => $vitWithTimer,
                  'showRating'  => $widget->option('show_rating', 'no') === 'yes',
                  'showOff'     => $widget->option('show_discount', 'yes') === 'yes',
                  'showFav'     => $widget->option('show_fav', 'yes') === 'yes',
                  'showViewBtn' => $widget->option('show_view_btn', 'yes') === 'yes',
                  'extraBadge'  => $vitInstallBadge,
                  'badgeClass'  => 'b-soft-ink',
              ])
            @endforeach
          </div>
          <div class="flex" style="gap:6px;margin-top:12px;align-items:flex-start">
            <svg width="14" height="14" style="color:var(--amber);flex-shrink:0;margin-top:3px"><use href="#i-shield"/></svg>
            <span style="font-size:11px;color:var(--text-2);font-weight:600">کالاهای اوتلت بسته‌بندی بازشده دارند اما کالا نو، پلمب و دارای گارانتی کامل فروشگاه است.</span>
          </div>
        </div>
      </div>
    </section>
@endif
