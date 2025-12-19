<?php

namespace App\Http\Controllers\Auth; // Alamat folder controller ini

use App\Http\Controllers\Controller; // Pake controller bawaan Laravel
use App\Models\Pengguna; // Pake data User
use App\Models\VerificationCode; // Pake data kode OTP yang disimpan tadi
use Illuminate\Http\Request; // Buat nerima apa yang diketik user
use Illuminate\Support\Facades\Auth; // Buat ngurusin login otomatis pas sukses verifikasi

// Controller khusus buat ngurusin Verifikasi Kode OTP yang dikirim ke Gmail
class OtpController extends Controller
{
    /**
     * Nampilin halaman tempat user ngetik kode OTP yang didapet dari email
     */
    public function index()
    {
        // Ambil email user yang tadi disimpen di session pas baru daftar
        $email = session('email_verifikasi');

        // Kalau di session gak ada email (mungkin user iseng ngetik URL)...
        if (!$email) {
            return redirect()->route('login'); // Langsung balikin aja ke halaman login
        }

        // Munculin halaman input kodenya pasang datanya
        return view('pages.auth.otp', compact('email'));
    }

    /**
     * Fungsi buat nge-cek kodenya bener apa gak pas user klik "Aktifkan Akun"
     */
    public function store(Request $request)
    {
        // 1. Cek dulu kodenya harus ada dan harus 6 digit angka
        $request->validate([
            'code' => 'required|string|size:6', // Syarat: wajib isi & harus pas 6 digit
        ]);

        // Cari siapa usernya berdasarkan email yang ada di session
        $email = session('email_verifikasi');
        $user = Pengguna::where('email', $email)->first();

        // Kalau usernya tiba-tiba gak ketemu di database...
        if (!$user) {
            return redirect()->route('login')->with('error', 'User gak ketemu Pak!');
        }

        // 2. Cari kodenya di tabel 'verification_codes' yang punyanya user ini
        $verification = VerificationCode::where('user_id', $user->id) // Cari berdasarkan ID user
            ->where('code', $request->code) // Cari yang kodenya sama dengan yang diketik user
            ->where('expires_at', '>', now()) // Pastiin kodenya belum kadaluarsa (masih berlaku)
            ->first(); // Ambil satu data yang paling cocok

        // 3. Kalau kodenya gak ketemu (salah ketik) atau kodenya sudah basi (expired)...
        if (!$verification) {
            // Balikin lagi ke halaman sebelumnya sambil kasih info kalau kodenya salah
            return redirect()->back()->withErrors(['code' => 'Kodenya salah atau sudah basi Pak. Coba cek lagi ya!']);
        }

        // 4. Kalau kodenya COCOK! Kita aktifkan akunnya
        \Log::info('OTP MATCH! Updating user: ' . $user->email);
        
        $user->email_verified_at = now();
        $saved = $user->save();
        
        if ($saved) {
            \Log::info('User verified saved successfully in DB!');
        } else {
            \Log::error('DB FAILED TO SAVE email_verified_at for: ' . $user->email);
        }

        // Hapus kode OTP ini dari database biar gak bisa dipake lagi buat keamanan (sekali pakai saja)
        $verification->delete();

        // 5. Langsung login-in usernya secara otomatis, beresin koper masuk ke rumah!
        Auth::login($user);

        // Hapus data email di session tadi karena misinya sudah selesai
        session()->forget('email_verifikasi');

        // Balik ke halaman Beranda sambil kasih notif sukses yang gembira
        return redirect()->route('home')->with('success', 'Mantap! Akun Bapak sudah aktif. Selamat datang!');
    }
}
