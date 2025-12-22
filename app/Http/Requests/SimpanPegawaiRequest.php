<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Validasi buat pas Admin nambah pegawai baru
class SimpanPegawaiRequest extends FormRequest
{
    /**
     * Aturan main buat validasi data pegawai baru
     */
    public function rules(): array
    {
        return [
            // Nama itu wajib diisi
            'name' => 'required',
            
            // Email wajib, harus format email, dan belom pernah dipake orang lain (yg aktif)
            'email' => [
                'required', 
                'email', 
                \Illuminate\Validation\Rule::unique('users')->whereNull('deleted_at')
            ],
            
            // Password minimal 8 karakter biar aman
            'password' => 'required|min:8',
            
            // Foto (avatar) harus berupa gambar
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif,svg|file',

            // Peran (admin/resident)
            'role' => 'required|in:admin,resident',

            // Unit/Divisi (Opsional bagi admin/teknisi, tapi baiknya ada)
            'unit' => 'nullable|string',

            'position' => 'nullable|string|max:255', // [BARU] Jabatan buat tim PKE
            'bio' => 'nullable|string', // [BARU] Profil singkat
            'is_pke' => 'nullable|boolean', // [BARU] Checklist kalau dia tim PKE
            'is_leader' => 'nullable|boolean', // [BARU] Checklist kalau dia Kasubag
        ];
    }
}
