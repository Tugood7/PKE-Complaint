<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreResidentRequest;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use App\Interfaces\ResidentRepositoryInterface;

class RegisterController extends Controller
{
    private ResidentRepositoryInterface $residentRepository;

    public function __construct(ResidentRepositoryInterface $residentRepository)
    {
        $this->residentRepository = $residentRepository;
    }
    public function index()
    {
        return view('pages.auth.register');
    }
    public function store(StoreResidentRequest $request)
    {
        $data = $request->validated();
        $data['avatar'] = $request->file('avatar')->store('assets/avatar', 'public');

        // 1. Simpan data resident baru (sekalian bikin User-nya)
        $resident = $this->residentRepository->createResident($data);

        // 2. Ambil User yang baru dibuat tadi
        $user = $resident->user;

        // 3. Generate Kode OTP 6 digit
        $code = mt_rand(100000, 999999);

        // 4. Simpan Kode OTP ke database
        \App\Models\VerificationCode::create([
            'user_id' => $user->id,
            'code' => $code,
            'expires_at' => now()->addMinutes(10) // Berlaku 10 menit
        ]);

        // 5. Kirim Email OTP ke user
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\OtpVerificationMail($code));
        } catch (\Exception $e) {
            // Kalau gagal kirim email (misal internet mati), tetep lanjut tapi log error
            \Log::error('Gagal kirim email OTP: ' . $e->getMessage());
        }

        // 6. Simpan email di session biar halaman OTP tau siapa yang mau diverifikasi
        session(['email_verifikasi' => $user->email]);

        // 7. Lempar ke halaman masukkan OTP
        Swal::toast('Kode OTP telah dikirim ke email Anda', 'success');
        return redirect()->route('otp.index')->with('success', 'Silakan cek email untuk kode OTP');
    }
}

