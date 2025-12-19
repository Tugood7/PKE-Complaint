<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas admin ngubah kategori
class UpdateKategoriLaporanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required',
            // Gambar boleh kosong kalau gak mau diganti
            'image' => 'nullable|file'
        ];
    }
}
