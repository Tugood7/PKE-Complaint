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
        Schema::create('berita_acaras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->onDelete('cascade');
            $table->string('ba_code')->unique();
            $table->text('description'); // Deskripsi pekerjaan/perbaikan
            $table->date('completion_date');
            $table->foreignId('technician_id')->constrained('residents'); // Siapa yang ngerjain
            $table->string('image')->nullable(); // Foto bukti penandatanganan fisik (opsional)
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_acaras');
    }
};
