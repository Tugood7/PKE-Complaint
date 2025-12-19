<?php

namespace App\Repositories;

use App\Interfaces\StatusLaporanRepositoryInterface;
use App\Models\StatusLaporan;

// Ini tempat kita ngatur data Status Laporan (proses, selesai, dll)
class StatusLaporanRepository implements StatusLaporanRepositoryInterface
{
    // Ambil semua riwayat status yang pernah ada
    public function ambilSemuaStatusLaporan()
    {
        return StatusLaporan::all();
    }

    // Cari satu data status pake ID-nya
    public function ambilStatusLaporanPakeId(int $id)
    {
        return StatusLaporan::find($id);
    }

    // Bikin status baru buat laporan tertentu
    public function buatStatusLaporan(array $data)
    {
        return StatusLaporan::create($data);
    }

    // Update info di status laporan
    public function updateStatusLaporan(int $id, array $data)
    {
        $status = $this->ambilStatusLaporanPakeId($id);
        return $status->update($data);
    }

    // Hapus data status (biasanya pakenya soft delete)
    public function hapusStatusLaporan(int $id)
    {
        $status = $this->ambilStatusLaporanPakeId($id);
        return $status->delete();
    }
}
