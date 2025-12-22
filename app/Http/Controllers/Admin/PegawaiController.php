<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Interfaces\PegawaiRepositoryInterface;
use App\Http\Requests\SimpanPegawaiRequest;     
use App\Http\Requests\UpdatePegawaiRequest;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

// Controller buat Admin buat ngatur data-data Pegawai
class PegawaiController extends Controller
{
    private PegawaiRepositoryInterface $pegawaiRepository;

    public function __construct(PegawaiRepositoryInterface $pegawaiRepository)
    {
        $this->pegawaiRepository = $pegawaiRepository;
    }

    // Helper buat ngecek apakah dia Admin Root
    private function isRootAdmin()
    {
        return Auth::user()->email === 'admin@pke.com';
    }

    // Method index bawaan Resource (sekarang jadi pengalihan saja biar gak error)
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    // Nampilin daftar semua Teknisi PKE (Admin)
    public function indexTechnician(): \Illuminate\View\View
    {
        $residents = $this->pegawaiRepository->ambilPegawaiBerdasarkanPeran('admin');
        $title = 'Data Teknisi PKE';

        // Oper datanya ke view list pegawai buat admin
        return view('pages.admin.pegawai.index', compact('residents', 'title'));
    }

    // Nampilin daftar semua Pegawai UIR (Resident)
    public function indexResident(): \Illuminate\View\View
    {
        $residents = $this->pegawaiRepository->ambilPegawaiBerdasarkanPeran('resident');
        $title = 'Data Pegawai UIR';

        // Oper datanya ke view list pegawai buat admin
        return view('pages.admin.pegawai.index', compact('residents', 'title'));
    }

    // Halaman buat nambah pegawai baru
    public function create(): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        if (!$this->isRootAdmin()) {
            Swal::toast('Hanya Admin Utama yang bisa menambah data', 'error');
            return redirect()->back();
        }
        return view('pages.admin.pegawai.create');
    }

    // Fungsi buat simpen data pegawai baru
    public function store(SimpanPegawaiRequest $request): \Illuminate\Http\RedirectResponse
    {
        if (!$this->isRootAdmin()) {
            Swal::toast('Akses Ditolak', 'error');
            return redirect()->back();
        }
        $data = $request->validated();

        // Kalau ada upload foto profil (avatar)
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('assets/avatar', 'public');
        }

        // Pesen ke repository buat dibuatin datanya
        $this->pegawaiRepository->buatPegawai($data, $request->role);

        // Kasih notif sukses pake SweetAlert biar keren
        Swal::toast('Data Berhasil Ditambahkan', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        // Redirect balik ke sesuai perannya
        if ($request->role === 'admin') {
            return redirect()->route('admin.pegawai.technician');
        }

        return redirect()->route('admin.pegawai.resident');
    }

    // Lihat detail lengkap satu pegawai
    public function show(int $id): \Illuminate\View\View
    {
        $resident = $this->pegawaiRepository->ambilPegawaiPakeId($id);

        return view('pages.admin.pegawai.show', compact('resident'));
    }

    // Halaman buat ngedit data pegawai
    public function edit(int $id): \Illuminate\View\View|\Illuminate\Http\RedirectResponse
    {
        if (!$this->isRootAdmin()) {
            Swal::toast('Hanya Admin Utama yang bisa mengubah data ini', 'error');
            return redirect()->back();
        }
        $resident = $this->pegawaiRepository->ambilPegawaiPakeId($id);

        return view('pages.admin.pegawai.edit', compact('resident'));
    }

    // Fungsi buat beneran update data pegawai di database
    public function update(UpdatePegawaiRequest $request, int $id)
    {
        if (!$this->isRootAdmin()) {
            Swal::toast('Akses Ditolak', 'error');
            return redirect()->back();
        }
        $resident = $this->pegawaiRepository->ambilPegawaiPakeId($id);
        
        if (!$resident) {
            Swal::toast('Data tidak ditemukan', 'error');
            return redirect()->back();
        }

        $data = $request->validated();

        // Kalau ganti foto profil
        if ($request->hasFile('avatar')) {
            // Hapus foto yang lama biar gak menu-menuhin storage
            if ($resident->avatar) {
                Storage::disk('public')->delete($resident->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('assets/avatar', 'public');
        }

        $this->pegawaiRepository->updatePegawai($id, $data);

        Swal::toast('Data Berhasil Diubah', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        // Redirect balik sesuai peran
        $role = $request->role ?? ($resident->user->role ?? 'resident');
        if ($role === 'admin') {
            return redirect()->route('admin.pegawai.technician');
        }

        return redirect()->route('admin.pegawai.resident');
    }

    // Fungsi buat hapus data pegawai
    public function destroy(int $id): \Illuminate\Http\RedirectResponse
    {
        if (!$this->isRootAdmin()) {
            Swal::toast('Hanya Admin Utama yang bisa menghapus data', 'error');
            return redirect()->back();
        }
        $resident = $this->pegawaiRepository->ambilPegawaiPakeId($id);

        if (!$resident) {
            Swal::toast('Data sudah tidak ada atau sudah dihapus', 'error');
            return redirect()->back();
        }

        $role = $resident->user->role ?? 'resident'; // Ambil peran sebelum dihapus, default 'resident'

        // Hapus fotonya dulu
        if ($resident->avatar) {
            Storage::disk('public')->delete($resident->avatar);
        }

        // Baru hapus datanya di database
        $this->pegawaiRepository->hapusPegawai($id);

        Swal::toast('Data Berhasil Dihapus', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        // Redirect balik sesuai peran yang tadi dihapus
        if ($role === 'admin') {
            return redirect()->route('admin.pegawai.technician');
        }

        return redirect()->route('admin.pegawai.resident');
    }
}
