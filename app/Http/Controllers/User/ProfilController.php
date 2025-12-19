<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Interfaces\LaporanRepositoryInterface;
use App\Models\Pegawai;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

// Controller ini buat ngatur tampilan Profil pengguna
class ProfilController extends Controller
{
    private LaporanRepositoryInterface $laporanRepository;

    public function __construct(LaporanRepositoryInterface $laporanRepository)
    {
        $this->laporanRepository = $laporanRepository;
    }

    // Nampilin halaman profil beserta ringkasan laporan
    public function index()
    {
        $user = Auth::user();

        // Kalau yang masuk itu Admin, jangan kasih liat profil user biasa, lempar ke dashboard
        if ($user->hasRole('admin') || $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Kalau ternyata gak punya data pegawai (harusnya sih ada, tapi buat jaga-jaga)
        if (!$user->pegawai) {
             $activeReports = 0;
             $completedReports = 0;
             return view('pages.app.profil', compact('activeReports', 'completedReports'));
        }

        // Pesen data ke Repository: hitung laporan yang masih jalan
        $activeReports = $this->laporanRepository->hitungLaporanAktifPegawai($user->pegawai->id);
        
        // Pesen data ke Repository: hitung laporan yang udah selesai
        $completedReports = $this->laporanRepository->hitungLaporanSelesaiPegawai($user->pegawai->id);

        /**
         * [BARU] Nyari "Kapten" Tim PKE buat dijadiin logo di banner
         * Kita cari yang jabatannya Kasubag, atau ya siapa aja yang ada di data PKE
         */
        $pkeLead = Pegawai::where('is_pke', true)
            ->orderByRaw("CASE WHEN position LIKE '%Kasubag%' THEN 0 ELSE 1 END")
            ->first();
        
        // Kirim semua data tadi ke halaman 'profil'
        return view('pages.app.profil', compact('activeReports', 'completedReports', 'pkeLead'));
    }

    /**
     * Nampilin formulir buat ganti data diri (Nama, Unit, Foto)
     */
    public function editAkun()
    {
        $user = Auth::user();
        return view('pages.app.profil.edit-akun', compact('user'));
    }

    /**
     * Proses simpan perubahan data diri
     */
    public function updateAkun(Request $request)
    {
        $user = Auth::user();
        
        // 1. Validasi dulu biar datanya bener
        $request->validate([
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Foto gak wajib (kalau gak mau ganti)
        ]);

        // 2. Update Nama di tabel users (Pengguna)
        $user->update([
            'name' => $request->name,
        ]);

        // 3. Update Unit di tabel residents (Pegawai)
        $pegawai = $user->pegawai;
        $pegawai->unit = $request->unit;

        // 4. Kalau user upload foto baru, kita urus di sini
        if ($request->hasFile('avatar')) {
            // Hapus foto lama biar gak menuh-menuhin server
            if ($pegawai->avatar && Storage::disk('public')->exists($pegawai->avatar)) {
                Storage::disk('public')->delete($pegawai->avatar);
            }

            // Simpan foto baru ke folder storage
            $avatarPath = $request->file('avatar')->store('assets/app/avatars', 'public');
            $pegawai->avatar = $avatarPath;
        }

        $pegawai->save(); // Simpan semua perubahan di tabel pegawai

        // Balik ke halaman profil sambil kasih kabar gembira
        return redirect()->route('profile')->with('success', 'Data akun anda sudah berhasil diupdate! 👍');
    }

    /**
     * Nampilin formulir buat ganti kata sandi (Password)
     */
    public function editPassword()
    {
        return view('pages.app.profil.edit-password');
    }

    /**
     * Proses simpan kata sandi baru
     */
    public function updatePassword(Request $request)
    {
        // 1. Validasi syarat ganti password
        $request->validate([
            'current_password' => 'required', // Harus tau password sekarang dulu
            'new_password' => 'required|string|min:8|confirmed', // Password baru min 8 huruf & harus sama di konfirmasi
        ]);

        $user = Auth::user();

        // 2. Cek apakah "Password Sekarang" yang diketik bener?
        if (!Hash::check($request->current_password, $user->password)) {
            // Kalau salah, tendang balik kasih tau salahnya dimana
            return redirect()->back()->withErrors(['current_password' => 'Waduh, password sekarang yang Bapak masukin salah nih!']);
        }

        // 3. Kalau bener semua, baru deh ganti passwordnya
        $user->update([
            'password' => Hash::make($request->new_password), // Password dipasangin bumbu (hash) buat keamanan
        ]);

        // Berhasil! Kasih kabar sukses
        return redirect()->route('profile')->with('success', 'Password Bapak sudah ganti yang baru ya! Jangan lupa kodenya. 😉');
    }

    /**
     * [BARU] Menampilkan halaman "Tentang Divisi PKE" (Struktur Tim)
     */
    public function aboutPke()
    {
        // Ambil data personil PKE yang sudah ditandai Admin
        $teams = Pegawai::where('is_pke', true)
            ->with('user') // Ambil data akun loginnya sekalian
            ->get()
            ->sortByDesc(function($pegawai) {
                // Logic pengurutan: Kasubag ditaruh paling atas biar jadi Kapten
                return str_contains(strtolower($pegawai->position), 'kasubag') ? 10 : 0;
            });
            
        return view('pages.app.profil.about-pke', compact('teams'));
    }
}
