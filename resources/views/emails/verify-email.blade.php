<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email Address</title>
</head>

<body style="font-family:'Helvetica Neue', Arial, sans-serif;font-size: 16px;color:#424d57;line-height:1.8;max-width:600px;margin:0 auto;padding:20px;background-color:#f5f5f5">
    <div style="background-color:#ffffff;padding:40px;border-radius:8px;box-shadow:0 2px 4px rgba(0,0,0,0.1)">
        <h2 style="color:#3a3db3;margin-top:0">Verify Your Email Address</h2>

        <p>Hello {{ $user->name }},</p>

        <p>Thank you for registering with {{ $appName }}. Please verify your email address by clicking the button below:</p>

        <div style="text-align:center;margin:30px 0">
            <a href="{{ $verificationUrl }}" style="display:inline-block;padding:12px 30px;background-color:#3a3db3;color:#ffffff;text-decoration:none;border-radius:5px;font-weight:bold">
                Verify Email Address
            </a>
        </div>

        <p style="color:#666;font-size:14px">
            If you did not create an account, no further action is required.
        </p>

        <p style="color:#666;font-size:14px;margin-top:30px">
            This verification link will expire in 60 minutes.
        </p>

        <p style="color:#666;font-size:14px;margin-top:20px">
            If the button doesn't work, copy and paste this link into your browser:<br>
            <a href="{{ $verificationUrl }}" style="color:#3a3db3;word-break:break-all">{{ $verificationUrl }}</a>
        </p>

        <hr style="border:none;border-top:1px solid #eee;margin:30px 0">

        <p style="color:#999;font-size:12px;margin:0">
            &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
        </p>
    </div>
</body>

</html>