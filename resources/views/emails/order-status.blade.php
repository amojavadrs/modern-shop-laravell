<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head><meta charset="UTF-8"><title>وضعیت سفارش</title></head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Tahoma,Vazirmatn,sans-serif;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
<tr><td align="center">
<table role="presentation" width="90%" style="max-width:560px;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.08);">
<tr><td style="background:#0d6efd;padding:24px;text-align:center;"><h1 style="margin:0;color:#fff;font-size:22px;">فروشگاه مدرن</h1></td></tr>
<tr><td style="padding:32px 28px;color:#333;line-height:1.9;font-size:15px;">
<p style="margin:0 0 12px;">سلام <strong>{{ $order->full_name }}</strong> عزیز،</p>
<p style="margin:0 0 20px;">وضعیت سفارش شما به آدرس زیر به‌روزرسانی شد:</p>
<table role="presentation" width="100%" style="background:#f8f9fa;border-radius:8px;margin-bottom:20px;">
<tr><td style="padding:14px 18px;"><span style="color:#666;">شماره سفارش:</span> <strong>{{ $order->order_number }}</strong></td></tr>
<tr><td style="padding:0 18px 14px;"><span style="color:#666;">وضعیت جدید:</span> <strong style="color:#0d6efd;">{{ $statusLabel }}</strong></td></tr>
<tr><td style="padding:0 18px 14px;"><span style="color:#666;">مبلغ کل:</span> <strong>{{ number_format($order->total) }} تومان</strong></td></tr>
</table>
<p style="text-align:center;margin:24px 0;">
<a href="{{ url('/orders/' . $order->id) }}" style="display:inline-block;background:#0d6efd;color:#fff;text-decoration:none;padding:12px 32px;border-radius:8px;font-weight:bold;">مشاهده جزئیات سفارش</a>
</p>
<hr style="border:none;border-top:1px solid #eee;margin:24px 0;">
<p style="margin:0;color:#999;font-size:12px;">اگر این سفارش را ثبت نکرده‌اید، این ایمیل را نادیده بگیرید.</p>
</td></tr>
</table>
</td></tr>
</table>
</body>
</html>