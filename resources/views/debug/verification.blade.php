<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Verification - Tracking Armada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        .debug-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
        }
        .debug-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .debug-body {
            padding: 2rem;
        }
        .info-box {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 1.5rem;
            margin: 1rem 0;
        }
        .token-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            word-break: break-all;
        }
        .otp-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }
        .otp-code {
            font-size: 2rem;
            font-weight: bold;
            color: #856404;
            letter-spacing: 0.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
            margin: 0.5rem;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="debug-card">
            <div class="debug-header">
                <h2><i class="fas fa-bug"></i> Debug Verification</h2>
                <p class="mb-0">Token Verifikasi dan OTP untuk Testing</p>
            </div>
            
            <div class="debug-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian:</strong> Halaman ini hanya untuk testing karena email belum dikonfigurasi.
                </div>

                <div class="info-box">
                    <h5><i class="fas fa-user"></i> Informasi User</h5>
                    <ul>
                        <li><strong>Nama:</strong> {{ $user->nama }}</li>
                        <li><strong>Email:</strong> {{ $user->email }}</li>
                        <li><strong>Phone:</strong> {{ $user->phone }}</li>
                        <li><strong>Level:</strong> {{ $user->level }}</li>
                        <li><strong>Email Verified:</strong> {{ $user->is_email_verified ? 'Ya' : 'Tidak' }}</li>
                        <li><strong>Phone Verified:</strong> {{ $user->is_phone_verified ? 'Ya' : 'Tidak' }}</li>
                    </ul>
                </div>

                @if($user->email_verification_token)
                <div class="token-box">
                    <h5><i class="fas fa-envelope"></i> Email Verification</h5>
                    <p><strong>Token:</strong> {{ $user->email_verification_token }}</p>
                    <p><strong>Link Verifikasi:</strong></p>
                    <a href="{{ $verificationUrl }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Klik untuk Verifikasi Email
                    </a>
                </div>
                @endif

                @if($otp)
                <div class="otp-box">
                    <h5><i class="fas fa-mobile-alt"></i> Kode OTP</h5>
                    <div class="otp-code">{{ $otp }}</div>
                    <p>Berlaku sampai: {{ $user->otp_expires_at ? $user->otp_expires_at->format('d/m/Y H:i:s') : 'Tidak ada' }}</p>
                    <a href="{{ route('verification.otp') }}" class="btn btn-primary">
                        <i class="fas fa-key"></i> Input OTP
                    </a>
                </div>
                @endif

                @if(!$user->email_verification_token && !$otp)
                <div class="alert alert-info">
                    <i class="fas fa-check-circle"></i>
                    User sudah terverifikasi atau belum ada token/OTP yang digenerate.
                </div>
                @endif

                <div class="info-box">
                    <h5><i class="fas fa-list"></i> Langkah Verifikasi Manual</h5>
                    <ol>
                        <li>Klik link "Verifikasi Email" di atas jika tersedia</li>
                        <li>Setelah email terverifikasi, akan redirect ke halaman OTP</li>
                        <li>Masukkan kode OTP yang ditampilkan di atas</li>
                        <li>Setelah OTP terverifikasi, akun akan aktif</li>
                        <li>Login dengan email dan password yang didaftarkan</li>
                    </ol>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Kembali ke Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus"></i> Registrasi Baru
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
