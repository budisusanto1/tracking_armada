# Fitur Registrasi User - Tracking Armada

## Overview
Sistem registrasi user dengan verifikasi email dan OTP untuk memastikan keamanan dan validitas data user.

## Fitur Utama

### 1. Form Registrasi
- **Input Fields:**
  - Nama Lengkap
  - Email (unik)
  - Nomor HP (unik)
  - Level User (Admin, Operator, Driver, Manajer)
  - Password
  - Konfirmasi Password

- **Validasi:**
  - Email harus unik dan valid
  - Nomor HP harus unik
  - Password minimal 8 karakter
  - Konfirmasi password harus cocok

### 2. Verifikasi Email
- Sistem mengirim email verifikasi dengan link aktivasi
- Token verifikasi unik untuk setiap user
- Email berisi instruksi lengkap untuk verifikasi

### 3. Verifikasi OTP
- Sistem mengirim kode OTP 6 digit ke email user
- OTP berlaku selama 10 menit
- Fitur kirim ulang OTP dengan countdown 60 detik
- Validasi OTP real-time

### 4. Keamanan
- User tidak bisa login sebelum email dan OTP terverifikasi
- Soft delete untuk semua tabel utama
- Activity logging untuk semua aktivitas user
- Password di-hash menggunakan bcrypt

## Struktur Database

### Tabel Users (Updated)
```sql
- id (primary key)
- nama
- email (unique)
- phone (unique, nullable)
- password
- level (1=Admin, 2=Operator, 3=Driver, 4=Manajer)
- is_email_verified (boolean, default false)
- is_phone_verified (boolean, default false)
- otp_code (6 digit, nullable)
- otp_expires_at (timestamp, nullable)
- email_verification_token (nullable)
- photo (nullable)
- email_verified_at (nullable)
- remember_token
- created_at, updated_at, deleted_at (soft deletes)
```

## Alur Registrasi

1. **User mengisi form registrasi**
   - Validasi input
   - Cek email dan nomor HP unik

2. **Sistem membuat user baru**
   - Password di-hash
   - Status verifikasi = false
   - Generate email verification token

3. **Kirim email verifikasi**
   - Link verifikasi dengan token unik
   - Instruksi lengkap untuk user

4. **User klik link verifikasi**
   - Validasi token
   - Update status email_verified = true
   - Redirect ke halaman OTP

5. **Sistem kirim OTP**
   - Generate kode OTP 6 digit
   - Kirim ke email user
   - Set expiry time 10 menit

6. **User input OTP**
   - Validasi kode OTP
   - Cek expiry time
   - Update status phone_verified = true

7. **Akun aktif**
   - User bisa login
   - Redirect ke dashboard sesuai level

## Routes

```php
// Registration Routes
GET  /register                    - Form registrasi
POST /register                    - Proses registrasi

// Verification Routes
GET  /verification/notice         - Halaman notice verifikasi
GET  /verification/verify/{token} - Verifikasi email
GET  /verification/otp            - Form OTP
POST /verification/otp            - Verifikasi OTP
POST /verification/resend-otp     - Kirim ulang OTP
```

## Controllers

### RegisterController
- `showRegistrationForm()` - Tampilkan form registrasi
- `register()` - Proses registrasi
- `showVerificationNotice()` - Halaman notice
- `verifyEmail($token)` - Verifikasi email
- `showOtpForm()` - Form OTP
- `verifyOtp()` - Verifikasi OTP
- `resendOtp()` - Kirim ulang OTP

## Models

### User Model (Updated)
```php
// New methods
public function isVerified() - Cek apakah user sudah verifikasi
public function generateEmailVerificationToken() - Generate token email
public function generateOtpCode() - Generate kode OTP
public function verifyOtpCode($otp) - Verifikasi OTP
public function markEmailAsVerified() - Mark email terverifikasi
```

## Email Templates

### EmailVerificationMail
- Template email verifikasi
- Link aktivasi
- Instruksi lengkap

### OtpMail
- Template email OTP
- Kode OTP 6 digit
- Peringatan keamanan

## Views

### auth/register.blade.php
- Form registrasi lengkap
- Validasi client-side
- Design responsive

### auth/verification-notice.blade.php
- Instruksi verifikasi
- Langkah-langkah lengkap
- Link kembali ke login

### auth/otp-verification.blade.php
- Form input OTP
- Fitur kirim ulang
- Countdown timer

## Konfigurasi Email

Pastikan konfigurasi email di `.env` sudah benar:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Tracking Armada"
```

## Testing

### Default Accounts (Sudah terverifikasi)
```
Admin:
- Email: admin@tracking.com
- Password: password

Driver 1:
- Email: driver1@tracking.com
- Password: password

Driver 2:
- Email: driver2@tracking.com
- Password: password
```

## Keamanan

1. **Validasi Input**
   - Email dan nomor HP unik
   - Password minimal 8 karakter
   - Validasi format email

2. **Token Security**
   - Email verification token unik
   - OTP 6 digit random
   - Expiry time untuk OTP

3. **Rate Limiting**
   - Pembatasan kirim OTP
   - Countdown untuk kirim ulang

4. **Activity Logging**
   - Log semua aktivitas registrasi
   - Log verifikasi email dan OTP
   - Tracking untuk audit

## Troubleshooting

### Email tidak terkirim
1. Cek konfigurasi SMTP di `.env`
2. Pastikan port dan encryption benar
3. Cek folder spam

### OTP tidak valid
1. Pastikan input 6 digit
2. Cek expiry time (10 menit)
3. Gunakan fitur kirim ulang

### Foreign key error
1. Jalankan `php artisan migrate:fresh`
2. Pastikan urutan migration benar
3. Cek constraint foreign key

## Deployment

1. **Database Migration**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

2. **Email Configuration**
   - Update `.env` dengan SMTP settings
   - Test email functionality

3. **File Permissions**
   - Storage folder writable
   - Cache folder writable

4. **Queue (Optional)**
   - Setup queue untuk email
   - Run queue worker

## Future Enhancements

1. **SMS Integration**
   - Kirim OTP via SMS
   - Integrasi dengan provider SMS

2. **Social Login**
   - Login dengan Google/Facebook
   - OAuth integration

3. **Two-Factor Authentication**
   - 2FA untuk admin
   - Google Authenticator

4. **Email Templates**
   - Customizable templates
   - Multi-language support
