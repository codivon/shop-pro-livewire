{{-- ============================================================
    VITRIN Theme — b28-poll-widget — ویجت نظرسنجی واقعی با رأی‌گیری AJAX
    فاز ۲۶۸ — منبع گزینه‌ها (دستی/دسته‌بندی) + ذخیره رأی + نمایش نتایج
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', ''));
            $vitShowTitle = vitrin_copt($widget, 'show_title', 'yes') === 'yes';
            $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
            $vitQuestion = trim((string) vitrin_copt($widget, 'question', ''));
            $vitSource = trim((string) vitrin_copt($widget, 'poll_source', 'manual'));
            $vitShowPct = $widget->option('show_percent', 'yes') === 'yes';
            $vitIcon = trim((string) vitrin_copt($widget, 'icon', 'target'));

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
                $vitRaw = trim((string) vitrin_copt($widget, 'poll_options', ''));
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
        @endphp
        @if(!empty($vitParsed))
        <div class="wfull" data-poll data-widget-id="{{ $widget->id }}" x-data="vitPoll({{ json_encode(['options' => $vitParsed, 'results' => $vitResults, 'total' => $vitTotal, 'voted' => $vitVoted]) }})">
            @if($vitShowTitle && $vitTitle !== '')
                <div class="row between wrap-f g14 mb12">
                    <div class="row g10">
                        <span class="sec-ico soft-orange"><svg class="ic ic18"><use href="#i-{{ $vitIcon }}"/></svg></span>
                        <div>
                            <h2 class="sec-title">{{ $vitTitle }}</h2>
                            @if($vitSub)<div class="sec-sub">{{ $vitSub }}</div>@endif
                        </div>
                    </div>
                    <span class="badge b-soft-ink" x-show="!voted">رأی شما ثبت می‌شود</span>
                    <span class="badge b-soft-green" x-show="voted" x-cloak>رأی شما ثبت شد</span>
                </div>
            @endif
            @if($vitQuestion)
                <div class="fs14 fw8 mb12">{{ $vitQuestion }}</div>
            @endif

            <div x-show="!voted">
                @foreach($vitParsed as $vitIdx => $vitOpt)
                    <button class="pollrow{{ $loop->last ? '' : ' mb8' }}" @click="vote('{{ $vitOpt['id'] }}')">
                        <span>{{ $vitOpt['label'] }}</span>
                    </button>
                @endforeach
            </div>

            <div x-show="voted" x-cloak>
                <template x-for="(opt, idx) in options" :key="opt.id">
                    <div class="pollrow" :class="idx === options.length - 1 ? '' : 'mb8'">
                        <span class="fill" :style="'width:' + pct(opt.id) + '%'"></span>
                        <span x-text="opt.label"></span>
                        @if($vitShowPct)
                            <span class="pct" x-text="faNum(pct(opt.id)) + '٪'"></span>
                        @endif
                    </div>
                </template>
                <div class="fs11 sub mt8">مجموع رأی‌ها: <span x-text="faNum(total)"></span></div>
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
