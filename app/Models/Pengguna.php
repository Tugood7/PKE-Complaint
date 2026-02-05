<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

// Ini model buat Pengguna (User), pusat data buat login dan hak akses (role)
class Pengguna extends Authenticatable
{
    // HasFactory: buat bikin data contoh (seed/factory)
    // Notifiable: buat kirim notifikasi (email, dll)
    // HasRoles: buat ngatur siapa yang jadi admin atau user biasa
    // SoftDeletes: biar kalau dihapus masuk tong sampah dulu
    use HasFactory, Notifiable, HasRoles, SoftDeletes;

    protected $guard_name = 'web';

    // Nama tabel aslinya di database tetap 'users' ya
    protected $table = 'users';

    // Kolom-kolom yang boleh diisi (mass-assignable)
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'email_verified_at', // [BARU] Biar bisa nyimpen status aktif pas verifikasi OTP
    ];

    // Kolom yang disembunyikan biar gak bocor kalau dijadiin JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Ngatur tipe data otomatis (casting)
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Hubungan: satu akun login ini punyanya satu profil pegawai (Resident)
    public function pegawai()
    {
        // Hubungin ke model Pegawai yang baru kita buat
        return $this->hasOne(Pegawai::class, 'user_id');
    }

    // Alias buat pegawai, biar kalau ada code lama yang manggil resident gak error
    public function resident()
    {
        return $this->pegawai();
    }
}
