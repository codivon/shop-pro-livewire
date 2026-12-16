{{-- ============================================================
     مودال «افزودن محصول برای مقایسه» — زبان طراحی NEXSU (nx-modal)
     ---------------------------------------------------------------------------
     پوسته: .nx-modal > .nx-modal-panel (main.js سازگار: data-overlay-close +
     Escape + کلیک پس‌زمینه). سیم‌کشی کامل (باز/بستن + سابمیت ایجکسی) توسط
     همین پارشیال انجام می‌شود. از فاز ۲۸۷ دکمه/کاشی صفحهٔ مقایسه با هوک
     اختصاصی data-vit-open-modal="#compareModal" مودال را باز می‌کنند — عمداً
     نه با data-bs-toggle="modal". اسکریپت پایین با گارد data-nxWired از
     دو بار بستن شنونده‌ها جلوگیری می‌کند.
     ---------------------------------------------------------------------------
     قراردادهای قدیمی عیناً حفظ شده:
       • #compareModal — شناسهٔ مودال (کاشی صفحه با data-vit-open-modal بازش می‌کند)
       • .compare-modal — کلاس ریشهٔ مودال (قرارداد قدیمی)
       • #compareModalLabel — عنوان (aria-labelledby)
       • #compare-products-form — action = front.products.similar-compare
         (POST) + @csrf
       • hidden products[] به‌ازای هر محصول ($products) + hidden current_url
         ($current_url) + input[name=search] (required، placeholder «جستجو...»)
       • .products-row — ظرف نتایج؛ پاسخ AJAX متد similarCompare خودِ همین
         ویو است و اسکریپت محتوای .products-row پاسخ را با innerHTML همین ظرف
         جابه‌جا می‌کند (رفتار compare.js قدیمی: $(data).find('.products-row'))
       • کارت‌ها: .compare-product > a > img + .product-title
       • لینک هر کارت = current_url . '/' . product->id (افزودن به مقایسه)
       • تصویر با src مستقیم + فال‌بک no-image-product.svg
       • متغیرها: $products / $similar_products / $current_url
     ============================================================ --}}
<div class="nx-modal compare-modal" id="compareModal" tabindex="-1"
     role="dialog" aria-modal="true" aria-labelledby="compareModalLabel" aria-hidden="true">
    <div class="nx-modal-panel">
        <div class="nx-modal-head">
            <span style="width:34px;height:34px;border-radius:11px;background:var(--cyan-dim);color:var(--cyan);display:grid;place-items:center;flex-shrink:0"><svg width="17" height="17"><use href="#i-compare"/></svg></span>
            <span id="compareModalLabel">افزودن محصول برای مقایسه</span>
            <button type="button" class="nx-icon-btn" style="width:38px;height:38px;margin-inline-start:auto" data-overlay-close aria-label="بستن">
                <svg width="16" height="16"><use href="#i-x"/></svg>
            </button>
        </div>
        <div class="nx-modal-body">
            <form id="compare-products-form" action="{{ route('front.products.similar-compare') }}" method="post">
                @csrf
                @foreach ($products as $product)
                    <input type="hidden" name="products[]" value="{{ $product->id }}">
                @endforeach
                <input type="hidden" name="current_url" value="{{ $current_url }}">

                <div class="nx-cmp-search">
                    <input type="text" class="nx-input" name="search"
                           placeholder="جستجو..." autocomplete="off" required>
                    <button type="submit" class="nx-btn nx-btn--primary">
                        <svg width="16" height="16"><use href="#i-search"/></svg> جستجو کن
                    </button>
                </div>
            </form>

            {{-- نتایج — اسکریپت پایین innerHTML همین ظرف را با پاسخ
                 AJAX (خودِ این ویو) جابه‌جا می‌کند --}}
            <div class="products-row nx-cmp-results">
                @if ($similar_products->count())
                    @foreach ($similar_products as $product)
                        <div class="nx-cmp-item compare-product">
                            <a href="{{ $current_url . '/' . $product->id }}">
                                {{-- نشان + : سیگنال بصری «افزودن به مقایسه»;
                                     روی دستگاه‌های لمسی همیشه نمایان است --}}
                                <span class="nx-cmp-plus" aria-hidden="true"><svg width="12" height="12"><use href="#i-plus"/></svg></span>
                                {{-- تصویر با src مستقیم --}}
                                <img loading="lazy" decoding="async" width="320" height="320"
                                     src="{{ $product->image ? nexus_img($product->image, 320, 320) : asset('/no-image-product.svg') }}"
                                     alt="{{ $product->title }}">
                                <p class="nx-cmp-item-title product-title">{{ $product->title }}</p>
                            </a>
                        </div>
                    @endforeach
                @else
                    <div class="nx-cmp-empty"><svg><use href="#i-help"/></svg> چیزی برای مقایسه یافت نشد!</div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        /* سیم‌کشی مودال مقایسه — فقط یک بار در صفحه (گارد data-nxWired):
           بازکردن با هوک [data-vit-open-modal="#compareModal"]، بستن با
           [data-overlay-close] / کلیک پس‌زمینه / Escape، و سابمیت ایجکسی
           فرم جستجو به front.products.similar-compare (endpoint قدیمی). */
        (function () {
            var modal = document.getElementById('compareModal');
            if (!modal || modal.getAttribute('data-nxWired') === '1') return;
            modal.setAttribute('data-nxWired', '1');

            function csrf() {
                var m = document.querySelector('meta[name="csrf-token"]');
                return m ? m.getAttribute('content') : '';
            }
            function toast(msg) { if (window.nxToast) window.nxToast(msg); }

            function openModal() {
                modal.classList.add('is-open');
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }
            function closeModal() {
                modal.classList.remove('is-open');
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = '';
            }

            /* باز/بستن — هوک اختصاصی data-vit-open-modal (کاشی/دکمهٔ صفحهٔ
               مقایسه)؛ بستن با [data-overlay-close] / کلیک پس‌زمینه / Escape. */
            document.addEventListener('click', function (e) {
                var opener = e.target.closest('[data-vit-open-modal="#compareModal"]');
                if (opener) { e.preventDefault(); openModal(); return; }
                if (e.target.closest('#compareModal [data-overlay-close]')) { e.preventDefault(); closeModal(); return; }
                if (e.target === modal) closeModal();   /* کلیک روی پس‌زمینه */
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
            });

            /* سابمیت ایجکسی فرم — همان رفتار compare.js قدیمی:
               POST کامل فرم (products[]/current_url/search + _token) و
               جایگزینی innerHTML ظرف .products-row با پاسخ سرور
               (پاسخ = خودِ این ویو؛ محتوای .products-row آن استخراج می‌شود). */
            var form = modal.querySelector('#compare-products-form');
            if (!form) return;
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = form.querySelector('[type="submit"]');
                if (btn) btn.disabled = true;
                fetch(form.getAttribute('action'), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    body: new FormData(form)
                })
                    .then(function (r) { return r.text(); })
                    .then(function (html) {
                        var row = modal.querySelector('.products-row');
                        var fresh = new DOMParser().parseFromString(html, 'text/html').querySelector('.products-row');
                        if (row && fresh) row.innerHTML = fresh.innerHTML;
                        else toast('خطا در جستجو — دوباره تلاش کنید');
                    })
                    .catch(function () { toast('خطا در ارتباط با سرور'); })
                    .then(function () { if (btn) btn.disabled = false; });
            });
        })();
    </script>
@endpush
