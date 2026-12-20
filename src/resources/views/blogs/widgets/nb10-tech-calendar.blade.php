{{-- ============================================================
    NexusTheme — NB-10 تقویم رویدادهای تکنولوژی (تایم‌لاین با شمارش معکوس)
    فاز ۲۳ — ردیف‌های رویداد با کاشی تاریخ شمسی + نشان + توضیح +
    شمارش معکوس زنده (قرارداد data-countdown در main.js) برای رویدادهای
    آینده و برچسب «برگزار شد» برای گذشته‌ها.
    تاریخ‌ها شمسی وارد می‌شوند (نمونه: ۱۴۰۵/۰۴/۰۵) و با Morilog به
    میلادی تبدیل می‌شوند (الگوی nx23-deal-banner).
    ============================================================ --}}
@php
    $attrs = nexus_section_attrs($widget);
    $nxCustom = trim((string) nexus_copt($widget, 'custom_class', ''));
    $head = nexus_nx_head($widget, 'تقویم تکنولوژی', 'TECH CALENDAR', 'رونمایی‌ها، کمپین‌ها و رویدادهای پیشِ رو؛ با شمارش معکوس زنده', '', '');
    $nxShowCountdown = nexus_copt($widget, 'show_countdown', 'yes') === 'yes';

    $vitJMonths = ['', 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];

    /* تبدیل تاریخ شمسی (با ارقام فارسی/عربی) به ISO میلادی — الگوی nx23 */
    $vitJalaliToIso = function (?string $vitJDate, ?string $vitJTime = '') {
        $vitJDate = trim((string) $vitJDate);
        if ($vitJDate === '') {
            return ['', '', '', null, null, null];
        }

        $vitNorm = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','٠','١','٢','٣','٤','٥','٦','٧','٨','٩'], ['0','1','2','3','4','5','6','7','8','9','0','1','2','3','4','5','6','7','8','9'], $vitJDate);
        $vitTimeNorm = str_replace(['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'], ['0','1','2','3','4','5','6','7','8','9'], trim((string) $vitJTime));

        $vitParts = preg_split('/[\/\-.\s]+/u', $vitNorm, -1, PREG_SPLIT_NO_EMPTY);
        if (count($vitParts) !== 3) {
            return ['', '', '', null, null, null];
        }

        [$vitJy, $vitJm, $vitJd] = array_map('intval', $vitParts);
        if ($vitJy < 100 || $vitJm < 1 || $vitJm > 12 || $vitJd < 1 || $vitJd > 31) {
            return ['', '', '', null, null, null];
        }

        try {
            $vitG = \Morilog\Jalali\CalendarUtils::toGregorian($vitJy, $vitJm, $vitJd);
        } catch (\Throwable $e) {
            return ['', '', '', null, null, null];
        }

        $vitH = 0;
        $vitI = 0;
        if ($vitTimeNorm !== '') {
            $vitTParts = preg_split('/[:\s]+/', $vitTimeNorm, -1, PREG_SPLIT_NO_EMPTY);
            if (isset($vitTParts[0])) $vitH = max(0, min(23, (int) $vitTParts[0]));
            if (isset($vitTParts[1])) $vitI = max(0, min(59, (int) $vitTParts[1]));
        }

        $vitIso = sprintf('%04d-%02d-%02dT%02d:%02d:00', $vitG[0], $vitG[1], $vitG[2], $vitH, $vitI);

        return [
            $vitIso,
            $vitJParts = ['y' => $vitJy, 'm' => $vitJm, 'd' => $vitJd],
            $vitJDate,
            $vitH,
            $vitI,
            \Carbon\Carbon::parse($vitIso),
        ];
    };

    /* فاز ۲۴ — رویدادها از «امکانات قالب ← تقویم تکنولوژی (NB-10)» خوانده
       می‌شوند (آیتم‌های نامحدود). اگر صفحه هنوز ذخیره نشده باشد (option خالی)
       به اسلات‌های قدیمی ev1..ev4 خود ابزارک فالبک می‌کنیم تا دیتای موجود
       نصب‌ها از دست نرود — الگوی nx02-trust-bar. */
    $vitEvents = collect();
    $vitCalPage = function_exists('theme_admin_page') ? theme_admin_page('nb10-tech-calendar') : null;
    $vitCalSaved = false;
    if ($vitCalPage !== null) {
        try {
            $vitCalSaved = trim((string) option($vitCalPage['option_key'], '')) !== '';
        } catch (\Throwable $e) {
            $vitCalSaved = false;
        }
    }

    $vitPushEvent = function (string $vitTitle, string $vitDate, string $vitTime, string $vitBadge, string $vitDesc, string $vitLink) use ($vitJalaliToIso, $vitEvents, $vitJMonths) {
        if ($vitTitle === '') {
            return;
        }

        [$vitIso, $vitJParts, $vitJRaw, $vitH, $vitMin, $vitEnd] = $vitJalaliToIso($vitDate, $vitTime);

        $vitEvents->push([
            'title'  => $vitTitle,
            'date'   => $vitJRaw,
            'day'    => is_array($vitJParts) ? ($vitJParts['d'] ?? null) : null,
            'month'  => is_array($vitJParts) ? ($vitJMonths[$vitJParts['m']] ?? '') : '',
            'iso'    => $vitIso,
            'end'    => $vitEnd,
            'is_past' => $vitEnd ? $vitEnd->isPast() : null,
            'badge'  => $vitBadge,
            'desc'   => $vitDesc,
            'link'   => $vitLink,
        ]);
    };

    if ($vitCalPage !== null && $vitCalSaved) {
        foreach (theme_admin_page_entries($vitCalPage['option_key'], []) as $vitEntry) {
            $vitPushEvent(
                trim((string) ($vitEntry['title'] ?? '')),
                trim((string) ($vitEntry['date'] ?? '')),
                trim((string) ($vitEntry['time'] ?? '')),
                trim((string) ($vitEntry['badge'] ?? '')),
                trim((string) ($vitEntry['desc'] ?? '')),
                trim((string) ($vitEntry['link'] ?? ''))
            );
        }
    } else {
        /* فالبک قدیمی — اسلات‌های چهارگانهٔ خود ابزارک */
        foreach ([1, 2, 3, 4] as $vitI) {
            $vitPushEvent(
                trim((string) nexus_copt($widget, "ev{$vitI}_title", '')),
                trim((string) nexus_copt($widget, "ev{$vitI}_date", '')),
                trim((string) nexus_copt($widget, "ev{$vitI}_time", '')),
                trim((string) nexus_copt($widget, "ev{$vitI}_badge", '')),
                trim((string) nexus_copt($widget, "ev{$vitI}_desc", '')),
                trim((string) nexus_copt($widget, "ev{$vitI}_link", ''))
            );
        }
    }

    /* نخستین رویداد آینده — برای هایلایت «در پیش» */
    $vitNextIndex = $vitEvents->search(fn ($e) => $e['is_past'] === false);
@endphp
@if(count($vitEvents))
    <section class="{{ $attrs['class'] }}{{ $nxCustom ? ' ' . $nxCustom : '' }}"@if($attrs['style']) style="{{ $attrs['style'] }}"@endif aria-label="تقویم رویدادهای تکنولوژی">
        <div class="{{ $attrs['wrap'] ? 'nx-container' : 'nx-container nx-container--full' }}">
            @include('front::partials.nx-widget-head', ['head' => $head])
            <div class="nx-cal" data-reveal>
                @foreach($vitEvents as $vitEv)
                    <div class="nx-cal-row{{ $loop->index === $vitNextIndex ? ' nx-cal-row--next' : '' }}">
                        <div class="nx-cal-date" aria-hidden="true">
                            @if($vitEv['day'])
                                <b class="nx-num">{{ nexus_fa_num($vitEv['day']) }}</b>
                                <span>{{ $vitEv['month'] }}</span>
                            @else
                                <b>—</b>
                                <span>رویداد</span>
                            @endif
                        </div>
                        <div class="nx-cal-body">
                            <div class="nx-cal-head">
                                <span class="nx-cal-t">{{ $vitEv['title'] }}</span>
                                @if($vitEv['badge'] !== '')
                                    <span class="nx-badge nx-badge--volt">{{ $vitEv['badge'] }}</span>
                                @endif
                                @if($vitEv['is_past'] === true)
                                    <span class="nx-cal-done"><svg width="12" height="12"><use href="#i-check"/></svg> برگزار شد</span>
                                @elseif($vitEv['is_past'] === false && $nxShowCountdown)
                                    <span class="nx-cal-soon"><svg width="12" height="12"><use href="#i-bell"/></svg> در پیش</span>
                                @endif
                            </div>
                            @if($vitEv['desc'] !== '')
                                <p class="nx-cal-desc">{{ $vitEv['desc'] }}</p>
                            @endif
                            <div class="nx-cal-foot">
                                @if($vitEv['is_past'] === false && $nxShowCountdown && $vitEv['iso'] !== '')
                                    <div class="nx-cal-count" data-countdown="{{ $vitEv['iso'] }}" aria-label="زمان باقیمانده تا رویداد">
                                        <span class="nx-cd-cell"><b data-cd-d>۰۰</b><small>روز</small></span>
                                        <span class="nx-cd-cell"><b data-cd-h>۰۰</b><small>ساعت</small></span>
                                        <span class="nx-cd-cell"><b data-cd-m>۰۰</b><small>دقیقه</small></span>
                                        <span class="nx-cd-cell"><b data-cd-s>۰۰</b><small>ثانیه</small></span>
                                    </div>
                                @elseif($vitEv['date'] !== '')
                                    <span class="nx-cal-when"><svg width="12" height="12"><use href="#i-clock"/></svg> {{ $vitEv['date'] }}</span>
                                @endif
                                @if($vitEv['link'] !== '')
                                    <a class="nx-cal-link" href="{{ $vitEv['link'] }}">
                                        جزئیات رویداد
                                        <svg width="13" height="13"><use href="#i-arrow-left"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
