{{-- ویجت همکاران/لوگوها (ریل قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $coworker_sliders = $variables['coworker_sliders'];
@endphp
@if(count($coworker_sliders))
    <section class="sec reveal">
      <div class="wrap">
        <div class="rail pw-6" data-rail data-rail-scope>
          <div class="rail-track">
            @foreach($coworker_sliders as $vitCoworker)
              <a class="brandcard" href="{{ $vitCoworker->link ?: '#' }}" title="{{ $vitCoworker->title }}">
                @if($vitCoworker->image)
                  <img src="{{ asset($vitCoworker->image) }}" alt="{{ $vitCoworker->title }}" loading="lazy" style="max-height:44px;object-fit:contain">
                @else
                  <span class="bname">{{ $vitCoworker->title }}</span>
                @endif
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
