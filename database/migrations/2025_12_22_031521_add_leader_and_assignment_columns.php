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
            $table->boolean('is_leader')->default(false)->after('is_pke');
        });

        Schema::table('reports', function (Blueprint $table) {
            $table->unsignedBigInteger('assigned_to')->nullable()->after('report_category_id');
            $table->foreign('assigned_to')->references('id')->on('residents')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['assigned_to']);
            $table->dropColumn('assigned_to');
        });

        Schema::table('residents', function (Blueprint $table) {
            $table->dropColumn('is_leader');
        });
    }
};
