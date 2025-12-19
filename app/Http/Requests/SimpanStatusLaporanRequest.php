<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas admin nambah progres laporan
class SimpanStatusLaporanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Harus tau ini buat laporan yang mana
            'report_id' => 'required|exists:reports,id',
            'image' => 'nullable|file',
            'status' => 'required|string',
            'description' => 'required|string',
            'vicon_link' => 'nullable|string|max:255', // [BARU] Link zoom dari teknisi
        ];
    }
}
