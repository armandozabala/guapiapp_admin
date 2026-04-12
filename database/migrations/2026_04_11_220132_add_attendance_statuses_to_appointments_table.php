<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled','attended','no_show') NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        // Move attended/no_show back to confirmed before reverting enum
        DB::statement("UPDATE appointments SET status = 'confirmed' WHERE status IN ('attended','no_show')");
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending'");
    }
};
