{{-- ============================================================
    NexusTheme — b01-featured-hero — بنر قهرمان صفحه با کارت اصلی + مینی
    زبان طراحی NEXSU: nx-post-hero قالب (blog.html [NB-003]) برای کارت
    اصلی و مینی‌های کناری (نمای دوستونی feat با گرید nxb-feat).
    منطق قدیمی حفظ شده: nexus_section_attrs / nexus_widget_posts /
    گزینه‌های count و mini_count و show_cat_badge / nexus_article_url.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @php
            $vitHeroPosts = nexus_widget_posts($widget, ['count' => max(1, (int) $widget->option('count', 1)) + max(0, (int) $widget->option('mini_count', 2))]);
            $vitMain = $vitHeroPosts->first();
            $vitMinis = $vitHeroPosts->slice(1, (int) $widget->option('mini_count', 2));
            $vitShowCat = $widget->option('show_cat_badge', 'yes') === 'yes';
        @endphp
        @if($vitMain)
            <div class="nxb-feat">
                <a href="{{ nexus_article_url($vitMain) }}" class="nx-post-hero nxb-feat-main">
                    <img src="{{ $vitMain->image ? nexus_img($vitMain->image, 800, 800) : theme_asset('img/blog-1.jpg') }}" alt="{{ $vitMain->title }}">
                    <div>
                        @if($vitShowCat)
                            <div class="flex g8" style="flex-wrap:wrap">
                                @foreach($vitMain->categories->take(2) as $vitCat)
                                    <span class="nx-badge nx-badge--volt" style="width:max-content">{{ $vitCat->title }}</span>
                                @endforeach
                            </div>
                        @endif
                        <h2 class="nxb-feat-title">{{ $vitMain->title }}</h2>
                        <div class="nxb-feat-meta">
                            @php $vitAuthor = $vitMain->author ?? $vitMain->admin; @endphp
                            <span><svg width="13" height="13"><use href="#i-user"/></svg> {{ $vitAuthor->full_name ?? '' }}</span>
                            <span><svg width="13" height="13"><use href="#i-clock"/></svg> {{ nexus_fa_num(nexus_reading_min($vitMain)) }} دقیقه</span>
                            <span><svg width="13" height="13"><use href="#i-eye"/></svg> {{ nexus_views_fmt((int)($vitMain->view ?? 0)) }}</span>
                        </div>
                    </div>
                </a>
                @if($vitMinis->count())
                    <div class="nxb-feat-side">
                        @foreach($vitMinis as $vitMini)
                            <a href="{{ nexus_article_url($vitMini) }}" class="nx-post-hero nxb-feat-mini">
                                <img src="{{ $vitMini->image ? nexus_img($vitMini->image, 320, 320) : theme_asset('img/blog-2.jpg') }}" alt="{{ $vitMini->title }}">
                                <div>
                                    <div class="nxb-feat-mini-t">{{ $vitMini->title }}</div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</section>
