{{-- ============================================================
    VITRIN Theme — b33-topic-hub — سه کارت موضوعی با لیست لینک
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitSlots = [];
            for ($i = 1; $i <= 3; $i++) {
                $vitSlots[] = [
                    'title' => vitrin_copt($widget, "slot{$i}_title", ''),
                    'icon' => vitrin_copt($widget, "slot{$i}_icon", 'star'),
                    'color' => ['soft-red', 'soft-violet', 'soft-green'][$i-1],
                    'cat' => vitrin_copt($widget, "slot{$i}_category", ''),
                ];
            }
            $vitLinkCount = max(1, (int) $widget->option('count', 3));
        @endphp
        {!! vitrin_section_head($widget, 'هاب‌های موضوعی', 'دسترسی سریع به کلکسیون مطالب هر موضوع', 'compass') !!}
        <div class="grid gc3">
            @foreach($vitSlots as $vitSlot)
                @php
                    $vitCatPosts = collect();
                    if ($vitSlot['cat']) {
                        $vitCat = \App\Models\Category::where('slug', $vitSlot['cat'])->first();
                        if ($vitCat) {
                            $vitCatPosts = $vitCat->post()->published()->limit($vitLinkCount)->get();
                        }
                    }
                @endphp
                <div class="card p20">
                    <div class="row g10 mb12">
                        <span class="sec-ico {{ $vitSlot['color'] }}"><svg class="ic ic18"><use href="#i-{{ $vitSlot['icon'] }}"/></svg></span>
                        <span class="fs15 fw9">{{ $vitSlot['title'] }}</span>
                    </div>
                    @foreach($vitCatPosts as $vitCP)
                        <a class="fitem" href="{{ vitrin_article_url($vitCP) }}">
                            <svg class="ic ic12 {{ explode('-', $vitSlot['color'])[1] }}"><use href="#i-chevl"/></svg>
                            {{ $vitCP->title }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</section>
