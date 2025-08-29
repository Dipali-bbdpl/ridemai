<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    @php
        $heading = match($purpose) {
            'register' => 'Complete Your Registration',
            'login' => 'Login Verification Code',
            'forgot_password' => 'Reset Your Password',
            'login_with_otp' => 'Login OTP Code',
            default => 'Your OTP Code',
        };
    @endphp
    <title>{{ $heading }}</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <h2>{{ $heading }}</h2>

    <p>Your OTP is <strong>{{ $otp }}</strong></p>
    <p>It expires in 5 minutes. Please do not share this code with anyone.</p>
</body>
</html>

