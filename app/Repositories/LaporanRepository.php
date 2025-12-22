<?php

namespace App\Repositories;

use App\Interfaces\LaporanRepositoryInterface;
use App\Models\Pengguna;
use App\Models\Laporan;
use App\Models\KategoriLaporan;
use Auth;
use Illuminate\Database\Eloquent\Builder;

// Ini tempat kita naruh logika buat ngolah data Laporan ke database
class LaporanRepository implements LaporanRepositoryInterface
{
    // Ambil semua data laporan yang ada (Urutkan dari yang terbaru)
    public function ambilSemuaLaporan()
    {
        return Laporan::latest()->get();
    }

    // Ambil laporan yang dikirim sama pegawai yang lagi login sekarang
    public function ambilLaporanBerdasarkanStatus(string $status)
    {
        return Laporan::where('resident_id', Auth::user()->pegawai->id)
            ->whereHas('statusLaporan', function (Builder $query) use ($status) {
                $query->where('status', $status)
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->selectRaw('MAX(id)')
                            ->from('report_statuses')
                            ->groupBy('report_id');
                    });
            })->latest()->get();
    }

    // Ambil 5 laporan paling baru buat ditampilin di beranda
    public function ambilLaporanTerbaru()
    {
        return Laporan::latest()->get()->take(5);
    }

    // Cari laporan milik satu pegawai tertentu
    public function ambilLaporanBerdasarkanPegawai(int $pegawaiId)
    {
        return Laporan::where('resident_id', $pegawaiId)->latest()->get();
    }

    // Hitung ada berapa laporan si pegawai ini yang lagi jalan (status dikirim atau diproses)
    public function hitungLaporanAktifPegawai(int $pegawaiId)
    {
        return Laporan::where('resident_id', $pegawaiId)
            ->whereHas('statusLaporan', function (Builder $query) {
                $query->whereIn('status', ['delivered', 'progress'])
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->selectRaw('MAX(id)')
                            ->from('report_statuses')
                            ->groupBy('report_id');
                    });
            })->count();
    }

    // Hitung laporan yang udah beres punya si pegawai ini
    public function hitungLaporanSelesaiPegawai(int $pegawaiId)
    {
        return Laporan::where('resident_id', $pegawaiId)
            ->whereHas('statusLaporan', function (Builder $query) {
                $query->where('status', 'completed')
                    ->whereIn('id', function ($subQuery) {
                        $subQuery->selectRaw('MAX(id)')
                            ->from('report_statuses')
                            ->groupBy('report_id');
                    });
            })->count();
    }

    // Cari laporan pake ID-nya
    public function ambilLaporanPakeId(int $id)
    {
        return Laporan::find($id);
    }

    // Cari laporan pake kode uniknya (misal PKE-123456)
    public function ambilLaporanPakeKode(string $kode)
    {
        return Laporan::where('code', $kode)->first();
    }

    // Ambil semua laporan yang masuk ke kategori tertentu
    public function ambilLaporanBerdasarkanKategori(string $kategori)
    {
        $dataKategori = KategoriLaporan::where('name', $kategori)->first();
        return Laporan::where('report_category_id', $dataKategori->id)->latest()->get();
    }

    // Simpan laporan baru ke database, terus kasih status awal "delivered"
    public function buatLaporan(array $data)
    {
        $laporan = Laporan::create($data);
        $laporan->statusLaporan()->create([
            'status' => 'delivered',
            'description' => 'Laporan Berhasil Di Terima'
        ]);
        return $laporan;
    }

    // Update data laporan
    public function updateLaporan(int $id, array $data)
    {
        $laporan = $this->ambilLaporanPakeId($id);
        return $laporan->update($data);
    }

    // Hapus laporan
    public function hapusLaporan(int $id)
    {
        $laporan = $this->ambilLaporanPakeId($id);
        return $laporan->delete();
    }

    // Gabungan: cari laporan berdasarkan pegawai dan statusnya
    public function ambilLaporanBerdasarkanPegawaiDanStatus(int $pegawaiId, string $status)
    {
        return Laporan::where('resident_id', $pegawaiId)
        ->whereHas('statusLaporan', function (Builder $query) use ($status) {
            $query->where('status', $status)
                ->whereIn('id', function ($subQuery) {
                    $subQuery->selectRaw('MAX(id)')
                        ->from('report_statuses')
                        ->groupBy('report_id');
                });
        })->latest()->get();
    }

    // [BARU] Ambil laporan milik pegawai tertentu yang ada di kategori tertentu
    public function ambilLaporanBerdasarkanPegawaiDanKategori(int $pegawaiId, string $kategori)
    {
        // Cari dulu ID kategorinya berdasarkan namanya (misal: "Printer")
        $dataKategori = KategoriLaporan::where('name', $kategori)->first();
        
        // Kalau kategori gak ketemu, balikin kosong aja biar gak eror
        if (!$dataKategori) {
            return collect();
        }

        // Cari laporan yang resident_id-nya SI-A dan kategori_id-nya SI-B
        return Laporan::where('resident_id', $pegawaiId)
            ->where('report_category_id', $dataKategori->id)
            ->latest()
            ->get();
    }
}
