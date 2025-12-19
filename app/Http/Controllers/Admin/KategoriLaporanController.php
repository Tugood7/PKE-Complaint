<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\KategoriLaporanRepositoryInterface;
use App\Http\Requests\SimpanKategoriLaporanRequest;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateKategoriLaporanRequest;

// Controller buat Admin kelola kategori laporan
class KategoriLaporanController extends Controller
{
    private KategoriLaporanRepositoryInterface $kategoriLaporanRepository;

    public function __construct(KategoriLaporanRepositoryInterface $kategoriLaporanRepository)
    {
        $this->kategoriLaporanRepository = $kategoriLaporanRepository;
    }

    // List semua kategori yang ada
    public function index()
    {
        $categories = $this->kategoriLaporanRepository->ambilSemuaKategoriLaporan();

        return view('pages.admin.kategori.index', compact('categories'));
    }

    // Halaman buat nambah kategori baru
    public function create()
    {
        return view('pages.admin.kategori.create');
    }

    // Pas admin klik simpan kategori baru
    public function store(SimpanKategoriLaporanRequest $request) {
        $data = $request->validated();
        
        // Simpan gambar kategorinya
        $data['image'] = $request->file('image')->store('assets/category', 'public');

        $this->kategoriLaporanRepository->buatKategoriLaporan($data);   

        Swal::toast('Data Kategori Berhasil Ditambahkan', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.kategori.index');
    }

    // Lihat detail kategori
    public function show(string $id)
    {
        $category = $this->kategoriLaporanRepository->ambilKategoriLaporanPakeId($id);

        return view('pages.admin.kategori.show', compact('category'));
    }

    // Halaman buat ngedit kategori
    public function edit(string $id)
    {
        $category = $this->kategoriLaporanRepository->ambilKategoriLaporanPakeId($id);

        return view('pages.admin.kategori.edit', compact('category'));
    }

    // Pas admin klik update kategori
    public function update(UpdateKategoriLaporanRequest $request, string $id)
    {
        $data = $request->validated();

        // Kalau gambarnya diganti
        if ($request->hasFile('image')) {
            $category = $this->kategoriLaporanRepository->ambilKategoriLaporanPakeId($id);
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $data['image'] = $request->file('image')->store('assets/category', 'public');
        }

        $this->kategoriLaporanRepository->updateKategoriLaporan($id, $data);

        Swal::toast('Data Kategori Berhasil Diubah', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.kategori.index');
    }

    // Pas admin mau hapus kategori
    public function destroy(string $id)
    {
        $category = $this->kategoriLaporanRepository->ambilKategoriLaporanPakeId($id);

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $this->kategoriLaporanRepository->hapusKategoriLaporan($id);

        Swal::toast('Data Kategori Berhasil Dihapus', 'success')
            ->position('top-end')
            ->timerProgressBar()
            ->autoClose(3000);

        return redirect()->route('admin.kategori.index');
    }
}
