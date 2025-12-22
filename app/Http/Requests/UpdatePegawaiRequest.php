<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validasi buat pas Admin mau ngubah data pegawai
class UpdatePegawaiRequest extends FormRequest
{
    /**
     * Aturan main buat validasi data update pegawai
     */
    public function rules(): array
    {
        return [
            // Nama sama email wajib diisi
            'name' => 'required',
            'email' => 'required|email',
            
            // Password sama foto (avatar) boleh dikosongin kalau gak mau diganti
            'password' => 'nullable|min:8',
            'avatar' => 'nullable|file',
            'unit' => 'nullable|string',
            'role' => 'nullable|in:admin,resident',
            'position' => 'nullable|string|max:255', // [BARU] Jabatan buat tim PKE
            'bio' => 'nullable|string', // [BARU] Profil singkat
            'is_pke' => 'nullable|boolean', // [BARU] Checklist kalau dia tim PKE
            'is_leader' => 'nullable|boolean', // [BARU] Checklist kalau dia Kasubag
        ];
    }
}
