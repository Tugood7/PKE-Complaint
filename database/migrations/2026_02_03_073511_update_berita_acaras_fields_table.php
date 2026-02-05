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
        Schema::table('berita_acaras', function (Blueprint $table) {
            $table->string('ba_code')->nullable()->change();
            $table->string('status')->default('draft')->after('ba_code'); // draft, verified
            $table->string('equipment_name')->nullable()->after('status');
            $table->string('work_type')->nullable()->after('equipment_name');
            $table->text('replaced_parts')->nullable()->after('work_type');
            $table->string('faculty_unit')->nullable()->after('replaced_parts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('berita_acaras', function (Blueprint $table) {
            //
        });
    }
};
