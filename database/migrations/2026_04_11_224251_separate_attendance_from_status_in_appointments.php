<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // 1. Add the new attendance column (nullable ENUM for MySQL)
            DB::statement("ALTER TABLE appointments ADD COLUMN attendance ENUM('attended','no_show') NULL DEFAULT NULL AFTER status");
        } else {
            // SQLite: add as nullable string column
            Schema::table('appointments', function (Blueprint $table) {
                $table->string('attendance')->nullable()->after('status');
            });
        }

        // 2. Migrate any rows that had attendance-as-status into the new column
        DB::statement("UPDATE appointments SET attendance = 'attended', status = 'confirmed' WHERE status = 'attended'");
        DB::statement("UPDATE appointments SET attendance = 'no_show',  status = 'confirmed' WHERE status = 'no_show'");

        // 3. Revert status enum to the three original values (MySQL only)
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            // Restore attended/no_show back into status
            DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled','attended','no_show') NOT NULL DEFAULT 'pending'");
            DB::statement("UPDATE appointments SET status = attendance WHERE attendance IS NOT NULL");
            DB::statement("ALTER TABLE appointments DROP COLUMN attendance");
        } else {
            DB::statement("UPDATE appointments SET status = attendance WHERE attendance IS NOT NULL");
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropColumn('attendance');
            });
        }
    }
};
