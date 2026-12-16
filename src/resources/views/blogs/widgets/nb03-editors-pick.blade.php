{{-- ============================================================
    NexusTheme — NB-03 انتخاب سردبیر (سکشن «انتخاب سردبیر»)
    ------------------------------------------------------------
    مارک‌آپ عیناً: سربرگ + فلش‌های ناوبری + nx-rail از nx-post-card.
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'انتخاب سردبیر', 'EDITORS PICK', 'مطالبی که تیم تحریریه خواندنی‌تر دانست', '', '', false, true);
    $nxCount = max(2, (int) nexus_copt($widget, 'count', 6) ?: 6);
    $nxPosts = nexus_widget_posts($widget, ['count' => $nxCount]);
    $nxRailId = 'nbEditors' . ($widget->id ?? uniqid());
    $nxOpt = fn ($k, $d = 'yes') => nexus_copt($widget, $k, $d);
@endphp
@if(count($nxPosts))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="انتخاب سردبیر">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head, 'navId' => $nxRailId])
            <div class="nx-rail" id="{{ $nxRailId }}" data-reveal>
                @foreach($nxPosts as $nxPost)
                    @include('front::partials.blog-card', [
                        'post' => $nxPost,
                        'showCat' => $nxOpt('show_cat_badge') === 'yes',
                        'showViews' => $nxOpt('show_views') === 'yes',
                        'showReading' => $nxOpt('show_reading') === 'yes',
                        'showAuthor' => false,
                        'showExcerpt' => false,
                    ])
                @endforeach
            </div>
        </div>
    </section>
@endif
