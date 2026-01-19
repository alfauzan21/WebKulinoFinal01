<!DOCTYPE html>
<html>

<head>
    <title>Verification Code</title>
</head>

<body style="font-family: sans-serif; background-color: #f4f4f9; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; padding: 40px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <div style="text-align: center; margin-bottom: 20px;">
            <h2 style="color: #4f46e5;">Web Kulino</h2>
        </div>
        <p style="color: #333; font-size: 16px;">Hello,</p>
        <p style="color: #666; font-size: 16px;">Thank you for registering. Please use the following code to verify your
            email address:</p>

        <div style="text-align: center; margin: 30px 0;">
            <span
                style="display: inline-block; background-color: #f0fdf4; color: #15803d; font-size: 32px; font-weight: bold; letter-spacing: 5px; padding: 15px 30px; border-radius: 8px; border: 1px solid #bbf7d0;">
                {{ $code }}
            </span>
        </div>

        <p style="color: #666; font-size: 14px;">If you did not request this code, please ignore this email.</p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 30px 0;">
        <div style="text-align: center; color: #999; font-size: 12px;">
            &copy; {{ date('Y') }} Web Kulino. All rights reserved.
        </div>
    </div>
</body>

</html>
