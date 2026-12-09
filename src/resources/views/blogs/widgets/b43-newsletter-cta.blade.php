{{-- ============================================================
    VITRIN Theme — B-43 خبرنامه پایانی (از تخفیف‌ها جا نمان!)
    ------------------------------------------------------------
    مارک‌آپ دقیق blog-2.html — sec > wrap > newsletter > ntitle/ndesc/chips + nform
    فرم عضویت واقعی: AJAX به route('front.newsletter.subscribe') با ارقام فارسی
    گزینه‌ها: title, subtitle, button_text, placeholder,
              slot1..3_text/icon, mt, mb
    ============================================================ --}}
@php
    $attrs  = vitrin_section_attrs($widget);
    $vitTitle = trim($widget->option('title', '')) ?: 'از تخفیف‌ها جا نمان!';
    $vitSub = trim(vitrin_copt($widget, 'subtitle', ''));
    $vitBtn = trim(vitrin_copt($widget, 'button_text', '')) ?: 'عضویت';
    $vitPlaceholder = trim(vitrin_copt($widget, 'placeholder', '')) ?: 'ایمیل شما را وارد کنید...';
    $vitNlId = 'vit-nl-b43-' . ($widget->id ?? rand(1, 999));

    $vitChips = collect();
    for ($vitI = 1; $vitI <= 3; $vitI++) {
        $vitChipText = trim((string) $widget->option('slot' . $vitI . '_text', ''));
        if ($vitChipText === '') continue;
        $vitChips->push([
            'text' => $vitChipText,
            'icon' => (string) ($widget->option('slot' . $vitI . '_icon', '') ?: 'gift'),
        ]);
    }
@endphp
@if($vitTitle)
<section class="{{ $attrs['class'] }}" style="{{ $attrs['style'] }}">
    <div class="wrap">
        <div class="newsletter">
            <div>
                <div class="ntitle">{{ $vitTitle }}</div>
                @if($vitSub) <div class="ndesc">{{ $vitSub }}</div> @endif
                @if($vitChips->count())
                    <div class="row g8 mt16">
                        @foreach($vitChips as $vitChip)
                            <span class="chip chip-sm" style="background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.15);color:#fff"><svg class="ic ic14"><use href="#i-{{ $vitChip['icon'] }}"/></svg> {{ $vitChip['text'] }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
            <form id="{{ $vitNlId }}" action="{{ route('front.newsletter.subscribe') }}" method="POST" class="nform" data-vit-newsletter>
                @csrf
                <input class="inp" type="email" name="email" dir="ltr" placeholder="{{ $vitPlaceholder }}" required>
                <button class="btn btn-red" type="submit">{{ $vitBtn }}</button>
                <span class="vit-nl-msg fs11" style="display:none"></span>
            </form>
        </div>
    </div>
</section>
<script>
(function () {
    var vitForm = document.getElementById('{{ $vitNlId }}');
    if (!vitForm) return;
    vitForm.addEventListener('submit', function (vitE) {
        vitE.preventDefault();
        var vitMsg = vitForm.querySelector('.vit-nl-msg');
        var vitBtn = vitForm.querySelector('button');
        var vitFd = new FormData(vitForm);
        vitMsg.style.display = 'none';
        vitBtn.disabled = true;
        fetch(vitForm.action, {
            method: 'POST',
            body: vitFd,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
        }).then(function (vitR) { return vitR.json().then(function (vitJ) { return { ok: vitR.ok, j: vitJ }; }); })
        .then(function (vitRes) {
            vitBtn.disabled = false;
            vitMsg.style.display = 'inline';
            vitMsg.textContent = (vitRes.j && (vitRes.j.message || vitRes.j.msg)) || (vitRes.ok ? 'عضویت شما ثبت شد.' : 'خطا در ثبت عضویت.');
            vitMsg.style.color = vitRes.ok ? '#7cf2c0' : '#ffb3c1';
            if (vitRes.ok) vitForm.reset();
        })
        .catch(function () {
            vitBtn.disabled = false;
            vitMsg.style.display = 'inline';
            vitMsg.textContent = 'خطای شبکه؛ دوباره تلاش کنید.';
            vitMsg.style.color = '#ffb3c1';
        });
    });
})();
</script>
@endif
