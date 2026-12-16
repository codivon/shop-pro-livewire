{{-- ============================================================
    NexusTheme — جعبهٔ خبرنامهٔ تم
    ------------------------------------------------------------
    پوستهٔ قالب NEXSU دور کامپوننت لایووایر خبرنامه
    (<livewire:nexus-newsletter-box />). کامپوننت خودش با کلاس‌های
    nx رندر می‌شود؛ این پارشیال بستر آن را آماده می‌کند
    (در بستر تیرهٔ ویجت خبرنامه و بستر روشنِ سایدبار).
    استفاده: @include('front::partials.nexus-newsletter')
    ============================================================ --}}
<div class="nx-nl">
    @if (class_exists(\Livewire\Livewire::class))
        <livewire:nexus-newsletter-box />
    @else
        {{-- گارد: پکیج لایووایر نصب نیست — فرم استاتیک خبرنامه با روت واقعی --}}
        <form action="{{ route('front.newsletter.subscribe') }}" method="post" class="nx-nl-static">
            @csrf
            <input type="text" name="contact" class="nx-input" placeholder="ایمیل یا شماره موبایل شما..." aria-label="ایمیل یا شماره موبایل برای خبرنامه">
            <button class="nx-btn nx-btn--primary" type="submit">عضویت</button>
        </form>
    @endif
</div>
@once
    <style>
        .nx-nl { position: relative; z-index: 2; width: 100%; }
        .nx-nl .nx-input { flex: 1 1 auto; min-width: 0; font-size: 12.5px; padding: 11px 14px; }
        /* بستر تیرهٔ ویجت خبرنامه: ورودی شفاف مطابق قالب */
        .nx-newsletter-dark .nx-nl .nx-input,
        .newsletter .nx-nl .nx-input {
            background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.14); color: #fff;
        }
        .nx-newsletter-dark .nx-nl .nx-input::placeholder,
        .newsletter .nx-nl .nx-input::placeholder { color: rgba(255,255,255,0.45); }
    </style>
@endonce
