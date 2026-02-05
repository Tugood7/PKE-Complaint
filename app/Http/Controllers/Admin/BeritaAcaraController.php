<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert as Swal;
use App\Models\Pegawai;
use App\Models\BeritaAcara;
use App\Models\Laporan;
use App\Models\BeritaAcaraDocumentation;

class BeritaAcaraController extends Controller
{
    public function index()
    {
        $beritaAcaras = BeritaAcara::with(['laporan.pegawai.user', 'laporan.teknisi.user'])->latest()->paginate(15);
        
        $isKasubag = Auth::user()->email === 'admin@pke.com' || (Auth::user()->pegawai && Auth::user()->pegawai->is_leader);
        
        return view('pages.admin.berita-acara.index', compact('beritaAcaras', 'isKasubag'));
    }

    public function create($reportId)
    {
        $report = Laporan::with(['pegawai', 'teknisi'])->findOrFail($reportId);
        
        $existingBA = BeritaAcara::where('report_id', $reportId)->first();
        if ($existingBA) {
            Swal::toast('Berita Acara untuk laporan ini sudah ada.', 'info');
            return redirect()->route('admin.laporan.show', $reportId);
        }

        return view('pages.admin.berita-acara.create', compact('report'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'report_id' => 'required|exists:reports,id',
            'equipment_name' => 'required',
            'work_type' => 'required',
            'replaced_parts' => 'required',
            'faculty_unit' => 'required',
            'description' => 'required',
            'completion_date' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $report = Laporan::findOrFail($request->report_id);
        
        $data = $request->all();
        $data['technician_id'] = $report->assigned_to;

        // [FITUR BARU] Cek status request_buy & Auto-Verify
        $hasRequestBuy = $report->statusLaporan()->where('status', 'request_buy')->exists();
        
        if ($hasRequestBuy) {
            $data['status'] = 'draft';
        } else {
            // Jika TIDAK ada beli alat -> Otomatis Verified + Generate Nomor
            $data['status'] = 'verified';
            $data['ba_code'] = $this->generateNextBACode();
        }

        $ba = BeritaAcara::create($data);

        // [BARU] Simpan Dokumentasi Pengerjaan (Multiple)
        if ($request->has('doc_captions')) {
            foreach ($request->doc_captions as $index => $caption) {
                if ($request->hasFile("doc_images.$index")) {
                    $imgPath = $request->file("doc_images.$index")->store('assets/berita-acara/documentation', 'public');
                    BeritaAcaraDocumentation::create([
                        'berita_acara_id' => $ba->id,
                        'image' => $imgPath,
                        'caption' => $caption,
                    ]);
                }
            }
        }

        if ($hasRequestBuy) {
            Swal::toast('Draft Berita Acara berhasil dibuat. Menunggu Nomor Surat dari Kasubag.', 'success');
        } else {
            Swal::toast('Berita Acara berhasil dibuat dan TERVERIFIKASI otomatis.', 'success');
        }
        return redirect()->route('admin.berita-acara.index');
    }

    public function edit($id)
    {
        $ba = BeritaAcara::with(['laporan.pegawai.user', 'laporan.teknisi.user'])->findOrFail($id);
        
        // Cek akses: cuma teknisi ybs atau admin/kasubag yang boleh edit
        $isOwner = Auth::user()->pegawai && Auth::user()->pegawai->id == $ba->technician_id;
        $isAdmin = Auth::user()->email === 'admin@pke.com' || (Auth::user()->pegawai && Auth::user()->pegawai->is_leader);

        if (!$isOwner && !$isAdmin) {
            Swal::toast('Akses ditolak: Anda bukan pembuat BA ini.', 'error');
            return redirect()->back();
        }

        // [LOGIC BARU] Cek apakah ada request_buy di history status laporan
        $hasRequestBuy = $ba->laporan->statusLaporan()->where('status', 'request_buy')->exists();

        // [FITUR BARU] Auto-generate BA Code jika belum ada
        $suggestedBaCode = null;
        if (!$ba->ba_code) {
            $suggestedBaCode = $this->generateNextBACode();
        }

        return view('pages.admin.berita-acara.edit', compact('ba', 'hasRequestBuy', 'suggestedBaCode'));
    }

    /**
     * Generate Nomor Surat Otomatis
     * Format: XX/PKE-BAST/YYYY (Reset tiap tahun)
     */
    private function generateNextBACode()
    {
        return $this->generateSequence('ba_code');
    }

    private function generateSequence($column)
    {
        $currentYear = date('Y');
        $prefix = "/PKE-BAST/$currentYear";
        
        // Ambil semua kode yang mengandung prefix tahun ini (termasuk yang dihapus)
        $codes = BeritaAcara::withTrashed()
            ->where($column, 'like', "%$prefix")
            ->pluck($column);

        // Cari angka tertinggi dari semua kode yang ada
        $maxNumber = 0;
        foreach ($codes as $code) {
            // Ambil bagian sebelum slash pertama (XX/PKE...)
            $parts = explode('/', $code);
            if (isset($parts[0]) && is_numeric($parts[0])) {
                $number = intval($parts[0]);
                if ($number > $maxNumber) {
                    $maxNumber = $number;
                }
            }
        }

        $nextNumber = $maxNumber + 1;

        return sprintf("%02d", $nextNumber) . $prefix;
    }

    public function update(Request $request, $id)
    {
        $ba = BeritaAcara::findOrFail($id);
        


        $data = $request->all();

        // [LOGIC BARU] Validasi kondisional berdasarkan history request_buy
        $hasRequestBuy = $ba->laporan->statusLaporan()->where('status', 'request_buy')->exists();
        
        
        // Atur aturan validasi untuk ba_code (ALWAYS REQUIRED FOR KASUBAG)
        // Dan manual_report_code (REQUIRED ONLY IF REQUEST BUY)
        
        // Default: BA Code itu optional (kalau bukan kasubag/draft)
        $baCodeRule = 'nullable|string|unique:berita_acaras,ba_code,' . $id;
        $manualReportCodeRule = 'nullable|string';

        // Helper untuk cek akses Kasubag
        $isKasubag = Auth::user()->email === 'admin@pke.com' || (Auth::user()->pegawai && Auth::user()->pegawai->is_leader);

        if ($isKasubag) {
             // 1. BA Code: Selalu Wajib buat Kasubag
             $baCodeRule = 'required|string|unique:berita_acaras,ba_code,' . $id;

             // 2. Report Code: Wajib HANYA jika request_buy
             if ($hasRequestBuy) {
                 $manualReportCodeRule = 'required|string|unique:berita_acaras,manual_report_code,' . $id;
             }
        }

        $request->validate([
            'equipment_name' => 'required',
            'work_type' => 'required',
            'replaced_parts' => 'required',
            'faculty_unit' => 'required',
            'description' => 'required',
            'completion_date' => 'required|date',
            'ba_code' => $baCodeRule,
            'manual_report_code' => $manualReportCodeRule,
        ], [
            'ba_code.required' => 'Nomor Surat (Kode BA) wajib diisi.',
            'ba_code.unique' => 'Nomor Surat (Kode BA) sudah digunakan, ganti yang lain.',
            'manual_report_code.required' => 'Kode Laporan wajib diisi karena ada pembelian alat.',
            'manual_report_code.unique' => 'Kode Laporan sudah digunakan oleh Berita Acara lain.',
        ]);

        $data = $request->except(['mark_verified']);

        // Logika Status Verified
        if ($request->filled('ba_code')) {
            // Kalau nomor surat diisi, otomatis verified
            $data['status'] = 'verified';
        } elseif (!$hasRequestBuy && $request->has('mark_verified')) {
            // Kalau TIDAK ada request buy, dan dicentang "Verifikasi", maka jadi verified
            $data['status'] = 'verified';
        }

        $ba->update($data);

        // [BARU] Kelola Dokumentasi Pengerjaan di Update
        if ($request->has('doc_captions')) {
            foreach ($request->doc_captions as $index => $caption) {
                if ($request->hasFile("doc_images.$index")) {
                    $imgPath = $request->file("doc_images.$index")->store('assets/berita-acara/documentation', 'public');
                    BeritaAcaraDocumentation::create([
                        'berita_acara_id' => $ba->id,
                        'image' => $imgPath,
                        'caption' => $caption,
                    ]);
                }
            }
        }

        // Update caption pengerjaan yang sudah ada jika ada
        if ($request->has('existing_doc_captions')) {
            foreach ($request->existing_doc_captions as $docId => $caption) {
                BeritaAcaraDocumentation::where('id', $docId)->update(['caption' => $caption]);
            }
        }

        Swal::toast('Berita Acara berhasil diperbarui.', 'success');
        return redirect()->route('admin.berita-acara.index');
    }

    public function destroy($id)
    {
        $ba = BeritaAcara::with('documentations')->findOrFail($id);
        
        if ($ba->image) Storage::disk('public')->delete($ba->image);
        
        // Hapus juga foto dokumentasi
        foreach ($ba->documentations as $doc) {
            Storage::disk('public')->delete($doc->image);
        }
        
        $ba->delete();

        Swal::toast('Berita Acara berhasil dihapus.', 'success');
        return redirect()->route('admin.berita-acara.index');
    }

    public function print($id)
    {
        $ba = BeritaAcara::with(['laporan.pegawai.user', 'laporan.teknisi.user', 'laporan.kategoriLaporan', 'documentations'])->findOrFail($id);
        
        // Ambil data Kepala Badan untuk tanda tangan
        $headOfAgency = Pegawai::with('user')->where('position', 'Admin PKE')->first();
        
        $pdf = Pdf::loadView('pages.admin.berita-acara.pdf', compact('ba', 'headOfAgency'));
        
        // Set paper size to A4
        $pdf->setPaper('a4', 'portrait');

        $filename = 'Berita_Acara_' . ($ba->ba_code ?? 'Draft');
        $filename = str_replace(['/', '\\'], '-', $filename);

        return $pdf->stream($filename . '.pdf');
    }
}
