{{-- ویجت برندها (W-06 قالب ویترین) --}}
@php
    $variables = get_widget($widget);
    $brands = $variables['index_middle_brands'];
@endphp
@if(count($brands))
    <section class="sec reveal">
      <div class="wrap">
        <div class="rail pw-6" data-rail data-rail-scope>
          <div class="rail-track">
            @foreach($brands as $brand)
              @php
                  $vitBrandName = $brand->name_fa ?? $brand->name;
                  $vitBrandChar = mb_strtoupper(mb_substr(trim((string) $vitBrandName), 0, 1));
                  $vitBrandHasImg = false;
                  if (!empty($brand->image)) {
                      $vitBrandHasImg = @is_file(public_path(ltrim((string) $brand->image, '/')));
                  }
              @endphp
              <a class="brandcard" href="{{ route('front.brands.show', $brand->slug) }}" title="{{ $vitBrandName }}">
                @if($vitBrandHasImg)
                  <img src="{{ asset($brand->image) }}" alt="{{ $vitBrandName }}" loading="lazy" decoding="async">
                  <span class="bname">{{ $vitBrandName }}</span>
                @else
                  <span class="avatar av-48" style="background:var(--red-soft);color:var(--red)">{{ $vitBrandChar }}</span>
                  <span class="bname">{{ $vitBrandName }}</span>
                @endif
              </a>
            @endforeach
          </div>
        </div>
      </div>
    </section>
@endif
