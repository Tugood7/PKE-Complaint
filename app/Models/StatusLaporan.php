<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Ini model buat Status Laporan, buat nyatet perkembangan laporan (misal: "Sedang diproses")
class StatusLaporan extends Model
{
    // Fitur hapus sementara (soft delete)
    use SoftDeletes;

    // Nama tabel aslinya di database
    protected $table = 'report_statuses';

    // Daftar kolom yang boleh diisi
    protected $fillable = [
        'report_id',
        'image',
        'status',
        'description',
    ];

    // Hubungan: status ini punyanya laporan yang mana sih?
    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'report_id');
    }

    // Alias buat laporan, biar gak error kalo dipanggil pake 'report'
    public function report()
    {
        return $this->laporan();
    }
}
