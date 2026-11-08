<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بازیابی رمز عبور</title>
</head>
<body style="margin:0; padding:0; background:#f4f6f8; font-family: Tahoma, Vazirmatn, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="90%" style="max-width:560px; background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 2px 10px rgba(0,0,0,.08);">
                    <tr>
                        <td style="background:#0d6efd; padding:24px; text-align:center;">
                            <h1 style="margin:0; color:#ffffff; font-size:22px;">فروشگاه مدرن</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px 28px; color:#333333; line-height:1.9; font-size:15px;">
                            <p style="margin:0 0 12px;">سلام <strong>{{ $name }}</strong> عزیز،</p>
                            <p style="margin:0 0 20px;">
                                ما درخواستی برای بازیابی رمز عبور حساب شما دریافت کردیم.
                                برای تنظیم رمز عبور جدید، روی دکمه زیر کلیک کنید:
                            </p>
                            <p style="text-align:center; margin:28px 0;">
                                <a href="{{ $url }}"
                                   style="display:inline-block; background:#0d6efd; color:#ffffff; text-decoration:none; padding:12px 32px; border-radius:8px; font-weight:bold; font-size:15px;">
                                    بازیابی رمز عبور
                                </a>
                            </p>
                            <p style="margin:0 0 8px; color:#666666; font-size:13px;">
                                اگر دکمه بالا کار نمی‌کند، این لینک را در مرورگر خود کپی کنید:
                            </p>
                            <p style="margin:0; word-break:break-all; color:#0d6efd; font-size:12px;">{{ $url }}</p>
                            <hr style="border:none; border-top:1px solid #eeeeee; margin:24px 0;">
                            <p style="margin:0; color:#999999; font-size:12px;">
                                اگر شما درخواست بازیابی رمز عبور نداده‌اید، این ایمیل را نادیده بگیرید.
                                این لینک تا ۶۰ دقیقه معتبر است.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>