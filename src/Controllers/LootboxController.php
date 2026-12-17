<?php

namespace Themes\NexusTheme\src\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * فاز ۸ — Endpoint جعبهٔ شانس ویجت NX-20 (حدس جایزه و محدودیت روزانه)
 * ---------------------------------------------------------------------------
 * POST /nx/lootbox/claim  →  front.nx-loot.claim
 *
 * جریان: ویجت با کلیک روی جعبه، درخواست claim می‌فرستد؛ سرور:
 *   ۱) شناسهٔ بازدیدکننده را می‌سازد (کاربر = u{id}؛ مهمان = کوکی nx_loot_uid)
 *   ۲) اگر امروز همین شناسه جایزه گرفته → {ok:false, claimed:true} با پیام
 *      «امروز جایزه گرفتی» (محدودیت روزانهٔ خواسته‌شده)
 *   ۳) وگرنه با «انتخاب تصادفی وزن‌دار» از جوایز صفحهٔ امکانات قالب
 *      (theme_page_nx20-lootbox) جایزه را می‌گیرد، ثبت می‌کند و می‌فرستد
 *   ۴) مهمان‌ها در پاسخ، کوکی یک‌سالهٔ nx_loot_uid می‌گیرند تا بردشان
 *      در بازدیدهای بعدی همان روز دیده شود
 *
 * جایزه‌ها فقط سمت سرور انتخاب می‌شوند تا فهرست جوایز در HTML لو نرود.
 */
class LootboxController extends Controller
{
    public function claim(Request $request): JsonResponse
    {
        /* شناسهٔ بازدیدکننده — کاربر یا کوکی؛ مهمان بی‌کوکی اولین بار است */
        $uid = nexus_loot_uid();
        $guestToken = '';
        if ($uid === '') {
            $guestToken = bin2hex(random_bytes(16));
            $uid = 'g' . $guestToken;
        }

        /* محدودیت روزانه — هر بازدیدکننده در هر روز فقط یک جایزه */
        $record = nexus_loot_claim_record($uid);
        if (nexus_loot_is_claimed_today($record)) {
            return self::jsonWithGuest([
                'ok'       => false,
                'claimed'  => true,
                'prize'    => $record['prize'] ?? null,
                'message'  => 'امروز جایزه‌ات را گرفته‌ای! فردا دوباره سر بزن.',
            ], $guestToken);
        }

        /* جوایز فعال صفحهٔ امکانات قالب (وزن > ۰) — انتخاب وزن‌دار سمت سرور.
           نبود ذخیرهٔ ادمین = آیتم‌های پیش‌فرض خود قالب (هم‌ساز ویجت). */
        $lootPageDef = theme_admin_page('nx20-lootbox');
        $entries = $lootPageDef !== null
            ? theme_admin_page_entries($lootPageDef['option_key'], $lootPageDef['entries']['defaults'])
            : [];
        $prize = nexus_loot_pick_prize($entries);

        if ($prize === null) {
            return self::jsonWithGuest([
                'ok'      => false,
                'claimed' => false,
                'message' => 'فعلاً جعبه‌ای برای باز شدن نیست؛ بعداً سر بزن.',
            ], $guestToken);
        }

        /* ثبت برد — برای مهمانِ بی‌کوکی، توکن در پاسخ ست می‌شود */
        nexus_loot_store_claim($uid, $prize);

        return self::jsonWithGuest([
            'ok'       => true,
            'claimed'  => false,
            'prize'    => $prize,
            'recorded' => true,
        ], $guestToken);
    }

    /**
     * پاسخ JSON + کوکی یک‌سالهٔ شناسهٔ مهمان (اگر توکن تازه ساخته شده).
     */
    private static function jsonWithGuest(array $payload, string $guestToken): JsonResponse
    {
        $response = response()->json($payload);

        if ($guestToken !== '') {
            $response->cookie(cookie('nx_loot_uid', $guestToken, 60 * 24 * 365, null, null, false, true, false, 'Lax'));
        }

        return $response;
    }
}
