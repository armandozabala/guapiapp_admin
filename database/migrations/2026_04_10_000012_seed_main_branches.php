<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $clients = DB::table('clients')->get();

        foreach ($clients as $client) {
            $branchId = DB::table('branches')->insertGetId([
                'client_id'    => $client->id,
                'name'         => $client->name,
                'address'      => $client->address ?? null,
                'phone'        => null,
                'active'       => true,
                'is_main'      => true,
                'portal_token' => (string) Str::uuid(),
                'created_at'   => now(),
                'updated_at'   => now(),
            ]);

            DB::table('staff_members')->where('client_id', $client->id)->update(['branch_id' => $branchId]);
            DB::table('services')->where('client_id', $client->id)->update(['branch_id' => $branchId]);
            DB::table('appointments')->where('client_id', $client->id)->update(['branch_id' => $branchId]);
            DB::table('client_schedules')->where('client_id', $client->id)->update(['branch_id' => $branchId]);
            DB::table('agenda_blocks')->where('client_id', $client->id)->update(['branch_id' => $branchId]);
        }
    }

    public function down(): void
    {
        // Remove seeded main branches; branch_id columns are dropped by the previous migration rollback
        DB::table('branches')->where('is_main', true)->delete();
    }
};
