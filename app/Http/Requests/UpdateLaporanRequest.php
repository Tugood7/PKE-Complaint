<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas admin ngubah isi laporan
class UpdateLaporanRequest extends FormRequest
{
    /**
     * Aturan main pas validasi update laporan
     */
    public function rules(): array
    {
        return [
            // Pegawai sama Kategori itu wajib ada ya
            'resident_id' => 'required|exists:residents,id',
            'report_category_id' => 'required|exists:report_categories,id',
            
            // Sisanya boleh kosong kalau gak mau diganti
            'title' => 'nullable|string',
            'description' => 'nullable|string',
            'image' => 'nullable|file',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
            'address' => 'nullable|string',
        ];
    }
}
