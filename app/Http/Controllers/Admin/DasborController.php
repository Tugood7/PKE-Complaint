<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriLaporan;
use App\Models\Laporan;
use App\Models\Pengguna;
use Illuminate\Http\Request;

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

        // Oper semua angka tadi ke halaman dashboard biar bisa ditampilin
        return view('pages.admin.dashboard', compact(
            'totalCategories',
            'totalReports',
            'totalTechnicians',
            'totalResidents'
        ));
    }
}
