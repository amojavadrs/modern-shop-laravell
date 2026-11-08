<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>فاکتور {{ $order->order_number }}</title>
<link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet">
<style>
*{box-sizing:border-box}
body{font-family:Vazirmatn,Tahoma,sans-serif;background:#f1f3f5;margin:0;padding:24px;color:#212529}
.invoice{max-width:820px;margin:0 auto;background:#fff;border-radius:12px;box-shadow:0 4px 20px rgba(0,0,0,.08);overflow:hidden}
.inv-head{background:#0d6efd;color:#fff;padding:24px 28px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px}
.inv-head .brand{display:flex;align-items:center;gap:10px;font-size:20px;font-weight:800}
.inv-head .brand img{width:38px;height:38px;border-radius:8px}
.inv-head .meta{text-align:left;font-size:13px;opacity:.95}
.inv-body{padding:24px 28px}
.inv-row{display:flex;flex-wrap:wrap;gap:20px;margin-bottom:20px}
.inv-box{flex:1;min-width:220px;border:1px solid #e9ecef;border-radius:10px;padding:14px 16px}
.inv-box h6{margin:0 0 8px;font-size:13px;color:#0d6efd;font-weight:800}
.inv-box p{margin:0 0 4px;font-size:13px;line-height:1.8}
table.inv-table{width:100%;border-collapse:collapse;font-size:13px}
table.inv-table th{background:#f8f9fa;padding:10px 8px;text-align:right;border-bottom:2px solid #e9ecef;font-weight:700}
table.inv-table td{padding:10px 8px;border-bottom:1px solid #f1f3f5;vertical-align:middle}
table.inv-table .num{text-align:center;white-space:nowrap}
.totals{margin-top:18px;width:300px;margin-inline-start:auto}
.totals .line{display:flex;justify-content:space-between;padding:6px 0;font-size:14px}
.totals .line.grand{border-top:2px solid #0d6efd;margin-top:6px;padding-top:10px;font-weight:800;font-size:16px;color:#0d6efd}
.inv-foot{text-align:center;padding:18px;color:#adb5bd;font-size:12px;border-top:1px solid #f1f3f5}
.actions{text-align:center;margin:20px auto;max-width:820px}
.actions button{background:#0d6efd;color:#fff;border:0;padding:12px 30px;border-radius:10px;font-size:15px;font-weight:700;cursor:pointer;font-family:inherit}
.variant{color:#0d6efd;font-weight:700;font-size:12px}
@media print{
    body{background:#fff;padding:0}
    .invoice{box-shadow:none;border-radius:0;max-width:100%}
    .actions{display:none!important}
    @page{margin:12mm}
}
</style>
</head>
<body>
<div class="actions no-print">
    <button onclick="window.print()"><i>🖨️</i> چاپ فاکتور</button>
</div>

<div class="invoice">
    <div class="inv-head">
        <div class="brand">
            <img src="{{ asset('favicon.svg') }}" alt="لوگو">
            <span>فروشگاه مدرن</span>
        </div>
        <div class="meta">
            <div>فاکتور شماره: <strong>{{ $order->order_number }}</strong></div>
            <div>تاریخ: {{ verta($order->created_at)->format('Y/m/d - H:i') }}</div>
        </div>
    </div>

    <div class="inv-body">
        <div class="inv-row">
            <div class="inv-box">
                <h6>اطلاعات گیرنده</h6>
                <p><strong>نام:</strong> {{ $order->full_name }}</p>
                <p><strong>تلفن:</strong> <span dir="ltr">{{ $order->phone }}</span></p>
                <p><strong>آدرس:</strong> {{ $order->province }}، {{ $order->city }}، {{ $order->address }}</p>
                @if($order->postal_code)<p><strong>کد پستی:</strong> {{ $order->postal_code }}</p>@endif
            </div>
            @if($showCustomerInfo)
            <div class="inv-box">
                <h6>اطلاعات مشتری (ثبت‌نام)</h6>
                <p><strong>نام کاربر:</strong> {{ $order->user->name ?? '—' }}</p>
                <p><strong>ایمیل:</strong> {{ $order->user->email ?? '—' }}</p>
                <p><strong>روش پرداخت:</strong> {{ $order->payment_method === 'online' ? 'آنلاین' : 'در محل' }}</p>
                <p><strong>وضعیت پرداخت:</strong> {{ $order->payment_status === 'paid' ? 'پرداخت شده' : 'پرداخت نشده' }}</p>
            </div>
            @endif
        </div>

        <table class="inv-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>محصول</th>
                    <th class="num">تعداد</th>
                    <th class="num">قیمت واحد</th>
                    <th class="num">جمع</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $i => $item)
                <tr>
                    <td class="num">{{ $i + 1 }}</td>
                    <td>
                        {{ $item->product_name }}
                        @if($item->variant_name)<div class="variant">{{ $item->variant_name }}</div>@endif
                    </td>
                    <td class="num">{{ $item->quantity }}</td>
                    <td class="num">{{ number_format($item->price) }}</td>
                    <td class="num">{{ number_format($item->subtotal) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <div class="line"><span>جمع محصولات:</span><span>{{ number_format($order->subtotal) }} تومان</span></div>
            <div class="line"><span>هزینه ارسال:</span><span>{{ $order->shipping_cost > 0 ? number_format($order->shipping_cost).' تومان' : 'رایگان' }}</span></div>
            @if($order->discount_amount > 0)
            <div class="line" style="color:#198754"><span>تخفیف:</span><span>- {{ number_format($order->discount_amount) }} تومان</span></div>
            @endif
            <div class="line grand"><span>مبلغ نهایی:</span><span>{{ number_format($order->total) }} تومان</span></div>
        </div>
    </div>

    <div class="inv-foot">
        از خرید شما سپاسگزاریم — فروشگاه مدرن © {{ verta(now())->year }}
    </div>
</div>
</body>
</html>