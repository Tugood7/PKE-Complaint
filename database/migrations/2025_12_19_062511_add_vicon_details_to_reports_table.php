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
        Schema::table('reports', function (Blueprint $table) {
            // [BARU] Tambahin kolom khusus buat keperluan Request Operator Vicon
            $table->string('vicon_room')->nullable()->after('address'); // Nama ruangan/lokasi vicon
            $table->string('vicon_link')->nullable()->after('vicon_room'); // Link Zoom/GMeet yang diinput teknisi nanti
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            // Hapus lagi kolomnya kalau migrasi di-rollback (dibatalkan)
            $table->dropColumn(['vicon_room', 'vicon_link']);
        });
    }
};
