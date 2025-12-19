<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanStatusLaporanRequest;
use App\Interfaces\LaporanRepositoryInterface;
use App\Interfaces\StatusLaporanRepositoryInterface;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateStatusLaporanRequest;

// Controller buat Admin nge-update status/progres dari suatu laporan
class StatusLaporanController extends Controller
{
    private LaporanRepositoryInterface $laporanRepository;
    private StatusLaporanRepositoryInterface $statusLaporanRepository;

    public function __construct(
        LaporanRepositoryInterface $laporanRepository,
        StatusLaporanRepositoryInterface $statusLaporanRepository
    ) {
        $this->laporanRepository = $laporanRepository;
        $this->statusLaporanRepository = $statusLaporanRepository;
    }

    // List semua status (jarang dipake sih tapi ada)
    public function index()
    {
        $reportStatuses = $this->statusLaporanRepository->ambilSemuaStatusLaporan();
        return view('pages.admin.laporan-status.index', compact('reportStatuses'));
    }

    // Halaman buat nambah progres baru di suatu laporan
    public function create($reportId)
    {
        // Cari dulu laporan mana yang mau diupdate
        $report = $this->laporanRepository->ambilLaporanPakeId($reportId);
        
        return view('pages.admin.laporan-status.create', compact('report'));
    }

    // Simpan progres baru
    public function store(SimpanStatusLaporanRequest $request)
    {
        $data = $request->validated();
        
        // Kalau ada bukti foto progresnya
        if ($request->image){
            $data['image'] = $request->file('image')->store('assets/report-status/image', 'public');
        }
        
        // [BARU] Kalau teknisi kasih link zoom, kita simpan ke data laporannya
        if ($request->vicon_link) {
            $report = $this->laporanRepository->ambilLaporanPakeId($request->report_id);
            $report->vicon_link = $request->vicon_link;
            $report->save();
        }
        
        $this->statusLaporanRepository->buatStatusLaporan($data);   

        Swal::toast('Data Progress Laporan Berhasil Ditambahkan', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        // Balik lagi ke halaman detail laporan tadi
        return redirect()->route('admin.laporan.show', $request->report_id);
    }

    // Halaman buat ngedit riwayat progres
    public function edit(string $id)
    {
        $status = $this->statusLaporanRepository->ambilStatusLaporanPakeId($id);

        return view('pages.admin.laporan-status.edit', compact('status'));
    }

    // Update riwayat progres
    public function update(UpdateStatusLaporanRequest $request, string $id)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $status = $this->statusLaporanRepository->ambilStatusLaporanPakeId($id);
            if ($status->image) {
                Storage::disk('public')->delete($status->image);
            }
            $data['image'] = $request->file('image')->store('assets/report-status/image', 'public');
        }

        $this->statusLaporanRepository->updateStatusLaporan($id, $data);

        Swal::toast('Data Progress Laporan Berhasil Diubah', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.laporan.show', $request->report_id);
    }

    // Hapus riwayat progres
    public function destroy(string $id)
    {
        $status = $this->statusLaporanRepository->ambilStatusLaporanPakeId($id);

        $this->statusLaporanRepository->hapusStatusLaporan($id);

        Swal::toast('Data Progress Laporan Berhasil Dihapus', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.laporan.show', $status->report_id);
    }
}
