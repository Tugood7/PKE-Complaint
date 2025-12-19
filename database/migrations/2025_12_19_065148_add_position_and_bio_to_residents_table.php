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
        Schema::table('residents', function (Blueprint $table) {
            // [BARU] Kolom buat profil tim PKE
            $table->string('position')->nullable()->after('unit'); // Jabatan (Kasubag, Teknisi, dll)
            $table->text('bio')->nullable()->after('position'); // Bio singkat atau deskripsi keahlian
            $table->boolean('is_pke')->default(false)->after('bio'); // Penanda kalau dia personil PKE biar gampang filter
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('residents', function (Blueprint $table) {
            // Balikin lagi kalau migrasinya dibatalkan
            $table->dropColumn(['position', 'bio', 'is_pke']);
        });
    }
};
