<?php

namespace App\Interfaces;

// Ini kontrak buat urusan login-logout (Autentikasi)
interface AutentikasiRepositoryInterface
{
    // Fungsi buat masuk ke sistem
    public function masuk(array $kredensial);

    // Fungsi buat keluar dari sistem
    public function keluar();
}
