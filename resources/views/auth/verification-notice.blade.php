<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Akun - Tracking Armada</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .verification-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 600px;
        }
        .verification-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .verification-body {
            padding: 2rem;
        }
        .verification-steps {
            margin: 2rem 0;
        }
        .step {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 10px;
            background: #f8f9fa;
        }
        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #667eea;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
        }
        .step-content h5 {
            margin: 0;
            color: #333;
        }
        .step-content p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
        .login-link {
            text-align: center;
            margin-top: 1rem;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <div class="verification-header">
            <h2><i class="fas fa-envelope-open"></i> Verifikasi Akun</h2>
            <p class="mb-0">Langkah-langkah untuk mengaktifkan akun Anda</p>
        </div>
        
        <div class="verification-body">
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <div class="verification-steps">
                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="step-content">
                        <h5>1. Verifikasi Email</h5>
                        <p>Kami telah mengirimkan link verifikasi ke email Anda. Silakan cek inbox atau folder spam, lalu klik link tersebut untuk memverifikasi email.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="step-content">
                        <h5>2. Verifikasi Nomor HP</h5>
                        <p>Setelah email terverifikasi, Anda akan diarahkan ke halaman verifikasi OTP. Masukkan kode 6 digit yang telah dikirim ke email Anda.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-icon">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="step-content">
                        <h5>3. Login ke Sistem</h5>
                        <p>Setelah kedua verifikasi selesai, akun Anda akan aktif dan Anda dapat login ke sistem.</p>
                    </div>
                </div>
            </div>

            @if (session('verificationUrl'))
            <div class="alert alert-success">
                <i class="fas fa-link"></i>
                Link verifikasi untuk testing: 
                <a href="{{ session('verificationUrl') }}">{{ session('verificationUrl') }}</a>
            </div>
            @endif

            @if (session('otp'))
            <div class="alert alert-info">
                <i class="fas fa-key"></i>
                OTP (testing): <strong>{{ session('otp') }}</strong>
            </div>
            @endif

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Penting:</strong> Jika Anda tidak menerima email verifikasi, silakan cek folder spam atau hubungi administrator.
            </div>

            <div class="alert alert-warning">
                <i class="fas fa-bug"></i>
                <strong>Debug Mode:</strong> Jika email tidak dikonfigurasi, Anda dapat menggunakan link debug berikut:
                <br><br>
                <small>Format: <code>/debug/verification/{email}</code></small>
                <br>
                Contoh: <a href="/debug/verification/test@example.com" target="_blank">Debug Verification</a>
            </div>

            <div class="d-grid gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Kembali ke Login
                </a>
                <form method="POST" action="{{ route('verification.resend-email') }}" class="mt-2">
                    @csrf
                    <input type="hidden" name="email" value="{{ session('email') }}">
                    <button type="submit" class="btn btn-outline-light">
                        <i class="fas fa-paper-plane"></i> Kirim Ulang Email Verifikasi
                    </button>
                </form>
            </div>

            <div class="login-link">
                <p>Sudah verifikasi? <a href="{{ route('login') }}">Login di sini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
