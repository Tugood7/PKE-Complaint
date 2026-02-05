<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Ini model buat Laporan, tempat kita ngatur data pengaduan yang masuk
class Laporan extends Model
{
    // Biar kalau dihapus gak beneran ilang dari database (masuk sampah dulu)
    use SoftDeletes;

    // Nama tabelnya kita arahin ke 'reports' biar gak usah rename tabel di database
    protected $table = 'reports';

    // Ini daftar kolom yang boleh diisi langsung (mass assignment)
    protected $fillable = [
        'code',
        'resident_id', // Ini ID pegawainya (si pengirim laporan)
        'report_category_id', // Ini ID kategori laporannya (misal: printer rusak)
        'title',
        'description',
        'image',
        'incident_date', // Kolom baru buat simpen waktu kejadian
        'latitude',
        'longitude',
        'address',
        'vicon_room', // [BARU] Buat nampilin di ruang mana rapatnya
        'vicon_link', // [BARU] Buat nampilin link zoom dari teknisi
        'assigned_to', // [BARU] ID Teknisi yang ditugaskan
    ];

    // Hubungan: satu laporan itu pasti punya satu pengirim (pegawai/resident)
    public function pegawai()
    {
        // Kita hubungin ke model Pegawai (yang sebelumnya Resident)
        return $this->belongsTo(Pegawai::class, 'resident_id');
    }

    // Alias buat pegawai, biar kalau ada code lama yang manggil resident gak error
    public function resident()
    {
        return $this->pegawai();
    }

    // Hubungan: satu laporan itu punya satu kategori
    public function kategoriLaporan()
    {
        return $this->belongsTo(KategoriLaporan::class, 'report_category_id');
    }

    // Hubungan: satu laporan bisa punya banyak update status (proses -> selesai, dll)
    public function statusLaporan()
    {
        return $this->hasMany(StatusLaporan::class, 'report_id');
    }

    // Hubungan: satu laporan bisa ditugaskan ke satu teknisi
    public function teknisi()
    {
        return $this->belongsTo(Pegawai::class, 'assigned_to');
    }

    // [BARU] Hubungan: satu laporan cuma punya satu Berita Acara
    public function beritaAcara()
    {
        return $this->hasOne(BeritaAcara::class, 'report_id');
    }
}
