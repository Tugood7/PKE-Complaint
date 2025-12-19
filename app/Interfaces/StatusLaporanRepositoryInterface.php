<?php

namespace App\Interfaces;

// Ini kontrak buat Status Laporan Repository
interface StatusLaporanRepositoryInterface {
    // Ambil semua data status laporan
    public function ambilSemuaStatusLaporan();

    // Cari detail status pake ID
    public function ambilStatusLaporanPakeId(int $id);

    // Bikin status laporan baru (misal pas admin nge-update progres)
    public function buatStatusLaporan(array $data);

    // Update data status
    public function updateStatusLaporan(int $id, array $data);

    // Hapus status
    public function hapusStatusLaporan(int $id);
}
