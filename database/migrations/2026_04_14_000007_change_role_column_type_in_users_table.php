<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Change ENUM to VARCHAR so custom role slugs can be stored (MySQL only)
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'agent'");
        }
        // SQLite: role column is already a string, no change needed
        // Update existing agent rows to recepcionista
        DB::table('users')->where('role', 'agent')->update(['role' => 'recepcionista']);
    }

    public function down(): void
    {
        // Reverse: recepcionista back to agent, then back to ENUM
        DB::table('users')->where('role', 'recepcionista')->update(['role' => 'agent']);
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'agent', 'superadmin') NOT NULL DEFAULT 'agent'");
        }
    }
};
