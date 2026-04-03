<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent', 'superadmin') DEFAULT 'agent'"
            );
        } elseif ($driver === 'sqlite') {
            // SQLite doesn't support ENUM type; role is stored as TEXT
            // No change needed as SQLite will accept any value
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if ($driver === 'mysql') {
            DB::statement(
                "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent') DEFAULT 'agent'"
            );
        }
        // SQLite: no-op
    }
};

