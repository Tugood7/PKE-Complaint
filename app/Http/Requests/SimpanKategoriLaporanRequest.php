<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas admin mau nambah kategori baru
class SimpanKategoriLaporanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Nama sama gambarnya wajib ya
            'name' => 'required',
            'image' => 'required|file'
        ];
    }
}
