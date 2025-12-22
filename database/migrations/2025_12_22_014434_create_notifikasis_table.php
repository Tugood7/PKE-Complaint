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
        Schema::create('notifikasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Notif buat siapa?
            $table->string('title'); // Judul notif (misal: "Status Laporan Berubah")
            $table->text('message'); // Isi pesannya
            $table->string('type')->default('status_update'); // Jenis notif
            $table->unsignedBigInteger('related_id')->nullable(); // ID Laporan terkait (optional)
            $table->boolean('is_read')->default(false); // Sudah dibaca atau belum?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifikasis');
    }
};
