<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reset Your Password</title>
</head>
<body style="background:#f6f6f6;padding:30px 0;font-family:sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:500px;margin:0 auto;background:#fff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.05);">
        <tr>
            <td style="padding:32px 32px 16px 32px;text-align:center;">
                <h2 style="color:#333;margin-bottom:8px;">Password Reset Request</h2>
                <p style="color:#666;margin-bottom:24px;">Hi,<br>We received a request to reset your password. Click the button below to set a new password for your account.</p>
                <a href="{{ $resetUrl }}" style="display:inline-block;padding:14px 32px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-size:16px;font-weight:bold;margin-bottom:24px;">Reset Password</a>
                <p style="color:#999;font-size:13px;margin-top:24px;">If you did not request a password reset, please ignore this email.<br>This link will expire in 60 minutes.</p>
            </td>
        </tr>
        <tr>
            <td style="padding:0 32px 32px 32px;text-align:center;">
                <hr style="border:none;border-top:1px solid #eee;margin:24px 0;">
                <p style="color:#bbb;font-size:12px;">&copy; {{ date('Y') }} Your Company. All rights reserved.</p>
            </td>
        </tr>
    </table>
</body>
</html> 