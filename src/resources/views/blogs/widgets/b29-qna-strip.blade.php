{{-- ============================================================
    NexusTheme — b29-qna-strip — کارت‌های پرسش و پاسخ
    زبان طراحی NEXSU: آکاردئون/کارت Q&A قالب — nx-acc قالب
    ([data-acc] + nx-acc-btn + nx-acc-body؛ خودکار فعال در main.js).
    منطق قدیمی حفظ شده: nexus_widget_faqs + grid_cols.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitFaqs = nexus_widget_faqs($widget, max(1, (int) $widget->option('count', 2)));
    $vitCols = (int) $widget->option('grid_cols', 2);

    $head = nexus_head_data($widget, 'پرسش و پاسخ خوانندگان', 'پاسخ کارشناسان به سوال‌های پرتکرار', 'chat');
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if($head)
            <div class="nx-wsec-head">
                <div class="nx-wsec-head-title">
                    <svg width="18" height="18"><use href="#i-{{ $head['icon'] ?: 'chat' }}"/></svg>
                    <h2>{{ $head['title'] }}@if(trim((string) $head['subtitle']) !== '')<span class="nx-wsec-sub">{{ $head['subtitle'] }}</span>@endif</h2>
                </div>
                @if(trim((string) $head['link']) !== '')
                    <a class="nx-wsec-more" href="{{ $head['link'] }}">{{ $head['link_text'] }} <svg width="14" height="14"><use href="#i-chev-left"/></svg></a>
                @endif
            </div>
        @endif
        @if($vitFaqs->count())
            <div data-acc class="nxb-grid nxb-grid-{{ $vitCols }}">
                @foreach($vitFaqs as $vitFaq)
                    <div class="nx-acc{{ $loop->first ? ' is-open' : '' }}">
                        <button class="nx-acc-btn" type="button">{{ $vitFaq->question }}<svg width="15" height="15"><use href="#i-chev-down"/></svg></button>
                        <div class="nx-acc-body"><div>{{ $vitFaq->answer }}</div></div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
