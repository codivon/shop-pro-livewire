{{-- ============================================================
    برگ فاکتور چاپی — زبان invoice.html قالب NEXSU (nx-inv-*)
    همهٔ دیتای فاکتور قدیمی حفظ شده: فروشگاه/خریدار/آیتم‌ها/جمع‌ها
============================================================= --}}
<div class="nx-card" style="overflow:hidden">
    <div class="nx-inv-band">
        <div class="flex aic g10">
            <span class="nxu-ico" style="width:44px;height:44px"><svg width="20" height="20"><use href="#i-basket"/></svg></span>
            <span>
                <span style="display:block;font-size:18px;font-weight:800;color:var(--text)">{{ option('factor_title', option('info_site_title')) }}</span>
                <span class="text-muted" style="display:block;font-size:12px;margin-top:4px">صورتحساب فروش کالا و خدمات</span>
            </span>
        </div>
        <div class="nx-inv-meta">
            <b class="nx-inv-no nx-mono" dir="ltr">فاکتور فروش #{{ nexus_fa_num($order->id) }}</b>
            <span class="flex aic g6" style="justify-content:flex-end">
                <svg width="13" height="13"><use href="#i-clock"/></svg> تاریخ صدور: {{ nexus_fa_num(jdate($order->created_at)->format('Y/m/d')) }}
            </span>
            <img style="height:30px;object-fit:contain;margin:4px 0" src="{{ barcode($order->id) }}" alt="barcode" decoding="async">
            <span class="nxu-inv-badge @if($order->status == 'paid') nx-badge--green @else nx-badge--line @endif" style="align-self:flex-end;margin-top:4px">
                @if($order->status == 'paid')<svg width="12" height="12"><use href="#i-check"/></svg> پرداخت شده@else{{ $order->status == 'unpaid' ? 'پرداخت نشده' : 'لغو شده' }}@endif
            </span>
        </div>
    </div>

    <div class="nx-card-pad">
        {{-- فروشنده / خریدار — همان فیلدهای قدیمی --}}
        <div class="nx-inv-meta-grid">
            <div class="nx-inv-party">
                <b><svg width="16" height="16"><use href="#i-store"/></svg> مشخصات فروشنده</b>
                <div class="nx-inv-kv"><span>نام فروشگاه</span><b>{{ option('factor_title', option('info_site_title')) }}</b></div>
                @if (option('factor_national_code'))
                    <div class="nx-inv-kv"><span>شناسه ملی</span><b class="nx-num">{{ nexus_fa_num(option('factor_national_code')) }}</b></div>
                @endif
                @if (option('factor_registeration_id'))
                    <div class="nx-inv-kv"><span>شناسه ثبت</span><b class="nx-num">{{ nexus_fa_num(option('factor_registeration_id')) }}</b></div>
                @endif
                @if (option('factor_economical_number'))
                    <div class="nx-inv-kv"><span>شماره اقتصادی</span><b class="nx-num">{{ nexus_fa_num(option('factor_economical_number')) }}</b></div>
                @endif
                <div class="nx-inv-kv"><span>کدپستی</span><b class="nx-num">{{ nexus_fa_num(option('info_postal_code')) }}</b></div>
                <div class="nx-inv-kv"><span>شماره تماس</span><b class="nx-num">{{ nexus_fa_num(option('info_tel')) }}</b></div>
                <div class="nx-inv-kv"><span>نشانی</span><b>{{ option('info_address') }}</b></div>
            </div>

            <div class="nx-inv-party">
                <b><svg width="16" height="16"><use href="#i-user"/></svg> مشخصات خریدار</b>
                <div class="nx-inv-kv"><span>نام و نام خانوادگی</span><b>{{ $order->name }}</b></div>
                <div class="nx-inv-kv"><span>شماره ملی</span><b class="nx-num">{{ nexus_fa_num($order->user->national_code) }}</b></div>
                <div class="nx-inv-kv"><span>شماره تماس</span><b class="nx-num" dir="ltr">{{ nexus_fa_num($order->mobile) }}</b></div>
                <div class="nx-inv-kv"><span>کدپستی</span><b class="nx-num">{{ nexus_fa_num($order->postal_code) }}</b></div>
                <div class="nx-inv-kv"><span>شیوه حمل و نقل</span><b>{{ $order->carrier->title ?? '' }}</b></div>
                <div class="nx-inv-kv"><span>نحوه پرداخت</span><b>پرداخت آنلاین</b></div>
                <div class="nx-inv-kv"><span>نشانی</span><b>{{ $order->province->name ?? '' }} - {{ $order->city->name ?? '' }} - {{ $order->address }}</b></div>
            </div>
        </div>

        {{-- اقلام فاکتور — همان حلقهٔ قدیمی --}}
        <table class="nx-invoice-table">
            <thead>
                <tr>
                    <th style="width:44px">#</th>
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
                        <td class="nx-num">{{ nexus_fa_num($loop->iteration) }}</td>
                        <td class="nx-num">{{ nexus_fa_num($item->product_id) }}</td>
                        <td>
                            <span class="it-name">{{ $item->title }}</span>
                            @if ($item->get_price)<div class="vr">{{ $item->get_price->getAttributesName() }}</div>@endif
                        </td>
                        <td class="nx-num">{{ nexus_fa_num($item->quantity) }}</td>
                        <td class="nx-num">{{ nexus_fa_num(number_format($item->realPrice())) }}</td>
                        <td class="nx-num">{{ nexus_fa_num(number_format($item->quantity * $item->realPrice())) }}</td>
                        <td class="nx-num" style="color:var(--magenta)">{{ $item->discount ? nexus_fa_num($item->discount) . '٪' : '۰' }}</td>
                        <td class="nx-num">{{ nexus_fa_num(number_format($item->price * $item->quantity)) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- جمع‌های فاکتور — همان محاسبات قدیمی --}}
        <div class="nx-inv-totals">
            <div class="nx-fact-row"><span class="text-2">مجموع:</span><b class="nx-num">{{ nexus_fa_num(number_format($order->price - $order->shipping_cost)) }}</b></div>
            <div class="nx-fact-row"><span class="text-2">هزینه حمل و نقل:</span><b class="nx-num">{{ nexus_fa_num(number_format($order->shipping_cost)) }}</b></div>
            <div class="nx-fact-row"><span class="text-2">مجموع تخفیف:</span><b class="nx-num" style="color:var(--magenta)">{{ nexus_fa_num(number_format($order->totalDiscount())) }}</b></div>
            <div class="nx-fact-row grand"><span style="font-weight:800">مجموع فاکتور (تومان)</span><b class="nx-num">{{ nexus_fa_num(number_format($order->price)) }}</b></div>
        </div>

        <p class="text-muted" style="font-size:10.5px;line-height:2;margin-top:18px">
            این فاکتور به‌صورت الکترونیکی صادر شده و بدون امضا معتبر است. شماره فاکتور {{ nexus_fa_num($order->id) }} در سامانه فروشگاهی ثبت شده است.
        </p>
    </div>
</div>
