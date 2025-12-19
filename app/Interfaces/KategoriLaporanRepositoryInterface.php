<?php

namespace App\Interfaces;

// Ini kontrak buat Kategori Laporan Repository
interface KategoriLaporanRepositoryInterface {
    // Ambil semua kategori yang ada
    public function ambilSemuaKategoriLaporan();

    // Cari detail kategori pake ID
    public function ambilKategoriLaporanPakeId(int $id);

    // Bikin kategori baru
    public function buatKategoriLaporan(array $data);

    // Update data kategori
    public function updateKategoriLaporan(int $id, array $data);

    // Hapus kategori
    public function hapusKategoriLaporan(int $id);
}
