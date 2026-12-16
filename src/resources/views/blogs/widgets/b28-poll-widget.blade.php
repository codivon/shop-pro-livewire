{{-- ============================================================
    NexusTheme — b28-poll-widget — ویجت نظرسنجی واقعی با رأی‌گیری AJAX
    زبان طراحی NEXSU: کارت nx-card + گزینه‌های نوار نتایج nxb-pollrow با
    fill/percent. منطق قدیمی عیناً حفظ شده: x-data vitPoll +
    route front.blog.poll.vote + کوکی vit_poll_* + data-poll + data-widget-id.
    فاز ۲۶۸ — منبع گزینه‌ها (دستی/دسته‌بندی) + ذخیره رأی + نمایش نتایج
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $vitCustomClass = trim((string) nexus_copt($widget, 'custom_class', ''));

    $vitTitle = trim((string) nexus_copt($widget, 'title', ''));
    $vitShowTitle = nexus_copt($widget, 'show_title', 'yes') === 'yes';
    $vitSub = trim((string) nexus_copt($widget, 'subtitle', ''));
    $vitQuestion = trim((string) nexus_copt($widget, 'question', ''));
    $vitSource = trim((string) nexus_copt($widget, 'poll_source', 'manual'));
    $vitShowPct = $widget->option('show_percent', 'yes') === 'yes';
    $vitIcon = trim((string) nexus_copt($widget, 'icon', 'target'));

    $vitParsed = [];
    if ($vitSource === 'categories') {
        $vitPollOpt = $widget->options->where('key', 'poll_categories')->first();
        $vitCatIds = $vitPollOpt ? $vitPollOpt->categories->pluck('id')->toArray() : [];
        if (!empty($vitCatIds)) {
            $vitCats = \App\Models\Category::whereIn('id', $vitCatIds)->get();
            foreach ($vitCats as $vitCat) {
                $vitParsed[] = ['id' => 'cat_' . $vitCat->id, 'label' => $vitCat->title];
            }
        }
    }

    if (empty($vitParsed)) {
        $vitRaw = trim((string) nexus_copt($widget, 'poll_options', ''));
        $vitLines = array_filter(array_map('trim', explode("\n", $vitRaw)));
        foreach ($vitLines as $vitLine) {
            $vitParts = explode('|', $vitLine, 2);
            $vitLabel = trim($vitParts[0]);
            if ($vitLabel === '') continue;
            $vitParsed[] = ['id' => 'm_' . md5($vitLabel), 'label' => $vitLabel];
        }
    }

    $vitResults = [];
    $vitResultsRaw = (string) $widget->option('poll_results', '');
    if ($vitResultsRaw !== '') {
        $vitDecoded = json_decode($vitResultsRaw, true);
        if (is_array($vitDecoded)) { $vitResults = $vitDecoded; }
    }
    $vitTotal = 0;
    foreach ($vitParsed as $vitOpt) {
        $vitTotal += (int) ($vitResults[$vitOpt['id']] ?? 0);
    }

    $vitVoted = isset($_COOKIE['vit_poll_' . $widget->id]) ? true : false;

    /* نگاشت آیکون‌های قدیمی به اسپرایت nx */
    $vitIconMap = ['target' => 'percent', 'poll' => 'percent', 'chart' => 'trend', 'trend' => 'trend', 'zap' => 'zap'];
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">

        @if(!empty($vitParsed))
        <div class="nxb-wfull" data-poll data-widget-id="{{ $widget->id }}" x-data="vitPoll({{ json_encode(['options' => $vitParsed, 'results' => $vitResults, 'total' => $vitTotal, 'voted' => $vitVoted]) }})">
            @if($vitShowTitle && $vitTitle !== '')
                <div class="nx-wsec-head">
                    <div class="nx-wsec-head-title">
                        <svg width="18" height="18"><use href="#i-{{ $vitIconMap[$vitIcon] ?? 'percent' }}"/></svg>
                        <h2>{{ $vitTitle }}@if($vitSub)<span class="nx-wsec-sub">{{ $vitSub }}</span>@endif</h2>
                    </div>
                    <span class="nx-badge nx-badge--volt" x-show="!voted">رأی شما ثبت می‌شود</span>
                    <span class="nx-badge nx-badge--green" x-show="voted" x-cloak>رأی شما ثبت شد</span>
                </div>
            @endif
            @if($vitQuestion)
                <div class="nxb-poll-q">{{ $vitQuestion }}</div>
            @endif

            <div class="nx-card nx-card-pad" x-show="!voted">
                @foreach($vitParsed as $vitIdx => $vitOpt)
                    <button class="nxb-pollrow{{ $loop->last ? '' : ' nxb-mb' }}" @click="vote('{{ $vitOpt['id'] }}')">
                        <span>{{ $vitOpt['label'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="nx-card nx-card-pad" x-show="voted" x-cloak>
                <template x-for="(opt, idx) in options" :key="opt.id">
                    <div class="nxb-pollrow is-result" :class="idx === options.length - 1 ? '' : 'nxb-mb'">
                        <span class="fill" :style="'width:' + pct(opt.id) + '%'"></span>
                        <span x-text="opt.label"></span>
                        @if($vitShowPct)
                            <span class="nxb-poll-pct" x-text="faNum(pct(opt.id)) + '٪'"></span>
                        @endif
                    </div>
                </template>
                <div class="nxb-poll-total">مجموع رأی‌ها: <span x-text="faNum(total)"></span></div>
            </div>
        </div>
        @endif
    </div>
</section>
<script>
    function vitPoll(data) {
        return {
            options: data.options,
            results: data.results,
            total: data.total,
            voted: data.voted,
            pct(id) {
                if (this.total === 0) return 0;
                return Math.round((this.results[id] || 0) / this.total * 100);
            },
            faNum(n) {
                return String(n).replace(/[0-9]/g, function (d) { return String.fromCharCode(1776 + parseInt(d)); });
            },
            vote(optionId) {
                fetch('{{ route("front.blog.poll.vote", ["widget" => $widget->id]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ option_id: optionId })
                }).then(function (r) { return r.json(); }).then(function (res) {
                    if (res.success) {
                        this.results = res.results;
                        this.total = res.total;
                        this.voted = true;
                        document.cookie = 'vit_poll_{{ $widget->id }}=1;max-age=31536000;path=/';
                    }
                }.bind(this)).catch(function () {}.bind(this));
            }
        };
    }
</script>
