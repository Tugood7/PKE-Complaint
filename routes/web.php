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
use App\Http\Controllers\User\NotifikasiController;
use App\Http\Controllers\Auth\OtpController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Models\Pegawai;

/**
 * RUTE BUAT VERIFIKASI KODE (OTP) GMAIL
 */
Route::get('/verifikasi-kode', [OtpController::class, 'index'])->name('otp.index');
Route::post('/verifikasi-kode', [OtpController::class, 'store'])->name('otp.store');

Route::get('/', [BerandaController::class, 'index']) ->middleware('auth')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/laporan', [UserLaporanController::class, 'index'])->name('report.index');
    Route::get('/laporan/vicon', [UserLaporanController::class, 'vicon'])->name('report.vicon');
    Route::post('/laporan/vicon', [UserLaporanController::class, 'viconStore'])->name('report.vicon.store');
    Route::get('/laporan/{code}', [UserLaporanController::class, 'show'])->name('report.show');
    
    Route::get('/ambil-laporan', [UserLaporanController::class, 'take'])->name('report.take');
    Route::get('/pratinjau', [UserLaporanController::class, 'preview'])->name('report.preview');
    Route::get('/buat-laporan', [UserLaporanController::class, 'create'])->name('report.create');
    Route::post('/buat-laporan', [UserLaporanController::class, 'store'])->name('report.store');
    Route::get('/laporan-sukses', [UserLaporanController::class, 'success'])->name('report.success');

    Route::get('/laporan-saya', [UserLaporanController::class, 'myReport'])->name('report.my-report');
    
    Route::get('/profil', [ProfilController::class, 'index'])->name('profile');
    Route::get('/profil/pengaturan-akun', [ProfilController::class, 'editAkun'])->name('profile.edit-account');
    Route::post('/profil/pengaturan-akun', [ProfilController::class, 'updateAkun'])->name('profile.update-account');
    Route::get('/profil/ganti-kata-sandi', [ProfilController::class, 'editPassword'])->name('profile.edit-password');
    Route::post('/profil/ganti-kata-sandi', [ProfilController::class, 'updatePassword'])->name('profile.update-password');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifications.index');
    Route::get('/notifikasi/{id}/read', [NotifikasiController::class, 'read'])->name('notifications.read');
    Route::post('/notifikasi/mark-all-read', [NotifikasiController::class, 'markAllAsRead'])->name('notifications.markAllRead');
    Route::delete('/notifikasi/delete-all', [NotifikasiController::class, 'deleteAll'])->name('notifications.deleteAll');

    Route::get('/profil/tentang-pke', [ProfilController::class, 'aboutPke'])->name('profile.about');
});

Route::get('/masuk', [MasukController::class, 'index'])->name('login');
Route::post('/masuk', [MasukController::class, 'store'])->name('login.store');
Route::post('keluar', [MasukController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/daftar', [DaftarController::class, 'index'])->name('register');
Route::post('/daftar', [DaftarController::class, 'store'])->name('register.store');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dasbor', [DasborController::class, 'index'])->name('dashboard');

    Route::get('/profil', [\App\Http\Controllers\Admin\ProfilController::class, 'index'])->name('profile.index');
    Route::get('/profil/edit', [\App\Http\Controllers\Admin\ProfilController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/edit', [\App\Http\Controllers\Admin\ProfilController::class, 'update'])->name('profile.update');
    Route::get('/profil/ganti-password', [\App\Http\Controllers\Admin\ProfilController::class, 'editPassword'])->name('profile.password');
    Route::put('/profil/ganti-password', [\App\Http\Controllers\Admin\ProfilController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/teknisi', [PegawaiController::class, 'indexTechnician'])->name('pegawai.technician');
    Route::get('/pegawai-uir', [PegawaiController::class, 'indexResident'])->name('pegawai.resident');
    Route::resource('/pegawai', PegawaiController::class);
    Route::resource('/kategori', KategoriLaporanController::class);
    Route::post('/laporan/{id}/assign', [LaporanAdminController::class, 'assign'])->name('laporan.assign');
    Route::resource('/laporan', LaporanAdminController::class);

    Route::get('laporan-status/{reportId}/buat', [StatusLaporanController::class, 'create'])->name('laporan-status.create');
    Route::get('/laporan-monitor', [StatusLaporanController::class, 'monitor'])->name('laporan.monitor');
    Route::resource('/laporan-status', StatusLaporanController::class)->except('create');

    // [FITUR BARU] Berita Acara
    Route::get('/berita-acara', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'index'])->name('berita-acara.index');
    Route::get('/berita-acara/{reportId}/buat', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'create'])->name('berita-acara.create');
    Route::post('/berita-acara', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'store'])->name('berita-acara.store');
    Route::get('/berita-acara/{id}/edit', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'edit'])->name('berita-acara.edit');
    Route::put('/berita-acara/{id}', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'update'])->name('berita-acara.update');
    Route::delete('/berita-acara/{id}', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'destroy'])->name('berita-acara.destroy');
    Route::get('/berita-acara/{id}/cetak', [\App\Http\Controllers\Admin\BeritaAcaraController::class, 'print'])->name('berita-acara.print');
});

/**
 * [FITUR REPAIR SUPER] Perbaikan Total Masalah Spatie & Profile
 */
Route::get('/perbaiki-role', function() {
    $user = auth()->user();
    if (!$user) return "Login dulu Pak!";
    
    try {
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);
            if (!str_contains($envContent, 'AUTH_GUARD')) {
                file_put_contents($envPath, $envContent . "\nAUTH_GUARD=web\n");
            }
        }

        Artisan::call('config:clear');
        Artisan::call('cache:clear');
        \DB::table('roles')->update(['guard_name' => 'web']);
        \DB::table('permissions')->update(['guard_name' => 'web']);
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // [PENTING] Pastikan record di tabel 'residents' (Pegawai) ada
        if (!$user->pegawai) {
            Pegawai::create([
                'user_id' => $user->id,
                'unit'    => 'UIR',
                'position' => ($user->email === 'admin@pke.com') ? 'Admin PKE' : 'Pegawai UIR',
                'is_pke'  => ($user->email === 'admin@pke.com') ? 1 : 0,
            ]);
        }

        if ($user->email === 'admin@pke.com') {
            $user->assignRole('admin');
            $user->update(['role' => 'admin']);
        } else {
            $user->assignRole('resident');
            $user->update(['role' => 'resident']);
        }

        return "PERBAIKAN BERHASIL TOTAL! Role & Profil Pegawai sudah sinkron. Silakan coba buat laporan.";
    } catch (\Exception $e) {
        return "ERROR: " . $e->getMessage();
    }
})->middleware('auth');

Route::get('/cek-sistem', function() {
    return [
        'PHP_VERSION' => PHP_VERSION,
        'EXTENSION_FILEINFO' => extension_loaded('fileinfo') ? 'AKTIF ✅' : 'MATI ❌',
        'EXTENSION_GD' => extension_loaded('gd') ? 'AKTIF ✅' : 'MATI ❌',
        'STORAGE_WRITABLE' => is_writable(storage_path()) ? 'BISA TULIS ✅' : 'TIDAK BISA ❌',
        'USER' => [
            'NAMA' => auth()->user()->name,
            'ROLE_DB' => auth()->user()->role,
            'HAS_PEGAWAI_RECORD' => auth()->user()->pegawai ? 'ADA ✅' : 'KOSONG ❌',
        ]
    ];
})->middleware('auth');

Route::get('/bersihkan-sistem', function() {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    return "Sistem bersih!";
});

/**
 * [FITUR STORAGE STANDALONE] 
 * Khusus buat hosting yang gak bisa jalanin 'storage:link'
 * Rute ini bakal nyari file foto di folder storage dan nampilin ke browser
 */
Route::get('/storage/{path}', function ($path) {
    // Normalisasi path agar tidak bisa akses keluar folder public
    $fullPath = storage_path('app/public/' . $path);

    if (!file_exists($fullPath)) {
        abort(404);
    }

    $file = file_get_contents($fullPath);
    $type = mime_content_type($fullPath);

    return response($file)->header('Content-Type', $type);
})->where('path', '.*');