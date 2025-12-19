<?php

namespace App\Interfaces;

// Ini "kontrak" buat Laporan Repository, biar jelas fungsi apa aja yang harus ada
interface LaporanRepositoryInterface {
    // Ambil semua data laporan tanpa kecuali
    public function ambilSemuaLaporan();

    // Ambil 5 laporan terbaru buat dipajang di depan
    public function ambilLaporanTerbaru();

    // Cari laporan milik pegawai tertentu berdasarkan ID pegawainya
    public function ambilLaporanBerdasarkanPegawai(int $pegawaiId);

    // Hitung ada berapa laporan yang statusnya masih aktif (lagi diproses)
    public function hitungLaporanAktifPegawai(int $pegawaiId);

    // Hitung ada berapa laporan yang udah beres (status completed)
    public function hitungLaporanSelesaiPegawai(int $pegawaiId);

    // Ambil laporan berdasarkan status tertentu
    public function ambilLaporanBerdasarkanStatus(string $status);

    // Cari detail satu laporan pake ID-nya
    public function ambilLaporanPakeId(int $id);

    // Ambil laporan berdasarkan kategori tertentu (misal: "Kesehatan")
    public function ambilLaporanBerdasarkanKategori(string $kategori);

    // Cari laporan lewat kode uniknya (kode yang depannya PKE-)
    public function ambilLaporanPakeKode(string $kode);

    // Fungsi buat bikin laporan baru ke database
    public function buatLaporan(array $data);

    // Update data laporan yang udah ada
    public function updateLaporan(int $id, array $data);

    // Hapus laporan (ini biasanya soft delete)
    public function hapusLaporan(int $id);

    // Ambil laporan berdasarkan ID pegawai dan statusnya sekaligus
    public function ambilLaporanBerdasarkanPegawaiDanStatus(int $pegawaiId, string $status);

    // [BARU] Ambil laporan berdasarkan ID pegawai dan kategorinya (biar gak bocor ke user lain)
    public function ambilLaporanBerdasarkanPegawaiDanKategori(int $pegawaiId, string $kategori);
}
