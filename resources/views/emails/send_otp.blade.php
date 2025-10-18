<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>رمز التحقق</title>
</head>

<body style="font-family: 'Tahoma', Arial, sans-serif; background-color: #e6f7ff; margin: 0; padding: 20px;">

    <table width="100%" cellpadding="0" cellspacing="0"
        style="max-width: 600px; margin: auto; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 6px 18px rgba(0,0,0,0.08); position: relative;">

        <!-- Decorative circles -->
        <div style="position: absolute; top: -40px; right: -40px; width: 100px; height: 100px; border-radius: 50%; background: #6fb66a; opacity: 0.4;"></div>
        <div style="position: absolute; bottom: -40px; left: -40px; width: 120px; height: 120px; border-radius: 50%; background: #6fb66a; opacity: 0.3;"></div>

        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #6fb66a, #6fb66a); color: #ffffff; text-align: center; padding: 25px; font-size: 24px; font-weight: bold;">
                رمز التحقق
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding: 35px 25px; text-align: center; color: #333;">
                <h2 style="margin-bottom: 15px; color: #6fb66a;">كود التحقق الخاص بك:</h2>
                <div style="display: inline-block; background: #e6faff; padding: 15px 30px; border-radius: 10px; font-size: 30px; font-weight: bold; color: #6fb66a; letter-spacing: 4px; box-shadow: 0 3px 8px rgba(0,0,0,0.05);">
                    {{ $otp }}
                </div>
                <p style="font-size: 15px; color: #555; margin-top: 25px; line-height: 1.7;">
                    هذا الكود صالح لمدة <strong style="color:#6fb66a;">5 دقائق</strong> فقط.<br>
                    الرجاء عدم مشاركته مع أي شخص حفاظًا على أمان حسابك.
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background: #f4fbfd; text-align: center; font-size: 13px; color: #777; padding: 18px;">
                هذه الرسالة أُرسلت إليك تلقائيًا، لا تقم بالرد عليها.
            </td>
        </tr>
    </table>

</body>

</html>
