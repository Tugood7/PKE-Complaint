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
use App\Models\Notifikasi;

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
        
        // [FITUR KASUBAG] Cek apakah dia boleh ngerjain laporan ini
        $isRoot = auth()->user()->email === 'admin@pke.com';
        $isLeader = optional(auth()->user()->pegawai)->is_leader;
        $isAssigned = $report->assigned_to == auth()->user()->pegawai->id;

        if (!$isRoot && !$isLeader && !$isAssigned) {
            Swal::toast('Maaf, Laporan ini ditugaskan ke teknisi lain.', 'warning');
            return redirect()->back();
        }

        return view('pages.admin.laporan-status.create', compact('report'));
    }

    // Simpan progres baru
    public function store(SimpanStatusLaporanRequest $request)
    {
        $report = $this->laporanRepository->ambilLaporanPakeId($request->report_id);
        
        // [FITUR KASUBAG] Cek apakah dia boleh ngerjain laporan ini
        $isRoot = auth()->user()->email === 'admin@pke.com';
        $isLeader = optional(auth()->user()->pegawai)->is_leader;
        $isAssigned = $report->assigned_to == auth()->user()->pegawai->id;

        if (!$isRoot && !$isLeader && !$isAssigned) {
            Swal::toast('Akses Ditolak: Anda bukan teknisi yang ditunjuk.', 'error');
            return redirect()->back();
        }

        $data = $request->validated();
        
        // Kalau ada bukti foto progresnya
        if ($request->image){
            $data['image'] = $request->file('image')->store('assets/report-status/image', 'public');
        }
        
        // [BARU] Kalau teknisi kasih link zoom, kita simpan ke data laporannya
        if ($request->vicon_link) {
            $report->vicon_link = $request->vicon_link;
            $report->save();
        }
        
        $this->statusLaporanRepository->buatStatusLaporan($data);   

        // [BARU] Kirim Notifikasi ke User yang buat laporan
        $report = $this->laporanRepository->ambilLaporanPakeId($request->report_id);
        if ($report && $report->pegawai) {
            $statusText = ($request->status == 'delivered') ? 'Diterima' : 
                          (($request->status == 'progress') ? 'Sedang Diproses' : 
                          (($request->status == 'request_buy') ? 'Permintaan Beli Alat Baru' :
                          (($request->status == 'completed') ? 'Selesai' : 'Ditolak')));
            
            Notifikasi::create([
                'user_id' => $report->pegawai->user_id,
                'title' => 'Update Status Laporan: ' . $statusText,
                'message' => 'Laporan Anda dengan judul "' . $report->title . '" sekarang berstatus: ' . $statusText . '. Pesan: ' . ($request->description ?? '-'),
                'type' => 'status_update',
                'related_id' => $report->id,
            ]);
        }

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

        // [BARU] Kirim Notifikasi Update kalau statusnya berubah
        $report = $this->laporanRepository->ambilLaporanPakeId($request->report_id);
        if (isset($data['status']) && $report && $report->pegawai) {
            $statusText = ($data['status'] == 'delivered') ? 'Diterima' : 
                          (($data['status'] == 'progress') ? 'Sedang Diproses' : 
                          (($data['status'] == 'request_buy') ? 'Permintaan Beli Alat Baru' :
                          (($data['status'] == 'completed') ? 'Selesai' : 'Ditolak')));
            
            Notifikasi::create([
                'user_id' => $report->pegawai->user_id,
                'title' => 'Perubahan Status Laporan: ' . $statusText,
                'message' => 'Status laporan Anda "' . $report->title . '" telah diperbarui menjadi: ' . $statusText,
                'type' => 'status_update',
                'related_id' => $report->id,
            ]);
        }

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

    // [FITUR KASUBAG] Halaman monitoring semua progres pengerjaan teknisi
    public function monitor()
    {
        $isRoot = auth()->user()->email === 'admin@pke.com';
        $isLeader = optional(auth()->user()->pegawai)->is_leader;

        // Cek akses: cuma bos (root) atau kasubag (leader) yang boleh liat ini
        if (!$isRoot && !$isLeader) {
            Swal::toast('Akses Ditolak: Menu Monitor hanya untuk Pimpinan.', 'error');
            return redirect()->back();
        }

        // Ambil semua status pengerjaan, urutkan dari yang paling baru
        $statusLogs = \App\Models\StatusLaporan::with([
            'laporan.pegawai.user', // Siapa yang lapor
            'laporan.teknisi.user', // Siapa yang ngerjain (penerima tugas)
            'laporan.kategoriLaporan'
        ])->latest()->paginate(15);

        return view('pages.admin.laporan-status.monitor', compact('statusLogs'));
    }
}
