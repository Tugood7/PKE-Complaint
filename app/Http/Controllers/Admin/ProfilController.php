<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\PegawaiRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert as Swal;

class ProfilController extends Controller
{
    private PegawaiRepositoryInterface $pegawaiRepository;

    public function __construct(PegawaiRepositoryInterface $pegawaiRepository)
    {
        $this->pegawaiRepository = $pegawaiRepository;
    }

    // Tampilkan detail profil admin/teknisi yang sedang login
    public function index()
    {
        $user = Auth::user();
        $resident = $user->pegawai;

        return view('pages.admin.profil.index', compact('user', 'resident'));
    }

    // Halaman form edit profil
    public function edit()
    {
        $user = Auth::user();
        $resident = $user->pegawai;

        return view('pages.admin.profil.edit', compact('user', 'resident'));
    }

    // Proses update profil
    public function update(Request $request)
    {
        $user = Auth::user();
        $resident = $user->pegawai;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'position' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        // 1. Update data User
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // 2. Update data Pegawai/Resident via Repository
        $pegawaiData = [
            'name' => $request->name,   // [FIX] Tambahkan name untuk repository
            'email' => $request->email, // [FIX] Tambahkan email untuk repository
            'position' => $request->position,
            'bio' => $request->bio,
            'password' => '',           // [FIX] Kosongkan agar repository tidak update password
            'role' => $user->role,      // [FIX] Tetapkan role yang sekarang
        ];

        if ($request->hasFile('avatar')) {
            // Hapus yang lama
            if ($resident && $resident->avatar) {
                Storage::disk('public')->delete($resident->avatar);
            }
            $pegawaiData['avatar'] = $request->file('avatar')->store('assets/avatar', 'public');
        }

        if ($resident) {
            $this->pegawaiRepository->updatePegawai($resident->id, $pegawaiData);
        } else {
            // Jika belum punya data profile (jaga-jaga)
            $pegawaiData['user_id'] = $user->id;
            $this->pegawaiRepository->buatPegawai($pegawaiData, $user->role);
        }

        Swal::toast('Profil Anda Berhasil Diperbarui', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.profile.index');
    }

    // Halaman ganti password
    public function editPassword()
    {
        return view('pages.admin.profil.change-password');
    }

    // Proses ganti password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password lama salah']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        Swal::toast('Password Berhasil Diganti', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.profile.index');
    }
}
