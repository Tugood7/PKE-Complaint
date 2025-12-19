<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Ini model buat Kategori Laporan (misal: Infrastruktur, Layanan, dll)
class KategoriLaporan extends Model
{
    // Fitur "sampah" biar data yang dihapus bisa dibalikin lagi
    use SoftDeletes;

    // Nama tabel aslinya di database
    protected $table = 'report_categories';

    // Kolom yang boleh kita isi
    protected $fillable = [
        'name',
        'image',
    ];

    // Hubungan: satu kategori ini bisa dipakai di banyak laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'report_category_id');
    }
}
