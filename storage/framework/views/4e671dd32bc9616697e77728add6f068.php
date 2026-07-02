<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your OTP Code</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            padding: 40px 20px;
        }
        .container {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 24px rgba(0,0,0,0.10);
        }
        .header {
            background: linear-gradient(135deg, #1a3c6b 0%, #2d6a9f 100%);
            padding: 40px 40px 32px;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .header p {
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            margin-top: 6px;
        }
        .shield-icon {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.15);
            border-radius: 50%;
            margin: 0 auto 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
        }
        .body {
            padding: 40px;
        }
        .greeting {
            color: #374151;
            font-size: 15px;
            margin-bottom: 16px;
        }
        .message {
            color: #6b7280;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 32px;
        }
        .otp-box {
            background: linear-gradient(135deg, #f0f7ff 0%, #e8f4ff 100%);
            border: 2px solid #bfdbfe;
            border-radius: 12px;
            text-align: center;
            padding: 28px 20px;
            margin-bottom: 28px;
        }
        .otp-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .otp-code {
            font-size: 42px;
            font-weight: 800;
            letter-spacing: 10px;
            color: #1a3c6b;
            font-family: 'Courier New', monospace;
        }
        .expiry {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 10px;
        }
        .warning {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            border-radius: 6px;
            padding: 12px 16px;
            color: #92400e;
            font-size: 13px;
            line-height: 1.5;
            margin-bottom: 28px;
        }
        .footer {
            border-top: 1px solid #f3f4f6;
            padding: 24px 40px;
            text-align: center;
            background: #f9fafb;
        }
        .footer p {
            color: #9ca3af;
            font-size: 12px;
            line-height: 1.6;
        }
        .footer strong {
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="shield-icon">🔐</div>
            <h1>University Sports Portal</h1>
            <p><?php echo e($type === 'register' ? 'Account Verification' : 'Secure Login'); ?></p>
        </div>

        <!-- Body -->
        <div class="body">
            <p class="greeting">Hello,</p>
            <p class="message">
                <?php if($type === 'register'): ?>
                    Thank you for registering! To complete your account setup, please use the One-Time Password (OTP) below.
                <?php else: ?>
                    We received a login request for your account. Use the OTP below to verify your identity.
                <?php endif; ?>
            </p>

            <!-- OTP Box -->
            <div class="otp-box">
                <div class="otp-label">Your One-Time Password</div>
                <div class="otp-code"><?php echo e($otp); ?></div>
                <div class="expiry">⏱ Valid for <strong>10 minutes</strong></div>
            </div>

            <!-- Warning -->
            <div class="warning">
                ⚠️ <strong>Never share this code with anyone.</strong> The University Sports Portal team will never ask for your OTP. If you did not request this, please ignore this email.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>University Sports Portal</strong></p>
            <p>This is an automated message, please do not reply to this email.</p>
        </div>
    </div>
</body>
</html>
<?php /**PATH D:\university-sports\resources\views/emails/otp.blade.php ENDPATH**/ ?>