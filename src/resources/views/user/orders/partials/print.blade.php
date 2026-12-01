{{-- ============================================================
    برگ فاکتور چاپی — مارک‌آپ invoice.html قالب ویترین (inv-sheet)
    همهٔ دیتای فاکتور قدیمی حفظ شده: فروشگاه/خریدار/آیتم‌ها/جمع‌ها
============================================================= --}}
<div class="inv-sheet">
    <div class="inv-head">
        <div class="brandlogo" style="cursor:default">
            <span class="mark">
                <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8h12l1.2 12.2a1.6 1.6 0 0 1-1.6 1.8H6.4a1.6 1.6 0 0 1-1.6-1.8L6 8Z" fill="rgba(255,255,255,0.18)"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
            </span>
            <span>
                <span style="display:block; font-size:18px; font-weight:900; color:var(--ink)">{{ option('factor_title', option('info_site_title')) }}</span>
                <span class="fs12 sub" style="display:block; margin-top:4px">صورتحساب فروش کالا و خدمات</span>
            </span>
        </div>
        <div class="ih-meta">
            <div class="ih-no">شماره فاکتور: <b>{{ vitrin_fa_num($order->id) }}</b></div>
            <div class="ih-no">تاریخ فاکتور: <b>{{ vitrin_fa_num(jdate($order->created_at)->format('Y/m/d')) }}</b></div>
            <img style="height:30px;object-fit:contain;margin:4px 0" src="{{ barcode($order->id) }}" alt="barcode" decoding="async">
            <span class="badge @if($order->status == 'paid') b-soft-green @else b-soft-ink @endif">
                @if($order->status == 'paid')<svg class="ic ic12"><use href="#i-check"/></svg> پرداخت شده@else{{ $order->status == 'unpaid' ? 'پرداخت نشده' : 'لغو شده' }}@endif
            </span>
        </div>
    </div>

    <div class="inv-parties">
        {{-- مشخصات فروشنده — همان فیلدهای قدیمی --}}
        <div class="inv-party">
            <div class="ip-t"><svg class="ic ic16"><use href="#i-store"/></svg> مشخصات فروشنده</div>
            <div class="ip-name">{{ option('factor_title', option('info_site_title')) }}</div>
            @if (option('factor_national_code'))
                <div class="ip-row"><svg class="ic ic14"><use href="#i-info"/></svg> شناسه ملی: {{ vitrin_fa_num(option('factor_national_code')) }}</div>
            @endif
            @if (option('factor_registeration_id'))
                <div class="ip-row"><svg class="ic ic14"><use href="#i-checkc"/></svg> شناسه ثبت: {{ vitrin_fa_num(option('factor_registeration_id')) }}</div>
            @endif
            @if (option('factor_economical_number'))
                <div class="ip-row"><svg class="ic ic14"><use href="#i-tag"/></svg> شماره اقتصادی: {{ vitrin_fa_num(option('factor_economical_number')) }}</div>
            @endif
            <div class="ip-row"><svg class="ic ic14"><use href="#i-pin"/></svg> کدپستی: {{ vitrin_fa_num(option('info_postal_code')) }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-phone"/></svg> شماره تماس: {{ vitrin_fa_num(option('info_tel')) }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-pin"/></svg> نشانی: {{ option('info_address') }}</div>
        </div>

        {{-- مشخصات خریدار — همان فیلدهای قدیمی --}}
        <div class="inv-party">
            <div class="ip-t"><svg class="ic ic16"><use href="#i-user"/></svg> مشخصات خریدار</div>
            <div class="ip-name">{{ $order->name }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-info"/></svg> شماره ملی: {{ vitrin_fa_num($order->user->national_code) }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-phone"/></svg> شماره تماس: <span dir="ltr">{{ vitrin_fa_num($order->mobile) }}</span></div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-pin"/></svg> کدپستی: {{ vitrin_fa_num($order->postal_code) }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-truck"/></svg> شیوه حمل و نقل: {{ $order->carrier->title ?? '' }}</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-card"/></svg> نحوه پرداخت: پرداخت آنلاین</div>
            <div class="ip-row"><svg class="ic ic14"><use href="#i-pin"/></svg> نشانی: {{ $order->province->name ?? '' }} - {{ $order->city->name ?? '' }} - {{ $order->address }}</div>
        </div>
    </div>

    {{-- اقلام فاکتور — همان حلقهٔ قدیمی --}}
    <div class="inv-items">
        <table class="inv-table">
            <thead>
                <tr>
                    <th>ردیف</th>
                    <th>کد کالا</th>
                    <th>شرح کالا</th>
                    <th>تعداد</th>
                    <th>مبلغ واحد (تومان)</th>
                    <th>مبلغ کل (تومان)</th>
                    <th>تخفیف</th>
                    <th>مبلغ نهایی (تومان)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td class="num">{{ vitrin_fa_num($loop->iteration) }}</td>
                        <td class="num">{{ vitrin_fa_num($item->product_id) }}</td>
                        <td>
                            <div class="ip-cell">
                                <div>
                                    <div class="nm">{{ $item->title }} @if ($item->get_price)<div class="vr">{{ $item->get_price->getAttributesName() }}</div>@endif</div>
                                </div>
                            </div>
                        </td>
                        <td class="num">{{ vitrin_fa_num($item->quantity) }}</td>
                        <td class="num">{{ vitrin_fa_num(number_format($item->realPrice())) }}</td>
                        <td class="num">{{ vitrin_fa_num(number_format($item->quantity * $item->realPrice())) }}</td>
                        <td class="off">{{ $item->discount ? vitrin_fa_num($item->discount) . '٪' : '۰' }}</td>
                        <td class="num">{{ vitrin_fa_num(number_format($item->price * $item->quantity)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- جمع‌های فاکتور — همان محاسبات قدیمی --}}
    <div class="inv-totals">
        <div class="tb">
            <div class="tr"><span class="tk">مجموع:</span><span class="tv">{{ vitrin_fa_num(number_format($order->price - $order->shipping_cost)) }}</span></div>
            <div class="tr"><span class="tk">هزینه حمل و نقل:</span><span class="tv">{{ vitrin_fa_num(number_format($order->shipping_cost)) }}</span></div>
            <div class="tr"><span class="tk">مجموع تخفیف:</span><span class="tv bad">{{ vitrin_fa_num(number_format($order->totalDiscount())) }}</span></div>
            <div class="tr grand"><span class="tk">مجموع فاکتور:</span><span class="tv">{{ vitrin_fa_num(number_format($order->price)) }} <small style="font-size:11px; font-weight:700">تومان</small></span></div>
        </div>
    </div>

    <div class="inv-foot">
        <span>این فاکتور به‌صورت الکترونیکی صادر شده و بدون امضا معتبر است.</span>
        <div class="sig">امضای {{ option('factor_title', option('info_site_title')) }}<div class="line"></div></div>
    </div>
</div>
