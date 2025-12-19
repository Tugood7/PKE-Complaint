<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Model buat nyimpen Kode Verifikasi (OTP)
 * -----------------------------------------------
 * Ini kayak "buku catatan" sementara buat kode rahasia 
 * yang dikirim ke email user pas lagi daftar.
 */
class VerificationCode extends Model
{
    // Tabel yang kita pakai namanya verification_codes
    protected $table = 'verification_codes';

    // Kolom-kolom yang boleh diisi (mass-assignable)
    protected $fillable = [
        'user_id',    // ID usernya siapa
        'code',       // Kode rahasianya apa (misal: 123456)
        'expires_at', // Kapan kode ini basi (exp)
    ];

    // Hubungan: Satu kode verifikasi ini punyanya Satu User
    public function user()
    {
        return $this->belongsTo(Pengguna::class, 'user_id');
    }
}
