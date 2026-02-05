<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE report_statuses CHANGE COLUMN status status ENUM('delivered', 'progress', 'completed', 'rejected', 'request_buy') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We cannot simply revert this without potentially losing data if 'request_buy' is used.
        // For safety, we will strictly leave this as is or require manual intervention to revert.
        // DB::statement("ALTER TABLE report_statuses CHANGE COLUMN status status ENUM('delivered', 'progress', 'completed', 'rejected') NOT NULL");
    }
};
