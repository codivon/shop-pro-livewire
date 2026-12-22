@php /* فاز ۲۸ — یک سرگروه مگا (پنل دسته‌بندی‌ها): سرگروه سطح ۱ + پدرهای
سطح ۲ bold + فرزندان سطح ۳ زیر همان پدر. دریافت: $nxM */ @endphp
<div class="nx-mega-group">
    {{-- سطح ۱ — سرگروه پدر (پررنگ‌ترین ردیف) --}}
    <b><a href="{{ $nxM['href'] }}" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:8px"><svg width="16" height="16"><use href="#i-{{ $nxM['icon'] ?: 'grid' }}"/></svg> {{ $nxM['t'] }}</a></b>
    <ul>
        {{-- فاز ۲۶ — فرزندان سطح ۲ bold‌تر؛ سطح ۳ مستقیم زیر همان پدر --}}
        @foreach($nxM['cols'] as $nxCol)
            @php $nxCut = array_slice($nxCol['kids'], 0, 6); @endphp
            <li class="nx-mega-par">
                <a href="{{ $nxCol['href'] }}">{{ $nxCol['t'] }}</a>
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
            </li>
        @endforeach
        <li class="nx-mega-all"><a href="{{ $nxM['href'] }}">همهٔ {{ $nxM['t'] }} ←</a></li>
    </ul>
</div>
