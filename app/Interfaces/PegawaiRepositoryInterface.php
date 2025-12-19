<?php

namespace App\Interfaces;

// Ini kontrak buat Pegawai (Resident) Repository
interface PegawaiRepositoryInterface {
    // Ambil semua data pegawai
    public function ambilSemuaPegawai();

    // Cari satu pegawai pake ID-nya
    public function ambilPegawaiPakeId(int $id);

    // Ambil pegawai berdasarkan peran (role)
    public function ambilPegawaiBerdasarkanPeran(string $role);

    // Bikin data pegawai baru
    public function buatPegawai(array $data, string $role = 'resident');

    // Update data pegawai
    public function updatePegawai(int $id, array $data);

    // Hapus data pegawai
    public function hapusPegawai(int $id);
}
