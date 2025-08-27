# Konfigurasi Email - Tracking Armada

## Masalah Saat Ini
Email tidak dikonfigurasi dengan benar. Mail driver menggunakan `log` sehingga email hanya dicatat di log file, tidak benar-benar dikirim.

## Solusi Sementara - Debug Mode
Untuk testing, gunakan debug mode:

1. Daftarkan user baru di: `http://localhost:8000/register`
2. Setelah registrasi, akses: `http://localhost:8000/debug/verification/{email}`
3. Gunakan link verifikasi dan kode OTP yang ditampilkan

## Konfigurasi Email untuk Production

### 1. Gmail Configuration
Tambahkan ke file `.env`:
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

**Catatan untuk Gmail:**
- Gunakan App Password, bukan password normal
- Enable 2-Factor Authentication di akun Gmail
- Generate App Password di: https://myaccount.google.com/apppasswords

### 2. Mailtrap (Development Testing)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@tracking-armada.com
MAIL_FROM_NAME="Tracking Armada"
```

### 3. Mailgun (Production)
```env
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=your-domain.mailgun.org
MAILGUN_SECRET=your-mailgun-secret
MAIL_FROM_ADDRESS=no-reply@your-domain.com
MAIL_FROM_NAME="Tracking Armada"
```

## Testing Email Configuration

Setelah konfigurasi email, test dengan:
```bash
php artisan tinker
Mail::raw('Test email', function($message) {
    $message->to('test@example.com')->subject('Test Email');
});
```

## Menghapus Debug Routes (Production)

Setelah email dikonfigurasi, hapus route debug di `routes/web.php`:
```php
// Hapus bagian ini:
Route::get('/debug/verification/{email}', function($email) {
    // ... debug code
});
```

## Troubleshooting

### Email tidak terkirim
1. Cek konfigurasi SMTP di `.env`
2. Pastikan firewall tidak memblokir port SMTP
3. Cek log error di `storage/logs/laravel.log`

### Gmail App Password
1. Enable 2FA di akun Gmail
2. Generate App Password: Google Account > Security > App passwords
3. Gunakan 16-digit app password (bukan password normal)

### Testing dengan Mailtrap
1. Daftar di mailtrap.io
2. Buat inbox baru
3. Copy SMTP settings ke `.env`
4. Semua email akan tertangkap di Mailtrap inbox
