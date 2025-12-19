<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\KategoriLaporanRepositoryInterface;
use App\Interfaces\LaporanRepositoryInterface;
use App\Models\Laporan;
use Illuminate\Support\Facades\Auth;

// Controller ini buat ngatur tampilan Beranda (Home)
class BerandaController extends Controller
{
    private LaporanRepositoryInterface $laporanRepository;
    private KategoriLaporanRepositoryInterface $kategoriLaporanRepository;

    // Pas controller dibikin, kita siapin repository-nya (dependency injection)
    public function __construct(
        LaporanRepositoryInterface $laporanRepository,
        KategoriLaporanRepositoryInterface $kategoriLaporanRepository
    ) {
        $this->kategoriLaporanRepository = $kategoriLaporanRepository;
        $this->laporanRepository = $laporanRepository;
    }

    // Fungsi utama buat nampilin halaman beranda
    public function index()
    {
        // Kalau yang masuk itu Admin, lempar dia ke dasbor admin
        if (Auth::user()->hasRole('admin') || Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Ambil semua kategori buat pilihan lapor
        $categories = $this->kategoriLaporanRepository->ambilSemuaKategoriLaporan();
        
        // Ambil data user yang lagi login
        $user = Auth::user();

        // Ambil laporan-laporan milik si pegawai yang lagi login (kalau ada profilenya)
        $reports = [];
        if ($user && $user->pegawai) {
            $reports = $this->laporanRepository->ambilLaporanBerdasarkanPegawai($user->pegawai->id);
        }
        
        // Oper datanya ke file view 'beranda'
        return view('pages.app.beranda', compact('categories', 'reports'));
    }
}
