<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Tracking Armada</title>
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
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 5px;
            margin: 20px 0;
            font-weight: bold;
        }
        .btn:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1><i class="fas fa-envelope-open"></i> Verifikasi Email</h1>
        <p>Tracking Armada</p>
    </div>
    
    <div class="content">
        <h2>Halo {{ $user->nama }}!</h2>
        
        <p>Terima kasih telah mendaftar di sistem Tracking Armada. Untuk mengaktifkan akun Anda, silakan verifikasi email Anda dengan mengklik tombol di bawah ini:</p>
        
        <div style="text-align: center;">
            <a href="{{ $verificationUrl }}" class="btn">
                <i class="fas fa-check"></i> Verifikasi Email
            </a>
        </div>
        
        <div class="info-box">
            <strong>Info:</strong> Jika tombol di atas tidak berfungsi, Anda dapat menyalin dan menempelkan link berikut ke browser Anda:
            <br><br>
            <a href="{{ $verificationUrl }}" style="word-break: break-all;">{{ $verificationUrl }}</a>
        </div>
        
        <p><strong>Langkah selanjutnya setelah verifikasi email:</strong></p>
        <ol>
            <li>Setelah email terverifikasi, Anda akan diarahkan ke halaman verifikasi OTP</li>
            <li>Masukkan kode OTP 6 digit yang telah dikirim ke email Anda</li>
            <li>Setelah kedua verifikasi selesai, akun Anda akan aktif</li>
            <li>Anda dapat login ke sistem dengan email dan password yang telah didaftarkan</li>
        </ol>
        
        <p><strong>Data akun Anda:</strong></p>
        <ul>
            <li><strong>Nama:</strong> {{ $user->nama }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Nomor HP:</strong> {{ $user->phone }}</li>
        </ul>
        
        <p>Jika Anda tidak merasa mendaftar di sistem ini, Anda dapat mengabaikan email ini.</p>
        
        <p>Terima kasih,<br>
        <strong>Tim Tracking Armada</strong></p>
    </div>
    
    <div class="footer">
        <p>Email ini dikirim otomatis oleh sistem Tracking Armada.</p>
        <p>Jangan balas email ini karena tidak akan diproses.</p>
    </div>
</body>
</html>
