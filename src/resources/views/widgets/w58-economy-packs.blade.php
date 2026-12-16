{{-- ============================================================
    NexusTheme — W-58 پک‌های اقتصادی (زبان طراحی NEXSU)
    ------------------------------------------------------------
    مارک‌آپ:  سربرگ nx-wsec-head + گرید nx-wgrid-3 با کارت‌های
              nx-card (عنوان/توضیح + تصویر پک + دکمهٔ nx-btn--danger).
    داده:     nexus_widget_banners($widget) — هر بنر = یک پک:
              title/description/image/link. قیمت و درصد تخفیف مارک‌آپ قالب
              دادهٔ واقعی ندارند و حذف شدند؛ تصویر دوم به بعد وجود ندارد
              (بنر تک‌تصویر است) و زنجیره به همان یک تصویر ساده می‌شود.
    فال‌بک:   گروه بنر خالی → ۳ کارت پک نمونهٔ قالب با همان مارک‌آپ کارت.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitBanners = nexus_widget_banners($widget);
    $head = nexus_head_data($widget, 'پک‌های اقتصادی', 'با خرید ترکیبی، هر بار بیشتر صرفه‌جویی کن', 'package');

    /* فال‌بک محتوایی — گروه بنر خالی → ۳ پک نمونه؛
       آبجکت‌های ثابت با همان فیلدهای Banner تا حلقه دست‌نخورده بماند */
    if ($vitBanners->isEmpty()) {
        $vitBanners = collect([
            (object) ['title' => 'پک موبایل کامل', 'description' => 'آیفون ۱۷ + ردمی A5 + گلس و قاب', 'image' => 'themes/NexusTheme/img/hero-rig.jpg', 'link' => ''],
            (object) ['title' => 'پک همراه اقتصادی', 'description' => 'گلکسی A08 + ردمی A5 برای زوج‌ها', 'image' => 'themes/NexusTheme/img/hero-rig.jpg', 'link' => ''],
            (object) ['title' => 'پک خانواده', 'description' => 'گلکسی A07 + رنسو R220 برای همه اعضای خانه', 'image' => 'themes/NexusTheme/img/hero-rig.jpg', 'link' => ''],
        ]);
    }
@endphp
@if(count($vitBanners))
    <section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
      <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
        @if($head)
          <div class="nx-wsec-head" data-reveal>
            <div class="nx-wsec-head-title">
              <svg width="18" height="18"><use href="#i-{{ $head['icon'] }}"/></svg>
              <div>
                <h2>{{ $head['title'] }}</h2>
                @if(trim((string) $head['subtitle']) !== '')
                  <span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>
                @endif
              </div>
            </div>
            @if(trim((string) $head['link']) !== '')
              <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-arrow-left"/></svg></a>
            @endif
          </div>
        @endif
        <div class="nx-wgrid nx-wgrid-3" data-reveal>
          @foreach($vitBanners as $banner)
            <div class="nx-card nx-card-pad" style="display:flex;flex-direction:column;gap:12px">
              <div>
                @if(trim((string) $banner->title) !== '')
                  <div style="font-size:13.5px;font-weight:800;line-height:1.7">{{ $banner->title }}</div>
                @endif
                @if(trim((string) $banner->description) !== '')
                  <div style="font-size:11.5px;color:var(--text-2);font-weight:600;line-height:1.9;margin-top:4px">{{ $banner->description }}</div>
                @endif
              </div>
              @if($banner->image)
                <div class="flex g8">
                  <img class="nx-wpack-img" style="width:64px;height:64px"
                       src="{{ nexus_img($banner->image, 1280, 1280) }}" loading="lazy" decoding="async"
                       alt="{{ $banner->title ?: 'پک اقتصادی' }}">
                </div>
              @endif
              <div class="flex jbc" style="margin-top:auto">
                <a class="nx-btn nx-btn--danger nx-btn--sm" href="{{ $banner->link ?: '#' }}">خرید پک</a>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </section>
@endif
