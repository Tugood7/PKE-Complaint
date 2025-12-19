<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Kita bikin tabel buat nyimpen kode rahasia (OTP)
        Schema::create('verification_codes', function (Blueprint $table) {
            $table->id();
            // Hubungin ke tabel users biar tau kode ini punya siapa
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Kode rahasianya (misal 6 digit angka)
            $table->string('code');
            // Kasih waktu kadaluarsa, biar kodenya gak berlaku selamanya (biar aman)
            $table->dateTime('expires_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kalau mau dibatalin, hapus tabelnya
        Schema::dropIfExists('verification_codes');
    }
};
