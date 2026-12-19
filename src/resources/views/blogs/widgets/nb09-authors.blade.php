{{-- ============================================================
    NexusTheme — NB-09 نویسندگان مجله (کارت‌های نویسنده)
    فاز ۲۳ — گرید کارت‌های نویسنده: آواتار حرفی/تصویری + نام کامل +
    نقش + شمارش مقالهٔ منتشرشده + لینک به آرشیو نویسنده (?profile=).
    منبع: نویسندگان واقعی مقالات منتشرشده یا فهرست دستی «نام | نقش | لینک».
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'نویسندگان و کارشناسان', 'AUTHORS', 'چهره‌های پشت بررسی‌ها، تست‌ها و راهنماهای خرید', '', '');
    $nxSource = (string) nexus_copt($widget, 'source', 'db');
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 4) ?: 4);
    $nxCols = max(2, (int) nexus_copt($widget, 'cols', 4) ?: 4);
    $nxShowCount = nexus_copt($widget, 'show_count', 'yes') === 'yes';
    $nxRoleLabel = trim((string) nexus_copt($widget, 'role_label', 'نویسنده و کارشناس'));

    $vitAuthors = collect();
    if ($nxSource === 'db') {
        $vitAuthors = \App\Models\Admin::query()
            ->whereHas('posts', fn ($q) => $q->published())
            ->withCount(['posts' => fn ($q) => $q->published()])
            ->orderByDesc('posts_count')
            ->take($nxCount)
            ->get()
            ->map(fn ($vitAdm) => [
                'name'  => $vitAdm->full_name ?: ($vitAdm->username ?: 'نویسنده'),
                'role'  => $nxRoleLabel,
                'count' => (int) ($vitAdm->posts_count ?? 0),
                'link'  => $vitAdm->username ? route('front.articles.index', ['profile' => $vitAdm->username]) : null,
                'letter' => mb_substr(($vitAdm->full_name ?: $vitAdm->username ?: 'ن'), 0, 1),
                'image' => $vitAdm->image ? nexus_img($vitAdm->image, 96, 96) : null,
                'id'    => $vitAdm->id,
            ]);
    } else {
        /* فهرست دستی — هر خط: نام | نقش | لینک */
        foreach (preg_split('/\r\n|\r|\n/u', (string) nexus_copt($widget, 'manual_text', '')) as $vitLine) {
            $vitParts = array_map(fn ($p) => trim($p), explode('|', $vitLine));
            if (($vitParts[0] ?? '') === '') {
                continue;
            }
            $vitAuthors->push([
                'name'   => $vitParts[0],
                'role'   => $vitParts[1] ?? $nxRoleLabel,
                'count'  => null,
                'link'   => $vitParts[2] ?? null,
                'letter' => mb_substr($vitParts[0], 0, 1),
                'image'  => null,
                'id'     => $vitAuthors->count() + 1,
            ]);
            if ($vitAuthors->count() >= $nxCount) {
                break;
            }
        }
    }
@endphp
@if(count($vitAuthors))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="نویسندگان مجله">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-authors nx-authors-{{ $nxCols }}" data-reveal>
                @foreach($vitAuthors as $vitAuthor)
                    @if(!empty($vitAuthor['link']))
                        <a class="nx-author" href="{{ $vitAuthor['link'] }}">
                            <span class="nxb-av nx-author-av" style="background:{{ nexus_avatar_color((object) ['id' => $vitAuthor['id']]) }}">
                                @if($vitAuthor['image'])
                                    <img src="{{ $vitAuthor['image'] }}" alt="{{ $vitAuthor['name'] }}" loading="lazy">
                                @else
                                    {{ $vitAuthor['letter'] }}
                                @endif
                            </span>
                            <span class="nx-author-body">
                                <span class="nx-author-name">{{ $vitAuthor['name'] }}</span>
                                <span class="nx-author-role">{{ $vitAuthor['role'] }}</span>
                                @if($nxShowCount && $vitAuthor['count'] !== null)
                                    <span class="nx-author-cnt nx-num">{{ nexus_fa_num($vitAuthor['count']) }} مقالهٔ منتشرشده</span>
                                @endif
                            </span>
                            <span class="nx-topic-arrow"><svg width="14" height="14"><use href="#i-arrow-left"/></svg></span>
                        </a>
                    @else
                        <div class="nx-author">
                            <span class="nxb-av nx-author-av" style="background:{{ nexus_avatar_color((object) ['id' => $vitAuthor['id']]) }}">
                                @if($vitAuthor['image'])
                                    <img src="{{ $vitAuthor['image'] }}" alt="{{ $vitAuthor['name'] }}" loading="lazy">
                                @else
                                    {{ $vitAuthor['letter'] }}
                                @endif
                            </span>
                            <span class="nx-author-body">
                                <span class="nx-author-name">{{ $vitAuthor['name'] }}</span>
                                <span class="nx-author-role">{{ $vitAuthor['role'] }}</span>
                                @if($nxShowCount && $vitAuthor['count'] !== null)
                                    <span class="nx-author-cnt nx-num">{{ nexus_fa_num($vitAuthor['count']) }} مقالهٔ منتشرشده</span>
                                @endif
                            </span>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>
@endif
