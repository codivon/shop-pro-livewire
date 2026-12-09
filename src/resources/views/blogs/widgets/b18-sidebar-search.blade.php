{{-- ============================================================
    VITRIN Theme — B-18 جستجوی مجله (Sidebar Search)
    ------------------------------------------------------------
    مارک‌آپ: blog.html قالب — swidget > stitle + inp + pos-abs icon
    داده:    فرم جستجوی مقالات
    آپشن‌ها: title, bg_style, bg_custom, mt, mb, placeholder,
    icon_color, search_scope
    ============================================================ --}}
@php
    $vitPlaceholder = $widget->option('placeholder', 'مثلاً: خرید گوشی اقساطی');
    $vitIconColor = $widget->option('icon_color', 'red');
    $vitScope = $widget->option('search_scope', 'all');
    $vitTitle = trim($widget->option('title', '')) ?: 'جستجو در مجله';
    $vitAction = $vitScope === 'category' && request('cat')
        ? route('front.blog.index', ['cat' => request('cat')])
        : route('front.blog.index');
@endphp
<div class="swidget">
    <div class="stitle"><svg class="ic ic16 {{ $vitIconColor }}"><use href="#i-search"/></svg> {{ $vitTitle }}</div>
    <form action="{{ $vitAction }}" method="GET" class="pos-rel">
        @if(request('cat')) <input type="hidden" name="cat" value="{{ request('cat') }}"> @endif
        <input class="inp" style="padding-inline-start:42px" name="q" value="{{ request('q', '') }}" placeholder="{{ $vitPlaceholder }}">
        <button type="submit" class="pos-abs" style="top:14px;inset-inline-start:14px;background:none;border:0;padding:0;cursor:pointer;color:var(--sub)">
            <svg class="ic ic18"><use href="#i-search"/></svg>
        </button>
    </form>
</div>
