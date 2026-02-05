<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLaporan;
use App\Models\Laporan;
use App\Models\Pengguna;
use App\Models\BeritaAcara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Ini khusus buat ngurusin halaman utama (Dashboard) biar Admin bisa liat ringkasan data
class DasborController extends Controller
{
    // Fungsi buat nampilin angka-angka statistik di Dashbord
    public function index()
    {
        // 1. Hitung total kategori laporan yang ada
        $totalCategories = KategoriLaporan::count();

        // 2. Hitung semua laporan yang masuk dari pegawai
        $totalReports = Laporan::count();

        // 3. Hitung jumlah Teknisi PKE (cuma yang sudah punya data profil ya Pak!)
        $totalTechnicians = Pengguna::role('admin')->has('pegawai')->count();

        // 4. Hitung jumlah Pegawai UIR (cuma yang sudah punya data profil)
        $totalResidents = Pengguna::role('resident')->has('pegawai')->count();

        // 5. [BARU] Hitung Berita Acara yang "Pending" (Butuh No Surat karena Request Buy)
        // Logika: User Kasubag + Ada Request Buy + Belum ada Nomor Surat
        $pendingBACount = 0;
        $isKasubag = Auth::user()->email === 'admin@pke.com' || (Auth::user()->pegawai && Auth::user()->pegawai->is_leader);

        if ($isKasubag) {
            $pendingBACount = BeritaAcara::whereNull('ba_code')->count();
        }

        // 6. [BARU] Hitung Laporan Masuk (Belum ada Teknisi / assigned_to = null)
        // Ini buat alert Kasubag biar tau ada kerjaan baru
        $incomingReportCount = 0;
        if ($isKasubag) {
            $incomingReportCount = Laporan::whereNull('assigned_to')->count();
        }

        // Oper semua angka tadi ke halaman dashboard biar bisa ditampilin
        return view('pages.admin.dashboard', compact(
            'totalCategories',
            'totalReports',
            'totalTechnicians',
            'totalResidents',
            'pendingBACount',
            'incomingReportCount'
        ));
    }
}
