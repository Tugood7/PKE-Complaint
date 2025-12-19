<?php

namespace App\Repositories;

use App\Interfaces\AutentikasiRepositoryInterface;
use Illuminate\Support\Facades\Auth;

// Ini tempat kita ngurusin login dan logout
class AutentikasiRepository implements AutentikasiRepositoryInterface
{
    // Fungsi buat coba masuk (login) pake email & password
    public function masuk(array $kredensial)
    {
        return Auth::attempt($kredensial);
    }

    // Fungsi buat keluar (logout) dari sistem
    public function keluar()
    {
        Auth::logout();
    }
}
