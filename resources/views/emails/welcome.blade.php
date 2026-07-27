<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to Deep Escorts</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; margin: 0; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .logo { color: #3d1fbd; font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .badge {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, #3d1fbd, #2b1590);
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .badge span { color: #fff; font-size: 30px; line-height: 64px; }
        h2 { color: #1a1a1a; margin-bottom: 6px; }
        p { color: #555; line-height: 1.6; }
        .cta {
            display: inline-block;
            margin-top: 20px;
            background: #3d1fbd;
            color: #ffffff !important;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 8px;
            font-weight: bold;
        }
        .footer { font-size: 12px; color: #777; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">DEEP</div>
        <div class="badge"><span>&#10003;</span></div>
        <h2>Hello, {{ $user->name }}!</h2>
        <p>Your email address <strong>{{ $user->email }}</strong> has been verified successfully. Your account is now fully active.</p>
        <p>You can now post ads, manage your listings, and use all features of Deep Escorts.</p>

        <a href="{{ route('dashboard') }}" class="cta">Go to Dashboard</a>

        <div class="footer">
            &copy; {{ date('Y') }} Deep Escorts. All rights reserved.<br>
            If you didn't create this account, please contact our support team immediately.
        </div>
    </div>
</body>
</html>