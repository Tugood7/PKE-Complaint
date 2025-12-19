<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Ini buat nge-cek data pas orang mau kirim laporan, biar gak ngaco
class SimpanLaporanRequest extends FormRequest
{
    /**
     * Aturan main (validasi) buat data laporan yang masuk
     */
    public function rules(): array
    {
        // Disini tempat kita nentuin apa aja yang wajib diisi atau gak
        return [
            // ID pegawainya dapet otomatis kalau dia login, tapi kita pastiin datanya bener
            'resident_id' => auth()->user()->hasRole('resident') ? 'nullable|exists:residents,id' : 'required|exists:residents,id',
            
            // Harus pilih salah satu kategori yang sudah admin buat sebelumnya
            'report_category_id' => 'required|exists:report_categories,id',
            
            // Judul laporan (biar teknisi tau garis besarnya)
            'title' => 'required|string|max:255',
            
            // Deskripsi detail kejadiannya (apa aja masalahnya)
            'description' => 'required|string',
            
            // Lampirin foto sebagai bukti kuat biar makin dipercaya
            'image' => 'required|file',
            
            // --- BAGIAN BARU ---
            // Waktu kejadian (tgl/jam) biar teknisi tau kapan tepatnya masalah itu ada
            'incident_date' => 'required|date',
            
            // Peta kita buang, tapi alamat tetep wajib biar tau dimana lokasinya
            'address' => 'required|string',

            // Latitude & Longitude sekarang gak wajib, soalnya petanya sudah kita singkirkan
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ];
    }
}
