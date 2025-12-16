<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Sistem Tracking Armada

Sistem tracking perjalanan armada berbasis GPS dan jadwal harian yang dibangun dengan Laravel. Sistem ini memungkinkan admin untuk mengelola jadwal armada dan driver untuk melaporkan posisi GPS real-time.

## Fitur Utama

### Admin
- **Dashboard Admin**: Melihat statistik armada, driver, jadwal aktif, dan tracking aktif
- **Manajemen Armada**: Menambah, mengedit, dan menghapus data armada
- **Manajemen Jadwal**: Membuat jadwal harian untuk armada
- **Manajemen Driver**: Menambah dan mengelola driver
- **Peta Tracking**: Melihat posisi real-time semua armada di peta
- **Laporan Harian**: Melihat laporan perjalanan harian dengan statistik

### Driver
- **Dashboard Driver**: Melihat informasi armada dan jadwal hari ini
- **Update GPS**: Melaporkan posisi GPS real-time
- **Kontrol Perjalanan**: Memulai dan mengakhiri perjalanan
- **Riwayat Perjalanan**: Melihat riwayat perjalanan yang telah dilakukan

## Teknologi yang Digunakan

- **Backend**: Laravel 12
- **Database**: MySQL
- **Frontend**: Bootstrap 5, jQuery
- **Maps**: Leaflet.js
- **Icons**: Font Awesome

## Struktur Database

### Tabel Utama
- `users` - Data pengguna (admin, driver)
- `armada` - Data armada/kendaraan
- `driver` - Data driver yang terkait dengan armada
- `jadwal` - Jadwal perjalanan armada
- `tracking` - Data posisi GPS armada
- `riwayat_perjalanan` - Riwayat perjalanan yang telah selesai
- `notifikasi` - Notifikasi sistem

## Instalasi

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL
- Node.js & NPM (untuk asset compilation)

### Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone <repository-url>
   cd tracking_armada
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Setup environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database di .env**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tracking_armada
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Jalankan migration dan seeder**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Compile assets**
   ```bash
   npm run build
   ```

7. **Jalankan server**
   ```bash
   php artisan serve
   ```

## Akun Default

Setelah menjalankan seeder, akun berikut tersedia:

### Admin
- Email: `admin@tracking.com`
- Password: `password`

### Driver
- Email: `driver1@tracking.com`
- Password: `password`
- Email: `driver2@tracking.com`
- Password: `password`

## Penggunaan

### Login
1. Buka browser dan akses `http://localhost:8000`
2. Login dengan akun admin atau driver
3. Sistem akan mengarahkan ke dashboard sesuai role

### Admin Dashboard
1. **Dashboard**: Melihat statistik sistem
2. **Armada**: Kelola data armada
3. **Jadwal**: Buat dan kelola jadwal perjalanan
4. **Tracking**: Lihat peta posisi armada real-time
5. **Driver**: Kelola data driver
6. **Laporan**: Lihat laporan harian

### Driver Dashboard
1. **Dashboard**: Lihat informasi armada dan jadwal
2. **Update Lokasi**: Laporkan posisi GPS
3. **Kontrol Perjalanan**: Mulai/akhiri perjalanan
4. **Riwayat**: Lihat riwayat perjalanan

## API Endpoints

### Driver API
- `POST /driver/update-location` - Update posisi GPS
- `POST /driver/mulai-perjalanan` - Mulai perjalanan
- `POST /driver/selesai-perjalanan` - Akhiri perjalanan

### Admin API
- `GET /admin/tracking/data` - Data tracking untuk peta

## Struktur File

```
tracking_armada/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AdminController.php
│   │   │   ├── AuthController.php
│   │   │   └── DriverController.php
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php
│   │       └── DriverMiddleware.php
│   └── Models/
│       ├── Armada.php
│       ├── Driver.php
│       ├── Jadwal.php
│       ├── Notifikasi.php
│       ├── RiwayatPerjalanan.php
│       ├── Tracking.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       ├── auth/
│       ├── driver/
│       └── layouts/
└── routes/
    └── web.php
```

## Fitur GPS Tracking

### Real-time Tracking
- Driver dapat melaporkan posisi GPS menggunakan browser geolocation API
- Admin dapat melihat posisi semua armada di peta real-time
- Auto-refresh setiap 30 detik

### Status Perjalanan
- **On Time**: Perjalanan sesuai jadwal
- **Delayed**: Perjalanan terlambat
- **Out of Route**: Perjalanan keluar dari rute

## Keamanan

- Authentication menggunakan Laravel's built-in auth
- Middleware untuk mengontrol akses berdasarkan role
- CSRF protection untuk semua form
- Validasi input di semua endpoint

## Deployment

### Production Setup
1. Set `APP_ENV=production` di .env
2. Set `APP_DEBUG=false` di .env
3. Optimize Laravel:
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Setup web server (Apache/Nginx)
5. Setup SSL certificate untuk HTTPS

### Environment Variables
```env
APP_NAME="Tracking Armada"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tracking_armada
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

## Troubleshooting

### Common Issues

1. **Migration Error**
   - Pastikan database sudah dibuat
   - Check koneksi database di .env

2. **Permission Error**
   - Set permission untuk storage dan bootstrap/cache
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

3. **GPS Not Working**
   - Pastikan browser mendukung geolocation
   - Pastikan website menggunakan HTTPS (untuk production)

## Contributing

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

## License

This project is licensed under the MIT License.

## Support

Untuk dukungan teknis, silakan buat issue di repository atau hubungi tim development.
# tracking_armada
"# blok-3-2025" 
