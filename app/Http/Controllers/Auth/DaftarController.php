<?php

namespace App\Http\Controllers\Auth; // Folder tempat file ini berada

use App\Http\Controllers\Controller; // Pake controller dasar Laravel
use App\Models\Pegawai; // Pake model Pegawai buat simpen data profil
use App\Models\Pengguna; // Pake model Pengguna buat simpen data login
use App\Models\VerificationCode; // Pake model khusus buat simpen kode OTP
use App\Mail\OtpVerificationMail; // Pake asisten pengirim email OTP
use Illuminate\Http\Request; // Buat nangkap data yang diketik user
use Illuminate\Support\Facades\Hash; // Buat ngacak password biar aman
use Illuminate\Support\Facades\Mail; // Buat perintah kirim email

// Ini class buat ngatur orang yang mau daftar akun baru (Register)
class DaftarController extends Controller
{
    // Munculin halaman form pendaftaran pas user buka menu Daftar
    public function index()
    {
        return view('pages.auth.register'); // Buka file tampilan register.blade.php
    }

    // Fungsi utama pas user klik tombol "Daftar Sekarang"
    public function store(Request $request)
    {
        // 1. Cek dulu data yang diisi bener gak (Validasi)
        $request->validate([
            'name' => 'required|string|max:255', // Nama harus ada
            'email' => 'required|string|email|max:255', // Email harus format email yang bener
            'password' => 'required|string|min:8|confirmed', // Password minimal 8 huruf & harus sama dengan konfirmasi
            'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Foto profil wajib diisi (max 2MB)
            'unit' => 'required|string', // Unit/Divisi wajib diisi
        ]);

        // 2. [CANGGIH] Cek apakah email ini sudah pernah dipake tapi statusnya sudah dihapus?
        $existingUser = Pengguna::withTrashed()->where('email', $request->email)->first();

        // Kalau usernya ketemu di database...
        if ($existingUser) {
            // Kalau statusnya masih aktif (belum dihapus), gak boleh daftar lagi dong
            if ($existingUser->deleted_at === null) {
                return redirect()->back()->withErrors(['email' => 'Waduh, email ini sudah terdaftar dan masih aktif Pak!'])->withInput();
            }
            // Kalau usernya ada di "Tong Sampah" (Soft Deleted), kita hapus permanen saja biar dia bisa daftar ulang!
            // Tapi jangan lupa hapus juga data profilnya (Pegawai) biar gak nyampah
            if ($existingUser->pegawai) {
                // Hapus semua laporan milik dia biar dashboard bersih
                $existingUser->pegawai->laporan()->forceDelete();
                $existingUser->pegawai->delete();
            }
            $existingUser->forceDelete();
        }

        // 3. Simpan data user baru ke tabel 'users' (Pengguna)
        $user = Pengguna::create([
            'name' => $request->name, // Simpan nama
            'email' => $request->email, // Simpan email
            'password' => Hash::make($request->password), // Password di-enkripsi biar gak keliatan Admin
            'role' => 'resident', // Otomatis dikasih peran sebagai Pegawai UIR (Resident)
        ]);

        // 4. Kasih peran 'resident' secara resmi lewat sistem Spatie Permission
        $user->assignRole('resident');

        // 5. Simpan foto profil ke folder 'storage/assets/app/avatars'
        $avatarPath = $request->file('avatar')->store('assets/app/avatars', 'public');

        // 6. Buat data profil lengkapnya di tabel 'residents' (Pegawai)
        Pegawai::create([
            'user_id' => $user->id, // Hubungin ke ID user yang baru dibuat tadi
            'avatar' => $avatarPath, // Simpan alamat foto tadi
            'unit' => $request->unit, // Simpan unit/divisi kerjanya
        ]);

        // 7. [FITUR OTP] Bikin kode rahasia 6 digit buat verifikasi Gmail
        $otpCode = mt_rand(100000, 999999); // Komputer milih angka acak 6 digit buat Bapak
        
        // Simpan kode OTP tadi ke tabel 'verification_codes'
        VerificationCode::create([
            'user_id' => $user->id, // Kode ini punyanya user ini
            'code' => $otpCode, // Kodenya berapa
            'expires_at' => now()->addMinutes(10), // Kodenya bakal kadaluarsa (basi) dalam 10 menit
        ]);

        // 8. Coba kirim kodenya ke Gmail si user
        try {
            // Suruh sistem kirim email pake template OtpVerificationMail
            Mail::to($user->email)->send(new OtpVerificationMail($otpCode));
        } catch (\Exception $e) {
            // Kalau gagal kirim email (misal internet mati), tetep lempar ke halaman OTP
            // biar user bisa minta kirim ulang nanti atau biar tetep di alur yang bener
            \Log::error('OTP Mail Error: ' . $e->getMessage() . ' | Code: ' . $otpCode);
            return redirect()->route('otp.index')->with('warning', 'Akun berhasil dibuat, tapi gagal kirim email OTP (Error: ' . $e->getMessage() . '). Cek log atau hubungi IT Pak!');
        }

        // 9. Simpen email user di session sementara buat dipake di halaman input kode
        session(['email_verifikasi' => $user->email]);

        // 10. Terakhir, lempar user ke halaman buat ngetik kode OTP yang baru dikirim tadi
        return redirect()->route('otp.index')->with('success', 'Silakan cek Gmail Bapak buat ambil kode aktivasinya ya!');
    }
}
