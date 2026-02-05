<?php

namespace App\Http\Controllers\Auth; // Lokasi folder filenya

use App\Http\Controllers\Controller; // Pake dasar controller dari Laravel
use App\Http\Requests\SimpanMasukRequest; // Pake aturan validasi login yang sudah dibuat
use App\Interfaces\AutentikasiRepositoryInterface; // Pake "jembatan" ke database buat login
use Illuminate\Http\Request; // Buat nerima input dari form
use Illuminate\Support\Facades\Auth; // Buat ngatur urusan login/logout (Sesi)

// Ini controller buat ngatur orang pas mau MASUK (Login) ke sistem
class MasukController extends Controller
{
    // Variabel buat nyimpen "alat bantu" login
    private AutentikasiRepositoryInterface $autentikasiRepository;

    // Pas controller ini dinyalain, kita siapin alat bantu loginnya
    public function __construct(AutentikasiRepositoryInterface $autentikasiRepository)
    {
        $this->autentikasiRepository = $autentikasiRepository;
    }

    // Tampilin halaman login (tempat ngetik email & password)
    public function index()
    {
        return view('pages.auth.login'); // Buka file login.blade.php
    }

    // Fungsi pas orang klik tombol "Masuk"
    public function store(SimpanMasukRequest $request)
    {
        // Ambil data email & password yang sudah dicek bener/gaknya
        $kredensial = $request->validated();

        // Coba masukin user ke sistem pake alat bantu repository
        if ($this->autentikasiRepository->masuk($kredensial)) {
            // Kalau login berhasil, cek data usernya
            $user = Auth::user();

            // [LOG DEBUG] Cek status verifikasi di log sistem
            \Log::info('LOGIN ATTEMPT: ' . $user->email . ' | Verified At: ' . ($user->email_verified_at ?: 'NULL'));

            /**
             * [REVISI] VALIDASI ROLE YANG LEBIH KUAT
             * Kita cek pake Spatie hasRole dulu. Kalau di Spatie terdaftar, 
             * pastikan kolom 'role' di tabel users juga sinkron.
             */
            if ($user->hasRole('admin')) {
                if ($user->role !== 'admin') {
                    $user->update(['role' => 'admin']);
                }
                return redirect()->route('admin.dashboard');
            }

            // Fallback kalau Spatie kosong tapi kolom role ada (buat user migrasi)
            if ($user->role === 'admin') {
                $user->assignRole('admin');
                return redirect()->route('admin.dashboard');
            }

            /**
             * [FITUR KEAMANAN] BUAT USER BIASA (RESIDENT)
             * Baru deh kalau user biasa, kita cek kodenya sudah dimasukin (Verifikasi) belum?
             */
            if ($user->email_verified_at === null) {
                // Kalau ternyata belum verifikasi (aksinya cuma sekali pas pertama daftar)...
                Auth::logout(); // Kita keluarin lagi biar dia gak bisa akses menu lain
                session(['email_verifikasi' => $user->email]); // Simpen emailnya buat dipake ngetik kode OTP
                // Balikin ke halaman input kode sambil kasih tau kalau akunnya belum aktif
                return redirect()->route('otp.index')->with('error', 'Akun Bapak belum aktif. Silakan verifikasi kodenya dulu ya!');
            }

            // Kalau user biasa (Resident) dan sudah aktif, lempar ke Beranda
            return redirect()->route('home'); // Lempar ke halaman Beranda/Home
        }

        // Kalau email atau passwordnya salah...
        return redirect()->route('login')->withErrors([
            'email' => 'Email atau password salah nih bro!' // Kasih tau usernya
        ]);
    }

    // Fungsi buat KELUAR (Logout) dari sistem
    public function logout()
    {
        // Suruh alat bantu buat bersihin sesi loginnya
        $this->autentikasiRepository->keluar();
        // Terakhir, balikin ke halaman login biar kosong lagi
        return redirect()->route('login');
    }
}
