<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ForgotPasswordOtpController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\Peternak\DashboardController;
use App\Http\Controllers\Peternak\JualController;
use App\Http\Controllers\Peternak\KesehatanController;
use App\Http\Controllers\Peternak\LaporanController;
use App\Http\Controllers\Peternak\PakanController;
use App\Http\Controllers\Peternak\PesanController;
use App\Http\Controllers\Peternak\TernakController;
use Illuminate\Support\Facades\Route;

// ================= PUBLIC MARKETING PAGES =================
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PageController::class, 'tentang'])->name('tentang');
Route::get('/layanan', [PageController::class, 'layanan'])->name('layanan');
Route::get('/panduan', [PageController::class, 'panduan'])->name('panduan');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [PageController::class, 'kirimKontak'])->name('kontak.kirim');

// ================= AUTHENTICATION ROUTES =================
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::get('/masuk', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1')->name('login.post');

Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::get('/daftar', [AuthController::class, 'registerForm']);
Route::post('/register/send-otp', [AuthController::class, 'sendRegisterOtp'])->middleware('throttle:10,1')->name('register.otp.send');
Route::post('/register/verify-otp', [AuthController::class, 'verifyRegisterOtp'])->name('register.otp.verify');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.post');

Route::get('/demo-login/{role}', [AuthController::class, 'demoLogin'])->name('login.demo');

// Password Reset Routes (OTP-based)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [ForgotPasswordOtpController::class, 'showRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordOtpController::class, 'sendOtp'])->name('password.email');
    Route::post('/verify-otp', [ForgotPasswordOtpController::class, 'verifyOtp'])->name('password.otp.verify');
    Route::get('/reset-password', [ForgotPasswordOtpController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ForgotPasswordOtpController::class, 'resetPassword'])->name('password.update');
});

// OAuth Authentication Routes (Laravel Socialite)
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::get('/auth/facebook', [SocialAuthController::class, 'redirectToFacebook'])->name('auth.facebook');
Route::get('/auth/facebook/callback', [SocialAuthController::class, 'handleFacebookCallback'])->name('auth.facebook.callback');
Route::get('/auth/{provider}', [SocialAuthController::class, 'redirect'])->name('auth.social');
Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])->name('auth.social.callback');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= USER PROFILE & NOTIFICATIONS ROUTE =================
Route::middleware('auth')->group(function () {
    Route::get('/akun', [ProfileController::class, 'index'])->name('akun.index');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/notifikasi/baca-semua', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifikasi/{id}/baca', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// ================= USER / PETERNAK PORTAL =================
Route::middleware(['auth', 'role:peternak'])->group(function () {
    // 1. Dashboard Pengguna
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. Manajemen Ternak
    Route::get('/ternak', [TernakController::class, 'index'])->name('ternak.index');
    Route::get('/ternak/generate-kode', [TernakController::class, 'generateKode'])->name('ternak.generateKode');
    Route::post('/ternak', [TernakController::class, 'store'])->name('ternak.store');
    Route::put('/ternak/{ternak}', [TernakController::class, 'update'])->name('ternak.update');
    Route::delete('/ternak/{ternak}', [TernakController::class, 'destroy'])->name('ternak.destroy');

    // 3. Monitoring Kesehatan & Jadwal Vaksin
    Route::get('/kesehatan', [KesehatanController::class, 'index'])->name('kesehatan.index');
    Route::post('/kesehatan', [KesehatanController::class, 'store'])->name('kesehatan.store');
    Route::put('/kesehatan/{kesehatan}', [KesehatanController::class, 'update'])->name('kesehatan.update');
    Route::delete('/kesehatan/{kesehatan}', [KesehatanController::class, 'destroy'])->name('kesehatan.destroy');
    Route::post('/kesehatan/jadwal-vaksin', [KesehatanController::class, 'storeJadwalVaksin'])->name('kesehatan.jadwal.store');
    Route::put('/kesehatan/jadwal-vaksin/{jadwalVaksin}', [KesehatanController::class, 'updateJadwalVaksin'])->name('kesehatan.jadwal.update');
    Route::patch('/kesehatan/jadwal-vaksin/{jadwalVaksin}/selesai', [KesehatanController::class, 'selesaikanJadwalVaksin'])->name('kesehatan.jadwal.selesai');
    Route::delete('/kesehatan/jadwal-vaksin/{jadwalVaksin}', [KesehatanController::class, 'destroyJadwalVaksin'])->name('kesehatan.jadwal.destroy');

    // 4. Manajemen Pakan (Jadwal Pemberian Pakan Harian)
    Route::get('/pakan', [PakanController::class, 'index'])->name('pakan.index');
    Route::post('/pakan', [PakanController::class, 'store'])->name('pakan.store');
    Route::put('/pakan/{pakan}', [PakanController::class, 'update'])->name('pakan.update');
    Route::patch('/pakan/{pakan}/status', [PakanController::class, 'toggleStatus'])->name('pakan.toggleStatus');
    Route::delete('/pakan/{pakan}', [PakanController::class, 'destroy'])->name('pakan.destroy');

    // 5. Penjualan Kambing (Jual)
    Route::get('/jual', [JualController::class, 'index'])->name('jual.index');
    Route::post('/jual', [JualController::class, 'store'])->name('jual.store');
    Route::patch('/jual/{penjualan}/status', [JualController::class, 'updateStatus'])->name('jual.status');
    Route::delete('/jual/{penjualan}', [JualController::class, 'destroy'])->name('jual.destroy');

    // 6. Laporan Peternakan & Keuangan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // 7. Kirim Pesan ke Tim Kami & Inbox
    Route::get('/kirim-pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::post('/kirim-pesan', [PesanController::class, 'store'])->name('pesan.store');
    Route::get('/inbox', [PesanController::class, 'inbox'])->name('inbox.index');
});

// ================= ADMINISTRATOR PORTAL =================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/peternak', [AdminController::class, 'peternak'])->name('peternak');
    Route::patch('/peternak/{user}/toggle', [AdminController::class, 'toggleStatusPeternak'])->name('peternak.toggle');
    Route::get('/pesan', [AdminController::class, 'pesanKontak'])->name('pesan');
    Route::patch('/pesan/{pesanKontak}/dibaca', [AdminController::class, 'tandaiDibacaPesan'])->name('pesan.dibaca');
    Route::post('/pesan/{pesanKontak}/balas', [AdminController::class, 'balasPesanKontak'])->name('pesan.balas');
    Route::delete('/pesan/{pesanKontak}', [AdminController::class, 'hapusPesanKontak'])->name('pesan.destroy');
});
