<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Ini model buat Pegawai (dulunya Resident), orang yang lapor-lapor gitu
class Pegawai extends Model
{
    // Nama tabelnya tetap 'residents' ya biar gak ribet ganti migrasi
    protected $table = 'residents';

    // Kolom-kolom yang boleh diisi
    protected $fillable = [
        'user_id',  // Nyambung ke data login (User/Pengguna)
        'avatar',   // Foto profilnya
        'unit',     // Unit/Divisi asal pegawai
        'position', // [BARU] Jabatan (Kasubag, Teknisi, dll)
        'bio',      // [BARU] Deskripsi singkat personil
        'is_pke',   // [BARU] Penanda dia personil PKE
        'is_leader', // [BARU] Penanda dia Kasubag (bisa bagi tugas)
    ];

    // Hubungan: satu akun pegawai nyambung ke satu akun login
    public function pengguna()
    {
        // Pake model Pengguna (yang dulunya User)
        return $this->belongsTo(Pengguna::class, 'user_id');
    }

    // Alias buat pengguna, biar view yang lama gak error (compatibility)
    public function user()
    {
        return $this->pengguna();
    }

    // Hubungan: satu pegawai bisa bikin banyak laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'resident_id');
    }
}
