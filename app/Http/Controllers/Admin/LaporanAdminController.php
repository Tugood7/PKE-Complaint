<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\KategoriLaporanRepositoryInterface;
use App\Interfaces\PegawaiRepositoryInterface;
use Illuminate\Http\Request;
use App\Interfaces\LaporanRepositoryInterface;
use App\Http\Requests\SimpanLaporanRequest;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use App\Http\Requests\UpdateLaporanRequest;
use Illuminate\Support\Facades\Storage;

// Controller buat Admin kelola semua data Laporan
class LaporanAdminController extends Controller
{
    private LaporanRepositoryInterface $laporanRepository;
    private KategoriLaporanRepositoryInterface $kategoriLaporanRepository;
    private PegawaiRepositoryInterface $pegawaiRepository;

    public function __construct(
        LaporanRepositoryInterface $laporanRepository,
        KategoriLaporanRepositoryInterface $kategoriLaporanRepository,
        PegawaiRepositoryInterface $pegawaiRepository
    ) {
        $this->laporanRepository = $laporanRepository;
        $this->kategoriLaporanRepository = $kategoriLaporanRepository;
        $this->pegawaiRepository = $pegawaiRepository;
    }

    // List semua laporan yang masuk ke sistem
    public function index()
    {
        $reports = $this->laporanRepository->ambilSemuaLaporan();

        return view('pages.admin.laporan.index', compact('reports'));
    }

    // Halaman buat admin bikin laporan manual (kalau perlu)
    public function create()
    {
        $residents = $this->pegawaiRepository->ambilSemuaPegawai();
        $categories = $this->kategoriLaporanRepository->ambilSemuaKategoriLaporan();
        return view('pages.admin.laporan.create', compact('residents', 'categories'));
    }

    // Simpan laporan bikinan admin
    public function store(SimpanLaporanRequest $request)
    {
        $data = $request->validated();
        $data['code'] = 'PKE-LAPOR' . mt_rand(100000, 999999);
        $data['image'] = $request->file('image')->store('assets/report', 'public');

        $this->laporanRepository->buatLaporan($data);   

        Swal::toast('Data Laporan Berhasil Ditambahkan', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.laporan.index');
    }

    // Detail lengkap satu laporan
    public function show(string $id)
    {
        $report = $this->laporanRepository->ambilLaporanPakeId($id);
       
        return view('pages.admin.laporan.show', compact('report'));
    }

    // Halaman buat admin ngedit data laporan
    public function edit(string $id)
    {
        $report = $this->laporanRepository->ambilLaporanPakeId($id);
        $residents = $this->pegawaiRepository->ambilSemuaPegawai();
        $categories = $this->kategoriLaporanRepository->ambilSemuaKategoriLaporan();

        return view('pages.admin.laporan.edit', compact('report', 'residents', 'categories'));
    }

    // Update data laporan di database
    public function update(UpdateLaporanRequest $request, string $id)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $report = $this->laporanRepository->ambilLaporanPakeId($id);
            if ($report->image) {
                Storage::disk('public')->delete($report->image);
            }
            $data['image'] = $request->file('image')->store('assets/report', 'public');
        }

        $this->laporanRepository->updateLaporan($id, $data);

        Swal::toast('Data Laporan Berhasil Diubah', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.laporan.index');
    }

    // Hapus laporan (ini soft delete ya)
    public function destroy(string $id)
    {
        $report = $this->laporanRepository->ambilLaporanPakeId($id);

        if ($report->image) {
            Storage::disk('public')->delete($report->image);
        }

        $this->laporanRepository->hapusLaporan($id);

        Swal::toast('Data Laporan Berhasil Dihapus', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.laporan.index');
    }
}
