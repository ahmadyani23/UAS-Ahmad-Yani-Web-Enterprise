<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Sleepy Panda</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #1e2749 0%, #2d3561 100%);
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
            color: #333333;
        }
        .otp-box {
            background-color: #f8f9fa;
            border: 2px dashed #1abc9c;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .otp-code {
            font-size: 32px;
            font-weight: bold;
            color: #1abc9c;
            letter-spacing: 5px;
        }
        .password-box {
            background-color: #e8f5e9;
            border-left: 4px solid #1abc9c;
            padding: 15px;
            margin: 20px 0;
        }
        .password-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .password-text {
            font-size: 18px;
            font-weight: bold;
            color: #2d3561;
            font-family: monospace;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            color: #666666;
            font-size: 12px;
        }
        .note {
            background-color: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🐼 Sleepy Panda</h1>
            <p>Reset Password Request</p>
        </div>
        
        <div class="content">
            <h2>Halo, {{ $user->name }}!</h2>
            <p>Kami menerima permintaan untuk mereset password akun Anda. Berikut adalah informasi yang Anda butuhkan:</p>
            
            <div class="otp-box">
                <p style="margin: 0; color: #666; font-size: 14px;">Kode OTP Anda</p>
                <div class="otp-code">{{ $otp }}</div>
                <p style="margin: 10px 0 0 0; color: #999; font-size: 12px;">Berlaku untuk 15 menit</p>
            </div>
            
            <div class="password-box">
                <div class="password-label">Password Sementara:</div>
                <div class="password-text">{{ $tempPassword }}</div>
            </div>
            
            <div class="note">
                <strong>⚠️ Penting:</strong>
                <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                    <li>Gunakan password sementara di atas untuk login</li>
                    <li>Segera ubah password Anda setelah login</li>
                    <li>Jangan bagikan kode OTP dan password ini kepada siapapun</li>
                    <li>Abaikan email ini jika Anda tidak melakukan permintaan reset password</li>
                </ul>
            </div>
            
            <p>Jika Anda mengalami kesulitan, silakan hubungi tim support kami.</p>
            
            <p style="margin-top: 30px;">
                Terima kasih,<br>
                <strong>Tim Sleepy Panda</strong>
            </p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim secara otomatis, mohon tidak membalas email ini.</p>
            <p>&copy; 2024 Sleepy Panda. All rights reserved.</p>
        </div>
    </div>
</body>
</html>