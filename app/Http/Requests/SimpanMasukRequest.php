<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

// Cek data pas orang mau login
class SimpanMasukRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // Email sama password itu kudu ada
            'email' => 'required|email',
            'password' => 'required'
        ];
    }
}
