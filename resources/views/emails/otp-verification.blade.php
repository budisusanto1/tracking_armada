<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP - Tracking Armada</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .otp-box {
            background: #fff;
            border: 2px solid #667eea;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin: 20px 0;
        }
        .otp-code {
            font-size: 2.5rem;
            font-weight: bold;
            color: #667eea;
            letter-spacing: 0.5rem;
            margin: 10px 0;
        }
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
        }
        .warning-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-mobile-alt"></i> Kode OTP</h1>
        <p>Tracking Armada</p>
    </div>
    
    <div class="content">
        <h2>Halo {{ $user->nama }}!</h2>
        
        <p>Berikut adalah kode OTP untuk verifikasi nomor HP Anda di sistem Tracking Armada:</p>
        
        <div class="otp-box">
            <h3>Kode OTP Anda:</h3>
            <div class="otp-code">{{ $otpCode }}</div>
            <p><strong>Kode berlaku selama 10 menit</strong></p>
        </div>
        
        <div class="info-box">
            <strong>Info:</strong> Masukkan kode OTP di atas pada halaman verifikasi OTP untuk menyelesaikan proses registrasi akun Anda.
        </div>
        
        <div class="warning-box">
            <strong>Peringatan:</strong> Jangan bagikan kode OTP ini kepada siapapun, termasuk petugas customer service. Kode ini bersifat rahasia dan hanya untuk Anda.
        </div>
        
        <p><strong>Langkah verifikasi:</strong></p>
        <ol>
            <li>Buka halaman verifikasi OTP di sistem Tracking Armada</li>
            <li>Masukkan email Anda: <strong>{{ $user->email }}</strong></li>
            <li>Masukkan kode OTP di atas</li>
            <li>Klik tombol "Verifikasi OTP"</li>
            <li>Setelah berhasil, akun Anda akan aktif dan dapat login</li>
        </ol>
        
        <p><strong>Data akun Anda:</strong></p>
        <ul>
            <li><strong>Nama:</strong> {{ $user->nama }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Nomor HP:</strong> {{ $user->phone }}</li>
        </ul>
        
        <p>Jika Anda tidak merasa meminta kode OTP ini, Anda dapat mengabaikan email ini.</p>
        
        <p>Terima kasih,<br>
        <strong>Tim Tracking Armada</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim otomatis oleh sistem Tracking Armada.</p>
        <p>Jangan balas email ini karena tidak akan diproses.</p>
    </div>
</body>
</html>
