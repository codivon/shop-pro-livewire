{{-- ============================================================
    VITRIN Theme — b13-price-watch — جدول شاخص قیمت بازار با درصد تغییر
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitPI = vitrin_price_index($widget, max(4, (int) $widget->option('count', 8)), (int) $widget->option('change_period', 7), true);
            $vitPICols = (int) $widget->option('grid_cols', 2);
            $vitPIHalf = ceil(count($vitPI) / $vitPICols);
        @endphp
        <div class="wfull">
            <div class="sec-head">
                <div class="row g10">
                    <span class="sec-ico soft-gold"><svg class="ic ic18"><use href="#i-coins"/></svg></span>
                    <div><h2 class="sec-title">{{ vitrin_copt($widget, 'title', 'شاخص قیمت بازار') }}</h2><div class="sec-sub">{{ vitrin_copt($widget, 'subtitle', 'میانگین قیمت گروه کالایی؛ به‌روزشده هر روز') }}</div></div>
                </div>
                @php $vitLink = trim((string) vitrin_copt($widget, 'title_link', '')); @endphp
                @if($vitLink)<a class="sec-more" href="{{ $vitLink }}">{{ vitrin_copt($widget, 'title_link_text', 'صفحه خرید') }} <svg class="ic ic14"><use href="#i-chevl"/></svg></a>@endif
            </div>
            <div class="grid gc{{ $vitPICols }}">
                @for($vitC = 0; $vitC < $vitPICols; $vitC++)
                    <div class="col">
                        @foreach(array_slice($vitPI, $vitC * $vitPIHalf, $vitPIHalf) as $vitItem)
                            <div class="priceidx">
                                <span class="fs12 fw7">{{ $vitItem['label'] }}</span>
                                <span class="p-cur">{{ vitrin_fa_num(number_format($vitItem['price'])) }}</span>
                                @if($vitItem['change'] > 0)
                                    <span class="chg up">{{ vitrin_fa_num($vitItem['change']) }}٪+</span>
                                @elseif($vitItem['change'] < 0)
                                    <span class="chg down">{{ vitrin_fa_num(abs($vitItem['change'])) }}٪−</span>
                                @else
                                    <span class="chg" style="background:var(--soft);color:var(--sub)">ثابت</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </div>
    </div>
</section>
