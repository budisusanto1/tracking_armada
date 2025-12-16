<?php

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\AdminController;
use Illuminate\Auth\Events\PasswordReset;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ActivityLogController;
// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Verification Routes
Route::get('/verification/notice', [RegisterController::class, 'showVerificationNotice'])->name('verification.notice');
Route::get('/verification/verify/{token}', [RegisterController::class, 'verifyEmail'])->name('verification.verify');
Route::get('/verification/otp', [RegisterController::class, 'showOtpForm'])->name('verification.otp');
Route::post('/verification/otp', [RegisterController::class, 'verifyOtp'])->name('verification.otp.verify');
Route::post('/verification/resend-otp', [RegisterController::class, 'resendOtp'])->name('verification.resend-otp');
Route::post('/verification/resend-email', [RegisterController::class, 'resendEmailVerification'])->name('verification.resend-email');

// Debug Routes (untuk testing saat email tidak dikonfigurasi)
Route::get('/debug/verification/{email}', function($email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        return 'User tidak ditemukan';
    }

    $verificationUrl = route('verification.verify', $user->email_verification_token);
    $otp = $user->otp_code;

    return view('debug.verification', compact('user', 'verificationUrl', 'otp'));
})->name('debug.verification');

// Password reset routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);

    $status = Password::sendResetLink(
        $request->only('email')
    );

    return $status === Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->name('password.email');

Route::get('/reset-password/{token}', function ($token) {
    return view('auth.reset-password', ['token' => $token]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password)
            ])->setRememberToken(Str::random(60));

            $user->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    // Armada Management
    Route::get('/armada', [AdminController::class, 'armadaIndex'])->name('admin.armada.index');
    Route::get('/armada/create', [AdminController::class, 'armadaCreate'])->name('admin.armada.create');
    Route::get('/armada/{id}/edit', [AdminController::class, 'armadaEdit'])->name('admin.armada.edit');
    Route::post('/armada', [AdminController::class, 'armadaStore'])->name('admin.armada.store');
    Route::put('/armada/{id}', [AdminController::class, 'armadaUpdate'])->name('admin.armada.update');
    Route::delete('/armada/{id}', [AdminController::class, 'armadaDestroy'])->name('admin.armada.destroy');

    // Jadwal Management
    Route::get('/jadwal', [AdminController::class, 'jadwalIndex'])->name('admin.jadwal.index');
    Route::get('/jadwal/create', [AdminController::class, 'jadwalCreate'])->name('admin.jadwal.create');
    Route::post('/jadwal', [AdminController::class, 'jadwalStore'])->name('admin.jadwal.store');
    Route::get('/jadwal/{jadwal:id_jadwal}', [AdminController::class, 'jadwalShow'])->name('admin.jadwal.show');
    Route::get('/jadwal/{jadwal:id_jadwal}/edit', [AdminController::class, 'jadwalEdit'])->name('admin.jadwal.edit');
    Route::put('/jadwal/{jadwal:id_jadwal}', [AdminController::class, 'jadwalUpdate'])->name('admin.jadwal.update');
    Route::delete('/jadwal/{jadwal:id_jadwal}', [AdminController::class, 'jadwalDestroy'])->name('admin.jadwal.destroy');

    // Tracking
    Route::get('/tracking', [AdminController::class, 'trackingIndex'])->name('admin.tracking.index');
    Route::get('/tracking/map', [AdminController::class, 'trackingMap'])->name('admin.tracking.map');
    Route::get('/tracking/data', [AdminController::class, 'trackingData'])->name('admin.tracking.data');

    // Driver Management
    Route::get('/driver', [AdminController::class, 'driverIndex'])->name('admin.driver.index');
    Route::get('/driver/create', [AdminController::class, 'driverCreate'])->name('admin.driver.create');
    Route::post('/driver', [AdminController::class, 'driverStore'])->name('admin.driver.store');
    Route::get('/driver/{id}/edit', [AdminController::class, 'driverEdit'])->name('admin.driver.edit');
    Route::put('/driver/{id}', [AdminController::class, 'driverUpdate'])->name('admin.driver.update');
    Route::delete('/driver/{id}', [AdminController::class, 'driverDestroy'])->name('admin.driver.destroy');

    // Laporan
    Route::get('/laporan/harian', [AdminController::class, 'laporanHarian'])->name('admin.laporan.harian');

    // User Management
    Route::resource('users', UserController::class, ['as' => 'admin']);
    Route::put('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('admin.users.reset-password');
    Route::get('/users/{user}/activity-log', [UserController::class, 'activityLog'])->name('admin.users.activity-log');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
    Route::post('/settings', [SettingController::class, 'store'])->name('admin.settings.store');
    Route::delete('/settings/{setting}', [SettingController::class, 'destroy'])->name('admin.settings.destroy');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('admin.activity-logs.index');
    Route::get('/activity-logs/{activity}', [ActivityLogController::class, 'show'])->name('admin.activity-logs.show');
    Route::get('/activity-logs/export', [ActivityLogController::class, 'export'])->name('admin.activity-logs.export');
    Route::post('/activity-logs/clear', [ActivityLogController::class, 'clear'])->name('admin.activity-logs.clear');
});

// Driver Routes
Route::prefix('driver')->middleware(['auth', 'driver'])->group(function () {
    Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('driver.dashboard');
    Route::get('/jadwal', [DriverController::class, 'jadwalHariIni'])->name('driver.jadwal');
    Route::get('/riwayat', [DriverController::class, 'riwayatPerjalanan'])->name('driver.riwayat');

    // API Routes for GPS tracking
    Route::post('/update-location', [DriverController::class, 'updateLocation'])->name('driver.update-location');
    Route::post('/mulai-perjalanan', [DriverController::class, 'mulaiPerjalanan'])->name('driver.mulai-perjalanan');
    Route::post('/selesai-perjalanan', [DriverController::class, 'selesaiPerjalanan'])->name('driver.selesai-perjalanan');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::put('/profile/change-password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::get('/profile/activity-log', [ProfileController::class, 'activityLog'])->name('profile.activity-log');
});

// Default dashboard redirect
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect('/admin/dashboard');
    } elseif ($user->isDriver()) {
        return redirect('/driver/dashboard');
    }
    return redirect('/login');
})->middleware('auth')->name('dashboard');

Route::get('/chat', function () {
    return view('ai');
})->name('chat.ai');


Route::post('/send', [AIController::class, 'chat'])->name('send.chat');

