{{-- ============================================================
    NexusTheme — NB-08 موضوعات داغ مجله (کارت‌های موضوعی)
    فاز ۲۳ — گرید کارت‌های موضوع: هر کارت = آیکون + عنوان موضوع +
    شمارش مقاله + آخرین مقالهٔ موضوع + فلش. منبع: دسته‌های واقعی مجله
    (postcat) یا فهرست دستی «عنوان | لینک | توضیح».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'موضوعات داغ مجله', 'HOT TOPICS', 'از راهنمای خرید تا تورنمنت؛ هر موضوع یک ایستگاه کامل', route('front.articles.index'), '');
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxCols = max(2, (int) nexus_copt($widget, 'cols', 3) ?: 3);
    $nxShowCount = nexus_copt($widget, 'show_count', 'yes') === 'yes';
    $nxShowLatest = nexus_copt($widget, 'show_latest', 'yes') === 'yes';

    /* آیکون/تُن چرخشی کارت‌ها — از اسپرایت nx */
    $vitIcons = ['i-cpu', 'i-monitor', 'i-gamepad', 'i-keyboard', 'i-drive', 'i-headset', 'i-rocket', 'i-sparkles'];
    $vitTones = ['', 'nxb-ton--amber', 'nxb-ton--magenta', 'nxb-ton--cyan', 'nxb-ton--green', '', 'nxb-ton--magenta', 'nxb-ton--cyan'];

    $vitTopics = collect();
    if ($nxSource === 'db') {
        $vitCats = \App\Models\Category::query()
            ->where('type', 'postcat')
            ->whereHas('post', fn ($q) => $q->published())
            ->withCount(['post' => fn ($q) => $q->published()])
            ->orderByDesc('post_count')
            ->take($nxCount)
            ->get();

        foreach ($vitCats as $vitCat) {
            $vitLatest = null;
            if ($nxShowLatest) {
                $vitLatest = \App\Models\Post::query()
                    ->published()
                    ->whereHas('categories', fn ($q) => $q->where('categories.id', $vitCat->id))
                    ->latest()
                    ->first();
            }
            $vitTopics->push([
                'title'  => $vitCat->title,
                'link'   => route('front.articles.index', ['cat' => $vitCat->slug]),
                'count'  => (int) ($vitCat->post_count ?? 0),
                'latest' => $vitLatest?->title,
                'latest_link' => $vitLatest ? route('front.articles.show', ['slug' => $vitLatest->slug]) : null,
                'note'   => '',
            ]);
        }

        /* فالبک — دسته‌های مجله هنوز مقاله‌ای ندارند ⇒ فهرست دستی رندر شود
           تا کارت‌های موضوع هرگز خالی نمانند */
        if ($vitTopics->isEmpty()) {
            $nxSource = 'manual';
        }
    }
    if ($nxSource === 'manual') {
        /* فهرست دستی — هر خط: عنوان | لینک | توضیح کوتاه */
        foreach (preg_split('/\r\n|\r|\n/u', (string) nexus_copt($widget, 'manual_text', '')) as $vitLine) {
            $vitParts = array_map(fn ($p) => trim($p), explode('|', $vitLine));
            if (($vitParts[0] ?? '') === '') {
                continue;
            }
            $vitTopics->push([
                'title'  => $vitParts[0],
                'link'   => $vitParts[1] ?? route('front.articles.index'),
                'count'  => null,
                'latest' => null,
                'latest_link' => null,
                'note'   => $vitParts[2] ?? '',
            ]);
            if ($vitTopics->count() >= $nxCount) {
                break;
            }
        }
    }
@endphp
@if(count($vitTopics))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="موضوعات داغ مجله">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-topics nx-topics-{{ $nxCols }}" data-reveal>
                @foreach($vitTopics as $vitTopic)
                    <a class="nx-topic" href="{{ $vitTopic['link'] }}">
                        <span class="nx-topic-num nx-num">{{ nexus_fa_num(str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT)) }}</span>
                        <span class="nx-topic-ico {{ $vitTones[$loop->index % 8] }}"><svg width="19" height="19"><use href="#{{ $vitIcons[$loop->index % 8] }}"/></svg></span>
                        <span class="nx-topic-body">
                            <span class="nx-topic-t">{{ $vitTopic['title'] }}</span>
                            @if($nxShowCount && $vitTopic['count'] !== null)
                                <span class="nx-topic-cnt nx-num">{{ nexus_fa_num($vitTopic['count']) }} مقاله</span>
                            @elseif($vitTopic['note'] !== '')
                                <span class="nx-topic-cnt">{{ $vitTopic['note'] }}</span>
                            @endif
                            @if($nxShowLatest && $vitTopic['latest'])
                                <span class="nx-topic-latest">{{ $vitTopic['latest'] }}</span>
                            @endif
                        </span>
                        <span class="nx-topic-arrow"><svg width="15" height="15"><use href="#i-arrow-left"/></svg></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
