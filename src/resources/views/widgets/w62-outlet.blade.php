{{-- ============================================================
    VITRIN Theme — W-62 ویترین اوتلت
    ------------------------------------------------------------
    مارک‌آپ:  عیناً index.html قالب (W-62) — wfull stripes با sec-head سفارشی
              (نشان b-red «اوتلت») + grid gc6 pgrid + ردیف توضیح اوتلت در پا.
    گزینه‌ها:  head استاندارد + بلوک محصول (source/count/only_*/with_timer/
              show_*/product_categories) — منبع پیش‌فرض «discount».
    کارت:     partial مشترک front::partials.product-card (تایمر/امتیاز/تخفیف/
              علاقه‌مندی/دکمهٔ مشاهده با گزینه‌های ابزارک؛ show_installment
              نشان «اقساطی» می‌گذارد).
    داده:     vitrin_widget_products($widget).
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $products = vitrin_widget_products($widget);
    $head = vitrin_head_data($widget, 'ویترین اوتلت اوپا', 'ارزان‌ترین قیمت‌ها روی کالاهای پلمب', 'tag');

    $vitWithTimer     = $widget->option('with_timer', 'no') === 'yes';
    $vitInstallBadge  = $widget->option('show_installment', 'no') === 'yes' ? 'اقساطی' : null;
@endphp
@if(count($products))
    <section class="{{ $attrs['class'] }}" @if($attrs['style']) style="{{ $attrs['style'] }}" @endif>
      <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">
        <div class="wfull stripes">
          @if($head)
            <div class="sec-head">
              <div class="row g10">
                <span class="sec-ico soft-red"><svg class="ic ic18"><use href="#i-{{ $head['icon'] }}"/></svg></span>
                <div>
                  <h2 class="sec-title">{{ $head['title'] }}</h2>
                  <div class="sec-sub">{{ $head['subtitle'] }}</div>
                </div>
              </div>
              <div class="row g8">
                <span class="badge b-red">اوتلت</span>
                @if($head['link'] !== '')
                  <a class="sec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>
                @endif
              </div>
            </div>
          @endif
          <div class="grid gc6 pgrid">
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
          <div class="row g6 mt12">
            <svg class="ic ic14 orange shrink0 mt4"><use href="#i-info"/></svg>
            <span class="fs11 sub fw6">کالاهای اوتلت بسته‌بندی بازشده دارند اما کالا نو، پلمب و دارای گارانتی کامل اوپاشاپ است.</span>
          </div>
        </div>
      </div>
    </section>
@endif
