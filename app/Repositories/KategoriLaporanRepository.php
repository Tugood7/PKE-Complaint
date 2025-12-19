<?php

namespace App\Repositories;

use App\Interfaces\KategoriLaporanRepositoryInterface;
use App\Models\KategoriLaporan;

// Ini khusus buat ngatur data Kategori Laporan
class KategoriLaporanRepository implements KategoriLaporanRepositoryInterface
{
    // Ambil list semua kategori
    public function ambilSemuaKategoriLaporan()
    {
        return KategoriLaporan::all();
    }

    // Cari satu kategori pake ID
    public function ambilKategoriLaporanPakeId(int $id)
    {
        return KategoriLaporan::find($id);
    }

    // Bikin kategori baru (misal: "Kesehatan")
    public function buatKategoriLaporan(array $data)
    {
        return KategoriLaporan::create($data);
    }

    // Update nama atau gambar kategori
    public function updateKategoriLaporan(int $id, array $data)
    {
        $kategori = $this->ambilKategoriLaporanPakeId($id);
        return $kategori->update($data);
    }

    // Hapus kategori (ini pakenya soft delete ya)
    public function hapusKategoriLaporan(int $id)
    {
        $kategori = $this->ambilKategoriLaporanPakeId($id);
        return $kategori->delete();
    }
}
