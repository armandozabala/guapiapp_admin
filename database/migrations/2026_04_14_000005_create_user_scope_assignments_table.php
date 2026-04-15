<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_scope_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'client_id', 'branch_id']);
        });

        // Migrate existing client_user pivot data
        $rows = DB::table('client_user')->get();
        foreach ($rows as $row) {
            DB::table('user_scope_assignments')->insert([
                'user_id'    => $row->user_id,
                'client_id'  => $row->client_id,
                'branch_id'  => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Restore client_user rows from scope assignments (client-only rows)
        $rows = DB::table('user_scope_assignments')
            ->whereNull('branch_id')
            ->whereNotNull('client_id')
            ->get();
        foreach ($rows as $row) {
            DB::table('client_user')->insertOrIgnore([
                'user_id'   => $row->user_id,
                'client_id' => $row->client_id,
            ]);
        }
        Schema::dropIfExists('user_scope_assignments');
    }
};
