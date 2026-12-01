{{-- ============================================================
    VITRIN Theme — جعبهٔ خبرنامهٔ تم
    ------------------------------------------------------------
    پوستهٔ قالب ویترین (W-18) دور کامپوننت لایووایر خبرنامه
    (<livewire:vitrin-newsletter-box />). خود کامپوننت با کلاس‌های
    بوت‌استرپ قدیمی رندر می‌شود؛ این پارشیال آن را هم‌شکل قالب
    می‌کند (در بستر تیرهٔ .newsletter و بستر روشنِ سایدبار).
    استفاده: @include('front::partials.vitrin-newsletter')
    ============================================================ --}}
<div class="vit-nl">
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:vitrin-newsletter-box />
    @else
        {{-- گارد: پکیج لایووایر نصب نیست — فرم استاتیک خبرنامه با روت واقعی --}}
        <form action="{{ route('front.newsletter.subscribe') }}" method="post">
            @csrf
            <input type="text" name="contact" class="inp" placeholder="ایمیل یا شماره موبایل شما..." aria-label="ایمیل یا شماره موبایل برای خبرنامه">
            <button class="btn btn-red" type="submit">عضویت</button>
        </form>
    @endif
</div>
@once
    <style>
        .vit-nl { position: relative; z-index: 2; width: 100%; }
        .vit-nl form { display: flex; gap: 8px; width: 100%; margin: 0; flex-wrap: wrap; }
        .vit-nl input[name="contact"] {
            flex: 1 1 auto; min-width: 0; margin: 0; font: inherit; font-size: 12.5px; outline: none;
            border-radius: 12px; padding: 11px 14px;
            background: var(--soft); border: 1px solid var(--line); color: var(--ink);
        }
        .vit-nl input[name="contact"]::placeholder { color: var(--sub); }
        .vit-nl input[name="contact"]:focus { border-color: var(--red); }
        /* بستر تیرهٔ ویجت W-18 (.newsletter): ورودی شفاف سفید مطابق قالب */
        .newsletter .vit-nl input[name="contact"] {
            background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.14); color: #fff;
        }
        .newsletter .vit-nl input[name="contact"]::placeholder { color: rgba(255,255,255,0.45); }
        .vit-nl button {
            border: 0; cursor: pointer; font: inherit; font-size: 12.5px; font-weight: 800;
            color: #fff; background: var(--grad-red); border-radius: 12px; padding: 11px 20px;
            box-shadow: var(--shadow-red);
        }
        .vit-nl button:disabled { opacity: .75; cursor: wait; }
        .vit-nl .saniar-newsletter-error { color: var(--red); font-size: 11px; font-weight: 600; width: 100%; margin-top: 6px; }
        .newsletter .vit-nl .saniar-newsletter-error { color: #ffb4c0; }
    </style>
@endonce
