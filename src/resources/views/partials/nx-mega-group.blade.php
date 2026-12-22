@php /* فاز ۲۹ — یک سکشن مگا (یک سرگروه سطح ۱):
   • سرگروه سطح ۱: heading پررنگِ آیکون‌دار (مثل «کالای دیجیتال»)
   • هر پدرِ سطح ۲ (مثل «کامپیوتر و تجهیزات جانبی»، «لپ تاپ») یک ستونِ
     مستقلِ خودش را دارد؛ ستون‌ها به‌ترتیبِ پنل ادمین در flex با جهت RTL
     کنار هم می‌نشینند ⇒ اولین پدر راست‌ترین ستون و پدرِ بعدی سمت چپِ آن
     (درخواست کاربر: «لپ تاپ بیاد سمت چپ کامپیوتر و تجهیزات جانبی»).
   • فرزندان سطح ۳ مستقیم زیر همان پدر (سبک دیجی‌کالا) — پدر bold،
     فرزند نازک‌تر و تورفته با خط راهنمای عمودی.
   دریافت: $nxM = ['t','icon','href','cols' => [['t','href','kids'],…]] */
$nxFallback = count($nxM['cols']) === 1
    && ($nxM['cols'][0]['t'] ?? '') === $nxM['t']
    && empty($nxM['cols'][0]['kids']);
@endphp
<div class="nx-mega-group">
    {{-- سطح ۱ — سرگروه پدر (پررنگ‌ترین ردیف) --}}
    <b><a href="{{ $nxM['href'] }}" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:8px"><svg width="16" height="16"><use href="#i-{{ $nxM['icon'] ?: 'grid' }}"/></svg> {{ $nxM['t'] }}</a></b>

    @if(!$nxFallback)
        {{-- ستون‌های پدرهای سطح ۲ — RTL: اولی راست‌ترین، بعدی سمت چپش --}}
        <div class="nx-mega-subcols">
            @foreach($nxM['cols'] as $nxCol)
                @php $nxCut = array_slice($nxCol['kids'], 0, 6); @endphp
                <div class="nx-mega-subcol">
                    {{-- پدر سطح ۲ — bold‌تر از فرزندان --}}
                    <a class="nx-mega-par" href="{{ $nxCol['href'] }}">{{ $nxCol['t'] }}</a>
                    @if(count($nxCut))
                        <ul class="nx-mega-kids">
                            @foreach($nxCut as $nxSub)
                                <li><a href="{{ $nxSub['href'] }}">{{ $nxSub['t'] }}</a></li>
                            @endforeach
                            @if(count($nxCol['kids']) > 6)
                                <li><a class="nx-mega-kids-more" href="{{ $nxCol['href'] }}">همهٔ زیرشاخه‌های {{ $nxCol['t'] }} ←</a></li>
                            @endif
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    {{-- لینک پایانی «همهٔ …» این سرگروه --}}
    <div class="nx-mega-all"><a href="{{ $nxM['href'] }}">همهٔ {{ $nxM['t'] }} ←</a></div>
</div>
