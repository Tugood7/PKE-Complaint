<?php

namespace App\Repositories;

use App\Interfaces\PegawaiRepositoryInterface;
use App\Models\Pegawai;
use App\Models\Pengguna;

// Ini khusus buat ngatur data Pegawai (Resident)
class PegawaiRepository implements PegawaiRepositoryInterface
{
    // Ambil list semua pegawai
    public function ambilSemuaPegawai()
    {
        return Pegawai::all();
    }

    // Ambil pegawai berdasarkan perannya (admin/resident)
    public function ambilPegawaiBerdasarkanPeran(string $role)
    {
        return Pegawai::whereHas('pengguna', function ($query) use ($role) {
            $query->where('role', $role);
        })->get();
    }

    // Cari satu pegawai pake ID
    public function ambilPegawaiPakeId(int $id)
    {
        return Pegawai::find($id);
    }

    // Pas bikin pegawai, kita bikin akun loginnnya (User/Pengguna) dulu baru datanya
    public function buatPegawai(array $data, string $role = 'resident')
    {
        // Bikin akun login buat si pegawai
        $pengguna = Pengguna::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'role' => $role
        ]);

        // Kasih dia peran sesuai input
        $pengguna->assignRole($role);

        // Bikin data profil pegawainya
        return $pengguna->pegawai()->create($data);
    }

    // Update data pegawai, termasuk kalau dia ganti nama, email, atau password login
    public function updatePegawai(int $id, array $data)
    {
        $pegawai = $this->ambilPegawaiPakeId($id);

        // Update data loginnya dulu
        $pegawai->pengguna()->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => (isset($data['password']) && $data['password'] !== '') ? bcrypt($data['password']) : $pegawai->pengguna->password,
            'role' => $data['role'] ?? $pegawai->pengguna->role,
        ]);

        // Jika role berubah, update juga di Spatie
        if (isset($data['role'])) {
            $pegawai->pengguna->syncRoles([$data['role']]);
        }

        // Trus update data profil pegawainya
        return $pegawai->update($data);
    }

    // Hapus data pegawai beserta akun loginnya (biar gak nyampah)
    public function hapusPegawai(int $id)
    {
        $pegawai = $this->ambilPegawaiPakeId($id);

        if ($pegawai) {
            // Hapus akun loginnya secara PERMANEN (Hard Delete)
            if ($pegawai->pengguna) {
                $pegawai->pengguna()->forceDelete();
            }

            // Hapus semua laporannya dulu biar dashboard bersih
            $pegawai->laporan()->forceDelete();

            // Hapus data profilnya secara PERMANEN
            return $pegawai->forceDelete();
        }

        return false;
    }
}
