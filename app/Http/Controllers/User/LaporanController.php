<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanLaporanRequest;
use App\Interfaces\KategoriLaporanRepositoryInterface;
use Illuminate\Http\Request;
use App\Interfaces\LaporanRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use App\Models\Laporan;
use App\Models\KategoriLaporan;
use App\Models\StatusLaporan;

// Controller buat ngurusin segala hal tentang Laporan dari sisi User/Pegawai
class LaporanController extends Controller
{
    private LaporanRepositoryInterface $laporanRepository;
    private KategoriLaporanRepositoryInterface $kategoriLaporanRepository;

    public function __construct(
        LaporanRepositoryInterface $laporanRepository,
        KategoriLaporanRepositoryInterface $kategoriLaporanRepository
    ) {
        $this->laporanRepository = $laporanRepository;
        $this->kategoriLaporanRepository = $kategoriLaporanRepository;
    }

    // Nampilin list laporan, bisa difilter berdasarkan kategori
    public function index(Request $request)
    {
        $user = Auth::user();

        /**
         * [KEAMANAN DATA] BIAR GAK BOCOR
         * Kita cek siapa yang lagi login. Kalau dia Pegawai (Resident),
         * maka kita cuma tampilin laporan-laporan punyanya dia saja.
         */
        if ($user->pegawai) {
            $pegawaiId = $user->pegawai->id;

            if ($request->category) {
                // [BARU] Kalau kategorinya Vicon, lempar ke halaman landing khusus Vicon
                if ($request->category === 'Vicon') {
                    return redirect()->route('report.vicon');
                }

                // Kalau klik kategori (misal: Printer), ambil yang punyanya dia di kategori itu
                $reports = $this->laporanRepository->ambilLaporanBerdasarkanPegawaiDanKategori($pegawaiId, $request->category);
            } else {
                // Kalau gak ada kategori, ya ambil semua laporan milik dia
                $reports = $this->laporanRepository->ambilLaporanBerdasarkanPegawai($pegawaiId);
            }
        } else {
            /** 
             * Kalau ternyata bukan pegawai (misal Admin iseng buka link ini), 
             * kita kasih liat sesuai filter aslinya aja.
             */
            if ($request->category) {
                $reports = $this->laporanRepository->ambilLaporanBerdasarkanKategori($request->category);
            } else {
                $reports = $this->laporanRepository->ambilSemuaLaporan();
            }
        }

        return view('pages.app.laporan.index', compact('reports'));
    }

    // Nampilin laporan-laporan milik saya sendiri
    public function myReport(Request $request)
    {
        $user = Auth::user();
        
        // Cek dulu apakah dia punya data pegawai (profil)
        if (!$user->pegawai) {
             $reports = collect(); // Balikin koleksi kosong aja kalau gak ada profil
             return view('pages.app.laporan.my-report', compact('reports'));
        }

        $pegawaiId = $user->pegawai->id;

        // Kalau si user mau filter berdasarkan status (misal: cuma yang 'selesai')
        if ($request->filled('status')) {
            $reports = $this->laporanRepository->ambilLaporanBerdasarkanPegawaiDanStatus($pegawaiId, $request->status);
        } else {
            $reports = $this->laporanRepository->ambilLaporanBerdasarkanPegawai($pegawaiId);
        }

        return view('pages.app.laporan.my-report', compact('reports'));
    }

    // Lihat detail satu laporan pake kodenya
    public function show($code)
    {
        $report = $this->laporanRepository->ambilLaporanPakeKode($code);
        
        if (!$report) {
            // Kalau gak ketemu, tampilin error biar gak bingung
            return abort(404, 'Laporan tidak ditemukan bro!');
        }

        /**
         * [KEAMANAN DATA] BIAR GAK INTIP-INTIP
         * Kita pastiin yang buka ini adalah pemilik laporannya atau si Admin.
         * Kalau user biasa coba buka laporan orang lain pake kode, kita cegat!
         */
        $user = Auth::user();
        if (!$user->hasRole('admin') && $user->role !== 'admin') {
            if ($report->resident_id !== $user->pegawai->id) {
                return abort(403, 'Hayo mau liat laporan siapa? Ini bukan laporanmu ya Pak/Bu! 🛡️');
            }
        }
        
        return view('pages.app.laporan.show', compact('report'));
    }

    // Halaman awal buat lapor (biasanya instruksi atau apa gitu)
    public function take()
    {
        return view('pages.app.laporan.take');
    }

    // Halaman preview sebelum lapor
    public function preview()
    {
        return view('pages.app.laporan.preview');
    }

    // Halaman buat ngisi formulir laporan baru
    public function create()
    {
        $categories = $this->kategoriLaporanRepository->ambilSemuaKategoriLaporan();
        return view('pages.app.laporan.create', compact('categories'));
    }

    // Fungsi buat beneran nyimpen data laporannya
    public function store(SimpanLaporanRequest $request)
    {
        // 1. Ambil data yang udah divalidasi (biar aman)
        $data = $request->validated();
        
        // 2. Ambil siapa nih yang lagi login (biar tau siapa pelapornya)
        $user = Auth::user();

        // 3. Pastikan dia punya data profil pegawai, kalau gak ada gak boleh lapor
        if (!$user->pegawai) {
            return redirect()->back()->with('error', 'Waduh, profil pegawaimu belum lengkap nih!');
        }

        // 4. Bikin kode laporan unik otomatis (biar keren kayak tiket bantuan)
        $data['code'] = 'PKE-LAPOR' . mt_rand(100000, 999999);
        $data['resident_id'] = $user->pegawai->id;
        
        /**
         * 5. URUSAN FOTO
         * Kita simpen fotonya ke folder 'assets/report/image' di storage public
         */
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('assets/report/image', 'public'); 
        }

        /**
         * 6. URUSAN WAKTU & LOKASI
         * incident_date dapet dari form (datetime-local).
         * Lat/Long kita isi manual atau dari form (karena di view kita pasang hidden 0).
         */
        $data['incident_date'] = $request->incident_date;
        $data['latitude'] = $request->latitude ?? '0';
        $data['longitude'] = $request->longitude ?? '0';
        
        // 7. Pesen ke repository buat masukin semua data tadi ke database
        $this->laporanRepository->buatLaporan($data);

        // 8. Kalau semua lancar, kasih tau user kalau laporannya sudah masuk
        return redirect()->route('report.success');
    }
    
    // Halaman pemberitahuan kalau laporannya udah masuk
    public function success()
    {
        return view('pages.app.laporan.success');
    }

    /**
     * [FITUR VICON] Halaman Landing & Formulir Request Operator
     */
    public function vicon()
    {
        return view('pages.app.vicon.index');
    }

    /**
     * [FITUR VICON] Proses simpan request operator vicon
     */
    public function viconStore(Request $request)
    {
        // 1. Validasi inputan khusus vicon
        $request->validate([
            'activity_name' => 'required|string|max:255',
            'incident_date' => 'required', // Ini tanggal & jam kegiatannya
            'vicon_room'    => 'required|string|max:255',
        ], [
            'activity_name.required' => 'Nama kegiatannya apa nih Pak/Bu?',
            'incident_date.required' => 'Waktunya jangan lupa diisi ya!',
            'vicon_room.required'    => 'Rapatnya di ruang mana?',
        ]);

        $user = Auth::user();

        // 2. Cari ID Kategori Vicon
        $viconCategory = KategoriLaporan::where('name', 'Vicon')->first();

        // 3. Siapkan data laporan (request vicon)
        $data = [
            'code'               => 'VICON-' . mt_rand(1000, 9999),
            'resident_id'        => $user->pegawai->id,
            'report_category_id' => $viconCategory->id ?? 1,
            'title'              => 'Request Operator: ' . $request->activity_name,
            'description'        => 'Permohonan bantuan operator vicon untuk kegiatan ' . $request->activity_name,
            'incident_date'      => $request->incident_date,
            'vicon_room'         => $request->vicon_room,
            'address'            => $request->vicon_room, // Samain aja lokasinya
            'latitude'           => '0',
            'longitude'          => '0',
            'image'              => 'assets/app/images/icons/Video.png', // Ikon default buat vicon
        ];

        // 4. Simpan ke database
        $report = $this->laporanRepository->buatLaporan($data);

        // 5. [PENTING] Set status awal jadi 'delivered' (Diterima)
        StatusLaporan::create([
            'report_id' => $report->id,
            'status'    => 'delivered',
            'image'     => 'assets/app/images/icons/Video.png',
            'description' => 'Permintaan operator vicon sudah masuk ke sistem kami.',
        ]);

        return redirect()->route('report.success');
    }
}
