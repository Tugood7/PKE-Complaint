<?php

use App\Http\Controllers\Admin\DasborController;
use App\Http\Controllers\Admin\KategoriLaporanController;
use App\Http\Controllers\Admin\LaporanAdminController;
use App\Http\Controllers\Admin\StatusLaporanController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Auth\MasukController;
use App\Http\Controllers\Auth\DaftarController;
use App\Http\Controllers\User\BerandaController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\LaporanController as UserLaporanController;
use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Route;

/**
 * RUTE BUAT VERIFIKASI KODE (OTP) GMAIL
 * ------------------------------------------------
 * 1. Bagian tampilan: buat user ngetik kode
 * 2. Bagian proses: buat nge-cek kodenya bener apa gak
 */
Route::get('/verifikasi-kode', [OtpController::class, 'index'])->name('otp.index');
Route::post('/verifikasi-kode', [OtpController::class, 'store'])->name('otp.store');

Route::get('/', [BerandaController::class, 'index']) ->middleware('auth')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/laporan', [UserLaporanController::class, 'index'])->name('report.index');
    Route::get('/laporan/vicon', [UserLaporanController::class, 'vicon'])->name('report.vicon'); // [BARU] Halaman landing Vicon
    Route::post('/laporan/vicon', [UserLaporanController::class, 'viconStore'])->name('report.vicon.store'); // [BARU] Proses simpan request vicon
    Route::get('/laporan/{code}', [UserLaporanController::class, 'show'])->name('report.show');
    
    Route::get('/ambil-laporan', [UserLaporanController::class, 'take'])->name('report.take');
    Route::get('/pratinjau', [UserLaporanController::class, 'preview'])->name('report.preview');
    Route::get('/buat-laporan', [UserLaporanController::class, 'create'])->name('report.create');
    Route::post('/buat-laporan', [UserLaporanController::class, 'store'])->name('report.store');
    Route::get('/laporan-sukses', [UserLaporanController::class, 'success'])->name('report.success');

    Route::get('/laporan-saya', [UserLaporanController::class, 'myReport'])->name('report.my-report');
    
    // [FITUR PROFIL] Rute buat ngatur data diri dan password
    Route::get('/profil', [ProfilController::class, 'index'])->name('profile');
    Route::get('/profil/pengaturan-akun', [ProfilController::class, 'editAkun'])->name('profile.edit-account');
    Route::post('/profil/pengaturan-akun', [ProfilController::class, 'updateAkun'])->name('profile.update-account');
    Route::get('/profil/ganti-kata-sandi', [ProfilController::class, 'editPassword'])->name('profile.edit-password');
    Route::post('/profil/ganti-kata-sandi', [ProfilController::class, 'updatePassword'])->name('profile.update-password');

    // [BARU] Route buat liat profil Tim PKE
    Route::get('/profil/tentang-pke', [ProfilController::class, 'aboutPke'])->name('profile.about');
});

Route::get('/masuk', [MasukController::class, 'index'])->name('login');
Route::post('/masuk', [MasukController::class, 'store'])->name('login.store');
Route::post('keluar', [MasukController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/daftar', [DaftarController::class, 'index'])->name('register');
Route::post('/daftar', [DaftarController::class, 'store'])->name('register.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dasbor', [DasborController::class, 'index'])->name('dashboard');

    Route::get('/teknisi', [PegawaiController::class, 'indexTechnician'])->name('pegawai.technician');
    Route::get('/pegawai-uir', [PegawaiController::class, 'indexResident'])->name('pegawai.resident');
    Route::resource('/pegawai', PegawaiController::class);
    Route::resource('/kategori', KategoriLaporanController::class);
    Route::resource('/laporan', LaporanAdminController::class);

    Route::get('laporan-status/{reportId}/buat', [StatusLaporanController::class, 'create'])->name('laporan-status.create');
    Route::resource('/laporan-status', StatusLaporanController::class)->except('create');
});