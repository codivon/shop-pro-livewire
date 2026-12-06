@extends('vendor.installer.layouts.master')

@section('template_title', 'ساخت دیتابیس')

@section('title', 'ساخت جداول دیتابیس')
@section('title_icon')
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14a9 3 0 0 0 18 0V5"/><path d="M3 12a9 3 0 0 0 18 0"/></svg>
@endsection
@section('title_desc', 'جداول یکی‌یکی و مرحله‌به‌مرحله ساخته می‌شوند — نیازی به رفرش نیست')

@section('container')
    {{-- صفحه‌ی پیشرفت مرحله‌به‌مرحله (رفع Timeout/صفحه‌ی سیاه روی هاست) --}}

    <div id="ap-db-running">
        <div class="ap-progress-head">
            <div class="ap-ring">
                <svg width="74" height="74" viewBox="0 0 74 74">
                    <circle class="bg" cx="37" cy="37" r="31"></circle>
                    <circle class="fg" id="ap-ring-fg" cx="37" cy="37" r="31" stroke-dasharray="194.8" stroke-dashoffset="194.8"></circle>
                </svg>
                <span class="ap-ring-num" id="ap-ring-num">۰٪</span>
            </div>
            <div class="ap-progress-info">
                <p class="ap-progress-title" id="ap-status">در حال آماده‌سازی…</p>
                <p class="ap-progress-sub" id="ap-status-sub">این کار خودکار انجام می‌شود؛ لطفا این صفحه را نبندید.</p>
            </div>
        </div>

        <div class="ap-alert ap-alert-ok">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4m0-4h.01"/></svg>
            <span>اگر وسط کار اینترنت شما قطع شد یا صفحه بسته شد، نگران نباشید — با باز کردن مجدد همین آدرس، کار از همان‌جا ادامه پیدا می‌کند.</span>
        </div>

        <div class="ap-log" id="ap-log">در انتظار شروع…</div>
    </div>

    <div id="ap-db-error" style="display:none">
        <div class="ap-alert ap-alert-error">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>
            <span id="ap-error-text">خطایی رخ داد.</span>
        </div>
        <div class="ap-actions">
            <button type="button" id="ap-retry" class="ap-btn ap-btn-primary">تلاش مجدد</button>
            <a href="{{ route('LaravelInstaller::environmentWizard') }}" class="ap-btn ap-btn-ghost">بازگشت به تنظیمات محیط</a>
        </div>
    </div>

    <div id="ap-db-done" style="display:none">
        <div class="ap-alert ap-alert-ok">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
            <span><strong>دیتابیس با موفقیت ساخته شد!</strong> همه‌ی جداول و داده‌های اولیه نصب شدند.</span>
        </div>
        <div class="ap-actions">
            <a href="{{ route('LaravelInstaller::final') }}" class="ap-btn ap-btn-primary">
                مرحله بعد: اتمام نصب
                <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        (function () {
            var stepUrl = '{{ route('install.migrate-step') }}';
            var finalUrl = '{{ route('LaravelInstaller::final') }}';
            var resume = @js($resume ?? []);
            var logEl = document.getElementById('ap-log');
            var statusEl = document.getElementById('ap-status');
            var statusSubEl = document.getElementById('ap-status-sub');
            var ringFg = document.getElementById('ap-ring-fg');
            var ringNum = document.getElementById('ap-ring-num');
            var runningEl = document.getElementById('ap-db-running');
            var errorEl = document.getElementById('ap-db-error');
            var doneEl = document.getElementById('ap-db-done');
            var errorText = document.getElementById('ap-error-text');
            var circ = 2 * Math.PI * 31;
            var percent = 0;
            var stopped = false;
            var redirecting = false;

            /* فاز ۲۵۴: تلاش خودکار برای خطاهای گذرا (قطعی اینترنت، 502/504، پاسخ نامعتبر)
               تا وقتی شبکه برنگشته حلقه می‌کوشد؛ فقط بعد از اتمام تلاش‌ها کارت خطا */
            var transientTries = 0;
            var transientDelays = [1500, 3000, 5000, 8000, 12000, 20000, 30000, 30000, 45000, 45000, 60000, 60000];

            function retryTransient(reason) {
                if (stopped) return;
                if (transientTries >= transientDelays.length) {
                    showError('ارتباط با سرور پس از چند تلاش برقرار نشد (' + reason + '). اینترنت/سرور را بررسی کنید و «تلاش مجدد» را بزنید — نصب از همان‌جا ادامه می‌یابد.');
                    return;
                }
                transientTries++;
                statusEl.textContent = 'ارتباط با سرور موقتاً برقرار نشد…';
                statusSubEl.textContent = 'تلاش خودکار ' + faNum(transientTries) + ' از ' + faNum(transientDelays.length) + ' در چند لحظهٔ دیگر — اینترنت شما یا سرور موقتاً قطع است؛ نصب از همان‌جا ادامه می‌یابد.';
                setTimeout(nextStep, transientDelays[Math.min(transientTries - 1, transientDelays.length - 1)]);
            }

            function setRing(p) {
                ringFg.setAttribute('stroke-dashoffset', String(circ * (1 - p / 100)));
                var fa = String(Math.round(p)).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
                ringNum.textContent = fa + '٪';
            }

            function addLog(text) {
                if (!text) return;
                var stamp = new Date().toLocaleTimeString('fa-IR');
                logEl.textContent = '[' + stamp + ']  ' + text + '\n' + logEl.textContent;
            }

            function faNum(n) {
                return String(n).replace(/\d/g, function (d) { return '۰۱۲۳۴۵۶۷۸۹'[d]; });
            }

            function showError(msg) {
                stopped = true;
                runningEl.style.display = 'none';
                doneEl.style.display = 'none';
                errorEl.style.display = 'block';
                errorText.textContent = msg || 'خطای نامشخص در اجرای مایگریشن.';
            }

            /* فاز ۲۵۳: بعد از اتمام جداول/سید، خودکار به مرحلهٔ بعد (اتمام نصب) می‌رود */
            function goFinal(delay) {
                if (redirecting) return;
                redirecting = true;
                setTimeout(function () { window.location.href = finalUrl; }, delay || 1600);
            }

            /* فاز ۲۵۳: نمایش وضعیت واقعیِ «همان لحظه» پس از رفرش — نه صفر */
            function applyResume() {
                if (!resume || !resume.phase) return false;

                if (resume.phase === 'migrate' && resume.total > 0 && resume.done > 0) {
                    percent = Math.min(99, (resume.done / resume.total) * 100);
                    setRing(percent);
                    statusEl.textContent = 'ادامهٔ نصب از همان‌جا…';
                    statusSubEl.textContent = faNum(resume.done) + ' از ' + faNum(resume.total) + ' جدول از قبل ساخته شده — ادامهٔ خودکار از همین نقطه';
                    addLog('ادامهٔ نصب پس از رفرش: ' + faNum(percent) + '٪ از قبل انجام شده بود');
                    return true;
                }

                if (resume.phase === 'seed' && resume.seed_done > 0) {
                    percent = resume.seed_total > 0 ? Math.min(99, 85 + (resume.seed_done / resume.seed_total) * 14) : 85;
                    setRing(percent);
                    statusEl.textContent = 'ادامهٔ نصب از همان‌جا…';
                    statusSubEl.textContent = faNum(resume.seed_done) + ' از ' + faNum(resume.seed_total) + ' سید از قبل اجرا شده — ادامهٔ خودکار از همین نقطه';
                    addLog('ادامهٔ نصب در مرحلهٔ داده‌های اولیه: ' + faNum(resume.seed_done) + ' از ' + faNum(resume.seed_total));
                    return true;
                }

                if (resume.phase === 'done') {
                    percent = 100;
                    setRing(100);
                    statusEl.textContent = 'نصب دیتابیس از قبل کامل شده بود';
                    statusSubEl.textContent = 'همه‌ی جداول و داده‌های اولیه آماده‌اند — در حال انتقال به مرحلهٔ بعد…';
                    addLog('نصب دیتابیس از قبل کامل بود — انتقال به مرحلهٔ بعد');
                    runningEl.style.display = 'none';
                    doneEl.style.display = 'block';
                    goFinal(1200);
                    return true;
                }

                return false;
            }

            function nextStep() {
                if (stopped) return;

                fetch(stepUrl, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) {
                        return r.json().catch(function () {
                            /* فاز ۲۵۴: پاسخ غیر-JSON (مثلاً صفحهٔ ۵۰۲/۵۰۴ گیت‌وی هاست) = گذرا */
                            var err = new Error('پاسخ نامعتبر از سرور');
                            err.transient = true;
                            throw err;
                        });
                    })
                    .then(function (data) {
                        if (data.log) addLog(data.log);

                        /* فاز ۲۵۴: درخواستِ دیگری (مثلاً درخواستِ قبل از قطعی) هنوز در جریان است */
                        if (data.busy) {
                            transientTries = 0;
                            statusEl.textContent = 'درخواست قبلی هنوز در حال اجراست…';
                            statusSubEl.textContent = 'منتظر پایان درخواست قبلی — ادامهٔ خودکار پس از آن';
                            setTimeout(nextStep, 1800);
                            return;
                        }

                        if (data.error) {
                            showError(data.error);
                            return;
                        }

                        if (!data.phase) {
                            /* فاز ۲۵۴: پاسخِ نامنتظره (مثلاً 500 لاراول) — گذرا تلقی شود، نه توقف بی‌صدا */
                            retryTransient('پاسخ نامعتبر سرور');
                            return;
                        }

                        transientTries = 0;

                        if (data.total > 0) {
                            // در مرحلهٔ سید، درصد از ۸۵ تا ۹۹ جلو می‌رود (سیدرها یکی‌یکی)
                            if (data.phase === 'seed' && data.seed_total > 0) {
                                percent = Math.min(99, 85 + (data.seed_done / data.seed_total) * 14);
                            } else if (data.phase !== 'done') {
                                percent = Math.min(99, (data.done / data.total) * 100);
                            }
                            setRing(percent);
                        }

                        if (data.phase === 'migrate') {
                            statusEl.textContent = 'در حال ساخت جدول ' + (data.current || '');
                            statusSubEl.textContent = faNum(data.done) + ' از ' + faNum(data.total) + ' جدول ساخته شد — ' + faNum(data.remaining) + ' مورد باقی مانده';
                            setTimeout(nextStep, 150);
                            return;
                        }

                        if (data.phase === 'seed') {
                            // هر سیدر جدا اجرا و نمایش داده می‌شود (قابل ادامه بعد از قطعی)
                            var seedName = (data.current || '').split('\\').pop();
                            statusEl.textContent = 'در حال ثبت داده‌های اولیه: ' + seedName;
                            statusSubEl.textContent = faNum(data.seed_done || 0) + ' از ' + faNum(data.seed_total || 0) + ' سید اجرا شد';
                            setTimeout(nextStep, 150);
                            return;
                        }

                        if (data.phase === 'done') {
                            setRing(100);
                            statusEl.textContent = 'نصب دیتابیس کامل شد';
                            statusSubEl.textContent = 'همه‌ی جداول ساخته شدند — در حال انتقال به مرحلهٔ بعد…';
                            setTimeout(function () {
                                runningEl.style.display = 'none';
                                doneEl.style.display = 'block';
                            }, 500);
                            /* فاز ۲۵۳: اگر جداول به پایان رسیده، خودکار به مرحلهٔ بعد می‌رود */
                            goFinal(1600);
                            return;
                        }
                    })
                    .catch(function (e) {
                        /* فاز ۲۵۴: خطای شبکه (قطعی اینترنت مرورگر) و پاسخ نامعتبر = گذرا؛
                           کارت خطا فقط برای خطاهای واقعی سرور که data.error دارند */
                        retryTransient(e && e.message ? e.message : 'قطعی ارتباط');
                    });
            }

            document.getElementById('ap-retry').addEventListener('click', function () {
                errorEl.style.display = 'none';
                runningEl.style.display = 'block';
                stopped = false;
                transientTries = 0;
                nextStep();
            });

            /* فاز ۲۵۳: اگر وضعیت قبلی هست، حلقهٔ پیشرفت با درصد واقعی شروع می‌شود */
            applyResume();

            nextStep();
        })();
    </script>
@endsection
