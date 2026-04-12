<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add the new attendance column (nullable)
        DB::statement("ALTER TABLE appointments ADD COLUMN attendance ENUM('attended','no_show') NULL DEFAULT NULL AFTER status");

        // 2. Migrate any rows that had attendance-as-status into the new column, then set status=confirmed
        DB::statement("UPDATE appointments SET attendance = 'attended', status = 'confirmed' WHERE status = 'attended'");
        DB::statement("UPDATE appointments SET attendance = 'no_show',  status = 'confirmed' WHERE status = 'no_show'");

        // 3. Revert status enum to the three original values
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Restore attended/no_show back into status
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled','attended','no_show') NOT NULL DEFAULT 'pending'");
        DB::statement("UPDATE appointments SET status = attendance WHERE attendance IS NOT NULL");
        DB::statement("ALTER TABLE appointments DROP COLUMN attendance");
    }
};
