{{-- ویجت خدمات (W-14 قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $sevices_sliders = $variables['sevices_sliders'];
    $vitSofts = ['soft-green', 'soft-red', 'soft-gold', 'soft-teal', 'soft-orange', 'soft-violet'];
@endphp
@if(count($sevices_sliders))
    <section class="sec reveal">
      <div class="wrap">
        <div class="grid gc5">
          @foreach($sevices_sliders->take(10) as $vitSvc)
            <a href="{{ $vitSvc->link ?: '#' }}" class="svc">
              <span class="ico {{ $vitSofts[$loop->index % count($vitSofts)] }}">
                @if($vitSvc->image)
                  <img src="{{ asset($vitSvc->image) }}" alt="{{ $vitSvc->title }}" loading="lazy" style="width:22px;height:22px;object-fit:contain">
                @else
                  <svg class="ic ic20"><use href="#i-shield"/></svg>
                @endif
              </span>
              <span class="t1">{{ $vitSvc->title }}</span>
            </a>
          @endforeach
        </div>
      </div>
    </section>
@endif
