{{-- ============================================================
    VITRIN Theme — w18-newsletter — بخش خبرنامه بزرگ پایین صفحه
    بازنویسی فاز ۲۶۴ نسخهٔ ۳ بر اساس قالب خام blog-2.html / blog.html
    ============================================================ --}}
@php
    $attrs = vitrin_section_attrs($widget);
    $vitCustomClass = trim((string) vitrin_copt($widget, 'custom_class', ''));
@endphp
<section class="{{ $attrs['class'] }}{{ $vitCustomClass ? ' ' . $vitCustomClass : '' }}" style="{{ $attrs['style'] }}">
    <div class="{{ $attrs['wrap'] ? 'wrap' : 'wrap-w' }}">

        @php
            $vitTitle = trim((string) vitrin_copt($widget, 'title', 'از تخفیف‌ها جا نمان!'));
            $vitSub = trim((string) vitrin_copt($widget, 'subtitle', ''));
            $vitBtn = trim((string) vitrin_copt($widget, 'button_text', 'عضویت'));
            $vitPh = trim((string) vitrin_copt($widget, 'placeholder', 'ایمیل شما را وارد کنید...'));
            $vitChips = [
                vitrin_copt($widget, 'chip1_text', 'هدیه‌ها'),
                vitrin_copt($widget, 'chip2_text', 'کد تخفیف'),
                vitrin_copt($widget, 'chip3_text', 'حراج فصل'),
            ];
            $vitChipIcons = ['gift', 'tag', 'percent'];
        @endphp
        <div class="newsletter">
            <div>
                <div class="ntitle">{{ $vitTitle }}</div>
                @if($vitSub)<div class="ndesc">{{ $vitSub }}</div>@endif
                <div class="row g8 mt16">
                    @foreach($vitChips as $vitIdx => $vitChip)
                        @if($vitChip)
                            <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff">
                                <svg class="ic ic14"><use href="#i-{{ $vitChipIcons[$vitIdx] }}"/></svg> {{ $vitChip }}
                            </span>
                        @endif
                    @endforeach
                </div>
            </div>
            <form action="{{ route('front.newsletter.subscribe') }}" method="POST" class="nform">
                @csrf
                <input class="inp" name="email" type="email" placeholder="{{ $vitPh }}" required>
                <button class="btn btn-red" type="submit">{{ $vitBtn }}</button>
            </form>
        </div>
    </div>
</section>
