<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('penerimaan') && Schema::hasColumn('penerimaan', 'status_bayar')) {
            DB::statement("ALTER TABLE `penerimaan` MODIFY COLUMN `status_bayar` VARCHAR(30) NOT NULL DEFAULT 'tunai'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('penerimaan') && Schema::hasColumn('penerimaan', 'status_bayar')) {
            DB::statement("ALTER TABLE `penerimaan` MODIFY COLUMN `status_bayar` ENUM('tunai', 'utang') NOT NULL DEFAULT 'tunai'");
        }
    }
};