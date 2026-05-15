<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Your OTP Code</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .logo { color: #f05a00; font-size: 24px; font-weight: bold; margin-bottom: 20px; }
        .otp-box {
            background: #f9f9f9;
            border: 2px dashed #f05a00;
            padding: 15px;
            font-size: 32px;
            letter-spacing: 5px;
            font-weight: bold;
            color: #333;
            margin: 20px auto;
            width: fit-content;
            border-radius: 8px;
            cursor: pointer;
        }
        .footer { font-size: 12px; color: #777; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">Deep Escorts 🐼</div>
        <h2>Hello, {{ $userName }}!</h2>
        <p>You requested an OTP verification code. Here is your code:</p>

        <!-- We use a tiny script for copying to clipboard inside the email,
             Note: JS is blocked in most email clients (like Gmail), so we make it
             easy to manually select as well. -->
        <div class="otp-box" id="otpCode" title="Copy to clipboard" onclick="copyOtp()">{{ $otp }}</div>

        <p><i>Click the code above to copy it! (If supported by your email client)</i></p>

        <p>This code will expire in 10 minutes. If you didn't request this, please ignore this email.</p>

        <div class="footer">
            &copy; {{ date('Y') }} Deep Escorts. All rights reserved.
        </div>
    </div>

    <script>
        function copyOtp() {
            var otp = document.getElementById("otpCode").innerText;
            navigator.clipboard.writeText(otp).then(function() {
                alert("OTP Copied: " + otp);
            }).catch(function(err) {
                console.error('Could not copy text: ', err);
            });
        }
    </script>
</body>
</html>
