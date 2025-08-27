<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verifikasi OTP - Tracking Armada</title>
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
        .otp-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .otp-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .otp-body {
            padding: 2rem;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
        .btn-outline-primary {
            border-color: #667eea;
            color: #667eea;
        }
        .btn-outline-primary:hover {
            background-color: #667eea;
            border-color: #667eea;
        }
        .otp-input {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 0.5rem;
        }
        .resend-link {
            text-align: center;
            margin-top: 1rem;
        }
        .resend-link a {
            color: #667eea;
            text-decoration: none;
        }
        .resend-link a:hover {
            text-decoration: underline;
        }
        .countdown {
            color: #6c757d;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="otp-card">
        <div class="otp-header">
            <h2><i class="fas fa-mobile-alt"></i> Verifikasi OTP</h2>
            <p class="mb-0">Masukkan kode OTP 6 digit yang telah dikirim</p>
        </div>
        
        <div class="otp-body">
            @if (session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <strong>Info:</strong> Kode OTP telah dikirim ke email Anda. Kode berlaku selama 10 menit.
            </div>

            <form method="POST" action="{{ route('verification.otp.verify') }}" id="otpForm">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i> Email
                    </label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email', session('email')) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="otp" class="form-label">
                        <i class="fas fa-key"></i> Kode OTP
                    </label>
                    <input type="text" class="form-control otp-input @error('otp') is-invalid @enderror" 
                           id="otp" name="otp" value="{{ old('otp') }}" 
                           maxlength="6" placeholder="000000" required>
                    @error('otp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Masukkan 6 digit kode OTP</div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check"></i> Verifikasi OTP
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="resendBtn" onclick="resendOtp()">
                        <i class="fas fa-redo"></i> Kirim Ulang OTP
                    </button>
                </div>
            </form>

            <div class="resend-link">
                <p>Kembali ke <a href="{{ route('login') }}">halaman login</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto format OTP input
        document.getElementById('otp').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 6) {
                value = value.substring(0, 6);
            }
            e.target.value = value;
        });

        // Resend OTP function
        function resendOtp() {
            const email = document.getElementById('email').value;
            if (!email) {
                alert('Silakan masukkan email terlebih dahulu');
                return;
            }

            const resendBtn = document.getElementById('resendBtn');
            resendBtn.disabled = true;
            resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';

            fetch('{{ route("verification.resend-otp") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ email: email })
            })
            .then(response => response.json())
            .then(data => {
                if (data.message) {
                    alert(data.message);
                    // Start countdown
                    let countdown = 60;
                    const countdownInterval = setInterval(() => {
                        resendBtn.innerHTML = `<i class="fas fa-clock"></i> Kirim Ulang (${countdown}s)`;
                        countdown--;
                        if (countdown < 0) {
                            clearInterval(countdownInterval);
                            resendBtn.disabled = false;
                            resendBtn.innerHTML = '<i class="fas fa-redo"></i> Kirim Ulang OTP';
                        }
                    }, 1000);
                } else {
                    alert(data.error || 'Terjadi kesalahan');
                    resendBtn.disabled = false;
                    resendBtn.innerHTML = '<i class="fas fa-redo"></i> Kirim Ulang OTP';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat mengirim OTP');
                resendBtn.disabled = false;
                resendBtn.innerHTML = '<i class="fas fa-redo"></i> Kirim Ulang OTP';
            });
        }
    </script>
</body>
</html>
