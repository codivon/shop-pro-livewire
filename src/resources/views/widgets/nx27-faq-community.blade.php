{{-- ============================================================
    NexusTheme — NX-27 سوالات پرتکرار + جعبهٔ جامعه (آخرین سکشن)
    ------------------------------------------------------------
    مارک‌آپ عیناً index.html: گرید دوستونه؛ آکاردئون nx-acc (سوالات
    متداول فروشگاه یا دستی) + جعبهٔ nx-newsletter با دکمه‌ها و فرم
    خبرنامهٔ واقعی تم (پارشیال nexus-newsletter).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'سوالات پرتکرار', 'FAQ', '', '/faq', 'همه سوالات', false);
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(1, (int) nexus_copt($widget, 'count', 4) ?: 4);

    $nxFaqs = [];
    if ($nxSource === 'db') {
        foreach (nexus_widget_faqs($widget, $nxCount) as $nxFaq) {
            $nxFaqs[] = ['q' => $nxFaq->question ?? $nxFaq->title ?? '', 'a' => $nxFaq->answer ?? $nxFaq->content ?? ''];
        }
    }
    if (empty($nxFaqs)) {
        foreach (nexus_parse_lines(nexus_copt($widget, 'faq_text', '')) as $nxI => $nxLine) {
            if (empty($nxLine[0])) {
                continue;
            }
            $nxFaqs[] = ['q' => $nxLine[0], 'a' => $nxLine[1] ?? ''];
        }
    }
    $nxShowCommunity = nexus_copt($widget, 'show_community', 'yes') === 'yes';
@endphp
@if(count($nxFaqs) || $nxShowCommunity)
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="سوالات و جامعه">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}" style="display:grid;grid-template-columns:1.1fr .9fr;gap:22px">
            <div data-reveal>
                @include('front::partials.nx-widget-head', ['head' => $head])
                @if(count($nxFaqs))
                    @foreach($nxFaqs as $nxI => $nxFaq)
                        <div class="nx-acc{{ $nxI === 0 ? ' is-open' : '' }}">
                            <button class="nx-acc-btn">{{ $nxFaq['q'] }}<svg><use href="#i-chev-down"/></svg></button>
                            <div class="nx-acc-body"><div>{{ $nxFaq['a'] }}</div></div>
                        </div>
                    @endforeach
                @endif
            </div>
            @if($nxShowCommunity)
                <div data-reveal>
                    <div class="nx-newsletter" style="flex-direction:column;align-items:flex-start;height:100%;justify-content:center">
                        @if(trim((string) nexus_copt($widget, 'community_badge', '')) !== '')
                            <span class="nx-badge nx-badge--volt" style="width:max-content">{{ nexus_copt($widget, 'community_badge') }}</span>
                        @endif
                        <h3 style="font-size:20px;font-weight:900;margin-top:10px">{{ nexus_copt($widget, 'community_title') }}</h3>
                        @if(trim((string) nexus_copt($widget, 'community_desc', '')) !== '')
                            <p class="text-2" style="font-size:12.5px;line-height:2">{{ nexus_copt($widget, 'community_desc') }}</p>
                        @endif
                        <div class="flex g10 mt16">
                            @if(trim((string) nexus_copt($widget, 'cbtn1_text', '')) !== '')
                                <a href="{{ nexus_copt($widget, 'cbtn1_link', '#') }}" class="nx-btn nx-btn--primary"><svg width="17" height="17"><use href="#i-chat"/></svg> {{ nexus_copt($widget, 'cbtn1_text') }}</a>
                            @endif
                            @if(trim((string) nexus_copt($widget, 'cbtn2_text', '')) !== '')
                                <a href="{{ nexus_copt($widget, 'cbtn2_link', '#') }}" class="nx-btn nx-btn--outline"><svg width="17" height="17"><use href="#i-instagram"/></svg> {{ nexus_copt($widget, 'cbtn2_text') }}</a>
                            @endif
                        </div>
                        @if(nexus_copt($widget, 'show_newsletter', 'yes') === 'yes')
                            <div class="mt24" style="width:100%">
                                @include('front::partials.nexus-newsletter')
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
