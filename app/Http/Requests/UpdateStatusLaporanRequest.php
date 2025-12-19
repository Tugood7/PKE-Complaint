<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas admin ngupdate rincian progres
class UpdateStatusLaporanRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'report_id' => 'required|exists:reports,id',
            'image' => 'nullable|file',
            'status' => 'required|string',
            'description' => 'required|string'
        ];
    }
}
