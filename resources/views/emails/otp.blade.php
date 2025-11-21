<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode OTP Verifikasi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #3b82f6, #8b5cf6); padding: 30px; text-align: center; color: white; }
        .content { padding: 30px; }
        .otp-code { background: #f1f5f9; border: 2px dashed #3b82f6; border-radius: 8px; padding: 20px; text-align: center; margin: 20px 0; }
        .otp-number { font-size: 32px; font-weight: bold; color: #1e40af; letter-spacing: 8px; font-family: monospace; }
        .footer { background: #f8fafc; padding: 20px; text-align: center; color: #64748b; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 24px;">SMK Bakti Nusantara 666</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Kode Verifikasi OTP</p>
        </div>
        
        <div class="content">
            <h2 style="color: #1e293b; margin-bottom: 20px;">Halo, {{ $userName }}!</h2>
            
            <p style="color: #475569; line-height: 1.6;">
                Terima kasih telah mendaftar di SMK Bakti Nusantara 666. Untuk menyelesaikan proses registrasi, silakan masukkan kode OTP berikut:
            </p>
            
            <div class="otp-code">
                <p style="margin: 0 0 10px 0; color: #64748b; font-size: 14px;">Kode OTP Anda:</p>
                <div class="otp-number">{{ $otpCode }}</div>
                <p style="margin: 10px 0 0 0; color: #ef4444; font-size: 14px;">⏰ Berlaku selama 10 menit</p>
            </div>
            
            <p style="color: #475569; line-height: 1.6;">
                Jika Anda tidak melakukan registrasi, abaikan email ini. Kode OTP ini bersifat rahasia, jangan bagikan kepada siapapun.
            </p>
            
            <div style="background: #fef3c7; border-left: 4px solid #f59e0b; padding: 15px; margin: 20px 0; border-radius: 4px;">
                <p style="margin: 0; color: #92400e; font-size: 14px;">
                    <strong>⚠️ Penting:</strong> Masukkan kode ini di halaman verifikasi dalam waktu 10 menit.
                </p>
            </div>
        </div>
        
        <div class="footer">
            <p style="margin: 0;">© 2024 SMK Bakti Nusantara 666. Semua hak dilindungi.</p>
            <p style="margin: 5px 0 0 0;">Email ini dikirim secara otomatis, mohon tidak membalas.</p>
        </div>
    </div>
</body>
</html>